<?php
// 單篇專欄文章。用 ?slug= 指定文章。
require_once __DIR__ . '/data/load_articles.php';
$articles = load_articles();
$slug = $_GET['slug'] ?? '';
$a = $articles[$slug] ?? null;

$pageTitle = $a ? $a['title'] : '找不到文章';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

<main>
    <div class="container">
    <?php if (!$a): ?>
        <div class="empty">
            找不到這篇文章。<br>
            <a class="btn btn-ghost" href="columns.php" style="margin-top:16px;">← 回專欄列表</a>
        </div>
    <?php else: ?>
        <article class="article">
            <div style="margin-bottom:18px;"><a href="columns.php" style="color:var(--accent); font-size:14px;">← 返回專欄列表</a></div>
            <span class="tag" style="display:inline-block; font-size:12px; font-weight:700; color:var(--accent); background:rgba(56,189,248,0.1); border:1px solid var(--border-glow); padding:2px 10px; border-radius:999px;"><?= htmlspecialchars($a['tag']) ?></span>
            <h1 style="margin-top:14px;"><?= htmlspecialchars($a['title']) ?></h1>
            <div class="meta">
                <?= htmlspecialchars($a['date']) ?>
                <?= !empty($a['source']) ? ' · 資料來源：' . htmlspecialchars($a['source']) : '' ?>
            </div>

            <?php if (!empty($a['image'])): ?>
                <img class="hero-img" src="<?= htmlspecialchars($a['image']) ?>" alt="">
            <?php endif; ?>

            <?php if (!empty($a['html'])): ?>
                <div class="note-html"><?= $a['html'] ?></div>
            <?php elseif (!empty($a['body'])):
                $inList = false;
                foreach ($a['body'] as $block):
                    [$type, $text] = $block;
                    if ($type === 'li' && !$inList) { echo '<ul>'; $inList = true; }
                    if ($type !== 'li' && $inList) { echo '</ul>'; $inList = false; }
                    if ($type === 'h'):   ?><h3><?= htmlspecialchars($text) ?></h3><?php
                    elseif ($type === 'li'): ?><li><?= htmlspecialchars($text) ?></li><?php
                    else: ?><p><?= htmlspecialchars($text) ?></p><?php
                    endif;
                endforeach;
                if ($inList) echo '</ul>';
            endif; ?>

            <p class="note" style="margin-top:26px;">※ 本文為教育與示範用途整理，不構成投資建議；投資有風險，決策請自行評估。</p>

            <div style="margin-top:24px;"><a class="btn btn-ghost" href="columns.php">← 返回專欄列表</a></div>
        </article>
    <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
