<?php
// 個股詳情頁（公開）。用 ?symbol=2330 指定。
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/lib/news.php';

$symbol = trim($_GET['symbol'] ?? '');
$stock = null;
if ($symbol !== '') {
    $stmt = $conn->prepare(
        "SELECT stock_symbol, stock_name, current_price, price_change, volume, pe_ratio, dividend_yield, high_52w
         FROM stocks WHERE stock_symbol = ? LIMIT 1"
    );
    $stmt->bind_param("s", $symbol);
    $stmt->execute();
    $stock = $stmt->get_result()->fetch_assoc() ?: null;
    $stmt->close();
}

$pageTitle = $stock ? "{$stock['stock_name']}（{$stock['stock_symbol']}）" : '找不到個股';

// 相關新聞（用股名當關鍵字）
$news = $stock ? fetch_news(6, $stock['stock_name'] . ' 股票') : [];

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

<main>
    <div class="container">
    <?php if (!$stock): ?>
        <div class="empty">
            找不到代號「<?= htmlspecialchars($symbol) ?>」的個股。<br>
            <a class="btn btn-ghost" href="stocks.php" style="margin-top:16px;">← 回個股行情</a>
        </div>
    <?php else:
        $up  = $stock['price_change'] >= 0;
        $dir = $up ? 'up' : 'down';
        $pct = $stock['current_price'] != 0 ? round($stock['price_change'] / $stock['current_price'] * 100, 2) : 0;
    ?>
        <div style="margin:6px 0 18px;"><a href="stocks.php" style="color:var(--accent); font-size:14px;">← 個股行情</a></div>

        <!-- 報價頭部 -->
        <div class="card" style="padding:28px 26px;">
            <div style="display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:16px;">
                <div>
                    <div class="sym" style="color:var(--dim); font-size:14px;"><?= htmlspecialchars($stock['stock_symbol']) ?> · 上市</div>
                    <h1 style="margin:4px 0 0; font-size:34px; font-weight:900;"><?= htmlspecialchars($stock['stock_name']) ?></h1>
                </div>
                <div style="text-align:right;">
                    <div class="mono <?= $dir ?>" style="font-size:44px; font-weight:800; line-height:1;"><?= number_format($stock['current_price'], 2) ?></div>
                    <div class="mono <?= $dir ?>" style="font-size:18px; font-weight:700; margin-top:6px;">
                        <?= $up ? '▲ +' : '▼ ' ?><?= number_format($stock['price_change'], 2) ?>（<?= $pct ?>%）
                    </div>
                </div>
            </div>
            <div class="stats" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(120px,1fr)); gap:14px 20px; margin-top:22px; padding-top:20px; border-top:1px solid var(--border);">
                <div><div class="k" style="color:var(--dim); font-size:12px;">成交量</div><div class="v mono" style="font-weight:700;"><?= number_format($stock['volume']) ?></div></div>
                <div><div class="k" style="color:var(--dim); font-size:12px;">本益比</div><div class="v mono" style="font-weight:700;"><?= number_format($stock['pe_ratio'], 2) ?></div></div>
                <div><div class="k" style="color:var(--dim); font-size:12px;">殖利率</div><div class="v mono" style="font-weight:700;"><?= number_format($stock['dividend_yield'], 2) ?>%</div></div>
                <div><div class="k" style="color:var(--dim); font-size:12px;">52週高</div><div class="v mono" style="font-weight:700;"><?= number_format($stock['high_52w'], 2) ?></div></div>
            </div>
        </div>

        <!-- 歷史走勢（待接 yfinance） -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>歷史走勢</h2>
            <span class="note">待接 yfinance 歷史股價</span>
        </div>
        <div class="card" style="padding:40px; text-align:center; color:var(--muted);">
            📈 這裡之後會放歷史股價走勢圖（yfinance 提供日 K / 月線、財務數據）。
        </div>

        <!-- 相關新聞（真實） -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span><?= htmlspecialchars($stock['stock_name']) ?> 相關新聞</h2>
            <span class="note">來源：Google 新聞</span>
        </div>
        <div class="card news-list">
            <?php if (empty($news)): ?>
                <div class="empty" style="padding:30px;">目前沒有相關新聞。</div>
            <?php else: foreach ($news as $it): ?>
                <a class="news-item" href="<?= htmlspecialchars($it['link']) ?>" target="_blank" rel="noopener" style="display:block;">
                    <h4><?= htmlspecialchars($it['title']) ?></h4>
                    <div class="src"><?= htmlspecialchars($it['source'] ?: '新聞來源') ?><?= $it['date'] ? ' · ' . htmlspecialchars($it['date']) : '' ?></div>
                </a>
            <?php endforeach; endif; ?>
        </div>

        <!-- 相關筆記（待接 Obsidian） -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>我的研究筆記</h2>
            <span class="note">待接 Obsidian 筆記庫</span>
        </div>
        <div class="card" style="padding:40px; text-align:center; color:var(--muted);">
            📝 這裡之後會顯示你 Obsidian 裡與 <?= htmlspecialchars($stock['stock_name']) ?> 相關的筆記。
        </div>

    <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
