#!/bin/bash
#
# 一次同步全部：全台股宇宙 + 報價 + 基本面 + 大盤 + 你的筆記。
# 盤中想刷新報價，也可以只跑 load_universe.py（最快）。
#     ./scripts/sync_all.sh
#
set -e
cd "$(dirname "$0")/.."
source venv/bin/activate

echo "▸ 1/4 匯入專欄 + 個股近況（給詳情頁）"
python scripts/import_notes.py

echo "▸ 2/4 載入全台股 + 即時報價（永豐）"
python scripts/load_universe.py

echo "▸ 3/4 抓基本面/財務（yfinance，較久）"
python scripts/update_fundamentals.py

echo "▸ 4/4 抓大盤指數（加權/櫃買）"
python scripts/update_market.py

echo "✅ 全部同步完成。"
