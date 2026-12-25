#!/usr/bin/env python3
"""Build the printable Case File dossier (A4 PDF) from app/casefiles/<slug>.json.
Usage: python3 tools/casefile_pdf.py lot-47  ->  assets/casefiles/lot-47.pdf
All text comes from the JSON, so a translated JSON gives a translated dossier."""
import sys, json, html, random, math, io, base64, pathlib
import qrcode
from playwright.sync_api import sync_playwright

ROOT = pathlib.Path(__file__).resolve().parent.parent
slug = sys.argv[1] if len(sys.argv) > 1 else 'lot-47'
D = json.load(open(ROOT / 'app/casefiles' / f'{slug}.json'))
IMG = ROOT / D['img'].lstrip('/')
E = lambda s: html.escape(str(s))
FONT = (ROOT / 'assets/fonts').as_uri()

def img(name):
    p = IMG / name
    return p.as_uri() if p.exists() else ''

sys.path.insert(0, str(ROOT / 'tools'))
from fingerprint import fingerprint as _fp
def finger(seed):
    """Realistic ink fingerprint (PNG data URI) – see tools/fingerprint.py."""
    b = io.BytesIO(); _fp(seed).save(b, format='PNG', optimize=True)
    return f'<img class="fp" src="data:image/png;base64,{base64.b64encode(b.getvalue()).decode()}">'

def qr_data(url):
    q = qrcode.QRCode(border=1, box_size=8); q.add_data(url); q.make(fit=True)
    b = io.BytesIO(); q.make_image(fill_color='black', back_color='white').save(b, format='PNG')
    return 'data:image/png;base64,' + base64.b64encode(b.getvalue()).decode()

names = {s['id']: s['name'] for s in D['suspects']}
UNIT = E(D.get('unit', 'MAJOR CRIMES UNIT'))
GEN = 'docs' in D
pages = []
P = lambda inner, cls='': pages.append(f'<section class="page {cls}">{inner}<div class="foot">{E(D["case_no"])} · {E(D["title"])} · 6clues.com</div></section>')
stamp = lambda t='CLASSIFIED': f'<div class="stamp">{t}</div>'

# ---- cover + how to play
P(f'''<div class="cover"><p class="mono red">CASE FILE · {E(D["case_no"])}</p><h1>{E(D["title"])}</h1><p class="tag">{E(D["tagline"])}</p>
<img class="coverimg" src="{img('cover.jpg')}"><p class="mono">Difficulty: {E(D["level"])} · {E(D["players"])} players · {E(D["hours"])} hours</p></div>''', 'p-cover')
room = f'https://6clues.com/case-files/{slug}/room'
P(f'''<h2>How to play</h2><ol class="how">
<li><b>Print</b> this file. Put the pages for envelope A, B and C into three envelopes (or folders) and stick the labels from the last page on them.</li>
<li><b>Open envelope A</b>. It holds {E(D.get('env_a_desc', 'the briefing, the suspect profiles, the first statements, the cloakroom log, the floor plan'))} and your access card.</li>
<li><b>Open the evidence drive</b> at <span class="mono">6clues.com/case-files/{slug}/room</span> (or scan the QR code on the access card), sign in and enter the access code. Two folders on the drive are locked – {E(D.get('lock_desc', 'you will have to work out the passwords from the documents'))}.</li>
<li><b>Only open envelopes B and C when the drive tells you to.</b> No peeking – they would spoil the case.</li>
<li><b>Build your board</b> on the website: pin suspects and evidence, connect them with red string, rule people out. Invite your team with one link – everybody sees the same board.</li>
<li><b>Make the accusation</b> online: who did it, {E(D.get('how_desc', 'how they got into the vault'))}, and the four pieces of evidence that prove it. All three parts must be right.</li></ol>
<p>Hints are on the website in three steps per question. Each hint costs a few points – real detectives don't need them.</p>
<p class="small">Everything in this case – people, companies, events – is fiction. Real artists and real history are mentioned for colour only.</p>''')

# ---- ENVELOPE A
P('<div class="envtitle"><p class="mono red">ENVELOPE</p><h1>A</h1><p>Open first.</p></div>', 'p-env')
b = D['briefing']
P(f'''<div class="letterhead"><b>{UNIT}</b><span class="mono">CASE {E(D["case_no"])}</span></div>
<p class="mono small">FROM: {E(b["from"])}<br>TO: {E(b["to"])}<br>DATE: {E(b["date"])}</p>{''.join(f'<p>{E(x)}</p>' for x in b["body"])}<p class="sig">{E(D.get("sig", "R. Ashby"))}</p>{stamp("CONFIDENTIAL")}''', 'p-letter')

