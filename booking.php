<?php
session_start();
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }

require_once 'db.php';
require_once 'models/Bus.php';
require_once 'models/Booking.php';

$db = new Database(); $pdo = $db->getConnection();
$busModel = new Bus($pdo);
$bookModel = new Booking($pdo);
$buses = $busModel->all();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $bus_id = intval($_POST['bus_id']);
    $seat = trim($_POST['seat_number']);
    $pname = trim($_POST['passenger_name']);
    $phone = trim($_POST['phone']);
    $payment_code = $bookModel->create($_SESSION['user']['id'], $bus_id, $seat, $pname, $phone);
    if($payment_code){
        # redirect to payment page
        header("Location: payment.php?code=" . urlencode($payment_code));
        exit;
    } else {
        $error = "Gagal membuat pemesanan.";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><title>Buat Pemesanan</title>
<style>
body{font-family:Arial;background:#f4f6fb;margin:0}
.wrap{max-width:600px;margin:40px auto;background:#fff;padding:18px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.06)}
input,select{width:100%;padding:8px;margin:8px 0;border:1px solid #ddd;border-radius:4px}
button{background:#0b5ed7;color:#fff;padding:10px 14px;border:none;border-radius:6px;cursor:pointer}
.err{color:#b71c1c}
</style>
</head>
<body>
<div class="wrap">
  <h2>Form Pemesanan</h2>
  <?php if(isset($error)) echo "<p class='err'>$error</p>"; ?>
  <form method="post">
    <label>Pilih Bus</label>
    <select name="bus_id" required>
      <?php foreach($buses as $bus): ?>
        <option value="<?=$bus['id']?>"><?=htmlspecialchars($bus['name'].' — '.$bus['route_from'].' → '.$bus['route_to'].' (Rp '.number_format($bus['price'],0,',','.').')')?></option>
      <?php endforeach; ?>
    </select>
    <label>Nama Penumpang</label>
    <input name="passenger_name" required>
    <label>Nomor Kursi (opsional)</label>
    <input name="seat_number">
    <label>No. Telepon</label>
    <input name="phone">
    <button type="submit">Pesan & Lanjut ke Pembayaran</button>
  </form>
</div>
</body>
</html>
