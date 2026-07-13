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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="投資股股 InvestGoodGood — 台股行情、個股資訊與投資專欄">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="partials/styles.css">
</head>
<body>
