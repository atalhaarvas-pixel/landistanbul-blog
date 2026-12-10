#!/usr/bin/env python3
"""Render a motion-video scene page to MP4 (HyperFrames-style: the page exposes window.render(t), we step the
clock frame by frame, take JPEG screenshots and pipe them to ffmpeg, then mux the voice).

The scene page must contain the placeholder __CAP__ (replaced by the captions JSON) and define render(t)
deterministically (no timers, no Date.now, no CSS transitions/animations). Keep it in tools/social/motion/ so
relative asset paths (../assets/math-logo-white.png) resolve.

Usage: python3 render.py scene.html cap.json voice.wav out.mp4 [--fps 30] [--stills 2,10,20]
--stills only writes those frames as JPEGs next to out.mp4 (look at them before the full render).
Duration = voice length. Output 1080x1920, H.264 CRF 18 veryfast, AAC 160k, faststart.
"""
import argparse, json, os, pathlib, subprocess, sys
from playwright.sync_api import sync_playwright
ap = argparse.ArgumentParser()
ap.add_argument("html"); ap.add_argument("cap"); ap.add_argument("voice"); ap.add_argument("out")
ap.add_argument("--fps", type=int, default=30); ap.add_argument("--stills", default="")
a = ap.parse_args()
html = pathlib.Path(a.html).resolve()
page = html.with_name(".render-" + html.name)
page.write_text(html.read_text(encoding="utf-8").replace("__CAP__", pathlib.Path(a.cap).read_text(encoding="utf-8")), encoding="utf-8")
dur = float(subprocess.check_output(["ffprobe", "-v", "error", "-show_entries", "format=duration", "-of", "csv=p=0", a.voice]).decode().strip())
out = pathlib.Path(a.out).resolve(); tmp = out.with_name(out.stem + ".tmp.mp4")
try:
    with sync_playwright() as p:
        b = p.chromium.launch(); pg = b.new_page(viewport={"width": 1080, "height": 1920})
        pg.goto(page.as_uri()); pg.wait_for_timeout(800)
        if a.stills:
            for t in [float(x) for x in a.stills.split(",")]:
                pg.evaluate(f"render({t})")
                pg.screenshot(path=str(out.with_name(f"{out.stem}-still-{t}.jpg")), type="jpeg", quality=85)
            print("stills written"); b.close(); sys.exit(0)
        ff = subprocess.Popen(["ffmpeg", "-y", "-v", "error", "-f", "image2pipe", "-framerate", str(a.fps), "-c:v", "mjpeg", "-i", "-",
                               "-i", a.voice, "-c:v", "libx264", "-preset", "veryfast", "-crf", "18", "-pix_fmt", "yuv420p",
                               "-c:a", "aac", "-b:a", "160k", "-shortest", "-movflags", "+faststart", str(tmp)], stdin=subprocess.PIPE)
        for i in range(int(dur * a.fps)):
            pg.evaluate(f"render({i / a.fps})")
            ff.stdin.write(pg.screenshot(type="jpeg", quality=92))
        b.close()
        ff.stdin.close()
        if ff.wait() != 0: sys.exit("ffmpeg failed")
    os.replace(tmp, out); print(f"rendered {out} ({dur:.1f} s)")
finally:
    page.unlink(missing_ok=True)
