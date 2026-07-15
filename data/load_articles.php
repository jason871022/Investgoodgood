<?php
/**
 * 統一的專欄文章來源。
 * 優先讀 data/columns.json（由 Obsidian 筆記匯入而來），
 * 沒有才用 data/articles.php 內建的示範文章。
 * 回傳以 slug 為鍵的關聯陣列。
 */
function load_articles(): array {
    $json = __DIR__ . '/columns.json';
    if (is_file($json)) {
        $data = json_decode((string)file_get_contents($json), true);
        if (is_array($data) && $data) {
            return $data;
        }
    }
    return require __DIR__ . '/articles.php';
}
