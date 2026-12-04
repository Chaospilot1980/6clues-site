#!/usr/bin/env python3
"""Realistic synthetic fingerprints (ink-on-card look).
Ridges are grown from noise by repeated Gabor filtering along an orientation field built from
cores and deltas (Sherlock–Monro model), so every print is unique: arch, tented arch, left/right
loop, whorl or double loop, with varying ridge spacing, ink pressure, smudges and broken ridges."""
import numpy as np
from scipy import ndimage
from PIL import Image

def _orientation(h, w, cores, deltas, rot):
    y, x = np.mgrid[0:h, 0:w].astype(float)
    z = x + 1j * y
    ang = np.zeros((h, w))
    for c in cores: ang += np.angle(z - c)
    for d in deltas: ang -= np.angle(z - d)
    return ang / 2 + rot

def _kernels(freq, n=16, size=17, sigma=4.0):
    r = size // 2; y, x = np.mgrid[-r:r + 1, -r:r + 1].astype(float); ks = []
    for i in range(n):
        t = np.pi * i / n
        xr = x * np.cos(t) + y * np.sin(t); yr = -x * np.sin(t) + y * np.cos(t)
        k = np.exp(-(xr ** 2 + yr ** 2) / (2 * sigma ** 2)) * np.cos(2 * np.pi * freq * yr)
        ks.append(k - k.mean())
    return ks

OFF = 0.0
def fingerprint(seed, kind=None, w=180, h=230):
    r = np.random.default_rng(seed)
    kind = kind or r.choice(['loop_l', 'loop_r', 'whorl', 'arch', 'tented', 'loop_l', 'loop_r', 'whorl'])
    cx, cy = w * r.uniform(.42, .58), h * r.uniform(.36, .5)
    if kind == 'arch': cores, deltas = [], []
    elif kind == 'tented': cores, deltas = [cx + 1j * cy], [cx + 1j * (cy + h * .16)]
    elif kind == 'loop_l': cores, deltas = [cx + 1j * cy], [cx - w * r.uniform(.25, .32) + 1j * (cy + h * r.uniform(.22, .3))]
    elif kind == 'loop_r': cores, deltas = [cx + 1j * cy], [cx + w * r.uniform(.25, .32) + 1j * (cy + h * r.uniform(.22, .3))]
    else:  # whorl / double loop
        dy = h * r.uniform(.02, .07)
        cores = [cx - w * .03 + 1j * (cy - dy), cx + w * .03 + 1j * (cy + dy)]
        deltas = [cx - w * .32 + 1j * (cy + h * .28), cx + w * .32 + 1j * (cy + h * .28)]
    ori = _orientation(h, w, cores, deltas, r.uniform(-.15, .15))
    if kind == 'arch':
        y, x = np.mgrid[0:h, 0:w].astype(float)
        ori = np.arctan(-(x - cx) / w * 2.2 * np.clip(1.15 - y / h, .1, 1)) * np.exp(-((y - cy) / h) ** 2 * 3)
    # ridge-normal angle → kernel index
    n = 16; idx = (np.round(((ori + OFF) % np.pi) / np.pi * n) % n).astype(int)
    freq = 1 / r.uniform(6.2, 8.2)
    ks = _kernels(freq, n)
    img = r.standard_normal((h, w))
    for _ in range(7):
        out = np.zeros_like(img)
        for i, k in enumerate(ks):
            m = idx == i
            if m.any(): out[m] = ndimage.convolve(img, k, mode='reflect')[m]
        img = np.tanh(out / (out.std() + 1e-6) * 1.6)
    ridges = (img > r.uniform(.0, .3)).astype(float)
    # finger shape: rounded top, flatter bottom, slight tilt, soft rolled edge
    y, x = np.mgrid[0:h, 0:w].astype(float)
    ex, ey = (x - w / 2) / (w * .46), (y - h * .54) / (h * .5)
    tilt = r.uniform(-.12, .12); ex, ey = ex + tilt * ey, ey
    d = ex ** 2 + np.where(ey < 0, ey ** 2, (ey * 1.25) ** 2)
    edge = np.clip((1 - d) * 4, 0, 1)
    # ink pressure: blotchy, lighter at edges and at a random "lift" spot
    blot = ndimage.gaussian_filter(r.standard_normal((h, w)), 14); blot = (blot - blot.min()) / (np.ptp(blot) + 1e-6)
    lift = np.exp(-(((x - w * r.uniform(.2, .8)) ** 2 + (y - h * r.uniform(.2, .9)) ** 2) / (2 * (w * r.uniform(.12, .22)) ** 2)))
    ink = np.clip(edge * (.55 + .6 * blot) - lift * r.uniform(.2, .6), 0, 1)
    # broken ridges / pores / creases
    holes = ndimage.gaussian_filter(r.random((h, w)), .8) > r.uniform(.62, .68)
    crease = np.zeros((h, w))
    for _ in range(r.integers(0, 3)):
        a, b = r.uniform(.3, .8) * h, r.uniform(-.3, .3)
        crease += np.exp(-((y - (a + b * (x - w / 2))) ** 2) / 4)
    v = ridges * ink * (~holes) * (1 - np.clip(crease, 0, 1))
    v = ndimage.gaussian_filter(v, .7)
    shade = 1 - np.clip(v * r.uniform(1.05, 1.35), 0, 1) * .93
    im = Image.fromarray((shade * 255).astype(np.uint8), 'L')
    return im.rotate(r.uniform(-8, 8), resample=Image.BICUBIC, fillcolor=255)

if __name__ == '__main__':
    import sys
    tiles = [fingerprint(s) for s in range(int(sys.argv[1]) if len(sys.argv) > 1 else 10)]
    sheet = Image.new('L', (180 * 5, 230 * ((len(tiles) + 4) // 5)), 255)
    for i, t in enumerate(tiles): sheet.paste(t, (180 * (i % 5), 230 * (i // 5)))
    sheet.save('/tmp/fp_sheet.png'); print('ok')
