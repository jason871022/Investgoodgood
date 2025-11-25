<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "root", "invest_db");
if ($conn->connect_error) {
    die("連線失敗：" . $conn->connect_error);
}
$account = $_SESSION['user'];
$sql = "SELECT membership_plan FROM users WHERE account = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $account);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$user) {
    // 查無此帳號
    header("Location: home.php");
    exit;
}

if (trim(strtolower($user['membership_plan'])) !== 'elite') {
    // 不是 elite 會員，顯示提醒頁面
    echo '<!DOCTYPE html>';
    echo '<html lang="zh-TW">';
    echo '<head><meta charset="UTF-8"><title>權限不足</title>';
    echo '<style>body{font-family:Arial,sans-serif;background:#f4f4f4;text-align:center;padding-top:100px;}';
    echo '.warn-box{display:inline-block;background:#fff;padding:40px 60px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.1);}';
    echo '.warn-title{font-size:28px;color:#e74c3c;margin-bottom:20px;}';
    echo '.warn-msg{font-size:18px;color:#333;margin-bottom:30px;}';
    echo '.btn{padding:12px 30px;font-size:16px;border-radius:6px;background:#333;color:#fff;text-decoration:none;margin:0 10px;}';
    echo '.btn:hover{background:#ff9800;}</style>';
    echo '</head><body>';
    echo '<div class="warn-box">';
    echo '<div class="warn-title">⚠️ 權限不足</div>';
    echo '<div class="warn-msg">您不是尊貴的 Elite 會員，無法瀏覽此專屬內容。<br>請升級會員或返回首頁。</div>';
    echo '<a class="btn" href="home.php">返回首頁</a>';
    echo '<a class="btn" href="subscribe.php">升級會員</a>';
    echo '</div>';
    echo '</body></html>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>Elite會員專屬專欄</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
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
        .nav-left ul li {
            margin-right: 20px;
        }
        .nav-left ul li a, .nav-right ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }
        .nav-left ul li a:hover, .nav-right ul li a:hover {
            color: #ff9800;
        }
        .nav-right ul li {
            margin-left: 20px;
        }
        .main-content {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            padding: 40px 20px;
        }
        .elite-title {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #000000;  /* 將顏色修改為黑色 */
        }

        .columns {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }
        .column-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.10);
            width: 350px;
            margin-bottom: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            border: 1.5px solid #eee;
        }
        .column-card:hover {
            transform: translateY(-8px) scale(1.04);
            box-shadow: 0 8px 24px rgba(247,144,20,0.18);
        }
        .column-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .card-body {
            padding: 18px 16px 12px 16px;
        }
        .card-title {
            font-size: 20px;
            font-weight: bold;
            color: #f79014;
            margin-bottom: 10px;
        }
        .card-date {
            font-size: 14px;
            color: #888;
            margin-bottom: 12px;
        }
        .read-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 18px;
            background: #f79014;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-size: 15px;
            transition: background 0.2s;
        }
        .read-btn:hover {
            background: #333;
        }
        .source-row {
            text-align: right;
            color: #888;
            font-size: 15px;
            margin-top: 30px;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 60px;
            margin-top: 30px;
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
    <!-- Header Section -->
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
    <div class="main-content">
        <h2 class="elite-title">Elite會員專屬專欄</h2>
        <div class="columns">
            <!-- 卡片1 -->
            <div class="column-card" onclick="window.location.href='column_2317.php'">
                <img src="2317.jpg" alt="2317">
                <div class="card-body">
                    <div class="card-title">鴻海(2317)全力鞏固輝達訂單　德州兩工廠簽約一次租十年</div>
                    <div class="card-date">2025-06-04</div>
                    <a class="read-btn" href="column_2317.php">閱讀全文</a>
                </div>
            </div>
            <!-- 卡片2 -->
            <div class="column-card">
                <img src="8227.jpg" alt="8227">
                <div class="card-body">
                    <div class="card-title">營收年增近25%！巨有科技(8227)NRE接單爆發性成長，需求火熱到客戶拿錢等設計！</div>
                    <div class="card-date">2025-06-03</div>
                    <a class="read-btn" href="#">閱讀全文</a>
                </div>
            </div>
            <!-- 卡片3 -->
            <div class="column-card">
                <img src="6462.jpg" alt="6462">
                <div class="card-body">
                    <div class="card-title">連續虧損16季還活著嗎？神盾(6462)加入三星、英特爾陣營，股價能重返300元？</div>
                    <div class="card-date">2025-06-03</div>
                    <a class="read-btn" href="#">閱讀全文</a>
                </div>
            </div>
        </div>
        <div class="source-row">資料來源：優分析</div>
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