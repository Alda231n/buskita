<?php
session_start();
require_once 'db.php';
require_once 'models/User.php';
$db = new Database(); $pdo = $db->getConnection();
$userModel = new User($pdo);

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    // simple check
    if($userModel->findByEmail($email)){
        $error = "Email sudah terdaftar.";
    } else {
        $userModel->register($name,$email,$pass);
        header("Location: login.php"); exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><title>Register</title>
<style>
body{font-family:Arial;background:#f4f6fb;margin:0}
.wrap{max-width:420px;margin:60px auto;background:#fff;padding:18px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.06)}
input{width:100%;padding:8px;margin:8px 0;border:1px solid #ddd;border-radius:4px}
button{background:#0b5ed7;color:#fff;padding:10px 14px;border:none;border-radius:6px;cursor:pointer}
.err{color:#b71c1c}
</style>
</head>
<body>
<div class="wrap">
  <h2>Register</h2>
  <?php if($error) echo "<p class='err'>$error</p>"; ?>
  <form method="post">
    <label>Nama</label>
    <input name="name" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Daftar</button>
  </form>
  <p style="margin-top:10px">Sudah punya akun? <a href="login.php">Login</a></p>
</div>
</body>
</html>
