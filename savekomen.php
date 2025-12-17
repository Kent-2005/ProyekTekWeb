<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['loginuser']['id'])) {
    header("Location: login.php");
    exit;
}

$user_id       = (int) $_SESSION['loginuser']['id'];
$perjalanan_id = (int) ($_POST['perjalanan_id'] ?? 0);
$komentar      = trim($_POST['komentar'] ?? '');

if ($perjalanan_id <= 0 || $komentar === '') {
    header("Location: detail.php?id=" . $perjalanan_id);
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO komentar (perjalanan_id, user_id, komentar, created_at)
    VALUES (?, ?, ?, NOW())
");
$stmt->bind_param("iis", $perjalanan_id, $user_id, $komentar);
$stmt->execute();
$stmt->close();

header("Location: detail.php?id=" . $perjalanan_id);
exit;
