<?php
session_start();
if (!isset($_SESSION['user']) || !isset($_POST['new_plan'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/db.php';

$new_plan = $_POST['new_plan'];
$account = $_SESSION['user'];

$stmt = $conn->prepare("UPDATE users SET membership_plan = ? WHERE account = ?");
$stmt->bind_param("ss", $new_plan, $account);
if ($stmt->execute()) {
    echo "<script>alert('✅ 升級成功！您已成為 $new_plan 會員'); window.location.href='member.php';</script>";
} else {
    echo "<script>alert('❌ 升級失敗，請稍後再試'); window.location.href='subscribe.php';</script>";
}

$stmt->close();
// 注意：不在此關閉 $conn，因為 payment.php 會 include 本檔後繼續使用同一連線
?>
