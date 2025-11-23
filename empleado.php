<?php require __DIR__.'/lib.php'; require_login(); if(($_POST['action']??'')==='calc'){ $nombre=trim($_POST['nombre']??''); $horas=(float)($_POST['horas']??0); $precio=(float)($_POST['precio']??0); $ded=$_POST['deduccion']??''; $tasa=['ninos'=>0.05,'abuelos'=>0.07,'incapacitados'=>0.03][$ded]??0.0; $br=$horas*$precio; $de=$br*$tasa; $ne=$br-$de; $_SESSION['calc']=['nombre'=>$nombre,'horas'=>$horas,'precio'=>$precio,'opcion'=>$ded,'pago_bruto'=>$br,'deduccion'=>$de,'pago_neto'=>$ne]; } ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Empleado</title></head><body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Cálculo Empleado</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container"><div class="section">
<form method="post"><input type="hidden" name="action" value="calc">
<div class="row"><label>Nombre</label><input type="text" name="nombre" required></div>
<div class="row"><label>Horas trabajadas</label><input type="number" step="0.01" name="horas" required></div>
<div class="row"><label>Precio por hora</label><input type="number" step="0.01" name="precio" required></div>
<div class="row"><label>Deducción</label><select name="deduccion" required><option value="ninos">Niños (5%)</option><option value="abuelos">Abuelos (7%)</option><option value="incapacitados">Incapacitados (3%)</option></select></div>
<div class="row"><button class="btn" type="submit">Calcular</button></div>
</form>
<?php if(!empty($_SESSION['calc'])): $c=$_SESSION['calc']; ?><div class="row"><strong>Pago Bruto:</strong> <span class="code"><?php echo number_format($c['pago_bruto'],2);?></span></div><div class="row"><strong>Deducción:</strong> <span class="code"><?php echo number_format($c['deduccion'],2);?></span></div><div class="row"><strong>Neto:</strong> <span class="code"><?php echo number_format($c['pago_neto'],2);?></span></div><div class="row small">Opción: <?php echo safe_text($c['opcion']);?></div><?php endif; ?>
</div></div>
</body></html>
