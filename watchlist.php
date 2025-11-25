<?php
session_start();
// 檢查用戶是否登入
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$account = $_SESSION['user']; // 用戶帳號

// 資料庫連線
$conn = new mysqli("localhost", "root", "root", "invest_db");
if ($conn->connect_error) {
    die("連線失敗：" . $conn->connect_error);
}

// 處理搜尋股票代號
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['stock_symbol'])) {
    $stock_symbol = $_POST['stock_symbol'];

    // 查詢股票資料
    $sql = "SELECT stock_symbol, stock_name, current_price, price_change FROM stocks WHERE stock_symbol = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $stock_symbol);
    $stmt->execute();
    $result = $stmt->get_result();
    $stock_data = [];

    if ($row = $result->fetch_assoc()) {
        $stock_data = [
            'symbol' => $row['stock_symbol'],
            'name' => $row['stock_name'],
            'price' => $row['current_price'],
            'change' => $row['price_change']
        ];
    } else {
        $error_message = "找不到這支股票！";
    }

    $stmt->close();
}

// 處理新增自選股
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($stock_data['symbol'])) {
    $stock_symbol = $stock_data['symbol'];

    // 檢查該股票是否已經在用戶的自選股清單中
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
            $success_message = "成功新增自選股！";
        } else {
            $error_message = "新增自選股失敗！";
        }
        $stmt_insert->close();
    } else {
        $error_message = "這支股票已經在您的自選股中了。";
    }

    $stmt_check->close();
}

// 處理移除自選股
if (isset($_GET['remove']) && !empty($_GET['remove'])) {
    $remove_symbol = $_GET['remove'];
    // 使用已存在的資料庫連線
    $sql_remove = "DELETE FROM watchlist WHERE account = ? AND stock_symbol = ?";
    $stmt_remove = $conn->prepare($sql_remove);
    $stmt_remove->bind_param("ss", $account, $remove_symbol);
    if ($stmt_remove->execute()) {
        $success_message = "成功移除自選股！";
    } else {
        $error_message = "移除自選股失敗！";
    }
    $stmt_remove->close();
    // 這裡不需要關閉連線，因為後面還有查詢
    // $conn->close();
    header("Location: watchlist.php"); // 導向回 watchlist.php
    exit;
}

// 處理清空自選股
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['clear_all'])) {
    $sql_clear = "DELETE FROM watchlist WHERE account = ?";
    $stmt_clear = $conn->prepare($sql_clear);
    $stmt_clear->bind_param("s", $account);
    if ($stmt_clear->execute()) {
        $success_message = "自選股已清空！";
    } else {
        $error_message = "清空自選股失敗！";
    }
    $stmt_clear->close();
    // 這裡不需要關閉連線，因為後面還有查詢
    // $conn->close();
    header("Location: watchlist.php"); // 導向回 watchlist.php
    exit;
}

$sql = "
    SELECT w.stock_symbol, s.stock_name, s.current_price, s.price_change, s.volume, s.pe_ratio, s.dividend_yield, s.high_52w 
    FROM watchlist w 
    JOIN stocks s ON w.stock_symbol = s.stock_symbol 
    WHERE w.account = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $account);
$stmt->execute();
$result = $stmt->get_result();
$user_watchlist = [];

while ($row = $result->fetch_assoc()) {
    $user_watchlist[] = $row;  // 儲存股票的詳細資料
}
$stmt->close();
$conn->close();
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
            display: flex; /* 設定為 Flex 容器 */
            flex-direction: column; /* 垂直排列子元素 */
            min-height: calc(100vh - 80px - 100px); /* 計算中間內容的最小高度 (100vh - header高 - footer高, 假設 header 80, footer 80, 加一點緩衝) */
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
        <div style="display: flex; align-items: center; gap: 20px;">
            <div class="search-box">
                <form method="POST">
                    <input type="text" name="stock_symbol" placeholder="輸入股票代號或名稱..." required>
                    <button type="submit">新增</button>
                </form>
            </div>
            <!-- 清空自選股按鈕 -->
            <form method="POST" onsubmit="return confirm('確定要清空所有自選股嗎？');">
                <input type="hidden" name="clear_all" value="1">
                <button type="submit" style="background-color: #dc3545; color: white; border: none; border-radius: 20px; cursor: pointer; padding: 8px 15px;">一鍵清空</button>
            </form>
        </div>
    </div>
    <?php if (empty($user_watchlist)): ?>
        <!-- 沒有自選股時顯示的訊息容器 -->
        <div style="flex-grow: 1; display: flex; justify-content: center; align-items: center; text-align: center; color: #666; font-size: 24px;">
            您已經沒有自選股了。
        </div>
    <?php else: ?>
        <!-- 自選股列表 -->
        <div class="stock-list">
        <?php foreach ($user_watchlist as $stock): ?>
        <div class="stock-card">
            <div class="stock-header">
                <div class="stock-info">
                    <div class="stock-symbol"><?= htmlspecialchars($stock['stock_symbol']) ?> 上市</div>
                    <div class="stock-name"><?= htmlspecialchars($stock['stock_name']) ?></div>
                </div>
            </div>
            <div class="stock-price" style="font-size: 26px; font-weight: bold; margin: 5px 0;">
                <?= number_format($stock['current_price'], 2) ?>
            </div>
            <div class="stock-change" style="font-size: 16px; margin-bottom: 10px; color: <?= $stock['price_change'] >= 0 ? '#ff4c4c' : '#66cc66' ?>;">
                <?= $stock['price_change'] >= 0 ? '+' : '' ?><?= number_format($stock['price_change'], 2) ?>
                (<?= round(($stock['price_change'] / $stock['current_price']) * 100, 2) ?>%)
            </div>
            <div class="stock-stats" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin: 15px 0; padding: 10px; background-color: #f8f8f8; border-radius: 8px;">
                <div class="stat-item">
                    <div class="stat-label">成交量</div>
                    <div class="stat-value"><?= number_format($stock['volume']) ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">本益比</div>
                    <div class="stat-value"><?= number_format($stock['pe_ratio'], 2) ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">殖利率</div>
                    <div class="stat-value"><?= number_format($stock['dividend_yield'], 2) ?>%</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">52週高點</div>
                    <div class="stat-value"><?= number_format($stock['high_52w'], 2) ?></div>
                </div>
            </div>
            <div class="stock-actions">
                <button class="btn-details">查看詳情</button>
                <form method="get" action="" style="display:inline;">
                    <input type="hidden" name="remove" value="<?= htmlspecialchars($stock['stock_symbol']) ?>">
                    <button type="submit" class="btn-remove" onclick="return confirm('確定要移除這支自選股嗎？');">移除自選股</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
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

</body>
</html>
