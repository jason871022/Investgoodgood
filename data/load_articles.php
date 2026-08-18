<?php
/**
 * 統一的專欄文章來源，合併兩處：
 *  1. data/columns.json ——由 Obsidian 產業筆記匯入（你自己寫的，私人、不進版控）
 *  2. data/articles.php ——編輯部原創產業專欄（進版控）
 * 同 slug 時以你的 vault 筆記優先。回傳依日期新到舊排序。
 */
function load_articles(): array {
    $items = [];

    // 公開版建置（靜態匯出上 GitHub Pages）時，只收公開的 articles.php，
    // 私人研究內容（vault 匯入、深度專欄）一律排除
    $publicBuild = (bool)getenv('IGG_PUBLIC_BUILD');

    $json = __DIR__ . '/columns.json';
    if (!$publicBuild && is_file($json)) {
        $d = json_decode((string)file_get_contents($json), true);
        if (is_array($d)) $items = $d;
    }

    // 用你近況筆記寫成的深度專欄（私人、不進 repo；優先於通用版）
    $extra = __DIR__ . '/columns_extra.php';
    if (!$publicBuild && is_file($extra)) {
        $e = require $extra;
        if (is_array($e)) {
            foreach ($e as $k => $v) { if (!isset($items[$k])) $items[$k] = $v; }
        }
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
