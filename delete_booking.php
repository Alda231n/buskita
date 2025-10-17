<?php
// optional shortcut if you prefer direct delete page
session_start();
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }
require_once 'db.php';
require_once 'models/Booking.php';
$db = new Database(); $pdo = $db->getConnection();
$bookModel = new Booking($pdo);
$id = intval($_GET['id'] ?? 0);
$b = $bookModel->find($id);
if($b && ($_SESSION['user']['role'] == 'admin' || $b['user_id'] == $_SESSION['user']['id'])){
    $bookModel->delete($id);
}
header("Location: history.php");
