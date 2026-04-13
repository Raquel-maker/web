<?php
// index.php — Dashboard principal
session_start();
require_once 'config/db.php';
require_once 'models/Producto.php';
require_once 'models/Venta.php';

$db      = (new Database())->getConnection();
$prodMdl = new Producto($db);
$ventaMdl= new Venta($db);

$productos  = $prodMdl->getAll()->fetchAll(PDO::FETCH_ASSOC);
$bajoStock  = $prodMdl->getBajoStock()->fetchAll(PDO::FETCH_ASSOC);
$ventas     = $ventaMdl->getHistorial(5);

$stmt = $db->query("SELECT SUM(total) as total_dia FROM ventas WHERE DATE(fecha)=CURDATE()");
$totalDia = $stmt->fetchColumn() ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard — FerreSystem Pro</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'views/nav.php'; ?>
<main class="container">
  <h2>Dashboard</h2>
  <div class="metrics-grid">
    <div class="metric-card"><div class="mc-label">Productos</div>
      <div class="mc-value"><?= count($productos) ?></div></div>
    <div class="metric-card green"><div class="mc-label">Ventas hoy</div>
      <div class="mc-value">$<?= number_format($totalDia,2) ?></div></div>
    <div class="metric-card orange"><div class="mc-label">Stock bajo</div>
      <div class="mc-value"><?= count($bajoStock) ?></div></div>
    <div class="metric-card"><div class="mc-label">Categorías</div>
      <div class="mc-value"><?= count(array_unique(array_column($productos,'categoria'))) ?></div></div>
  </div>

  <?php if ($bajoStock): ?>
  <div class="alert error" style="margin-bottom:1rem">
    ⚠ <?= count($bajoStock) ?> producto(s) con stock bajo o agotado.
    <a href="inventario.php">Ver inventario →</a>
  </div>
  <?php endif; ?>

  <div style="display:grid;grid-template-columns:2fr 1fr;gap:14px">
    <div>
      <h3>Inventario reciente</h3>
      <table class="data-table">
        <thead><tr><th>Producto</th><th>Categoría</th><th>Stock</th><th>Precio</th><th>Estado</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($productos,0,8) as $p):
            $low=$p['stock']<=$p['stock_minimo']; ?>
          <tr class="<?= $p['stock']==0?'row-out':($low?'row-low':'') ?>">
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['categoria']) ?></td>
            <td><?= $p['stock'] ?></td>
            <td>$<?= number_format($p['precio'],2) ?></td>
            <td><?= $p['stock']==0?'<span class="badge-out">Sin stock</span>':($low?'<span class="badge-low">Bajo</span>':'<span class="badge-ok">OK</span>') ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div>
      <h3>Últimas ventas</h3>
      <table class="data-table">
        <thead><tr><th>Cliente</th><th>Total</th></tr></thead>
        <tbody>
        <?php foreach ($ventas as $v): ?>
          <tr><td><?= htmlspecialchars($v['cliente']) ?></td>
              <td style="color:#1D9E75;font-weight:500">$<?= number_format($v['total'],2) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

<style>
.metrics-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:1.25rem}
.metric-card{background:#F1EFE8;border-radius:8px;padding:.85rem 1rem}
.metric-card.green .mc-value{color:#1D9E75}
.metric-card.orange .mc-value{color:#D85A30}
.mc-label{font-size:12px;color:#5F5E5A;margin-bottom:4px}
.mc-value{font-size:24px;font-weight:500}
</style>
</main>
</body>
</html>