def dossier(p, photo, victim=False):
    rows = [('Name', p['name']), ('Age', p['age']), ('Date of birth', p['dob']), ('Occupation', p['occupation']), ('Height', p.get('height')), ('Weight', p.get('weight')), ('Eye colour', p.get('eyes')), ('Hair', p.get('hair')), ('Handedness', p.get('hands')), ('Security card', p.get('card'))]
    t = ''.join(f'<tr><th>{k}</th><td>{E(v)}</td></tr>' for k, v in rows if v)
    fps = ''.join(f'<div><span>{h}-F{i}</span>{finger(sum(map(ord, p["name"])) * 131 + i * 7 + (0 if h == "L" else 50))}</div>' for h in 'LR' for i in range(1, 6))
    sec = lambda title, xs: f'<div class="bar">{title}</div><ul>{"".join(f"<li>{E(x)}</li>" for x in xs)}</ul>' if xs else ''
    return f'''<div class="dhead"><b>{UNIT}</b><span>{'VICTIM PROFILE' if victim else 'SUSPECT PROFILE'}</span></div>
<div class="dgrid"><div><table class="dt">{t}</table></div><div class="photo"><img src="{photo}"></div></div>
<div class="prints">{fps}</div><div class="dstamp">{stamp()}</div>
{sec('DISTINGUISHING FEATURES', p.get('features'))}{sec('PUBLIC PERSONA', p.get('public'))}{sec('PRIVATE PERSONALITY', p.get('private'))}{sec('NOTES', p.get('notes'))}
{f'<p><b>Relation to the victim:</b> {E(p["relation"])}</p>' if p.get('relation') else ''}'''

P(dossier(D['victim'], img(f'people-{D["victim"]["id"]}.jpg'), True), 'p-dos')
for s in D['suspects']: P(dossier(s, img(f'people-{s["id"]}.jpg')), 'p-dos')
def wreport(who, time, text, photo, tint, title='WITNESS STATEMENT', interviewer=None):
    interviewer = interviewer or D.get('interviewer', 'DS Omar Reid')
    nm = who.split(' (')[0].split(',')[0].split(); sig = ''.join(w[0] + '. ' for w in nm[:-1]) + nm[-1]
    P(f'''<div class="wr-head">{f'<img src="{photo}">' if photo else ''}<div><b>{UNIT}</b><p class="mono small">"Facts first. Then conclusions."</p><div class="wr-box">{title}</div></div></div>
<table class="wr-meta mono"><tr><th>Case</th><td>{E(D["case_no"])}</td></tr><tr><th>Subject</th><td>{E(who)}</td></tr><tr><th>Interviewer</th><td>{interviewer}</td></tr><tr><th>Location</th><td>{E(D.get('location', 'Hale & Wren, 14 Carrow Place, London W1'))}</td></tr><tr><th>Date / time</th><td>{E(time) if GEN else '13 March 2026, ' + E(time)}</td></tr></table><hr>
<div class="wr-text mono">{''.join(f"<p>{E(x)}</p>" for x in text.split(chr(10)))}</div><p class="mono"><b>SIGNATURE</b></p><p class="mono">Witness: <span class="wsig">{E(sig)}</span></p>''', 'p-wr ' + tint)
for s in D['statements_first']: wreport(names[s['who']], s['time'], s['text'], img(f'people-{s["who"]}.jpg'), 't-green')

def T(cols, rows, cls='gtab'):
    return f'<table class="{cls}"><tr>{"".join(f"<th>{E(c)}</th>" for c in cols)}</tr>' + ''.join('<tr>' + ''.join(f'<td>{E(x)}</td>' for x in r) + '</tr>' for r in rows) + '</table>'
