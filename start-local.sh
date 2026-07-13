#!/bin/bash
#
# 在 localhost 執行 investgoodgood —— 完全不需要 MAMP 介面。
# 使用 MAMP 保留下來的 MySQL 8 與 PHP binary，沿用現有的 invest_db 資料。
#
# 用法：  ./start-local.sh
# 停止：  在本視窗按 Ctrl+C（會停掉網頁伺服器；MySQL 用 ./stop-local.sh 停）
#
set -e

PROJECT_DIR="$(cd "$(dirname "$0")" && pwd)"

# ── 可依你的環境調整 ────────────────────────────────
MYSQLD="/Applications/MAMP/Library/bin/mysql80/bin/mysqld"
MYSQL_CLI="/usr/local/mysql/bin/mysql"
PHP="/Applications/MAMP/bin/php/php8.4.1/bin/php"
DATADIR="/Applications/MAMP/db/mysql80"
DB_PORT=3307
DB_SOCKET="/tmp/mamp80.sock"
WEB_PORT=8888
# ────────────────────────────────────────────────

# 1) 啟動 MySQL（若尚未在跑）
if "$MYSQL_CLI" -u root -proot -h 127.0.0.1 -P "$DB_PORT" -e "SELECT 1" >/dev/null 2>&1; then
    echo "✔ MySQL 已在 127.0.0.1:$DB_PORT 執行"
else
    echo "→ 啟動 MySQL（port $DB_PORT，資料：$DATADIR）..."
    nohup "$MYSQLD" \
        --datadir="$DATADIR" \
        --port="$DB_PORT" \
        --socket="$DB_SOCKET" \
        --pid-file=/tmp/mamp80.pid \
        --log-error=/tmp/mamp80.err \
        --mysqlx=OFF >/dev/null 2>&1 &
    disown
    for i in $(seq 1 30); do
        "$MYSQL_CLI" -u root -proot -h 127.0.0.1 -P "$DB_PORT" -e "SELECT 1" >/dev/null 2>&1 && break
        sleep 1
    done
    echo "✔ MySQL 已啟動"
fi

# 2) 啟動 PHP 內建網頁伺服器（把連線設定用環境變數傳給 db.php）
export DB_HOST=127.0.0.1 DB_PORT="$DB_PORT" DB_USER=root DB_PASS=root DB_NAME=invest_db
echo ""
echo "════════════════════════════════════════════════"
echo "  網站已啟動： http://localhost:$WEB_PORT/"
echo "  按 Ctrl+C 可停止網頁伺服器"
echo "════════════════════════════════════════════════"
echo ""
exec "$PHP" -S "localhost:$WEB_PORT" -t "$PROJECT_DIR"
