#!/bin/bash
#
# 停止 start-local.sh 啟動的獨立 MySQL（port 3307）。
# 網頁伺服器直接在其視窗按 Ctrl+C 即可，不需這個腳本。
#
if [ -f /tmp/mamp80.pid ]; then
    PID="$(cat /tmp/mamp80.pid)"
    if kill "$PID" 2>/dev/null; then
        echo "✔ 已停止 MySQL (PID $PID)"
    else
        echo "MySQL 可能已經停止。"
    fi
    rm -f /tmp/mamp80.pid
else
    echo "找不到 /tmp/mamp80.pid，MySQL 可能沒在跑。"
fi
