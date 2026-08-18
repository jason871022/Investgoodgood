<?php
// 個股行情 / 基本面篩選器（公開）。可用 ?q= 搜尋、前端排序與篩選。
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/lib/format.php';

$q = trim($_GET['q'] ?? '');
$stocks = [];
$cols = "stock_symbol, stock_name, current_price, price_change, pe_ratio, pb_ratio,
         dividend_yield, roe, profit_margin, market_cap, sector, industry";

if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $conn->prepare("SELECT $cols FROM stocks WHERE stock_symbol LIKE ? OR stock_name LIKE ? ORDER BY market_cap DESC");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) { $stocks[] = $r; }
    $stmt->close();
} else {
    // 公開版靜態匯出時輸出全部（搜尋改由前端過濾）；本機動態版維持前 300
    $limit = getenv('IGG_PUBLIC_BUILD') ? '' : ' LIMIT 300';
    $res = $conn->query("SELECT $cols FROM stocks ORDER BY market_cap DESC$limit");
    if ($res) { while ($r = $res->fetch_assoc()) { $stocks[] = $r; } }
}
$totalAll = (int)($conn->query("SELECT COUNT(*) c FROM stocks")->fetch_assoc()['c'] ?? 0);

// 產業（sector）選單、資料更新時間
$sectors = [];
foreach ($stocks as $s) { $t = tw_ind($s['sector']); if ($t && !in_array($t, $sectors)) $sectors[] = $t; }
sort($sectors);
$updated = $conn->query("SELECT MAX(fund_updated) d FROM stocks")->fetch_assoc()['d'] ?? '';

$pageTitle = '個股行情';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

