<?php
session_start();
if(!isset($_SESSION['user'])){ 
    header("Location: login.php"); 
    exit; 
}

// Cek apakah user adalah admin
if($_SESSION['user']['role'] != 'admin'){
    header("Location: history.php");
    exit;
}

require_once 'db.php';
require_once 'models/Booking.php';
require_once 'models/Bus.php';

$db = new Database(); 
$pdo = $db->getConnection();
$bookModel = new Booking($pdo);
$busModel = new Bus($pdo);

$id = intval($_GET['id'] ?? 0);
$booking = $bookModel->find($id);
if(!$booking){ 
    header("Location: history.php"); 
    exit; 
}
$buses = $busModel->all();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $seat = trim($_POST['seat_number']);
    $pname = trim($_POST['passenger_name']);
    $phone = trim($_POST['phone']);
    $status = $_POST['status'];
    $bookModel->update($id, $seat, $pname, $phone, $status);
    // optionally update payment_status if status set to confirmed/success
    if($status === 'confirmed'){
        $bookModel->updatePaymentStatusByCode($booking['payment_code'], 'success');
    }
    header("Location: history.php"); 
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Edit Tiket (Admin)</title>
<style>
body {
  font-family: Arial;
  background: #f4f6fb;
  margin: 0;
}
.wrap {
  max-width: 520px;
  margin: 40px auto;
  background: #fff;
  padding: 18px;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,.06);
}
input, select {
  width: 100%;
  padding: 8px;
  margin: 8px 0;
  border: 1px solid #ddd;
  border-radius: 4px;
}
button {
  background: #0b5ed7;
  color: #fff;
  padding: 10px 14px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
.back-btn {
  display: inline-block;
  background: #6c757d;
  color: #fff;
  padding: 8px 14px;
  border-radius: 6px;
  text-decoration: none;
  margin-bottom: 10px;
}
</style>
</head>
<body>
<div class="wrap">
  <a href="history.php" class="back-btn">← Kembali</a>
  <h2>Edit Tiket #<?=$booking['id']?></h2>

  <form method="post">
    <label>Nama Penumpang</label>
    <input name="passenger_name" value="<?=htmlspecialchars($booking['passenger_name'])?>" required>

    <label>Nomor Kursi</label>
    <input name="seat_number" value="<?=htmlspecialchars($booking['seat_number'])?>">

    <label>No. Telepon</label>
    <input name="phone" value="<?=htmlspecialchars($booking['phone'])?>">

    <label>Status Tiket</label>
    <select name="status">
      <option value="pending" <?=$booking['status']=='pending'?'selected':''?>>Pending</option>
      <option value="confirmed" <?=$booking['status']=='confirmed'?'selected':''?>>Confirmed</option>
      <option value="cancelled" <?=$booking['status']=='cancelled'?'selected':''?>>Cancelled</option>
    </select>

    <button type="submit">Simpan Perubahan</button>
  </form>
</div>
</body>
</html>