def doc(it, env):
    t = it['type']; ti = E(it.get('title', ''))
    if t == 'memo':
        P(f'<div class="letterhead"><b>{E(it.get("from", ""))}</b><span class="mono">{E(it.get("date", ""))}</span></div><h2>{ti}</h2>' + ''.join(f'<p>{E(x)}</p>' for x in it['body']) + '<p class="small">— internal, do not circulate —</p>', 'p-letter')
    elif t == 'plan':
        P(f'<h2>{ti}</h2><img class="planimg" src="{img(it["img"])}"><ul>' + ''.join(f'<li>{E(x)}</li>' for x in it.get('notes', [])) + '</ul>', 'p-plan')
    elif t == 'table':
        P(f'<h2>{ti}</h2>' + (f'<p class="small">{E(it["note"])}</p>' if it.get('note') else '') + T(it['cols'], it['rows']), 'p-table')
    elif t == 'newspaper':
        body = ''.join(f'<p>{E(b)}</p>' for b in it['body'])
        P(f'<div class="clip"><p class="np">{E(it["paper"])}</p><p class="mono small npd">{E(it["date"])} · {E(it["kicker"])}</p><h3 class="nph">{E(it["headline"])}</h3><p class="nps">{E(it["sub"])}</p><div class="npc">{body}</div></div>', 'p-clip')
    elif t == 'list':
        P(f'<div class="letterhead"><b>{UNIT}</b><span class="mono">{E(D["case_no"])}</span></div><h2>{ti}</h2><p class="mono small">{E(it.get("by", ""))}</p><ul class="lines">' + ''.join(f'<li>{E(x)}</li>' for x in it['lines']) + '</ul>', 'p-letter')
    elif t == 'photo':
        P(f'<h2>{ti}</h2><img class="coverimg" src="{img(it["img"])}"><p>{E(it.get("caption", ""))}</p>', 'p-photo')
    elif t == 'notebook':
        P(f'<p class="mono small">{ti}</p><div class="notebook">' + ''.join(f'<p>{E(x)}</p>' for x in it['lines']) + '</div>', 'p-nb')
    elif t == 'ticket':
        P(f'<h2>{ti}</h2>' + T(['When', 'Who', 'Entry'], it['lines']), 'p-table')
    elif t == 'statement':
        w = names.get(it['who'], it['who'])
        wreport(w, it['time'], it['text'], img(f'people-{it["who"]}.jpg') if it['who'] in names else '', 't-pink' if env == 'C' else 't-blue', 'INTERVIEW TRANSCRIPT')
    elif t == 'invoice':
        lines = ''.join(f'<tr><td>{E(a)}</td><td class="r">{E(b)}</td><td class="r">{E(c)}</td><td class="r">{E(d)}</td></tr>' for a, b, c, d in it['lines'])
        P(f'<div class="inv"><div class="ivh"><div><b class="ivf">{E(it["from"])}</b><br><span class="small">{E(it["addr"])}</span></div><div class="ivt">{E(it.get("head", "INVOICE"))}</div></div>'
          f'<p class="small">{E(it["no"])} · {E(it["date"])}<br>To: {E(it["to"])}</p><table class="ivtab"><tr>{"".join(f"<th>{E(c)}</th>" for c in it.get("cols", ["Description", "Qty", "Price DKK", "Amount DKK"]))}</tr>{lines}</table>'
          f'<p class="r">Subtotal {E(it["subtotal"])}<br>{E(it["vat"])}<br><b class="ivtot">TOTAL {E(it["total"])}</b></p><p class="small">{E(it["pay"])}</p><p class="hand" style="font-size:18pt">{E(it.get("note", ""))}</p></div><p class="small c" style="margin-top:8mm">{E(it.get("found", ""))}</p>', 'p-inv')
    elif t == 'post':
        P(f'<div class="web"><p class="mono tiny">instagram.com/{E(it["account"])}</p><h2>@{E(it["account"])}</h2><p class="small">{E(it["posted"])}</p>{('<img src="' + img(it['img']) + '" style="width:100%;max-height:120mm;object-fit:cover">') if it.get('img') else ''}<p style="font-size:14pt">{E(it["caption"])}</p><p class="small">♥ {E(it.get("likes", ""))}</p></div>', 'p-web')
    elif t == 'browser':
        secs = ''.join(f'<div class="brw"><div class="brwh">{E(x["device"])} · {E(x["owner"])}</div>' + ''.join(f'<p><span class="mono">{E(a)}</span> {"↗" if k == "visit" else "⌕"} {E(q)}</p>' for a, k, q in x['rows']) + '</div>' for x in it['sections'])
        P(f'<div class="letterhead"><b>{UNIT}</b><span class="mono">{E(D["case_no"])}</span></div><h2>{ti}</h2><p class="small">{E(it.get("note", ""))}</p>{secs}', 'p-letter')
    elif t == 'report':
        for pg in it['pages']:
            if pg.get('missing'):
                P(f'<div class="rep miss"><p class="repo">{E(it["org"])}</p><h2>Page {pg["no"]} of 5 – not in the file</h2><p>{E(pg["h"])}</p><p class="small">The page numbers jump from {pg["no"] - 1} to {pg["no"] + 1}.</p></div>', 'p-letter')
            else:
                P(f'<div class="rep"><p class="repo">{E(it["org"])}</p><p class="small">{E(it["head"])} · {E(it["date"])}</p><h2>{pg["no"]}. {E(pg["h"])}</h2>' + ''.join(f'<p>{E(x)}</p>' for x in pg['body']) + f'<p class="small r">page {pg["no"]} of 5</p></div>' + (f'<p class="small c">{E(it["found"])}</p>' if pg is it['pages'][-1] else ''), 'p-letter')
    elif t == 'sigs':
        rows = ''.join(f'<div class="sg"><p class="small">{E(l)} · {E(src)}</p><p class="hand sg-{k}">{E(tx)}</p></div>' for l, src, tx, k in it['rows'])
        P(f'<div class="letterhead"><b>NATIONAL FORENSIC CENTRE</b><span class="mono">{E(D["case_no"])}</span></div><h2>{ti}</h2><p class="mono small">{E(it["by"])}</p><p>{E(it["intro"])}</p><div class="sgs">{rows}</div><ul class="lines">' + ''.join(f'<li>{E(x)}</li>' for x in it['findings']) + '</ul>', 'p-letter')
    else:
        raise SystemExit('no PDF renderer for type ' + t)

if GEN:
    for it in D['docs']['A']: doc(it, 'A')
