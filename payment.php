<?php
session_start();
require_once 'db.php';
require_once 'models/Booking.php';

$db = new Database(); $pdo = $db->getConnection();
$bookModel = new Booking($pdo);

// Accept code param (payment_code) or id
$code = $_GET['code'] ?? null;
$booking = null;
if($code){
    $booking = $bookModel->findByCode($code);
}
if(!$booking){
    echo "Kode pembayaran tidak ditemukan.";
    exit;
}
// Build a payment URL (for QR). In real app this would link to payment gateway.
$paymentUrl = "http://example.com/pay?code=" . urlencode($booking['payment_code']);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Pembayaran - <?=$booking['payment_code']?></title>
<style>
body{font-family:Arial;background:#f4f6fb;margin:0}
.wrap{max-width:540px;margin:40px auto;background:#fff;padding:18px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.06);text-align:center}
.code{font-weight:bold;background:#eef;padding:8px;border-radius:6px;display:inline-block;margin:10px 0}
.qr{margin:12px 0}
.btn{display:inline-block;padding:8px 12px;background:#0b5ed7;color:#fff;text-decoration:none;border-radius:6px}
.note{font-size:14px;color:#333}
</style>
</head>
<body>
<div class="wrap">
  <h2>Pembayaran</h2>
  <p>Kode Pembayaran:</p>
  <div class="code"><?=htmlspecialchars($booking['payment_code'])?></div>

  <p class="note">Total: Rp <?=number_format($booking['price'] ?? 0,0,',','.')?></p>

  <div class="qr">
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?=urlencode($paymentUrl)?>" alt="QR Code">
  </div>

  <p class="note">Scan QR di atas untuk melakukan pembayaran.<br>Setelah transfer, minta admin konfirmasi untuk mengubah status.</p>

  <p><a class="btn" href="history.php">Kembali ke History</a></p>
</div>
</body>
</html>
