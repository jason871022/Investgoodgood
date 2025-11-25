<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $account = $_SESSION['user'];
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];

    $conn = new mysqli("localhost", "root", "root", "invest_db");
    if ($conn->connect_error) die("連線失敗：" . $conn->connect_error);

    $stmt = $conn->prepare("SELECT password FROM users WHERE account = ?");
    $stmt->bind_param("s", $account);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!password_verify($current, $row['password'])) {
        $error = "原密碼錯誤";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET password = ? WHERE account = ?");
        $update->bind_param("ss", $hashed, $account);
        if ($update->execute()) {
            $success = "密碼修改成功！";
        } else {
            $error = "資料庫錯誤：" . $conn->error;
        }
        $update->close();
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>修改密碼</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #333;
            color: white;
            padding: 20px 60px;
            height: 80px;
        }

        .nav-left ul, .nav-right ul {
            display: flex;
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        .nav-left ul li, .nav-right ul li {
            margin: 0 15px;
        }

        .nav-left ul li a, .nav-right ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .nav-left ul li a:hover, .nav-right ul li a:hover {
            color: #ff9800;
        }

        .container {
            background: white;
            padding: 30px;
            max-width: 500px;
            margin: 40px auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type="password"],
        input[type="submit"] {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 16px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input[type="submit"] {
            background-color: #333;
            color: white;
            cursor: pointer;
        }

        .success {
            color: green;
            text-align: center;
        }

        .error {
            color: red;
            text-align: center;
        }

        a.back-link {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #333;
            text-decoration: none;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 60px;
            height: 80px;
        }

        footer ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        footer ul li {
            display: inline;
            margin-right: 30px;
        }

        footer ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        footer ul li a:hover {
            color: #ff9800;
        }

        footer .copyright {
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <div class="nav-left">
        <ul>
            <li><a href="home.php">首頁</a></li>
            <li><a href="#">熱門排行</a></li>
            <li><a href="#">我的自選股</a></li>
            <li><a href="#">我的訂閱服務</a></li>
        </ul>
    </div>
    <div class="nav-right">
        <ul>
            <li><a href="login.php">登入/註冊</a></li>
            <li><a href="member.php">會員專區</a></li>
            <li><a href="subscribe.php">訂閱功能</a></li>
            <li><a href="#">通知中心</a></li>
        </ul>
    </div>
</header>

<div class="container">
    <h2>🔐 修改密碼</h2>
    <?php if ($success): ?><p class="success"><?= $success ?></p><?php endif; ?>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="POST">
        <label>原密碼：</label>
        <input type="password" name="current_password" required>

        <label>新密碼：</label>
        <input type="password" name="new_password" required>

        <input type="submit" value="確認修改">
    </form>
    <a href="member.php" class="back-link">← 返回會員專區</a>
</div>

<footer>
    <ul>
        <li><a href="aboutus.php">關於投資股股</a></li>
        <li><a href="#">最新消息</a></li>
        <li><a href="#">隱私權政策</a></li>
    </ul>
    <div class="copyright">
        <p>版權宣告：企管所 R46131111 李昶昇</p>
    </div>
</footer>

</body>
</html>