else:
    m = D['memo']
    P(f'<div class="letterhead"><b>HALE &amp; WREN · SECURITY</b><span class="mono">{E(m["date"])}</span></div><h2>{E(m["title"])}</h2><p class="mono small">From: {E(m["from"])}</p>' + ''.join(f'<p>{E(x)}</p>' for x in m['body']) + '<p class="small">— internal, do not circulate —</p>', 'p-letter')
    c = D['catalogue']
    lots = ''.join(f'<div class="lot {"hl" if l.get("highlight") else ""}">{"<img src=" + chr(34) + img("lot-47.jpg") + chr(34) + ">" if l.get("highlight") else ""}<p class="lotno">LOT {l["no"]}</p><p><b>{E(l["artist"])}</b><br><i>{E(l["title"])}</i></p><p class="mono">Estimate {E(l["estimate"])}</p>{f"<p>{E(l["text"])}</p>" if l.get("text") else ""}</div>' for l in c['lots'])
    P(f'<div class="cat"><p class="cathead">HALE &amp; WREN</p><p class="mono small">{E(c["sale"])}</p>{lots}</div>', 'p-cat')
    cl = D['cloakroom']
    rows = ''.join('<tr>' + ''.join(f'<td>{E(x)}</td>' for x in r) + '</tr>' for r in cl['rows'])
    P(f'<div class="hand"><h2>{E(cl["title"])}</h2><table class="ct"><tr><th>Ticket</th><th>Hook</th><th>Item</th><th>In</th><th>Out</th><th>Note</th></tr>{rows}</table>' + ''.join(f'<p>{E(n)}</p>' for n in cl['notes']) + '</div>', 'p-hand')
    fp = D['floorplan']
    P(f'''<h2>Floor plan – Hale &amp; Wren</h2>
    <svg viewBox="0 0 760 900" class="plan" font-family="Special Elite" font-size="15">
    <g stroke="#222" stroke-width="2" fill="#fbf8f0">
    <text x="10" y="24" font-size="18">FIRST FLOOR</text><rect x="10" y="34" width="740" height="170"/><line x1="300" y1="34" x2="300" y2="204"/><line x1="520" y1="34" x2="520" y2="204"/><line x1="640" y1="34" x2="640" y2="204"/>
    <text x="20" y="300" font-size="18">GROUND FLOOR</text><rect x="10" y="310" width="740" height="280"/><line x1="230" y1="310" x2="230" y2="590"/><line x1="560" y1="310" x2="560" y2="590"/><line x1="10" y1="480" x2="230" y2="480"/><rect x="500" y="540" width="60" height="50"/>
    <text x="10" y="660" font-size="18">BASEMENT</text><rect x="10" y="670" width="740" height="210"/><rect x="40" y="740" width="560" height="60"/><rect x="600" y="690" width="140" height="180" fill="#eee"/><line x1="200" y1="670" x2="200" y2="740"/><line x1="380" y1="670" x2="380" y2="740"/><rect x="40" y="800" width="80" height="70"/></g>
    <g fill="#222"><text x="60" y="125">GALLERY 1 (Lot 12)</text><text x="340" y="125">GALLERY 2</text><text x="545" y="125">OFFICES</text><text x="650" y="105">STAIRS</text><text x="650" y="125">to roof</text>
    <text x="40" y="400">LOBBY</text><text x="40" y="540">CLOAKROOM</text><text x="40" y="560" font-size="12">hooks 1–60 · CAM-01</text><text x="320" y="450">SALEROOM · CAM-02</text><text x="600" y="400">BAR</text><text x="600" y="420" font-size="12">tables 1–12</text><text x="505" y="570" font-size="11">S-01</text><text x="440" y="610" font-size="12">staff stairs ↓</text>
    <text x="80" y="710">B-01 store</text><text x="250" y="710">B-02 store</text><text x="420" y="710">B-03 store</text><text x="70" y="776">CORRIDOR B · CAM-03 · wall clock</text><text x="610" y="770" font-size="17">B-04</text><text x="610" y="792" font-size="17">VAULT</text><text x="610" y="814" font-size="11">card reader</text><text x="48" y="840" font-size="12">stairs ↑</text></g>
    <line x1="600" y1="760" x2="600" y2="790" stroke="#b3261e" stroke-width="6"/></svg>
    <p class="small">{E(" · ".join(fp["cameras"]))}</p>''', 'p-plan')
    x = D.get('extra_a', {})
    if x:
        n = x['newspaper']
        P(f'''<div class="clip"><p class="np">{E(n["paper"])}</p><p class="mono small npd">{E(n["date"])} · {E(n["kicker"])}</p><h3 class="nph">{E(n["headline"])}</h3><p class="nps">{E(n["sub"])}</p><div class="npc">{''.join(f"<p>{E(b)}</p>" for b in n["body"])}</div></div><p class="small c">Clipping found in Victor Hale's desk drawer, marked in red pen.</p>''', 'p-clip')
        c2 = x['contract']
        P(f'''<div class="contract"><div class="ch"><b>HALE &amp; WREN</b><span class="mono">{E(c2["no"])}</span></div><h2 class="c">{E(c2["title"])}</h2><p>This agreement is made on {E(c2["date"])} between:</p>{''.join(f"<p class='party'>{E(p)}</p>" for p in c2["parties"])}{''.join(f"<p><b>{E(h)}</b><br>{E(t)}</p>" for h, t in c2["clauses"])}<div class="sigs">{''.join(f"<div><span class='wsig'>{E(n)}</span><br><small>{E(n)}</small></div>" for n in c2["sign"])}</div></div>''', 'p-contract')
        t = x['tabloid']
        P(f'''<div class="web"><p class="mono tiny">https://{E(t["site"])}/mayfair-secrets/auction-heir-gambling</p><div class="tabh">{E(t["site"]).upper()} <span>{E(t["section"])}</span></div><p class="small">{E(t["date"])}</p><h2 class="tabt">{E(t["headline"])}</h2>{''.join(f"<p>{E(b)}</p>" for b in t["body"])}<p class="tiny mono">Printed 13/03/2026 01:52 · page 1 of 1</p></div>''', 'p-web')
    def scrib(name, alt=False):
        r = random.Random(sum(map(ord, name)) + (7 if alt else 0)); w = name.split(',')[0]
        txt = (name.split(',')[1].strip()[0] + '. ' + w) if alt and ',' in name else w
        fl = f'M{r.randint(5,20)},{r.randint(26,32)} q{r.randint(30,60)},{r.randint(-14,6)} {r.randint(90,150)},{r.randint(-4,8)}'
        fam = '"Permanent Marker"' if alt else 'Caveat'
        return f'<svg viewBox="0 0 170 38" class="gsig"><text x="{r.randint(4,24)}" y="26" font-family={fam!s} font-size="{24 if not alt else 17}" font-weight="700" fill="#16306b" transform="rotate({r.randint(-5,3)} 60 20)">{E(txt)}</text><path d="{fl}" fill="none" stroke="#16306b" stroke-width="1.4"/></svg>'
    gl = D.get('extra_a', {}).get('guestlist')
    if gl:
        rows = ''.join(f'<tr><td>{E(r[0])}</td><td>{E(r[1])}</td><td>{E(r[2])}</td><td>{E(r[3])}</td><td>{scrib(r[1], r[4] == "sig2") if r[4] else ""}</td></tr>' for r in gl['rows'])
        P(f'''<div class="guest"><p class="gv">{E(gl["venue"])}</p><p class="gt">GUEST LIST</p><p class="c"><b>{E(gl["event"])}</b> · {E(gl["date"])} · Host: {E(gl["host"])}</p><table class="gtab"><tr>{''.join(f"<th>{E(c)}</th>" for c in gl["cols"])}</tr>{rows}</table><p class="hand" style="font-size:16pt">{E(gl["foot"])}</p></div>''', 'p-guest')