<main>
    <div class="container">
        <h2 class="section-title" style="margin-top:8px;"><span class="bar"></span>個股行情 · 基本面篩選</h2>
        <p style="color:var(--muted); margin:0 0 6px;">
            即時報價來自永豐 API、基本面來自 yfinance。點欄位標題可排序，或用下方條件篩選。
        </p>
        <p style="color:var(--dim); font-size:13px; margin:0 0 20px;">
            <?php if ($q !== ''): ?>
                「<?= htmlspecialchars($q) ?>」找到 <span id="total"><?= count($stocks) ?></span> 檔
            <?php else: ?>
                收錄全台股 <?= number_format($totalAll) ?> 檔，此處顯示市值前 <span id="total"><?= count($stocks) ?></span> 檔 · 搜尋可查任一檔
            <?php endif; ?>
            <?= $updated ? ' · 基本面更新 ' . date('Y-m-d', strtotime($updated)) : '' ?>
        </p>

        <!-- 篩選列 -->
        <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:center; margin-bottom:18px;">
            <form class="search" style="max-width:320px; margin:0;" action="stocks.php" method="get">
                <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="搜尋代號或名稱…">
                <button type="submit">搜尋</button>
            </form>
            <select id="sectorFilter" onchange="applyFilters()"
                style="padding:11px 14px; border-radius:12px; background:var(--panel-solid); color:var(--text); border:1px solid var(--border); font-size:14px;">
                <option value="">全部產業</option>
                <?php foreach ($sectors as $sec): ?><option value="<?= htmlspecialchars($sec) ?>"><?= htmlspecialchars($sec) ?></option><?php endforeach; ?>
            </select>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button class="chip" data-f="yield:ge:4"  onclick="toggleChip(this)">殖利率 ≥ 4%</button>
                <button class="chip" data-f="pe:le:15"    onclick="toggleChip(this)">本益比 ≤ 15</button>
                <button class="chip" data-f="roe:ge:15"   onclick="toggleChip(this)">ROE ≥ 15%</button>
                <button class="chip" data-f="margin:ge:20" onclick="toggleChip(this)">淨利率 ≥ 20%</button>
            </div>
        </div>

        <?php if (empty($stocks)): ?>
            <div class="empty">找不到符合「<?= htmlspecialchars($q) ?>」的個股。<br>
                <a class="btn btn-ghost" href="stocks.php" style="margin-top:16px;">← 看全部個股</a></div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="quote screener" id="screener">
                <thead><tr>
                    <th data-sortable>個股</th>
                    <th data-sortable>現價</th>
                    <th data-sortable>漲跌%</th>
                    <th data-sortable>本益比</th>
                    <th data-sortable>股價淨值比</th>
                    <th data-sortable>殖利率</th>
                    <th data-sortable>ROE</th>
                    <th data-sortable>淨利率</th>
                    <th data-sortable>市值</th>
                    <th>產業</th>
                </tr></thead>
                <tbody>
                <?php foreach ($stocks as $s):
                    $up = $s['price_change'] >= 0; $dir = $up ? 'up' : 'down';
                    $pct = $s['current_price'] != 0 ? round($s['price_change'] / $s['current_price'] * 100, 2) : 0;
                    $roeP = $s['roe'] !== null ? (float)$s['roe'] * 100 : null;
                    $marP = $s['profit_margin'] !== null ? (float)$s['profit_margin'] * 100 : null;
                    $sec = tw_ind($s['sector']);
                ?>
                    <tr data-sector="<?= htmlspecialchars($sec) ?>"
                        data-yield="<?= $s['dividend_yield'] ?? '' ?>" data-pe="<?= $s['pe_ratio'] ?? '' ?>"
                        data-roe="<?= $roeP ?? '' ?>" data-margin="<?= $marP ?? '' ?>">
                        <td data-val="<?= (int)$s['stock_symbol'] ?>">
                            <a href="stock.php?symbol=<?= urlencode($s['stock_symbol']) ?>" style="color:inherit;">
                                <span class="nm"><?= htmlspecialchars($s['stock_name']) ?></span>
                                <span class="sym"><?= htmlspecialchars($s['stock_symbol']) ?></span>
                            </a>
                        </td>
                        <td data-val="<?= $s['current_price'] ?>" class="mono <?= $dir ?>"><?= number_format($s['current_price'], 2) ?></td>
                        <td data-val="<?= $pct ?>" class="mono <?= $dir ?>"><?= ($up ? '+' : '') . $pct ?>%</td>
                        <td data-val="<?= $s['pe_ratio'] ?? '' ?>" class="mono"><?= fmt_num($s['pe_ratio']) ?></td>
                        <td data-val="<?= $s['pb_ratio'] ?? '' ?>" class="mono"><?= fmt_num($s['pb_ratio']) ?></td>
                        <td data-val="<?= $s['dividend_yield'] ?? '' ?>" class="mono"><?= $s['dividend_yield'] ? number_format($s['dividend_yield'], 2) . '%' : '—' ?></td>
                        <td data-val="<?= $roeP ?? '' ?>" class="mono"><?= $roeP !== null ? number_format($roeP, 1) . '%' : '—' ?></td>
                        <td data-val="<?= $marP ?? '' ?>" class="mono"><?= $marP !== null ? number_format($marP, 1) . '%' : '—' ?></td>
                        <td data-val="<?= $s['market_cap'] ?? '' ?>" class="mono"><?= fmt_big($s['market_cap']) ?></td>
                        <td class="sym"><?= htmlspecialchars(tw_ind($s['industry'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</main>

<script>
(function () {
    const table = document.getElementById('screener');
    if (!table) return;

    // 排序
    table.querySelectorAll('th[data-sortable]').forEach((th, idx) => {
        th.style.cursor = 'pointer';
        th.addEventListener('click', () => {
            const asc = th.dataset.asc !== 'true';
            table.querySelectorAll('th').forEach(h => { h.dataset.asc = ''; h.textContent = h.textContent.replace(/[ ▲▼]+$/, ''); });
            th.dataset.asc = asc;
            th.textContent = th.textContent.replace(/[ ▲▼]+$/, '') + (asc ? ' ▲' : ' ▼');
            const rows = [...table.tBodies[0].rows];
            rows.sort((a, b) => {
                const av = parseFloat(a.cells[idx].dataset.val), bv = parseFloat(b.cells[idx].dataset.val);
                const an = isNaN(av) ? -Infinity : av, bn = isNaN(bv) ? -Infinity : bv;
                return asc ? an - bn : bn - an;
            });
            rows.forEach(r => table.tBodies[0].appendChild(r));
        });
    });

    window.toggleChip = function (el) { el.classList.toggle('on'); applyFilters(); };
    window.applyFilters = function () {
        const sector = document.getElementById('sectorFilter').value;
        const chips = [...document.querySelectorAll('.chip.on')].map(c => c.dataset.f);
        let shown = 0;
        [...table.tBodies[0].rows].forEach(tr => {
            let show = true;
            if (sector && tr.dataset.sector !== sector) show = false;
            for (const f of chips) {
                const [key, op, val] = f.split(':');
                const v = parseFloat(tr.dataset[key]);
                if (isNaN(v) || (op === 'ge' && !(v >= +val)) || (op === 'le' && !(v <= +val))) show = false;
            }
            tr.style.display = show ? '' : 'none';
            if (show) shown++;
        });
        document.getElementById('total').textContent = shown;
    };
})();
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
