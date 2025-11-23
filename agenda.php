<?php
require __DIR__.'/lib.php';
require_login();
$msg=''; $errors=[];
// asegurar tablas
$mysqli = ensure_mysql($DB_HOST,$DB_USER,$DB_PASS,$DB_NAME);
if (is_string($mysqli)) { $errors[] = $mysqli; $mysqli = null; }

$act = $_POST['action'] ?? '';
if ($mysqli) {
  if ($act === 'add') {
    $nombre = trim($_POST['nombre']??'');
    $telefono = trim($_POST['telefono']??'');
    $celular = trim($_POST['celular']??'');
    $email = trim($_POST['email']??'');
    if ($nombre==='') { $errors[]='El nombre es obligatorio.'; }
    else {
      $st = $mysqli->prepare('INSERT INTO contacts (nombre,telefono,celular,email) VALUES (?,?,?,?)');
      if ($st && $st->bind_param('ssss',$nombre,$telefono,$celular,$email) && $st->execute()) { $msg='Contacto agregado.'; } else { $errors[]='Error al agregar contacto.'; }
      if ($st) $st->close();
    }
  }
  if ($act === 'del') {
    $id = (int)($_POST['id']??0);
    if ($id>0) {
      $st = $mysqli->prepare('DELETE FROM contacts WHERE id=? LIMIT 1');
      if ($st && $st->bind_param('i',$id) && $st->execute()) { $msg='Contacto eliminado.'; } else { $errors[]='No se pudo eliminar.'; }
      if ($st) $st->close();
    }
  }
  if ($act === 'upd') {
    $id = (int)($_POST['id']??0);
    $nombre = trim($_POST['nombre']??'');
    $telefono = trim($_POST['telefono']??'');
    $celular = trim($_POST['celular']??'');
    $email = trim($_POST['email']??'');
    if ($id>0) {
      $st = $mysqli->prepare('UPDATE contacts SET nombre=?, telefono=?, celular=?, email=? WHERE id=?');
      if ($st && $st->bind_param('ssssi',$nombre,$telefono,$celular,$email,$id) && $st->execute()) { $msg='Contacto actualizado.'; } else { $errors[]='No se pudo actualizar.'; }
      if ($st) $st->close();
    }
  }
}

// listar
$rows = [];
if ($mysqli) {
  $res = $mysqli->query('SELECT id,nombre,telefono,celular,email,created_at FROM contacts ORDER BY id DESC');
  if ($res) { while($r=$res->fetch_assoc()){ $rows[]=$r; } $res->close(); }
}
if ($mysqli) { $mysqli->close(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Agenda (MySQL)</title>
<link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Agenda (MySQL)</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container">
<?php if($msg): ?><div class="notice"><?php echo safe_text($msg);?></div><?php endif; ?>
<?php foreach($errors as $e): ?><div class="notice"><?php echo safe_text($e);?></div><?php endforeach; ?>
<div class="section">
  <h3>Crear contacto</h3>
  <form method="post" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;align-items:end">
    <input type="hidden" name="action" value="add" />
    <div><label>Nombre</label><input type="text" name="nombre" required /></div>
    <div><label>Teléfono</label><input type="text" name="telefono" /></div>
    <div><label>Celular</label><input type="text" name="celular" /></div>
    <div><label>Email</label><input type="email" name="email" /></div>
    <div><button class="btn" type="submit">Agregar</button></div>
  </form>
</div>
<div class="section" style="margin-top:14px">
  <h3>Contactos</h3>
  <?php if ($rows): ?>
  <table class="table">
    <thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Celular</th><th>Email</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
      <tr>
        <td><?php echo (int)$r['id'];?></td>
        <td><?php echo safe_text($r['nombre']);?></td>
        <td><?php echo safe_text($r['telefono']);?></td>
        <td><?php echo safe_text($r['celular']);?></td>
        <td><?php echo safe_text($r['email']);?></td>
        <td>
          <form method="post" style="display:inline-block">
            <input type="hidden" name="action" value="del" />
            <input type="hidden" name="id" value="<?php echo (int)$r['id'];?>" />
            <button class="btn secondary" type="submit">Eliminar</button>
          </form>
        </td>
      </tr>
      <tr><td colspan="6">
        <form method="post" style="display:flex;gap:8px;flex-wrap:wrap;align-items:end">
          <input type="hidden" name="action" value="upd" />
          <input type="hidden" name="id" value="<?php echo (int)$r['id'];?>" />
          <div><label class="small">Nombre</label><input type="text" name="nombre" value="<?php echo safe_text($r['nombre']);?>" /></div>
          <div><label class="small">Teléfono</label><input type="text" name="telefono" value="<?php echo safe_text($r['telefono']);?>" /></div>
          <div><label class="small">Celular</label><input type="text" name="celular" value="<?php echo safe_text($r['celular']);?>" /></div>
          <div><label class="small">Email</label><input type="email" name="email" value="<?php echo safe_text($r['email']);?>" /></div>
          <button class="btn" type="submit">Actualizar</button>
        </form>
      </td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <div class="small">No hay contactos.</div>
  <?php endif; ?>
</div>
</div>
</body>
</html>
