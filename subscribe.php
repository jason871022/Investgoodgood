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
$stmt = $conn->prepare("SELECT membership_plan FROM users WHERE account = ?");
$stmt->bind_param("s", $account);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$plan = $user['membership_plan'];
?>

<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>訂閱方案選擇</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
        }

        .main-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #333;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
        }

        .nav-left ul, .nav-right ul {
            display: flex;
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .nav-left li, .nav-right li {
            margin: 0 10px;
        }

        .nav-left a, .nav-right a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .nav-left a:hover, .nav-right a:hover {
            color: #ff9800;
        }

        .section-title {
            text-align: center;
            font-size: 36px;
            font-weight: bold;
            margin: 40px 0 10px;
        }

        .current-plan {
            text-align: center;
            font-size: 18px;
            color: #555;
            margin-bottom: 40px;
        }

        .plans-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            padding: 0 40px;
        }

        .plan-card {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            max-width: 300px;
            flex: 1 1 300px;
            text-align: center;
        }

        .plan-card h3 {
            font-size: 22px;
            color: #F79014;
            margin-bottom: 8px;
        }

        .plan-card p {
            color: #666;
            margin-bottom: 10px;
        }

        .plan-card .price {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .plan-card ul {
            text-align: left;
            padding-left: 20px;
            margin-bottom: 20px;
            color: #444;
            font-size: 15px;
        }

        .btn, .btn-disabled, .btn-current {
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 6px;
            border: none;
        }

        .btn {
            background-color: #333;
            color: white;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #ff9800;
        }

        .btn-disabled {
            background-color: #bbb;
            color: white;
            cursor: not-allowed;
        }

        .btn-current {
            background-color: #aaa;
            color: white;
            cursor: not-allowed;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 60px;
            margin-top: auto;
        }

        footer ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        footer li {
            display: inline;
            margin-right: 30px;
        }

        footer a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        footer a:hover {
            color: #ff9800;
        }

        .copyright {
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="main-wrapper">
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

    <!-- Main -->
    <div class="section-title">🎯 會員方案選擇</div>
    <div class="current-plan">您目前是：<strong><?= strtoupper($plan) ?></strong> 會員</div>

    <div class="plans-container">
        <!-- Basic -->
        <div class="plan-card">
            <h3>免費會員（Basic）</h3>
            <p>享受基本市場資訊</p>
            <div class="price">免費</div>
            <ul>
                <li>即時市場資訊</li>
                <li>個股查詢</li>
                <li>每日股市快訊</li>
                <li>限量自選股</li>
            </ul>
            <?php if ($plan === 'basic'): ?>
                <button class="btn-current">目前方案</button>
            <?php else: ?>
                <button class="btn-disabled">已升級</button>
            <?php endif; ?>
        </div>

        <!-- Premium -->
        <div class="plan-card">
            <h3>進階會員（Premium）</h3>
            <p>解鎖更多高級功能</p>
            <div class="price">每月 $149</div>
            <ul>
                <li>詳細的個股資訊</li>
                <li>財報預告與法說會提醒</li>
                <li>無限制自選股</li>
                <li>投資工具</li>
            </ul>
            <?php if ($plan === 'premium'): ?>
                <button class="btn-current">目前方案</button>
            <?php elseif ($plan === 'basic'): ?>
                <form method="GET" action="payment.php">
                <input type="hidden" name="plan" value="premium">

                    <button type="submit" class="btn">升級為進階會員</button>
                </form>
            <?php else: ?>
                <button class="btn-disabled">已升級</button>
            <?php endif; ?>
        </div>

        <!-- Elite -->
        <div class="plan-card">
            <h3>專業會員（Elite）</h3>
            <p>獲取頂級的專業資訊與建議</p>
            <div class="price">每月 $259</div>
            <ul>
                <li>高階投資策略與研究</li>
                <li>即時股市異動提醒</li>
                <li>專業研究報告</li>
                <li>投資組合追蹤與回測</li>
            </ul>
            <?php if ($plan === 'elite'): ?>
                <button class="btn-current">目前方案</button>
            <?php else: ?>
                <form method="GET" action="payment.php">
                <input type="hidden" name="plan" value="elite"> <!-- 或 elite -->

                    <button type="submit" class="btn">升級為專業會員</button>
                </form>
            <?php endif; ?>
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
</div>
</body>
</html>
