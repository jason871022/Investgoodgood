<?php
// 個股行情列表（公開）。可用 ?q= 搜尋代號或名稱。
require_once __DIR__ . '/db.php';

$q = trim($_GET['q'] ?? '');
$stocks = [];

if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $conn->prepare(
        "SELECT stock_symbol, stock_name, current_price, price_change, volume, pe_ratio, dividend_yield, high_52w
         FROM stocks WHERE stock_symbol LIKE ? OR stock_name LIKE ? ORDER BY volume DESC"
    );
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) { $stocks[] = $r; }
    $stmt->close();
} else {
    $res = $conn->query(
        "SELECT stock_symbol, stock_name, current_price, price_change, volume, pe_ratio, dividend_yield, high_52w
         FROM stocks ORDER BY volume DESC"
    );
    if ($res) { while ($r = $res->fetch_assoc()) { $stocks[] = $r; } }
}

$pageTitle = '個股行情';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

<main>
    <div class="container">
        <h2 class="section-title" style="margin-top:8px;"><span class="bar"></span>個股行情</h2>
        <p style="color:var(--muted); margin:0 0 22px;">
            <?= $q !== ''
                ? '「' . htmlspecialchars($q) . '」的搜尋結果，共 ' . count($stocks) . ' 檔'
                : '目前收錄 ' . count($stocks) . ' 檔個股 · 即時報價來自永豐 API、基本面來自 yfinance' ?>
        </p>

        <form class="search" style="max-width:520px; margin:0 0 30px;" action="stocks.php" method="get">
            <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="輸入股票代號或名稱…">
            <button type="submit">搜尋</button>
        </form>

        <?php if (empty($stocks)): ?>
            <div class="empty">
                找不到符合「<?= htmlspecialchars($q) ?>」的個股。<br>
                <a class="btn btn-ghost" href="stocks.php" style="margin-top:16px;">← 看全部個股</a>
            </div>
        <?php else: ?>
            <div class="stock-grid">
                <?php foreach ($stocks as $s):
                    $up = $s['price_change'] >= 0;
                    $dir = $up ? 'up' : 'down';
                    $pct = $s['current_price'] != 0 ? round($s['price_change'] / $s['current_price'] * 100, 2) : 0;
                ?>
                    <a class="card stock-card" href="stock.php?symbol=<?= urlencode($s['stock_symbol']) ?>" style="display:block;">
                        <div class="top">
                            <div>
                                <div class="sym"><?= htmlspecialchars($s['stock_symbol']) ?> · 上市</div>
                                <div class="nm"><?= htmlspecialchars($s['stock_name']) ?></div>
                            </div>
                            <span class="pill <?= $dir ?>"><?= $up ? '▲' : '▼' ?> <?= $pct ?>%</span>
                        </div>
                        <div class="price mono <?= $dir ?>"><?= number_format($s['current_price'], 2) ?></div>
                        <div class="mono <?= $dir ?>" style="font-weight:700;">
                            <?= $up ? '+' : '' ?><?= number_format($s['price_change'], 2) ?>
                        </div>
                        <div class="stats">
                            <div><div class="k">成交量</div><div class="v mono"><?= number_format($s['volume']) ?></div></div>
                            <div><div class="k">本益比</div><div class="v mono"><?= number_format($s['pe_ratio'], 2) ?></div></div>
                            <div><div class="k">殖利率</div><div class="v mono"><?= number_format($s['dividend_yield'], 2) ?>%</div></div>
                            <div><div class="k">52週高</div><div class="v mono"><?= number_format($s['high_52w'], 2) ?></div></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
