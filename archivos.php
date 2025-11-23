<?php require __DIR__.'/lib.php'; require_login(); if(($_POST['action']??'')==='upload'){ if(!empty($_FILES['archivo']['tmp_name'])){ $tmp=$_FILES['archivo']['tmp_name']; $content=@file_get_contents($tmp); if($content!==false){ $_SESSION['file_info']=['lineas'=>substr_count($content,"\n")+1,'caracteres'=>strlen($content)]; } } } ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Archivos</title></head><body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Ejercicio con Archivos</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container"><div class="section">
<form method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="upload"><div class="row"><input type="file" name="archivo" accept=".txt"></div><div class="row"><button class="btn" type="submit">Procesar</button></div></form>
<?php if(!empty($_SESSION['file_info'])): $fi=$_SESSION['file_info']; ?><div class="row"><strong>Líneas:</strong> <span class="code"><?php echo (int)$fi['lineas'];?></span> · <strong>Caracteres:</strong> <span class="code"><?php echo (int)$fi['caracteres'];?></span></div><?php endif; ?>
</div></div>
</body></html>
