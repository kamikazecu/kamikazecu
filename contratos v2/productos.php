<?php
require 'header.php';

$mensaje = '';
$action = $_GET['action'] ?? '';

if ($action == 'crear' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = $_POST['precio'] ?? 0;

    if (!$nombre) {
        $mensaje = "El nombre es obligatorio.";
    } elseif (!is_numeric($precio) || $precio < 0) {
        $mensaje = "El precio debe ser un número positivo.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $descripcion, $precio]);
        header('Location: productos.php');
        exit;
    }
}

if ($action == 'borrar' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header('Location: productos.php');
    exit;
}

if ($action == 'editar' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if (!$producto) {
        header('Location: productos.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $precio = $_POST['precio'] ?? 0;

        if (!$nombre) {
            $mensaje = "El nombre es obligatorio.";
        } elseif (!is_numeric($precio) || $precio < 0) {
            $mensaje = "El precio debe ser un número positivo.";
        } else {
            $stmt = $pdo->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ? WHERE id = ?");
            $stmt->execute([$nombre, $descripcion, $precio, $id]);
            header('Location: productos.php');
            exit;
        }
    }
}

$productos = $pdo->query("SELECT * FROM productos ORDER BY nombre ASC")->fetchAll();
?>

<h1>Gestión de Productos</h1>

<?php if ($mensaje): ?>
    <div class="alert alert-danger"><?=htmlspecialchars($mensaje)?></div>
<?php endif; ?>

<?php if ($action === 'editar'): ?>
    <h3>Editar Producto</h3>
    <form method="post" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio *</label>
            <input type="number" step="0.01" min="0" name="precio" class="form-control" value="<?= htmlspecialchars($producto['precio']) ?>" required>
        </div>
        <button type="submit" class="btn btn-warning">Guardar cambios</button>
        <a href="productos.php" class="btn btn-secondary">Cancelar</a>
    </form>
<?php else: ?>
    <h3>Nuevo Producto</h3>
    <form method="post" action="?action=crear" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio *</label>
            <input type="number" step="0.01" min="0" name="precio" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Crear Producto</button>
    </form>
<?php endif; ?>

<h3>Lista de Productos</h3>
<table class="table table-striped table-hover">
    <thead class="table-primary">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($productos as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['descripcion']) ?></td>
            <td>$<?= number_format($p['precio'], 2) ?></td>
            <td>
                <a href="?action=editar&id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="?action=borrar&id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Borrar producto?')">Borrar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require 'footer.php'; ?>
