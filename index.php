<?php
// 首頁（公開）。載入資料庫以顯示熱門股。
require_once __DIR__ . '/db.php';

// 熱門股：依成交量取前 6 檔
$hot = [];
$res = $conn->query("SELECT stock_symbol, stock_name, current_price, price_change, volume
                     FROM stocks ORDER BY volume DESC LIMIT 6");
if ($res) { while ($r = $res->fetch_assoc()) { $hot[] = $r; } }

// 靜態市場指數（之後可接永豐 API）
$indices = [
    ['name' => '加權指數', 'value' => '23,180.42', 'chg' => '+185.30', 'pct' => '+0.81%', 'dir' => 'up'],
    ['name' => '櫃買指數', 'value' => '265.18',    'chg' => '-1.24',   'pct' => '-0.47%', 'dir' => 'down'],
    ['name' => '台指期',   'value' => '23,205',    'chg' => '+210',    'pct' => '+0.91%', 'dir' => 'up'],
    ['name' => '道瓊指數', 'value' => '43,870.35', 'chg' => '+320.10', 'pct' => '+0.74%', 'dir' => 'up'],
];

$pageTitle = null;
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="container hero-inner">
        <span class="eyebrow">◆ 你的一站式台股觀測站</span>
        <h1>掌握股市脈動<br>從 <span class="grad-text">投資股股</span> 開始</h1>
        <p class="lead">即時個股行情、深度投資專欄與市場動態，全部免費、無需註冊，打開就看。</p>
        <form class="search" action="stocks.php" method="get">
            <input type="text" name="q" placeholder="輸入股票代號或名稱，例如 2330 / 台積電">
            <button type="submit">搜尋</button>
        </form>
        <div class="hot-tags">
            熱門：
            <a href="stocks.php?q=2330">台積電</a>
            <a href="stocks.php?q=2317">鴻海</a>
            <a href="stocks.php?q=2454">聯發科</a>
            <a href="stocks.php?q=3008">大立光</a>
        </div>
    </div>
</section>

<main>
    <div class="container">

        <!-- 市場指數 -->
        <h2 class="section-title"><span class="bar"></span>市場指數</h2>
        <div class="index-grid">
            <?php foreach ($indices as $ix): ?>
                <div class="card index-card">
                    <div class="name"><?= htmlspecialchars($ix['name']) ?></div>
                    <div class="value mono <?= $ix['dir'] ?>"><?= htmlspecialchars($ix['value']) ?></div>
                    <div class="chg mono <?= $ix['dir'] ?>">
                        <?= $ix['dir'] === 'up' ? '▲' : '▼' ?>
                        <?= htmlspecialchars($ix['chg']) ?> (<?= htmlspecialchars($ix['pct']) ?>)
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 熱門股 -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>熱門個股</h2>
            <a href="stocks.php">看全部行情 →</a>
        </div>
        <div class="stock-grid">
            <?php if (empty($hot)): ?>
                <div class="empty">目前沒有個股資料。</div>
            <?php else: foreach ($hot as $s):
                $up = $s['price_change'] >= 0;
                $dir = $up ? 'up' : 'down';
                $pct = $s['current_price'] != 0 ? round($s['price_change'] / $s['current_price'] * 100, 2) : 0;
            ?>
                <div class="card stock-card">
                    <div class="top">
                        <div>
                            <div class="sym"><?= htmlspecialchars($s['stock_symbol']) ?></div>
                            <div class="nm"><?= htmlspecialchars($s['stock_name']) ?></div>
                        </div>
                        <span class="pill <?= $dir ?>"><?= $up ? '▲' : '▼' ?> <?= $pct ?>%</span>
                    </div>
                    <div class="price mono <?= $dir ?>"><?= number_format($s['current_price'], 2) ?></div>
                    <div class="mono <?= $dir ?>" style="font-weight:700;">
                        <?= $up ? '+' : '' ?><?= number_format($s['price_change'], 2) ?>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>

        <!-- 最新專欄 -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>最新投資專欄</h2>
            <a href="columns.php">更多文章 →</a>
        </div>
        <div class="column-grid">
            <a class="card column-card" href="column_2317.php">
                <img class="thumb" src="assets/img/2317.jpg" alt="鴻海">
                <div class="body">
                    <span class="tag">產業分析</span>
                    <h3>鴻海(2317)全力鞏固輝達訂單　德州兩工廠簽約一次租十年</h3>
                    <div class="date">2025-06-04</div>
                </div>
            </a>
            <a class="card column-card" href="columns.php">
                <img class="thumb" src="assets/img/8227.jpg" alt="巨有科技">
                <div class="body">
                    <span class="tag">個股觀察</span>
                    <h3>營收年增近25%！巨有科技(8227)NRE 接單爆發性成長</h3>
                    <div class="date">2025-06-03</div>
                </div>
            </a>
            <a class="card column-card" href="columns.php">
                <img class="thumb" src="assets/img/6462.jpg" alt="神盾">
                <div class="body">
                    <span class="tag">籌碼焦點</span>
                    <h3>連虧16季還活著嗎？神盾(6462)加入三星、英特爾陣營</h3>
                    <div class="date">2025-06-03</div>
                </div>
            </a>
        </div>

        <!-- 最新新聞 -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>最新股市新聞</h2>
            <span class="note">靜態示意，之後可接真實新聞來源</span>
        </div>
        <div class="card news-list">
            <div class="news-item">
                <h4>台積電法說會前跌6元至849元　台股挫逾百點</h4>
                <p>美國宣布新的晶片出口管制，加上聯準會主席談話提高市場對關稅貿易戰的擔憂。</p>
                <div class="src">來源：靜態示意</div>
            </div>
            <div class="news-item">
                <h4>聯發科發重訊！第一季財報暨營運線上法說會登場</h4>
                <p>IC 設計大廠聯發科將公布最新一季財務報告與下一季業績展望。</p>
                <div class="src">來源：靜態示意</div>
            </div>
            <div class="news-item">
                <h4>鮑威爾：美聯儲隨時準備提供美元流動性</h4>
                <p>美聯儲已準備好在必要時透過與其他央行的互換額度提供美元流動性。</p>
                <div class="src">來源：靜態示意</div>
            </div>
        </div>

    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
