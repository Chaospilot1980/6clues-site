#!/usr/bin/env python3
"""Plays through every translated page in a language on a local test server and reports English text that leaked through.

usage: python3 tools/i18n_leak.py http://127.0.0.1:8099 es [slug ...]

For each page it renders the English and the translated version and flags visible lines that are identical in both
(names, numbers and brand words excepted). It also plays a case to the end (start, open all clues, accuse, result) so
the in-game screens are covered. Exit code 1 if anything leaked.
"""
import re, sys, html, json, glob, os
from playwright.sync_api import sync_playwright

BASE, LANG = sys.argv[1], sys.argv[2]
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
slugs = sys.argv[3:] or [os.path.basename(f)[:-5] for f in glob.glob(f'{ROOT}/app/i18n/{LANG}/mysteries/*.json')]
OK = re.compile(r'^([\W\d_]+|Six Clues|LAKE|TRACK|[A-Z]+\d*[_-][A-Z\d:]+|VISITOR|English.*|Español|Deutsch|Français|Contact|(\d+ )?points?|Sauternes|Champagne|Bordeaux.*|Porto.*|Rioja.*|Galerie Noir|Gull House|Greywood Manor|THE HARBOUR INN|Rummy|Barman|Investor|Sponsor|Skipper|Smartwatch|Dessert|Cocktail|Interview|Clogs|Status|Wind|Position|Pigments|Sextant|Conclusion|Message|Action|Cause|Accès|Total.*|Type|Crime|Date|Animal|Code|Sabotage|Solo|Name|Person|Detective|Détective|VS|OK|6|Facebook|WhatsApp|SMS|Messenger|Google|Dev login|Test email|\d · Detective|Detective|IMG_\d+.*|STRIP \d|CAM_\w+|CLASS_\d+_[A-Z]|DSC_\d+)$', re.I)

def lines(page):
    t = page.evaluate("""() => { const w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT); const out = [];
      while (w.nextNode()) { const n = w.currentNode, p = n.parentElement; if (!p || ['SCRIPT','STYLE','NOSCRIPT'].includes(p.tagName)) continue;
        const s = getComputedStyle(p); if (s.display === 'none' || s.visibility === 'hidden') continue; const v = n.textContent.trim(); if (v) out.push(v); }
      document.querySelectorAll('[placeholder],[aria-label],[title],img[alt]').forEach(e => ['placeholder','aria-label','title','alt'].forEach(a => { const v = e.getAttribute(a); if (v && v.trim()) out.push(v.trim()); }));
      return out; }""")
    return t

names = set()
for s in slugs:
    m = json.load(open(f'{ROOT}/app/i18n/{LANG}/mysteries/{s}.json'))
    for en, tr in m['t'].items():
        if en == tr: names.add(html.unescape(en).strip())          # kept as-is on purpose (names, places)

def leaks(en_lines, tr_lines):
    en = set(en_lines)
    return sorted({l for l in tr_lines if l in en and not OK.match(l) and l not in names and re.search(r'[A-Za-z]{3}', l)})

bad = {}
with sync_playwright() as p:
    br = p.chromium.launch()
    def grab(path, ctx_en, ctx_tr):
        a, b = ctx_en.new_page(), ctx_tr.new_page()
        a.goto(BASE + path); b.goto(BASE + f'/{LANG}' + ('' if path == '/' else path))
        r = leaks(lines(a), lines(b)); a.close(); b.close(); return r
    E, T = br.new_context(), br.new_context()
    for path in ['/', '/mysteries', '/login']:
        r = grab(path, E, T)
        if r: bad[path] = r
    for s in slugs:
        r = grab(f'/mysteries/{s}', E, T)
        if r: bad[f'/mysteries/{s}'] = r
        # play to the end in both languages, comparing each screen
        ce, ct = br.new_context(), br.new_context()
        pe, pt = ce.new_page(), ct.new_page()
        found = set()
        for pg, pre in ((pe, ''), (pt, f'/{LANG}')):
            pg.goto(BASE + pre + f'/mysteries/{s}/play')
        found |= set(leaks(lines(pe), lines(pt)))
        for pg in (pe, pt):
            with pg.expect_navigation(): pg.click('form:has(input[value=start]) button')
        found |= set(leaks(lines(pe), lines(pt)))
        for i in range(5):
            for pg in (pe, pt):
                with pg.expect_navigation(): pg.click('form:has(input[value=clue]) button')
            found |= set(leaks(lines(pe), lines(pt)))
        for pg in (pe, pt):
            pg.evaluate("document.querySelector('details.clue-texts').open = true")
            for k in range(6):
                pg.evaluate(f"document.querySelectorAll('article.clue').forEach(a => a.hidden = a.dataset.text !== '{k}')")
                pass
        # all six clue texts and posters
        for k in range(6):
            for pg in (pe, pt):
                pg.evaluate(f"""document.querySelectorAll('article.clue').forEach(a => a.hidden = a.dataset.text !== '{k}');
                                document.querySelectorAll('[data-poster]').forEach(a => a.hidden = a.dataset.poster !== '{k}');""")
            found |= set(leaks(lines(pe), lines(pt)))
        for pg in (pe, pt):
            pg.check('input[name=guess] >> nth=0')
            with pg.expect_navigation(): pg.click('#accuse button')
        found |= set(leaks(lines(pe), lines(pt)))
        if found: bad[f'/mysteries/{s}/play (full game)'] = sorted(found)
        ce.close(); ct.close()
    br.close()

if bad:
    for k, v in bad.items():
        print(f'\n{k}:'); [print('   ', x[:120]) for x in v]
    sys.exit(1)
print(f'no English leaks on {LANG} pages ({len(slugs)} cases played through)')
