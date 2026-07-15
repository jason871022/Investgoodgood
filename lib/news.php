<?php
/**
 * 真實新聞抓取（Google News 台股 RSS，免金鑰）。
 * 具檔案快取（預設 15 分鐘），抓取失敗會退回舊快取，都沒有才回空陣列。
 *
 * 想換新聞來源：只要改 _news_fetch_rss() 裡的 RSS 網址即可
 * （例如鉅亨網 cnyes、Yahoo 股市、經濟日報等任何 RSS）。
 */

function fetch_news(int $limit = 6, string $query = '台股 股市'): array {
    $cacheFile = __DIR__ . '/../cache/news_' . md5($query) . '.json';
    $ttl = 900; // 快取 15 分鐘，避免每次開頁都對外抓

    if (is_file($cacheFile) && (time() - filemtime($cacheFile) < $ttl)) {
        $cached = json_decode((string)file_get_contents($cacheFile), true);
        if (is_array($cached)) return array_slice($cached, 0, $limit);
    }

    $items = _news_fetch_rss($query);
    if ($items) {
        @mkdir(dirname($cacheFile), 0775, true);
        @file_put_contents($cacheFile, json_encode($items, JSON_UNESCAPED_UNICODE));
        return array_slice($items, 0, $limit);
    }

    // 抓取失敗 → 退回舊快取（即使過期）
    if (is_file($cacheFile)) {
        $cached = json_decode((string)file_get_contents($cacheFile), true);
        if (is_array($cached)) return array_slice($cached, 0, $limit);
    }
    return [];
}

function _news_fetch_rss(string $query = '台股 股市'): array {
    $url = 'https://news.google.com/rss/search?' . http_build_query([
        'q'    => $query,
        'hl'   => 'zh-TW',
        'gl'   => 'TW',
        'ceid' => 'TW:zh-Hant',
    ]);

    $xml = _http_get($url, 8);
    if (!$xml) return [];

    $prev = libxml_use_internal_errors(true);
    $rss  = simplexml_load_string($xml);
    libxml_use_internal_errors($prev);
    if (!$rss || !isset($rss->channel->item)) return [];

    $out = [];
    foreach ($rss->channel->item as $it) {
        $title  = trim((string)$it->title);
        $link   = trim((string)$it->link);
        $date   = trim((string)$it->pubDate);
        $source = isset($it->source) ? trim((string)$it->source) : '';

        // Google News 標題常是「標題 - 來源」，把來源拆出來
        if ($source === '' && strpos($title, ' - ') !== false) {
            $parts  = explode(' - ', $title);
            $source = trim((string)array_pop($parts));
            $title  = trim(implode(' - ', $parts));
        }
        if ($title === '') continue;

        $out[] = [
            'title'  => $title,
            'link'   => $link,
            'source' => $source,
            'date'   => $date ? date('Y-m-d', strtotime($date)) : '',
        ];
        if (count($out) >= 20) break;
    }
    return $out;
}

function _http_get(string $url, int $timeout = 8): ?string {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (investgoodgood news fetcher)',
        ]);
        $data = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($data !== false && $code >= 200 && $code < 400) ? (string)$data : null;
    }
    $ctx  = stream_context_create(['http' => ['timeout' => $timeout, 'user_agent' => 'investgoodgood']]);
    $data = @file_get_contents($url, false, $ctx);
    return $data === false ? null : $data;
}
