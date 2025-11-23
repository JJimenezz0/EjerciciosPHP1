<?php require __DIR__.'/lib.php'; require_login(); $msg=''; $errors=[]; $uri=$_POST['mongo_uri']??($_SESSION['mongo_uri']??'mongodb://127.0.0.1:27017'); $_SESSION['mongo_uri']=$uri; if(in_array(($_POST['action']??''),['add','del','upd'])){ if(!mongo_available()){ $errors[]='Extensión MongoDB no disponible.'; } else { $mgr=mongo_manager($uri); if(!$mgr){ $errors[]='No se pudo conectar.'; } else { if($_POST['action']==='add'){ $doc=['nombre'=>trim($_POST['a_nombre']??''),'telefono'=>trim($_POST['a_telefono']??''),'celular'=>trim($_POST['a_celular']??''),'email'=>trim($_POST['a_email']??''),'created_at'=>new MongoDB\BSON\UTCDateTime()]; $id=mongo_insert_agenda($mgr,$doc); $msg=$id?'Contacto agregado.':'No se pudo agregar.'; } if($_POST['action']==='del'){ $ok=($_POST['d_id']??'')?mongo_delete_agenda($mgr,$_POST['d_id']):false; $msg=$ok?'Contacto eliminado.':'No se pudo eliminar.'; } if($_POST['action']==='upd'){ $id=$_POST['u_id']??''; $f=['nombre'=>trim($_POST['u_nombre']??''),'telefono'=>trim($_POST['u_telefono']??''),'celular'=>trim($_POST['u_celular']??''),'email'=>trim($_POST['u_email']??'')]; foreach($f as $k=>$v) if($v==='') unset($f[$k]); $ok=($id && $f)?mongo_update_agenda($mgr,$id,$f):false; $msg=$ok?'Contacto actualizado.':'No se pudo actualizar.'; } } } } $rows=[]; if(mongo_available()){ $m=mongo_manager($uri); if($m){ $rows=mongo_list_agenda($m); } } ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Agenda MongoDB</title></head><body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">CRUD Agenda (MongoDB)</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span> <a class="btn" style="margin-left:8px" href="index.php">Inicio</a></div></div></div>
<div class="container">
<?php if($msg): ?><div class="notice"><?php echo safe_text($msg);?></div><?php endif; ?>
<?php foreach(($errors??[]) as $e): ?><div class="notice"><?php echo safe_text($e);?></div><?php endforeach; ?>
<div class="section">
<form method="post" class="row"><label>URI MongoDB</label><input type="text" name="mongo_uri" value="<?php echo safe_text($uri);?>"></form>
<div style="display:flex;gap:16px;flex-wrap:wrap">
<div style="flex:1;min-width:260px">
<h3>Crear contacto</h3>
<form method="post"><input type="hidden" name="action" value="add"><input type="hidden" name="mongo_uri" value="<?php echo safe_text($uri);?>"><label>Nombre</label><input type="text" name="a_nombre" required><label>Teléfono</label><input type="text" name="a_telefono"><label>Celular</label><input type="text" name="a_celular"><label>Email</label><input type="email" name="a_email"><div class="row"><button class="btn" type="submit" <?php echo mongo_available()? '' : 'disabled'; ?>>Agregar</button></div></form>
</div>
<div style="flex:2;min-width:300px">
<h3>Contactos</h3>
<?php if(!empty($rows)): ?>
<table class="table"><thead><tr><th>_id</th><th>Nombre</th><th>Teléfono</th><th>Celular</th><th>Email</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($rows as $doc): ?>
<tr>
<td><?php echo safe_text((string)$doc->_id);?></td>
<td><?php echo safe_text($doc->nombre ?? '');?></td>
<td><?php echo safe_text($doc->telefono ?? '');?></td>
<td><?php echo safe_text($doc->celular ?? '');?></td>
<td><?php echo safe_text($doc->email ?? '');?></td>
<td>
<form method="post" style="display:inline-block"><input type="hidden" name="action" value="del"><input type="hidden" name="mongo_uri" value="<?php echo safe_text($uri);?>"><input type="hidden" name="d_id" value="<?php echo safe_text((string)$doc->_id);?>"><button class="btn secondary" type="submit" <?php echo mongo_available()? '' : 'disabled'; ?>>Eliminar</button></form>
</td>
</tr>
<tr><td colspan="6">
<form method="post" style="display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end"><input type="hidden" name="action" value="upd"><input type="hidden" name="mongo_uri" value="<?php echo safe_text($uri);?>"><input type="hidden" name="u_id" value="<?php echo safe_text((string)$doc->_id);?>">
<div><label class="small">Nombre</label><input type="text" name="u_nombre" value="<?php echo safe_text($doc->nombre ?? '');?>"></div>
<div><label class="small">Teléfono</label><input type="text" name="u_telefono" value="<?php echo safe_text($doc->telefono ?? '');?>"></div>
<div><label class="small">Celular</label><input type="text" name="u_celular" value="<?php echo safe_text($doc->celular ?? '');?>"></div>
<div><label class="small">Email</label><input type="email" name="u_email" value="<?php echo safe_text($doc->email ?? '');?>"></div>
<button class="btn" type="submit" <?php echo mongo_available()? '' : 'disabled'; ?>>Actualizar</button>
</form>
</td></tr>
<?php endforeach; ?>
</tbody></table>
<?php else: ?><div class="small">No hay registros o no disponible.</div><?php endif; ?>
</div>
</div>
</div>
</div>
</body></html>
