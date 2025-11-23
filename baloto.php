<?php require __DIR__.'/lib.php'; require_login(); if(($_POST['action']??'')==='gen'){ $_SESSION['baloto']=baloto(); } ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Baloto</title></head><body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Juego del Baloto</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container"><div class="section">
<form method="post"><input type="hidden" name="action" value="gen"><button class="btn" type="submit">Generar</button></form>
<?php if(!empty($_SESSION['baloto'])): list($n,$s)=$_SESSION['baloto']; ?><div class="row"><strong>Balotas:</strong> <span class="code"><?php echo safe_text(implode(', ',$n));?></span></div><div class="row"><strong>Super balota:</strong> <span class="code"><?php echo safe_text((string)$s);?></span></div><?php endif; ?>
</div></div>
</body></html>
