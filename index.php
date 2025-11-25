<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>我的 HTML5 頁面</title>
</head>
<body>
   <?php
    $Page = $_GET['page'];


    $Page = max(1, min(10, $Page));

    if ($Page > 1) {
        echo "<a href='?page=" . ($Page - 1) . "'>&lt;</a> ";
    }

    for ($i = 1; $i <= 10; $i++) {
        if ($i == $Page) {
            
            echo "<strong>$i</strong> ";
        } else {
            echo "<a href='?page=$i'>$i</a> ";
        }
    }

    if ($Page < 10) {
        echo "<a href='?page=" . ($Page + 1) . "'>&gt;</a>";
    }
    ?>


</body>
</html>