#!/usr/bin/env python3
"""
Generates the original vector artwork and social/brand images used by the
Sameer Tours & Travels website. Outputs are committed to public/, so running
this is only needed when you want to change the artwork.

    python3 tools/generate_assets.py

Requires Pillow (for the PNG/ICO files only).
"""
import glob
import math
import os
import random

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
IMG = os.path.join(ROOT, "public", "images")
PUB = os.path.join(ROOT, "public")
os.makedirs(IMG, exist_ok=True)

NAVY950, NAVY900, NAVY800, NAVY700 = "#071228", "#0b1e3d", "#122a52", "#1c3a6b"
GOLD600, GOLD500, GOLD400, GOLD100 = "#a9821c", "#c9a227", "#e4c158", "#f7edcd"
PEACH, ROSE, SNOW = "#f0b27a", "#d98c6a", "#f4f6fa"


# --------------------------------------------------------------------------- helpers
def gradient(gid, stops, x1=0, y1=0, x2=0, y2=1):
    s = "".join(f'<stop offset="{o}" stop-color="{c}"/>' for o, c in stops)
    return f'<linearGradient id="{gid}" x1="{x1}" y1="{y1}" x2="{x2}" y2="{y2}">{s}</linearGradient>'


def radial(gid, stops):
    s = "".join(f'<stop offset="{o}" stop-color="{c}" stop-opacity="{a}"/>' for o, c, a in stops)
    return f'<radialGradient id="{gid}">{s}</radialGradient>'


def svg(w, h, defs, body, label):
    return (
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w} {h}" width="{w}" height="{h}" '
        f'role="img" aria-label="{label}" preserveAspectRatio="xMidYMid slice">'
        f"<defs>{defs}</defs>{body}</svg>"
    )


def stars(n, w, ymax, seed, color="#ffffff"):
    rnd = random.Random(seed)
    out = []
    for _ in range(n):
        x, y = rnd.uniform(10, w - 10), rnd.uniform(8, ymax)
        r = rnd.choice([0.8, 1.0, 1.3, 1.7])
        out.append(f'<circle cx="{x:.1f}" cy="{y:.1f}" r="{r}" fill="{color}" opacity="{rnd.uniform(.35, .9):.2f}"/>')
    return "".join(out)


