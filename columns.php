<?php
// 投資專欄列表（公開）。之後文章內容將改由 Obsidian 筆記匯入。
$pageTitle = '投資專欄';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';

// 專欄文章清單（暫以陣列維護，日後可改為讀 Obsidian 匯出的資料）
$columns = [
    [
        'img'   => 'assets/img/2317.jpg',
        'tag'   => '產業分析',
        'title' => '鴻海(2317)全力鞏固輝達訂單　德州兩工廠簽約一次租十年',
        'date'  => '2025-06-04',
        'href'  => 'column_2317.php',
    ],
    [
        'img'   => 'assets/img/8227.jpg',
        'tag'   => '個股觀察',
        'title' => '營收年增近25%！巨有科技(8227)NRE 接單爆發性成長，需求火熱到客戶拿錢等設計',
        'date'  => '2025-06-03',
        'href'  => '#',
    ],
    [
        'img'   => 'assets/img/6462.jpg',
        'tag'   => '籌碼焦點',
        'title' => '連續虧損16季還活著嗎？神盾(6462)加入三星、英特爾陣營，股價能重返300元？',
        'date'  => '2025-06-03',
        'href'  => '#',
    ],
];
?>

<main>
    <div class="container">
        <h2 class="section-title" style="margin-top:8px;"><span class="bar"></span>投資專欄</h2>
        <p style="color:var(--muted); margin:0 0 8px;">深度個股分析與產業觀察，全部免費閱讀。</p>
        <p class="note" style="margin-bottom:26px;">未來文章將由整理中的 Obsidian 筆記匯入</p>

        <div class="column-grid">
            <?php foreach ($columns as $c): ?>
                <a class="card column-card" href="<?= htmlspecialchars($c['href']) ?>">
                    <img class="thumb" src="<?= htmlspecialchars($c['img']) ?>" alt="">
                    <div class="body">
                        <span class="tag"><?= htmlspecialchars($c['tag']) ?></span>
                        <h3><?= htmlspecialchars($c['title']) ?></h3>
                        <div class="date"><?= htmlspecialchars($c['date']) ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <div style="text-align:right; color:var(--dim); font-size:13px; margin-top:18px;">資料來源：優分析</div>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
