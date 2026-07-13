# 投資股股 InvestGoodGood

一個以 PHP + MySQL 打造的**公開台股資訊網站**（深色科技盤面風）。無需註冊、打開即看：市場指數、個股行情、投資專欄與市場新聞。

> 企管所 R46131111 李昶昇 個人專案。

## 技術棧

- PHP 8 + 原生 mysqli
- MySQL（資料庫名稱：`invest_db`）
- 本機以獨立 PHP + MySQL 執行（見下方）
- 前端：HTML / CSS，深色主題設計系統集中在 `partials/styles.css`

## 目錄結構

```
investgoodgood/
├── db.php              # 全站唯一資料庫連線設定（支援環境變數覆蓋）
├── index.php           # 首頁（hero + 市場指數 + 熱門股 + 專欄 + 新聞）
├── stocks.php          # 個股行情列表（可搜尋，資料來自 stocks 表）
├── columns.php         # 投資專欄列表 / column_2317.php 專欄文章
├── aboutus.php         # 關於我們
├── partials/
│   ├── styles.css      # 深色主題設計系統（全站共用，改視覺只改這裡）
│   ├── head.php        # 共用 <head>
│   ├── header.php      # 共用導覽列
│   └── footer.php      # 共用頁尾
├── assets/img/         # 圖片素材
├── start-local.sh      # 一鍵啟動本機執行
├── stop-local.sh
└── legacy/             # 已移除的帳號/付費功能與早期測試檔（保留備查）
```

> 帳號、登入、會員、訂閱付費等功能已移除並保留在 `legacy/`，網站現為純公開資訊站。
> 個股行情之後將改接永豐 API、專欄文章將由 Obsidian 筆記匯入、市場新聞接真實來源。

## 本機執行（免 MAMP 介面，推薦）

不需要開 MAMP 應用程式，用一個腳本即可在 localhost 跑起來（沿用 MAMP 保留的 MySQL 8 與 PHP binary、以及既有的 `invest_db` 資料）：

```bash
cd ~/projects/investgoodgood
./start-local.sh          # 啟動 MySQL(3307) + PHP 網頁伺服器(8888)
```

然後瀏覽器開啟 <http://localhost:8888/>。要停止時，在該視窗按 `Ctrl+C`（停網頁伺服器），MySQL 若要一併停用執行 `./stop-local.sh`。

- 連線參數（host/port/帳密/資料庫名）由 `start-local.sh` 透過環境變數傳給 `db.php`，預設走 `127.0.0.1:3307`、`root/root`、`invest_db`。
- 腳本開頭的路徑（MySQL/PHP/資料夾）可依你的環境調整。

## 本機執行（傳統 MAMP 方式）

1. 啟動 MAMP 的 Apache 與 MySQL。
2. 將 MAMP 的 Document Root 指到本資料夾。
3. `invest_db` 需包含資料表 `users`、`stocks`、`watchlist`、`payments`。
4. `db.php` 未設環境變數時，預設連 `localhost:3306`、`root/root`。
5. 瀏覽器開啟 `http://localhost:8888/`。

## 資料表（概要）

| 資料表 | 主要欄位 |
|--------|----------|
| `users` | name, id_passport, email, account, password, phone, membership_plan |
| `stocks` | stock_symbol, stock_name, current_price, price_change, volume, pe_ratio, dividend_yield, high_52w |
| `watchlist` | account, stock_symbol |
| `payments` | account, plan, card_last4, amount |
