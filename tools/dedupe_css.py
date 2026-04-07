#!/usr/bin/env python3
import re, os, shutil, sys

SRC = 'style.css'
BACKUP = 'style.css.bak'

if not os.path.exists(SRC):
    print('style.css not found in current directory')
    sys.exit(1)

shutil.copyfile(SRC, BACKUP)
print('Backup written to', BACKUP)

with open(SRC, 'r', encoding='utf-8') as f:
    css = f.read()

# Simple top-level block splitter that preserves at-rules and nested blocks
blocks = []
idx = 0
n = len(css)
while idx < n:
    # Find next '{'
    j = css.find('{', idx)
    if j == -1:
        tail = css[idx:]
        if tail.strip():
            blocks.append(('text', tail))
        break
    selector = css[idx:j].strip()
    # find matching closing brace
    k = j + 1
    depth = 1
    while k < n and depth > 0:
        if css[k] == '{':
            depth += 1
        elif css[k] == '}':
            depth -= 1
        k += 1
    block_text = css[idx:k]
    blocks.append(('block', block_text, selector))
    idx = k

# Normalize selectors to compare
def norm(s):
    s2 = re.sub(r'\s+', ' ', s).strip()
    return s2

last_index = {}
for i, b in enumerate(blocks):
    if b[0] == 'block':
        sel = norm(b[2])
        if sel and not sel.startswith('@'):
            last_index[sel] = i

# Rebuild CSS keeping at-rules and only the last occurrence of duplicate selectors
out_parts = []
removed = 0
for i, b in enumerate(blocks):
    if b[0] == 'block':
        sel = norm(b[2])
        if sel and not sel.startswith('@'):
            if last_index.get(sel, -1) == i:
                out_parts.append(b[1])
            else:
                removed += 1
        else:
            # keep at-rules and anonymous blocks
            out_parts.append(b[1])
    else:
        out_parts.append(b[1])

new_css = ''.join(out_parts)
with open(SRC, 'w', encoding='utf-8') as f:
    f.write(new_css)

print(f'Wrote cleaned {SRC} — removed {removed} duplicate top-level selector blocks')
