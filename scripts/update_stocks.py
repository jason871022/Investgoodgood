#!/usr/bin/env python3
"""
用永豐 Shioaji API 抓即時個股報價，寫進 MySQL 的 stocks 表。
PHP 網站不變，仍讀 stocks 表；這支腳本負責「把真實資料灌進資料庫」。

── 安裝 ──────────────────────────────────────────────
    python3 -m venv venv && source venv/bin/activate
    pip install shioaji python-dotenv mysql-connector-python

── 設定 ──────────────────────────────────────────────
    cp .env.example .env   # 填入 SHIOAJI_API_KEY / SHIOAJI_SECRET_KEY

── 執行 ──────────────────────────────────────────────
    source venv/bin/activate
    python scripts/update_stocks.py
    # 想先用模擬環境測試整條流程： SHIOAJI_SIMULATION=1 python scripts/update_stocks.py

註：要抓「即時真實行情」，永豐的 API Token 必須有「正式環境(production)」權限，
    否則會出現 "Token doesn't have production permission"。請先在永豐完成 API 開通。
"""

import os
import sys
import time
from pathlib import Path

# 從專案根目錄讀 .env（不依賴當前工作目錄）
try:
    from dotenv import load_dotenv
    load_dotenv(Path(__file__).resolve().parent.parent / ".env")
except ImportError:
    pass

SYMBOLS = ["2330", "2317", "2454", "2382", "2308", "3008", "2412", "2891",
           "2882", "2881", "2303", "2468", "2615", "3030"]

SIMULATION = os.getenv("SHIOAJI_SIMULATION", "0") == "1"


def read_watchlist():
    """讀 data/watchlist.txt 的觀察清單（一行一檔，# 為註解）。"""
    path = Path(__file__).resolve().parent.parent / "data" / "watchlist.txt"
    syms = []
    if path.is_file():
        for line in path.read_text(encoding="utf-8").splitlines():
            code = line.split("#", 1)[0].strip()
            if code:
                syms.append(code)
    return syms


def get_db():
    import mysql.connector
    return mysql.connector.connect(
        host=os.getenv("DB_HOST", "127.0.0.1"),
        port=int(os.getenv("DB_PORT", "3307")),
        user=os.getenv("DB_USER", "root"),
        password=os.getenv("DB_PASS", "root"),
        database=os.getenv("DB_NAME", "invest_db"),
    )


def build_row(symbol, contract, snap):
    """把 Shioaji 快照轉成 stocks 表要更新的欄位。"""
    return {
        "stock_symbol":  symbol,
        "stock_name":    getattr(contract, "name", symbol),
        "current_price": float(getattr(snap, "close", 0) or 0),
        "price_change":  float(getattr(snap, "change_price", 0) or 0),
        "volume":        int(getattr(snap, "total_volume", 0) or 0),
    }


def upsert(cur, row):
    # 只更新價量與名稱；本益比/殖利率/52週高不在即時快照內，保留資料庫原值
    cur.execute(
        """
        INSERT INTO stocks (stock_symbol, stock_name, current_price, price_change, volume)
        VALUES (%(stock_symbol)s, %(stock_name)s, %(current_price)s, %(price_change)s, %(volume)s)
        ON DUPLICATE KEY UPDATE
            stock_name=VALUES(stock_name),
            current_price=VALUES(current_price),
            price_change=VALUES(price_change),
            volume=VALUES(volume)
        """,
        row,
    )


def main():
    key = os.getenv("SHIOAJI_API_KEY")
    sec = os.getenv("SHIOAJI_SECRET_KEY")
    if not key or not sec:
        sys.exit("✗ 缺少 SHIOAJI_API_KEY / SHIOAJI_SECRET_KEY，請確認 .env")

    import shioaji as sj
    api = sj.Shioaji(simulation=SIMULATION)
    print(f"環境：{'模擬(simulation)' if SIMULATION else '正式(production)'}")
    try:
        api.login(api_key=key, secret_key=sec, fetch_contract=True)
    except Exception as e:
        msg = repr(e)
        if "production permission" in msg:
            sys.exit("✗ 這組 Token 沒有正式環境權限，無法取得即時行情。\n"
                     "  請先到永豐完成 API 正式環境開通，或用 SHIOAJI_SIMULATION=1 測試流程。")
        sys.exit(f"✗ 登入失敗：{msg[:300]}")

    # 等合約資料下載完成
    for _ in range(40):
        if str(getattr(api.Contracts, "status", "")).endswith("Fetched"):
            break
        time.sleep(1)

    db = get_db()
    cur = db.cursor()
    symbols = read_watchlist() or SYMBOLS
    print(f"觀察清單共 {len(symbols)} 檔")
    updated = 0
    for sym in symbols:
        try:
            contract = api.Contracts.Stocks[sym]
            snap = api.snapshots([contract])[0]
            upsert(cur, build_row(sym, contract, snap))
            updated += 1
            print(f"  ✓ {sym} {getattr(contract, 'name', '')} 更新完成")
        except Exception as e:
            print(f"  ✗ {sym} 失敗：{repr(e)[:160]}")

    # 同步：把不在觀察清單裡的股票從資料庫移除（清單檔為唯一依據）
    removed = 0
    if symbols:
        placeholders = ",".join(["%s"] * len(symbols))
        cur.execute(f"DELETE FROM stocks WHERE stock_symbol NOT IN ({placeholders})", symbols)
        removed = cur.rowcount

    db.commit()
    cur.close()
    db.close()
    try:
        api.logout()
    except Exception:
        pass
    print(f"完成，更新 {updated} 檔" + (f"、移除 {removed} 檔不在清單的" if removed else "") + "。")


if __name__ == "__main__":
    main()
