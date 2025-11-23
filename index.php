<?php require __DIR__.'/lib.php'; require_login(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Ejercicios PHP · Hub</title>
<link rel="stylesheet" href="assets/style.css">
<script></script>
</head>
<body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Ejercicios PHP · Hub</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span></div></div></div>
<div class="container">
  <div class="nav-grid">
    <a class="card" href="funciones.php"><div class="card-title">2 Funciones PHP</div><div class="card-desc">strtoupper y strrev</div><div class="row"><button class="btn">Abrir</button></div></a>
    <a class="card" href="hora.php"><div class="card-title">Corregir la hora</div><div class="card-desc">Selecciona zona horaria</div><div class="row"><button class="btn">Abrir</button></div></a>
    <a class="card" href="baloto.php"><div class="card-title">Juego Baloto</div><div class="card-desc">5 balotas y super balota</div><div class="row"><button class="btn">Abrir</button></div></a>
    <a class="card" href="fibo.php"><div class="card-title">Serie Fibonacci</div><div class="card-desc">Genera N términos</div><div class="row"><button class="btn">Abrir</button></div></a>
    <a class="card" href="primos.php"><div class="card-title">Números Primos</div><div class="card-desc">Lista hasta N</div><div class="row"><button class="btn">Abrir</button></div></a>
    <a class="card" href="hosting.php"><div class="card-title">Hosting Gratuito</div><div class="card-desc">Opciones populares</div><div class="row"><button class="btn">Abrir</button></div></a>
    <a class="card" href="empleado.php"><div class="card-title">Cálculo Empleado</div><div class="card-desc">Pago, deducción y neto</div><div class="row"><button class="btn">Abrir</button></div></a>
    <a class="card" href="archivos.php"><div class="card-title">Archivos PHP</div><div class="card-desc">Cuenta líneas y caracteres</div><div class="row"><button class="btn">Abrir</button></div></a>
    <a class="card" href="agenda.php"><div class="card-title">Agenda (MySQL)</div><div class="card-desc">CRUD de contactos</div><div class="row"><button class="btn">Abrir</button></div></a>
  </div>
  
</div>
  
</body>
</html>
