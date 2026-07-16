<?php
/**
 * 統一的專欄文章來源，合併兩處：
 *  1. data/columns.json ——由 Obsidian 產業筆記匯入（你自己寫的，私人、不進版控）
 *  2. data/articles.php ——編輯部原創產業專欄（進版控）
 * 同 slug 時以你的 vault 筆記優先。回傳依日期新到舊排序。
 */
function load_articles(): array {
    $items = [];

    $json = __DIR__ . '/columns.json';
    if (is_file($json)) {
        $d = json_decode((string)file_get_contents($json), true);
        if (is_array($d)) $items = $d;
    }

    $editorial = require __DIR__ . '/articles.php';
    if (is_array($editorial)) {
        foreach ($editorial as $k => $v) {
            if (!isset($items[$k])) $items[$k] = $v;
        }
    }

    uasort($items, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
    return $items;
}
