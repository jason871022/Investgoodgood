<?php
    ob_start();
    
?>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>我的 HTML5 頁面</title>
<style type="text/css">
    body{
        background: <?php echo $_COOKIE['color']; ?>;
        font-size: <?php echo $_COOKIE['fontsize']; ?>;

    }
</style>
</head>
<body>
    NCKU BA
</body>
</html>