<?php
require 'header.php';

$mensaje = '';
$action = $_GET['action'] ?? '';

if ($action == 'crear' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validaciones básicas
    $nombre = trim($_POST['nombre'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if (!$nombre) {
        $mensaje = "El nombre es obligatorio.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO clientes (nombre, email, telefono, direccion) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $telefono, $direccion]);
        header('Location: clientes.php');
        exit;
    }
}

if ($action == 'borrar' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header('Location: clientes.php');
    exit;
}

if ($action == 'editar' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
    $cliente = $stmt->fetch();

    if (!$cliente) {
        header('Location: clientes.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = trim($_POST['nombre'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $telefono = trim($_POST['telefono'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');

        if (!$nombre) {
            $mensaje = "El nombre es obligatorio.";
        } else {
            $stmt = $pdo->prepare("UPDATE clientes SET nombre = ?, email = ?, telefono = ?, direccion = ? WHERE id = ?");
            $stmt->execute([$nombre, $email, $telefono, $direccion, $id]);
            header('Location: clientes.php');
            exit;
        }
    }
}

$clientes = $pdo->query("SELECT * FROM clientes ORDER BY nombre ASC")->fetchAll();
?>

<h1>Gestión de Clientes</h1>

<?php if ($mensaje): ?>
    <div class="alert alert-danger"><?=htmlspecialchars($mensaje)?></div>
<?php endif; ?>

<?php if ($action === 'editar'): ?>
    <h3>Editar Cliente</h3>
    <form method="post" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($cliente['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($cliente['telefono']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Dirección</label>
            <textarea name="direccion" class="form-control"><?= htmlspecialchars($cliente['direccion']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning">Guardar cambios</button>
        <a href="clientes.php" class="btn btn-secondary">Cancelar</a>
    </form>
<?php else: ?>
    <h3>Nuevo Cliente</h3>
    <form method="post" action="?action=crear" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Dirección</label>
            <textarea name="direccion" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Crear Cliente</button>
    </form>
<?php endif; ?>

<h3>Lista de Clientes</h3>
<table class="table table-striped table-hover">
    <thead class="table-primary">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($clientes as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['nombre']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td><?= htmlspecialchars($c['telefono']) ?></td>
            <td><?= htmlspecialchars($c['direccion']) ?></td>
            <td>
                <a href="?action=editar&id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="?action=borrar&id=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Borrar cliente?')">Borrar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require 'footer.php'; ?>