def buildings(x0, x1, base, seed, colors, hmin=60, hmax=190, lit=GOLD400, wmin=26, wmax=48):
    rnd = random.Random(seed)
    out, x = [], x0
    while x < x1:
        w = rnd.randint(wmin, wmax)
        h = rnd.randint(hmin, hmax)
        col = rnd.choice(colors)
        out.append(f'<rect x="{x}" y="{base - h}" width="{w}" height="{h}" fill="{col}"/>')
        cols = max(1, (w - 8) // 9)
        rows = max(1, (h - 14) // 14)
        for r in range(rows):
            for c in range(cols):
                if rnd.random() < 0.42:
                    wx = x + 6 + c * 9
                    wy = base - h + 8 + r * 14
                    out.append(f'<rect x="{wx}" y="{wy}" width="4" height="6" fill="{lit}" opacity="{rnd.uniform(.5, .95):.2f}"/>')
        x += w + rnd.randint(2, 7)
    return "".join(out)


def palm(x, base, height, lean, color, scale=1.0):
    tx, ty = x + lean, base - height
    trunk = f'<path d="M{x} {base} Q{x + lean * 0.15} {base - height * 0.55} {tx} {ty}" stroke="{color}" stroke-width="{5 * scale:.1f}" fill="none" stroke-linecap="round"/>'
    fronds = []
    for ang, ln in [(-170, 62), (-140, 70), (-112, 58), (-72, 58), (-40, 70), (-10, 62), (20, 48), (160, 48)]:
        a = math.radians(ang)
        ex, ey = tx + math.cos(a) * ln * scale, ty + math.sin(a) * ln * scale * 0.7 + 18 * scale
        cx, cy = tx + math.cos(a) * ln * 0.55 * scale, ty + math.sin(a) * ln * 0.9 * scale - 12 * scale
        fronds.append(f'<path d="M{tx} {ty} Q{cx:.1f} {cy:.1f} {ex:.1f} {ey:.1f}" stroke="{color}" stroke-width="{3.2 * scale:.1f}" fill="none" stroke-linecap="round"/>')
    nuts = f'<circle cx="{tx - 3}" cy="{ty + 5}" r="{3 * scale:.1f}" fill="{color}"/><circle cx="{tx + 3}" cy="{ty + 6}" r="{3 * scale:.1f}" fill="{color}"/>'
    return trunk + "".join(fronds) + nuts


def birds(items, color):
    return "".join(
        f'<path d="M{x} {y} q{s * 0.5} {-s * 0.6} {s} 0 q{s * 0.5} {-s * 0.6} {s} 0" stroke="{color}" stroke-width="1.6" fill="none" stroke-linecap="round"/>'
        for x, y, s in items
    )


def plane(x, y, rot, scale, body="#ffffff", accent=GOLD500):
    return (
        f'<g transform="translate({x} {y}) rotate({rot}) scale({scale})">'
        f'<path d="M0 0 C40 -14 120 -14 170 -4 L200 -2 C208 -1 208 6 200 7 L170 9 C120 19 40 14 0 0Z" fill="{body}"/>'
        f'<path d="M12 -5 L2 -36 L26 -36 L50 -7Z" fill="{accent}"/>'
        f'<path d="M78 -3 L122 -52 L140 -52 L114 2Z" fill="{body}" opacity=".92"/>'
        f'<path d="M80 8 L120 36 L136 36 L112 8Z" fill="{body}" opacity=".75"/>'
        + "".join(f'<circle cx="{60 + i * 11}" cy="-3" r="1.9" fill="{NAVY800}"/>' for i in range(9))
        + "</g>"
    )


def write(name, content):
    with open(os.path.join(IMG, name), "w", encoding="utf-8") as f:
        f.write(content)
    print("wrote", name)


# --------------------------------------------------------------------------- scenes
def scene_israel():
    defs = (
        gradient("sky", [(0, NAVY900), (0.45, NAVY700), (0.8, "#c98a68"), (1, PEACH)])
        + gradient("sea", [(0, "#2a4a7c"), (1, NAVY950)])
        + radial("glow", [(0, GOLD400, 0.9), (1, GOLD400, 0)])
    )
    b = ['<rect width="800" height="600" fill="url(#sky)"/>']
    b.append(stars(40, 800, 200, 11))
    b.append('<circle cx="560" cy="372" r="170" fill="url(#glow)"/>')
    b.append(f'<circle cx="560" cy="372" r="64" fill="{GOLD400}"/>')
    b.append('<rect y="388" width="800" height="212" fill="url(#sea)"/>')
    for i, w in enumerate([120, 96, 76, 58, 42, 30, 20]):
        y = 396 + i * 15
        b.append(f'<rect x="{560 - w}" y="{y}" width="{w * 2}" height="3" rx="1.5" fill="{GOLD400}" opacity="{0.75 - i * 0.09:.2f}"/>')
    rnd = random.Random(5)
    for i in range(14):
        y = 400 + i * 14 + rnd.randint(-3, 3)
        x = rnd.randint(30, 740)
        b.append(f'<rect x="{x}" y="{y}" width="{rnd.randint(30, 80)}" height="2" rx="1" fill="#ffffff" opacity=".12"/>')
    # skyline + dome
    b.append(buildings(10, 360, 396, 3, [NAVY900, NAVY800, NAVY950], 50, 175))
    b.append(f'<rect x="372" y="338" width="64" height="58" fill="{NAVY800}"/>')
    b.append(f'<path d="M368 338 A36 36 0 0 1 440 338Z" fill="{GOLD500}"/>')
    b.append(f'<rect x="402" y="290" width="4" height="14" fill="{GOLD500}"/>')
    b.append(buildings(448, 520, 396, 9, [NAVY900, NAVY950], 40, 110))
    b.append(f'<rect x="0" y="392" width="540" height="20" fill="{NAVY950}"/>')
    b.append(palm(40, 394, 84, 14, NAVY950, 1.0))
    b.append(palm(470, 394, 70, -12, NAVY950, 0.85))
    b.append(birds([(250, 120, 18), (290, 98, 14), (340, 132, 12)], "#ffffff"))
    b.append(f'<rect y="560" width="800" height="40" fill="{NAVY950}" opacity=".5"/>')
    return svg(800, 600, defs, "".join(b), "Illustrated Mediterranean coastline at sunset")


def scene_armenia():
    defs = (
        gradient("sky", [(0, NAVY900), (0.5, "#35588f"), (0.82, "#e6a583"), (1, PEACH)])
        + '<linearGradient id="mist" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".55" stop-color="#fff" stop-opacity=".42"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>'
        + radial("glow", [(0, "#ffe3b0", 0.9), (1, "#ffe3b0", 0)])
    )
    b = ['<rect width="800" height="600" fill="url(#sky)"/>']
    b.append(stars(34, 800, 170, 21))
    b.append('<circle cx="420" cy="300" r="220" fill="url(#glow)"/>')
    # Little Ararat
    b.append(f'<polygon points="540,448 628,336 688,300 740,334 820,448" fill="#4c6fa5"/>')
    b.append(f'<polygon points="688,300 660,322 676,330 690,318 706,334 722,322" fill="{SNOW}"/>')
    # Greater Ararat
    b.append(f'<polygon points="120,452 300,304 372,214 424,150 476,218 552,308 720,452" fill="#3a5b92"/>')
    b.append(f'<polygon points="424,150 372,214 392,230 414,208 436,238 460,214 476,218" fill="{SNOW}"/>')
    b.append(f'<polygon points="424,150 476,218 552,308 500,330 470,270 440,240" fill="#2a4777" opacity=".55"/>')
    b.append('<rect x="0" y="380" width="800" height="110" fill="url(#mist)" opacity=".7"/>')
    # hills
    b.append(f'<path d="M0 470 Q140 410 300 450 T620 440 T800 460 V600 H0Z" fill="{NAVY700}"/>')
    b.append(f'<path d="M0 500 Q180 450 360 490 T800 480 V600 H0Z" fill="{NAVY800}"/>')
    b.append(f'<path d="M0 548 Q200 500 420 540 T800 530 V600 H0Z" fill="{NAVY950}"/>')
    # village
    rnd = random.Random(8)
    for i, x in enumerate([120, 150, 184, 214, 246]):
        w, h = rnd.randint(18, 26), rnd.randint(14, 20)
        by = 492 + (i % 2) * 4
        b.append(f'<rect x="{x}" y="{by - h}" width="{w}" height="{h}" fill="{NAVY950}"/>')
        b.append(f'<polygon points="{x - 2},{by - h} {x + w / 2},{by - h - 10} {x + w + 2},{by - h}" fill="{NAVY900}"/>')
        b.append(f'<rect x="{x + 5}" y="{by - h + 5}" width="4" height="5" fill="{GOLD400}"/>')
    # cypress-like trees
    for x, h in [(90, 46), (108, 34), (560, 40), (580, 52), (604, 36)]:
        b.append(f'<path d="M{x} {522} Q{x - 9} {522 - h * 0.6} {x} {522 - h} Q{x + 9} {522 - h * 0.6} {x} 522Z" fill="{NAVY950}"/>')
    b.append(birds([(150, 130, 16), (190, 112, 12), (610, 150, 14)], "#ffffff"))
    return svg(800, 600, defs, "".join(b), "Illustrated Mount Ararat at dawn above Armenian hills")


def scene_kerala():
    defs = (
        gradient("sky", [(0, NAVY900), (0.45, "#33568c"), (0.78, "#e09a6c"), (1, GOLD400)])
        + gradient("water", [(0, "#c98f66"), (0.35, "#2c4a78"), (1, NAVY950)])
        + radial("glow", [(0, "#ffe9b5", 1), (1, "#ffe9b5", 0)])
    )
    b = ['<rect width="800" height="600" fill="url(#sky)"/>']
    b.append(stars(28, 800, 150, 31))
    b.append('<circle cx="400" cy="382" r="200" fill="url(#glow)"/>')
    b.append(f'<circle cx="400" cy="384" r="58" fill="#ffe08a"/>')
    # far hills
    b.append(f'<path d="M0 392 Q120 350 240 380 T520 372 T800 386 V400 H0Z" fill="#3a5a8e" opacity=".8"/>')
    b.append('<rect y="396" width="800" height="204" fill="url(#water)"/>')
    for i, w in enumerate([110, 84, 62, 44, 30]):
        b.append(f'<rect x="{400 - w}" y="{404 + i * 16}" width="{w * 2}" height="3" rx="1.5" fill="#ffe08a" opacity="{0.7 - i * 0.12:.2f}"/>')
    # shoreline strips
    b.append(f'<path d="M0 396 Q120 384 260 396 L260 408 H0Z" fill="{NAVY950}"/>')
    b.append(f'<path d="M540 396 Q680 382 800 394 V410 H540Z" fill="{NAVY950}"/>')
    palms_left = [(30, 396, 120, 22, 1.1), (80, 396, 96, -14, 0.95), (150, 396, 130, 16, 1.15), (210, 396, 84, -18, 0.85)]
    palms_right = [(580, 396, 90, 14, 0.9), (640, 396, 128, -20, 1.15), (700, 396, 100, 18, 1.0), (766, 396, 118, -12, 1.1)]
    for p in palms_left + palms_right:
        b.append(palm(*p[:4], NAVY950, p[4]))
    # reflections
    refl = "".join(palm(*p[:4], NAVY950, p[4]) for p in palms_left + palms_right)
    b.append(f'<g transform="translate(0 792) scale(1 -1)" opacity=".18">{refl}</g>')
    # houseboat
    b.append(f'<g transform="translate(300 440)">'
             f'<path d="M0 22 L200 22 L184 44 L18 44Z" fill="{NAVY950}"/>'
             f'<path d="M20 22 L20 4 Q100 -34 180 4 L180 22Z" fill="{NAVY800}"/>'
             f'<path d="M20 4 Q100 -34 180 4" fill="none" stroke="{GOLD500}" stroke-width="3"/>'
             + "".join(f'<rect x="{34 + i * 26}" y="10" width="14" height="9" rx="2" fill="{GOLD400}"/>' for i in range(6))
             + f'<path d="M-30 52 H230" stroke="#ffffff" stroke-width="2" opacity=".15"/></g>')
    b.append(birds([(180, 110, 18), (222, 90, 14), (260, 124, 12), (560, 100, 16)], "#ffffff"))
    return svg(800, 600, defs, "".join(b), "Illustrated Kerala backwaters at sunset with coconut palms and a houseboat")


def scene_airport():
    defs = (
        gradient("sky", [(0, NAVY950), (0.6, NAVY800), (1, NAVY700)])
        + radial("glow", [(0, GOLD400, 0.35), (1, GOLD400, 0)])
    )
    b = ['<rect width="800" height="600" fill="url(#sky)"/>']
    b.append(stars(90, 800, 330, 41))
    b.append('<circle cx="640" cy="120" r="46" fill="#f4e7bd"/><circle cx="660" cy="108" r="42" fill="#0b1e3d" opacity=".0"/>')
    b.append('<circle cx="640" cy="120" r="140" fill="url(#glow)"/>')
    # contrail
    b.append(f'<path d="M30 330 Q220 290 420 236" stroke="#ffffff" stroke-width="3" fill="none" stroke-dasharray="2 9" stroke-linecap="round" opacity=".55"/>')
    b.append(plane(430, 226, -14, 0.9))
    # terminal
    b.append(f'<rect x="0" y="420" width="800" height="180" fill="{NAVY950}"/>')
    b.append(f'<rect x="40" y="372" width="440" height="60" fill="{NAVY900}"/>')
    b.append(f'<path d="M30 372 H490 L470 358 H50Z" fill="{NAVY800}"/>')
    b.append("".join(f'<rect x="{56 + i * 26}" y="388" width="18" height="26" fill="{GOLD400}" opacity="{0.55 + (i % 3) * 0.14:.2f}"/>' for i in range(16)))
    # tower
    b.append(f'<rect x="560" y="300" width="22" height="132" fill="{NAVY900}"/>')
    b.append(f'<path d="M544 300 H598 L588 278 H554Z" fill="{NAVY800}"/>')
    b.append(f'<rect x="556" y="282" width="38" height="14" fill="{GOLD400}" opacity=".85"/>')
    b.append(f'<rect x="570" y="262" width="3" height="18" fill="{GOLD500}"/>')
    b.append(f'<circle cx="571" cy="260" r="3.5" fill="#ff6b5e"/>')
    # apron lights in perspective
    for i in range(14):
        y = 440 + i * 11
        s = 2 + i * 0.28
        b.append(f'<circle cx="{120 + i * 6}" cy="{y}" r="{s:.1f}" fill="{GOLD400}" opacity="{0.9 - i * 0.04:.2f}"/>')
        b.append(f'<circle cx="{680 - i * 6}" cy="{y}" r="{s:.1f}" fill="{GOLD400}" opacity="{0.9 - i * 0.04:.2f}"/>')
    b.append(f'<path d="M400 432 L330 600 H470Z" fill="{NAVY800}" opacity=".5"/>')
    for i in range(7):
        y = 446 + i * 22
        b.append(f'<rect x="{398 - i * 1.5}" y="{y}" width="{4 + i * 1.6:.1f}" height="{8 + i * 2}" fill="#ffffff" opacity=".7"/>')
    return svg(800, 600, defs, "".join(b), "Illustrated night departure: aircraft climbing above an airport terminal")


# --------------------------------------------------------------------------- logo + brand
def mark(size=32, radius=8):
    return (
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="{size}" height="{size}">'
        f'<rect width="32" height="32" rx="{radius}" fill="{NAVY900}"/>'
        f'<polygon points="6.5,17 26,7.5 19,25.5 15,18.5" fill="{GOLD500}"/>'
        f'<polyline points="15,18.5 26,7.5" stroke="{NAVY900}" stroke-width="1.4" fill="none" stroke-linecap="round"/>'
        f"</svg>"
    )


def brand_files():
    with open(os.path.join(PUB, "favicon.svg"), "w", encoding="utf-8") as f:
        f.write(mark(64))
    print("wrote favicon.svg")

    try:
        from PIL import Image, ImageDraw, ImageFont
    except ImportError:
        print("Pillow not installed; skipped PNG/ICO")
        return

    def font(paths, size, weight=None):
        for p in paths:
            for hit in glob.glob(p):
                try:
                    ft = ImageFont.truetype(hit, size)
                    if weight:
                        try:
                            ft.set_variation_by_axes([weight])
                        except Exception:
                            pass
                    return ft
                except Exception:
                    continue
        return ImageFont.load_default()

    mont = ["/usr/share/fonts/truetype/google-fonts/ofl/montserrat/Montserrat[[]wght[]].ttf", "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf"]
    inter = ["/usr/share/fonts/opentype/inter/Inter-Regular.otf", "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"]

    def hex2rgb(h):
        h = h.lstrip("#")
        return tuple(int(h[i:i + 2], 16) for i in (0, 2, 4))

    # --- brand mark PNGs
    def mark_png(px):
        s = px * 4
        im = Image.new("RGBA", (s, s), (0, 0, 0, 0))
        d = ImageDraw.Draw(im)
        d.rounded_rectangle([0, 0, s - 1, s - 1], radius=int(s * .25), fill=hex2rgb(NAVY900))
        k = s / 32
        d.polygon([(6.5 * k, 17 * k), (26 * k, 7.5 * k), (19 * k, 25.5 * k), (15 * k, 18.5 * k)], fill=hex2rgb(GOLD500))
        d.line([(15 * k, 18.5 * k), (26 * k, 7.5 * k)], fill=hex2rgb(NAVY900), width=max(2, int(1.4 * k)))
        return im.resize((px, px), Image.LANCZOS)

    mark_png(180).save(os.path.join(PUB, "apple-touch-icon.png"))
    mark_png(256).save(os.path.join(PUB, "favicon.ico"), sizes=[(16, 16), (32, 32), (48, 48), (64, 64)])
    print("wrote apple-touch-icon.png, favicon.ico")

    # --- Open Graph cover 1200x630
    W, H = 1200, 630
    im = Image.new("RGB", (W, H), hex2rgb(NAVY950))
    px = im.load()
    c1, c2 = hex2rgb(NAVY950), hex2rgb(NAVY700)
    for y in range(H):
        for x in range(0, W):
            t = min(1, max(0, (x / W) * 0.55 + (y / H) * 0.45))
            px[x, y] = tuple(int(c1[i] + (c2[i] - c1[i]) * t) for i in range(3))
    d = ImageDraw.Draw(im, "RGBA")
    for gx in range(30, W, 34):
        for gy in range(30, H, 34):
            d.ellipse([gx, gy, gx + 2, gy + 2], fill=(255, 255, 255, 22))
    # route arcs
    def arc(p0, p1, bend, fill, width=3, dash=True):
        pts = []
        for i in range(0, 101):
            t = i / 100
            mx, my = (p0[0] + p1[0]) / 2, (p0[1] + p1[1]) / 2 - bend
            x = (1 - t) ** 2 * p0[0] + 2 * (1 - t) * t * mx + t ** 2 * p1[0]
            y = (1 - t) ** 2 * p0[1] + 2 * (1 - t) * t * my + t ** 2 * p1[1]
            pts.append((x, y))
        for i in range(0, len(pts) - 1, 2 if dash else 1):
            d.line([pts[i], pts[min(i + 1, len(pts) - 1)]], fill=fill, width=width)
    arc((760, 520), (1060, 250), 130, (201, 162, 39, 230))
    arc((760, 520), (1120, 150), 190, (255, 255, 255, 90), 2)
    for (x, y), lab, col in [((760, 520), "TRV", GOLD400), ((1060, 250), "TLV", "#ffffff"), ((1120, 150), "EVN", "#ffffff")]:
        d.ellipse([x - 9, y - 9, x + 9, y + 9], fill=hex2rgb(GOLD500) if lab == "TRV" else (255, 255, 255, 235))
        d.text((x - 20, y + 16), lab, font=font(inter, 20), fill=(255, 255, 255, 170))
    # text block
    d.rounded_rectangle([72, 72, 72 + 64, 72 + 64], radius=16, fill=hex2rgb(NAVY900), outline=hex2rgb(GOLD500), width=2)
    k = 64 / 32
    d.polygon([(72 + 6.5 * k, 72 + 17 * k), (72 + 26 * k, 72 + 7.5 * k), (72 + 19 * k, 72 + 25.5 * k), (72 + 15 * k, 72 + 18.5 * k)], fill=hex2rgb(GOLD500))
    d.text((158, 84), "SAMEER TOURS & TRAVELS", font=font(mont, 30, 700), fill=(255, 255, 255, 255))
    d.text((158, 122), "TRIVANDRUM  ·  KERALA  ·  INDIA", font=font(inter, 18), fill=(228, 193, 88, 255))
    d.text((72, 250), "Your Trusted", font=font(mont, 76, 800), fill=(255, 255, 255, 255))
    d.text((72, 336), "Overseas Recruitment", font=font(mont, 76, 800), fill=(255, 255, 255, 255))
    d.text((72, 422), "Partner", font=font(mont, 76, 800), fill=hex2rgb(GOLD400))
    d.line([(72, 548), (1128, 548)], fill=(255, 255, 255, 40), width=1)
    d.text((72, 566), "Israel  ·  Armenia  ·  Documentation & visa support", font=font(inter, 22), fill=(255, 255, 255, 190))
    d.text((72, 596), "RA LICENCE NO. 4008/RAJ/PER/1000+/3/6216/2003", font=font(inter, 17), fill=(228, 193, 88, 235))
    im.save(os.path.join(IMG, "og-cover.png"), optimize=True)
    print("wrote images/og-cover.png")


if __name__ == "__main__":
    write("scene-israel.svg", scene_israel())
    write("scene-armenia.svg", scene_armenia())
    write("scene-kerala.svg", scene_kerala())
    write("scene-airport.svg", scene_airport())
    brand_files()
