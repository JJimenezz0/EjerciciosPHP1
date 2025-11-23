<?php require __DIR__.'/lib.php'; require_login(); if(($_POST['action']??'')==='gen'){ $n=(int)($_POST['n']??100); $_SESSION['primos']=primes_up_to(min(max($n,0),100000)); } ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Primos</title></head><body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Números Primos</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container"><div class="section">
<form method="post"><input type="hidden" name="action" value="gen"><div class="row"><label>Listar primos hasta N</label><input type="number" min="2" max="100000" name="n" value="<?php echo safe_text($_POST['n']??'100');?>"></div><div class="row"><button class="btn" type="submit">Calcular</button></div></form>
<?php if(!empty($_SESSION['primos'])): ?><div class="row small">Se muestran los primeros 1000.</div><div class="row"><strong>Total:</strong> <?php echo count($_SESSION['primos']);?></div><div class="row" style="max-height:220px;overflow:auto"><span class="code"><?php echo safe_text(implode(', ',array_slice($_SESSION['primos'],0,1000)));?></span></div><?php endif; ?>
</div></div>
</body></html>
