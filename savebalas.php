<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['loginuser']['id'])) {
    header("Location: login.php");
    exit;
}

$user_login_id = (int) $_SESSION['loginuser']['id'];

$komentar_id   = (int) ($_POST['komentar_id'] ?? 0);
$perjalanan_id = (int) ($_POST['perjalanan_id'] ?? 0);
$balasan       = trim($_POST['balasan'] ?? '');

if ($komentar_id <= 0 || $perjalanan_id <= 0 || $balasan === '') {
    header("Location: detail.php?id=" . $perjalanan_id);
    exit;
}

$stmtO = $conn->prepare("SELECT user_id FROM perjalanan WHERE id = ?");
$stmtO->bind_param("i", $perjalanan_id);
$stmtO->execute();
$trip = $stmtO->get_result()->fetch_assoc();
$stmtO->close();

if (!$trip || (int)$trip['user_id'] !== $user_login_id) {
    header("Location: detail.php?id=" . $perjalanan_id);
    exit;
}

$stmt = $conn->prepare("
    UPDATE komentar
    SET balasan = ?, balasan_at = NOW(), balasan_user_id = ?
    WHERE id = ? AND perjalanan_id = ?
");
$stmt->bind_param("siii", $balasan, $user_login_id, $komentar_id, $perjalanan_id);
$stmt->execute();
$stmt->close();

header("Location: detail.php?id=" . $perjalanan_id);
exit;
