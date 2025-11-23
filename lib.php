<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['tz'])) { $_SESSION['tz'] = 'America/Bogota'; }
@date_default_timezone_set($_SESSION['tz']);
function safe_text($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
$DB_HOST='127.0.0.1'; $DB_USER='root'; $DB_PASS=''; $DB_NAME='ejercicios';
function db_connect_root($host,$user,$pass){ $m=@new mysqli($host,$user,$pass); if($m->connect_errno) return null; return $m; }
function db_connect_app($host,$user,$pass,$db){ $m=@new mysqli($host,$user,$pass,$db); if($m->connect_errno) return null; return $m; }
function ensure_mysql($host,$user,$pass,$db){
  $r=db_connect_root($host,$user,$pass);
  if(!$r) return 'No se pudo conectar a MySQL.';
  $r->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
  $r->close();
  $a=db_connect_app($host,$user,$pass,$db);
  if(!$a) return 'No se pudo abrir la base de datos.';
  $a->query("CREATE TABLE IF NOT EXISTS users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  $a->query("CREATE TABLE IF NOT EXISTS contacts(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    telefono VARCHAR(40) NULL,
    celular VARCHAR(40) NULL,
    email VARCHAR(120) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  return $a;
}
function hash_pass($p){ return password_hash($p, PASSWORD_DEFAULT); }
function verify_pass($p,$h){ return password_verify($p,$h); }
function fibonacci($n){ $r=[]; if($n<=0) return $r; $a=0;$b=1; for($i=0;$i<$n;$i++){ $r[]=$a; $t=$a+$b; $a=$b; $b=$t; } return $r; }
function primes_up_to($n){ $n=(int)$n; if($n<2) return []; $s=array_fill(0,$n+1,true); $s[0]=$s[1]=false; for($p=2;$p*$p<=$n;$p++){ if($s[$p]) for($i=$p*$p;$i<=$n;$i+=$p) $s[$i]=false; } $r=[]; for($i=2;$i<=$n;$i++) if($s[$i]) $r[]=$i; return $r; }
function baloto(){ $nums=[]; while(count($nums)<5){ $x=rand(1,43); if(!in_array($x,$nums)) $nums[]=$x; } sort($nums); $super=rand(1,16); return [$nums,$super]; }

// Auth helpers
function current_user(){ return $_SESSION['user'] ?? null; }
function require_login(){
  if (!current_user()) {
    header('Location: login.php');
    exit;
  }
}
