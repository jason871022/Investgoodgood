<?php
// 首頁（公開）。
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/lib/news.php';
require_once __DIR__ . '/lib/format.php';
require_once __DIR__ . '/data/load_articles.php';
$articles = load_articles();

// 大盤指數（由 update_market.py 產生）
$market = [];
$mf = __DIR__ . '/data/market.json';
if (is_file($mf)) { $market = json_decode((string)file_get_contents($mf), true) ?: []; }
$taiex = $market['taiex'] ?? null;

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

// 基本面排行榜
function lead($conn, $sql) { $out = []; $r = $conn->query($sql); if ($r) while ($x = $r->fetch_assoc()) $out[] = $x; return $out; }
$lb_yield = lead($conn, "SELECT stock_symbol c, stock_name n, dividend_yield v FROM stocks WHERE dividend_yield > 0 ORDER BY dividend_yield DESC LIMIT 5");
$lb_roe   = lead($conn, "SELECT stock_symbol c, stock_name n, roe*100 v FROM stocks WHERE roe IS NOT NULL ORDER BY roe DESC LIMIT 5");
$lb_pe    = lead($conn, "SELECT stock_symbol c, stock_name n, pe_ratio v FROM stocks WHERE pe_ratio > 0 ORDER BY pe_ratio ASC LIMIT 5");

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

        <!-- 大盤概況（真實加權指數 + 市場廣度） -->
        <h2 class="section-title"><span class="bar"></span>大盤概況<?php if (!empty($market['updated'])): ?><span class="note" style="margin-left:12px; font-weight:400;"><?= htmlspecialchars($market['updated']) ?></span><?php endif; ?></h2>
        <div class="index-grid">
            <?php if ($taiex): $td = $taiex['change'] >= 0 ? 'up' : 'down'; ?>
            <div class="card index-card">
                <div class="name">加權指數</div>
                <div class="value mono <?= $td ?>"><?= number_format($taiex['level'], 2) ?></div>
                <div class="chg mono <?= $td ?>"><?= $taiex['change'] >= 0 ? '▲ +' : '▼ ' ?><?= number_format($taiex['change'], 2) ?> (<?= number_format($taiex['pct'], 2) ?>%)</div>
            </div>
            <?php endif; ?>
            <div class="card index-card">
                <div class="name">上漲家數</div>
                <div class="value mono up"><?= $up ?></div>
                <div class="chg">下跌 <?= $down ?> · 平盤 <?= $flat ?></div>
            </div>
            <div class="card index-card">
                <div class="name">下跌家數</div>
                <div class="value mono down"><?= $down ?></div>
                <div class="chg">全市場 <?= number_format(count($all)) ?> 檔</div>
            </div>
            <?php if ($taiex && !empty($taiex['amount'])): ?>
            <div class="card index-card">
                <div class="name">大盤成交值</div>
                <div class="value mono"><?= fmt_big($taiex['amount']) ?></div>
                <div class="chg">加權指數成交金額</div>
            </div>
            <?php endif; ?>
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

        <!-- 基本面亮點 -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>基本面亮點</h2>
            <a href="stocks.php">完整篩選 →</a>
        </div>
        <div class="index-grid" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr));">
            <?php
            function lb_card($title, $rows, $suffix) { ?>
                <div class="card" style="padding:20px 22px;">
                    <div style="font-weight:800; margin-bottom:12px;"><?= $title ?></div>
                    <ol class="lb">
                        <?php foreach ($rows as $i => $x): ?>
                            <li><a href="stock.php?symbol=<?= urlencode($x['c']) ?>">
                                <span class="rank"><?= $i + 1 ?></span>
                                <span class="lb-nm"><?= htmlspecialchars($x['n']) ?> <span class="sym"><?= htmlspecialchars($x['c']) ?></span></span>
                                <span class="lb-val mono"><?= number_format((float)$x['v'], 2) . $suffix ?></span>
                            </a></li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            <?php }
            lb_card('💰 高殖利率', $lb_yield, '%');
            lb_card('📈 高 ROE', $lb_roe, '%');
            lb_card('🏷️ 低本益比', $lb_pe, '');
            ?>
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
