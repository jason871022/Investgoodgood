<?php
/**
 * 全站共用的格式化與產業翻譯工具。
 */

if (!function_exists('fmt_big')) {
    function fmt_big($v) {                 // 大額金額 → 兆 / 億
        $v = (float)$v;
        if ($v <= 0) return '—';
        if ($v >= 1e12) return number_format($v / 1e12, 2) . ' 兆';
        if ($v >= 1e8)  return number_format($v / 1e8, 0) . ' 億';
        return number_format($v);
    }
}
if (!function_exists('fmt_pct')) {
    function fmt_pct($v) { return $v === null ? '—' : number_format((float)$v * 100, 2) . '%'; }
}
if (!function_exists('fmt_num')) {
    function fmt_num($v, $d = 2) { return ($v === null || $v == 0) ? '—' : number_format((float)$v, $d); }
}
if (!function_exists('tw_ind')) {
    function tw_ind($en) {                 // yfinance 英文產業別 → 中文
        static $map = [
            'Technology' => '科技', 'Communication Services' => '通訊服務',
            'Consumer Cyclical' => '非必需消費', 'Consumer Defensive' => '必需消費',
            'Financial Services' => '金融', 'Industrials' => '工業',
            'Basic Materials' => '原物料', 'Healthcare' => '醫療保健',
            'Energy' => '能源', 'Utilities' => '公用事業', 'Real Estate' => '房地產',
            'Semiconductors' => '半導體', 'Electronic Components' => '電子零組件',
            'Computer Hardware' => '電腦硬體', 'Telecom Services' => '電信服務',
            'Banks - Regional' => '銀行', 'Insurance - Life' => '壽險',
            'Marine Shipping' => '航運', 'Scientific & Technical Instruments' => '精密儀器',
            'Information Technology Services' => '資訊服務', 'Leisure' => '休閒娛樂',
            'Building Materials' => '建材', 'Chemicals' => '化學',
            'Specialty Chemicals' => '特用化學', 'Auto Parts' => '汽車零件',
            'Textile Manufacturing' => '紡織', 'Apparel Manufacturing' => '成衣',
        ];
        return $en ? ($map[$en] ?? $en) : '';
    }
}
