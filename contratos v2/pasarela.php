<?php
require 'header.php';
require 'payment_provider.php';

$mensaje = '';
$tipoMensaje = 'danger';

$usuarioId = (int)$_SESSION['user_id'];
$stmtContrato = $pdo->prepare('SELECT * FROM contratos_pasarela WHERE usuario_id = ? ORDER BY id DESC LIMIT 1');
$stmtContrato->execute([$usuarioId]);
$contrato = $stmtContrato->fetch();

if (!$contrato) {
    echo '<div class="alert alert-warning">No tienes contrato activo de pasarela. Regístrate primero en <a href="registro.php">registro</a>.</div>';
    require 'footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $provider = $_POST['provider'] ?? 'tropipay';
    $montoOriginal = (float)($_POST['monto_original'] ?? 0);
    $moneda = strtoupper(trim($_POST['moneda'] ?? 'USD'));
    $paisDestino = trim($_POST['pais_destino'] ?? '');
    $bancoDestino = trim($_POST['banco_destino'] ?? '');
    $cuentaDestino = trim($_POST['cuenta_destino'] ?? '');
    $referenciaIngreso = trim($_POST['referencia_ingreso'] ?? '');

    if ($montoOriginal <= 0 || !$paisDestino || !$bancoDestino || !$cuentaDestino || !$referenciaIngreso) {
        $mensaje = 'Completa todos los campos para procesar la transferencia.';
    } else {
        $comisionEntrada = round($montoOriginal * 0.01, 2);
        $totalCobrado = round($montoOriginal + $comisionEntrada, 2);
        $descuentoEnvio = round($montoOriginal * 0.01, 2);
        $montoEnviado = round($montoOriginal - $descuentoEnvio, 2);

        $payload = [
            'amount' => $montoEnviado,
            'currency' => $moneda,
            'destination_country' => $paisDestino,
            'destination_bank' => $bancoDestino,
            'destination_account' => $cuentaDestino,
            'source_reference' => $referenciaIngreso,
            'meta' => [
                'platform_fee_percent' => 1,
                'charged_total' => $totalCobrado,
            ],
        ];

        $resultado = sendPayout($provider, $payload);

        $stmt = $pdo->prepare('INSERT INTO transacciones_pasarela (
            usuario_id, proveedor, referencia_ingreso, moneda, monto_original, comision_cobrada, total_cobrado,
            descuento_envio, monto_enviado, pais_destino, banco_destino, cuenta_destino, estado, referencia_proveedor, respuesta_proveedor
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

        $estado = $resultado['success'] ? 'procesada' : 'error';

        $stmt->execute([
            $usuarioId,
            $provider,
            $referenciaIngreso,
            $moneda,
            $montoOriginal,
            $comisionEntrada,
            $totalCobrado,
            $descuentoEnvio,
            $montoEnviado,
            $paisDestino,
            $bancoDestino,
            $cuentaDestino,
            $estado,
            $resultado['provider_reference'],
            $resultado['raw_response'],
        ]);

        if ($resultado['success']) {
            $mensaje = 'Transferencia registrada y enviada correctamente. Ref proveedor: ' . $resultado['provider_reference'];
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Se registró la operación pero falló el envío: ' . $resultado['message'];
        }
    }
}

$stats = $pdo->prepare("SELECT
    COUNT(*) AS total_tx,
    COALESCE(SUM(total_cobrado), 0) AS total_cobrado,
    COALESCE(SUM(monto_enviado), 0) AS total_enviado,
    COALESCE(SUM(comision_cobrada), 0) AS total_comisiones
FROM transacciones_pasarela
WHERE usuario_id = ?");
$stats->execute([$usuarioId]);
$resumen = $stats->fetch();

$stmtHistorial = $pdo->prepare('SELECT * FROM transacciones_pasarela WHERE usuario_id = ? ORDER BY id DESC LIMIT 10');
$stmtHistorial->execute([$usuarioId]);
$historial = $stmtHistorial->fetchAll();

$config = getPaymentConfig();
?>
<link rel="stylesheet" href="assets/pasarela.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Dashboard de Pasarela de Pago</h1>
    <span class="badge <?= $config['mode'] === 'live' ? 'text-bg-success' : 'text-bg-secondary' ?>">Modo <?= htmlspecialchars(strtoupper($config['mode'])) ?></span>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipoMensaje ?>"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card"><div class="card-body"><small>Transacciones</small><h3><?= (int)$resumen['total_tx'] ?></h3></div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card"><div class="card-body"><small>Total cobrado</small><h3>$<?= number_format((float)$resumen['total_cobrado'], 2) ?></h3></div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card"><div class="card-body"><small>Total enviado</small><h3>$<?= number_format((float)$resumen['total_enviado'], 2) ?></h3></div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card"><div class="card-body"><small>Comisiones 1%</small><h3>$<?= number_format((float)$resumen['total_comisiones'], 2) ?></h3></div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5">Nueva operación internacional</h2>
                <form method="post" id="transferForm" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Proveedor API</label>
                        <select name="provider" class="form-select" required>
                            <option value="tropipay">TropyPay</option>
                            <option value="cubapay">CubaPay</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Moneda</label>
                        <input type="text" name="moneda" value="USD" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Monto original recibido</label>
                        <input type="number" step="0.01" min="1" name="monto_original" id="montoOriginal" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Referencia de ingreso</label>
                        <input type="text" name="referencia_ingreso" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">País destino</label>
                        <input type="text" name="pais_destino" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Banco destino</label>
                        <input type="text" name="banco_destino" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Cuenta destino</label>
                        <input type="text" name="cuenta_destino" class="form-control" required>
                    </div>

                    <div class="col-12 preview-box">
                        <div><strong>Total a cobrar al cliente:</strong> <span id="totalCobrado">0.00</span></div>
                        <div><strong>Monto a enviar al banco:</strong> <span id="montoEnviado">0.00</span></div>
                        <small>Regla contractual aplicada: +1% al cobro y -1% al envío.</small>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-primary">Procesar transferencia</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h5">Funcionamiento de la plataforma</h2>
                <ol class="small mb-0">
                    <li>Recibes una transferencia en tu cuenta base: <strong><?= htmlspecialchars($contrato['cuenta_destino']) ?></strong>.</li>
                    <li>Registras el monto original y la referencia de ingreso en el dashboard.</li>
                    <li>La plataforma calcula y agrega comisión operativa de 1% al cobro total.</li>
                    <li>Se genera payout al banco del país indicado vía CubaPay/TropyPay.</li>
                    <li>En modo demo simula la API; en modo live usa credenciales reales por variables de entorno.</li>
                </ol>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5">Condiciones de uso y trabajo</h2>
                <ul class="small mb-0">
                    <li>Comisión estándar: 1.00% por transacción.</li>
                    <li>Toda operación queda auditada en la bitácora interna.</li>
                    <li>El operador es responsable del cumplimiento KYC/AML local.</li>
                    <li>Para usar API real configura: PAYMENT_MODE=live + llaves de proveedor.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 shadow-sm">
    <div class="card-body">
        <h2 class="h5">Últimas transacciones</h2>
        <div class="table-responsive">
            <table class="table table-sm table-striped align-middle">
                <thead><tr><th>Fecha</th><th>Proveedor</th><th>Ingreso</th><th>Cobrado</th><th>Enviado</th><th>Estado</th><th>Ref</th></tr></thead>
                <tbody>
                <?php foreach ($historial as $tx): ?>
                    <tr>
                        <td><?= htmlspecialchars($tx['created_at']) ?></td>
                        <td><?= htmlspecialchars(strtoupper($tx['proveedor'])) ?></td>
                        <td><?= htmlspecialchars($tx['monto_original']) ?> <?= htmlspecialchars($tx['moneda']) ?></td>
                        <td><?= htmlspecialchars($tx['total_cobrado']) ?></td>
                        <td><?= htmlspecialchars($tx['monto_enviado']) ?></td>
                        <td><span class="badge <?= $tx['estado'] === 'procesada' ? 'text-bg-success' : 'text-bg-danger' ?>"><?= htmlspecialchars($tx['estado']) ?></span></td>
                        <td><?= htmlspecialchars($tx['referencia_proveedor'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="assets/pasarela.js"></script>
<?php require 'footer.php'; ?>
