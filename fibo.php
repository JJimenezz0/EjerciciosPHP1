<?php require __DIR__.'/lib.php'; require_login(); if(($_POST['action']??'')==='gen'){ $n=(int)($_POST['n']??10); $_SESSION['fibo']=fibonacci(min(max($n,0),1000)); } ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Fibonacci</title></head><body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Serie Fibonacci</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container"><div class="section">
<form method="post"><input type="hidden" name="action" value="gen"><div class="row"><label>Cantidad de términos</label><input type="number" min="1" max="1000" name="n" value="<?php echo safe_text($_POST['n']??'10');?>"></div><div class="row"><button class="btn" type="submit">Generar</button></div></form>
<?php if(!empty($_SESSION['fibo'])): ?><div class="row"><strong>Resultado:</strong> <span class="code"><?php echo safe_text(implode(', ',$_SESSION['fibo']));?></span></div><?php endif; ?>
</div></div>
</body></html>
