#!/usr/bin/env python3
"""Install Case File images: resize, and turn CCTV frames into evidence (timestamp, wall clock, grain) + build the clip.
Usage: python3 tools/casefile_media.py lot-47 <dir with 6clues__cf-lot-47__*.png>"""
import sys, json, math, random, pathlib, subprocess, shutil
from PIL import Image, ImageOps, ImageDraw, ImageFont, ImageFilter

ROOT = pathlib.Path(__file__).resolve().parent.parent
slug, src = sys.argv[1], pathlib.Path(sys.argv[2])
D = json.load(open(ROOT / 'app/casefiles' / f'{slug}.json'))
OUT = ROOT / D['img'].lstrip('/'); OUT.mkdir(parents=True, exist_ok=True)
MONO = '/usr/share/fonts/truetype/dejavu/DejaVuSansMono-Bold.ttf'
cctv = {v['img']: v for v in D['items'].values() if v.get('type') == 'cctv'}

def save(im, path, limit):
    q = 86
    while True:
        im.save(path, 'JPEG', quality=q, optimize=True, progressive=True)
        if path.stat().st_size <= limit or q < 58: break
        q -= 4

def clock(dr, cx, cy, r, hhmm):
    h, m = map(int, hhmm.split(':'))
    dr.ellipse([cx - r, cy - r, cx + r, cy + r], fill=(232, 232, 226), outline=(40, 40, 40), width=4)
    for i in range(12):
        a = math.radians(i * 30); dr.line([cx + (r - 9) * math.sin(a), cy - (r - 9) * math.cos(a), cx + (r - 3) * math.sin(a), cy - (r - 3) * math.cos(a)], fill=(30, 30, 30), width=3)
    am = math.radians(m * 6); ah = math.radians((h % 12) * 30 + m * .5)
    dr.line([cx, cy, cx + r * .78 * math.sin(am), cy - r * .78 * math.cos(am)], fill=(20, 20, 20), width=4)
    dr.line([cx, cy, cx + r * .5 * math.sin(ah), cy - r * .5 * math.cos(ah)], fill=(20, 20, 20), width=6)

def cctv_frame(base, cam, stamp, clk, seed=0):
    im = ImageOps.grayscale(base).convert('RGB')
    im = Image.blend(im, Image.new('RGB', im.size, (60, 80, 70)), .12)
    dr = ImageDraw.Draw(im)
    if clk: clock(dr, int(im.width * .90), int(im.height * .30), int(im.height * .045), clk)
    small = im.resize((im.width // 2, im.height // 2)).resize(im.size, Image.NEAREST).filter(ImageFilter.GaussianBlur(.6))
    r = random.Random(seed); px = small.load()
    for _ in range(9000):
        x, y = r.randrange(small.width), r.randrange(small.height); v = r.randint(-38, 38)
        p = px[x, y]; px[x, y] = tuple(max(0, min(255, c + v)) for c in p)
    dr = ImageDraw.Draw(small); f = ImageFont.truetype(MONO, int(im.height * .042))
    for txt, xy in ((stamp, (24, 18)), (cam, (24, im.height - int(im.height * .07)))):
        dr.text((xy[0] + 2, xy[1] + 2), txt, font=f, fill=(0, 0, 0)); dr.text(xy, txt, font=f, fill=(255, 255, 255))
    dr.ellipse([im.width - 70, 26, im.width - 46, 50], fill=(220, 30, 30)); dr.text((im.width - 165, 18), 'REC', font=f, fill=(255, 255, 255))
    return small

for f in sorted(src.glob(f'6clues__cf-{slug}__*.png')):
    name = f.stem.split('__', 2)[2]; im = Image.open(f).convert('RGB'); jpg = name + '.jpg'
    if name.startswith('people-'): save(ImageOps.fit(im, (800, 800), Image.LANCZOS), OUT / jpg, 260000)
    elif name == 'cover': save(ImageOps.fit(im, (1600, 1200), Image.LANCZOS), OUT / jpg, 420000)
    elif jpg in cctv:
        v = cctv[jpg]; base = ImageOps.fit(im, (1600, 900), Image.LANCZOS)
        if name.startswith('cctv-corridor'): base = ImageOps.mirror(base)  # card held in the LEFT hand, as the case requires
        base.save(OUT / ('raw-' + name + '.png'))
        save(cctv_frame(base, v['cam'], v['stamp'], v.get('clock')), OUT / jpg, 380000)
    else: save(ImageOps.fit(im, (1200, 900), Image.LANCZOS), OUT / jpg, 320000)
    print('installed', jpg)

# The clip: 30 s of CAM-03 around the vault door, timestamp ticking, slight camera jitter.
clip = next((v for v in D['items'].values() if v.get('type') == 'video'), None)
raw = OUT / 'raw-cctv-corridor-door.png'
if clip and raw.exists() and shutil.which('ffmpeg'):
    tmp = pathlib.Path('/tmp/cf_clip'); shutil.rmtree(tmp, ignore_errors=True); tmp.mkdir()
    base = Image.open(raw).resize((960, 540), Image.LANCZOS)
    start = 23 * 3600 + 21 * 60 + 58; fps = 8
    for i in range(30 * fps):
        t = start + i // fps; st = f'2026-03-12 {t // 3600:02d}:{t % 3600 // 60:02d}:{t % 60:02d}'
        fr = base.transform(base.size, Image.AFFINE, (1, 0, (i % 3) * .4, 0, 1, (i % 5) * .3))
        cctv_frame(fr, 'CAM-03', st, '23:10', seed=i).save(tmp / f'f{i:04d}.jpg', quality=70)
    subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-framerate', str(fps), '-i', str(tmp / 'f%04d.jpg'), '-c:v', 'libx264', '-preset', 'veryfast', '-crf', '30', '-pix_fmt', 'yuv420p', '-movflags', '+faststart', str(OUT / clip['video'])], check=True)
    print('clip', (OUT / clip['video']).stat().st_size)
for p in OUT.glob('raw-*.png'): p.unlink() if '--keep-raw' not in sys.argv else None
