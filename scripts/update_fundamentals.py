#!/usr/bin/env python3
"""
用 yfinance 抓台股「基本面 + 財務 + 產業」資料，更新 MySQL 的 stocks 表。
與 update_stocks.py 分工：
  - update_stocks.py     ：永豐 → 即時價量（跑得勤，盤中常更新）
  - update_fundamentals.py：yfinance → 基本面/財務（跑得少，一天一次即可）

安裝： pip install yfinance
執行： source venv/bin/activate && python scripts/update_fundamentals.py
清單： 讀 data/watchlist.txt（跟 update_stocks.py 同一份）
"""
import os
import sys
from pathlib import Path

try:
    from dotenv import load_dotenv
    load_dotenv(Path(__file__).resolve().parent.parent / ".env")
except ImportError:
    pass


def read_watchlist():
    path = Path(__file__).resolve().parent.parent / "data" / "watchlist.txt"
    syms = []
    if path.is_file():
        for line in path.read_text(encoding="utf-8").splitlines():
            c = line.split("#", 1)[0].strip()
            if c:
                syms.append(c)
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


def num(v):
    try:
        return float(v) if v is not None else None
    except (TypeError, ValueError):
        return None


def big(v):
    try:
        return int(v) if v is not None else None
    except (TypeError, ValueError):
        return None


def fetch_info(yf, sym):
    """台股上市用 .TW、上櫃用 .TWO；先試 .TW 再試 .TWO。"""
    for suffix in (".TW", ".TWO"):
        try:
            info = yf.Ticker(sym + suffix).info
            if info and (info.get("marketCap") or info.get("trailingPE") or info.get("trailingEps")):
                return info
        except Exception:
            continue
    return None


def main():
    import yfinance as yf
    db = get_db()
    cur = db.cursor()
    cur.execute("SELECT stock_symbol FROM stocks")
    symbols = [r[0] for r in cur.fetchall()]
    if not symbols:
        sys.exit("stocks 表是空的，請先跑 load_universe.py")
    print(f"要更新 {len(symbols)} 檔基本面")
    ok = 0
    for sym in symbols:
        info = fetch_info(yf, sym)
        if not info:
            print(f"  ✗ {sym} 抓不到 yfinance 資料")
            continue
        row = {
            "sym":            sym,
            "pe_ratio":       num(info.get("trailingPE")),
            "forward_pe":     num(info.get("forwardPE")),
            "pb_ratio":       num(info.get("priceToBook")),
            "dividend_yield": num(info.get("dividendYield")),
            "high_52w":       num(info.get("fiftyTwoWeekHigh")),
            "low_52w":        num(info.get("fiftyTwoWeekLow")),
            "market_cap":     big(info.get("marketCap")),
            "eps":            num(info.get("trailingEps")),
            "revenue":        big(info.get("totalRevenue")),
            "revenue_growth": num(info.get("revenueGrowth")),
            "profit_margin":  num(info.get("profitMargins")),
            "roe":            num(info.get("returnOnEquity")),
            "sector":         info.get("sector"),
            "industry":       info.get("industry"),
        }
        try:
            cur.execute(
                """UPDATE stocks SET
                     pe_ratio=%(pe_ratio)s, forward_pe=%(forward_pe)s, pb_ratio=%(pb_ratio)s,
                     dividend_yield=%(dividend_yield)s, high_52w=%(high_52w)s, low_52w=%(low_52w)s,
                     market_cap=%(market_cap)s, eps=%(eps)s, revenue=%(revenue)s,
                     revenue_growth=%(revenue_growth)s, profit_margin=%(profit_margin)s, roe=%(roe)s,
                     sector=%(sector)s, industry=%(industry)s, fund_updated=NOW()
                   WHERE stock_symbol=%(sym)s""",
                row,
            )
            ok += 1
            if ok % 200 == 0:
                db.commit()
                print(f"  ...已更新 {ok} 檔")
        except Exception as e:
            print(f"  ✗ {sym} 寫入失敗：{repr(e)[:80]}")

    db.commit()
    cur.close()
    db.close()
    print(f"完成，共更新 {ok} 檔基本面。")


if __name__ == "__main__":
    main()
