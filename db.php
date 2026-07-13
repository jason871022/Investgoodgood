<?php
/**
 * 全站唯一的資料庫連線設定。
 * 日後要換帳密、主機或資料庫名稱，只改這個檔即可，不用再一頁一頁改。
 *
 * 用法：在需要資料庫的頁面最上方（session_start() 之後）加上
 *     require_once __DIR__ . '/db.php';
 * 之後即可直接使用 $conn。
 */

// 資料庫設定（MAMP 預設帳密為 root / root）
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = 'root';
$DB_NAME = 'invest_db';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    // 開發階段顯示錯誤即可；正式上線應改成寫入 log、對使用者只顯示一般訊息
    die('資料庫連線失敗：' . $conn->connect_error);
}

// 統一使用 utf8mb4，支援完整中文與 emoji
$conn->set_charset('utf8mb4');
