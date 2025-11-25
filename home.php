<?php
session_start();
if (!isset($_SESSION['user'])) {
    // 若未登入則導回登入頁
    header("Location: login.php");
    exit;
}
?>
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
            background-color: #f4f4f4;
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

        /* 中央區域：Logo 和搜尋框 */
        .center-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top:300 px; 
            flex-grow: 1;
            padding: 40px;
            
        }

        /* 設定Logo大小 */
        .logo img {
            width: 300px; 
            margin-bottom: 20px; 
        }

        /* 設定搜尋框樣式 */
        .search-box {
            width: 60%; 
            padding: 12px;
            font-size: 18px;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .search-box:focus {
            outline: none;
            border-color: #ff9800; 
        }

        .main-content {
            width: 80%;
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .intro {
            text-align: center;
            margin-bottom: 30px;
        }

        .intro h2 {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }

        .intro p {
            font-size: 16px;
            color: #666;
        }

        .top-stocks {
            margin-bottom: 30px;
        }

        .top-stocks h3 {
            font-size: 22px;
            font-weight: bold;
            color: #333;
        }

        .top-stocks ul {
            list-style-type: none;
            padding: 0;
        }

        .top-stocks ul li {
            font-size: 18px;
            color: #333;
            margin-bottom: 10px;
        }

        .top-stocks ul li span {

            font-size: 18px;
            color: #1C993C; 
        }

        .top-stocks ul li .span2 { 
            font-size: 18px;
            color: #F12C0D; 
        }

        .news h3 {
            font-size: 22px;
            font-weight: bold;
            color: #333;
        }

        .news .news-item {
            font-size: 18px;
            color: #666;
        }

        .news .news-item p {
            margin: 10px 0;
        }

        .news .news-item strong {
            color: #333;
        }


        /* 底部區域 */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 60px;
            margin-top: 30px;
            height: 80px; /* 固定高度，使其與頂部導航欄相同 */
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

        .welcome-card {
            background: rgba(255,255,255,0.95);
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 40px 30px 30px 30px;
            max-width: 480px;
            margin: 40px auto 24px auto;
            text-align: center;
            animation: fadeIn 1s;
        }
        .quick-links {
            margin-top: 20px;
        }
        .quick-btn {
            display: inline-block;
            margin: 0 10px;
            padding: 10px 22px;
            background: linear-gradient(90deg, #ff9800 0%, #ff4c4c 100%);
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .quick-btn:hover {
            box-shadow: 0 2px 12px rgba(255,152,0,0.2);
            transform: translateY(-2px) scale(1.04);
        }
        .search-section {
            margin: 0 auto 32px auto;
            max-width: 500px;
            text-align: center;
        }
        .search-section input {
            width: 70%;
            padding: 12px 18px;
            border-radius: 8px 0 0 8px;
            border: 1px solid #ddd;
            font-size: 18px;
            outline: none;
        }
        .search-section button {
            padding: 12px 24px;
            border-radius: 0 8px 8px 0;
            border: none;
            background: #ff9800;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .search-section button:hover {
            background: #ff4c4c;
        }
        .hot-tags {
            margin-top: 10px;
            color: #888;
            font-size: 15px;
        }
        .hot-tags span {
            background: #ffe0b2;
            color: #ff9800;
            border-radius: 6px;
            padding: 2px 10px;
            margin: 0 4px;
            font-size: 14px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px);}
            to { opacity: 1; transform: translateY(0);}
        }
        .animated-up {
            animation: fadeInUp 1s cubic-bezier(.39,.575,.565,1.000);
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <header style="display: flex; justify-content: space-between; align-items: center; background-color: #333; color: white; padding: 20px 60px; height: 80px;">
        <div class="header-left" style="display: flex; align-items: center;">
            
            <div class="nav-left">
                <ul>
                    <li><a href="home.php">首頁</a></li>
                    <li><a href="#">熱門排行</a></li>
                    <li><a href="watchlist.php">我的自選股</a></li>
                    <li><a href="elite.php">我的訂閱服務</a></li>
                </ul>
            </div>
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

    <!-- 中央區域：Logo 和 搜尋框 -->
    <div class="center-content" style="display: flex; flex-direction: column; align-items: center; padding: 40px;">
        <div class="search-section" style="margin-bottom: 15px;">
            <form>
                <input type="text" placeholder="輸入公司名稱或代號..." style="width: 350px; padding: 14px 20px; border-radius: 8px 0 0 8px; border: 1px solid #ddd; font-size: 18px; outline: none;">
                <button type="submit" style="padding: 14px 28px; border-radius: 0 8px 8px 0; border: none; background: #ff9800; color: #fff; font-size: 18px; cursor: pointer; transition: background 0.2s;">搜尋</button>
            </form>
        </div>
        <!-- 熱門股票快速連結 -->
        <div class="hot-stocks-links" style="font-size: 15px; color: #555;">
            熱門股票：
            <a href="#" style="margin-left: 10px; text-decoration: none; color: #007bff;">台積電</a>
            <a href="#" style="margin-left: 10px; text-decoration: none; color: #007bff;">中砂</a>
            <a href="#" style="margin-left: 10px; text-decoration: none; color: #007bff;">聯發科</a>
        </div>
    </div>

    <!-- 市場指數卡片區塊 -->
    <div class="market-indices-cards" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; max-width: 1000px; margin: 0 auto 30px auto; padding: 0 20px;">

        <!-- 加權指數卡片 -->
        <div class="index-card" style="background-color: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
            <h4 style="margin-top: 0; color: #333;">加權指數</h4>
            <p style="font-size: 24px; font-weight: bold; margin: 10px 0; color: green;">17500.50</p>
            <p style="font-size: 16px; color: green;">▲ 100.20 (0.58%)</p>
        </div>

        <!-- 櫃買指數卡片 -->
        <div class="index-card" style="background-color: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
            <h4 style="margin-top: 0; color: #333;">櫃買指數</h4>
            <p style="font-size: 24px; font-weight: bold; margin: 10px 0; color: red;">215.80</p>
            <p style="font-size: 16px; color: red;">▼ 1.50 (0.69%)</p>
        </div>

        <!-- 台指期卡片 -->
        <div class="index-card" style="background-color: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
            <h4 style="margin-top: 0; color: #333;">台指期</h4>
            <p style="font-size: 24px; font-weight: bold; margin: 10px 0; color: green;">17520.00</p>
            <p style="font-size: 16px; color: green;">▲ 120.00 (0.69%)</p>
        </div>

        <!-- 道瓊指數卡片 -->
        <div class="index-card" style="background-color: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
            <h4 style="margin-top: 0; color: #333;">道瓊指數</h4>
            <p style="font-size: 24px; font-weight: bold; margin: 10px 0; color: green;">34000.00</p>
            <p style="font-size: 16px; color: green;">▲ 250.00 (0.74%)</p>
        </div>

    </div>

    <div class="main-content animated-up" style="width: 80%; max-width: 1200px; margin: 30px auto; padding: 20px; background-color: #fff; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); border-radius: 8px;">
    <!-- 介紹區域 -->
    <div class="intro">
        <h1>歡迎回來投資股股，<?php echo htmlspecialchars($_SESSION['name']); ?>！</h1>
    </div>

    <!-- 熱門股票區域 -->
    <div class="top-stocks">
        <h3>熱門股票</h3>
        <ul>
            <li>台積電 (2330) - <span>  847.00 ▼ 8.00 ▼ 0.94% </span></li>
            <li>聯發科 (2454) - <span class="span2">  1330.00 ▲ 25.00 ▲ 1.83%</span></li>
            <li>大立光 (3008) - <span>  2165.00 ▲ 5.00 ▲ 0.23%</span></li>
        </ul>
    </div>

    <!-- 最新新聞區域 -->
    <div class="news">
        <h3>最新股市新聞</h3>
        <div class="news-item">
            <p><strong>台積電法說會前跌6元至849元 台股挫逾百點</strong></p>
            <p>美國宣布新的晶片出口管制，外加聯準會（Fed）主席鮑爾坦言，關稅問題恐導致央行貨幣政策陷入兩難，提高市場對關稅貿易戰的擔憂。</p>
            <p><strong>聯發科發重訊！第一季財報暨營運線上法說會4/30登場</strong></p>
            <p>IC 設計大廠聯發科今日發布重訊，將於4/30下午3點，召開第一季財報暨營運線上法說會，公布聯發科2025年第1季財務報告及2025年第2季業績展望。</p>
            <p><strong>鮑威爾：美聯儲隨時準備提供美元流動性</strong></p> <p>美聯儲主席鮑威爾週三表示，美聯儲已準備好通過其與其他央行的互換額度在必要時提供美元流動性。</p>
        </div>
    </div>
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
