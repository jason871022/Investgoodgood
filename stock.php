<?php
// 個股詳情頁（公開）。用 ?symbol=2330 指定。
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/lib/news.php';
require_once __DIR__ . '/lib/format.php';

$symbol = trim($_GET['symbol'] ?? '');
$s = null;
if ($symbol !== '') {
    $stmt = $conn->prepare("SELECT * FROM stocks WHERE stock_symbol = ? LIMIT 1");
    $stmt->bind_param("s", $symbol);
    $stmt->execute();
    $s = $stmt->get_result()->fetch_assoc() ?: null;
    $stmt->close();
}

$pageTitle = $s ? "{$s['stock_name']}（{$s['stock_symbol']}）" : '找不到個股';
// 公開版靜態匯出：不逐檔抓 RSS（近兩千次請求會被擋），新聞區改為外連
$publicBuild = (bool)getenv('IGG_PUBLIC_BUILD');
$news = ($s && !$publicBuild) ? fetch_news(6, $s['stock_name'] . ' 股票') : [];

// 該檔的研究筆記（由 Obsidian _近況 匯入）
$note = null;
$notesFile = __DIR__ . '/data/stock_notes.json';
if ($s && is_file($notesFile)) {
    $notes = json_decode((string)file_get_contents($notesFile), true);
    if (is_array($notes)) {
        $note = $notes[$s['stock_symbol']] ?? null;
    }
}

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

