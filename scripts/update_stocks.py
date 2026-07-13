#!/usr/bin/env python3
"""
用永豐 Shioaji API 抓即時個股報價，寫進 MySQL 的 stocks 表。
PHP 網站不變，仍讀 stocks 表；這支腳本負責「把真實資料灌進資料庫」。

── 安裝 ──────────────────────────────────────────────
    pip install shioaji python-dotenv mysql-connector-python

── 設定 ──────────────────────────────────────────────
    cp .env.example .env   # 填入 SHIOAJI_API_KEY / SHIOAJI_SECRET_KEY

── 執行 ──────────────────────────────────────────────
    python3 scripts/update_stocks.py
    # 可搭配 cron / launchd 定時更新（例如每分鐘、每 5 分鐘）

註：本檔是「接線範本」。Shioaji 的欄位名稱以官方文件為準
    （https://sinotrade.github.io/），若欄位對不上，調整 build_row() 即可。
"""

import os
import sys

try:
    from dotenv import load_dotenv
    load_dotenv()
except ImportError:
    pass  # 沒裝 dotenv 也可，改由系統環境變數提供

# 想更新哪些股票就列在這（之後可改成從 stocks 表讀現有清單）
SYMBOLS = ["2330", "2317", "2454", "2382", "2308", "3008", "2412", "2891"]


def get_db():
    import mysql.connector
    return mysql.connector.connect(
        host=os.getenv("DB_HOST", "127.0.0.1"),
        port=int(os.getenv("DB_PORT", "3307")),
        user=os.getenv("DB_USER", "root"),
        password=os.getenv("DB_PASS", "root"),
        database=os.getenv("DB_NAME", "invest_db"),
    )


def build_row(symbol, contract, snapshot):
    """把 Shioaji 的回傳轉成 stocks 表的一列。欄位對不上時改這裡。"""
    close = float(snapshot.close or 0)
    change = float(getattr(snapshot, "change_price", 0) or 0)
    volume = int(getattr(snapshot, "total_volume", 0) or 0)
    return {
        "stock_symbol":  symbol,
        "stock_name":    getattr(contract, "name", symbol),
        "current_price": close,
        "price_change":  change,
        "volume":        volume,
        # 下列欄位快照不一定有，先給 0 或另接其他 API；沒有就沿用資料庫舊值
        "pe_ratio":       float(getattr(snapshot, "pe_ratio", 0) or 0),
        "dividend_yield": float(getattr(snapshot, "yield_", 0) or 0),
        "high_52w":       float(getattr(snapshot, "high", 0) or 0),
    }


def upsert(cur, row):
    cur.execute(
        """
        INSERT INTO stocks
            (stock_symbol, stock_name, current_price, price_change, volume, pe_ratio, dividend_yield, high_52w)
        VALUES
            (%(stock_symbol)s, %(stock_name)s, %(current_price)s, %(price_change)s,
             %(volume)s, %(pe_ratio)s, %(dividend_yield)s, %(high_52w)s)
        ON DUPLICATE KEY UPDATE
            stock_name=VALUES(stock_name),
            current_price=VALUES(current_price),
            price_change=VALUES(price_change),
            volume=VALUES(volume)
        """,
        row,
    )


def main():
    api_key = os.getenv("SHIOAJI_API_KEY")
    secret  = os.getenv("SHIOAJI_SECRET_KEY")
    if not api_key or not secret:
        sys.exit("✗ 缺少 SHIOAJI_API_KEY / SHIOAJI_SECRET_KEY，請先設定 .env")

    import shioaji as sj
    api = sj.Shioaji()
    api.login(api_key=api_key, secret_key=secret)

    db = get_db()
    cur = db.cursor()
    updated = 0
    for sym in SYMBOLS:
        try:
            contract = api.Contracts.Stocks[sym]
            snap = api.snapshots([contract])[0]
            upsert(cur, build_row(sym, contract, snap))
            updated += 1
            print(f"  ✓ {sym} 更新完成")
        except Exception as e:
            print(f"  ✗ {sym} 失敗：{e}")

    db.commit()
    cur.close()
    db.close()
    api.logout()
    print(f"完成，共更新 {updated} 檔。")


if __name__ == "__main__":
    main()
