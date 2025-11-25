<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// 假資料 - 收藏的股票代碼
$watchlist = ['8033', '3030', '2468'];

// 假資料 - 股票資訊
$stock_data = [
    '8033' => ['name' => '雷虎', 'price' => 60.00, 'change' => 1.50],
    '3030' => ['name' => '德律', 'price' => 131.5, 'change' => 7.00],
    '2468' => ['name' => '華經', 'price' => 65.8, 'change' => -0.20],
];

// 處理新增自選股
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['stock_symbol'])) {
    // 資料庫連線
    $conn = new mysqli("localhost", "root", "root", "invest_db");
    if ($conn->connect_error) {
        die("連線失敗：" . $conn->connect_error);
    }

    $account = $_SESSION['user']; // 假設您已經將用戶帳號儲存在 session 中
    $stock_symbol = $_POST['stock_symbol'];

    // 檢查該用戶是否已經有這隻股票
    $sql_check = "SELECT * FROM watchlist WHERE account = ? AND stock_symbol = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ss", $account, $stock_symbol);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows === 0) {
        // 如果沒有這支股票，將其新增到自選股
        $sql_insert = "INSERT INTO watchlist (account, stock_symbol) VALUES (?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("ss", $account, $stock_symbol);

        if ($stmt_insert->execute()) {
            echo "成功新增自選股！";
            // 刷新頁面以顯示新增的自選股
            header("Location: watchlist.php");
            exit;
        } else {
            echo "新增自選股失敗！";
        }
        $stmt_insert->close();
    } else {
        echo "這支股票已經在您的自選股中了。";
    }

    $stmt_check->close();
    $conn->close();
}

// 處理移除自選股
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['remove_stock'])) {
    $remove_stock = $_GET['remove_stock'];
    $account = $_SESSION['user'];  // 假設您已經將用戶帳號儲存在 session 中

    // 資料庫連線
    $conn = new mysqli("localhost", "root", "root", "invest_db");
    if ($conn->connect_error) {
        die("連線失敗：" . $conn->connect_error);
    }

    // 刪除自選股
    $sql_remove = "DELETE FROM watchlist WHERE account = ? AND stock_symbol = ?";
    $stmt_remove = $conn->prepare($sql_remove);
    $stmt_remove->bind_param("ss", $account, $remove_stock);

    if ($stmt_remove->execute()) {
        echo "成功移除自選股！";
        // 刷新頁面以顯示更新後的自選股
        header("Location: watchlist.php");
        exit;
    } else {
        echo "移除自選股失敗！";
    }

    $stmt_remove->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>我的自選股</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4; /* 灰色背景 */
            color: black;
        }

        /* 設定頂部導航條 */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #333;
            color: white;
            padding: 20px 60px;
            height: 80px;
        }

        /* 設定左側導航選單 */
        .nav-left ul {
            display: flex;
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        .nav-left ul li {
            margin-right: 20px;
        }

        .nav-left ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .nav-left ul li a:hover {
            color: #ff9800;
        }

        /* 設定右側功能選單 */
        .nav-right ul {
            display: flex;
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        .nav-right ul li {
            margin-left: 20px;
        }

        .nav-right ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .nav-right ul li a:hover {
            color: #ff9800;
        }

        /* 內容區 */
        .container {
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .search-box {
            display: flex;
            gap: 10px;
        }

        .search-box input {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 200px;
        }

        .search-box button {
            padding: 8px 15px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-box button:hover {
            background-color: #ff9800;
        }

        .stock-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .stock-card {
            background-color: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .stock-card:hover {
            transform: translateY(-5px);
        }

        .stock-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stock-info {
            text-align: left;
        }

        .stock-symbol {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }

        .stock-name {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .stock-price {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
        }

        .stock-change {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .stock-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin: 15px 0;
            padding: 10px;
            background-color: #f8f8f8;
            border-radius: 8px;
        }

        .stat-item {
            text-align: left;
        }

        .stat-label {
            font-size: 12px;
            color: #666;
        }

        .stat-value {
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }

        .stock-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .stock-actions button {
            flex: 1;
            padding: 8px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-remove {
            background-color: #ff4c4c;
            color: white;
        }

        .btn-details {
            background-color: #333;
            color: white;
        }

        .btn-remove:hover {
            background-color: #ff3333;
        }

        .btn-details:hover {
            background-color: #ff9800;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 60px;
            margin-top: 20px;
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

<!-- 內容區 -->
<div class="container">
    <div class="page-header">
        <h1>📌 我的自選股</h1>
        <div class="search-box">
            <input type="text" placeholder="搜尋股票代碼或名稱...">
            <button>新增</button>
        </div>
    </div>
    <div class="stock-list">
        <?php foreach ($watchlist as $symbol): ?>
            <?php if (isset($stock_data[$symbol])): 
                $s = $stock_data[$symbol];
                $change = $s['change'];
                $change_color = $change >= 0 ? 'red' : 'green';
                $change_str = ($change >= 0 ? '+' : '') . number_format($change, 2);
                $change_pct = round(($change / $s['price']) * 100, 2);
            ?>
            <div class="stock-card">
                <div class="stock-header">
                    <div class="stock-info">
                        <div class="stock-symbol"><?= htmlspecialchars($symbol) ?> 上市</div>
                        <div class="stock-name"><?= htmlspecialchars($s['name']) ?></div>
                    </div>
                </div>
                <div class="stock-price <?= $change_color ?>"><?= number_format($s['price'], 2) ?></div>
                <div class="stock-change">
                    <span class="<?= $change_color ?>"><?= $change_str ?></span>
                    <span class="<?= $change_color ?>">(<?= $change_pct ?>%)</span>
                </div>
                <div class="stock-stats">
                    <div class="stat-item">
                        <div class="stat-label">成交量</div>
                        <div class="stat-value">1,234,567</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">本益比</div>
                        <div class="stat-value">15.8</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">殖利率</div>
                        <div class="stat-value">3.2%</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">52週高點</div>
                        <div class="stat-value">75.5</div>
                    </div>
                </div>
                <div class="stock-actions">
                    <button class="btn-details">查看詳情</button>
                    <button class="btn-remove">移除自選股</button>
                </div>
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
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
