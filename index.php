<?php
// 首頁（公開）。
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/lib/news.php';
require_once __DIR__ . '/data/load_articles.php';
$articles = load_articles();

// 取全部個股，用來算盤面概況與熱門股
$all = [];
$res = $conn->query("SELECT stock_symbol, stock_name, current_price, price_change, volume
                     FROM stocks ORDER BY volume DESC");
if ($res) { while ($r = $res->fetch_assoc()) { $all[] = $r; } }

// 盤面概況（真實由資料庫計算，非假資料）
$up = $down = $flat = 0; $sumPct = 0.0; $totalVol = 0;
foreach ($all as $s) {
    $c = (float)$s['price_change'];
    if ($c > 0) $up++; elseif ($c < 0) $down++; else $flat++;
    if ((float)$s['current_price'] != 0) $sumPct += $c / (float)$s['current_price'] * 100;
    $totalVol += (int)$s['volume'];
}
$n = max(count($all), 1);
$avgPct = $sumPct / $n;
$hot = array_slice($all, 0, 6);

// 最新專欄（取前 3 篇）
$latest = array_slice($articles, 0, 3, true);

// 真實新聞
$news = fetch_news(6);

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
            <a href="stocks.php?q=2382">廣達</a>
        </div>
    </div>
</section>

<main>
    <div class="container">

        <!-- 盤面概況（由資料庫實算） -->
        <h2 class="section-title"><span class="bar"></span>盤面概況</h2>
        <div class="index-grid">
            <div class="card index-card">
                <div class="name">上漲家數</div>
                <div class="value mono up"><?= $up ?></div>
                <div class="chg">共 <?= count($all) ?> 檔</div>
            </div>
            <div class="card index-card">
                <div class="name">下跌家數</div>
                <div class="value mono down"><?= $down ?></div>
                <div class="chg">平盤 <?= $flat ?> 檔</div>
            </div>
            <div class="card index-card">
                <div class="name">平均漲跌幅</div>
                <div class="value mono <?= $avgPct >= 0 ? 'up' : 'down' ?>">
                    <?= $avgPct >= 0 ? '+' : '' ?><?= number_format($avgPct, 2) ?>%
                </div>
                <div class="chg"><?= $avgPct >= 0 ? '偏多' : '偏空' ?></div>
            </div>
            <div class="card index-card">
                <div class="name">總成交量</div>
                <div class="value mono"><?= number_format($totalVol) ?></div>
                <div class="chg">收錄個股加總</div>
            </div>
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
                $isUp = $s['price_change'] >= 0;
                $dir = $isUp ? 'up' : 'down';
                $pct = $s['current_price'] != 0 ? round($s['price_change'] / $s['current_price'] * 100, 2) : 0;
            ?>
                <a class="card stock-card" href="stock.php?symbol=<?= urlencode($s['stock_symbol']) ?>">
                    <div class="top">
                        <div>
                            <div class="sym"><?= htmlspecialchars($s['stock_symbol']) ?></div>
                            <div class="nm"><?= htmlspecialchars($s['stock_name']) ?></div>
                        </div>
                        <span class="pill <?= $dir ?>"><?= $isUp ? '▲' : '▼' ?> <?= $pct ?>%</span>
                    </div>
                    <div class="price mono <?= $dir ?>"><?= number_format($s['current_price'], 2) ?></div>
                    <div class="mono <?= $dir ?>" style="font-weight:700;">
                        <?= $isUp ? '+' : '' ?><?= number_format($s['price_change'], 2) ?>
                    </div>
                </a>
            <?php endforeach; endif; ?>
        </div>

        <!-- 最新專欄 -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>最新投資專欄</h2>
            <a href="columns.php">更多文章 →</a>
        </div>
        <div class="column-grid">
            <?php foreach ($latest as $slug => $a): ?>
                <a class="card column-card" href="column.php?slug=<?= urlencode($slug) ?>">
                    <?php if (!empty($a['image'])): ?>
                        <img class="thumb" src="<?= htmlspecialchars($a['image']) ?>" alt="">
                    <?php else: ?>
                        <div class="thumb-ph">
                            <?php if (!empty($a['code'])): ?><span class="code"><?= htmlspecialchars($a['code']) ?></span><?php endif; ?>
                            <span class="nm"><?= htmlspecialchars($a['name'] ?? $a['title']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="body">
                        <span class="tag"><?= htmlspecialchars($a['tag']) ?></span>
                        <h3><?= htmlspecialchars($a['title']) ?></h3>
                        <div class="date"><?= htmlspecialchars($a['date']) ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- 最新新聞（真實 RSS） -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>最新股市新聞</h2>
            <span class="note">來源：Google 新聞 · 台股</span>
        </div>
        <div class="card news-list">
            <?php if (empty($news)): ?>
                <div class="empty" style="padding:30px;">新聞暫時無法載入，請稍後再試。</div>
            <?php else: foreach ($news as $it): ?>
                <a class="news-item" href="<?= htmlspecialchars($it['link']) ?>" target="_blank" rel="noopener" style="display:block;">
                    <h4><?= htmlspecialchars($it['title']) ?></h4>
                    <div class="src">
                        <?= $it['source'] !== '' ? htmlspecialchars($it['source']) : '新聞來源' ?>
                        <?= $it['date'] !== '' ? ' · ' . htmlspecialchars($it['date']) : '' ?>
                    </div>
                </a>
            <?php endforeach; endif; ?>
        </div>

    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
