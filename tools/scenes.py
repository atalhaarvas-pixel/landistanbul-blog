"""
Cover illustration styles for Land Istanbul posts (used by tools/make_cover.py).

Each style draws an original flat illustration at 1600x900 (rendered at 2x and downscaled for smooth edges).
Styles: passport, facade, isometric, aerial_land, chart, window, coast, keys, route, farmland, construction, floorplan, appraisal, seismic, mountain_city, forest_coast, unlock, marina, shared_plot (plus the Bosphorus "skyline" scene
that lives in make_cover.py). Every style accepts any palette from PAL.
"""
import math
import random

from PIL import Image, ImageDraw, ImageFilter

RED = (231, 0, 0)

PAL = {
    "cream": dict(bg=(250, 244, 232), bg2=(236, 222, 198), ink=(28, 26, 24), a=(212, 164, 112), b=(118, 150, 138), c=(70, 96, 120), light=(255, 255, 255), glass=(64, 92, 116)),
    "navy": dict(bg=(16, 28, 56), bg2=(34, 56, 98), ink=(8, 12, 26), a=(236, 186, 98), b=(92, 132, 194), c=(232, 226, 210), light=(250, 246, 236), glass=(40, 70, 120)),
    "teal": dict(bg=(14, 70, 76), bg2=(28, 110, 112), ink=(8, 34, 38), a=(244, 184, 122), b=(126, 196, 184), c=(240, 232, 214), light=(252, 248, 238), glass=(30, 80, 96)),
    "terracotta": dict(bg=(202, 104, 70), bg2=(234, 152, 108), ink=(48, 26, 20), a=(252, 228, 196), b=(98, 64, 52), c=(60, 104, 112), light=(255, 248, 236), glass=(86, 62, 70)),
    "sage": dict(bg=(212, 224, 204), bg2=(178, 202, 172), ink=(30, 44, 36), a=(240, 200, 120), b=(98, 132, 104), c=(66, 92, 120), light=(252, 250, 242), glass=(78, 110, 120)),
    "plum": dict(bg=(52, 28, 58), bg2=(96, 54, 96), ink=(22, 10, 26), a=(244, 164, 124), b=(160, 118, 178), c=(246, 230, 220), light=(252, 242, 236), glass=(70, 50, 100)),
    "sand": dict(bg=(240, 224, 194), bg2=(222, 196, 158), ink=(58, 40, 30), a=(66, 120, 152), b=(196, 132, 86), c=(120, 150, 110), light=(255, 252, 246), glass=(80, 110, 130)),
    "slate": dict(bg=(42, 48, 58), bg2=(70, 80, 96), ink=(18, 20, 26), a=(236, 200, 140), b=(132, 160, 184), c=(222, 226, 230), light=(248, 248, 250), glass=(54, 74, 98)),
}

S = 2  # supersampling


def lerp(a, b, t):
    t = max(0.0, min(1.0, t))
    return tuple(int(a[i] + (b[i] - a[i]) * t) for i in range(3))


def shade(c, f):
    return tuple(max(0, min(255, int(v * f))) for v in c)


def mix(a, b, t=0.5):
    return lerp(a, b, t)


def new(W, H, color):
    return Image.new("RGB", (W * S, H * S), color)


def finish(img, W, H):
    out = img.resize((W, H), Image.LANCZOS)
    ImageDraw.Draw(out).rectangle([0, H - 8, W, H], fill=RED)
    return out


def vgrad(d, box, top, bottom):
    x0, y0, x1, y1 = [int(v) for v in box]
    h = max(1, y1 - y0)
    for y in range(y0, y1):
        d.line([(x0, y), (x1, y)], fill=lerp(top, bottom, (y - y0) / h))


def soft_shadow(base, layer, offset=(18, 26), blur=22, alpha=110):
    a = layer.split()[3].point(lambda v: int(v * alpha / 255))
    sh = Image.new("RGBA", layer.size, (0, 0, 0, 0))
    sh.putalpha(a)
    sh = sh.filter(ImageFilter.GaussianBlur(blur * S))
    base.paste(sh, (offset[0] * S, offset[1] * S), sh)
    base.paste(layer, (0, 0), layer)


def rrect(d, box, r, **kw):
    d.rounded_rectangle([int(v) for v in box], radius=int(r), **kw)


def deco_circles(d, W, H, p, rng, n=5):
    for _ in range(n):
        r = rng.uniform(0.08, 0.28) * H * S
        x, y = rng.uniform(0, W * S), rng.uniform(0, H * S)
        d.ellipse([x - r, y - r, x + r, y + r], fill=mix(p["bg"], p["bg2"], rng.uniform(0.35, 0.8)))


# ───────────────────────── 1. passport & documents ─────────────────────────

