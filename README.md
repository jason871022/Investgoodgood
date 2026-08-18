# 投資股股 InvestGoodGood

一個以 PHP + MySQL 打造的**全台股基本面觀察網站**（深色科技盤面風、可切白天模式）。
無需註冊、打開即看：收錄**全台股約 1,980 檔**（上市＋上櫃），任一檔都查得到即時報價與基本面。

**🌐 線上版（每日收盤後更新的靜態快照）：<https://jason871022.github.io/Investgoodgood/>**

> 企管所 R46131111 李昶昇 個人專案。

## 功能亮點

| 頁面 | 說明 |
|------|------|
| 首頁 `index.php` | 大盤概況（加權指數／漲跌家數／成交值）、熱門股、基本面排行榜（高殖利率／高 ROE／低 PE）、最新專欄、即時新聞 |
| 個股行情 `stocks.php` | **基本面篩選器**：可排序表格（PE／PB／殖利率／ROE／淨利率／市值）＋產業下拉＋快速條件晶片，搜尋可查全部個股 |
| 個股詳情 `stock.php?symbol=` | 即時報價、52 週區間位置條、基本面體質水位條、財務與獲利、個股相關新聞 |
| 投資專欄 `columns.php` / `column.php?slug=` | 原創產業分析文章 |
| 關於 `aboutus.php` | 介紹頁 |

其他：日夜模式（右上 ☀/☾，記憶在 localStorage）、真實新聞（RSS＋15 分快取）。

## 技術棧與架構

- PHP 8 + 原生 mysqli、MySQL 8（資料庫 `invest_db`）
- 前端 HTML/CSS，設計系統集中在 `partials/styles.css`
- 資料由 Python 腳本灌入，**網站本身只讀資料庫與 JSON、不呼叫任何外部 API**：

```
永豐 Shioaji API ─┬─ load_universe.py       → 全台股代號＋即時報價
                  └─ update_market.py        → 加權/櫃買指數 → data/market.json
yfinance ──────────  update_fundamentals.py  → PE/殖利率/EPS/ROE/產業（stocks 表）
Google News RSS ───  lib/news.php            → 首頁/個股新聞（cache/ 快取 15 分）
                               ↓
                     PHP 網站（讀 MySQL 與 data/*.json）
```

## 目錄結構

```
investgoodgood/
├── db.php                      # 全站唯一 DB 連線（支援環境變數覆蓋）
├── index.php                   # 首頁
├── stocks.php                  # 個股行情（基本面篩選器）
├── stock.php                   # 個股詳情頁
├── columns.php / column.php    # 專欄列表 / 單篇
├── aboutus.php                 # 關於
├── partials/                   # styles.css + head/header/footer 共用版型
├── lib/                        # news.php（新聞）、format.php（格式化）
├── data/                       # articles.php（公開專欄）＋各資料 JSON（生成物不進 git）
├── scripts/
│   ├── load_universe.py        # 永豐 → 全台股＋報價
│   ├── update_fundamentals.py  # yfinance → 基本面（含限流間隔＋失敗重試）
│   ├── update_market.py        # 永豐 → 大盤指數
│   ├── sync_all.sh             # 一鍵全部同步（單步失敗不中斷）
│   ├── export_static.py        # 公開版靜態快照匯出（GitHub Pages 用）
│   ├── deploy_pages.sh         # 快照 force push 到 gh-pages 分支
│   ├── publish_site.sh         # 一條龍：匯出＋發佈
│   └── schema_fundamentals.sql # 基本面欄位 DDL
├── assets/img/                 # 圖片素材
├── .env.example                # 環境變數範本（複製為 .env 填入金鑰）
├── requirements.txt            # Python 相依
├── start-local.sh / stop-local.sh
└── legacy/                     # 已移除的帳號/付費功能（保留備查）
```

## 快速開始

```bash
# 1) 啟動網站（沿用 MAMP 的 MySQL8 + PHP binary，不需開 MAMP 介面）
./start-local.sh          # MySQL(3307) + PHP 網頁伺服器(8888)
# 瀏覽器開 http://localhost:8888/

# 2) Python 環境（第一次）
python3 -m venv venv && source venv/bin/activate
pip install -r requirements.txt
cp .env.example .env      # 填入永豐 API 金鑰

# 3) 同步資料
./scripts/sync_all.sh     # 報價 + 基本面 + 大盤一次更新
```

停止：網頁視窗 `Ctrl+C`；MySQL `./stop-local.sh`。

### 自動更新（cron 範例）

```bash
# 盤中每 5 分鐘刷報價＋大盤（週一~五）
*/5 9-13 * * 1-5 cd ~/projects/investgoodgood && ./venv/bin/python scripts/load_universe.py >> cache/update.log 2>&1 && ./venv/bin/python scripts/update_market.py >> cache/update.log 2>&1
# 收盤後跑一次基本面
5 14 * * 1-5 cd ~/projects/investgoodgood && ./venv/bin/python scripts/update_fundamentals.py >> cache/update.log 2>&1
```

## 永豐 API 注意事項

- Token 需有**正式環境（production）**權限（建立 API Key 時勾「正式環境」＋「行情」）
- API Key 有 **IP 綁定**，換網路需回永豐後台更新
- 只看行情不需要憑證檔（CA 憑證是下單用）

## 資料表（stocks 主要欄位）

`stock_symbol, stock_name, current_price, price_change, volume, pe_ratio, forward_pe, pb_ratio, dividend_yield, high_52w, low_52w, market_cap, eps, revenue, revenue_growth, profit_margin, roe, sector, industry, fund_updated`

> 帳號、登入、會員、訂閱付費等舊功能已移除並保留在 `legacy/`，網站現為純公開資訊站。
> `.env`、快取與個人研究資料（觀察清單、私人專欄等）均已 `.gitignore`，不進版控。
