<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// 資料庫連線
$conn = new mysqli("localhost", "root", "root", "invest_db");
if ($conn->connect_error) {
    die("連線失敗：" . $conn->connect_error);
}

$account = $_SESSION['user'];
$stmt = $conn->prepare("SELECT name, email, phone, membership_plan FROM users WHERE account = ?");
$stmt->bind_param("s", $account);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>會員資料管理</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* 頂部導航條 */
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

        /* 中央內容 */
        .center-content {
            flex-grow: 1;
            padding: 60px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .container {
            background: white;
            padding: 30px;
            max-width: 600px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            font-size: 26px;
            margin-bottom: 30px;
        }

        .info-row {
            margin-bottom: 15px;
            font-size: 18px;
        }

        .info-label {
            font-weight: bold;
            color: #555;
        }

       
        .back-btn {
            display: inline-block;
            padding: 10px 24px;
            background-color: #333;
            color: white;
            font-size: 16px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 30px;
            transition: background-color 0.3s ease;
        }

            /* ✅ 單獨包住返回按鈕的區塊並置中 */
            .back-btn-wrapper {
                text-align: center;
            }


.back-btn:hover {
    background-color: #555;
}


        /* 底部 */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 60px;
            height: 80px;
        }

        footer ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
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

<!-- Header -->
<header>
    <div class="nav-left">
        <ul>
            <li><a href="home.php">首頁</a></li>
            <li><a href="#">熱門排行</a></li>
            <li><a href="watchlist.php">我的自選股</a></li>
            <li><a href="elite.php">我的訂閱服務</a></li>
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


<div class="center-content">
    <div class="container">
        <h2>👤 會員資料管理</h2>
        <div class="info-row"><span class="info-label">姓名：</span><?= htmlspecialchars($user['name']) ?></div>
        <div class="info-row"><span class="info-label">Email：</span><?= htmlspecialchars($user['email']) ?></div>
        <div class="info-row">
            <span class="info-label">我的密碼：</span> ********* 
            <a href="change_password.php" style="margin-left: 20px; font-size: 14px; background-color: #333; color: white; padding: 6px 10px; border-radius: 4px; text-decoration: none;">修改密碼</a>
        </div>
        <div class="info-row"><span class="info-label">手機：</span><?= htmlspecialchars($user['phone']) ?></div>
        <div class="info-row"><span class="info-label">會員方案：</span><?= htmlspecialchars($user['membership_plan']) ?></div>

        
        <div class="back-btn-wrapper">
            <a href="home.php" class="back-btn">← 返回首頁</a>
        </div>
    </div>
</div>


<!-- Footer -->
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
