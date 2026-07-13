# 投資股股 InvestGoodGood

一個以 PHP + MySQL 打造的台股資訊會員網站。使用者註冊/登入後，可查看市場行情、管理自選股，並透過三種會員方案（免費 Basic / 進階 Premium / 專業 Elite）付費升級，解鎖 Elite 專屬投資專欄。

> 企管所 R46131111 李昶昇 個人專案。

## 技術棧

- PHP 8 + 原生 mysqli
- MySQL（資料庫名稱：`invest_db`）
- 本機以 MAMP 執行
- 前端：HTML / CSS（共用版型放在 `partials/`）

## 目錄結構

```
investgoodgood/
├── db.php              # 全站唯一資料庫連線設定（改帳密只改這裡）
├── index.php           # 入口（導向登入或首頁）
├── home.php            # 登入後首頁儀表板
├── login.php           # 登入頁     / login_process.php    登入處理
├── register.php        # 註冊頁     / register_process.php 註冊處理
├── watchlist.php       # 我的自選股
├── subscribe.php       # 訂閱方案選擇
├── payment.php         # 信用卡付款  / upgrade.php 會員升級處理
├── elite.php           # Elite 會員專屬專欄 / column_2317.php 專欄文章
├── member.php          # 會員專區    / change_password.php 修改密碼
├── aboutus.php         # 關於我們
├── logout.php          # 登出
├── partials/           # 共用版型（header.php / footer.php / styles.css）
├── assets/img/         # 圖片素材
├── api/                # 另一套獨立 API（使用 user_management 資料庫，PDO）
├── config/ models/     # 上述 api/ 使用的設定與資料模型
└── legacy/             # 早期測試/備份檔（未使用，保留備查）
```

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