code = D['access_code']; q = qr_data(room)
P(f'''<h2>Access card</h2><p>Cut out and keep. You need it for the evidence drive.</p>
<div class="acard"><div><p class="ah">6CLUES · EVIDENCE DRIVE</p><p class="mono small red">CONFIDENTIAL · INVESTIGATION FILE</p><p class="mono small">CASE</p><p class="ab">{E(D["title"]).upper()} · {E(D["case_no"])}</p><p class="mono small">VICTIM</p><p class="ab">{E(D["victim"]["name"]).upper()}</p><p class="mono small">ACCESS CODE</p><p class="acode">{E(code)}</p></div><div><img src="{q}"><p class="mono tiny">{E(room.replace("https://", ""))}</p></div></div>''', 'p-card')

# ---- ENVELOPE B / C
if GEN:
    for k in 'BC':
        P(f'<div class="envtitle"><p class="mono red">ENVELOPE</p><h1>{k}</h1><p>Open ONLY when the evidence drive tells you to.</p></div>', 'p-env')
        for it in D['docs'][k]: doc(it, k)
else:
    # ---- ENVELOPE B
    P('<div class="envtitle"><p class="mono red">ENVELOPE</p><h1>B</h1><p>Open ONLY when the evidence drive tells you to.</p></div>', 'p-env')
    eb = D['envelope_b']; f = eb['forensics']
    P(f'<div class="letterhead"><b>FORENSIC SERVICES</b><span class="mono">{E(D["case_no"])}</span></div><h2>{E(f["title"])}</h2><p class="mono small">{E(f["by"])}</p><ul class="lines">' + ''.join(f'<li>{E(x)}</li>' for x in f['lines']) + f'</ul>{stamp("PRELIMINARY")}', 'p-letter')
    nb = eb['notebook']
    P(f'<p class="mono small">{E(nb["title"])}</p><div class="notebook">' + ''.join(f'<p>{E(x)}</p>' for x in nb['lines']) + '</div>', 'p-nb')
    bt = eb['bartender']; rc = eb['receipt']
    wreport(bt['who'], bt['time'], bt['text'], '', 't-blue')
    P(f'<h2>Bar receipt</h2><p class="small">Till receipt, bar of Hale &amp; Wren, seized 01:50.</p><div class="rcpt"><p class="c"><b>HALE &amp; WREN · BAR</b></p><p>{E(rc["title"])}</p><p>Opened {E(rc["opened"])}</p><hr>' + ''.join(f'<p><span>{E(t)}</span><span>{E(x)}</span><span>{E(p)}</span></p>' for t, x, p in rc['items']) + f'<hr><p><span>Closed {E(rc["closed"])}</span><span></span><span>{E(rc["total"])}</span></p><p class="c">THANK YOU</p></div>', 'p-trans')

    # ---- ENVELOPE C
    P('<div class="envtitle"><p class="mono red">ENVELOPE</p><h1>C</h1><p>Open ONLY when the evidence drive tells you to.</p></div>', 'p-env')
    for s in [v for k, v in D['envelope_c'].items() if k != 'invoice']: wreport(names.get(s['who'], s['who']), s['time'], s['text'], img(f'people-{s["who"]}.jpg') if s['who'] in names else '', 't-pink', 'INTERVIEW TRANSCRIPT', 'DCI Ruth Ashby')

    iv = D['envelope_c'].get('invoice')
    if iv:
        lines = ''.join(f'<tr><td>{E(a)}</td><td class="r">{E(b)}</td><td class="r">{E(c)}</td><td class="r">{E(d)}</td></tr>' for a, b, c, d in iv['lines'])
        P(f'''<div class="inv"><div class="ivh"><div><b class="ivf">{E(iv["from"])}</b><br><span class="small">{E(iv["addr"])}</span></div><div class="ivt">{E(iv["title"])}</div></div>
    <p class="small">{E(iv["no"])} · {E(iv["date"])}<br>To: {E(iv["to"])}</p><table class="ivtab"><tr><th>Description</th><th>Qty</th><th>Price DKK</th><th>Amount DKK</th></tr>{lines}</table>
    <p class="r">Subtotal {E(iv["subtotal"])}<br>{E(iv["vat"])}<br><b class="ivtot">TOTAL {E(iv["total"])}</b></p><p class="small">{E(iv["pay"])}</p><p class="hand" style="font-size:18pt">{E(iv["note"])}</p><p class="small r">Page 1 of 2</p></div><p class="small c" style="margin-top:8mm">{E(iv["found"])}</p>''', 'p-inv')
