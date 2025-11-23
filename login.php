<?php
require __DIR__.'/lib.php';
$msg=''; $errors=[];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  $mysqli = ensure_mysql($DB_HOST,$DB_USER,$DB_PASS,$DB_NAME);
  if (is_string($mysqli)) { $errors[]=$mysqli; }
  else {
    $user = trim($_POST['username']??'');
    $pass = $_POST['password']??'';
    if ($_POST['action']=== 'register') {
      if ($user===''||$pass==='') { $errors[]='Usuario y contraseña requeridos.'; }
      else { $st=$mysqli->prepare('INSERT INTO users (username,password) VALUES(?,?)');
        if ($st){ $hp=hash_pass($pass); 
          if($st->bind_param('ss',$user,$hp) && $st->execute()){ $msg='Registro exitoso. Inicia sesión.'; }
          else { $errors[]='No se pudo registrar (¿usuario existente?).'; if ($mysqli->errno) { $errors[]='MySQL: '.$mysqli->errno.' '.$mysqli->error; } }
          $st->close(); 
        }
        else { $errors[]='Error preparando la consulta.'; }
      }
    } else if ($_POST['action']==='login') {
      if ($user===''||$pass==='') { $errors[]='Usuario y contraseña requeridos.'; }
      else {
        $st=$mysqli->prepare('SELECT id,password FROM users WHERE username=? LIMIT 1');
        if ($st){ 
          $st->bind_param('s',$user);
          $st->execute();
          if (method_exists($st, 'get_result')) {
            $res = $st->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            if ($row && verify_pass($pass, $row['password'])) {
              session_regenerate_id(true);
              $_SESSION['user']=['id'=>$row['id'],'username'=>$user];
              header('Location: index.php');
              exit;
            } else {
              $errors[]='Credenciales inválidas.';
            }
          } else {
            // Fallback sin mysqlnd
            $st->bind_result($uid,$hp);
            if ($st->fetch() && verify_pass($pass,$hp)) {
              session_regenerate_id(true);
              $_SESSION['user']=['id'=>$uid,'username'=>$user];
              header('Location: index.php');
              exit;
            } else {
              $errors[]='Credenciales inválidas.';
            }
          }
          $st->close();
        } else { $errors[]='Error preparando la consulta.'; }
      }
    }
    $mysqli->close();
  }
}
if (isset($_GET['logout'])) { unset($_SESSION['user']); header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Acceso</title>
<link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<div class="header"><div class="header-inner"><div class="brand"><div class="badge">APP</div><div class="title">Acceso</div></div><div style="margin-left:auto">Zona: <span class="time-chip"><?php echo safe_text(date_default_timezone_get()); ?></span> · <span class="time-chip"><?php echo date('Y-m-d H:i:s'); ?></span></div></div></div>
<div class="container">
<?php if($msg): ?><div class="notice"><?php echo safe_text($msg);?></div><?php endif; ?>
<?php foreach($errors as $e): ?><div class="notice"><?php echo safe_text($e);?></div><?php endforeach; ?>
<div class="section" style="display:flex;gap:16px;flex-wrap:wrap">
<form method="post" style="flex:1;min-width:260px">
  <h3>Iniciar sesión</h3>
  <input type="hidden" name="action" value="login" />
  <label>Usuario</label><input type="text" name="username" required />
  <label>Contraseña</label><input type="password" name="password" required />
  <div class="row"><button class="btn" type="submit">Entrar</button></div>
</form>
<form method="post" style="flex:1;min-width:260px">
  <h3>Registro</h3>
  <input type="hidden" name="action" value="register" />
  <label>Usuario</label><input type="text" name="username" required />
  <label>Contraseña</label><input type="password" name="password" required />
  <div class="row"><button class="btn secondary" type="submit">Registrarse</button></div>
</form>
</div>
</div>
</body>
</html>
