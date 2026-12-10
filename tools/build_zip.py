"""Bungkus folder tema menjadi dist/fresh-consultant.zip (siap diunggah di Tampilan > Tema > Tambah Baru)."""
import pathlib, zipfile

ROOT = pathlib.Path(__file__).resolve().parent.parent
SRC = ROOT / 'fresh-consultant'
OUT = ROOT / 'dist' / 'fresh-consultant.zip'
SKIP = {'.DS_Store', 'Thumbs.db'}

OUT.parent.mkdir(exist_ok=True)
with zipfile.ZipFile(OUT, 'w', zipfile.ZIP_DEFLATED) as z:
    for f in sorted(SRC.rglob('*')):
        if f.is_file() and f.name not in SKIP and '__pycache__' not in f.parts:
            z.write(f, 'fresh-consultant/' + f.relative_to(SRC).as_posix())
print(OUT, round(OUT.stat().st_size / 1024), 'KB')
