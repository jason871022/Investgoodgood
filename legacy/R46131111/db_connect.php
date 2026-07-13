<?php
$servername = "localhost"; // 資料庫主機名稱，通常是 localhost
$db_username = "您的資料庫使用者名稱"; // <-- 請替換為您的資料庫使用者名稱
$db_password = "您的資料庫密碼";     // <-- 請替換為您的資料庫密碼
$dbname = "您的資料庫名稱";         // <-- 請替換為您建立的資料庫名稱

// 建立連接
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// 檢查連接
if ($conn->connect_error) {
    // 在開發階段可以顯示詳細錯誤，但在生產環境應避免
    die("資料庫連接失敗: " . $conn->connect_error);
}
// 設定字符集為 utf8mb4，以支援更多字符
$conn->set_charset("utf8mb4");

// 您可以在這裡添加其他常用的資料庫設定，例如時區等
?> 