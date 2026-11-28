#!/usr/bin/env python3
"""Check the manual of every language.

Usage: manual_check.py <manual dir>

Reports
- requirement tables (ref/requirements*.xml) whose rows do not have the same number of
  columns once the morerows spans are counted, or whose spans run past the table
- xi:include targets that do not exist (the English fallback for the translations)
- links (linkend) to an id that neither the language nor the English manual defines
"""
import os
import re
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from manual_remove import ROW_RE, Row, columns  # noqa: E402


def read(path):
    with open(path, encoding="utf-8", errors="surrogateescape") as f:
        return f.read()


def xml_files(base):
    for root, _, files in os.walk(base):
        if os.sep + "html" in root or os.sep + "figures" in root:
            continue
        for name in files:
            if name.endswith(".xml") or name.endswith(".xml.in"):
                yield os.path.join(root, name)


def table_problems(path):
    problems = []
    for index, body in enumerate(re.findall(r"<tbody\b[^>]*>(.*?)</tbody>", read(path), re.S)):
        rows = [Row(m.group(0)) for m in ROW_RE.finditer(body)]
        widths = {}
        pending = {}
        for number, (row, cols) in enumerate(zip(rows, columns(rows))):
            covered = [c for c, n in pending.items() if n > 0]
            widths.setdefault(len(set(cols) | set(covered)), []).append(number + 1)
            pending = {c: n - 1 for c, n in pending.items() if n - 1 > 0}
            for entry, c in zip(row.entries, cols):
                if entry.morerows > 0:
                    pending[c] = entry.morerows
        if len(widths) > 1:
            usual = max(widths, key=lambda w: len(widths[w]))
            odd = {w: r[:5] for w, r in widths.items() if w != usual}
            problems.append("table %d: %d columns expected, other widths in rows %s" % (index + 1, usual, odd))
        if pending:
            problems.append("table %d: spans run past the last row" % (index + 1))
    return problems


def main():
    manual = sys.argv[1]
    en_ids = set()
    for path in xml_files(os.path.join(manual, "en")):
        en_ids.update(re.findall(r'\bid="([^"]+)"', read(path)))
    count = 0
    for lang in sorted(os.listdir(manual)):
        base = os.path.join(manual, lang)
        if not os.path.isdir(os.path.join(base, "module_specs")) and not os.path.isdir(os.path.join(base, "ref")):
            continue
        ids = set(en_ids)
        files = list(xml_files(base))
        texts = {path: read(path) for path in files}
        for text in texts.values():
            ids.update(re.findall(r'\bid="([^"]+)"', text))
        for path in sorted(files):
            rel = os.path.relpath(path, manual)
            text = re.sub(r"<!--.*?-->", "", texts[path], flags=re.S)
            messages = []
            if os.path.basename(os.path.dirname(path)) == "ref" and os.path.basename(path).startswith("requirements"):
                messages += table_problems(path)
            for href in re.findall(r'<xi:include href="([^"]+)"', text):
                if "@" in href:
                    continue
                # a translation may leave out a file that its include falls back to English for
                if lang != "en" and not href.startswith("../"):
                    continue
                if not os.path.exists(os.path.normpath(os.path.join(os.path.dirname(path), href))):
                    messages.append("include of a missing file: " + href)
            for linkend in sorted(set(re.findall(r'linkend\s*=\s*"([^"]+)"', text))):
                if linkend not in ids:
                    messages.append("link to an unknown id: " + linkend)
            for message in messages:
                count += 1
                print("%s: %s" % (rel, message))
    print("problems: %d" % count)
    return 1 if count else 0


if __name__ == "__main__":
    sys.exit(main())
