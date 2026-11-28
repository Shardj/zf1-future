#!/usr/bin/env python3
"""Rebuild the reference chapters of the two print volumes from manual.xml.in.

Usage: manual_print_volumes.py <manual dir>/en

manual-print1.xml.in and manual-print2.xml.in list the same chapters as manual.xml.in,
with plain includes instead of includes with an English fallback. Volume 2 starts with
the chapter FIRST_OF_VOLUME_2. Everything outside the reference chapters of the print
files (book info, introduction, appendices) is left as it is.
"""
import os
import re
import sys

FIRST_OF_VOLUME_2 = "zend.locale"

INCLUDE_RE = re.compile(
    r'<xi:include href="([^"]+)"[^>]*>\s*<xi:fallback>\s*<xi:include href="[^"]+"\s*/>\s*</xi:fallback>\s*</xi:include>',
    re.S)
CHAPTER_RE = re.compile(r'[ \t]*<chapter id="([^"]+)">.*?</chapter>[ \t]*\n', re.S)


def reference_chapters(manual):
    start = manual.index('<part id="reference">')
    part = manual[start:manual.index("</part>", start)]
    chapters = []
    for m in CHAPTER_RE.finditer(part):
        text = INCLUDE_RE.sub(lambda i: '<xi:include href="%s" />' % i.group(1), m.group(0))
        # one level less of indentation than inside <part>
        text = "\n".join(line[4:] if line.startswith("    ") else line for line in text.split("\n"))
        chapters.append((m.group(1), text))
    return chapters


def replace_chapters(path, chapters):
    with open(path, encoding="utf-8") as f:
        text = f.read()
    found = [m for m in CHAPTER_RE.finditer(text) if m.group(1).startswith("zend.")]
    head, tail = text[:found[0].start()], text[found[-1].end():]
    with open(path, "w", encoding="utf-8") as f:
        f.write(head + "\n".join(chapters) + tail)


def main():
    base = sys.argv[1]
    with open(os.path.join(base, "manual.xml.in"), encoding="utf-8") as f:
        chapters = reference_chapters(f.read())
    ids = [ident for ident, _ in chapters]
    split = ids.index(FIRST_OF_VOLUME_2)
    replace_chapters(os.path.join(base, "manual-print1.xml.in"), [text for _, text in chapters[:split]])
    replace_chapters(os.path.join(base, "manual-print2.xml.in"), [text for _, text in chapters[split:]])
    print("volume 1: %d chapters, volume 2: %d chapters" % (split, len(chapters) - split))


if __name__ == "__main__":
    main()
