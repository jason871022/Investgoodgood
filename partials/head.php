<?php
/**
 * 共用 <head> 起始段。用法：
 *   <?php $pageTitle = '個股行情'; include __DIR__ . '/partials/head.php'; ?>
 * 之後接頁面內容，最後 include footer.php 並收 </body></html>。
 */
$pageTitle = isset($pageTitle) ? $pageTitle . ' — 投資股股' : '投資股股 InvestGoodGood';
?><!DOCTYPE html>
<html lang="zh-TW">
<head>
    <script>
    // 盡早套用主題，避免載入時閃一下（FOUC）。優先讀使用者選擇，其次跟隨系統。
    (function () {
        try {
            var q = new URLSearchParams(location.search).get('theme');   // 可用 ?theme=light 覆蓋
            var t = (q === 'light' || q === 'dark') ? q : localStorage.getItem('theme');
            if (t !== 'light' && t !== 'dark') {
                t = (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) ? 'light' : 'dark';
            }
            document.documentElement.setAttribute('data-theme', t);
        } catch (e) {}
    })();
    function toggleTheme() {
        var cur  = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
        var next = cur === 'light' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', next);
        try { localStorage.setItem('theme', next); } catch (e) {}
    }
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="投資股股 InvestGoodGood — 台股行情、個股資訊與投資專欄">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="partials/styles.css">
</head>
<body>
