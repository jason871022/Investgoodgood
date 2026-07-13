<?php
// 投資專欄列表（公開）。文章資料來自 data/articles.php。
$articles = require __DIR__ . '/data/articles.php';

$pageTitle = '投資專欄';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

<main>
    <div class="container">
        <h2 class="section-title" style="margin-top:8px;"><span class="bar"></span>投資專欄</h2>
        <p style="color:var(--muted); margin:0 0 26px;">深度個股分析與投資觀念，全部免費閱讀。</p>

        <div class="column-grid">
            <?php foreach ($articles as $slug => $a): ?>
                <a class="card column-card" href="column.php?slug=<?= urlencode($slug) ?>">
                    <img class="thumb" src="<?= htmlspecialchars($a['image']) ?>" alt="">
                    <div class="body">
                        <span class="tag"><?= htmlspecialchars($a['tag']) ?></span>
                        <h3><?= htmlspecialchars($a['title']) ?></h3>
                        <div class="date"><?= htmlspecialchars($a['date']) ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