# ---- envelope labels
lab = lambda k, t: f'<div class="label"><p class="mono red">{E(D["case_no"])} · {E(D["title"]).upper()}</p><p class="big">ENVELOPE {k}</p><p>{t}</p>{stamp("SEALED")}</div>'
if GEN and D.get('pdf_truth'):
    P('<h2>Envelope labels</h2><p class="small">Cut out and stick on four envelopes.</p>' + lab('A', 'Open first') + lab('B', 'Do NOT open until the evidence drive tells you to') + lab('C', 'Do NOT open until the evidence drive tells you to'))
    P(lab('THE TRUTH', 'Open ONLY when your team has agreed on who, how and why – or has given up.'))
    P('<div class="envtitle"><p class="mono red">SEALED ENVELOPE</p><h1>The Truth</h1><p>Have you written down who did it, how it was done and your four pieces of evidence? Then – and only then – turn the page.</p></div>', 'p-env')
    sol = ''.join(f'<p>{E(x)}</p>' for x in D['solution'])
    P(f'<div class="letterhead"><b>{UNIT}</b><span class="mono">CASE {E(D["case_no"])} – CLOSED</span></div><h2>What really happened</h2>{sol}{stamp("SOLVED")}', 'p-letter')
else:
    P('<h2>Envelope labels</h2><p class="small">Cut out and stick on three envelopes.</p>' + lab('A', 'Open first') + lab('B', 'Do NOT open until the evidence drive tells you to') + lab('C', 'Do NOT open until the evidence drive tells you to'))

