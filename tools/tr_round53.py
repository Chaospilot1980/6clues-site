# Translations (es/de/fr) for round 53 – the Easter cases. Run: python3 tools/tr_round53.py
# Builds app/i18n/<lang>/mysteries/<slug>.json from the English segments (php tools/i18n_segs.php).
import json, os, re, subprocess, sys

HERE = os.path.dirname(os.path.abspath(__file__)); ROOT = os.path.dirname(HERE)
SLUGS = ['the-stolen-simnel-cake', 'the-easter-market-cash-box', 'death-at-the-chocolate-works']

STD = {
 'es': {'CLUE': 'PISTA', 'OF 6': 'DE 6', 'SCAN TO ANSWER': 'ESCANEA PARA RESPONDER',
        'Find all 6 clues, then scan the code to name the culprit.': 'Encuentra las 6 pistas y escanea el código para nombrar al culpable.',
        'NEXT CLUE IS HIDDEN …': 'LA SIGUIENTE PISTA ESTÁ ESCONDIDA…', 'To:': 'Para:', 'Time': 'Hora', 'Who': 'Quién',
        'Theft': 'Robo', 'Murder': 'Asesinato', 'thief': 'ladrón', 'killer': 'asesino'},
 'de': {'CLUE': 'HINWEIS', 'OF 6': 'VON 6', 'SCAN TO ANSWER': 'SCANNEN ZUM ANTWORTEN',
        'Find all 6 clues, then scan the code to name the culprit.': 'Finde alle 6 Hinweise und scanne dann den Code, um den Täter zu nennen.',
        'NEXT CLUE IS HIDDEN …': 'DER NÄCHSTE HINWEIS IST VERSTECKT …', 'To:': 'An:', 'Time': 'Uhrzeit', 'Who': 'Wer',
        'Theft': 'Diebstahl', 'Murder': 'Mord', 'thief': 'Dieb', 'killer': 'Mörder'},
 'fr': {'CLUE': 'INDICE', 'OF 6': 'SUR 6', 'SCAN TO ANSWER': 'SCANNEZ POUR RÉPONDRE',
        'Find all 6 clues, then scan the code to name the culprit.': 'Trouvez les 6 indices, puis scannez le code pour désigner le coupable.',
        'NEXT CLUE IS HIDDEN …': 'L’INDICE SUIVANT EST CACHÉ…', 'To:': 'À :', 'Time': 'Heure', 'Who': 'Qui',
        'Theft': 'Vol', 'Murder': 'Meurtre', 'thief': 'voleur', 'killer': 'meurtrier'},
}
CRIME_UP = {'es': {'THEFT': 'ROBO', 'MURDER': 'ASESINATO'}, 'de': {'THEFT': 'DIEBSTAHL', 'MURDER': 'MORD'}, 'fr': {'THEFT': 'VOL', 'MURDER': 'MEURTRE'}}
CASE_FMT = {'es': 'CASO N.º {n} · NIVEL {l} · {c}', 'de': 'FALL NR. {n} · STUFE {l} · {c}', 'fr': 'AFFAIRE N° {n} · NIVEAU {l} · {c}'}
WIT = {'es': 'DECLARACIÓN · {n}', 'de': 'ZEUGENAUSSAGE · {n}', 'fr': 'DÉPOSITION · {n}'}
EVI = {'es': 'PRUEBA N.º {i} · {t}', 'de': 'BEWEISSTÜCK NR. {i} · {t}', 'fr': 'PIÈCE N° {i} · {t}'}
QUOTE = {'es': '«{q}»', 'de': '„{q}“', 'fr': '« {q} »'}
STDTXT = {'es': 'Encuentra las 6 pistas, compara las declaraciones con las pruebas y descubre quién lo hizo.',
          'de': 'Finde alle 6 Hinweise, vergleiche die Aussagen mit den Beweisen und finde heraus, wer es war.',
          'fr': 'Trouvez les 6 indices, comparez les déclarations et les preuves, et découvrez le coupable.'}
SA = 'Find all 6 clues, compare the statements and the evidence, and work out who did it.'


sys.path.insert(0, HERE)
import tr53_data as D
TITLES = {s: dict(zip(('es', 'de', 'fr'), v)) for s, v in D.TITLES.items()}
TITLE_EN = D.TITLE_EN
NAMES = D.NAMES
T = {L: {en: tr[i] for en, tr in D.S.items()} for i, L in enumerate(('es', 'de', 'fr'))}
def segs_title(slug): return TITLE_EN[slug]

def build():
    segs = json.loads(subprocess.check_output(['php', os.path.join(HERE, 'i18n_segs.php')] + SLUGS))
    src = {m['slug']: m for m in __import__('export').load_all() if m['slug'] in SLUGS} if False else None
    missing = []
    for slug in SLUGS:
        info = segs[slug]
        for L in ('es', 'de', 'fr'):
            core = dict(STD[L]); core.update(T[L])
            out = {}
            for s in info['seg']:
                tr = core.get(s)
                if tr is None and s.startswith('”') and s.endswith('”') and s[1:-1] in core:
                    tr = QUOTE[L].format(q=core[s[1:-1]])
                if tr is None:
                    m = re.match(r'WITNESS STATEMENT · (.+)$', s)
                    if m: tr = WIT[L].format(n=m.group(1))
                if tr is None:
                    m = re.match(r'EVIDENCE #(\d) · (.+)$', s)
                    if m and m.group(2) in core: tr = EVI[L].format(i=m.group(1), t=core[m.group(2)])
                if tr is None:
                    m = re.match(r'CASE NO\. (\d+) · LEVEL (\d) · ([A-Z]+)$', s)
                    if m: tr = CASE_FMT[L].format(n=m.group(1), l=m.group(2), c=CRIME_UP[L][m.group(3)])
                if tr is None:
                    en_lines = None
                    for k, v in TITLES[slug][L] and [(0, 0)] or []: pass
                    lines = segs_title(slug)
                    if s in lines: tr = TITLES[slug][L][lines.index(s)]
                if tr is None and re.match(r'^[A-Z][a-z]+( [A-Z][a-z]+)?$', s) and s in NAMES:
                    tr = s
                if tr is None:
                    # combined plain intro: join the translated fragments in order
                    tr = combined(slug, s, core)
                if tr is None:
                    missing.append((slug, L, s)); continue
                out[s] = tr
            path = os.path.join(ROOT, 'app', 'i18n', L, 'mysteries', slug + '.json')
            json.dump({'hash': info['hash'], 'lang': L, 'slug': slug, 't': out}, open(path, 'w'), ensure_ascii=False, indent=1)
    for x in missing: print('MISSING', x)
    print('done, missing:', len(missing))



def combined(slug, s, core):
    # The plain intro is the intro's fragments joined. Find fragments (core keys) that compose s in order.
    frags = [k for k in T['es'] if k and k in s]  # candidate English fragments
    if not s.endswith(SA) or len(s) < 200: return None
    pos, parts = 0, []
    # greedy: walk through s and match the longest core key at each position
    keys = sorted(core.keys(), key=len, reverse=True)
    while pos < len(s):
        if s[pos] == ' ': parts.append(' '); pos += 1; continue
        k = next((k for k in keys if len(k) > 1 and s.startswith(k, pos)), None)
        if not k: return None
        parts.append(core[k]); pos += len(k)
    return ''.join(parts)


if __name__ == '__main__':
    sys.path.insert(0, HERE)
    build()

