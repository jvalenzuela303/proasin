"""Siluetas PNG con fondo transparente (recortadas al borde del producto) para los banners."""
import io
import sys
from PIL import Image
from rembg import remove

PHOTOS = {
    "IMG_7605": "prowax5l", "IMG_7606": "la200_5l", "IMG_7610": "cristalux5l", "IMG_7670": "jetclean5l", "IMG_7613": "clorohogar5l",
    "IMG_7674": "subeph", "IMG_7677": "tabletas", "IMG_7679": "algicida", "IMG_7672": "decantador",
    "IMG_7655": "jetclean1l", "IMG_7659": "brizol1l",
}
for src, name in PHOTOS.items():
    im = Image.open(f"Fotos productos JPG/{src}.jpg")
    im.draft("RGB", (1400, 1900))
    im = im.convert("RGB")
    im.thumbnail((1200, 1200))
    buf = io.BytesIO(); im.save(buf, "PNG")
    out = Image.open(io.BytesIO(remove(buf.getvalue()))).convert("RGBA")
    out = out.crop(out.getbbox())
    out.save(f"build/cutouts/{name}.png")
    print(name, out.size, flush=True)
