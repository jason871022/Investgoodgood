#!/usr/bin/env python3
"""
載入「全台股宇宙」：從永豐合約取得所有上市+上櫃股票（代號+名稱），
寫進 stocks 表，並抓即時報價。讓網站能查到任何一檔台股。

基本面另由 update_fundamentals.py 補（讀 stocks 表全部）。
執行： source venv/bin/activate && python scripts/load_universe.py
"""
import os
import sys
import time
from pathlib import Path

try:
    from dotenv import load_dotenv
    load_dotenv(Path(__file__).resolve().parent.parent / ".env")
except ImportError:
    pass


def get_db():
    import mysql.connector
    return mysql.connector.connect(
        host=os.getenv("DB_HOST", "127.0.0.1"), port=int(os.getenv("DB_PORT", "3307")),
        user=os.getenv("DB_USER", "root"), password=os.getenv("DB_PASS", "root"),
        database=os.getenv("DB_NAME", "invest_db"),
    )


def chunks(seq, n):
    for i in range(0, len(seq), n):
        yield seq[i:i + n]


def main():
    key, sec = os.getenv("SHIOAJI_API_KEY"), os.getenv("SHIOAJI_SECRET_KEY")
    if not key or not sec:
        sys.exit("✗ 缺少永豐金鑰（.env）")

    import shioaji as sj
    api = sj.Shioaji()
    api.login(api_key=key, secret_key=sec, fetch_contract=True)
    for _ in range(60):
        if str(getattr(api.Contracts, "status", "")).endswith("Fetched"):
            break
        time.sleep(1)

    # 收集所有上市+上櫃、代號為 4 位數字的股票（排除權證等）
    contracts = []
    for exch in (api.Contracts.Stocks.TSE, api.Contracts.Stocks.OTC):
        for c in exch:
            if c.code.isdigit() and len(c.code) == 4:
                contracts.append(c)
    print(f"永豐合約：找到 {len(contracts)} 檔股票")

    db = get_db()
    cur = db.cursor()

    # 1) 寫入代號+名稱（新股票插入、既有只更新名稱，保留價量/基本面）
    for c in contracts:
        cur.execute(
            """INSERT INTO stocks (stock_symbol, stock_name, current_price, price_change, volume)
               VALUES (%s, %s, 0, 0, 0)
               ON DUPLICATE KEY UPDATE stock_name = VALUES(stock_name)""",
            (c.code, c.name),
        )
    db.commit()
    print(f"代號+名稱已寫入資料庫")

    # 2) 批次抓即時報價
    priced = 0
    for chunk in chunks(contracts, 300):
        try:
            snaps = api.snapshots(chunk)
        except Exception as e:
            print(f"  ! 一批快照失敗，略過：{repr(e)[:80]}")
            continue
        for c, sn in zip(chunk, snaps):
            try:
                cur.execute(
                    "UPDATE stocks SET current_price=%s, price_change=%s, volume=%s WHERE stock_symbol=%s",
                    (float(sn.close or 0), float(getattr(sn, "change_price", 0) or 0),
                     int(getattr(sn, "total_volume", 0) or 0), c.code),
                )
                priced += 1
            except Exception:
                pass
        db.commit()
        print(f"  ...已更新報價 {priced} 檔")

    cur.close()
    db.close()
    try:
        api.logout()
    except Exception:
        pass
    print(f"完成：宇宙 {len(contracts)} 檔，其中 {priced} 檔有報價。")


if __name__ == "__main__":
    main()
