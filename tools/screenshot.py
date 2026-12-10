"""Screenshot full-page halaman demo dengan Microsoft Edge headless.

Pemakaian:  python tools/screenshot.py [nama ...]
Hasil:      docs/screenshots/<nama>-<desktop|mobile>.png
"""

from __future__ import annotations

import subprocess
import tempfile
import time
import sys
from pathlib import Path

from PIL import Image

EDGE = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
BASE = "http://localhost:8081"
PROFILE = Path(tempfile.gettempdir()) / "edge-shot-profile"
OUT = Path(__file__).resolve().parent.parent / "docs" / "screenshots"
PAGES = {
    "beranda": "/",
    "pelatihan": "/pelatihan/",
    "detail": "/pelatihan/pembinaan-sertifikasi-tkbt-tingkat-2/",
    "daftar": "/pendaftaran-pelatihan/?program=21",
    "kontak": "/kontak/",
    "artikel": "/artikel/",
    "baca-artikel": "/apd-wajib-bekerja-di-ketinggian/",
    "aktivitas": "/aktivitas/",
    "tentang": "/tentang-kami/",
}
SIZES = {"desktop": (1440, 7000), "tablet": (768, 9000), "mobile": (390, 12000)}


def crop_bottom(path: Path) -> None:
    """Buang area putih kosong di bawah footer (baris yang rata-ratanya putih)."""
    import numpy as np
    img = Image.open(path).convert("RGB")
    a = np.asarray(img)[:, : int(img.width * 0.7)].astype(int).mean(axis=(1, 2))
    rows = np.where(np.abs(a - a[-1]) > 2)[0]  # baris yang berbeda dari latar kosong di bawah
    if len(rows):
        img.crop((0, 0, img.width, int(rows[-1]) + 1)).save(path, optimize=True)


def shoot(name: str, path: str, size: str) -> Path:
    OUT.mkdir(parents=True, exist_ok=True)
    w, h = SIZES[size]
    out = OUT / f"{name}-{size}.png"
    url = BASE + path
    if size == "mobile":
        # Edge headless punya lebar jendela minimum, jadi tampilan ponsel
        # dirender di dalam iframe selebar 390 px lalu dipotong.
        wrap = OUT / "_mobile.html"
        wrap.write_text(
            f'<!doctype html><body style="margin:0;background:#fff">'
            f'<iframe src="{url}" style="border:0;width:{w}px;height:{h}px;display:block"></iframe></body>',
            encoding="utf-8",
        )
        url = wrap.as_uri()
    out.unlink(missing_ok=True)
    for _attempt in range(2):
      subprocess.run(
        [EDGE, "--headless=new", "--disable-gpu", "--hide-scrollbars", f"--user-data-dir={PROFILE}", "--no-first-run", "--force-prefers-reduced-motion", f"--window-size={max(w, 600)},{h}",
         "--virtual-time-budget=20000", f"--screenshot={out}", url],
        check=True, capture_output=True, timeout=120,
      )
      for _ in range(60):
          if out.exists() and out.stat().st_size > 0:
              break
          time.sleep(0.5)
      if out.exists():
          break
    if size == "mobile":
        Image.open(out).crop((0, 0, w, h)).save(out)
        (OUT / "_mobile.html").unlink()
    crop_bottom(out)
    return out


if __name__ == "__main__":
    names = sys.argv[1:] or list(PAGES)
    for n in names:
        for s in SIZES:
            print(shoot(n, PAGES[n], s))
