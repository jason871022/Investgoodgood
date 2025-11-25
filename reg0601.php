<?php
// 資料處理區塊
$success = false;
$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 收集表單資料
    $name = $_POST['name'];
    $id_passport = $_POST['id_passport'];
    $email = $_POST['email'];
    $account = $_POST['account'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = $_POST['phone'];
    $membership_plan = $_POST['membership_plan'];

    // 檢查密碼是否一致
    if ($password !== $confirm_password) {
        $error = "密碼與確認密碼不一致。";
    } else {
        // 密碼加密
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 資料庫連線（請根據你自己的設定修改）
        $conn = new mysqli("localhost", "root", "root", "invest_db");
        if ($conn->connect_error) {
            die("連線失敗：" . $conn->connect_error);
        }

        // 插入資料
        $stmt = $conn->prepare("INSERT INTO users (name, id_passport, email, account, password, phone, membership_plan) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $name, $id_passport, $email, $account, $hashed_password, $phone, $membership_plan);

        if ($stmt->execute()) {
            $success = true;
            header("Location: login.php?success=1");
            exit();
        } else {
            $error = "寫入資料錯誤：" . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="股票, 投資, 股市">
    <title>投資股股帳號註冊</title>
    <style>
        /* 設定整體樣式 */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to bottom, #f4f4f4, #e0e0e0); /* Add a subtle gradient */
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Use min-height to allow content to push footer down */
        }

        /* 設定頂部導航條 */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #333;
            color: white;
            padding: 10px 60px; /* Adjusted padding */
            height: 60px; /* Adjusted height */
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

        /* 設定中央註冊區域 */
        .center-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            /* justify-content: center; Removed for better top alignment */
            margin-top: 30px;
            flex-grow: 1;
            padding: 20px; /* Adjusted padding */
            width: 90%; /* Increased width */
            max-width: 500px; /* Reduced max-width for a narrower form */
            margin-left: auto;
            margin-right: auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px; /* Add margin at the bottom */
        }

        .form-title {
            font-size: 24px; /* Adjusted font size */
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
            color: #333; /* Darker color */
        }

        .register-form {
            width: 100%;
            padding: 0; /* Removed padding */
            display: flex;
            flex-direction: column;
            /* justify-content: center; Removed */
        }

        .register-form label {
            display: block; /* Labels on their own line */
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
            font-size: 14px; /* Smaller font size for labels */
        }

        .register-form input[type="text"],
        .register-form input[type="email"], /* Added email type */
        .register-form input[type="password"],
        .register-form input[type="tel"] { /* Added tel type for phone */
            width: calc(100% - 24px); /* Adjusting for padding and border */
            padding: 12px;
            font-size: 16px;
            margin-bottom: 15px; /* Space between fields */
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box; /* Include padding and border in element's total width and height */
        }
         .register-form input[type="submit"] {
            background-color: #333; /* Dark background color */
            color: white;
            cursor: pointer;
            font-size: 18px;
            border: none;
            padding: 15px;
            border-radius: 4px;
            margin-top: 10px; /* Space above the button */
            width: 100%; /* Make button full width */
        }

        .register-form input[type="submit"]:hover {
            background-color: #555; /* Slightly lighter hover color */
        }


        /* Removed unnecessary styles */
        /*
        .register-form select, .register-form label {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .register-form .checkbox-group {
            display: flex;
            flex-wrap: wrap;
        }

        .register-form .checkbox-group label {
            margin-right: 20px;
        }
        */

        /* 新增會員方案選擇樣式 */
        .membership-plan-selection {
            margin-bottom: 20px;
            width: 100%;
        }

        .membership-plan-selection > label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #555;
            font-size: 16px;
            text-align: left;
        }

        .plan-options {
            display: flex;
            justify-content: space-between; /* Distribute options evenly */
            gap: 10px; /* Space between options */
        }

        .plan-options input[type="radio"] {
            display: none; /* Hide default radio button */
        }

        .plan-options label {
            flex-grow: 1; /* Allow labels to grow and fill space */
            text-align: center;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease, border-color 0.3s ease;
            font-size: 14px;
            font-weight: normal; /* Override previous label bold */
            color: #333;
        }

        .plan-options input[type="radio"]:checked + label {
            background-color: #e0e0e0; /* Highlight selected option */
            border-color: #555; /* Darker border for selected */
            font-weight: bold; /* Bold text for selected */
        }

        .plan-options label:hover {
            background-color: #f0f0f0;
        }

        /* 底部區域 */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 60px;
            margin-top: auto; /* Push footer to the bottom */
            height: 80px;
            display: flex; /* Use flex to center content vertically */
            flex-direction: column;
            justify-content: center;
        }

        footer ul {
            list-style-type: none;
            padding: 0;
            margin: 0 0 10px 0; /* Add margin below links */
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
            font-size: 14px;
        }
    </style>
</head>
<body>
<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
<script>
    alert('註冊成功，請登入！');
</script>
<?php endif; ?>
    <!-- Header Section -->
    <header>
        <div class="nav-left">
            <ul>
                <li><a href="home.html">首頁</a></li>
                <li><a href="#">熱門排行</a></li>
                <li><a href="#">大盤資訊</a></li>
                <li><a href="#">類股與主題推薦</a></li>
            </ul>
        </div>
        <div class="nav-right">
            <ul>
                <li><a href="login.html">登入/註冊</a></li>
                <li><a href="#">會員專區</a></li>
                <li><a href="subscribe.html">訂閱功能</a></li>
                <li><a href="#">通知中心</a></li>
            </ul>
        </div>
    </header>

    <!-- 中央註冊區域 -->
    <div class="center-content">
        <div class="form-title">會員註冊填寫資料</div>
        <?php
        if (isset($_GET['error'])) {
            echo '<div style="color: red; margin-bottom: 20px; text-align: center;">' . htmlspecialchars($_GET['error']) . '</div>';
        }
        ?>
        <form action="register_process.php" method="POST" class="register-form">
            <label for="name">姓名</label>
            <input type="text" id="name" name="name" placeholder="" required>

            <label for="id_passport">身分證字號 / 護照號碼</label>
            <input type="text" id="id_passport" name="id_passport" placeholder="" required>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" placeholder="" required>

            <label for="account">帳號</label>
            <input type="text" id="account" name="account" placeholder="" required>

            <label for="password">密碼</label>
            <input type="password" id="password" name="password" placeholder="" required>

            <label for="confirm_password">密碼確認</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="" required>

            <label for="phone">手機號碼</label>
            <input type="tel" id="phone" name="phone" placeholder="" required>

            <div class="membership-plan-selection">
                <label>選擇會員方案:</label>
                <div class="plan-options">
                    <input type="radio" id="basic" name="membership_plan" value="basic" required>
                    <label for="basic">免費會員 (Basic)</label>

                    <input type="radio" id="premium" name="membership_plan" value="premium" required>
                    <label for="premium">進階會員 (Premium)</label>

                    <input type="radio" id="elite" name="membership_plan" value="elite" required>
                    <label for="elite">專業會員 (Elite)</label>
                </div>
            </div>

            <input type="submit" value="註冊帳號">
        </form>
    </div>

    <!-- Footer Section -->
    <footer>
        <ul>
            <li><a href="#">隱私權政策</a></li>
            <li><a href="#">服務條款</a></li>
            <li><a href="#">聯絡我們</a></li>
        </ul>
        <div class="copyright">
            © 2023 投資股股. All rights reserved.
        </div>
    </footer>

</body>
</html>