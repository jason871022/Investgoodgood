<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input = $_POST['email']; // 這裡其實是帳號或 email
    $password = $_POST['password'];

    $conn = new mysqli("localhost", "root", "root", "invest_db");
    if ($conn->connect_error) {
        die("連線失敗：" . $conn->connect_error);
    }

    // 允許用帳號或 email 登入
    $sql = "SELECT * FROM users WHERE account = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['account'];
        $_SESSION['name'] = $user['name']; // 也可以存名字，之後其他頁面可用

        // 顯示歡迎訊息並自動跳轉
        echo "<script>
            alert('歡迎登入，{$user['name']}！');
            window.location.href='home.php';
        </script>";
        exit;
    } else {
        echo "<script>alert('帳號或密碼錯誤'); window.location.href='login.php';</script>";
        exit;
    }
}
?>
