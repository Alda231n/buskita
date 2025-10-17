<?php
session_start();
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }

require_once 'db.php';
require_once 'models/Booking.php';

$db = new Database(); $pdo = $db->getConnection();
$bookModel = new Booking($pdo);
$bookings = $bookModel->getByUser($_SESSION['user']['id']);

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    // additional check: ensure the booking belongs to user (security)
    $b = $bookModel->find($id);
    if($b && $b['user_id'] == $_SESSION['user']['id']){
        $bookModel->delete($id);
    }
    header("Location: history.php"); exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><title>History Pemesanan</title>
<style>
body{font-family:Arial;background:#f4f6fbg;margin:0}
.wrap{max-width:980px;margin:20px auto;background:#fff;padding:18px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.06)}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #e6e6e6;padding:10px;text-align:left}
.btn{background:#0b5ed7;color:#fff;padding:6px 10px;border-radius:6px;text-decoration:none}
.del{background:#d9534f}
</style>
</head>
<body>
<div class="wrap">
  <h2>History Pemesanan</h2>

  <!-- Tombol Kembali -->
  <a href="index.php" class="back-btn" style="display:inline-block;margin-bottom:10px;background:#6c757d;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none">← Kembali</a>

  <?php if(empty($bookings)): ?>
    <p>Belum ada pemesanan.</p>
  <?php else: ?>
  <table>
    <thead><tr><th>ID</th><th>Bus</th><th>Rute</th><th>Penumpang</th><th>Kursi</th><th>No HP</th><th>Status</th><th>Payment</th><th>Tanggal</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php foreach($bookings as $b): ?>
      <tr>
        <td><?=$b['id']?></td>
        <td><?=htmlspecialchars($b['bus_name'])?></td>
        <td><?=htmlspecialchars($b['route_from'].' → '.$b['route_to'])?></td>
        <td><?=htmlspecialchars($b['passenger_name'])?></td>
        <td><?=htmlspecialchars($b['seat_number'])?></td>
        <td><?=htmlspecialchars($b['phone'])?></td>
        <td><?=htmlspecialchars($b['status'])?></td>
        <td><?=htmlspecialchars($b['payment_status'])?> <?php if($b['payment_code']): ?><br><a href="payment.php?code=<?=$b['payment_code']?>">Lihat Pembayaran</a><?php endif; ?></td>
        <td><?=htmlspecialchars($b['created_at'])?></td>
        <td>
          <?php if($_SESSION['user']['role'] == 'admin'): ?>
            <a class="btn" href="edit_booking.php?id=<?=$b['id']?>">Edit</a>
          <?php endif; ?>
          <a class="btn del" href="history.php?delete=<?=$b['id']?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
</body>
</html>