<main>
    <div class="container">
    <?php if (!$s): ?>
        <div class="empty">
            找不到代號「<?= htmlspecialchars($symbol) ?>」的個股。<br>
            <a class="btn btn-ghost" href="stocks.php" style="margin-top:16px;">← 回個股行情</a>
        </div>
    <?php else:
        $up  = $s['price_change'] >= 0;
        $dir = $up ? 'up' : 'down';
        $pct = $s['current_price'] != 0 ? round($s['price_change'] / $s['current_price'] * 100, 2) : 0;
    ?>
        <div style="margin:6px 0 18px;"><a href="stocks.php" style="color:var(--accent); font-size:14px;">← 個股行情</a></div>

        <!-- 報價頭部 -->
        <div class="card" style="padding:28px 26px;">
            <div style="display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:16px;">
                <div>
                    <div class="sym" style="color:var(--dim); font-size:14px;"><?= htmlspecialchars($s['stock_symbol']) ?> · 上市</div>
                    <h1 style="margin:4px 0 6px; font-size:34px; font-weight:900;"><?= htmlspecialchars($s['stock_name']) ?></h1>
                    <?php if (!empty($s['industry']) || !empty($s['sector'])): ?>
                        <span class="tag" style="display:inline-block; font-size:12px; font-weight:700; color:var(--accent); background:rgba(56,189,248,0.1); border:1px solid var(--border-glow); padding:2px 10px; border-radius:999px;">
                            <?= htmlspecialchars(trim(tw_ind($s['sector'] ?? '') . ' · ' . tw_ind($s['industry'] ?? ''), ' ·')) ?>
                        </span>
                    <?php endif; ?>
                </div>
                <div style="text-align:right;">
                    <div class="mono <?= $dir ?>" style="font-size:44px; font-weight:800; line-height:1;"><?= number_format($s['current_price'], 2) ?></div>
                    <div class="mono <?= $dir ?>" style="font-size:18px; font-weight:700; margin-top:6px;">
                        <?= $up ? '▲ +' : '▼ ' ?><?= number_format($s['price_change'], 2) ?>（<?= $pct ?>%）
                    </div>
                    <div style="color:var(--dim); font-size:12px; margin-top:6px;">成交量 <?= number_format($s['volume']) ?></div>
                </div>
            </div>

            <?php if ($s['low_52w'] && $s['high_52w'] && $s['high_52w'] > $s['low_52w']):
                $pos = max(0, min(100, ($s['current_price'] - $s['low_52w']) / ($s['high_52w'] - $s['low_52w']) * 100)); ?>
            <div style="margin-top:22px; padding-top:20px; border-top:1px solid var(--border);">
                <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:10px;">
                    <span style="color:var(--muted);">52週低 <span class="mono"><?= number_format($s['low_52w'], 2) ?></span></span>
                    <span style="color:var(--dim);">現價位於區間 <?= round($pos) ?>%</span>
                    <span style="color:var(--muted);">52週高 <span class="mono"><?= number_format($s['high_52w'], 2) ?></span></span>
                </div>
                <div class="range-track"><div class="range-fill" style="width:<?= $pos ?>%;"></div><div class="range-marker" style="left:<?= $pos ?>%;"></div></div>
            </div>
            <?php endif; ?>
        </div>

        <?php
        // 基本面體質一覽（視覺條）
        function fund_bar($label, $val, $max, $good, $mid, $suffix = '%') {
            if ($val === null) return;
            $fill  = max(4, min(100, $val / $max * 100));
            $level = $val >= $good ? '高' : ($val >= $mid ? '中等' : '偏低');
            echo '<div style="margin-bottom:15px;">';
            echo '<div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px;">';
            echo '<span style="color:var(--muted);">' . $label . '　<span style="color:var(--dim);">' . $level . '</span></span>';
            echo '<span class="mono" style="font-weight:700;">' . number_format($val, $val < 10 ? 2 : 1) . $suffix . '</span></div>';
            echo '<div class="mini-track"><div class="mini-fill" style="width:' . $fill . '%;"></div></div></div>';
        }
        $roeP = $s['roe'] !== null ? (float)$s['roe'] * 100 : null;
        $marP = $s['profit_margin'] !== null ? (float)$s['profit_margin'] * 100 : null;
        $yld  = ($s['dividend_yield'] !== null && $s['dividend_yield'] != 0) ? (float)$s['dividend_yield'] : null;
        ?>
        <?php if ($roeP !== null || $marP !== null || $yld !== null): ?>
        <div class="section-head"><h2 class="section-title"><span class="bar"></span>基本面體質一覽</h2>
            <span class="note">水位為相對刻度，非投資建議</span></div>
        <div class="card" style="padding:24px 26px;">
            <?php
            fund_bar('股東權益報酬 ROE', $roeP, 30, 20, 12);
            fund_bar('淨利率', $marP, 40, 20, 10);
            fund_bar('殖利率', $yld, 6, 4, 2.5);
            ?>
        </div>
        <?php endif; ?>

        <?php
        // 基本面指標
        $basics = [
            ['本益比 (PE)',      fmt_num($s['pe_ratio'])],
            ['預估本益比',        fmt_num($s['forward_pe'])],
            ['股價淨值比 (PB)',   fmt_num($s['pb_ratio'])],
            ['殖利率',           $s['dividend_yield'] !== null && $s['dividend_yield'] != 0 ? number_format($s['dividend_yield'], 2) . '%' : '—'],
            ['EPS',             fmt_num($s['eps'])],
            ['市值',             fmt_big($s['market_cap'])],
            ['52週高',           fmt_num($s['high_52w'])],
            ['52週低',           fmt_num($s['low_52w'])],
        ];
        // 財務與獲利
        $fin = [
            ['營收 (TTM)',       fmt_big($s['revenue'])],
            ['營收成長',          fmt_pct($s['revenue_growth'])],
            ['淨利率',           fmt_pct($s['profit_margin'])],
            ['股東權益報酬 ROE',  fmt_pct($s['roe'])],
        ];
        ?>

        <!-- 基本面 -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>基本面</h2>
            <span class="note">來源：yfinance<?= !empty($s['fund_updated']) ? ' · ' . date('Y-m-d', strtotime($s['fund_updated'])) : '' ?></span>
        </div>
        <div class="index-grid">
            <?php foreach ($basics as $b): ?>
                <div class="card index-card" style="padding:18px 20px;">
                    <div class="name"><?= $b[0] ?></div>
                    <div class="value mono" style="font-size:24px; margin-top:6px;"><?= $b[1] ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 財務與獲利 -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>財務與獲利</h2>
        </div>
        <div class="index-grid">
            <?php foreach ($fin as $f): ?>
                <div class="card index-card" style="padding:18px 20px;">
                    <div class="name"><?= $f[0] ?></div>
                    <div class="value mono" style="font-size:24px; margin-top:6px;"><?= $f[1] ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 相關新聞 -->
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span><?= htmlspecialchars($s['stock_name']) ?> 相關新聞</h2>
            <span class="note">來源：Google 新聞</span>
        </div>
        <div class="card news-list">
            <?php if ($publicBuild): ?>
                <a class="news-item" style="display:block;" target="_blank" rel="noopener"
                   href="https://news.google.com/search?q=<?= urlencode($s['stock_name'] . ' 股票') ?>&hl=zh-TW&gl=TW&ceid=TW:zh-Hant">
                    <h4>在 Google 新聞搜尋「<?= htmlspecialchars($s['stock_name']) ?>」的最新報導 →</h4>
                    <div class="src">Google 新聞 · 即時</div>
                </a>
            <?php elseif (empty($news)): ?>
                <div class="empty" style="padding:30px;">目前沒有相關新聞。</div>
            <?php else: foreach ($news as $it): ?>
                <a class="news-item" href="<?= htmlspecialchars($it['link']) ?>" target="_blank" rel="noopener" style="display:block;">
                    <h4><?= htmlspecialchars($it['title']) ?></h4>
                    <div class="src"><?= htmlspecialchars($it['source'] ?: '新聞來源') ?><?= $it['date'] ? ' · ' . htmlspecialchars($it['date']) : '' ?></div>
                </a>
            <?php endforeach; endif; ?>
        </div>

        <!-- 研究筆記（由 Obsidian 近況匯入；私人內容，公開版不輸出） -->
        <?php if (!$publicBuild): ?>
        <div class="section-head">
            <h2 class="section-title"><span class="bar"></span>我的研究筆記</h2>
            <?php if ($note): ?><span class="note">整理自公開券商報告<?= !empty($note['date']) ? ' · ' . htmlspecialchars($note['date']) : '' ?></span><?php endif; ?>
        </div>
        <?php if ($note): ?>
            <div class="card" style="padding:26px;">
                <div class="note-html"><?= $note['html'] ?></div>
                <p class="note" style="margin-top:18px;">※ 個人研讀筆記，非投資建議；投資有風險，決策請自行評估。</p>
            </div>
        <?php else: ?>
            <div class="card" style="padding:40px; text-align:center; color:var(--muted);">
                📝 目前還沒有 <?= htmlspecialchars($s['stock_name']) ?> 的研究筆記。
            </div>
        <?php endif; ?>
        <?php endif; /* !$publicBuild */ ?>

    <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
