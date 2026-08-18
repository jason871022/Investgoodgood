#!/bin/bash
#
# 把 build_public/ 的靜態快照 force push 到 gh-pages 分支（GitHub Pages 發佈來源）。
# 每次都是全新單一 commit，不累積歷史、不污染 main。
#     ./scripts/export_static.py 先跑，再跑本腳本；或直接跑 publish_site.sh 一條龍。
set -e
cd "$(dirname "$0")/.."

[ -d build_public ] || { echo "找不到 build_public/，請先跑 scripts/export_static.py"; exit 1; }

REMOTE=$(git remote get-url origin)

cd build_public
rm -rf .git
git init -q -b gh-pages
git config user.name "jason871022"
git config user.email "79265559+jason871022@users.noreply.github.com"
git add -A
git commit -q -m "static snapshot $(date '+%Y-%m-%d %H:%M')"
git push -q --force "$REMOTE" gh-pages
rm -rf .git
echo "✅ 已發佈到 gh-pages → https://jason871022.github.io/Investgoodgood/"
