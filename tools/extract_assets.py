"""Ambil aset gambar (logo, foto, logo sertifikasi) dari PNG desain HRD.

Desain berukuran 2x (lebar 2880 px = 1440 px tampilan). Teks yang menempel di
foto hero dan panel pendaftaran dihapus dengan inpainting difusi sederhana
(numpy), lalu area itu ditimpa teks HTML asli di tema, jadi bekasnya tidak
terlihat.

Pemakaian:  python tools/extract_assets.py
Input:      design-ref/design-1.1.png, design-1.2.png, design-1.3.png (tidak di-commit)
Output:     fresh-consultant/assets/img/*
"""

from __future__ import annotations

from pathlib import Path

import numpy as np
from PIL import Image, ImageFilter

ROOT = Path(__file__).resolve().parent.parent
REF = ROOT / "design-ref"
OUT = ROOT / "fresh-consultant" / "assets" / "img"


def load(name: str) -> Image.Image:
    return Image.open(REF / name).convert("RGB")


def _box(arr: np.ndarray, r: int, axis: int) -> np.ndarray:
    """Box blur 1 dimensi (rata-rata jendela 2r+1) memakai cumulative sum."""
    pad = [(0, 0)] * arr.ndim
    pad[axis] = (r + 1, r)
    c = np.cumsum(np.pad(arr, pad, mode="edge"), axis=axis)
    n = arr.shape[axis]
    hi = np.take(c, np.arange(2 * r + 1, 2 * r + 1 + n), axis=axis)
    lo = np.take(c, np.arange(0, n), axis=axis)
    return (hi - lo) / (2 * r + 1)


def _blur(arr: np.ndarray, radius: float) -> np.ndarray:
    """Pendekatan Gaussian blur: box blur 3x pada sumbu x dan y."""
    r = max(1, int(radius))
    out = arr.astype(np.float32)
    for _ in range(3):
        out = _box(_box(out, r, 0), r, 1)
    return out


def inpaint(img: Image.Image, mask: np.ndarray, iterations: int = 0) -> Image.Image:
    """Isi area ber-mask dengan normalized convolution bertingkat.

    Warna diambil hanya dari piksel di luar mask (blur(gambar*diketahui) /
    blur(diketahui)), dari radius kecil ke besar, supaya area lebar tetap terisi
    warna sekitar tanpa bekas huruf.
    """
    a = np.asarray(img).astype(np.float32)
    m = mask.astype(bool)
    known = (~m).astype(np.float32)
    out = a.copy()
    filled = ~m
    for radius in (4, 8, 16, 32, 64):
        num = _blur(a * known[:, :, None], radius)
        den = _blur(known, radius)[:, :, None]
        est = num / np.maximum(den, 1e-6)
        take = (~filled) & (den[:, :, 0] > 0.15)
        out[take] = est[take]
        filled |= take
    out[~filled] = est[~filled]
    res = Image.fromarray(out.clip(0, 255).astype(np.uint8))
    # Tambahkan sedikit noise agar area isian tidak terlihat terlalu mulus.
    noise = np.random.default_rng(7).normal(0, 2.0, out.shape)
    noisy = (out + noise * m[:, :, None]).clip(0, 255).astype(np.uint8)
    del res
    return Image.fromarray(noisy)


def text_mask(img: Image.Image, boxes: list[tuple[int, int, int, int]], thresh: int = 150, grow: int = 6,
              solid: list[tuple[int, int, int, int]] | None = None) -> np.ndarray:
    """Mask piksel terang (teks putih) di dalam kotak-kotak tertentu + kotak padat."""
    a = np.asarray(img).astype(np.int32)
    lum = a.mean(axis=2)
    mask = np.zeros(lum.shape, dtype=bool)
    for x0, y0, x1, y1 in boxes:
        region = lum[y0:y1, x0:x1] > thresh
        mask[y0:y1, x0:x1] |= region
    for x0, y0, x1, y1 in solid or []:
        mask[y0:y1, x0:x1] = True
    m = Image.fromarray((mask * 255).astype(np.uint8)).filter(ImageFilter.MaxFilter(grow * 2 + 1))
    return np.asarray(m) > 0


def transparent(img: Image.Image, bg: tuple[int, int, int], tol: int = 60) -> Image.Image:
    """Ubah latar polos jadi transparan (alpha menurut jarak warna ke latar)."""
    a = np.asarray(img).astype(np.int32)
    dist = np.sqrt(((a - np.array(bg)) ** 2).sum(axis=2))
    alpha = np.clip(dist / tol, 0, 1) * 255
    rgba = np.dstack([a, alpha]).astype(np.uint8)
    return Image.fromarray(rgba, "RGBA")


def save_jpg(img: Image.Image, name: str, width: int | None = None, q: int = 82) -> None:
    if width and img.width > width:
        img = img.resize((width, round(img.height * width / img.width)), Image.LANCZOS)
    img.save(OUT / name, "JPEG", quality=q, optimize=True, progressive=True)
    print("ok", name, img.size)


def save_png(img: Image.Image, name: str, width: int | None = None) -> None:
    if width and img.width > width:
        img = img.resize((width, round(img.height * width / img.width)), Image.LANCZOS)
    img.save(OUT / name, "PNG", optimize=True)
    print("ok", name, img.size)


def main() -> None:
    OUT.mkdir(parents=True, exist_ok=True)
    d11, d12, d13 = load("design-1.1.png"), load("design-1.2.png"), load("design-1.3.png")

    # 1) Foto hero halaman Program Pelatihan (tanpa menu, logo, dan judul).
    hero = d11.crop((0, 0, 2880, 1296))
    mask = text_mask(
        hero,
        boxes=[
            (150, 16, 430, 160),     # logo
            (520, 56, 1830, 124),    # menu
            (2310, 48, 2394, 130),   # ikon cari
            (150, 640, 520, 706),    # "Program Pelatihan"
            (210, 700, 1560, 892),   # judul
        ],
        solid=[(2436, 40, 2728, 136), (150, 722, 192, 880)],  # tombol & garis aksen
    )
    save_jpg(inpaint(hero, mask), "hero-pelatihan.jpg", width=1920)

    # 2) Foto kartu & detail pelatihan (dua pekerja di depan gedung).
    photo = d12.crop((1740, 388, 2716, 1100))
    save_jpg(photo, "pelatihan-default.jpg", width=976)
    save_jpg(photo, "pelatihan-thumb.jpg", width=320)

    # 3) Panel kiri form pendaftaran (tanpa judul & subjudul).
    panel = d13.crop((162, 396, 916, 1456))
    pmask = text_mask(panel, boxes=[(40, 40, 600, 320)], thresh=170, grow=5)
    save_jpg(inpaint(panel, pmask, iterations=300), "daftar-panel.jpg")

    # 4) Logo warna (header) & logo putih (footer).
    logo = d12.crop((150, 14, 424, 160))
    save_png(transparent(logo, (255, 255, 255), tol=90), "logo-fresh.png")
    flogo = d11.crop((150, 5734 + 150, 424, 5734 + 300))
    save_png(transparent(flogo, (0, 13, 39), tol=90), "logo-fresh-white.png")

    # 5) Logo sertifikasi di footer.
    base = 5734
    save_png(d11.crop((160, base + 666, 440, base + 762)), "badge-alpk3.png")
    save_png(d11.crop((512, base + 666, 608, base + 762)), "badge-iso-9001.png")
    save_png(d11.crop((624, base + 666, 720, base + 762)), "badge-iso-45001.png")


if __name__ == "__main__":
    main()
