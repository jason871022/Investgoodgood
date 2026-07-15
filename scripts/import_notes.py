#!/usr/bin/env python3
"""
把 Obsidian 的個股 _近況.md 筆記，轉成網站專欄（data/columns.json）。

只處理「你自己寫的」_近況 摘要，不碰券商報告原文。
用法：
    python scripts/import_notes.py                # 預設匯入 12 篇（示範）
    IMPORT_LIMIT=0 python scripts/import_notes.py  # 0 = 全部匯入
    VAULT=/path/to/vault python scripts/import_notes.py
"""
import os
import re
import json
from pathlib import Path

VAULT = Path(os.getenv("VAULT", "/Users/lichangsheng/projects/second-brain"))
NOTES_DIR = VAULT / "resources" / "券商報告" / "個股"
OUT = Path(__file__).resolve().parent.parent / "data" / "columns.json"
LIMIT = int(os.getenv("IMPORT_LIMIT", "12"))


def parse_frontmatter(text):
    fm = {}
    body = text
    if text.startswith("---"):
        end = text.find("\n---", 3)
        if end != -1:
            block = text[3:end]
            body = text[end + 4:]
            for line in block.splitlines():
                if ":" in line:
                    k, v = line.split(":", 1)
                    fm[k.strip()] = v.strip()
    return fm, body


def clean(s):
    s = re.sub(r"\[\[([^\]|]*\|)?([^\]]*)\]\]", r"\2", s)   # [[a|b]] -> b
    s = s.replace("**", "").replace("`", "").strip()
    return s


def to_blocks(body):
    blocks = []
    for raw in body.splitlines():
        line = raw.rstrip()
        s = line.strip()
        if not s:
            continue
        if s.startswith("#"):                      # markdown 標題
            if re.match(r"^#+\s*延伸", s):         # 延伸(內部連結)區塊就停止
                break
            text = clean(re.sub(r"^#+\s*", "", s))
            if text and not text.startswith("🏢"):
                blocks.append(["h", text])
        elif s.startswith(">"):                    # blockquote 略過
            continue
        elif s.startswith(("- ", "* ")):
            t = clean(s[2:])
            if t:
                blocks.append(["li", t])
        elif re.match(r"^\*\*[^*]+\*\*$", s):       # 整行粗體 = 小標
            blocks.append(["h", clean(s)])
        else:
            t = clean(s)
            if t:
                blocks.append(["p", t])
    return blocks


def is_substantial(blocks):
    # 過濾掉還沒整理、只有模板的空筆記
    text = " ".join(b[1] for b in blocks)
    if "跑 /organize" in text or "跑 /ingest" in text:
        return False
    return len(blocks) >= 5 and len(text) >= 200


def main():
    if not NOTES_DIR.is_dir():
        raise SystemExit(f"找不到筆記資料夾：{NOTES_DIR}")

    articles = []
    for note in sorted(NOTES_DIR.glob("*/_近況.md")):
        folder = note.parent.name            # 例："3037 欣興"
        parts = folder.split(" ", 1)
        code = parts[0].strip()
        name = parts[1].strip() if len(parts) > 1 else folder

        fm, body = parse_frontmatter(note.read_text(encoding="utf-8"))
        blocks = to_blocks(body)
        if not is_substantial(blocks):
            continue

        excerpt = next((b[1] for b in blocks if b[0] == "p"), "")[:80]
        articles.append({
            "slug":    code,
            "code":    code,
            "name":    name,
            "title":   f"{name}（{code}）近況觀察",
            "tag":     "個股觀察",
            "date":    fm.get("date", ""),
            "excerpt": excerpt,
            "image":   None,
            "source":  "整理自公開券商報告",
            "body":    blocks,
        })

    # 依日期新到舊排序
    articles.sort(key=lambda a: a["date"], reverse=True)
    if LIMIT > 0:
        articles = articles[:LIMIT]

    out = {a["slug"]: a for a in articles}
    OUT.write_text(json.dumps(out, ensure_ascii=False, indent=1), encoding="utf-8")
    print(f"完成：匯入 {len(out)} 篇專欄 → {OUT}")


if __name__ == "__main__":
    main()
