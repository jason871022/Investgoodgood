<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $id_passport = $_POST['id_passport'];
    $email = $_POST['email'];
    $account = $_POST['account'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = $_POST['phone'];
    $membership_plan = $_POST['membership_plan'];

    if ($password !== $confirm_password) {
    echo "<script>alert('❌ 密碼與確認密碼不一致'); window.location.href='register.php';</script>";
    exit;
}


    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $conn = new mysqli("localhost", "root", "root", "invest_db");

    if ($conn->connect_error) {
        die("❌ 資料庫連線失敗: " . $conn->connect_error);
    }

    $sql = "INSERT INTO users (name, id_passport, email, account, password, phone, membership_plan)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $name, $id_passport, $email, $account, $hashed_password, $phone, $membership_plan);

    if ($stmt->execute()) {
        echo "<script>alert('✅ 註冊成功'); window.location.href='login.php';</script>";
    } else {
        echo "❌ 資料寫入失敗：" . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
