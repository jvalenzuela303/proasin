# tools/process_images.py
import argparse
import io
import pathlib
from PIL import Image

SRC = pathlib.Path("Fotos productos JPG")
OUT = pathlib.Path("build/images")
BG = (251, 251, 251)  # #FBFBFB
MAX_SIDE = 1200


def process(path, cutout):
    im = Image.open(path).convert("RGB")
    im.thumbnail((MAX_SIDE, MAX_SIDE))
    if cutout:
        from rembg import remove
        rgba = Image.open(io.BytesIO(remove(_to_png(im)))).convert("RGBA")
        canvas = Image.new("RGB", rgba.size, BG)
        canvas.paste(rgba, mask=rgba.split()[3])
        im = canvas
    out = OUT / (path.stem + ".webp")
    im.save(out, "WEBP", quality=80, method=6)
    return out


def _to_png(im):
    buf = io.BytesIO()
    im.save(buf, "PNG")
    return buf.getvalue()


if __name__ == "__main__":
    ap = argparse.ArgumentParser()
    ap.add_argument("--cutout", action="store_true", help="quitar fondo con rembg")
    ap.add_argument("--limit", type=int, default=0)
    a = ap.parse_args()
    OUT.mkdir(parents=True, exist_ok=True)
    files = sorted(SRC.glob("*.jpg"))
    if a.limit:
        files = files[: a.limit]
    for f in files:
        o = process(f, a.cutout)
        print(o, o.stat().st_size // 1024, "KB")
