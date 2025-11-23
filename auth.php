<?php require __DIR__.'/lib.php'; require_login(); $msg=''; $errors=[]; ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Usuario</title></head><body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Usuario</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container">
<div class="section">
<div class="row">Conectado como <strong><?php echo safe_text($_SESSION['user']['username']??''); ?></strong></div>
<div class="row"><a class="btn secondary" href="login.php?logout=1">Cerrar sesión</a></div>
</div></div>
</body></html>