CSS = f'''@font-face{{font-family:"Special Elite";src:url({FONT}/special-elite-latin-400-normal.woff2)}}
@font-face{{font-family:"Courier Prime";src:url({FONT}/courier-prime-latin-400-normal.woff2)}}@font-face{{font-family:"Courier Prime";font-weight:700;src:url({FONT}/courier-prime-latin-700-normal.woff2)}}
@font-face{{font-family:Caveat;src:url({FONT}/caveat-latin-400-normal.woff2)}}@font-face{{font-family:Caveat;font-weight:700;src:url({FONT}/caveat-latin-700-normal.woff2)}}
@font-face{{font-family:Inter;src:url({FONT}/inter-latin-400-normal.woff2)}}@font-face{{font-family:Inter;font-weight:700;src:url({FONT}/inter-latin-700-normal.woff2)}}
@page{{size:A4;margin:0}}*{{box-sizing:border-box}}body{{margin:0;font:11.5pt/1.45 Georgia,"DejaVu Serif",serif;color:#1b1b1b}}
.page{{width:210mm;height:297mm;padding:16mm 16mm 18mm;position:relative;page-break-after:always;overflow:hidden;background:#fff}}
.foot{{position:absolute;bottom:8mm;left:16mm;right:16mm;font:8pt "Courier Prime",monospace;color:#888;text-align:center}}
h1,h2{{font-family:"Special Elite",monospace;font-weight:400}}h2{{font-size:20pt;margin:.2em 0 .5em}}
.mono{{font-family:"Courier Prime",monospace}}.red{{color:#b3261e}}.small{{font-size:9.5pt}}.tiny{{font-size:7pt}}
.p-cover{{background:#d9c39c;text-align:center}}.cover h1{{font-size:64pt;margin:.2em 0}}.cover .tag{{font-size:15pt;font-style:italic}}.coverimg{{width:100%;margin:14mm 0;border:6px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.3)}}
.how li{{margin:0 0 4mm}}
.p-env{{background:#c9a874;display:flex;align-items:center;justify-content:center}}.envtitle{{text-align:center}}.envtitle h1{{font-size:200pt;margin:0;line-height:1}}.envtitle p{{font-size:16pt}}
.letterhead,.dhead{{display:flex;justify-content:space-between;border-bottom:3px double #222;padding-bottom:2mm;margin-bottom:6mm;font-family:Inter,sans-serif;letter-spacing:.08em}}
.sig{{font:700 22pt Caveat,cursive;margin-top:10mm}}
.stamp{{position:absolute;top:30mm;right:18mm;transform:rotate(-14deg);border:4px solid rgba(179,38,30,.85);color:rgba(179,38,30,.85);font:28pt "Special Elite",monospace;padding:2mm 6mm;letter-spacing:.06em;mix-blend-mode:multiply}}
.dgrid{{display:grid;grid-template-columns:1fr 62mm;gap:6mm}}.photo img{{width:62mm;height:62mm;object-fit:cover;border:1px solid #999;transform:rotate(1.5deg);box-shadow:1px 2px 4px rgba(0,0,0,.3)}}
.dt{{border-collapse:collapse;font-size:10.5pt}}.dt th{{text-align:left;padding:1mm 4mm 1mm 0;font-weight:700;white-space:nowrap;vertical-align:top}}.dt td{{padding:1mm 0}}
.prints{{display:grid;grid-template-columns:repeat(10,1fr);gap:1.5mm;margin:4mm 0;border:1px solid #333;padding:2mm}}.prints div{{text-align:center;font:7pt "Courier Prime",monospace}}.fp{{width:100%;display:block}}
.bar{{background:#222;color:#fff;font:700 10pt Inter,sans-serif;letter-spacing:.25em;text-align:center;padding:1.2mm;margin:4mm 0 2mm}}
.page ul{{margin:0;padding-left:5mm}}.page li{{margin:.6mm 0}}
.stmt{{border-left:3px solid #222;padding-left:4mm;margin:0 0 5mm}}.stmt p{{margin:.5mm 0}}
.p-trans .stmt p:last-child{{font-family:"Courier Prime",monospace;font-size:10.5pt}}
.cat{{font-family:Georgia,serif}}.cathead{{font:700 22pt Inter,sans-serif;letter-spacing:.3em;text-align:center;margin:0}}.lot{{border-top:1px solid #ccc;padding:3mm 0}}.lot.hl img{{width:70%;display:block;margin:2mm auto}}.lotno{{font:700 12pt Inter,sans-serif;margin:0}}.lot p{{margin:1mm 0}}
.hand{{font:15pt/1.25 Caveat,cursive;color:#1a2a6b}}.hand h2{{font:700 22pt Caveat,cursive}}.ct{{border-collapse:collapse;width:100%}}.ct td,.ct th{{border:1px solid #9aa;padding:.6mm 2mm;vertical-align:top}}.p-hand{{background:repeating-linear-gradient(#fff,#fff 7.8mm,#dfe6f2 8mm)}}.hand p{{margin:1.5mm 0}}
.brw{{border:1px solid #bbb;margin:3mm 0}}.brwh{{background:#e8e3d8;padding:1.5mm 2mm;font:600 9pt Inter,sans-serif}}.brw p{{margin:0;padding:1mm 2mm;border-top:1px solid #ddd;font:9.5pt Inter,sans-serif}}.brw span{{display:inline-block;width:28mm;color:#666}}.rep.miss{{background:repeating-linear-gradient(45deg,#eee,#eee 6px,#e2e2e2 6px,#e2e2e2 12px);padding:8mm;font-style:italic}}.repo{{font:600 9pt Inter,sans-serif;letter-spacing:.14em;border-bottom:2px solid #1d3c5a;color:#1d3c5a}}.sgs{{display:grid;grid-template-columns:1fr 1fr;gap:3mm;margin:4mm 0}}.sg{{border:1px solid #bbb;padding:2mm}}.sg .hand{{font-size:22pt;margin:0;color:#1a2a6b}}.sg-s1{{transform:skewX(-14deg)}}.sg-q{{transform:skewX(12deg)}}.plan{{width:100%}}.planimg{{width:100%;border:1px solid #999;margin-bottom:4mm}}.p-table .gtab td{{height:auto;padding:1mm 2mm;font-size:9pt}}.p-table .gtab{{margin-top:3mm}}
.acard{{display:grid;grid-template-columns:1fr 46mm;gap:5mm;width:150mm;border:2px dashed #555;padding:6mm;margin:10mm auto;background:#fff}}.acard img{{width:46mm}}.acard p{{margin:0}}.ah{{font:700 15pt Inter,sans-serif;letter-spacing:.08em}}.ab{{font:700 12pt Inter,sans-serif;margin-bottom:2mm!important}}.acode{{font:700 18pt "Courier Prime",monospace;border:2px solid #b3261e;padding:1mm 3mm;display:inline-block;margin-top:1mm!important}}
.lines li{{margin:2mm 0}}
.p-nb{{background:repeating-linear-gradient(#fffdf2,#fffdf2 9.6mm,#b8cbe6 10mm)}}.notebook{{font:20pt/10mm Caveat,cursive;color:#14306b;padding-top:8mm}}.notebook p{{margin:0 0 10mm}}
.rcpt{{width:70mm;margin:8mm auto;font:10pt "Courier Prime",monospace;border:1px solid #ccc;padding:4mm;box-shadow:1px 2px 6px rgba(0,0,0,.15)}}.rcpt p{{display:flex;justify-content:space-between;margin:.8mm 0}}.rcpt .c{{justify-content:center}}

.dstamp .stamp{{top:150mm;right:16mm;left:auto}}

.p-wr{{font-size:11pt}}.t-green{{background:#dff3d6}}.t-blue{{background:#dbe9f6}}.t-pink{{background:#f7e1e4}}
.wr-head{{display:flex;gap:6mm;align-items:center;margin-bottom:4mm}}.wr-head img{{width:38mm;height:38mm;object-fit:cover;border:1px solid #777;transform:rotate(-2deg)}}.wr-head b{{font:700 15pt Inter,sans-serif;letter-spacing:.06em}}
.wr-box{{border:2px solid #222;font:700 14pt "Courier Prime",monospace;letter-spacing:.4em;padding:1.5mm 5mm;display:inline-block;margin-top:2mm}}
.wr-meta th{{text-align:left;padding-right:5mm;font-weight:700}}.wr-text p{{line-height:1.65;margin:0 0 3mm}}.wsig{{font:700 26pt Caveat,cursive;color:#14306b;border-bottom:1px solid #333;padding:0 6mm}}
.p-clip{{background:#e9e4d6}}.clip{{background:#f3efe2;padding:7mm;border:1px solid #bbb;transform:rotate(-1deg);margin-top:8mm;box-shadow:2px 3px 8px rgba(0,0,0,.2)}}.np{{font:700 30pt Georgia,serif;text-align:center;letter-spacing:.06em;margin:0;border-bottom:3px double #222}}.npd{{text-align:center}}.nph{{font:700 22pt Georgia,serif;margin:3mm 0}}.nps{{font-style:italic}}.npc{{columns:2;column-gap:7mm;text-align:justify}}.c{{text-align:center}}
.contract{{font-family:Georgia,serif;font-size:10.5pt}}.ch{{display:flex;justify-content:space-between;border-bottom:2px solid #222;padding-bottom:2mm}}.party{{margin-left:8mm}}.sigs{{display:flex;justify-content:space-around;margin-top:10mm;text-align:center}}
.web{{font-family:Inter,sans-serif}}.tabh{{background:#d6006e;color:#fff;font:700 16pt Inter,sans-serif;padding:3mm 4mm;margin:2mm 0}}.tabh span{{font-size:10pt;float:right;margin-top:1.5mm}}.tabt{{font:700 24pt Inter,sans-serif}}
@font-face{{font-family:"Permanent Marker";src:url({FONT}/permanent-marker-latin-400-normal.woff2)}}
.guest{{font-family:Georgia,serif}}.gv{{font:700 26pt Georgia,serif;letter-spacing:.35em;text-align:center;margin:0}}.gt{{font:12pt Inter,sans-serif;letter-spacing:.6em;text-align:center;margin:1mm 0}}
.gtab{{width:100%;border-collapse:collapse;font-size:10pt}}.gtab th{{background:#e8e3d8;font:9pt Inter,sans-serif;letter-spacing:.15em;padding:1.5mm}}.gtab td{{border-bottom:1px solid #aaa;border-right:1px solid #ddd;padding:0 2mm;height:8.3mm}}.gsig{{height:8mm;width:42mm;display:block}}
.inv{{font-family:Inter,sans-serif;font-size:10.5pt}}.ivh{{display:flex;justify-content:space-between;border-bottom:3px solid #333;padding-bottom:3mm;margin-bottom:4mm}}.ivf{{font-size:14pt}}.ivt{{font:700 30pt Inter,sans-serif;letter-spacing:.12em}}
.ivtab{{width:100%;border-collapse:collapse;margin:4mm 0}}.ivtab th{{background:#222;color:#fff;padding:2mm;font-size:9pt;text-align:left}}.ivtab td{{border:1px solid #999;padding:2mm}}.r{{text-align:right}}.ivtot{{font-size:15pt;border-top:2px solid #222}}
.label{{border:2px dashed #555;padding:6mm;margin:5mm 0;position:relative;height:70mm;background:#efe3c8}}.label .big{{font:44pt "Special Elite",monospace;margin:2mm 0}}.label .stamp{{top:16mm;right:10mm;font-size:22pt}}'''
doc = f'<!doctype html><html><head><meta charset="utf-8"><style>{CSS}</style></head><body>{"".join(pages)}</body></html>'
out_html = ROOT / f'tools/casefiles_{slug}.html'
out_html.write_text(doc)
(ROOT / 'assets/casefiles').mkdir(exist_ok=True)
with sync_playwright() as p:
    b = p.chromium.launch(); pg = b.new_page()
    pg.goto(out_html.as_uri()); pg.wait_for_timeout(800)
    pg.pdf(path=str(ROOT / f'assets/casefiles/{slug}.pdf'), format='A4', print_background=True, margin={'top': '0', 'bottom': '0', 'left': '0', 'right': '0'})
    b.close()
out_html.unlink()
print('pages', len(pages), '->', ROOT / f'assets/casefiles/{slug}.pdf')
