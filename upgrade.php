<?php
session_start();
if (!isset($_SESSION['user']) || !isset($_POST['new_plan'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "root", "invest_db");
if ($conn->connect_error) {
    die("連線失敗：" . $conn->connect_error);
}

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
$conn->close();
?>
