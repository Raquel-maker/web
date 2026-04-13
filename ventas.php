<?php
// ventas.php — Punto de Venta
session_start();
require_once 'config/db.php';
require_once 'models/Producto.php';
require_once 'models/Venta.php';

$db      = (new Database())->getConnection();
$prodMdl = new Producto($db);
$ventaMdl= new Venta($db);
$result  = null;

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['items'])) {
    $items = json_decode($_POST['items'], true);
    $cliente = trim($_POST['cliente'] ?? 'Consumidor final');
    if ($items) $result = $ventaMdl->registrar($cliente, $items);
}

$productos = $prodMdl->getAll()->fetchAll(PDO::FETCH_ASSOC);
$historial = $ventaMdl->getHistorial(10);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ventas — FerreSystem Pro</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'views/nav.php'; ?>
<main class="container">
  <h2>Punto de Venta</h2>
  <?php if ($result): ?>
    <div class="alert <?= $result['success']?'success':'error' ?>">
      <?= $result['success']
          ? "✔ Venta #{$result['venta_id']} registrada — Total: \$".number_format($result['total'],2)
          : "✖ ".htmlspecialchars($result['error']) ?>
    </div>
  <?php endif; ?>

  <div class="pos-layout">
    <section class="products-col">
      <input type="text" id="search" placeholder="Buscar producto..." oninput="filtrar(this.value)">
      <div id="product-grid">
        <?php foreach ($productos as $p): if ($p['stock']<=0) continue; ?>
        <div class="prod-card" data-name="<?= strtolower(htmlspecialchars($p['nombre'])) ?>">
          <strong><?= htmlspecialchars($p['nombre']) ?></strong>
          <span class="cat"><?= htmlspecialchars($p['categoria']) ?></span>
          <span class="info">Stock: <?= $p['stock'] ?> | $<?= number_format($p['precio'],2) ?></span>
          <button onclick="add(<?= $p['id'] ?>, '<?= addslashes($p['nombre']) ?>', <?= $p['precio'] ?>, <?= $p['stock'] ?>)">
            Agregar al carrito
          </button>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="cart-col">
      <h3>Carrito</h3>
      <div id="cart-rows"></div>
      <div class="total-line">Total: <strong id="total-display">$0.00</strong></div>
      <form method="POST" onsubmit="return prep()">
        <input type="text" name="cliente" placeholder="Nombre del cliente (opcional)">
        <input type="hidden" name="items" id="items-json">
        <button type="submit" class="btn-primary btn-block">Procesar Venta</button>
      </form>
      <hr>
      <h4>Últimas ventas</h4>
      <table class="data-table mini">
        <thead><tr><th>#</th><th>Cliente</th><th>Total</th><th>Fecha</th></tr></thead>
        <tbody>
        <?php foreach ($historial as $v): ?>
          <tr>
            <td><?= $v['id'] ?></td>
            <td><?= htmlspecialchars($v['cliente']) ?></td>
            <td>$<?= number_format($v['total'],2) ?></td>
            <td><?= date('d/m H:i', strtotime($v['fecha'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </div>

<script>
var cart = {};
function add(id, nombre, precio, maxStock) {
  if (!cart[id]) cart[id] = { producto_id:id, nombre, precio_unitario:precio, cantidad:0, max:maxStock };
  if (cart[id].cantidad < maxStock) cart[id].cantidad++;
  render();
}
function rem(id) {
  if (cart[id]) { cart[id].cantidad--; if (cart[id].cantidad<=0) delete cart[id]; }
  render();
}
function render() {
  var html='', total=0;
  for (var id in cart) {
    var c=cart[id], sub=c.cantidad*c.precio_unitario; total+=sub;
    html+='<div class="cart-row">'
        +'<span>'+c.nombre+'</span>'
        +'<button onclick="rem('+id+')">-</button><span>'+c.cantidad+'</span>'
        +'<button onclick="add('+id+',\''+c.nombre+'\','+c.precio_unitario+','+c.max+')">+</button>'
        +'<span>$'+sub.toFixed(2)+'</span></div>';
  }
  document.getElementById('cart-rows').innerHTML = html||'<p class="empty">Vacío</p>';
  document.getElementById('total-display').textContent = '$'+total.toFixed(2);
}
function filtrar(q) {
  document.querySelectorAll('.prod-card').forEach(function(el){
    el.style.display = el.dataset.name.includes(q.toLowerCase()) ? '' : 'none';
  });
}
function prep() {
  var items=Object.values(cart).filter(function(c){return c.cantidad>0;});
  if (!items.length) { alert('Agrega productos primero'); return false; }
  document.getElementById('items-json').value = JSON.stringify(items);
  return true;
}
</script>
</main>
</body>
</html>
