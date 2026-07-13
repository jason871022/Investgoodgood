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

## 本機執行（MAMP）

1. 啟動 MAMP 的 Apache 與 MySQL。
2. 將 MAMP 的 Document Root 指到本資料夾，或把本資料夾放進 `htdocs/`。
3. 在 phpMyAdmin 建立資料庫 `invest_db`，並建立資料表 `users`、`stocks`、`watchlist`、`payments`。
4. 若帳密不是 MAMP 預設的 `root / root`，請修改 `db.php`。
5. 瀏覽器開啟 `http://localhost/investgoodgood/`（實際路徑依 MAMP 設定）。

## 資料表（概要）

| 資料表 | 主要欄位 |
|--------|----------|
| `users` | name, id_passport, email, account, password, phone, membership_plan |
| `stocks` | stock_symbol, stock_name, current_price, price_change, volume, pe_ratio, dividend_yield, high_52w |
| `watchlist` | account, stock_symbol |
| `payments` | account, plan, card_last4, amount |
