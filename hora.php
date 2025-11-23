<?php require __DIR__.'/lib.php'; require_login(); if(($_POST['action']??'')==='set_tz'){ $_SESSION['tz']=$_POST['timezone']??'America/Bogota'; @date_default_timezone_set($_SESSION['tz']); } ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Hora</title></head><body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Corregir la hora</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container"><div class="section">
<form method="post"><input type="hidden" name="action" value="set_tz">
<div class="row"><label>Zona horaria</label><select name="timezone">
<?php $zones=['America/Bogota','America/Mexico_City','America/Lima','America/Guayaquil','America/Buenos_Aires','Europe/Madrid','UTC']; $cur=date_default_timezone_get(); foreach($zones as $z){ echo '<option value="'.safe_text($z).'" '.($z===$cur?'selected':'').'>'.safe_text($z)."</option>"; } ?>
</select></div>
<div class="row"><button class="btn" type="submit">Actualizar</button></div>
</form>
<div class="row">Actual: <span class="code"><?php echo safe_text(date_default_timezone_get());?></span> · Hora: <span class="code"><?php echo date('Y-m-d H:i:s');?></span></div>
</div></div>
</body></html>
