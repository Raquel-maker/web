<?php
// inventario.php
session_start();
require_once 'config/db.php';
require_once 'models/Producto.php';

$db  = (new Database())->getConnection();
$mdl = new Producto($db);
$msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $mdl->nombre       = $_POST['nombre']       ?? '';
    $mdl->categoria_id = (int)($_POST['cat']    ?? 1);
    $mdl->stock        = (int)($_POST['stock']  ?? 0);
    $mdl->stock_minimo = (int)($_POST['minimo'] ?? 5);
    $mdl->precio       = (float)($_POST['precio']?? 0);
    $mdl->codigo       = $_POST['codigo']        ?? '';

    if (isset($_POST['id']) && $_POST['id']) {
        $mdl->id = (int)$_POST['id'];
        $msg = $mdl->update() ? '✔ Producto actualizado.' : '✖ Error al actualizar.';
    } else {
        $msg = $mdl->create() ? '✔ Producto agregado.' : '✖ Error al agregar.';
    }
}
if (isset($_GET['del'])) {
    $mdl->delete((int)$_GET['del']);
    header('Location: inventario.php'); exit;
}
$productos = $mdl->getAll()->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Inventario — FerreSystem Pro</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'views/nav.php'; ?>
<main class="container">
  <h2>Inventario de Productos</h2>
  <?php if ($msg): ?>
    <div class="alert <?= str_contains($msg,'✔')?'success':'error' ?>"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <form method="POST" class="form-card">
    <input type="hidden" name="id" id="edit-id">
    <div class="form-row">
      <input name="nombre"  placeholder="Nombre del producto" required>
      <select name="cat">
        <option value="1">Herramientas</option><option value="2">Electricidad</option>
        <option value="3">Plomería</option>    <option value="4">Pinturas</option>
        <option value="5">Tornillería</option> <option value="6">Madera</option>
      </select>
      <input name="stock"  type="number" placeholder="Stock"   min="0">
      <input name="minimo" type="number" placeholder="Mínimo"  min="0">
      <input name="precio" type="number" placeholder="Precio"  min="0" step="0.01">
      <input name="codigo" placeholder="Código SKU">
      <button type="submit" class="btn-primary">Guardar</button>
    </div>
  </form>

  <table class="data-table">
    <thead>
      <tr><th>ID</th><th>Producto</th><th>Categoría</th>
          <th>Stock</th><th>Mín.</th><th>Precio</th><th>Estado</th><th>Acción</th></tr>
    </thead>
    <tbody>
    <?php foreach ($productos as $p):
        $low = $p['stock'] <= $p['stock_minimo']; ?>
      <tr class="<?= $p['stock']==0?'row-out':($low?'row-low':'') ?>">
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['nombre']) ?></td>
        <td><?= htmlspecialchars($p['categoria']) ?></td>
        <td><?= $p['stock'] ?></td>
        <td><?= $p['stock_minimo'] ?></td>
        <td>$<?= number_format($p['precio'],2) ?></td>
        <td><?= $p['stock']==0?'<span class="badge-out">Sin stock</span>':($low?'<span class="badge-low">Bajo</span>':'<span class="badge-ok">OK</span>') ?></td>
        <td>
          <a href="inventario.php?del=<?= $p['id'] ?>"
             onclick="return confirm('¿Eliminar?')" class="btn-sm danger">Eliminar</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body>
</html>
