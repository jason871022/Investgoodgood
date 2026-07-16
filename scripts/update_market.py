#!/usr/bin/env python3
"""
抓大盤指數（加權指數 TAIEX、櫃買指數）即時資料，寫成 data/market.json，
供首頁「大盤概況」顯示。
執行： source venv/bin/activate && python scripts/update_market.py
"""
import os
import sys
import time
import json
from pathlib import Path

try:
    from dotenv import load_dotenv
    load_dotenv(Path(__file__).resolve().parent.parent / ".env")
except ImportError:
    pass

OUT = Path(__file__).resolve().parent.parent / "data" / "market.json"


def snap_to_dict(sn):
    def f(name, d=0.0):
        try:
            v = getattr(sn, name, None)
            return float(v) if v is not None else d
        except (TypeError, ValueError):
            return d
    return {
        "level":  f("close"),
        "change": f("change_price"),
        "pct":    f("change_rate"),
        "amount": f("total_amount"),   # 成交金額（元）
        "volume": f("total_volume"),   # 成交量（張）
    }


def main():
    key, sec = os.getenv("SHIOAJI_API_KEY"), os.getenv("SHIOAJI_SECRET_KEY")
    if not key or not sec:
        sys.exit("✗ 缺少永豐金鑰（.env）")

    import shioaji as sj
    api = sj.Shioaji()
    api.login(api_key=key, secret_key=sec, fetch_contract=True)
    for _ in range(40):
        if str(getattr(api.Contracts, "status", "")).endswith("Fetched"):
            break
        time.sleep(1)

    out = {}
    targets = {"taiex": ("TSE", "001"), "otc": ("OTC", "101")}
    for name, (exch, code) in targets.items():
        try:
            idx = getattr(api.Contracts.Indexs, exch)[code]
            sn = api.snapshots([idx])[0]
            out[name] = snap_to_dict(sn)
            print(f"  ✓ {name}: 指數 {out[name]['level']}, 成交金額 {out[name]['amount']:.0f}")
        except Exception as e:
            print(f"  ✗ {name} 失敗：{repr(e)[:100]}")

    try:
        api.logout()
    except Exception:
        pass

    from datetime import datetime, timezone, timedelta
    out["updated"] = datetime.now(timezone(timedelta(hours=8))).strftime("%Y-%m-%d %H:%M")
    OUT.write_text(json.dumps(out, ensure_ascii=False, indent=1), encoding="utf-8")
    print(f"完成 → {OUT}")


if __name__ == "__main__":
    main()
