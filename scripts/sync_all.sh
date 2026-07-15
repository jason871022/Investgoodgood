#!/bin/bash
#
# 一次同步全部：Obsidian 筆記 → 觀察清單 → 即時報價 → 基本面。
# Obsidian 筆記有更新時，跑這一個就好：
#     ./scripts/sync_all.sh
#
set -e
cd "$(dirname "$0")/.."
source venv/bin/activate

echo "▸ 1/3 從筆記產生觀察清單 + 匯入專欄/近況"
python scripts/import_notes.py

echo "▸ 2/3 抓即時報價（永豐）"
python scripts/update_stocks.py

echo "▸ 3/3 抓基本面/財務（yfinance，檔數多時較久）"
python scripts/update_fundamentals.py

echo "✅ 全部同步完成。"
