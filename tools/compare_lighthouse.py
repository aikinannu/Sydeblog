#!/usr/bin/env python3
import json, sys, os

def load(p):
    if not os.path.exists(p):
        return None
    with open(p, 'r', encoding='utf-8') as f:
        return json.load(f)


def get_metric(js, key):
    if not js:
        return None
    a = js.get('audits', {}).get(key, {})
    val = a.get('numericValue') if isinstance(a.get('numericValue'), (int, float)) else a.get('displayValue')
    return val

pre = load('lighthouse-prebuild.json')
post = load('lighthouse-postbuild.json')

metrics = [
    ('first-contentful-paint', 'First Contentful Paint'),
    ('largest-contentful-paint', 'Largest Contentful Paint'),
    ('speed-index', 'Speed Index'),
]

lines = []
for key, name in metrics:
    p = get_metric(pre, key)
    q = get_metric(post, key)
    try:
        if isinstance(p, (int, float)) and isinstance(q, (int, float)):
            delta = q - p
            pct = (delta / p * 100) if p else None
            lines.append(f"{name}: pre={p/1000:.2f}s post={q/1000:.2f}s Δ={delta/1000:.2f}s ({pct:+.1f}%)")
        else:
            lines.append(f"{name}: pre={p} post={q}")
    except Exception as e:
        lines.append(f"{name}: error {e}")


def get_score(js):
    if not js:
        return None
    try:
        s = js.get('categories', {}).get('performance', {}).get('score')
        if s is None:
            return None
        return s * 100
    except Exception:
        return None

ps = get_score(pre)
qs = get_score(post)
if isinstance(ps, (int, float)) and isinstance(qs, (int, float)):
    lines.append(f"Performance score: pre={ps:.0f} post={qs:.0f} Δ={qs-ps:.0f}")
else:
    lines.append(f"Performance score: pre={ps} post={qs}")

print('\n'.join(lines))
