#!/usr/bin/env python3
"""Recompute the morerows spans of the requirement tables that manual_check.py reports.

Usage: manual_table_spans.py <manual dir>

The tables are hierarchies: a row with all columns starts a group, a row with fewer
entries continues the cells to its left. A cell therefore spans down to the next row
that has an entry in its column or in a column left of it. Only tables whose spans do
not add up are rewritten.
"""
import os
import re
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from manual_remove import ROW_RE, Row  # noqa: E402
from manual_check import table_problems  # noqa: E402


def fix_body(body):
    pieces, rows, last = [], [], 0
    for m in ROW_RE.finditer(body):
        pieces.append(body[last:m.start()])
        rows.append(Row(m.group(0)))
        last = m.end()
    if not rows:
        return body
    width = max(len(row.entries) for row in rows)
    # the first column of every row: a row with k entries fills the last k columns
    first = [width - len(row.entries) for row in rows]
    for index, row in enumerate(rows):
        for offset, entry in enumerate(row.entries):
            column = first[index] + offset
            end = index + 1
            while end < len(rows) and first[end] > column:
                end += 1
            span = end - index - 1
            if entry.morerows != span:
                entry.set_morerows(span)
                row.dirty = True
    return pieces[0] + "".join(row.render() for row in rows) + body[last:]


def main():
    manual = sys.argv[1]
    for lang in sorted(os.listdir(manual)):
        ref = os.path.join(manual, lang, "ref")
        if not os.path.isdir(ref):
            continue
        for name in sorted(os.listdir(ref)):
            path = os.path.join(ref, name)
            if not name.startswith("requirements") or not table_problems(path):
                continue
            with open(path, encoding="utf-8", errors="surrogateescape") as f:
                text = f.read()
            bad = {int(p.split(":")[0].split()[1]) for p in table_problems(path)}
            counter = [0]

            def repl(m):
                counter[0] += 1
                if counter[0] not in bad:
                    return m.group(0)
                return m.group(1) + fix_body(m.group(2)) + m.group(3)

            text = re.sub(r"(<tbody\b[^>]*>)(.*?)(</tbody>)", repl, text, flags=re.S)
            with open(path, "w", encoding="utf-8", errors="surrogateescape") as f:
                f.write(text)
            print("%s/ref/%s: %s" % (lang, name, table_problems(path) or "spans recomputed"))


if __name__ == "__main__":
    main()
