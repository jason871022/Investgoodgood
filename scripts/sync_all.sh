#!/bin/bash
#
# 一次同步全部：全台股宇宙 + 報價 + 基本面 + 大盤 + 你的筆記。
# 盤中想刷新報價，也可以只跑 load_universe.py（最快）。
#     ./scripts/sync_all.sh
#
# 單步失敗不中斷：每一步都會跑到，最後回報哪幾步失敗
cd "$(dirname "$0")/.."
source venv/bin/activate

FAILED=()
run_step() {
    local label="$1"; shift
    echo "▸ $label"
    "$@" || FAILED+=("$label")
}

run_step "1/4 匯入專欄 + 個股近況（給詳情頁）" python scripts/import_notes.py
run_step "2/4 載入全台股 + 即時報價（永豐）"   python scripts/load_universe.py
run_step "3/4 抓基本面/財務（yfinance，較久）" python scripts/update_fundamentals.py
run_step "4/4 抓大盤指數（加權/櫃買）"         python scripts/update_market.py

if [ ${#FAILED[@]} -eq 0 ]; then
    echo "✅ 全部同步完成。"
else
    echo "⚠️  完成，但這些步驟失敗：${FAILED[*]}（其餘步驟已照常執行）"
    exit 1
fi
