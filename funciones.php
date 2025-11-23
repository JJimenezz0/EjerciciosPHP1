<?php require __DIR__.'/lib.php'; require_login(); ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>2 Funciones PHP</title></head><body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">2 Funciones PHP</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container">
<?php if(($_POST['action']??'')==='demo'){ $texto=$_POST['texto']??''; $_SESSION['fn_demo']=['mayus'=>strtoupper($texto),'reverso'=>strrev($texto)]; } ?>
<div class="section">
<form method="post">
<input type="hidden" name="action" value="demo">
<div class="row"><label>Texto</label><input type="text" name="texto" value="<?php echo safe_text($_POST['texto']??'');?>"></div>
<div class="row"><button class="btn" type="submit">Aplicar funciones</button></div>
</form>
<?php if(!empty($_SESSION['fn_demo'])): ?><div class="row"><strong>Mayúsculas:</strong> <span class="code"><?php echo safe_text($_SESSION['fn_demo']['mayus']);?></span></div><div class="row"><strong>Reverso:</strong> <span class="code"><?php echo safe_text($_SESSION['fn_demo']['reverso']);?></span></div><?php endif; ?>
</div>
</div>
</body></html>
