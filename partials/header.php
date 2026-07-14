<?php
// 共用頂部導覽列（公開資訊網站，無帳號功能）。
// 依目前頁面自動高亮對應的選單項目。
$__cur = basename($_SERVER['SCRIPT_NAME'] ?? '');
$__nav = [
    'index.php'   => '首頁',
    'stocks.php'  => '個股行情',
    'columns.php' => '投資專欄',
    'aboutus.php' => '關於',
];
?>
<header class="site-header">
    <nav class="nav">
        <a class="brand" href="index.php">
            <span class="logo-dot"></span>
            <span>投資<span class="grad-text">股股</span></span>
        </a>
        <div class="nav-end">
            <div class="nav-links" id="navlinks">
                <?php foreach ($__nav as $file => $label): ?>
                    <a href="<?= $file ?>"<?= $__cur === $file ? ' class="active"' : '' ?>><?= $label ?></a>
                <?php endforeach; ?>
            </div>
            <button class="theme-toggle" onclick="toggleTheme()" aria-label="切換日夜模式" title="切換日夜模式">
                <span class="sun">☀</span><span class="moon">☾</span>
            </button>
            <button class="nav-toggle" aria-label="選單" onclick="document.getElementById('navlinks').classList.toggle('open')">☰</button>
        </div>
    </nav>
</header>
