<?php
session_start();
require_once 'db.php';
require_once 'models/Bus.php';

$db = new Database(); $pdo = $db->getConnection();
$busModel = new Bus($pdo);
$buses = $busModel->all();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Pemesanan Bus - Beranda</title>
  <style>
    body{font-family:Arial;margin:0;background:#f4f6fb}
    header{background:#0b5ed7;color:#fff;padding:14px 20px;display:flex;justify-content:space-between;align-items:center}
    header a{color:#fff;text-decoration:none;margin-left:12px}
    .wrap{max-width:980px;margin:20px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.06)}
    table{width:100%;border-collapse:collapse;margin-top:10px}
    th,td{border:1px solid #e6e6e6;padding:10px;text-align:left}
    .btn{display:inline-block;padding:6px 10px;background:#0b5ed7;color:#fff;border-radius:6px;text-decoration:none}
  </style>
</head>
<body>
<header>
  <div><strong>Pemesanan Bus</strong></div>
  <nav>
    <a href="index.php">Beranda</a>
    <?php if(isset($_SESSION['user'])): ?>
      <a href="booking.php">Pesan</a>
      <a href="history.php">History</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>

<div class="wrap">
  <h2>Daftar Bus</h2>
  <table>
    <thead><tr><th>Nama Bus</th><th>Rute</th><th>Jam Berangkat</th><th>Harga</th></tr></thead>
    <tbody>
      <?php foreach($buses as $bus): ?>
      <tr>
        <td><?=htmlspecialchars($bus['name'])?></td>
        <td><?=htmlspecialchars($bus['route_from'])?> → <?=htmlspecialchars($bus['route_to'])?></td>
        <td><?=htmlspecialchars($bus['depart_time'])?></td>
        <td>Rp <?=number_format($bus['price'],0,',','.')?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p style="margin-top:12px;">
    <?php if(isset($_SESSION['user'])): ?>
      <a class="btn" href="booking.php">Pesan Sekarang</a>
    <?php else: ?>
      <a class="btn" href="login.php">Login untuk memesan</a>
    <?php endif; ?>
  </p>
</div>
</body>
</html>
