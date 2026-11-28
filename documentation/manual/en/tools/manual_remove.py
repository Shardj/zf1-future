#!/usr/bin/env python3
"""Remove a component from the DocBook manual, in every language.

Usage: manual_remove.py <manual dir> <spec.json> [--dry-run]

spec.json:
{
  "classes":  ["Zend_Service_Yahoo"],            class names; names that start with one of them match too
  "chapters": ["Zend_Service_Yahoo.xml"],        files in <lang>/module_specs to delete, with their xi:include blocks
  "linkends": ["zend.service.yahoo"],            list items linking there are removed
  "sections": ["zend.cache.backends.xcache"]     elements with these ids are removed from the files that hold them
}

What it edits:
- deletes the chapter files and their <xi:include> blocks in manual*.xml.in
- removes <listitem> elements whose only content is a link to one of the linkends
- removes elements with one of the section ids
- requirement tables (ref/requirements*.xml): removes the rows of the classes and keeps the
  morerows spans of the neighbouring cells right; removes the classes from comma lists
"""
import json
import os
import re
import sys


def class_pattern(classes):
    return r"(?:" + "|".join(re.escape(c) for c in classes) + r")(?:_[A-Za-z0-9_]+)?"


# ---------------------------------------------------------------- CALS tables

ROW_RE = re.compile(r"[ \t]*<row\b[^>]*>.*?</row>[ \t]*\n?", re.S)
ENTRY_RE = re.compile(r"<entry\b([^>]*?)(/>|>(.*?)</entry>)", re.S)


class Entry:
    def __init__(self, attrs, body, selfclosing):
        self.attrs = attrs
        self.body = body
        self.selfclosing = selfclosing

    @property
    def morerows(self):
        m = re.search(r'morerows="(\d+)"', self.attrs)
        return int(m.group(1)) if m else 0

    def set_morerows(self, n):
        if n <= 0:
            self.attrs = re.sub(r'\s*morerows="\d+"', "", self.attrs)
        elif "morerows=" in self.attrs:
            self.attrs = re.sub(r'morerows="\d+"', 'morerows="%d"' % n, self.attrs)
        else:
            self.attrs += ' morerows="%d"' % n

    def render(self, indent):
        if self.selfclosing:
            return "%s<entry%s/>" % (indent, self.attrs)
        return "%s<entry%s>%s</entry>" % (indent, self.attrs, self.body)


class Row:
    def __init__(self, text):
        self.text = text
        m = re.match(r"([ \t]*)(<row\b[^>]*>)(.*)</row>([ \t]*\n?)$", text, re.S)
        self.indent, self.open, inner, self.tail = m.group(1), m.group(2), m.group(3), m.group(4)
        self.entries = [Entry(e.group(1), e.group(3) or "", e.group(2) == "/>") for e in ENTRY_RE.finditer(inner)]
        self.dirty = False

    def render(self):
        if not self.dirty:
            return self.text
        entry_indent = self.indent + "    "
        body = "\n".join(e.render(entry_indent) for e in self.entries)
        return "%s%s\n%s\n%s</row>%s" % (self.indent, self.open, body, self.indent, self.tail or "\n")


def columns(rows):
    """For every row, the column index of each of its entries (spans from above taken into account)."""
    result = []
    pending = {}  # column -> rows still covered
    for row in rows:
        cols = []
        col = 0
        for entry in row.entries:
            while pending.get(col, 0) > 0:
                col += 1
            cols.append(col)
            col += 1
        result.append(cols)
        new_pending = {c: n - 1 for c, n in pending.items() if n - 1 > 0}
        for entry, c in zip(row.entries, cols):
            if entry.morerows > 0:
                new_pending[c] = entry.morerows
        pending = new_pending
    return result


def delete_row(rows, index):
    cols = columns(rows)
    # spans that start above and cover the row get shorter
    for r in range(index):
        for entry in rows[r].entries:
            if entry.morerows > 0 and r + entry.morerows >= index:
                entry.set_morerows(entry.morerows - 1)
                rows[r].dirty = True
    # spans that start in the row move to the next one
    row = rows[index]
    moving = [(c, e) for e, c in zip(row.entries, cols[index]) if e.morerows > 0]
    if moving and index + 1 < len(rows):
        nxt = rows[index + 1]
        merged = list(zip(cols[index + 1], nxt.entries))
        for c, e in moving:
            e.set_morerows(e.morerows - 1)
            merged.append((c, e))
        merged.sort(key=lambda item: item[0])
        nxt.entries = [e for _, e in merged]
        nxt.dirty = True
    del rows[index]