def style_passport(p, rng, W=1600, H=900):
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    deco_circles(d, W, H, p, rng, 4)
    # dotted pattern
    for y in range(40, H * S, 64):
        for x in range(40 + (y // 64 % 2) * 32, W * S, 64):
            d.ellipse([x - 3, y - 3, x + 3, y + 3], fill=mix(p["bg"], p["ink"], 0.08))
    base = img.convert("RGBA")

    def item(draw_fn, cx, cy, w, h, angle):
        lay = Image.new("RGBA", (int(w * S * 1.6), int(h * S * 1.6)), (0, 0, 0, 0))
        draw_fn(ImageDraw.Draw(lay), lay.width, lay.height, w * S, h * S)
        lay = lay.rotate(angle, resample=Image.BICUBIC, expand=True)
        full = Image.new("RGBA", base.size, (0, 0, 0, 0))
        full.paste(lay, (int(cx * S - lay.width / 2), int(cy * S - lay.height / 2)), lay)
        soft_shadow(base, full)

    book_col = rng.choice([(128, 18, 34), (22, 44, 88), (24, 70, 52), (70, 24, 52)])
    gold = (222, 184, 104)

    def passport(dd, LW, LH, w, h):
        x0, y0 = (LW - w) / 2, (LH - h) / 2
        rrect(dd, [x0, y0, x0 + w, y0 + h], 26 * S, fill=book_col)
        rrect(dd, [x0 + w - 18 * S, y0, x0 + w, y0 + h], 10 * S, fill=shade(book_col, 0.8))
        cx, cy, r = x0 + w / 2, y0 + h * 0.47, w * 0.24
        dd.ellipse([cx - r, cy - r, cx + r, cy + r], outline=gold, width=5 * S)
        for k in (0.35, 0.7):
            dd.ellipse([cx - r * k, cy - r, cx + r * k, cy + r], outline=gold, width=3 * S)
        dd.line([(cx - r, cy), (cx + r, cy)], fill=gold, width=3 * S)
        for f in (-0.5, 0.5):
            yy = cy + r * f
            half = math.sqrt(max(0, r * r - (r * f) ** 2))
            dd.line([(cx - half, yy), (cx + half, yy)], fill=gold, width=3 * S)
        for i, wf in enumerate((0.56, 0.4)):
            yy = y0 + h * (0.14 + i * 0.07)
            rrect(dd, [cx - w * wf / 2, yy, cx + w * wf / 2, yy + 12 * S], 6 * S, fill=gold)
        rrect(dd, [cx - w * 0.3, y0 + h * 0.8, cx + w * 0.3, y0 + h * 0.8 + 14 * S], 7 * S, fill=gold)
        # chip symbol
        rrect(dd, [cx - 26 * S, y0 + h * 0.88, cx + 26 * S, y0 + h * 0.88 + 30 * S], 6 * S, outline=gold, width=3 * S)

    def card(dd, LW, LH, w, h):
        x0, y0 = (LW - w) / 2, (LH - h) / 2
        rrect(dd, [x0, y0, x0 + w, y0 + h], 28 * S, fill=p["light"])
        rrect(dd, [x0, y0, x0 + w, y0 + h * 0.22], 28 * S, fill=p["c"] if p["c"] != p["light"] else p["b"])
        dd.rectangle([x0, y0 + h * 0.12, x0 + w, y0 + h * 0.22], fill=p["c"] if p["c"] != p["light"] else p["b"])
        px0, py0 = x0 + w * 0.07, y0 + h * 0.32
        rrect(dd, [px0, py0, px0 + w * 0.26, py0 + h * 0.56], 14 * S, fill=mix(p["light"], p["b"], 0.35))
        hx, hy, hr = px0 + w * 0.13, py0 + h * 0.2, w * 0.055
        dd.ellipse([hx - hr, hy - hr, hx + hr, hy + hr], fill=mix(p["light"], p["ink"], 0.45))
        dd.pieslice([hx - hr * 2, hy + hr * 0.9, hx + hr * 2, hy + hr * 4.6], 180, 360, fill=mix(p["light"], p["ink"], 0.45))
        for i, wf in enumerate((0.5, 0.42, 0.55, 0.3)):
            yy = y0 + h * (0.36 + i * 0.13)
            rrect(dd, [x0 + w * 0.4, yy, x0 + w * (0.4 + wf), yy + 13 * S], 6 * S, fill=mix(p["light"], p["ink"], 0.18 if i else 0.45))
        rrect(dd, [x0 + w * 0.78, y0 + h * 0.72, x0 + w * 0.92, y0 + h * 0.9], 8 * S, fill=gold)

    def keys(dd, LW, LH, w, h):
        cx, cy = LW / 2, LH / 2
        ring_r = w * 0.16
        dd.ellipse([cx - w * 0.36 - ring_r, cy - h * 0.25 - ring_r, cx - w * 0.36 + ring_r, cy - h * 0.25 + ring_r], outline=(200, 200, 206), width=7 * S)
        # key
        kx, ky = cx - w * 0.2, cy - h * 0.1
        kr = w * 0.13
        col = (214, 176, 96)
        dd.ellipse([kx - kr, ky - kr, kx + kr, ky + kr], fill=col)
        dd.ellipse([kx - kr * 0.38, ky - kr * 0.38, kx + kr * 0.38, ky + kr * 0.38], fill=(0, 0, 0, 0))
        dd.rectangle([kx + kr * 0.8, ky - kr * 0.2, kx + w * 0.55, ky + kr * 0.2], fill=col)
        for t in (0.32, 0.42, 0.52):
            dd.rectangle([kx + w * t, ky + kr * 0.2, kx + w * t + 14 * S, ky + kr * 0.55], fill=col)
        # house tag
        tx, ty, ts = cx - w * 0.36, cy + h * 0.12, w * 0.2
        dd.polygon([(tx - ts, ty), (tx, ty - ts * 0.8), (tx + ts, ty), (tx + ts, ty + ts * 1.1), (tx - ts, ty + ts * 1.1)], fill=RED)
        dd.rectangle([tx - ts * 0.25, ty + ts * 0.45, tx + ts * 0.25, ty + ts * 1.1], fill=shade(RED, 0.7))
        dd.line([(tx, ty - ts * 0.8), (cx - w * 0.36, cy - h * 0.25 + ring_r)], fill=(200, 200, 206), width=5 * S)

    def stamp(dd, LW, LH, w, h):
        cx, cy, r = LW / 2, LH / 2, w / 2
        col = RED + (150,)
        dd.ellipse([cx - r, cy - r, cx + r, cy + r], outline=col, width=8 * S)
        dd.ellipse([cx - r * 0.78, cy - r * 0.78, cx + r * 0.78, cy + r * 0.78], outline=col, width=4 * S)
        for k in range(12):
            a = k * math.pi / 6
            x, y = cx + math.cos(a) * r * 0.89, cy + math.sin(a) * r * 0.89
            dd.ellipse([x - 5 * S, y - 5 * S, x + 5 * S, y + 5 * S], fill=col)
        rrect(dd, [cx - r * 0.5, cy - 9 * S, cx + r * 0.5, cy + 9 * S], 8 * S, fill=col)

    def pen(dd, LW, LH, w, h):
        x0, y0 = (LW - w) / 2, (LH - h) / 2
        rrect(dd, [x0, y0, x0 + w * 0.86, y0 + h], h / 2, fill=p["ink"])
        dd.polygon([(x0 + w * 0.86, y0), (x0 + w, y0 + h / 2), (x0 + w * 0.86, y0 + h)], fill=(214, 176, 96))
        dd.rectangle([x0 + w * 0.12, y0 - h * 0.15, x0 + w * 0.5, y0 + h * 0.15], fill=(214, 176, 96))

    flip = rng.random() < 0.5
    px = 560 if not flip else 1040
    cxr = 1080 if not flip else 520
    item(passport, px, 440, 400, 560, rng.uniform(-11, -4) * (1 if not flip else -1))
    item(card, cxr, 330, 520, 330, rng.uniform(4, 9) * (1 if not flip else -1))
    item(keys, cxr + (90 if not flip else -90), 680, 420, 300, rng.uniform(-14, 14))
    item(pen, 1300 if not flip else 300, 150, 360, 34, rng.uniform(-25, -10))
    stamp_l = Image.new("RGBA", base.size, (0, 0, 0, 0))
    st = Image.new("RGBA", (260 * S, 260 * S), (0, 0, 0, 0))
    stamp(ImageDraw.Draw(st), st.width, st.height, 220 * S, 220 * S)
    st = st.rotate(rng.uniform(-30, 30), resample=Image.BICUBIC)
    stamp_l.paste(st, (int((px + (170 if not flip else -170)) * S - st.width / 2), int(650 * S - st.height / 2)), st)
    base.paste(stamp_l, (0, 0), stamp_l)
    return finish(base.convert("RGB"), W, H)


# ───────────────────────── 2. apartment facade ─────────────────────────

def style_facade(p, rng, W=1600, H=900):
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    vgrad(d, [0, 0, W * S, H * S], p["bg2"], p["bg"])
    sx, sy, sr = rng.uniform(0.12, 0.3) * W * S, rng.uniform(0.15, 0.3) * H * S, 70 * S
    d.ellipse([sx - sr, sy - sr, sx + sr, sy + sr], fill=mix(p["a"], p["light"], 0.4))
    # clouds
    for _ in range(3):
        cx, cy = rng.uniform(0, W * S), rng.uniform(0.08, 0.35) * H * S
        for k in range(3):
            r = rng.uniform(30, 60) * S
            d.ellipse([cx + k * 50 * S - r, cy - r * 0.6, cx + k * 50 * S + r, cy + r * 0.6], fill=mix(p["bg2"], p["light"], 0.5))

    def building(x0, top, w, color, cols, balcony, lit_p):
        bottom = H * S
        d.rectangle([x0, top, x0 + w, bottom], fill=color)
        d.rectangle([x0 - 10 * S, top - 16 * S, x0 + w + 10 * S, top], fill=shade(color, 0.85))
        floor_h = 92 * S
        cw = w / cols
        y = top + 34 * S
        while y + floor_h < bottom - 40 * S:
            for c in range(cols):
                wx = x0 + c * cw + cw * 0.16
                ww = cw * 0.68
                lit = rng.random() < lit_p
                glass = mix(p["glass"], (255, 214, 140), 0.75) if lit else p["glass"]
                d.rectangle([wx, y, wx + ww, y + floor_h * 0.62], fill=glass)
                if not lit:
                    d.polygon([(wx + ww * 0.15, y), (wx + ww * 0.42, y), (wx + ww * 0.12, y + floor_h * 0.62), (wx, y + floor_h * 0.62), (wx, y + floor_h * 0.3)], fill=mix(glass, p["light"], 0.18))
                d.line([(wx + ww / 2, y), (wx + ww / 2, y + floor_h * 0.62)], fill=shade(color, 0.8), width=3 * S)
                if balcony and c % 2 == 0:
                    by = y + floor_h * 0.62
                    d.rectangle([wx - cw * 0.08, by, wx + ww + cw * 0.08, by + 9 * S], fill=shade(color, 0.78))
                    d.rectangle([wx - cw * 0.06, by - floor_h * 0.26, wx + ww + cw * 0.06, by], outline=shade(color, 0.7), width=3 * S)
                    if rng.random() < 0.45:
                        pr = 16 * S
                        px = wx + rng.uniform(0.1, 0.9) * ww
                        d.ellipse([px - pr, by - pr * 1.8, px + pr, by - pr * 0.2], fill=p["b"] if p["b"] != color else p["c"])
                    if rng.random() < 0.12:
                        d.polygon([(wx - cw * 0.06, y - 6 * S), (wx + ww + cw * 0.06, y - 6 * S), (wx + ww + cw * 0.12, y + 26 * S), (wx - cw * 0.12, y + 26 * S)], fill=RED)
            y += floor_h

    back = shade(mix(p["bg2"], p["ink"], 0.25), 1.0)
    building(-60 * S, 260 * S, 520 * S, back, 4, False, 0.2)
    building(1180 * S, 180 * S, 520 * S, mix(back, p["c"], 0.3), 4, False, 0.2)
    main = p["light"] if sum(p["bg"]) < 400 else mix(p["light"], p["a"], 0.18)
    building(380 * S, 70 * S, 860 * S, main, 6, True, 0.25)
    # trees and street
    d.rectangle([0, (H - 70) * S, W * S, H * S], fill=mix(p["ink"], p["bg"], 0.3))
    for _ in range(9):
        tx = rng.uniform(0, W) * S
        r = rng.uniform(55, 90) * S
        ty = (H - 70) * S - r * 0.7
        d.rectangle([tx - 6 * S, ty, tx + 6 * S, (H - 70) * S], fill=shade(p["ink"], 1.6))
        d.ellipse([tx - r, ty - r, tx + r, ty + r * 0.8], fill=mix(p["b"], (60, 110, 70), 0.55))
    return finish(img, W, H)


# ───────────────────────── 3. isometric neighbourhood ─────────────────────────

def style_isometric(p, rng, W=1600, H=900):
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    deco_circles(d, W, H, p, rng, 3)
    tw, th = 130 * S, 65 * S
    ox, oy = W * S / 2, 250 * S
    n = 9

    def iso(i, j, z=0):
        return ox + (i - j) * tw / 2, oy + (i + j) * th / 2 - z

    ground = mix(p["bg2"], p["light"], 0.25)
    road = mix(p["ink"], p["bg"], 0.35)
    roads = {3, 6}
    hi = rng.choice([(i, j) for i in (2, 4, 5, 7) for j in (2, 4, 5, 7) if i + j >= 7])
    for s in range(2 * n):
        for i in range(n):
            j = s - i
            if not 0 <= j < n:
                continue
            is_road = i in roads or j in roads
            t = [iso(i, j), iso(i + 1, j), iso(i + 1, j + 1), iso(i, j + 1)]
            d.polygon(t, fill=road if is_road else ground)
            if is_road:
                if i in roads and j not in roads:
                    a, b = iso(i + 0.5, j + 0.2), iso(i + 0.5, j + 0.8)
                    d.line([a, b], fill=mix(road, p["light"], 0.6), width=3 * S)
                elif j in roads and i not in roads:
                    a, b = iso(i + 0.2, j + 0.5), iso(i + 0.8, j + 0.5)
                    d.line([a, b], fill=mix(road, p["light"], 0.6), width=3 * S)
                continue
            r = rng.random()
            if (i, j) == hi:
                h = 230 * S
                top_c = RED
            elif r < 0.22:
                # tree
                cx, cy = iso(i + 0.5, j + 0.5)
                tr = 26 * S
                d.rectangle([cx - 4 * S, cy - 30 * S, cx + 4 * S, cy], fill=shade(p["ink"], 1.5))
                d.ellipse([cx - tr, cy - 30 * S - tr * 1.4, cx + tr, cy - 30 * S + tr * 0.4], fill=mix(p["b"], (70, 130, 80), 0.5))
                continue
            elif r < 0.3:
                continue
            else:
                h = rng.choice([50, 80, 110, 150, 190] if i + j > 3 else [40, 70, 100]) * S
                top_c = rng.choice([p["a"], p["b"], p["c"], p["light"]])
            m = 0.12
            a, b, c, e = iso(i + m, j + m), iso(i + 1 - m, j + m), iso(i + 1 - m, j + 1 - m), iso(i + m, j + 1 - m)
            up = lambda q: (q[0], q[1] - h)
            d.polygon([e, c, up(c), up(e)], fill=shade(top_c, 0.72))
            d.polygon([c, b, up(b), up(c)], fill=shade(top_c, 0.86))
            d.polygon([up(a), up(b), up(c), up(e)], fill=top_c)
            # windows
            rows = int(h / (26 * S))
            for k in range(1, rows):
                for f in (0.3, 0.7):
                    x1 = e[0] + (c[0] - e[0]) * f
                    y1 = e[1] + (c[1] - e[1]) * f - k * 26 * S
                    d.polygon([(x1 - 6 * S, y1 - 3 * S), (x1 + 6 * S, y1 + 3 * S), (x1 + 6 * S, y1 - 9 * S), (x1 - 6 * S, y1 - 15 * S)], fill=shade(top_c, 0.55))
                    x2 = c[0] + (b[0] - c[0]) * f
                    y2 = c[1] + (b[1] - c[1]) * f - k * 26 * S
                    d.polygon([(x2 - 6 * S, y2 + 3 * S), (x2 + 6 * S, y2 - 3 * S), (x2 + 6 * S, y2 - 15 * S), (x2 - 6 * S, y2 - 9 * S)], fill=shade(top_c, 0.66))
            if (i, j) == hi:
                cx, cy = iso(i + 0.5, j + 0.5, h + 120 * S)
                pr = 44 * S
                d.polygon([(cx - pr * 0.8, cy + pr * 0.5), (cx + pr * 0.8, cy + pr * 0.5), (cx, cy + pr * 2.2)], fill=p["ink"])
                d.ellipse([cx - pr, cy - pr, cx + pr, cy + pr], fill=p["ink"])
                d.ellipse([cx - pr * 0.42, cy - pr * 0.42, cx + pr * 0.42, cy + pr * 0.42], fill=p["light"])
    return finish(img, W, H)


# ───────────────────────── 4. aerial land plots ─────────────────────────

def style_aerial_land(p, rng, W=1600, H=900):
    big = 2400
    img = Image.new("RGB", (big * S, big * S), (110, 140, 80))
    d = ImageDraw.Draw(img)
    greens = [(118, 150, 82), (148, 170, 92), (96, 128, 70), (190, 176, 104), (170, 150, 92), (132, 160, 100), (204, 190, 128)]
    greens = [mix(g, p["bg"], 0.18) for g in greens]
    cell = 220 * S
    plots = []
    for gy in range(0, big * S, cell):
        for gx in range(0, big * S, cell):
            j = lambda: rng.uniform(-28, 28) * S
            poly = [(gx + j(), gy + j()), (gx + cell + j(), gy + j()), (gx + cell + j(), gy + cell + j()), (gx + j(), gy + cell + j())]
            col = rng.choice(greens)
            d.polygon(poly, fill=col, outline=mix(col, (60, 70, 40), 0.35))
            if rng.random() < 0.5:
                horiz = rng.random() < 0.5
                for k in range(1, 9):
                    if horiz:
                        y = gy + cell * k / 9
                        d.line([(gx + 10 * S, y), (gx + cell - 10 * S, y)], fill=shade(col, 0.9), width=3 * S)
                    else:
                        x = gx + cell * k / 9
                        d.line([(x, gy + 10 * S), (x, gy + cell - 10 * S)], fill=shade(col, 0.9), width=3 * S)
            plots.append(poly)
    # river
    pts = []
    x0 = rng.uniform(0.2, 0.4) * big * S
    for k in range(60):
        y = k * big * S / 59
        pts.append((x0 + math.sin(k / 6.0) * 160 * S + k * 6 * S, y))
    d.line(pts, fill=mix(p["c"], (80, 140, 190), 0.6), width=46 * S, joint="curve")
    # road
    rp = []
    y0 = rng.uniform(0.45, 0.6) * big * S
    for k in range(60):
        x = k * big * S / 59
        rp.append((x, y0 + math.sin(k / 8.0) * 120 * S))
    d.line(rp, fill=(220, 214, 196), width=34 * S, joint="curve")
    d.line(rp, fill=(150, 146, 136), width=4 * S, joint="curve")
    # tree clusters
    for _ in range(140):
        x, y = rng.uniform(0, big * S), rng.uniform(0, big * S)
        r = rng.uniform(14, 30) * S
        d.ellipse([x - r, y - r, x + r, y + r], fill=(58, 92, 52))
        d.ellipse([x - r * 0.6, y - r * 0.8, x + r * 0.3, y - r * 0.1], fill=(82, 120, 66))
    # highlighted plot
    mid = big * S / 2
    hp = min(plots, key=lambda q: (sum(v[0] for v in q) / 4 - mid - rng.uniform(-1, 1) * cell) ** 2 + (sum(v[1] for v in q) / 4 - mid) ** 2)
    over = Image.new("RGBA", img.size, (0, 0, 0, 0))
    od = ImageDraw.Draw(over)
    od.polygon(hp, fill=RED + (70,))
    for a, b in zip(hp, hp[1:] + hp[:1]):
        n = 10
        for k in range(n):
            if k % 2 == 0:
                p1 = (a[0] + (b[0] - a[0]) * k / n, a[1] + (b[1] - a[1]) * k / n)
                p2 = (a[0] + (b[0] - a[0]) * (k + 1) / n, a[1] + (b[1] - a[1]) * (k + 1) / n)
                od.line([p1, p2], fill=RED + (255,), width=10 * S)
    for q in hp:
        od.ellipse([q[0] - 14 * S, q[1] - 14 * S, q[0] + 14 * S, q[1] + 14 * S], fill=(255, 255, 255, 255), outline=RED + (255,), width=5 * S)
    img.paste(over, (0, 0), over)
    cx = sum(q[0] for q in hp) / 4
    cy = sum(q[1] for q in hp) / 4
    img = img.rotate(rng.uniform(-14, 14), resample=Image.BICUBIC, center=(cx, cy), fillcolor=greens[0])
    left, top = int(cx - W * S * 0.55), int(cy - H * S * 0.5)
    img = img.crop((left, top, left + W * S, top + H * S))
    d = ImageDraw.Draw(img)
    # pin above highlighted plot
    px, py = W * S * 0.55, H * S * 0.5 - 70 * S
    pr = 52 * S
    sh = Image.new("RGBA", img.size, (0, 0, 0, 0))
    ImageDraw.Draw(sh).ellipse([px - 40 * S, py + 120 * S, px + 40 * S, py + 140 * S], fill=(0, 0, 0, 90))
    img.paste(sh, (0, 0), sh)
    d.polygon([(px - pr * 0.82, py + pr * 0.5), (px + pr * 0.82, py + pr * 0.5), (px, py + pr * 2.5)], fill=p["ink"])
    d.ellipse([px - pr, py - pr, px + pr, py + pr], fill=p["ink"])
    d.ellipse([px - pr * 0.42, py - pr * 0.42, px + pr * 0.42, py + pr * 0.42], fill=(255, 255, 255))
    return finish(img, W, H)


# ───────────────────────── 5. market chart ─────────────────────────

def style_chart(p, rng, W=1600, H=900):
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    vgrad(d, [0, 0, W * S, H * S], p["bg"], p["bg2"])
    grid = mix(p["bg"], p["light"] if sum(p["bg"]) < 400 else p["ink"], 0.1)
    for y in range(120, H - 60, 90):
        d.line([(80 * S, y * S), ((W - 80) * S, y * S)], fill=grid, width=2 * S)
    # skyline silhouette at the bottom
    x = 0
    sil = mix(p["bg2"], p["ink"], 0.35)
    while x < W:
        w = rng.randint(30, 80)
        h = rng.randint(40, 160)
        d.rectangle([x * S, (H - h) * S, (x + w) * S, H * S], fill=sil)
        if rng.random() < 0.15:
            cx = x + w / 2
            r = w * 0.5
            d.pieslice([(cx - r) * S, (H - h - r) * S, (cx + r) * S, (H - h + r) * S], 180, 360, fill=sil)
            d.rectangle([(cx - 3) * S, (H - h - r - 40) * S, (cx + 3) * S, (H - h - r) * S], fill=sil)
        x += w + rng.randint(0, 6)
    # bars
    n = 8
    bx0, bx1, base = 180, 1060, 760
    bw = (bx1 - bx0) / n * 0.62
    vals = sorted(rng.uniform(0.25, 1.0) for _ in range(n))
    vals = [v * rng.uniform(0.92, 1.0) for v in vals]
    pts = []
    for i, v in enumerate(vals):
        x = bx0 + i * (bx1 - bx0) / n
        h = v * 520
        col = p["a"] if i < n - 1 else RED
        rrect(d, [x * S, (base - h) * S, (x + bw) * S, base * S], 10 * S, fill=col)
        pts.append(((x + bw / 2) * S, (base - h - 60) * S))
    d.line(pts, fill=p["light"] if sum(p["bg"]) < 400 else p["ink"], width=6 * S, joint="curve")
    for q in pts:
        d.ellipse([q[0] - 12 * S, q[1] - 12 * S, q[0] + 12 * S, q[1] + 12 * S], fill=p["light"], outline=p["ink"], width=4 * S)
    ax, ay = pts[-1]
    d.polygon([(ax + 30 * S, ay - 40 * S), (ax + 80 * S, ay - 70 * S), (ax + 70 * S, ay - 12 * S)], fill=RED)
    # coins
    cx0 = 1300
    for stack in range(3):
        cx = cx0 + (stack - 1) * 150
        count = rng.randint(4, 9) + stack * 2
        for k in range(count):
            cy = 760 - k * 26
            d.ellipse([(cx - 62) * S, (cy - 20) * S, (cx + 62) * S, (cy + 20) * S], fill=shade((222, 180, 90), 0.8))
            d.ellipse([(cx - 62) * S, (cy - 30) * S, (cx + 62) * S, (cy + 10) * S], fill=(232, 192, 104))
            d.ellipse([(cx - 44) * S, (cy - 24) * S, (cx + 44) * S, (cy + 4) * S], outline=(250, 220, 150), width=3 * S)
    return finish(img, W, H)


# ───────────────────────── 6. room with a view ─────────────────────────

def style_window(p, rng, W=1600, H=900, view=None):
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    wall = mix(p["bg"], p["light"], 0.15)
    d.rectangle([0, 0, W * S, H * S], fill=wall)
    floor_y = 700
    vgrad(d, [0, floor_y * S, W * S, H * S], mix(p["a"], p["ink"], 0.35), mix(p["a"], p["ink"], 0.55))
    # window with view
    wx0, wy0, wx1, wy1 = 330, 70, 1270, 610
    if view is not None:
        v = view.resize(((wx1 - wx0) * S, (wy1 - wy0) * S), Image.LANCZOS)
        img.paste(v, (wx0 * S, wy0 * S))
    frame = mix(p["light"], p["ink"], 0.08)
    d.rectangle([wx0 * S, wy0 * S, wx1 * S, wy1 * S], outline=frame, width=22 * S)
    for f in (1 / 3, 2 / 3):
        x = wx0 + (wx1 - wx0) * f
        d.rectangle([(x - 7) * S, wy0 * S, (x + 7) * S, wy1 * S], fill=frame)
    d.rectangle([(wx0 - 30) * S, wy1 * S, (wx1 + 30) * S, (wy1 + 24) * S], fill=shade(frame, 0.9))
    # curtains
    cur = mix(p["c"], p["bg"], 0.2)
    for side in (0, 1):
        x0 = (wx0 - 170) if side == 0 else (wx1 + 20)
        d.rectangle([x0 * S, 40 * S, (x0 + 150) * S, (floor_y + 20) * S], fill=cur)
        for k in range(4):
            xx = x0 + 18 + k * 36
            d.line([(xx * S, 40 * S), (xx * S, (floor_y + 20) * S)], fill=shade(cur, 0.85), width=5 * S)
    d.rectangle([(wx0 - 200) * S, 30 * S, (wx1 + 200) * S, 44 * S], fill=shade(p["ink"], 1.4))
    # rug
    d.ellipse([300 * S, 780 * S, 1300 * S, 880 * S], fill=mix(p["b"], p["light"], 0.3))
    # sofa
    sofa = p["b"] if p["b"] != wall else p["c"]
    rrect(d, [420 * S, 560 * S, 1180 * S, 700 * S], 40 * S, fill=shade(sofa, 0.85))
    rrect(d, [380 * S, 640 * S, 1220 * S, 800 * S], 40 * S, fill=sofa)
    rrect(d, [360 * S, 600 * S, 460 * S, 800 * S], 36 * S, fill=shade(sofa, 0.92))
    rrect(d, [1140 * S, 600 * S, 1240 * S, 800 * S], 36 * S, fill=shade(sofa, 0.92))
    for k, col in enumerate((RED, p["a"], mix(p["light"], p["a"], 0.4))):
        x = 500 + k * 200
        rrect(d, [x * S, 570 * S, (x + 150) * S, 670 * S], 26 * S, fill=col)
    d.rectangle([420 * S, 800 * S, 440 * S, 830 * S], fill=p["ink"])
    d.rectangle([1160 * S, 800 * S, 1180 * S, 830 * S], fill=p["ink"])
    # plant
    px = 1400
    rrect(d, [(px - 50) * S, 700 * S, (px + 50) * S, 820 * S], 14 * S, fill=mix(p["a"], p["ink"], 0.2))
    for k in range(9):
        ang = -math.pi / 2 + (k - 4) * 0.28
        lx, ly = px + math.cos(ang) * 150, 700 + math.sin(ang) * 210
        d.line([(px * S, 700 * S), (lx * S, ly * S)], fill=(52, 100, 60), width=5 * S)
        d.ellipse([(lx - 28) * S, (ly - 48) * S, (lx + 28) * S, (ly + 48) * S], fill=(64 + k * 4, 122, 72))
    # floor lamp
    lx = 190
    d.line([(lx * S, 220 * S), (lx * S, 820 * S)], fill=p["ink"], width=8 * S)
    d.ellipse([(lx - 60) * S, 810 * S, (lx + 60) * S, 840 * S], fill=p["ink"])
    d.polygon([((lx - 80) * S, 260 * S), ((lx + 80) * S, 260 * S), ((lx + 50) * S, 160 * S), ((lx - 50) * S, 160 * S)], fill=p["a"])
    return finish(img, W, H)


# ───────────────────────── 7. coast ─────────────────────────

def style_coast(p, rng, W=1600, H=900):
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    hz = 470
    sky_top = mix(p["bg2"], (120, 180, 230), 0.5)
    vgrad(d, [0, 0, W * S, hz * S], sky_top, mix(p["light"], (250, 220, 180), 0.4))
    sx, sr = rng.uniform(0.2, 0.8) * W, 70
    d.ellipse([(sx - sr) * S, 120 * S, (sx + sr) * S, (120 + 2 * sr) * S], fill=(255, 236, 190))
    # mountains
    for layer, (col, amp, base) in enumerate([(mix((120, 140, 170), p["bg2"], 0.3), 210, hz - 20), (mix((80, 110, 110), p["b"], 0.3), 140, hz)]):
        pts = [(0, hz * S)]
        ph = rng.uniform(0, 6)
        for x in range(0, W + 20, 20):
            y = base - amp * (0.5 + 0.5 * math.sin(x / (230 + layer * 60) + ph)) * (0.7 + 0.3 * math.sin(x / 90 + ph))
            pts.append((x * S, y * S))
        pts.append((W * S, hz * S))
        d.polygon(pts, fill=col)
    # sea
    vgrad(d, [0, hz * S, W * S, H * S], mix((40, 140, 170), p["c"], 0.25), mix((10, 70, 110), p["ink"], 0.2))
    for k in range(40):
        y = hz + 10 + k * 11
        x = rng.uniform(0, W)
        d.line([(x * S, y * S), ((x + rng.uniform(40, 160)) * S, y * S)], fill=(200, 230, 240), width=2 * S)
    # hillside town (right) and beach
    beach = [(W * 0.52 * S, H * S), (W * 0.62 * S, (hz + 120) * S), (W * S, (hz + 40) * S), (W * S, H * S)]
    d.polygon(beach, fill=(236, 214, 170))
    hill = [(W * 0.6 * S, (hz + 130) * S), (W * 0.72 * S, (hz - 80) * S), (W * S, (hz - 160) * S), (W * S, (hz + 60) * S)]
    d.polygon(hill, fill=mix((96, 130, 80), p["b"], 0.2))
    for _ in range(60):
        x = rng.uniform(0.66, 0.99) * W
        top = hz - 150 + (W - x) * 0.6 + rng.uniform(-20, 40)
        w, h = rng.uniform(26, 50), rng.uniform(22, 40)
        col = rng.choice([(250, 248, 240), (246, 236, 220), mix(p["a"], (255, 255, 255), 0.6)])
        d.rectangle([x * S, top * S, (x + w) * S, (top + h) * S], fill=col)
        d.rectangle([x * S, (top - 5) * S, (x + w) * S, top * S], fill=(190, 90, 60))
        for k in range(2):
            d.rectangle([(x + 6 + k * w / 2) * S, (top + 9) * S, (x + 12 + k * w / 2) * S, (top + 18) * S], fill=(60, 90, 120))
    # palms
    def palm(x, y, h, lean):
        pts = [((x + lean * (t ** 2) * h * 0.3) * S, (y - t * h) * S) for t in [k / 12 for k in range(13)]]
        d.line(pts, fill=(110, 80, 50), width=14 * S, joint="curve")
        tx, ty = pts[-1]
        for k in range(8):
            ang = -math.pi + k * math.pi / 7
            ex, ey = tx + math.cos(ang) * 120 * S, ty + math.sin(ang) * 60 * S + 40 * S
            mx, my = tx + math.cos(ang) * 60 * S, ty - 30 * S
            d.line([(tx, ty), (mx, my), (ex, ey)], fill=(46, 120, 70), width=16 * S, joint="curve")
    palm(1160, 870, 330, 1)
    palm(1420, 890, 270, 1)
    # sailboats
    for _ in range(3):
        bx, by = rng.uniform(100, 900), rng.uniform(hz + 60, H - 120)
        s = 0.6 + (by - hz) / 400
        d.polygon([((bx - 40 * s) * S, by * S), ((bx + 40 * s) * S, by * S), ((bx + 28 * s) * S, (by + 14 * s) * S), ((bx - 28 * s) * S, (by + 14 * s) * S)], fill=(250, 250, 250))
        d.polygon([(bx * S, (by - 90 * s) * S), (bx * S, (by - 4) * S), ((bx + 46 * s) * S, (by - 4) * S)], fill=(255, 255, 255))
        d.polygon([((bx - 3) * S, (by - 80 * s) * S), ((bx - 3) * S, (by - 4) * S), ((bx - 34 * s) * S, (by - 4) * S)], fill=RED)
    return finish(img, W, H)


# ───────────────────────── 8. keys & door ─────────────────────────

def style_keys(p, rng, W=1600, H=900):
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    # tiled house icons
    ic = mix(p["bg"], p["light"] if sum(p["bg"]) < 400 else p["ink"], 0.07)
    for gy in range(0, H + 120, 120):
        for gx in range((gy // 120 % 2) * 60, W + 120, 120):
            x, y, s = gx * S, gy * S, 22 * S
            d.polygon([(x - s, y), (x, y - s * 0.9), (x + s, y), (x + s * 0.8, y), (x + s * 0.8, y + s), (x - s * 0.8, y + s), (x - s * 0.8, y)], fill=ic)
    base = img.convert("RGBA")
    # door
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    ld = ImageDraw.Draw(lay)
    dx0 = 980 if rng.random() < 0.5 else 300
    door = rng.choice([p["c"], p["b"], (24, 70, 92), (120, 40, 40)])
    ld.rectangle([(dx0 - 30) * S, 90 * S, (dx0 + 350) * S, 900 * S], fill=mix(p["light"], p["ink"], 0.08))
    rrect(ld, [dx0 * S, 120 * S, (dx0 + 320) * S, 900 * S], 8 * S, fill=door)
    for (y0, y1) in ((170, 470), (520, 840)):
        rrect(ld, [(dx0 + 40) * S, y0 * S, (dx0 + 280) * S, y1 * S], 6 * S, outline=shade(door, 0.75), width=8 * S)
    ld.ellipse([(dx0 + 260) * S, 500 * S, (dx0 + 290) * S, 530 * S], fill=(222, 184, 104))
    ld.rectangle([(dx0 + 120) * S, 40 * S, (dx0 + 200) * S, 82 * S], fill=RED)
    soft_shadow(base, lay, (14, 10), 18, 90)
    # big key with tag
    lay = Image.new("RGBA", (900 * S, 420 * S), (0, 0, 0, 0))
    kd = ImageDraw.Draw(lay)
    gold = (226, 186, 100)
    kd.ellipse([40 * S, 110 * S, 240 * S, 310 * S], fill=gold)
    kd.ellipse([105 * S, 175 * S, 175 * S, 245 * S], fill=(0, 0, 0, 0))
    kd.rectangle([220 * S, 190 * S, 760 * S, 230 * S], fill=gold)
    for x, h in ((560, 60), (620, 44), (680, 70)):
        kd.rectangle([x * S, 230 * S, (x + 36) * S, (230 + h) * S], fill=gold)
    kd.line([(140 * S, 120 * S), (140 * S, 30 * S)], fill=(190, 190, 196), width=8 * S)
    tag = [(60 * S, 70 * S), (140 * S, 0), (220 * S, 70 * S), (220 * S, 160 * S), (60 * S, 160 * S)]
    lay2 = Image.new("RGBA", lay.size, (0, 0, 0, 0))
    td = ImageDraw.Draw(lay2)
    td.polygon([(q[0] + 80 * S, q[1] + 230 * S) for q in tag], fill=RED)
    td.rectangle([195 * S, 330 * S, 245 * S, 390 * S], fill=shade(RED, 0.7))
    td.line([(140 * S, 300 * S), (220 * S, 230 * S)], fill=(190, 190, 196), width=6 * S)
    lay.paste(lay2, (0, 0), lay2)
    lay = lay.rotate(rng.uniform(-20, -6), resample=Image.BICUBIC, expand=True)
    full = Image.new("RGBA", base.size, (0, 0, 0, 0))
    kx = 120 if dx0 > 600 else 760
    full.paste(lay, (kx * S, int(200 * S)), lay)
    soft_shadow(base, full, (20, 30), 24, 120)
    return finish(base.convert("RGB"), W, H)


# ───────────────────────── 9. route: from abroad to an Istanbul home ─────────────────────────

def style_route(p, rng, W=1600, H=900):
    """Dotted map, a dashed flight arc from a home-country pin to an Istanbul home card (country guides)."""
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    vgrad(d, [0, 0, W * S, H * S], p["bg"], p["bg2"])
    dark = sum(p["bg"]) < 400
    ink_soft = p["light"] if dark else p["ink"]
    # dotted "land masses": dots are denser and stronger inside a few random blobs
    blobs = [(rng.uniform(0.05, 0.95) * W, rng.uniform(0.1, 0.9) * H, rng.uniform(150, 340), rng.uniform(90, 220)) for _ in range(7)]
    step = 26
    for y in range(step, H, step):
        for x in range(step + (y // step % 2) * (step // 2), W, step):
            inside = any(((x - bx) / bw) ** 2 + ((y - by) / bh) ** 2 < 1 for bx, by, bw, bh in blobs)
            r = 4.2 if inside else 2.2
            col = mix(p["bg"], ink_soft, 0.22 if inside else 0.07)
            d.ellipse([(x - r) * S, (y - r) * S, (x + r) * S, (y + r) * S], fill=col)
    base = img.convert("RGBA")
    flip = rng.random() < 0.5
    dest = (430, 380) if not flip else (1170, 380)
    orig = (1260, 690) if not flip else (340, 690)
    # dashed arc (quadratic bezier) from origin to destination
    ctrl = ((dest[0] + orig[0]) / 2, min(dest[1], orig[1]) - 330)
    pts = []
    for k in range(0, 101):
        t = k / 100
        x = (1 - t) ** 2 * orig[0] + 2 * (1 - t) * t * ctrl[0] + t ** 2 * dest[0]
        y = (1 - t) ** 2 * orig[1] + 2 * (1 - t) * t * ctrl[1] + t ** 2 * dest[1]
        pts.append((x, y))
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    ld = ImageDraw.Draw(lay)
    arc_col = p["light"] if dark else p["ink"]
    for k in range(4, 92, 4):
        a, b = pts[k], pts[k + 2]
        ld.line([(a[0] * S, a[1] * S), (b[0] * S, b[1] * S)], fill=arc_col + (230,), width=7 * S)
    base.alpha_composite(lay)
    # plane on the arc, pointing along the tangent
    t_idx = 55
    (x1, y1), (x2, y2) = pts[t_idx - 1], pts[t_idx + 1]
    ang = math.degrees(math.atan2(-(y2 - y1), x2 - x1))
    pl = Image.new("RGBA", (260 * S, 260 * S), (0, 0, 0, 0))
    pd = ImageDraw.Draw(pl)
    c = 130 * S
    body = p["light"] if not dark else p["a"]
    if sum(body) > 690 and not dark:
        body = p["c"]
    pd.rounded_rectangle([c - 100 * S, c - 14 * S, c + 100 * S, c + 14 * S], radius=14 * S, fill=body)
    pd.polygon([(c + 100 * S, c - 14 * S), (c + 128 * S, c), (c + 100 * S, c + 14 * S)], fill=body)
    pd.polygon([(c + 10 * S, c - 12 * S), (c - 40 * S, c - 100 * S), (c - 60 * S, c - 100 * S), (c - 30 * S, c - 12 * S)], fill=body)
    pd.polygon([(c + 10 * S, c + 12 * S), (c - 40 * S, c + 100 * S), (c - 60 * S, c + 100 * S), (c - 30 * S, c + 12 * S)], fill=body)
    pd.polygon([(c - 80 * S, c - 10 * S), (c - 104 * S, c - 46 * S), (c - 116 * S, c - 46 * S), (c - 100 * S, c - 8 * S)], fill=body)
    pd.polygon([(c - 80 * S, c + 10 * S), (c - 104 * S, c + 46 * S), (c - 116 * S, c + 46 * S), (c - 100 * S, c + 8 * S)], fill=body)
    pd.rectangle([c + 70 * S, c - 6 * S, c + 92 * S, c + 6 * S], fill=RED)
    pl = pl.rotate(ang, resample=Image.BICUBIC, expand=True)
    full = Image.new("RGBA", base.size, (0, 0, 0, 0))
    px, py = pts[t_idx]
    full.paste(pl, (int(px * S - pl.width / 2), int(py * S - pl.height / 2)), pl)
    soft_shadow(base, full, (10, 16), 12, 70)
    # origin pin (ring) with a small suitcase
    d2 = ImageDraw.Draw(base)
    ox, oy = orig
    for r, col in ((46, mix(p["bg"], arc_col, 0.25)), (30, p["a"]), (12, p["light"])):
        d2.ellipse([(ox - r) * S, (oy - r) * S, (ox + r) * S, (oy + r) * S], fill=col)
    sx = ox + (80 if not flip else -200)
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    sd = ImageDraw.Draw(lay)
    case_col = rng.choice([p["c"], p["b"], (128, 18, 34), (24, 70, 92)])
    rrect(sd, [sx * S, (oy - 40) * S, (sx + 120) * S, (oy + 70) * S], 14 * S, fill=case_col)
    rrect(sd, [(sx + 36) * S, (oy - 64) * S, (sx + 84) * S, (oy - 36) * S], 10 * S, outline=shade(case_col, 0.7), width=8 * S)
    for k in (30, 90):
        sd.rectangle([(sx + k - 4) * S, (oy - 40) * S, (sx + k + 4) * S, (oy + 70) * S], fill=shade(case_col, 0.75))
    soft_shadow(base, lay, (10, 14), 14, 80)
    # destination: home card with an Istanbul silhouette and a red pin
    cw, ch = 420, 330
    cx0 = dest[0] - cw / 2
    cy0 = dest[1] + 40
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    cd = ImageDraw.Draw(lay)
    rrect(cd, [cx0 * S, cy0 * S, (cx0 + cw) * S, (cy0 + ch) * S], 30 * S, fill=p["light"])
    sky = mix(p["light"], p["b"], 0.35)
    rrect(cd, [(cx0 + 24) * S, (cy0 + 24) * S, (cx0 + cw - 24) * S, (cy0 + ch - 90) * S], 18 * S, fill=sky)
    sil = mix(p["c"], p["ink"], 0.35)
    gy = cy0 + ch - 90
    # dome and minarets
    mx = cx0 + cw * 0.36
    cd.pieslice([(mx - 70) * S, (gy - 120) * S, (mx + 70) * S, (gy + 20) * S], 180, 360, fill=sil)
    cd.rectangle([(mx - 80) * S, (gy - 50) * S, (mx + 80) * S, gy * S], fill=sil)
    for k in (-110, 110):
        cd.rectangle([(mx + k - 6) * S, (gy - 150) * S, (mx + k + 6) * S, gy * S], fill=sil)
        cd.polygon([((mx + k - 8) * S, (gy - 150) * S), ((mx + k + 8) * S, (gy - 150) * S), ((mx + k) * S, (gy - 180) * S)], fill=sil)
    # house
    hx = cx0 + cw * 0.74
    hcol = p["a"]
    cd.rectangle([(hx - 56) * S, (gy - 80) * S, (hx + 56) * S, gy * S], fill=hcol)
    cd.polygon([((hx - 72) * S, (gy - 78) * S), (hx * S, (gy - 140) * S), ((hx + 72) * S, (gy - 78) * S)], fill=RED)
    cd.rectangle([(hx - 14) * S, (gy - 44) * S, (hx + 14) * S, gy * S], fill=shade(hcol, 0.6))
    for k in (-36, 36):
        cd.rectangle([(hx + k - 10) * S, (gy - 66) * S, (hx + k + 10) * S, (gy - 48) * S], fill=p["light"])
    # text bars
    for i, wf in enumerate((0.62, 0.4)):
        yy = cy0 + ch - 70 + i * 30
        rrect(cd, [(cx0 + 30) * S, yy * S, (cx0 + 30 + (cw - 60) * wf) * S, (yy + 14) * S], 7 * S, fill=mix(p["light"], p["ink"], 0.18 + 0.1 * i))
    soft_shadow(base, lay, (16, 22), 20, 100)
    # red map pin above the card
    d3 = ImageDraw.Draw(base)
    px, py, pr = dest[0], dest[1] - 30, 40
    d3.polygon([((px - pr * 0.82) * S, (py + pr * 0.45) * S), ((px + pr * 0.82) * S, (py + pr * 0.45) * S), (px * S, (py + pr * 2.1) * S)], fill=RED)
    d3.ellipse([(px - pr) * S, (py - pr) * S, (px + pr) * S, (py + pr) * S], fill=RED)
    d3.ellipse([(px - pr * 0.4) * S, (py - pr * 0.4) * S, (px + pr * 0.4) * S, (py + pr * 0.4) * S], fill=p["light"])
    return finish(base.convert("RGB"), W, H)


# ───────────────────────── 10. farmland & vineyard house ─────────────────────────

def style_farmland(p, rng, W=1600, H=900):
    """Rural scene: crop rows in perspective, a vineyard with posts, a small vineyard house and a survey stake."""
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    hz = 430
    vgrad(d, [0, 0, W * S, hz * S], mix(p["bg2"], (140, 186, 226), 0.55), mix(p["light"], (250, 226, 190), 0.45))
    sx, sr = rng.uniform(0.15, 0.4) * W, 64
    d.ellipse([(sx - sr) * S, 110 * S, (sx + sr) * S, (110 + 2 * sr) * S], fill=(255, 238, 196))
    # distant hills
    for layer, (col, amp, base) in enumerate([(mix((128, 150, 170), p["bg2"], 0.35), 120, hz - 8),
                                              (mix((96, 134, 92), p["b"], 0.35), 70, hz + 4)]):
        pts = [(0, (hz + 10) * S)]
        ph = rng.uniform(0, 6)
        for x in range(0, W + 20, 20):
            y = base - amp * (0.55 + 0.45 * math.sin(x / (260 + layer * 90) + ph)) * (0.75 + 0.25 * math.sin(x / 110 + ph))
            pts.append((x * S, y * S))
        pts.append((W * S, (hz + 10) * S))
        d.polygon(pts, fill=col)
    # ground
    vgrad(d, [0, hz * S, W * S, H * S], mix((150, 172, 96), p["b"], 0.2), mix((96, 126, 64), p["ink"], 0.12))
    # crop rows in perspective (left parcel: wheat / green stripes)
    vx, vy = W * 0.36, hz - 260
    cols = [mix((214, 186, 104), p["a"], 0.3), mix((176, 160, 86), p["a"], 0.15), mix((132, 164, 84), p["b"], 0.2), mix((112, 146, 74), p["b"], 0.2)]
    n = 34
    xs = [-900 + k * (W * 0.78 + 900) / n for k in range(n + 1)]
    def at_h(xb, y):
        return vx + (xb - vx) * (y - vy) / (H - vy)
    for k in range(n):
        xa, xb = xs[k], xs[k + 1]
        col = cols[(k // 2) % 2] if k % 2 == 0 else shade(cols[(k // 2) % 2], 0.9)
        poly = [(at_h(xa, hz + 6) * S, (hz + 6) * S), (at_h(xb, hz + 6) * S, (hz + 6) * S), (xb * S, H * S), (xa * S, H * S)]
        d.polygon(poly, fill=col)
    # right parcel: vineyard rows (posts + leaves), drawn back to front
    gx0 = W * 0.62
    for r in range(9):
        t = r / 8
        y = hz + 30 + (t ** 1.6) * (H - hz - 40)
        sc = 0.35 + 0.95 * (t ** 1.4)
        x_start = gx0 - 260 * (t ** 1.2)
        step = 38 * sc + 6
        d.line([(x_start * S, (y - 22 * sc) * S), (W * S, (y - 22 * sc) * S)], fill=(90, 80, 70), width=max(1, int(2 * sc)) * S)
        x = x_start
        while x < W + 40:
            d.line([(x * S, y * S), (x * S, (y - 34 * sc) * S)], fill=(110, 86, 62), width=max(2, int(4 * sc)) * S)
            for j in range(3):
                ox = x + rng.uniform(-10, 24) * sc
                oy = y - 28 * sc + rng.uniform(-10, 6) * sc
                rr = rng.uniform(8, 13) * sc
                d.ellipse([(ox - rr) * S, (oy - rr) * S, (ox + rr) * S, (oy + rr) * S],
                          fill=rng.choice([(70, 118, 58), (88, 136, 66), mix((70, 118, 58), p["b"], 0.3)]))
            x += step
    # fence along the field edge
    fy = hz + 92
    for x in range(-10, int(W * 0.58), 46):
        d.line([(x * S, fy * S), (x * S, (fy - 34) * S)], fill=(124, 96, 70), width=5 * S)
    for off in (10, 24):
        d.line([(0, (fy - off) * S), (W * 0.58 * S, (fy - off) * S)], fill=(150, 118, 86), width=3 * S)
    # vineyard house
    hx, hy, hw, hh = 1120, hz + 118, 230, 118
    layer = Image.new("RGBA", img.size, (0, 0, 0, 0))
    ld = ImageDraw.Draw(layer)
    wall = mix((246, 236, 216), p["light"], 0.3)
    ld.rectangle([hx * S, (hy - hh) * S, (hx + hw) * S, hy * S], fill=wall + (255,))
    ld.polygon([((hx + hw) * S, (hy - hh) * S), ((hx + hw + 70) * S, (hy - hh - 12) * S), ((hx + hw + 70) * S, (hy - 12) * S), ((hx + hw) * S, hy * S)], fill=shade(wall, 0.82) + (255,))
    roof = mix(RED, (150, 40, 30), 0.35)
    ld.polygon([((hx + hw / 2) * S, (hy - hh - 86) * S), ((hx + hw / 2 + 70) * S, (hy - hh - 98) * S), ((hx + hw + 92) * S, (hy - hh - 12) * S), ((hx + hw + 22) * S, (hy - hh) * S)], fill=shade(roof, 0.78) + (255,))
    ld.polygon([((hx - 22) * S, (hy - hh) * S), ((hx + hw / 2) * S, (hy - hh - 86) * S), ((hx + hw + 22) * S, (hy - hh) * S)], fill=roof + (255,))
    ld.rectangle([(hx + 92) * S, (hy - 70) * S, (hx + 138) * S, hy * S], fill=mix((110, 80, 60), p["ink"], 0.2) + (255,))
    for wx in (hx + 26, hx + 166):
        ld.rectangle([wx * S, (hy - 84) * S, (wx + 40) * S, (hy - 46) * S], fill=mix((90, 130, 160), p["glass"], 0.4) + (255,))
        ld.line([((wx + 20) * S, (hy - 84) * S), ((wx + 20) * S, (hy - 46) * S)], fill=wall + (255,), width=3 * S)
    soft_shadow(img, layer, offset=(14, 10), blur=14, alpha=90)
    d = ImageDraw.Draw(img)
    # trees
    for tx, ty, tr in ((1040, hz + 112, 46), (1420, hz + 100, 38), (220, hz + 40, 30)):
        d.rectangle([(tx - 6) * S, (ty - 10) * S, (tx + 6) * S, (ty + 30) * S], fill=(96, 72, 52))
        d.ellipse([(tx - tr) * S, (ty - 2 * tr - 6) * S, (tx + tr) * S, (ty - 6) * S], fill=(62, 104, 56))
        d.ellipse([(tx - tr * 0.7) * S, (ty - 2 * tr) * S, (tx + tr * 0.2) * S, (ty - tr * 0.8) * S], fill=(84, 128, 66))
    # survey stake with red flag in the foreground
    kx, ky = 880, 820
    d.line([(kx * S, ky * S), (kx * S, (ky - 190) * S)], fill=(238, 232, 220), width=10 * S)
    for k in range(4):
        d.line([(kx * S, (ky - 40 - k * 40) * S), (kx * S, (ky - 60 - k * 40) * S)], fill=RED, width=10 * S)
    d.polygon([(kx * S, (ky - 190) * S), ((kx + 96) * S, (ky - 164) * S), (kx * S, (ky - 136) * S)], fill=RED)
    d.ellipse([(kx - 34) * S, (ky - 6) * S, (kx + 34) * S, (ky + 8) * S], fill=shade(mix((150, 172, 96), p["b"], 0.2), 0.7))
    return finish(img, W, H)


# ───────────────────────── 11. construction site (urban transformation) ─────────────────────────

def style_construction(p, rng, W=1600, H=900):
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    vgrad(d, [0, 0, W * S, H * S], p["bg2"], p["bg"])
    deco_circles(d, W, H, p, rng, 3)
    sx, sy, sr = rng.uniform(0.08, 0.22) * W * S, rng.uniform(0.14, 0.26) * H * S, 64 * S
    d.ellipse([sx - sr, sy - sr, sx + sr, sy + sr], fill=mix(p["a"], p["light"], 0.45))
    ground_y = (H - 96) * S
    # distant city silhouette
    far = mix(p["bg2"], p["ink"], 0.18)
    x = -20 * S
    while x < W * S:
        w = rng.uniform(70, 150) * S
        h = rng.uniform(120, 300) * S
        d.rectangle([x, ground_y - h, x + w, ground_y], fill=far)
        x += w + rng.uniform(6, 30) * S

    # old building on the left (the one being replaced): low, weathered, cracked
    old = mix(mix(p["b"], (150, 140, 128), 0.5), p["bg2"], 0.15)
    ox0, ox1, otop = 70 * S, 470 * S, 430 * S
    d.rectangle([ox0, otop, ox1, ground_y], fill=old)
    d.rectangle([ox0 - 12 * S, otop - 18 * S, ox1 + 12 * S, otop], fill=shade(old, 0.8))
    fh = 88 * S
    y = otop + 30 * S
    while y + fh * 0.55 < ground_y - 20 * S:
        for c in range(4):
            wx = ox0 + 34 * S + c * 92 * S
            d.rectangle([wx, y, wx + 52 * S, y + fh * 0.55], fill=shade(p["glass"], 0.85))
            d.rectangle([wx - 6 * S, y + fh * 0.55, wx + 58 * S, y + fh * 0.55 + 8 * S], fill=shade(old, 0.75))
        y += fh
    # cracks
    for cx0, cy0 in ((150, 470), (390, 560), (260, 700)):
        pts = [(cx0 * S, cy0 * S)]
        for _ in range(5):
            px, py = pts[-1]
            pts.append((px + rng.uniform(-22, 22) * S, py + rng.uniform(18, 34) * S))
        d.line(pts, fill=shade(p["ink"], 1.2), width=4 * S)
    # red-and-white warning tape across the old building
    ty = otop + 150 * S
    seg = 46 * S
    k = 0
    xx = ox0 - 30 * S
    while xx < ox1 + 30 * S:
        d.polygon([(xx, ty), (xx + seg, ty - 14 * S), (xx + seg, ty + 10 * S), (xx, ty + 24 * S)], fill=RED if k % 2 == 0 else p["light"])
        xx += seg
        k += 1

    # new building under construction: concrete frame
    concrete = mix(p["light"], p["bg2"], 0.35)
    bx0, bx1 = 640 * S, 1160 * S
    floors = 8
    fh = 62 * S
    cols = 6
    cw = (bx1 - bx0) / (cols - 1)
    top = ground_y - floors * fh
    for f in range(floors):
        yb = ground_y - f * fh
        yt = yb - fh
        if f < 3:  # finished floors: glass between columns
            for c in range(cols - 1):
                gx = bx0 + c * cw
                d.rectangle([gx + 10 * S, yt + 12 * S, gx + cw - 10 * S, yb - 6 * S], fill=mix(p["glass"], p["light"], 0.12 + 0.1 * (c % 2)))
        elif f < 5:  # scaffold net
            d.rectangle([bx0, yt, bx1, yb], fill=mix(p["c"], p["bg2"], 0.45))
            for c in range(cols * 2):
                lx = bx0 + c * (bx1 - bx0) / (cols * 2)
                d.line([(lx, yt), (lx, yb)], fill=mix(p["c"], p["ink"], 0.25), width=2 * S)
        # slab
        d.rectangle([bx0 - 14 * S, yt - 8 * S, bx1 + 14 * S, yt + 4 * S], fill=shade(concrete, 0.9))
    for c in range(cols):
        cx = bx0 + c * cw
        d.rectangle([cx - 8 * S, top - 30 * S if c in (0, cols - 1) else top, cx + 8 * S, ground_y], fill=concrete)
    # rebar on top
    for c in range(cols):
        cx = bx0 + c * cw
        for o in (-5, 5):
            d.line([(cx + o * S, top - 8 * S), (cx + o * S, top - 46 * S)], fill=shade(p["ink"], 1.4), width=2 * S)

    # tower crane
    crane = p["a"] if sum(p["a"]) > 300 else mix(p["a"], (240, 200, 90), 0.6)
    mx = 1290 * S
    mtop = 96 * S
    mw = 34 * S
    d.rectangle([mx - mw / 2, mtop, mx + mw / 2, ground_y], outline=crane, width=5 * S)
    yy = mtop
    flip = False
    while yy < ground_y:
        a = (mx - mw / 2, yy) if not flip else (mx + mw / 2, yy)
        b = (mx + mw / 2, yy + mw) if not flip else (mx - mw / 2, yy + mw)
        d.line([a, b], fill=crane, width=4 * S)
        yy += mw
        flip = not flip
    jy = mtop
    jl, jr = 560 * S, 1520 * S
    d.rectangle([jl, jy - 14 * S, jr, jy + 14 * S], outline=crane, width=5 * S)
    xx = jl
    flip = False
    while xx < jr:
        d.line([(xx, jy - 14 * S if flip else jy + 14 * S), (xx + 28 * S, jy + 14 * S if flip else jy - 14 * S)], fill=crane, width=3 * S)
        xx += 28 * S
        flip = not flip
    # apex and tie lines
    ax, ay = mx, mtop - 90 * S
    d.polygon([(mx - mw / 2, mtop - 14 * S), (mx + mw / 2, mtop - 14 * S), (ax, ay)], outline=crane, width=5 * S)
    d.line([(ax, ay), (jl + 120 * S, jy - 14 * S)], fill=crane, width=3 * S)
    d.line([(ax, ay), (jr - 40 * S, jy - 14 * S)], fill=crane, width=3 * S)
    # counterweight and cab
    d.rectangle([jr - 120 * S, jy - 66 * S, jr - 30 * S, jy - 14 * S], fill=shade(p["ink"], 1.6))
    rrect(d, [mx - 52 * S, jy + 14 * S, mx - 4 * S, jy + 64 * S], 6 * S, fill=crane)
    d.rectangle([mx - 46 * S, jy + 22 * S, mx - 12 * S, jy + 44 * S], fill=p["glass"])
    # trolley, cable, hook and a red beam
    tx = rng.uniform(660, 760) * S
    d.rectangle([tx - 20 * S, jy + 14 * S, tx + 20 * S, jy + 30 * S], fill=shade(p["ink"], 1.4))
    hook_y = jy + rng.uniform(64, 0.45 * (top - jy) / S) * S
    d.line([(tx - 6 * S, jy + 30 * S), (tx - 6 * S, hook_y)], fill=shade(p["ink"], 1.3), width=3 * S)
    d.line([(tx + 6 * S, jy + 30 * S), (tx + 6 * S, hook_y)], fill=shade(p["ink"], 1.3), width=3 * S)
    d.rectangle([tx - 14 * S, hook_y, tx + 14 * S, hook_y + 22 * S], fill=shade(p["ink"], 1.2))
    d.line([(tx, hook_y + 22 * S), (tx - 110 * S, hook_y + 70 * S)], fill=shade(p["ink"], 1.3), width=3 * S)
    d.line([(tx, hook_y + 22 * S), (tx + 110 * S, hook_y + 70 * S)], fill=shade(p["ink"], 1.3), width=3 * S)
    d.rectangle([tx - 150 * S, hook_y + 70 * S, tx + 150 * S, hook_y + 94 * S], fill=RED)

    # ground and site hoarding
    d.rectangle([0, ground_y, W * S, H * S], fill=mix(p["ink"], p["bg"], 0.3))
    hy = ground_y - 70 * S
    x = 0
    k = 0
    while x < W * S:
        w = 120 * S
        col = p["light"] if k % 2 == 0 else mix(p["light"], p["bg2"], 0.35)
        if x + w < ox0 - 10 * S or x > ox1:
            d.rectangle([x, hy, x + w - 4 * S, ground_y], fill=col)
        x += w
        k += 1
    d.rectangle([0, hy, W * S, hy + 8 * S], fill=RED)
    return finish(img, W, H)


# ───────────────────────── 12. floor plan + buyer's checklist ─────────────────────────

def style_floorplan(p, rng, W=1600, H=900):
    """Top-down apartment floor plan on a grid, a magnifying glass over one room and a checklist clipboard
    (buying guides, due-diligence and step-by-step posts)."""
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    dark_bg = sum(p["bg"]) < 400
    grid = mix(p["bg"], p["light"] if dark_bg else p["ink"], 0.07)
    for x in range(0, W + 1, 40):
        d.line([(x * S, 0), (x * S, H * S)], fill=grid, width=S)
    for y in range(0, H + 1, 40):
        d.line([(0, y * S), (W * S, y * S)], fill=grid, width=S)
    base = img.convert("RGBA")

    # the plan sheet
    flip = rng.random() < 0.5
    px0, py0, px1, py1 = (120, 110, 1000, 800) if not flip else (600, 110, 1480, 800)
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    ld = ImageDraw.Draw(lay)
    sheet = mix(p["light"], p["bg"], 0.06)
    rrect(ld, [px0 * S, py0 * S, px1 * S, py1 * S], 10 * S, fill=sheet)
    soft_shadow(base, lay, (16, 22), 20, 100)
    d = ImageDraw.Draw(base)
    wall = p["ink"]
    floor_cols = [mix(sheet, p["a"], 0.22), mix(sheet, p["b"], 0.22), mix(sheet, p["c"], 0.18), mix(sheet, p["bg2"], 0.25)]
    rng.shuffle(floor_cols)
    # rooms: living (big), bedroom 1, bedroom 2, kitchen, bath
    ix0, iy0, ix1, iy1 = px0 + 50, py0 + 50, px1 - 50, py1 - 50
    mx = ix0 + int((ix1 - ix0) * rng.uniform(0.52, 0.6))
    my = iy0 + int((iy1 - iy0) * rng.uniform(0.48, 0.56))
    bx = ix0 + int((mx - ix0) * 0.42)
    rooms = [
        (ix0, iy0, mx, my, floor_cols[0]),          # living room
        (mx, iy0, ix1, my, floor_cols[1]),          # bedroom 1
        (mx, my, ix1, iy1, floor_cols[2]),          # bedroom 2
        (ix0, my, bx, iy1, floor_cols[3]),          # bath
        (bx, my, mx, iy1, mix(sheet, p["a"], 0.1)),  # kitchen
    ]
    for (x0, y0, x1, y1, col) in rooms:
        d.rectangle([x0 * S, y0 * S, x1 * S, y1 * S], fill=col)
    # tiles in the bath
    for x in range(ix0 + 20, bx, 26):
        d.line([(x * S, my * S), (x * S, iy1 * S)], fill=shade(floor_cols[3], 0.92), width=S)
    for y in range(my + 20, iy1, 26):
        d.line([(ix0 * S, y * S), (bx * S, y * S)], fill=shade(floor_cols[3], 0.92), width=S)
    # outer and inner walls
    ww = 12
    d.rectangle([ix0 * S, iy0 * S, ix1 * S, iy1 * S], outline=wall, width=ww * S)
    d.line([(mx * S, iy0 * S), (mx * S, iy1 * S)], fill=wall, width=8 * S)
    d.line([(ix0 * S, my * S), (ix1 * S, my * S)], fill=wall, width=8 * S)
    d.line([(bx * S, my * S), (bx * S, iy1 * S)], fill=wall, width=8 * S)
    # door openings with swing arcs
    def door(x, y, horizontal, r=54):
        if horizontal:
            d.rectangle([x * S, (y - 6) * S, (x + r) * S, (y + 6) * S], fill=sheet)
            d.arc([(x - r) * S, (y - r) * S, (x + r) * S, (y + r) * S], 270, 360, fill=wall, width=3 * S)
            d.line([(x * S, y * S), (x * S, (y - r) * S)], fill=wall, width=4 * S)
        else:
            d.rectangle([(x - 6) * S, y * S, (x + 6) * S, (y + r) * S], fill=sheet)
            d.arc([(x - r) * S, (y - r) * S, (x + r) * S, (y + r) * S], 0, 90, fill=wall, width=3 * S)
            d.line([(x * S, y * S), ((x + r) * S, y * S)], fill=wall, width=4 * S)
    door(mx + 40, my, True)
    door(mx, my + 40, False)
    door(ix0 + 40, my, True, 44)
    door(bx + 40, my, True, 44)
    # windows on the outer wall (light blue gaps)
    glass = mix(p["light"], (120, 180, 220), 0.6)
    for (x0, x1) in ((ix0 + 80, ix0 + 200), (mx + 60, mx + 170)):
        d.rectangle([x0 * S, (iy0 - 7) * S, x1 * S, (iy0 + 7) * S], fill=glass)
        d.line([(x0 * S, iy0 * S), (x1 * S, iy0 * S)], fill=wall, width=2 * S)
    # furniture (top view)
    fur = shade(p["c"] if not dark_bg else p["b"], 0.9)
    # sofa + coffee table + rug in living room
    sx0, sy0 = ix0 + 40, iy0 + 70
    rrect(d, [sx0 * S, sy0 * S, (sx0 + 60) * S, min(sy0 + 200, my - 40) * S], 12 * S, fill=fur)
    rrect(d, [(sx0 + 110) * S, (sy0 + 60) * S, (sx0 + 190) * S, (sy0 + 140) * S], 10 * S, fill=mix(fur, sheet, 0.5))
    d.ellipse([(sx0 + 230) * S, (sy0 + 20) * S, (sx0 + 330) * S, (sy0 + 120) * S], outline=fur, width=5 * S)
    # beds
    for (x0, y0, x1, y1) in ((mx, iy0, ix1, my), (mx, my, ix1, iy1)):
        bw, bh = min(150, (x1 - x0) - 80), min(190, (y1 - y0) - 60)
        bx0, by0 = x1 - 30 - bw, y0 + 30
        rrect(d, [bx0 * S, by0 * S, (bx0 + bw) * S, (by0 + bh) * S], 10 * S, fill=mix(p["light"], fur, 0.25), outline=fur, width=4 * S)
        rrect(d, [(bx0 + 14) * S, (by0 + 12) * S, (bx0 + bw // 2 - 6) * S, (by0 + 50) * S], 8 * S, fill=fur)
        rrect(d, [(bx0 + bw // 2 + 6) * S, (by0 + 12) * S, (bx0 + bw - 14) * S, (by0 + 50) * S], 8 * S, fill=fur)
    # kitchen counter + bath tub
    d.rectangle([(bx + 14) * S, (iy1 - 46) * S, (mx - 14) * S, (iy1 - 16) * S], fill=fur)
    rrect(d, [(ix0 + 20) * S, (iy1 - 120) * S, (ix0 + 70) * S, (iy1 - 20) * S], 18 * S, outline=fur, width=5 * S)
    # dimension line under the plan
    dy = py1 - 22
    d.line([(ix0 * S, dy * S), (ix1 * S, dy * S)], fill=shade(wall, 1.0), width=2 * S)
    for x in (ix0, mx, ix1):
        d.line([(x * S, (dy - 8) * S), (x * S, (dy + 8) * S)], fill=wall, width=2 * S)

    # magnifying glass over the living room
    gx, gy, gr = (ix0 + mx) // 2 + 40, (iy0 + my) // 2 + 10, 96
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    gd = ImageDraw.Draw(lay)
    ang = math.radians(rng.uniform(35, 55))
    hx0, hy0 = gx + gr * math.cos(ang), gy + gr * math.sin(ang)
    hx1, hy1 = gx + (gr + 150) * math.cos(ang), gy + (gr + 150) * math.sin(ang)
    gd.line([(hx0 * S, hy0 * S), (hx1 * S, hy1 * S)], fill=p["ink"], width=26 * S)
    gd.ellipse([(gx - gr) * S, (gy - gr) * S, (gx + gr) * S, (gy + gr) * S], fill=(255, 255, 255, 60), outline=RED, width=16 * S)
    gd.arc([(gx - gr + 26) * S, (gy - gr + 26) * S, (gx + gr - 26) * S, (gy + gr - 26) * S], 200, 250, fill=(255, 255, 255, 200), width=8 * S)
    soft_shadow(base, lay, (10, 14), 12, 90)

    # clipboard with checklist
    cx0 = 1090 if not flip else 150
    cy0 = 170
    cw, ch = 340, 520
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    cd = ImageDraw.Draw(lay)
    board = mix(p["a"], p["ink"], 0.25)
    rrect(cd, [cx0 * S, cy0 * S, (cx0 + cw) * S, (cy0 + ch) * S], 22 * S, fill=board)
    rrect(cd, [(cx0 + 22) * S, (cy0 + 50) * S, (cx0 + cw - 22) * S, (cy0 + ch - 22) * S], 8 * S, fill=p["light"])
    rrect(cd, [(cx0 + cw // 2 - 70) * S, (cy0 - 20) * S, (cx0 + cw // 2 + 70) * S, (cy0 + 40) * S], 12 * S, fill=(190, 190, 198))
    n = 5
    done = rng.randint(3, 4)
    for k in range(n):
        yy = cy0 + 100 + k * 78
        box = [(cx0 + 50) * S, yy * S, (cx0 + 92) * S, (yy + 42) * S]
        cd.rectangle(box, outline=p["ink"], width=4 * S)
        if k < done:
            cd.line([((cx0 + 56) * S, (yy + 22) * S), ((cx0 + 70) * S, (yy + 36) * S), ((cx0 + 100) * S, (yy - 4) * S)], fill=RED, width=8 * S, joint="curve")
        lw = rng.randint(130, 190)
        cd.rounded_rectangle([(cx0 + 112) * S, (yy + 10) * S, (cx0 + 112 + lw) * S, (yy + 30) * S], radius=8 * S, fill=mix(p["light"], p["ink"], 0.22 if k < done else 0.12))
    lay = lay.rotate(rng.uniform(-6, 6), resample=Image.BICUBIC, center=((cx0 + cw / 2) * S, (cy0 + ch / 2) * S))
    soft_shadow(base, lay, (16, 22), 18, 110)

    # a small key resting on the plan edge
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    kd = ImageDraw.Draw(lay)
    gold = (226, 186, 100)
    kx, ky = (px1 - 230, py1 + 10) if not flip else (px0 + 30, py1 + 10)
    kd.ellipse([kx * S, ky * S, (kx + 70) * S, (ky + 70) * S], fill=gold)
    kd.ellipse([(kx + 22) * S, (ky + 22) * S, (kx + 48) * S, (ky + 48) * S], fill=(0, 0, 0, 0))
    kd.rectangle([(kx + 64) * S, (ky + 27) * S, (kx + 230) * S, (ky + 43) * S], fill=gold)
    for x, h in ((kx + 170, 22), (kx + 196, 16)):
        kd.rectangle([x * S, (ky + 43) * S, (x + 14) * S, (ky + 43 + h) * S], fill=gold)
    soft_shadow(base, lay, (8, 10), 8, 90)
    return finish(base.convert("RGB"), W, H)


def style_appraisal(p, rng, W=1600, H=900):
    """A property valuation report on a desk: photo of the house, comparable-sales bars with a threshold line,
    three signature lines, an official round stamp, a tape measure and coin stacks
    (valuation reports, appraisal, pricing and investment-confirmation posts)."""
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    deco_circles(d, W, H, p, rng, 4)
    base = img.convert("RGBA")
    dark_bg = sum(p["bg"]) < 400
    flip = rng.random() < 0.5
    gold, gold_d = (232, 190, 96), (190, 146, 60)

    # coin stacks (behind the report)
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    cdr = ImageDraw.Draw(lay)
    sx = 1180 if not flip else 150
    for i, n in enumerate((7, 11, 5)):
        x0 = sx + i * 96
        for k in range(n):
            y = 760 - k * 22
            cdr.ellipse([x0 * S, (y - 2) * S, (x0 + 86) * S, (y + 26) * S], fill=gold_d)
            cdr.ellipse([x0 * S, (y - 10) * S, (x0 + 86) * S, (y + 18) * S], fill=gold)
        top = 760 - (n - 1) * 22
        cdr.ellipse([(x0 + 14) * S, (top - 5) * S, (x0 + 72) * S, (top + 13) * S], outline=gold_d, width=3 * S)
    soft_shadow(base, lay, (10, 12), 10, 80)

    # the report sheet
    rx0 = 380 if not flip else 560
    rx1, ry0, ry1 = rx0 + 660, 70, 840
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    ld = ImageDraw.Draw(lay)
    paper = p["light"]
    ink = p["ink"]
    faint = mix(paper, ink, 0.16)
    rrect(ld, [rx0 * S, ry0 * S, rx1 * S, ry1 * S], 12 * S, fill=paper)
    head = p["c"] if not dark_bg else p["bg2"]
    if sum(head) > 600:
        head = p["b"]
    rrect(ld, [rx0 * S, ry0 * S, rx1 * S, (ry0 + 92) * S], 12 * S, fill=head)
    ld.rectangle([rx0 * S, (ry0 + 60) * S, rx1 * S, (ry0 + 92) * S], fill=head)
    ld.rounded_rectangle([(rx0 + 36) * S, (ry0 + 30) * S, (rx0 + 330) * S, (ry0 + 56) * S], radius=10 * S, fill=mix(head, paper, 0.75))
    ld.rectangle([(rx1 - 110) * S, (ry0 + 26) * S, (rx1 - 36) * S, (ry0 + 62) * S], fill=RED)
    # photo of the property
    fx0, fy0, fx1, fy1 = rx0 + 36, ry0 + 124, rx0 + 336, ry0 + 344
    vgrad(ld, [fx0 * S, fy0 * S, fx1 * S, fy1 * S], mix(p["b"], paper, 0.35), mix(p["b"], paper, 0.7))
    ld.rectangle([fx0 * S, (fy1 - 40) * S, fx1 * S, fy1 * S], fill=mix(p["c"], (90, 140, 90), 0.5))
    hx0, hy0, hx1 = fx0 + 70, fy0 + 92, fx0 + 230
    ld.rectangle([hx0 * S, hy0 * S, hx1 * S, (fy1 - 30) * S], fill=p["a"])
    ld.polygon([((hx0 - 22) * S, hy0 * S), ((hx0 + hx1) / 2 * S, (fy0 + 26) * S), ((hx1 + 22) * S, hy0 * S)], fill=ink)
    for wx in (hx0 + 20, hx0 + 96):
        for wy in (hy0 + 18, hy0 + 62):
            ld.rectangle([wx * S, wy * S, (wx + 34) * S, (wy + 28) * S], fill=mix(p["light"], (120, 170, 210), 0.5))
    ld.rectangle([(hx0 + 62) * S, (fy1 - 78) * S, (hx0 + 92) * S, (fy1 - 30) * S], fill=shade(p["a"], 0.6))
    ld.rectangle([fx0 * S, fy0 * S, fx1 * S, fy1 * S], outline=faint, width=3 * S)
    # text lines beside the photo
    for k in range(6):
        y = fy0 + 8 + k * 38
        w = rng.randint(170, 250) if k else 150
        ld.rounded_rectangle([(fx1 + 30) * S, y * S, (fx1 + 30 + w) * S, (y + 16) * S], radius=7 * S,
                             fill=mix(paper, ink, 0.55 if k == 0 else 0.2))
    # comparable sales bars with a threshold line
    cx0, cy0, cx1, cy1 = rx0 + 36, ry0 + 390, rx1 - 36, ry0 + 600
    ld.rectangle([cx0 * S, cy0 * S, cx1 * S, cy1 * S], fill=mix(paper, p["bg2"], 0.12))
    n = 6
    bw = (cx1 - cx0 - 60) / n
    hi = rng.randrange(1, n - 1)
    for i in range(n):
        h = rng.uniform(0.45, 0.8) * (cy1 - cy0 - 40) if i != hi else 0.9 * (cy1 - cy0 - 40)
        x = cx0 + 30 + i * bw
        col = RED if i == hi else mix(p["b"] if not dark_bg else p["c"], ink, 0.25)
        ld.rectangle([(x + 10) * S, (cy1 - h) * S, (x + bw - 10) * S, cy1 * S], fill=col)
    ty = cy0 + 0.3 * (cy1 - cy0)
    x = cx0 + 10
    while x < cx1 - 10:
        ld.line([(x * S, ty * S), (min(x + 22, cx1 - 10) * S, ty * S)], fill=ink, width=4 * S)
        x += 36
    ld.line([(cx0 * S, cy1 * S), (cx1 * S, cy1 * S)], fill=ink, width=3 * S)
    # three signatures at the bottom
    for i in range(3):
        sx0 = rx0 + 50 + i * 200
        sy = ry1 - 92
        pts = []
        for t in range(16):
            pts.append(((sx0 + t * 9) * S, (sy + 14 * math.sin(t * rng.uniform(0.8, 1.3)) - t * 1.2) * S))
        ld.line(pts, fill=mix(ink, p["glass"], 0.4), width=4 * S, joint="curve")
        ld.line([(sx0 * S, (sy + 34) * S), ((sx0 + 150) * S, (sy + 34) * S)], fill=faint, width=3 * S)
    lay = lay.rotate(rng.uniform(-3.5, 3.5), resample=Image.BICUBIC, center=((rx0 + rx1) / 2 * S, (ry0 + ry1) / 2 * S))
    soft_shadow(base, lay, (18, 24), 22, 110)

    # official round stamp over the corner
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    sd = ImageDraw.Draw(lay)
    stx = rx1 - 40 if not flip else rx0 + 40
    sty, r = ry1 - 230, 112
    sd.ellipse([(stx - r) * S, (sty - r) * S, (stx + r) * S, (sty + r) * S], outline=RED + (230,), width=14 * S)
    sd.ellipse([(stx - r + 26) * S, (sty - r + 26) * S, (stx + r - 26) * S, (sty + r - 26) * S], outline=RED + (210,), width=5 * S)
    for a in range(0, 360, 24):
        ax = stx + (r - 13) * math.cos(math.radians(a))
        ay = sty + (r - 13) * math.sin(math.radians(a))
        sd.ellipse([(ax - 3) * S, (ay - 3) * S, (ax + 3) * S, (ay + 3) * S], fill=(255, 255, 255, 160))
    sd.line([((stx - 42) * S, (sty + 2) * S), ((stx - 10) * S, (sty + 34) * S), ((stx + 48) * S, (sty - 30) * S)],
            fill=RED + (235,), width=16 * S, joint="curve")
    lay = lay.rotate(rng.uniform(-18, 18), resample=Image.BICUBIC, center=(stx * S, sty * S))
    base.paste(lay, (0, 0), lay)

    # tape measure across the bottom
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    td = ImageDraw.Draw(lay)
    yel, yel_d = (246, 202, 52), (196, 150, 20)
    tx0 = 150 if not flip else 1000
    tw, ty0 = 520, 790
    td.rectangle([tx0 * S, ty0 * S, (tx0 + tw) * S, (ty0 + 46) * S], fill=yel)
    for k in range(0, tw, 13):
        h = 22 if k % 65 == 0 else 11
        td.line([((tx0 + k) * S, ty0 * S), ((tx0 + k) * S, (ty0 + h) * S)], fill=ink, width=2 * S)
    td.rectangle([(tx0 + tw - 8) * S, (ty0 - 6) * S, (tx0 + tw + 6) * S, (ty0 + 52) * S], fill=yel_d)
    cxm = tx0 - 10 if not flip else tx0 + tw + 70
    rrect(td, [(cxm - 80) * S, (ty0 - 70) * S, (cxm + 60) * S, (ty0 + 66) * S], 34 * S, fill=mix(p["c"], ink, 0.35) if not dark_bg else mix(p["a"], ink, 0.3))
    td.ellipse([(cxm - 40) * S, (ty0 - 32) * S, (cxm + 22) * S, (ty0 + 30) * S], fill=yel_d)
    soft_shadow(base, lay, (10, 12), 10, 90)
    return finish(base.convert("RGB"), W, H)


# ───────────────────────── 14. seismic: frame building, soil layers and a lens on a column ─────────────────────────

def style_seismic(p, rng, W=1600, H=900):
    dark_bg = sum(p["bg"]) < 400
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    vgrad(d, [0, 0, W * S, H * S], p["bg2"], p["bg"])
    deco_circles(d, W, H, p, rng, n=4)
    ground = H - 230
    # soil layers with wavy boundaries
    layers = [mix(p["b"], p["ink"], 0.25), mix(p["a"], p["ink"], 0.35), mix(p["c"], p["ink"], 0.55), mix(p["ink"], p["bg"], 0.2)]
    ph = rng.uniform(0, math.pi)
    for i, col in enumerate(layers):
        top = ground + i * 58
        pts = [(0, H * S)]
        for x in range(0, W + 20, 20):
            y = top + 9 * math.sin(x / 120 + ph + i) + 5 * math.sin(x / 47 + i * 2)
            pts.append((x * S, y * S))
        pts.append((W * S, H * S))
        d.polygon(pts, fill=col)
    # pebbles in the soil
    for _ in range(40):
        px, py = rng.uniform(0, W) * S, rng.uniform(ground + 70, H - 20) * S
        r = rng.uniform(4, 10) * S
        d.ellipse([px - r, py - r * 0.7, px + r, py + r * 0.7], fill=mix(p["ink"], p["light"], rng.uniform(0.15, 0.35)))
    # seismograph trace along the ground surface
    trace = []
    for x in range(0, W + 4, 4):
        dist = abs(x - W * 0.5) / (W * 0.5)
        amp = 70 * max(0.0, 1 - dist) ** 2.2 + 3
        y = ground - 26 + amp * math.sin(x / 7.0 + ph) * math.sin(x / 23.0)
        trace.append((x * S, y * S))
    d.line(trace, fill=mix(p["light"], p["bg"], 0.25), width=4 * S)
    base = img.convert("RGBA")
    # reinforced-concrete frame building
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    ld = ImageDraw.Draw(lay)
    flip = rng.random() < 0.5
    bx0, bays, floors = (860, 4, 7) if flip else (300, 4, 7)
    bay_w, fl_h = 118, 78
    bw, top = bays * bay_w, ground - floors * fl_h - 30
    concrete = p["light"] if dark_bg else mix(p["light"], p["c"], 0.12)
    infill = mix(concrete, p["ink"], 0.12)
    ld.rectangle([(bx0 - 24) * S, (ground - 30) * S, (bx0 + bw + 24) * S, (ground + 40) * S], fill=mix(concrete, p["ink"], 0.3))
    for f in range(floors):
        y0 = top + f * fl_h
        for b in range(bays):
            x0 = bx0 + b * bay_w
            ld.rectangle([(x0 + 12) * S, (y0 + 12) * S, (x0 + bay_w - 12) * S, (y0 + fl_h) * S], fill=infill)
            lit = rng.random() < 0.35
            glass = mix(p["glass"], (255, 214, 140), 0.7) if lit else p["glass"]
            ld.rectangle([(x0 + 30) * S, (y0 + 26) * S, (x0 + bay_w - 30) * S, (y0 + fl_h - 14) * S], fill=glass)
            ld.line([(x0 + bay_w / 2) * S, (y0 + 26) * S, (x0 + bay_w / 2) * S, (y0 + fl_h - 14) * S], fill=infill, width=3 * S)
    brace_bay = 0 if flip else bays - 1
    bxb = bx0 + brace_bay * bay_w
    shear = mix(p["a"], p["ink"], 0.15)
    ld.rectangle([(bxb + 12) * S, (top + 12) * S, (bxb + bay_w - 12) * S, (ground - 30) * S], fill=shear)
    for f in range(floors):
        y0 = top + f * fl_h
        ld.line([(bxb + 16) * S, (y0 + 16) * S, (bxb + bay_w - 16) * S, (y0 + fl_h - 2) * S], fill=shade(shear, 0.75), width=6 * S)
        ld.line([(bxb + bay_w - 16) * S, (y0 + 16) * S, (bxb + 16) * S, (y0 + fl_h - 2) * S], fill=shade(shear, 0.75), width=6 * S)
    for b in range(bays + 1):
        x = bx0 + b * bay_w
        ld.rectangle([(x - 12) * S, top * S, (x + 12) * S, (ground - 30) * S], fill=concrete)
    for f in range(floors + 1):
        y = top + f * fl_h
        ld.rectangle([(bx0 - 16) * S, (y - 8) * S, (bx0 + bw + 16) * S, (y + 12) * S], fill=concrete)
    ld.rectangle([(bx0 + bw / 2 - 40) * S, (top - 26) * S, (bx0 + bw / 2 + 40) * S, (top - 8) * S], fill=RED)
    soft_shadow(base, lay, (16, 14), 16, 100)
    # magnifying glass over a column section with rebar
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    gd = ImageDraw.Draw(lay)
    cx = (bx0 - 250) if flip else (bx0 + bw + 260)
    cy, r = ground - 330, 165
    handle = mix(p["b"], p["ink"], 0.35)
    ang = math.radians(rng.uniform(40, 55)) if not flip else math.radians(rng.uniform(125, 140))
    hx0, hy0 = cx + (r + 6) * math.cos(ang), cy + (r + 6) * math.sin(ang)
    hx1, hy1 = cx + (r + 190) * math.cos(ang), cy + (r + 190) * math.sin(ang)
    gd.line([(hx0 * S, hy0 * S), (hx1 * S, hy1 * S)], fill=handle, width=34 * S)
    gd.ellipse([(cx - r - 16) * S, (cy - r - 16) * S, (cx + r + 16) * S, (cy + r + 16) * S], fill=handle)
    gd.ellipse([(cx - r) * S, (cy - r) * S, (cx + r) * S, (cy + r) * S], fill=mix(p["light"], p["bg2"], 0.15))
    sq = 96
    gd.rectangle([(cx - sq) * S, (cy - sq) * S, (cx + sq) * S, (cy + sq) * S], fill=mix(concrete, p["ink"], 0.18))
    gd.rectangle([(cx - sq + 18) * S, (cy - sq + 18) * S, (cx + sq - 18) * S, (cy + sq - 18) * S], outline=mix(p["ink"], p["c"], 0.3), width=5 * S)
    for i in range(4):
        for j in range(4):
            if 0 < i < 3 and 0 < j < 3:
                continue
            rx, ry = cx - sq + 34 + i * ((2 * sq - 68) / 3), cy - sq + 34 + j * ((2 * sq - 68) / 3)
            gd.ellipse([(rx - 11) * S, (ry - 11) * S, (rx + 11) * S, (ry + 11) * S], fill=mix(p["ink"], p["a"], 0.25))
    # check badge
    bxc, byc = cx + (r - 20) * (1 if not flip else -1), cy - r + 10
    gd.ellipse([(bxc - 38) * S, (byc - 38) * S, (bxc + 38) * S, (byc + 38) * S], fill=RED)
    gd.line([((bxc - 17) * S, (byc + 2) * S), ((bxc - 4) * S, (byc + 16) * S), ((bxc + 19) * S, (byc - 14) * S)], fill=(255, 255, 255), width=9 * S, joint="curve")
    soft_shadow(base, lay, (14, 18), 18, 110)
    return finish(base.convert("RGB"), W, H)


# ───────────────────────── 15. mountain city (green city between a mountain and the sea) ─────────────────────────

def style_mountain_city(p, rng, W=1600, H=900):
    """A green city at the foot of a snow-capped mountain, with a cable car up the slope and a strip of sea
    with a sea bus in the foreground (made for the Bursa guide; generic, no real landmark)."""
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    sky_top = mix(p["bg2"], (118, 170, 214), 0.55)
    vgrad(d, [0, 0, W * S, 560 * S], sky_top, mix(p["light"], (236, 240, 236), 0.5))
    sx, sr = rng.uniform(0.12, 0.3) * W, 58
    d.ellipse([(sx - sr) * S, (110 - sr) * S, (sx + sr) * S, (110 + sr) * S], fill=mix(p["a"], (255, 240, 200), 0.5))
    # far ridge (left) and the main massif (right)
    far = [(0, 520), (120, 400), (260, 330), (400, 380), (520, 300), (640, 420), (760, 470), (760, 620), (0, 620)]
    d.polygon([(x * S, y * S) for x, y in far], fill=mix((150, 168, 190), p["bg2"], 0.3))
    peak = (1080, 120)
    massif = [(420, 560), (620, 430), (760, 360), (880, 250), (980, 190), peak, (1160, 175), (1250, 230),
              (1360, 260), (1470, 330), (1600, 300), (1600, 560)]
    d.polygon([(x * S, y * S) for x, y in massif], fill=mix((112, 128, 150), p["c"], 0.2))
    # shaded face
    face = [peak, (1160, 175), (1250, 230), (1360, 260), (1470, 330), (1600, 300), (1600, 560), (1180, 560)]
    d.polygon([(x * S, y * S) for x, y in face], fill=mix((92, 106, 128), p["ink"], 0.15))
    # snow cap with a jagged lower edge
    snow = [(930, 225), (980, 190), peak, (1160, 175), (1250, 230), (1300, 246), (1262, 262), (1228, 250),
            (1196, 276), (1160, 250), (1128, 282), (1094, 252), (1060, 290), (1028, 258), (996, 284), (962, 254)]
    d.polygon([(x * S, y * S) for x, y in snow], fill=(250, 252, 255))
    d.polygon([(x * S, y * S) for x, y in [peak, (1160, 175), (1250, 230), (1300, 246), (1262, 262), (1228, 250), (1196, 276), (1160, 250), (1128, 282), (1094, 252)]],
              fill=(222, 230, 240))
    # forested slopes
    slope = [(0, 600), (200, 560), (420, 520), (640, 470), (860, 410), (1060, 360), (1260, 380), (1450, 420),
             (1600, 430), (1600, 640), (0, 640)]
    d.polygon([(x * S, y * S) for x, y in slope], fill=mix((70, 120, 78), p["b"], 0.2))
    for _ in range(170):
        x = rng.uniform(0, W)
        top = 600 - 0.16 * x if x < 1060 else 360 + (x - 1060) * 0.13
        y = rng.uniform(top + 10, 640)
        r = rng.uniform(9, 17)
        col = rng.choice([(46, 96, 58), (58, 112, 66), (40, 84, 52), mix((84, 140, 88), p["b"], 0.3)])
        d.polygon([(x * S, (y - 2.2 * r) * S), ((x - r) * S, y * S), ((x + r) * S, y * S)], fill=col)
    # cable car: line from the city up the slope, pylons and cabins
    c0, c1 = (720, 640), (1150, 372)
    for off in (0, 7):
        d.line([(c0[0] * S, (c0[1] + off) * S), (c1[0] * S, (c1[1] + off) * S)], fill=(52, 52, 58), width=2 * S)
    for t in (0.3, 0.62, 0.92):
        px, py = c0[0] + (c1[0] - c0[0]) * t, c0[1] + (c1[1] - c0[1]) * t
        d.rectangle([(px - 3) * S, py * S, (px + 3) * S, (py + 70) * S], fill=(70, 70, 76))
        d.line([((px - 12) * S, py * S), ((px + 12) * S, py * S)], fill=(70, 70, 76), width=3 * S)
    for t in (0.16, 0.47, 0.78):
        px, py = c0[0] + (c1[0] - c0[0]) * t, c0[1] + (c1[1] - c0[1]) * t
        d.line([(px * S, py * S), (px * S, (py + 16) * S)], fill=(52, 52, 58), width=2 * S)
        rrect(d, [(px - 13) * S, (py + 16) * S, (px + 13) * S, (py + 38) * S], 4 * S, fill=RED)
        d.rectangle([(px - 9) * S, (py + 21) * S, (px + 9) * S, (py + 29) * S], fill=(220, 236, 246))
    # city band: low houses with terracotta roofs
    base_y = 760
    d.rectangle([0, 630 * S, W * S, base_y * S], fill=mix((206, 200, 176), p["bg"], 0.3))
    for row, (y0, n, hmin, hmax) in enumerate([(700, 34, 40, 70), (740, 30, 46, 84)]):
        xs = sorted(rng.uniform(-40, 1600) for _ in range(int(n * 1.5)))
        for x in xs:
            w, h = rng.uniform(48, 84), rng.uniform(hmin, hmax)
            wall = rng.choice([(250, 246, 236), (244, 232, 212), (236, 226, 214), mix(p["a"], (255, 255, 255), 0.65)])
            d.rectangle([x * S, (y0 - h) * S, (x + w) * S, y0 * S], fill=wall)
            d.polygon([((x - 4) * S, (y0 - h) * S), ((x + w / 2) * S, (y0 - h - 16) * S), ((x + w + 4) * S, (y0 - h) * S)], fill=(184, 86, 56))
            for k in range(int(w // 18)):
                wx = x + 6 + k * 18
                d.rectangle([wx * S, (y0 - h + 12) * S, (wx + 8) * S, (y0 - h + 24) * S], fill=mix((70, 96, 124), p["glass"], 0.4))
        for _ in range(24):
            tx, ty, tr = rng.uniform(0, 1600), y0 + rng.uniform(-6, 6), rng.uniform(10, 18)
            d.ellipse([(tx - tr) * S, (ty - tr) * S, (tx + tr) * S, (ty + tr) * S], fill=rng.choice([(64, 124, 72), (78, 140, 84)]))
    # domed mosque with two minarets (generic)
    mx, my = 1010, 744
    stone = mix((232, 224, 208), p["light"], 0.3)
    d.rectangle([(mx - 120) * S, (my - 90) * S, (mx + 120) * S, my * S], fill=stone)
    for k, (dx, r) in enumerate([(-80, 30), (0, 62), (80, 30)]):
        cy = my - 90
        d.pieslice([(mx + dx - r) * S, (cy - r) * S, (mx + dx + r) * S, (cy + r) * S], 180, 360, fill=mix((120, 150, 160), p["c"], 0.35))
    d.line([(mx * S, (my - 152) * S), (mx * S, (my - 176) * S)], fill=(210, 176, 90), width=3 * S)
    for k in range(5):
        ax = mx - 96 + k * 48
        d.rounded_rectangle([(ax - 9) * S, (my - 60) * S, (ax + 9) * S, (my - 18) * S], radius=9 * S, fill=mix((70, 96, 124), p["glass"], 0.4))
    for side in (-1, 1):
        tx = mx + side * 150
        d.rectangle([(tx - 8) * S, (my - 230) * S, (tx + 8) * S, my * S], fill=stone)
        d.rectangle([(tx - 12) * S, (my - 176) * S, (tx + 12) * S, (my - 168) * S], fill=shade(stone, 0.85))
        d.polygon([((tx - 9) * S, (my - 230) * S), (tx * S, (my - 270) * S), ((tx + 9) * S, (my - 230) * S)], fill=mix((120, 150, 160), p["c"], 0.35))
    # foreground: green park on the right, sea with a sea bus on the left
    d.rectangle([0, base_y * S, W * S, H * S], fill=mix((86, 138, 84), p["b"], 0.25))
    sea = [(0, 770), (360, 760), (700, 790), (760, 900), (0, 900)]
    d.polygon([(x * S, y * S) for x, y in sea], fill=mix((44, 128, 160), p["c"], 0.2))
    for k in range(16):
        y = 790 + k * 7
        x = rng.uniform(0, 560)
        d.line([(x * S, y * S), ((x + rng.uniform(30, 110)) * S, y * S)], fill=(196, 228, 238), width=2 * S)
    bx, by = 300, 836
    d.polygon([((bx - 120) * S, by * S), ((bx + 130) * S, by * S), ((bx + 104) * S, (by + 26) * S), ((bx - 104) * S, (by + 26) * S)], fill=(250, 250, 250))
    rrect(d, [(bx - 88) * S, (by - 30) * S, (bx + 76) * S, by * S], 10 * S, fill=(244, 244, 244))
    d.rectangle([(bx - 78) * S, (by - 22) * S, (bx + 64) * S, (by - 10) * S], fill=mix((40, 60, 90), p["ink"], 0.3))
    d.rectangle([(bx - 120) * S, (by + 8) * S, (bx + 120) * S, (by + 13) * S], fill=RED)
    d.rectangle([520 * S, 772 * S, 640 * S, 784 * S], fill=(150, 120, 92))
    for k in range(4):
        d.rectangle([(530 + k * 34) * S, 784 * S, (534 + k * 34) * S, 806 * S], fill=(120, 96, 74))
    for _ in range(14):
        tx, ty, tr = rng.uniform(820, 1580), rng.uniform(800, 880), rng.uniform(16, 30)
        d.line([(tx * S, ty * S), (tx * S, (ty + tr + 12) * S)], fill=(96, 70, 48), width=4 * S)
        d.ellipse([(tx - tr) * S, (ty - tr) * S, (tx + tr) * S, (ty + tr) * S], fill=rng.choice([(54, 112, 64), (70, 130, 76), (90, 148, 88)]))
    return finish(img, W, H)


def style_forest_coast(p, rng, W=1600, H=900):
    """Forested hills dropping to a calm sea, terraced villa plots marked with corner pegs, one finished villa and a
    car ferry (made for the Yalova guide; generic, no real landmark)."""
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)

    def poly(pts, col):
        d.polygon([(x * S, y * S) for x, y in pts], fill=col)

    vgrad(d, [0, 0, W * S, 420 * S], mix((150, 196, 222), p["bg2"], 0.35), mix((250, 240, 222), p["light"], 0.4))
    sx = rng.uniform(0.16, 0.24) * W
    d.ellipse([(sx - 52) * S, 88 * S, (sx + 52) * S, 192 * S], fill=(255, 224, 150))
    # far shore across the gulf
    far = [(0, 372), (140, 350), (300, 362), (470, 338), (640, 356), (820, 346), (1000, 366), (1000, 420), (0, 420)]
    poly(far, mix((150, 170, 188), p["bg2"], 0.3))
    # sea
    vgrad(d, [0, 410 * S, W * S, H * S], mix((92, 168, 184), p["c"], 0.15), mix((24, 92, 120), p["c"], 0.2))
    for _ in range(46):
        y = rng.uniform(430, 880)
        x = rng.uniform(-40, 900)
        d.line([(x * S, y * S), ((x + rng.uniform(26, 120)) * S, y * S)], fill=(178, 220, 228), width=2 * S)
    # back hill and front hill, both covered with conifers
    back = [(640, 420), (780, 330), (930, 250), (1090, 190), (1250, 150), (1420, 176), (1600, 140), (1600, 560), (700, 520)]
    poly(back, mix((74, 122, 92), p["b"], 0.2))
    front = [(560, 640), (680, 560), (820, 500), (980, 440), (1160, 400), (1360, 372), (1600, 350), (1600, 900), (470, 900), (500, 760)]
    greens = [(38, 88, 58), (50, 104, 66), (62, 120, 74), (44, 96, 62)]

    def edge(pts, x):
        for (x0, y0), (x1, y1) in zip(pts, pts[1:]):
            if x0 <= x <= x1:
                return y0 + (y1 - y0) * (x - x0) / max(1, x1 - x0)
        return None

    def pine(x, y, r, col):
        d.rectangle([(x - r * 0.12) * S, y * S, (x + r * 0.12) * S, (y + r * 0.45) * S], fill=(96, 72, 50))
        for k in range(3):
            w = r * (1.0 - 0.24 * k)
            top = y - r * (0.95 + 0.62 * k)
            poly([(x - w, y - r * 0.55 * k), (x + w, y - r * 0.55 * k), (x, top)], shade(col, 1.0 + 0.07 * k))

    trees = []
    for _ in range(210):
        x = rng.uniform(690, 1600)
        top = edge(back[:7], x)
        if top is not None:
            trees.append((x, rng.uniform(top + 14, min(top + 250, 470)), rng.uniform(11, 17)))
    for x, y, r in sorted(trees, key=lambda t: t[1]):
        pine(x, y, r, mix(rng.choice(greens), (120, 160, 140), 0.22))
    poly(front, mix((108, 152, 92), p["b"], 0.15))
    # terraced plots: four parcels with dashed boundaries and pegs, one with a finished villa
    rows = [
        [(850, 560), (1070, 512), (1096, 604), (858, 658)],
        [(1086, 508), (1322, 468), (1362, 552), (1114, 600)],
        [(860, 676), (1100, 622), (1130, 728), (866, 790)],
        [(1118, 618), (1370, 570), (1416, 668), (1150, 724)],
    ]
    fills = [(206, 190, 142), (186, 196, 132), (214, 198, 152), (196, 186, 128)]
    for quad, col in zip(rows, fills):
        poly(quad, mix(col, p["bg2"], 0.15))
        for (x0, y0), (x1, y1) in zip(quad, quad[1:] + quad[:1]):
            n = max(4, int(math.hypot(x1 - x0, y1 - y0) / 18))
            for k in range(0, n, 2):
                a, b = k / n, min(1, (k + 1) / n)
                d.line([((x0 + (x1 - x0) * a) * S, (y0 + (y1 - y0) * a) * S), ((x0 + (x1 - x0) * b) * S, (y0 + (y1 - y0) * b) * S)],
                       fill=(255, 255, 255), width=4 * S)
        for x, y in quad:
            d.rectangle([(x - 4) * S, (y - 22) * S, (x + 4) * S, (y + 3) * S], fill=RED)
    # access road between the plots and the shore
    road = [(596, 900), (690, 800), (780, 740), (842, 700), (850, 560), (842, 548), (820, 566), (816, 684), (752, 720), (650, 784), (540, 900)]
    poly(road, mix((232, 226, 212), p["bg"], 0.3))
    # villa on the upper right plot
    vx, vy = 1172, 566
    d.rectangle([vx * S, (vy - 78) * S, (vx + 128) * S, vy * S], fill=(252, 250, 244))
    d.rectangle([(vx + 74) * S, (vy - 48) * S, (vx + 176) * S, (vy + 6) * S], fill=(238, 232, 220))
    poly([(vx - 12, vy - 78), (vx + 64, vy - 122), (vx + 140, vy - 78)], (188, 88, 58))
    d.rectangle([(vx + 68) * S, (vy - 56) * S, (vx + 182) * S, (vy - 47) * S], fill=(172, 78, 52))
    glass = mix((70, 110, 140), p["glass"], 0.3)
    for k in range(3):
        d.rectangle([(vx + 12 + k * 22) * S, (vy - 66) * S, (vx + 26 + k * 22) * S, (vy - 44) * S], fill=glass)
    d.rectangle([(vx + 24) * S, (vy - 32) * S, (vx + 44) * S, vy * S], fill=(120, 84, 58))
    d.rectangle([(vx + 90) * S, (vy - 36) * S, (vx + 164) * S, (vy - 8) * S], fill=glass)
    # pines around the plots
    trees = []
    for _ in range(230):
        x = rng.uniform(520, 1600)
        top = edge(front[:7], x)
        y = rng.uniform((top or 600) + 20, 894)
        inside = 800 < x < 1440 and (560 - 0.2 * (x - 850)) - 30 < y < (815 - 0.24 * (x - 850)) + 10
        behind_villa = 1130 < x < 1370 and y < 480
        on_road = 520 < x < 870 and abs(y - (900 - (x - 570) * 0.72)) < 62
        if not inside and not behind_villa and not on_road and not (x < 640 and y < 760):
            trees.append((x, y, rng.uniform(17, 30)))
    for x, y, r in sorted(trees, key=lambda t: t[1]):
        pine(x, y, r, rng.choice(greens))
    # car ferry with an open bow ramp
    bx, by = 268, 606
    poly([(bx - 170, by), (bx + 186, by), (bx + 156, by + 40), (bx - 146, by + 40)], (250, 250, 250))
    d.rectangle([(bx - 164) * S, (by + 12) * S, (bx + 176) * S, (by + 19) * S], fill=RED)
    d.rectangle([(bx - 120) * S, (by - 34) * S, (bx + 130) * S, by * S], fill=(240, 242, 244))
    d.rectangle([(bx - 78) * S, (by - 66) * S, (bx + 84) * S, (by - 34) * S], fill=(250, 250, 250))
    for k in range(9):
        d.rectangle([(bx - 108 + k * 26) * S, (by - 25) * S, (bx - 92 + k * 26) * S, (by - 12) * S], fill=glass)
    for k in range(6):
        d.rectangle([(bx - 66 + k * 25) * S, (by - 58) * S, (bx - 50 + k * 25) * S, (by - 46) * S], fill=glass)
    d.rectangle([(bx - 14) * S, (by - 100) * S, (bx + 14) * S, (by - 66) * S], fill=RED)
    d.line([((bx - 190) * S, (by + 44) * S), ((bx + 200) * S, (by + 44) * S)], fill=(224, 242, 246), width=4 * S)
    for gx, gy, g in [(520, 210, 16), (566, 250, 12), (440, 262, 11)]:
        d.line([((gx - g) * S, (gy - g * 0.5) * S), (gx * S, gy * S), ((gx + g) * S, (gy - g * 0.5) * S)], fill=(80, 92, 104), width=3 * S)
    return finish(img, W, H)


# ───────────────────────── 17. unlock: a title deed freed from its chain ─────────────────────────

def style_unlock(p, rng, W=1600, H=900):
    """A title deed with a house on it, wrapped in a chain whose red padlock has just been opened, beside a stack
    of coins with a small key on top (mortgage release, liens, payoff and debt-clearance posts)."""
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    vgrad(d, [0, 0, W * S, H * S], p["bg"], mix(p["bg"], p["bg2"], 0.8))
    deco_circles(d, W, H, p, rng, 4)
    base = img.convert("RGBA")
    dark_bg = sum(p["bg"]) < 400
    ink, paper = p["ink"], p["light"]
    gold, gold_d = (232, 190, 96), (184, 138, 54)
    steel, steel_d, steel_l = (150, 160, 172), (92, 102, 116), (206, 214, 222)

    # the deed sheet, slightly turned
    dx0, dy0, dx1, dy1 = 250, 120, 1010, 760
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    ld = ImageDraw.Draw(lay)
    rrect(ld, [dx0 * S, dy0 * S, dx1 * S, dy1 * S], 14 * S, fill=paper)
    frame = p["b"]
    rrect(ld, [(dx0 + 22) * S, (dy0 + 22) * S, (dx1 - 22) * S, (dy1 - 22) * S], 8 * S, outline=frame, width=6 * S)
    rrect(ld, [(dx0 + 36) * S, (dy0 + 36) * S, (dx1 - 36) * S, (dy1 - 36) * S], 6 * S, outline=mix(paper, frame, 0.5), width=2 * S)
    ld.rounded_rectangle([(dx0 + 250) * S, (dy0 + 62) * S, (dx1 - 250) * S, (dy0 + 88) * S], radius=12 * S, fill=mix(paper, ink, 0.6))
    ld.rounded_rectangle([(dx0 + 310) * S, (dy0 + 104) * S, (dx1 - 310) * S, (dy0 + 118) * S], radius=6 * S, fill=mix(paper, ink, 0.25))
    # house picture on the deed
    fx0, fy0, fx1, fy1 = dx0 + 70, dy0 + 150, dx0 + 400, dy0 + 430
    vgrad(ld, [fx0 * S, fy0 * S, fx1 * S, fy1 * S], mix(p["b"], paper, 0.45), mix(p["a"], paper, 0.6))
    ld.rectangle([fx0 * S, (fy1 - 46) * S, fx1 * S, fy1 * S], fill=mix(p["b"], (92, 140, 96), 0.6))
    hx0, hx1, hy0, hy1 = fx0 + 78, fx0 + 252, fy0 + 120, fy1 - 30
    ld.rectangle([hx0 * S, hy0 * S, hx1 * S, hy1 * S], fill=(250, 240, 222))
    ld.polygon([((hx0 - 26) * S, hy0 * S), ((hx0 + hx1) / 2 * S, (fy0 + 38) * S), ((hx1 + 26) * S, hy0 * S)], fill=RED)
    for wx in (hx0 + 18, hx1 - 58):
        ld.rectangle([wx * S, (hy0 + 28) * S, (wx + 40) * S, (hy0 + 66) * S], fill=p["glass"])
    ld.rectangle([(hx0 + 68) * S, (hy1 - 74) * S, (hx0 + 106) * S, hy1 * S], fill=shade(p["c"], 0.7) if sum(p["c"]) < 600 else ink)
    # text rows and a plot sketch beside the picture
    for k in range(7):
        y = fy0 + 6 + k * 40
        w = 230 - (k * 37) % 90
        ld.rounded_rectangle([(fx1 + 34) * S, y * S, (fx1 + 34 + w) * S, (y + 15) * S], radius=7 * S, fill=mix(paper, ink, 0.5 if k in (0, 4) else 0.2))
    for k in range(3):
        y = fy1 + 40 + k * 32
        ld.rounded_rectangle([fx0 * S, y * S, (dx1 - 90 - k * 110) * S, (y + 13) * S], radius=6 * S, fill=mix(paper, ink, 0.18))
    lay = lay.rotate(4, resample=Image.BICUBIC, center=((dx0 + dx1) / 2 * S, (dy0 + dy1) / 2 * S))
    soft_shadow(base, lay, (20, 28), 24, 120)

    # chain links along a path (each second link seen edge-on)
    def chain(points):
        lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
        n = len(points)
        for i in range(n):
            x, y, ang = points[i]
            tile = Image.new("RGBA", (150 * S, 150 * S), (0, 0, 0, 0))
            td = ImageDraw.Draw(tile)
            c = 75
            if i % 2 == 0:
                td.rounded_rectangle([(c - 44) * S, (c - 25) * S, (c + 44) * S, (c + 25) * S], radius=25 * S, outline=steel_d, width=16 * S)
                td.rounded_rectangle([(c - 42) * S, (c - 23) * S, (c + 42) * S, (c + 23) * S], radius=23 * S, outline=steel, width=10 * S)
                td.line([((c - 22) * S, (c - 19) * S), ((c + 22) * S, (c - 19) * S)], fill=steel_l, width=4 * S)
            else:
                td.rounded_rectangle([(c - 40) * S, (c - 9) * S, (c + 40) * S, (c + 9) * S], radius=9 * S, fill=steel_d)
                td.rounded_rectangle([(c - 36) * S, (c - 6) * S, (c + 36) * S, (c + 2) * S], radius=4 * S, fill=steel_l)
            tile = tile.rotate(-ang, resample=Image.BICUBIC)
            lay.alpha_composite(tile, (int(x * S - tile.width / 2), int(y * S - tile.height / 2)))
        soft_shadow(base, lay, (8, 14), 9, 130)

    def path(fn, count):
        pts = []
        for i in range(count):
            t = i / (count - 1)
            x, y = fn(t)
            x2, y2 = fn(min(1, t + 0.01))
            x1, y1 = fn(max(0, t - 0.01))
            pts.append((x, y, math.degrees(math.atan2(y2 - y1, x2 - x1))))
        return pts

    # upper chain runs over the deed to the lock; lower chain has dropped to the desk
    chain(path(lambda t: (150 + 960 * t, 640 - 250 * t + 70 * math.sin(math.pi * t)), 17))
    chain(path(lambda t: (190 + 800 * t, 800 + 26 * math.sin(2.2 * math.pi * t)), 14))

    # the open padlock
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    kd = ImageDraw.Draw(lay)
    lx, ly = 1165, 420
    # shackle: right leg still in the body, left leg swung up and free
    sh = Image.new("RGBA", base.size, (0, 0, 0, 0))
    sd = ImageDraw.Draw(sh)
    sd.arc([(lx - 88) * S, (ly - 235) * S, (lx + 88) * S, (ly - 59) * S], 180, 360, fill=steel_d, width=36 * S)
    sd.arc([(lx - 83) * S, (ly - 230) * S, (lx + 83) * S, (ly - 64) * S], 180, 360, fill=steel_l, width=14 * S)
    for x0, y1 in ((lx - 88, ly - 70), (lx + 52, ly + 30)):
        sd.rectangle([x0 * S, (ly - 150) * S, (x0 + 36) * S, y1 * S], fill=steel_d)
        sd.rectangle([(x0 + 5) * S, (ly - 150) * S, (x0 + 19) * S, y1 * S], fill=steel_l)
    sh = sh.rotate(-16, resample=Image.BICUBIC, center=((lx + 70) * S, ly * S))
    lay.alpha_composite(sh)
    rrect(kd, [(lx - 130) * S, (ly - 8) * S, (lx + 130) * S, (ly + 214) * S], 30 * S, fill=shade(RED, 0.72))
    rrect(kd, [(lx - 130) * S, (ly - 8) * S, (lx + 130) * S, (ly + 196) * S], 30 * S, fill=RED)
    rrect(kd, [(lx - 108) * S, (ly + 12) * S, (lx - 84) * S, (ly + 170) * S], 12 * S, fill=mix(RED, (255, 255, 255), 0.35))
    kd.ellipse([(lx - 28) * S, (ly + 56) * S, (lx + 28) * S, (ly + 112) * S], fill=ink)
    kd.polygon([((lx - 12) * S, (ly + 100) * S), ((lx + 12) * S, (ly + 100) * S), ((lx + 20) * S, (ly + 156) * S), ((lx - 20) * S, (ly + 156) * S)], fill=ink)
    soft_shadow(base, lay, (16, 22), 18, 130)

    # coin stacks and a small key
    lay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    cd = ImageDraw.Draw(lay)
    for x0, n in ((1090, 3), (1210, 6), (1330, 4)):
        for k in range(n):
            y = 800 - k * 24
            cd.ellipse([x0 * S, (y - 2) * S, (x0 + 108) * S, (y + 32) * S], fill=gold_d)
            cd.ellipse([x0 * S, (y - 12) * S, (x0 + 108) * S, (y + 22) * S], fill=gold)
        top = 800 - (n - 1) * 24
        cd.ellipse([(x0 + 18) * S, (top - 6) * S, (x0 + 90) * S, (top + 16) * S], outline=gold_d, width=4 * S)
    soft_shadow(base, lay, (10, 12), 10, 100)
    lay = Image.new("RGBA", (300 * S, 130 * S), (0, 0, 0, 0))
    kd = ImageDraw.Draw(lay)
    key = p["a"] if not dark_bg else (244, 214, 140)
    if not dark_bg:
        key = shade(gold_d, 0.9)
    kd.ellipse([10 * S, 24 * S, 92 * S, 106 * S], fill=key)
    kd.ellipse([36 * S, 50 * S, 66 * S, 80 * S], fill=(0, 0, 0, 0))
    kd.rectangle([86 * S, 56 * S, 270 * S, 74 * S], fill=key)
    for x, h in ((206, 26), (236, 34)):
        kd.rectangle([x * S, 74 * S, (x + 16) * S, (74 + h) * S], fill=key)
    lay = lay.rotate(24, resample=Image.BICUBIC, expand=True)
    full = Image.new("RGBA", base.size, (0, 0, 0, 0))
    full.paste(lay, (1290 * S, 170 * S), lay)
    soft_shadow(base, full, (10, 14), 10, 100)
    return finish(base.convert("RGB"), W, H)


# ───────────────────────── 18. marina: apartment towers, a coastal park and moored yachts ─────────────────────────

def style_marina(p, rng, W=1600, H=900):
    """Apartment towers behind a green coastal strip, a red articulated bus on the road and a marina with moored yachts
    (made for the Beylikdüzü guide; generic, no real building or operator)."""
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)

    def poly(pts, col):
        d.polygon([(x * S, y * S) for x, y in pts], fill=col)

    def rect(x0, y0, x1, y1, col):
        d.rectangle([x0 * S, y0 * S, x1 * S, y1 * S], fill=col)

    ground = 500
    vgrad(d, [0, 0, W * S, ground * S], mix(p["bg2"], (120, 176, 214), 0.45), mix(p["light"], (255, 226, 190), 0.45))
    sx = rng.uniform(0.78, 0.86) * W
    d.ellipse([(sx - 58) * S, 74 * S, (sx + 58) * S, 190 * S], fill=(255, 232, 176))
    for cx, cy, s in [(300, 118, 1.0), (760, 82, 0.7), (1130, 150, 0.8)]:
        for dx, r in [(-52, 22), (-16, 34), (26, 28), (58, 18)]:
            d.ellipse([(cx + (dx - r) * s) * S, (cy - r * s) * S, (cx + (dx + r) * s) * S, (cy + r * s) * S], fill=mix(p["light"], (255, 255, 255), 0.6))
        rect(cx - 66 * s, cy + 2 * s, cx + 72 * s, cy + 22 * s, mix(p["light"], (255, 255, 255), 0.6))
    # far row of towers, pale
    x = -20
    while x < W + 20:
        w, h = rng.uniform(58, 96), rng.uniform(110, 230)
        rect(x, ground - h, x + w, ground, mix(p["bg2"], (150, 172, 192), 0.55))
        x += w + rng.uniform(6, 26)
    # near compounds: balconied blocks in three heights
    walls = [mix(p["light"], (255, 255, 255), 0.4), mix(p["a"], (255, 250, 240), 0.55), mix(p["c"], (244, 240, 232), 0.68)]
    glass = mix(p["glass"], (70, 110, 140), 0.35)
    x = 36
    k = 0
    while x < W - 120:
        w = rng.choice([104, 120, 136])
        h = [330, 250, 290, 360, 230, 300][k % 6] + rng.uniform(-14, 14)
        wall = walls[k % 3]
        top = ground - h
        rect(x, top, x + w, ground, wall)
        rect(x + w - 16, top, x + w, ground, shade(wall, 0.88))
        rect(x - 5, top - 9, x + w + 5, top, shade(wall, 0.72))
        rect(x + w * 0.36, top - 30, x + w * 0.64, top - 9, shade(wall, 0.82))
        cols = 3
        step = (w - 30) / cols
        y = top + 18
        while y < ground - 34:
            for c in range(cols):
                wx = x + 11 + c * step
                lit = rng.random() < 0.13
                rect(wx, y, wx + step - 9, y + 16, (255, 220, 140) if lit else glass)
            d.line([((x + 7) * S, (y + 20) * S), ((x + w - 20) * S, (y + 20) * S)], fill=shade(wall, 0.66), width=2 * S)
            y += 30
        x += w + rng.uniform(20, 44)
        k += 1
    # road with a red articulated bus
    rect(0, ground, W, ground + 46, mix((84, 90, 98), p["ink"], 0.12))
    for i in range(0, W, 74):
        rect(i, ground + 22, i + 38, ground + 25, (232, 232, 226))
    bx, by = 520, ground + 32
    for ox, ln in [(0, 150), (164, 128)]:
        rrect(d, [(bx + ox) * S, (by - 48) * S, (bx + ox + ln) * S, by * S], 9 * S, fill=RED)
        rect(bx + ox + 8, by - 40, bx + ox + ln - 8, by - 20, (214, 232, 240))
        for q in range(1, 5):
            rect(bx + ox + 8 + q * (ln - 16) / 5 - 2, by - 40, bx + ox + 8 + q * (ln - 16) / 5 + 2, by - 20, RED)
        rect(bx + ox, by - 14, bx + ox + ln, by - 10, (255, 255, 255))
        for wx in (26, ln - 28):
            d.ellipse([(bx + ox + wx - 11) * S, (by - 11) * S, (bx + ox + wx + 11) * S, (by + 11) * S], fill=(28, 28, 32))
            d.ellipse([(bx + ox + wx - 4) * S, (by - 4) * S, (bx + ox + wx + 4) * S, (by + 4) * S], fill=(190, 190, 194))
    rect(bx + 148, by - 42, bx + 166, by - 6, (60, 60, 66))
    # green coastal strip with trees and a path
    grass = mix((122, 166, 104), p["b"], 0.15)
    rect(0, ground + 46, W, ground + 128, grass)
    poly([(0, ground + 98), (420, ground + 84), (900, ground + 100), (1600, ground + 82), (1600, ground + 98), (900, ground + 116), (420, ground + 100), (0, ground + 114)], mix((236, 222, 190), p["bg"], 0.3))
    for i in range(27):
        tx = 24 + i * 60 + rng.uniform(-14, 14)
        ty = ground + 92 + rng.uniform(-8, 8)
        r = rng.uniform(19, 28)
        col = rng.choice([(58, 116, 72), (74, 134, 82), (46, 102, 66)])
        rect(tx - 3, ty - r * 0.4, tx + 3, ty + 8, (104, 78, 54))
        d.ellipse([(tx - r) * S, (ty - r * 2.1) * S, (tx + r) * S, (ty - r * 0.2) * S], fill=col)
        d.ellipse([(tx - r * 0.62) * S, (ty - r * 2.0) * S, (tx + r * 0.3) * S, (ty - r * 1.05) * S], fill=shade(col, 1.16))
    # stone quay and water
    rect(0, ground + 128, W, ground + 148, mix((206, 200, 188), p["bg2"], 0.25))
    rect(0, ground + 146, W, ground + 152, (136, 130, 120))
    vgrad(d, [0, (ground + 152) * S, W * S, H * S], mix((66, 150, 172), p["c"], 0.18), mix((14, 72, 104), p["ink"], 0.12))
    for _ in range(70):
        y = rng.uniform(ground + 162, 884)
        lx = rng.uniform(-30, W)
        d.line([(lx * S, y * S), ((lx + rng.uniform(24, 110)) * S, y * S)], fill=(150, 206, 218), width=2 * S)

    def yacht(cx, cy, s, hull, sail=False):
        mast = 170 * s
        # reflection
        for q in range(5):
            wq = 58 * s * (1 - q * 0.16)
            d.line([((cx - wq) * S, (cy + (26 + q * 7) * s) * S), ((cx + wq) * S, (cy + (26 + q * 7) * s) * S)], fill=mix(hull, (40, 120, 146), 0.55), width=max(2, int(3 * s)) * S)
        d.line([(cx * S, (cy - mast) * S), (cx * S, cy * S)], fill=(238, 238, 236), width=max(2, int(5 * s)) * S)
        d.line([(cx * S, (cy - mast) * S), ((cx + 74 * s) * S, (cy - 2) * S)], fill=(214, 218, 222), width=S)
        d.line([(cx * S, (cy - mast) * S), ((cx - 68 * s) * S, (cy - 2) * S)], fill=(214, 218, 222), width=S)
        poly([(cx - 74 * s, cy), (cx + 84 * s, cy - 4 * s), (cx + 58 * s, cy + 24 * s), (cx - 60 * s, cy + 24 * s)], hull)
        poly([(cx - 71 * s, cy + 8 * s), (cx + 76 * s, cy + 5 * s), (cx + 72 * s, cy + 10 * s), (cx - 69 * s, cy + 13 * s)], RED)
        poly([(cx - 34 * s, cy), (cx - 26 * s, cy - 18 * s), (cx + 26 * s, cy - 18 * s), (cx + 44 * s, cy - 2 * s)], (246, 246, 244))
        rect(cx - 18 * s, cy - 13 * s, cx + 20 * s, cy - 6 * s, glass)
        if sail:
            poly([(cx + 5 * s, cy - mast * 0.94), (cx + 5 * s, cy - 24 * s), (cx + 66 * s, cy - 24 * s)], (255, 255, 255))
            poly([(cx - 5 * s, cy - mast * 0.86), (cx - 5 * s, cy - 24 * s), (cx - 52 * s, cy - 24 * s)], mix(p["a"], (255, 255, 255), 0.35))
        else:
            rect(cx + 2 * s, cy - 30 * s, cx + 58 * s, cy - 23 * s, mix(p["glass"], (40, 70, 110), 0.4))

    # two floating piers with moored yachts, then one under sail in front
    wood = mix((190, 154, 112), p["bg2"], 0.15)
    for py, x0, x1 in [(ground + 206, 90, 1130), (ground + 292, 560, 1600)]:
        rect(x0, py, x1, py + 12, wood)
        rect(x0, py + 12, x1, py + 17, shade(wood, 0.7))
        for q in range(int((x1 - x0) / 80) + 1):
            rect(x0 + q * 80, py - 8, x0 + 6 + q * 80, py + 24, shade(wood, 0.58))
    for i, cx in enumerate([190, 356, 522, 688, 854, 1020]):
        yacht(cx, ground + 196, 0.82 + 0.05 * (i % 3), [(250, 250, 250), (34, 58, 92), (250, 250, 250)][i % 3])
    for i, cx in enumerate([690, 900, 1110, 1320, 1530]):
        yacht(cx, ground + 280, 1.06 + 0.05 * (i % 2), [(34, 58, 92), (250, 250, 250)][i % 2])
    yacht(300, ground + 330, 1.35, (250, 250, 250), sail=True)
    return finish(img, W, H)


# ───────────────────────── 19. shared plot (one parcel, several owners) ─────────────────────────

def style_shared_plot(p, rng, W=1600, H=900):
    img = new(W, H, p["bg"])
    d = ImageDraw.Draw(img)
    vgrad(d, (0, 0, W * S, H * S), mix(p["bg"], p["light"], 0.25), p["bg2"])
    deco_circles(d, W, H, p, rng, n=4)
    ox, oy, ux, uy, depth = 800, 235, 0.86, 0.43, 74  # isometric projection of a 560 x 560 parcel

    def iso(x, y, z=0.0):
        return ((ox + (x - y) * ux) * S, (oy + (x + y) * uy - z) * S)

    sh = Image.new("RGBA", img.size, (0, 0, 0, 0))
    ImageDraw.Draw(sh).polygon([iso(-20, -20, -depth - 46), iso(620, -20, -depth - 46), iso(620, 620, -depth - 46), iso(-20, 620, -depth - 46)], fill=(0, 0, 0, 80))
    sh = sh.filter(ImageFilter.GaussianBlur(26 * S))
    img.paste(sh, (0, 0), sh)
    d = ImageDraw.Draw(img)
    greens = [(136, 170, 92), (108, 146, 84), (176, 184, 104), (92, 132, 82), (156, 178, 116)]
    soil = (126, 88, 62)
    # (x0, y0, x1, y1): five unequal shares, drawn from the back to the front
    parts = [(0, 0, 330, 235), (360, 0, 600, 300), (0, 265, 180, 600), (210, 265, 330, 600), (360, 330, 600, 600)]
    pins = [p["a"], (214, 74, 60), (64, 118, 170), (240, 240, 236), (240, 178, 60)]
    for i, (x0, y0, x1, y1) in enumerate(parts):
        g = greens[i]
        d.polygon([iso(x0, y1), iso(x1, y1), iso(x1, y1, -depth), iso(x0, y1, -depth)], fill=shade(soil, 0.98))
        d.polygon([iso(x1, y0), iso(x1, y1), iso(x1, y1, -depth), iso(x1, y0, -depth)], fill=shade(soil, 0.74))
        d.polygon([iso(x0, y1), iso(x1, y1), iso(x1, y1, -16), iso(x0, y1, -16)], fill=shade(g, 0.82))
        d.polygon([iso(x1, y0), iso(x1, y1), iso(x1, y1, -16), iso(x1, y0, -16)], fill=shade(g, 0.66))
        d.polygon([iso(x0, y0), iso(x1, y0), iso(x1, y1), iso(x0, y1)], fill=g)
        if i % 2 == 0:  # crop rows on some shares
            for k in range(1, 9):
                y = y0 + (y1 - y0) * k / 9
                d.line([iso(x0 + 12, y), iso(x1 - 12, y)], fill=shade(g, 0.88), width=4 * S)
        for _ in range(4):  # small trees along the edges
            tx, ty = rng.choice([x0 + 22, x1 - 22]), rng.uniform(y0 + 24, y1 - 24)
            cx, cy = iso(tx, ty, 16)
            r = rng.uniform(13, 20) * S
            d.ellipse([cx - r, cy - r, cx + r, cy + r], fill=(56, 92, 56))
            d.ellipse([cx - r * 0.7, cy - r * 0.8, cx + r * 0.2, cy], fill=(84, 124, 72))
    # one dashed red line around the whole parcel
    ring = [(-34, -34), (634, -34), (634, 634), (-34, 634)]
    for (ax, ay), (bx, by) in zip(ring, ring[1:] + ring[:1]):
        for k in range(0, 26, 2):
            d.line([iso(ax + (bx - ax) * k / 26, ay + (by - ay) * k / 26), iso(ax + (bx - ax) * (k + 1.1) / 26, ay + (by - ay) * (k + 1.1) / 26)], fill=RED, width=9 * S)
    # one pin per owner, back to front
    for i, (x0, y0, x1, y1) in enumerate(parts):
        cx, cy = iso((x0 + x1) / 2, (y0 + y1) / 2)
        r = (46 if i != 3 else 36) * S
        d.ellipse([cx - r * 0.5, cy - r * 0.16, cx + r * 0.5, cy + r * 0.16], fill=shade(greens[i], 0.6))
        top = cy - r * 2.3
        d.polygon([(cx - r * 0.86, top + r * 0.5), (cx + r * 0.86, top + r * 0.5), (cx, cy)], fill=pins[i])
        d.ellipse([cx - r, top - r, cx + r, top + r], fill=pins[i])
        d.ellipse([cx - r * 0.42, top - r * 0.42, cx + r * 0.42, top + r * 0.42], fill=p["ink"])
    return finish(img, W, H)


STYLES = {
    "shared_plot": style_shared_plot,
    "marina": style_marina,
    "unlock": style_unlock,
    "forest_coast": style_forest_coast,
    "mountain_city": style_mountain_city,
    "seismic": style_seismic,
    "appraisal": style_appraisal,
    "floorplan": style_floorplan,
    "passport": style_passport,
    "facade": style_facade,
    "isometric": style_isometric,
    "aerial_land": style_aerial_land,
    "chart": style_chart,
    "window": style_window,
    "coast": style_coast,
    "keys": style_keys,
    "route": style_route,
    "farmland": style_farmland,
    "construction": style_construction,
}
