#!/usr/bin/env python3
"""Build a self-contained HTML5 package of one escape room for game portals (itch.io, CrazyGames, GamePix, Poki).
usage: python3 tools/portal_build.py <slug> [portal]   → /home/claude/portal/<slug>-<portal>.zip
- Runs fully offline from its own folder (index.html + js/ + img/ + audio/); no server calls (saves are stubbed).
- Every link points back to https://6clues.com with utm_source=<portal>; win screen gets a 'more free rooms' banner."""
import re, sys, json, shutil, zipfile, pathlib, subprocess
ROOT = pathlib.Path(__file__).resolve().parents[1]
slug = sys.argv[1]; portal = sys.argv[2] if len(sys.argv) > 2 else 'itch'
utm = f'utm_source={portal}&utm_medium=portal&utm_campaign={slug}'
out = pathlib.Path('/home/claude/portal') / f'{slug}-{portal}'
shutil.rmtree(out, ignore_errors=True); (out / 'js').mkdir(parents=True)

meta = json.loads(subprocess.check_output(['php', '-r', f'chdir("{ROOT}"); require "app/bootstrap.php"; require_once "app/escape.php"; echo json_encode(ESCAPE_ROOMS["{slug}"] ?? null, JSON_UNESCAPED_UNICODE);']))
assert meta, 'unknown room'

def patch(js: str) -> str:
    js = re.sub(r"IMG = '/assets/img/escape/' \+ SLUG \+ '/'", "IMG = 'img/'", js)
    js = re.sub(r"AUDIO = '/assets/audio/escape/' \+ SLUG \+ '/'", "AUDIO = 'audio/'", js)
    js = js.replace('return fetch(location.pathname,', 'return Promise.resolve(); fetch(location.pathname,')
    # engine v14+: no server – post() resolves to null, beacons off, win screen points to 6clues.com
    js = js.replace('function post(action, extra = {}, retry = true) {', 'function post() { return Promise.resolve(null); }\nfunction _postServer(action, extra = {}, retry = true) {')
    js = js.replace("const beaconPost = (action, extra) => {", "const beaconPost = (action, extra) => false; const _beaconUnused = (action, extra) => {")
    js = js.replace("if (!j || !j.ok) el.textContent = '⚠️ Your time could not be saved – check your connection and reload the page.';",
                    "if (!j || !j.ok) el.innerHTML = '🏆 Want your time on a real leaderboard? Play the full collection free at <a target=\"_blank\" rel=\"noopener\" href=\"https://6clues.com/escape?" + utm + "\">6clues.com</a>.';")
    js = js.replace("location.origin + '/escape/'", "'https://6clues.com/escape/'")
    js = js.replace("fetch('/p/' + PAIR", "Promise.reject(); ('/p/' + PAIR")  # partner mode is not used offline
    # every internal link → 6clues.com in a new tab, with utm
    js = re.sub(r'href="/([^"$]*)"', lambda m: f'target="_blank" rel="noopener" href="https://6clues.com/{m.group(1)}{"&" if "?" in m.group(1) else "?"}{utm}"', js)
    js = re.sub(r'href="/([^"]*\$\{[^"]*)"', lambda m: f'target="_blank" rel="noopener" href="https://6clues.com/{m.group(1)}?{utm}"', js)
    return js

engine = ROOT / 'assets/js/escape-engine.js'; room = ROOT / f'assets/js/escape-{slug}.js'
uses_engine = 'EscapeEngine(' in room.read_text()
scripts = []
if uses_engine:
    (out / 'js/escape-engine.js').write_text(patch(engine.read_text())); scripts.append('js/escape-engine.js')
(out / f'js/room.js').write_text(patch(room.read_text())); scripts.append('js/room.js')
shutil.copy(ROOT / 'assets/css/escape.css', out / 'escape.css')
img = ROOT / f'assets/img/escape/{slug}'
if img.is_dir(): shutil.copytree(img, out / 'img')
aud = ROOT / f'assets/audio/escape/{slug}'
if aud.is_dir(): shutil.copytree(aud, out / 'audio')

title = meta.get('title', slug)
banner = (f'<a class="portal-more" target="_blank" rel="noopener" href="https://6clues.com/escape?{utm}">'
          f'🔓 39 more free escape rooms &amp; daily detective cases at <b>6clues.com</b></a>')
html = f'''<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{title} – free escape room by Six Clues</title>
<link rel="stylesheet" href="escape.css">
<style>.portal-more{{position:fixed;left:50%;bottom:6px;transform:translateX(-50%);z-index:50;background:#1b1512;color:#f3eee4;border:1px solid #e85a50;border-radius:999px;padding:6px 14px;font:600 13px/1.2 system-ui,sans-serif;text-decoration:none;white-space:nowrap;opacity:.92}}.portal-more b{{color:#e85a50}}</style>
</head><body>
<div id="escape" data-slug="{slug}" data-level="{int(meta.get('level', 1))}" data-csrf="" data-name="detective"></div>
{banner}
<script>window.ESCAPE_STATE = {{}};</script>
{''.join(f'<script src="{s}"></script>' for s in scripts)}
</body></html>'''
(out / 'index.html').write_text(html)
z = out.with_suffix('.zip')
with zipfile.ZipFile(z, 'w', zipfile.ZIP_DEFLATED) as f:
    for p in out.rglob('*'):
        if p.is_file(): f.write(p, p.relative_to(out))
print(z, round(z.stat().st_size / 1e6, 1), 'MB', 'engine' if uses_engine else 'standalone')
