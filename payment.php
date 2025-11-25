<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['plan']) && !isset($_POST['new_plan'])) {
    die("❌ 無效的方案選擇");
}

$plan = $_GET['plan'] ?? $_POST['new_plan'];
$amount = ($plan === 'premium') ? 149 : 259;

// 表單驗證與導向
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $card_parts = [
        $_POST['card1'] ?? '',
        $_POST['card2'] ?? '',
        $_POST['card3'] ?? '',
        $_POST['card4'] ?? ''
    ];
    $card = implode('', $card_parts);
    $cvv = $_POST['cvv'] ?? '';
    $month = $_POST['exp_month'] ?? '';
    $year = $_POST['exp_year'] ?? '';

    if (strlen($card) !== 16 || !ctype_digit($cvv) || strlen($cvv) !== 3 || empty($month) || empty($year)) {
        header("Location: fail.php");
        exit;
    }

    $_POST['new_plan'] = $plan;
    include 'upgrade.php';

    // 取得會員帳號
    $account = $_SESSION['user']; // 你登入時 session 設定的帳號
    $card_last4 = substr($card, -4); // 只存末四碼

    // 寫入資料庫
    $conn = new mysqli("localhost", "root", "root", "invest_db");
    $stmt = $conn->prepare("INSERT INTO payments (account, plan, card_last4, amount) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $account, $plan, $card_last4, $amount);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    exit;
}
?>

<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>信用卡付款頁面</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        .row {
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input, select {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            width: 100%;
        }
        .card-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        .card-group input {
            width: 100%;
            text-align: center;
        }
        .expiry-group {
            display: flex;
            gap: 10px;
        }
        .btn {
            width: 100%;
            padding: 14px;
            font-size: 18px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #ff9800;
        }
        .amount {
            text-align: center;
            font-size: 18px;
            margin-bottom: 15px;
            color: #e74c3c;
        }
    </style>
    <script>
        // 自動跳轉下一格
        function moveNext(current, nextId) {
            if (current.value.length === 4) {
                document.getElementById(nextId).focus();
            }
        }
    </script>
</head>
<body>
<div class="container">
    <h2>🔐 信用卡付款頁面</h2>
    <div class="amount">訂單金額：NT$<?= $amount ?></div>
    <form method="POST" action="">
        <input type="hidden" name="new_plan" value="<?= htmlspecialchars($plan) ?>">

        <!-- 卡號 -->
        <div class="row">
            <label for="card1">信用卡號：</label>
            <div class="card-group">
                <input type="text" name="card1" id="card1" maxlength="4" required oninput="moveNext(this, 'card2')">
                <input type="text" name="card2" id="card2" maxlength="4" required oninput="moveNext(this, 'card3')">
                <input type="text" name="card3" id="card3" maxlength="4" required oninput="moveNext(this, 'card4')">
                <input type="text" name="card4" id="card4" maxlength="4" required>
            </div>
        </div>

        <!-- 安全碼 -->
        <div class="row">
            <label for="cvv">信用卡背面三碼：</label>
            <input type="password" name="cvv" id="cvv" maxlength="3" required placeholder="***">
        </div>

        <!-- 有效期限 -->
        <div class="row">
            <label>信用卡有效期限：</label>
            <div class="expiry-group">
                <select name="exp_month" required>
                    <option value="">月</option>
                    <?php for ($m=1; $m<=12; $m++): ?>
                        <option value="<?= $m ?>"><?= $m ?></option>
                    <?php endfor; ?>
                </select>
                <select name="exp_year" required>
                    <option value="">年</option>
                    <?php for ($y=date('Y'); $y<=date('Y')+10; $y++): ?>
                        <option value="<?= $y ?>"><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <button type="submit" class="btn">確認付款並升級</button>
    </form>
</div>
</body>
</html>
