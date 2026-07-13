<?php
/**
 * 全站唯一的資料庫連線設定。
 * 日後要換帳密、主機或資料庫名稱，只改這個檔即可，不用再一頁一頁改。
 *
 * 連線參數可用環境變數覆蓋（DB_HOST/DB_PORT/DB_USER/DB_PASS/DB_NAME），
 * 未設定時採用 MAMP 預設值。start-local.sh 會設定這些環境變數。
 *
 * 用法：在需要資料庫的頁面最上方（session_start() 之後）加上
 *     require_once __DIR__ . '/db.php';
 * 之後即可直接使用 $conn。
 */

$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_PORT = (int)(getenv('DB_PORT') ?: 3306);
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS');
if ($DB_PASS === false) {          // 環境變數未設定時才用預設；允許設成空字串
    $DB_PASS = 'root';
}
$DB_NAME = getenv('DB_NAME') ?: 'invest_db';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if ($conn->connect_error) {
    // 開發階段顯示錯誤即可；正式上線應改成寫入 log、對使用者只顯示一般訊息
    die('資料庫連線失敗：' . $conn->connect_error);
}

// 統一使用 utf8mb4，支援完整中文與 emoji
$conn->set_charset('utf8mb4');
