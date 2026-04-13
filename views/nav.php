<?php $c=basename($_SERVER['PHP_SELF']); function nl($h,$l,$c){$a=$c===$h?' class="active"':''; return "<a href=\"$h\"$a>$l</a>";} ?>
<nav class="main-nav">
  <div class="nav-brand">🔧 FerreSystem Pro</div>
  <div class="nav-links">
    <?=nl('index.php','Dashboard',$c)?><?=nl('inventario.php','Inventario',$c)?>
    <?=nl('ventas.php','Ventas',$c)?><?=nl('reportes.php','Reportes',$c)?>
  </div>
</nav>
