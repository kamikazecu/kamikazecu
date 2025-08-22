<?php
require 'db.php';

$action = $_GET['action'] ?? '';

if ($action == 'crear' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $cliente_id = $_POST['cliente_id'];
    $descripcion = $_POST['descripcion'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $estado = $_POST['estado'];

    $stmt = $pdo->prepare("INSERT INTO contratos (cliente_id, descripcion, fecha_inicio, fecha_fin, estado) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$cliente_id, $descripcion, $fecha_inicio, $fecha_fin, $estado]);

    header('Location: contratos.php');
    exit();
}

if ($action == 'borrar' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM contratos WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header('Location: contratos.php');
    exit();
}

// Listar contratos
$stmt = $pdo->query("SELECT c.*, cl.nombre AS cliente_nombre FROM contratos c JOIN clientes cl ON c.cliente_id = cl.id ORDER BY c.fecha_inicio DESC");
$contratos = $stmt->fetchAll();

$stmtClientes = $pdo->query("SELECT * FROM clientes");
$clientes = $stmtClientes->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Gestión de Contratos</title>
</head>
<body>
    <h1>Contratos</h1>

    <h2>Nuevo contrato</h2>
    <form method="post" action="?action=crear">
        <label>Cliente:
            <select name="cliente_id" required>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?= $cliente['id'] ?>"><?= htmlspecialchars($cliente['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </label><br>
        <label>Descripción: <textarea name="descripcion" required></textarea></label><br>
        <label>Fecha inicio: <input type="date" name="fecha_inicio" required></label><br>
        <label>Fecha fin: <input type="date" name="fecha_fin"></label><br>
        <label>Estado:
            <select name="estado">
                <option value="activo">Activo</option>
                <option value="finalizado">Finalizado</option>
                <option value="cancelado">Cancelado</option>
            </select>
        </label><br>
        <button type="submit">Crear contrato</button>
    </form>

    <h2>Lista de contratos</h2>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Descripción</th>
                <th>Fecha inicio</th>
                <th>Fecha fin</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contratos as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['cliente_nombre']) ?></td>
                    <td><?= htmlspecialchars($c['descripcion']) ?></td>
                    <td><?= $c['fecha_inicio'] ?></td>
                    <td><?= $c['fecha_fin'] ?></td>
                    <td><?= $c['estado'] ?></td>
                    <td><a href="?action=borrar&id=<?= $c['id'] ?>" onclick="return confirm('Seguro que quieres borrar?')">Borrar</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
