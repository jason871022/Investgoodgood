<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="股票, 投資, 股市">
    <title>投資股股InvestGoodGood</title>
    <style>
        /* 設定整體樣式 */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4; /* 灰色背景 */
            display: flex;
            flex-direction: column;
            height: 100vh;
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

        /* 中央區域：登入表單 */
        .center-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 40px;
            justify-content: center;
            margin-top: 0 auto;
            flex-grow: 1;
        }

        /* 設定Logo大小 */
        .logo img {
            width: 250px;
            margin-bottom: 5px;
        }

        /* 設定登入表單樣式 */
        .login-form {
            width: 350px; 
            padding: 30px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center; 
            margin-top: 0px;
        }

        .login-form input {
            width: 100%; 
            padding: 15px;
            font-size: 18px; 
            margin-bottom: 20px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .login-form input[type="submit"] {
            background-color: #333;
            color: white;
            cursor: pointer;
            font-size: 18px;
            border: none;
            padding: 15px;
            border-radius: 4px;
            width: 100%;
        }

        .login-form input[type="submit"]:hover {
            background-color: #ff9800;
        }

        .login-form a {
            text-decoration: none;
            color: #333;
            font-size: 14px;
            display: inline-block;
            margin-top: 10px;
        }

        .login-form a:hover {
            color: #ff9800;
        }
                

        /* 底部區域 */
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

    <!-- 中央區域：登入表單 -->
    <div class="center-content">
    <div class="logo" style="margin-bottom: 5px;">
        <img src="assets/img/logo2.png" alt="Logo" style="width: 250px;">
    </div>
    
    <form class="login-form" method="POST" action="login_process.php">
        <div class="intro-text" style="text-align: center; margin-bottom: 20px;">
            <h2 style="color: #555; margin-bottom: 10px; font-size: 20px;">掌握股市脈動，從這裡開始</h2>
            <p style="color: #777; font-size: 15px;">立即登入，解鎖您的專屬投資工具與分析報告！</p>
        </div>
        <input type="text" name="email" placeholder="帳號 / E-mail" required>
        <input type="password" name="password" placeholder="密碼" required>
        <input type="submit" value="登入">
        <div style="text-align: center; margin-top: 10px;">
            <a href="register.php">註冊帳號</a> | <a href="#">忘記帳號密碼</a>
        </div>
    </form>
</div>

    <!-- 底部區域 -->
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
