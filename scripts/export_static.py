#!/usr/bin/env python3
"""
把網站匯出成「公開版靜態快照」（給 GitHub Pages 用）。

流程：
  1. 以 IGG_PUBLIC_BUILD=1 啟一個臨時 PHP 伺服器（port 8899）
     — 公開版會：股票表全量輸出、隱藏私人筆記/私人專欄、個股新聞改外連
  2. 爬所有頁面 → 改寫連結成靜態檔名（stock.php?symbol=X → stock-X.html）
  3. 注入前端搜尋 JS（原本的 ?q= 搜尋改為純前端過濾）
  4. 輸出到 build_public/，並複製 partials/styles.css 與 assets/

部署：跑完後執行 scripts/deploy_pages.sh（force push 到 gh-pages 分支）。
"""
import json
import os
import re
import shutil
import subprocess
import sys
import time
import urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
BUILD = ROOT / "build_public"
PHP = "/Applications/MAMP/bin/php/php8.4.1/bin/php"
PORT = 8899
BASE = f"http://127.0.0.1:{PORT}"

DB_ENV = {
    "DB_HOST": os.getenv("DB_HOST", "127.0.0.1"),
    "DB_PORT": os.getenv("DB_PORT", "3307"),
    "DB_USER": os.getenv("DB_USER", "root"),
    "DB_PASS": os.getenv("DB_PASS", "root"),
    "DB_NAME": os.getenv("DB_NAME", "invest_db"),
}


def get_symbols():
    import mysql.connector
    db = mysql.connector.connect(
        host=DB_ENV["DB_HOST"], port=int(DB_ENV["DB_PORT"]),
        user=DB_ENV["DB_USER"], password=DB_ENV["DB_PASS"], database=DB_ENV["DB_NAME"])
    cur = db.cursor()
    cur.execute("SELECT stock_symbol FROM stocks ORDER BY stock_symbol")
    syms = [r[0] for r in cur.fetchall()]
    cur.close(); db.close()
    return syms


def get_public_slugs():
    out = subprocess.check_output(
        [PHP, "-r", 'echo json_encode(array_keys(require "data/articles.php"));'],
        cwd=ROOT)
    return json.loads(out)


def rewrite_links(html: str) -> str:
    html = re.sub(r'stock\.php\?symbol=([A-Za-z0-9]+)', r'stock-\1.html', html)
    html = re.sub(r'column\.php\?slug=([A-Za-z0-9_-]+)', r'column-\1.html', html)
    # 首頁的快速搜尋連結（stocks.php?q=2330）直接指到個股頁
    html = re.sub(r'stocks\.php\?q=([A-Za-z0-9]+)', r'stock-\1.html', html)
    for php, static in (("index.php", "index.html"), ("stocks.php", "stocks.html"),
                        ("columns.php", "columns.html"), ("aboutus.php", "aboutus.html"),
                        ("column.php", "columns.html"), ("stock.php", "stocks.html")):
        html = html.replace(php, static)
    return html


SEARCH_JS = """
<script>
// 靜態版搜尋：純前端過濾（取代原本的 ?q= 後端搜尋）
(function () {
    var form = document.querySelector('form.search');
    var table = document.getElementById('screener');
    function applySearch(q) {
        if (!table) return;
        q = (q || '').trim().toLowerCase();
        var shown = 0;
        Array.prototype.forEach.call(table.tBodies[0].rows, function (tr) {
            var hit = !q || tr.cells[0].textContent.toLowerCase().indexOf(q) !== -1;
            tr.style.display = hit ? '' : 'none';
            if (hit) shown++;
        });
        var total = document.getElementById('total');
        if (total) total.textContent = shown;
    }
    if (form) {
        var input = form.querySelector('input[name=q]');
        if (table) {  // 行情頁：就地過濾
            form.addEventListener('submit', function (e) { e.preventDefault(); applySearch(input.value); });
            input.addEventListener('input', function () { applySearch(input.value); });
        }             // 其他頁（如首頁）：交給表單 GET 導到 stocks.html?q=…
    }
    if (table) {
        var q = new URLSearchParams(location.search).get('q');
        if (q) { applySearch(q); var i = document.querySelector('form.search input[name=q]'); if (i) i.value = q; }
    }
})();
</script>
"""


def fetch(path: str) -> str:
    with urllib.request.urlopen(f"{BASE}/{path}", timeout=60) as r:
        return r.read().decode("utf-8")


def save(name: str, html: str, inject_search=False):
    html = rewrite_links(html)
    if inject_search:
        html = html.replace("</body>", SEARCH_JS + "</body>")
    (BUILD / name).write_text(html, encoding="utf-8")


def main():
    if BUILD.exists():
        shutil.rmtree(BUILD)
    BUILD.mkdir()

    env = {**os.environ, **DB_ENV, "IGG_PUBLIC_BUILD": "1"}
    server = subprocess.Popen(
        [PHP, "-S", f"127.0.0.1:{PORT}", "-t", str(ROOT)],
        env=env, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    time.sleep(1.5)
    try:
        symbols = get_symbols()
        slugs = get_public_slugs()
        print(f"匯出：4 個主頁 + {len(slugs)} 篇專欄 + {len(symbols)} 檔個股頁")

        save("index.html", fetch("index.php"), inject_search=True)
        save("stocks.html", fetch("stocks.php"), inject_search=True)
        save("columns.html", fetch("columns.php"))
        save("aboutus.html", fetch("aboutus.php"))
        for s in slugs:
            save(f"column-{s}.html", fetch(f"column.php?slug={s}"))
        for i, sym in enumerate(symbols, 1):
            save(f"stock-{sym}.html", fetch(f"stock.php?symbol={sym}"))
            if i % 300 == 0:
                print(f"  ...個股頁 {i}/{len(symbols)}")

        # 靜態資源
        (BUILD / "partials").mkdir()
        shutil.copy2(ROOT / "partials" / "styles.css", BUILD / "partials" / "styles.css")
        shutil.copytree(ROOT / "assets", BUILD / "assets")
        (BUILD / ".nojekyll").write_text("")

        n = len(list(BUILD.rglob("*")))
        size = sum(f.stat().st_size for f in BUILD.rglob("*") if f.is_file()) / 1e6
        print(f"完成 → {BUILD}（{n} 個檔案，約 {size:.1f} MB）")
    finally:
        server.terminate()


if __name__ == "__main__":
    main()
