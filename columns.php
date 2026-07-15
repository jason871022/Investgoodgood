<?php
// 投資專欄列表（公開）。文章資料來自 Obsidian 匯入（data/columns.json）或內建示範。
require_once __DIR__ . '/data/load_articles.php';
$articles = load_articles();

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
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
