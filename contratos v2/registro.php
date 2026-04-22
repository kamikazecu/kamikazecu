<?php
require 'db.php';

$mensaje = '';
$tipoMensaje = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $cuentaDestino = trim($_POST['cuenta_destino'] ?? '');
    $paisBase = trim($_POST['pais_base'] ?? '');
    $aceptaContrato = isset($_POST['acepta_contrato']) ? 1 : 0;

    if (!$username || !$password || !$cuentaDestino || !$paisBase) {
        $mensaje = 'Todos los campos son obligatorios.';
    } elseif (!$aceptaContrato) {
        $mensaje = 'Debes aceptar el contrato de servicio para registrarte.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $mensaje = 'El usuario ya existe. Selecciona otro nombre de usuario.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO usuarios (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);
            $userId = (int)$pdo->lastInsertId();

            $stmtContrato = $pdo->prepare('INSERT INTO contratos_pasarela (usuario_id, cuenta_destino, pais_base, comision_porcentaje, terminos_aceptados) VALUES (?, ?, ?, 1.00, 1)');
            $stmtContrato->execute([$userId, $cuentaDestino, $paisBase]);

            $mensaje = 'Registro completado. Ya puedes iniciar sesión.';
            $tipoMensaje = 'success';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Pasarela de Pago</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h1 class="h4 mb-3">Registro de Operador - Pasarela Demo</h1>
                    <p class="text-muted">Este registro funciona como contrato operativo de la plataforma.</p>

                    <?php if ($mensaje): ?>
                        <div class="alert alert-<?= $tipoMensaje ?>"><?= htmlspecialchars($mensaje) ?></div>
                    <?php endif; ?>

                    <form method="post" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Usuario</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Cuenta receptora base</label>
                            <input type="text" name="cuenta_destino" class="form-control" placeholder="IBAN / Número de cuenta" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">País base</label>
                            <input type="text" name="pais_base" class="form-control" placeholder="Ej: Panamá" required>
                        </div>

                        <div class="col-12">
                            <div class="p-3 border rounded bg-light-subtle">
                                <h2 class="h6">Condiciones de trabajo y uso</h2>
                                <ul class="small mb-2">
                                    <li>Se aplica una comisión fija del <strong>1%</strong> sobre cada transacción.</li>
                                    <li>El monto cobrado al cliente es: <strong>monto original + 1%</strong>.</li>
                                    <li>El monto enviado al banco destino es: <strong>monto original - 1%</strong>.</li>
                                    <li>El sistema puede operar en modo demo (simulado) o en modo live con API real.</li>
                                </ul>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="acepta_contrato" id="aceptaContrato" required>
                                    <label class="form-check-label" for="aceptaContrato">
                                        Acepto este contrato operativo y autorizo la comisión de 1% por transacción.
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button class="btn btn-primary">Crear cuenta</button>
                            <a href="login.php" class="btn btn-outline-secondary">Volver al login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
