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

        /* 中央區域：關於投資股股 */
        .center-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            margin-top: 30px;
            flex-grow: 1;
            padding: 40px;
            width: 80%;
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
            font-size: 64px;
        }

        .form-title {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }

        .about-content {
            font-size: 18px;
            line-height: 1.6;
            color: #333;
        }

        .about-content h2 {
            margin-top: 20px;
            color: #ff9800;
        }

        .logo {
            margin-right: 20px;
        }

        .logo img {
            width: 300px;
            margin-bottom: 20px;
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

    <!-- 中央區域：關於投資股股 -->
    <div class="center-content">
        <div class="form-title">關於投資股股</div>
        <div style="display: flex; align-items: center;">
            <div class="logo">
                <img src="assets/img/logo.png" alt="Logo">
            </div>
            <div class="about-content">
                <p>歡迎來到「投資股股Invest GoodGood」——您的一站式股市觀測站！</p>
                <p>我們的使命是為每一位投資者提供即時、全面且深入的市場資訊，幫助您掌握股市脈動，做出更精準的投資決策。無論您是新手投資人還是資深股市玩家，「投資股股」都將是您不可或缺的股市助手。</p>
                <p>在這裡，我們提供傳統的個股行情和即時股市數據，呈現最具價值的洞察，讓您能夠全面掌握每一刻的市場變動。從個股的即時價格到深入的財報分析，從最新的市場新聞到產業趨勢，「投資股股」致力於成為您了解市場動態的最佳平台。</p>
                <p>Welcome to "Invest GoodGood" – your one-stop stock market observation hub!</p>
                <p>Our mission is to provide every investor with real-time, comprehensive, and in-depth market information to help you stay on top of market trends and make more accurate investment decisions. Whether you're a beginner or a seasoned market player, "Invest GoodGood" will be your indispensable stock market assistant.</p>
                <h2>我們的核心服務</h2>
                <ul>
                    <li><strong>即時市場資訊 Real-Time Market Information：</strong> 提供全球股市的即時行情，讓您隨時掌握大盤走勢、個股價格波動，快速反應市場變動。</li>
                    <li><strong>個股行情與分析 Individual Stock Quotes and Analysis：</strong> 詳盡的個股資料，包括即時股價、法人買賣超、公司財報、殖利率等，幫助您深入了解每一檔股票的內在價值。</li>
                    <li><strong>產業趨勢與研究 Industry Trends and Research：</strong> 定期提供產業報告與未來趨勢分析，讓您能夠洞察市場脈動，抓住下一波投資機會。</li>
                </ul>

                <h2>願景</h2>
                <p>「投資股股」的願景是成為每位投資者日常投資決策的首選平台。我們希望能夠透過專業的市場資訊和數據分析，成為所有人都能輕鬆掌握的投資工具。</p>
            </div>
        </div>
    </div>

    <!-- 底部區域 -->
    <footer>
        <ul>
            <li><a href="aboutus.html">關於投資股股</a></li>
            <li><a href="#">最新消息</a></li>
            <li><a href="#">隱私權政策</a></li>
        </ul>
        <div class="copyright">
            <p>版權宣告：企管所 R46131111 李昶昇</p>
        </div>
    </footer>

</body>
</html>
