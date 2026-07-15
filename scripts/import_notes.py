#!/usr/bin/env python3
"""
把 Obsidian 筆記轉成網站內容（只處理「你自己寫的」筆記）：
  - resources/券商報告/_產業MOC/*.md   → data/columns.json     （投資專欄＝產業分析）
  - resources/券商報告/個股/*/_近況.md → data/stock_notes.json （顯示在個股詳情頁）

不處理券商報告原文。用法：
    source venv/bin/activate
    python scripts/import_notes.py
"""
import os
import re
import json
from pathlib import Path

import markdown as md

VAULT = Path(os.getenv("VAULT", "/Users/lichangsheng/projects/second-brain"))
BASE = VAULT / "resources" / "券商報告"
DATA = Path(__file__).resolve().parent.parent / "data"

MD_EXT = ["tables", "sane_lists", "fenced_code"]


def parse_frontmatter(text):
    fm, body = {}, text
    if text.startswith("---"):
        end = text.find("\n---", 3)
        if end != -1:
            for line in text[3:end].splitlines():
                if ":" in line:
                    k, v = line.split(":", 1)
                    fm[k.strip()] = v.strip()
            body = text[end + 4:]
    return fm, body


def clean_md(body):
    # 去 wikilink：[[目標|顯示]] → 顯示、[[目標]] → 目標
    body = re.sub(r"\[\[([^\]|]*\|)?([^\]]*)\]\]", r"\2", body)
    lines = []
    skip_section = False
    for line in body.splitlines():
        s = line.strip()
        if s.startswith("#"):
            skip_section = bool(re.search(r"延伸", s))   # 跳過「延伸閱讀」類段落
            if re.match(r"^#\s", line):                  # 移除第一層 H1（標題另外顯示）
                continue
        if skip_section:
            continue
        if re.search(r"/(lint|organize|ingest|sync)\b", s):  # 個人工具備註略過
            continue
        line = re.sub(r"^(\s*)-\s*\[[ xX]\]\s*", r"\1- ", line)  # checkbox → bullet
        lines.append(line)
    return "\n".join(lines).strip()


def to_html(body):
    return md.markdown(clean_md(body), extensions=MD_EXT)


def excerpt_from(html, n=90):
    txt = re.sub(r"<[^>]+>", "", html)
    txt = re.sub(r"\s+", " ", txt).strip()
    return txt[:n]


def import_columns():
    src = BASE / "_產業MOC"
    out = {}
    for note in sorted(src.glob("*.md")):
        if note.name.startswith("_"):
            continue
        fm, body = parse_frontmatter(note.read_text(encoding="utf-8"))
        html = to_html(body)
        slug = note.stem                       # 例："記憶體產業"
        title = fm.get("title", slug).replace(" MOC", "").strip()
        out[slug] = {
            "slug": slug, "code": None, "name": None,
            "title": title, "tag": "產業分析",
            "date": fm.get("date", ""),
            "excerpt": excerpt_from(html),
            "image": None, "source": "自行整理之產業研究筆記",
            "html": html,
        }
    (DATA / "columns.json").write_text(json.dumps(out, ensure_ascii=False, indent=1), encoding="utf-8")
    print(f"專欄（產業分析）：{len(out)} 篇 → data/columns.json")


def import_stock_notes():
    src = BASE / "個股"
    out = {}
    for note in sorted(src.glob("*/_近況.md")):
        folder = note.parent.name
        code = folder.split(" ", 1)[0].strip()
        fm, body = parse_frontmatter(note.read_text(encoding="utf-8"))
        html = to_html(body)
        if "跑 /organize" in html or "跑 /ingest" in html or len(excerpt_from(html, 300)) < 150:
            continue                            # 跳過還沒整理的空筆記
        out[code] = {
            "code": code,
            "name": folder.split(" ", 1)[1].strip() if " " in folder else folder,
            "date": fm.get("date", ""),
            "html": html,
        }
    (DATA / "stock_notes.json").write_text(json.dumps(out, ensure_ascii=False, indent=1), encoding="utf-8")
    print(f"個股近況：{len(out)} 檔 → data/stock_notes.json")


def build_watchlist():
    """把「個股」資料夾裡有筆記的股票，自動寫進 data/watchlist.txt（保留既有手動項目）。"""
    src = BASE / "個股"
    wlfile = DATA / "watchlist.txt"
    entries = {}
    if wlfile.is_file():                       # 保留現有（含手動加的）
        for line in wlfile.read_text(encoding="utf-8").splitlines():
            code = line.split("#", 1)[0].strip()
            if code:
                entries[code] = line.split("#", 1)[1].strip() if "#" in line else ""
    for note in sorted(src.glob("*/_近況.md")):
        folder = note.parent.name
        code = folder.split(" ", 1)[0].strip()
        name = folder.split(" ", 1)[1].strip() if " " in folder else ""
        if code and code not in entries:
            entries[code] = name
    lines = ["# 觀察清單：由 Obsidian 個股筆記自動產生（＋保留手動項目）。",
             "# 新增筆記後跑 scripts/sync_all.sh，網站就會收錄該股。"]
    for code in sorted(entries, key=lambda c: (len(c), c)):
        lines.append(f"{code}   # {entries[code]}".rstrip())
    wlfile.write_text("\n".join(lines) + "\n", encoding="utf-8")
    print(f"觀察清單：{len(entries)} 檔 → data/watchlist.txt")


if __name__ == "__main__":
    build_watchlist()
    import_columns()
    import_stock_notes()
