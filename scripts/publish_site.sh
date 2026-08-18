#!/bin/bash
# 一條龍：匯出公開版靜態快照 → 發佈到 GitHub Pages。
#     ./scripts/publish_site.sh
set -e
cd "$(dirname "$0")/.."
source venv/bin/activate
python scripts/export_static.py
./scripts/deploy_pages.sh