def edit_table_body(body, cpat):
    pieces = []
    rows = []
    last = 0
    for m in ROW_RE.finditer(body):
        pieces.append(body[last:m.start()])
        rows.append(Row(m.group(0)))
        last = m.end()
    trailer = body[last:]
    if not rows:
        return body, 0

    # text between rows is kept only in front of the first one, the rest is whitespace
    lead = pieces[0]
    name_re = re.compile(r"<(?:classname|code)>" + cpat + r"</(?:classname|code)>")
    link_item_re = re.compile(
        r"\s*<ulink\b[^>]*>\s*(?:<emphasis>\s*)?<(?:classname|code)>" + cpat
        + r"</(?:classname|code)>(?:\s*</emphasis>)?\s*</ulink>\s*,?", re.S)
    removed = 0
    index = 0
    while index < len(rows):
        row = rows[index]
        hit = None
        for entry in row.entries:
            names = re.findall(r"<(?:classname|code)>([A-Za-z0-9_]+)</(?:classname|code)>", entry.body)
            if names and all(name_re.fullmatch("<code>%s</code>" % n) for n in names):
                hit = entry
                break
        if hit is not None:
            for _ in range(hit.morerows + 1):
                delete_row(rows, index)
                removed += 1
            continue
        for entry in row.entries:
            if name_re.search(entry.body):
                new_body = link_item_re.sub("", entry.body)
                new_body = re.sub(r",(\s*)$", r"\1", new_body)
                if new_body != entry.body:
                    entry.body = new_body
                    row.dirty = True
                    removed += 1
        index += 1
    return lead + "".join(r.render() for r in rows) + trailer, removed


def edit_tables(text, cpat):
    total = 0

    def repl(m):
        nonlocal total
        body, n = edit_table_body(m.group(2), cpat)
        total += n
        return m.group(1) + body + m.group(3)

    text = re.sub(r"(<tbody\b[^>]*>)(.*?)(</tbody>)", repl, text, flags=re.S)
    return text, total


# ---------------------------------------------------------------- other edits

def remove_includes(text, chapters):
    n = 0
    for chapter in chapters:
        pat = re.compile(
            r"[ \t]*<xi:include href=\"(?:\.\./en/)?module_specs/" + re.escape(chapter)
            + r"\"\s*(?:/>|>.*?</xi:include>)[ \t]*\n?", re.S)
        text, c = pat.subn("", text)
        n += c
    return text, n


def remove_link_items(text, linkends):
    n = 0
    for linkend in linkends:
        pat = re.compile(
            r"[ \t]*<listitem>\s*<para>\s*<link linkend=\"" + re.escape(linkend)
            + r"\">[^<]*</link>\s*</para>\s*</listitem>[ \t]*\n?(?:[ \t]*\n)?", re.S)
        text, c = pat.subn("", text)
        n += c
    return text, n


def remove_element_by_id(text, ident):
    m = re.search(r"[ \t]*<([a-z0-9]+)\b[^>]*\bid=\"" + re.escape(ident) + r"\"[^>]*>", text)
    if not m:
        return text, 0
    tag = m.group(1)
    depth = 0
    for t in re.finditer(r"<(/?)" + tag + r"\b[^>]*?(/?)>", text[m.start():]):
        if t.group(2) == "/":
            continue
        depth += -1 if t.group(1) else 1
        if depth == 0:
            end = m.start() + t.end()
            rest = re.match(r"[ \t]*\n(?:[ \t]*\n)?", text[end:])
            if rest:
                end += rest.end()
            return text[:m.start()] + text[end:], 1
    return text, 0


def main():
    manual, spec_file = sys.argv[1], sys.argv[2]
    dry = "--dry-run" in sys.argv
    spec = json.load(open(spec_file))
    cpat = class_pattern(spec.get("classes", [])) if spec.get("classes") else None
    report = {}
    for lang in sorted(os.listdir(manual)):
        base = os.path.join(manual, lang)
        if not os.path.isdir(base):
            continue
        for chapter in spec.get("chapters", []):
            path = os.path.join(base, "module_specs", chapter)
            if os.path.exists(path):
                report.setdefault(lang, []).append("deleted " + chapter)
                if not dry:
                    os.remove(path)
        for root, _, files in os.walk(base):
            for name in files:
                if not (name.endswith(".xml") or name.endswith(".xml.in")):
                    continue
                path = os.path.join(root, name)
                with open(path, encoding="utf-8", errors="surrogateescape") as f:
                    text = original = f.read()
                notes = []
                text, n = remove_includes(text, spec.get("chapters", []))
                if n:
                    notes.append("%d include(s)" % n)
                text, n = remove_link_items(text, spec.get("linkends", []))
                if n:
                    notes.append("%d list item(s)" % n)
                for ident in spec.get("sections", []):
                    text, n = remove_element_by_id(text, ident)
                    if n:
                        notes.append("section " + ident)
                if cpat and os.path.basename(root) == "ref" and name.startswith("requirements"):
                    text, n = edit_tables(text, cpat)
                    if n:
                        notes.append("%d table row(s)/item(s)" % n)
                if text != original:
                    report.setdefault(lang, []).append("%s: %s" % (os.path.relpath(path, base), ", ".join(notes)))
                    if not dry:
                        with open(path, "w", encoding="utf-8", errors="surrogateescape") as f:
                            f.write(text)
    for lang in sorted(report):
        print(lang)
        for line in report[lang]:
            print("   " + line)


if __name__ == "__main__":
    main()
