<?php require __DIR__.'/lib.php'; require_login(); ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Hosting Gratuito</title></head><body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Hosting Gratuito</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container"><div class="section">
<ul>
<li><a target="_blank" href="https://www.000webhost.com/">000webhost</a></li>
<li><a target="_blank" href="https://www.infinityfree.com/">InfinityFree</a></li>
<li><a target="_blank" href="https://rockcontent.com/es/blog/hostings-gratuitos/">Artículo: Hostings gratuitos</a></li>
</ul>
<div class="row small">Pega aquí la URL de tu hosting si quieres guardarla visualmente.</div>
<form method="post"><input type="text" name="hosting_url" placeholder="https://tu-sitio.000webhostapp.com" value="<?php echo safe_text($_POST['hosting_url']??''); ?>" style="width:100%"></form>
</div></div>
</body></html>
