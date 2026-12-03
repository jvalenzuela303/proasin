"""Siluetas PNG adicionales para el banner 'Limpieza, frescura y bienestar'."""
import io
from PIL import Image
from rembg import remove

PHOTOS = {"IMG_7626": "kenmop5l", "IMG_7638": "desod_rojo", "IMG_7639": "desod_naranja", "IMG_7640": "desod_amarillo"}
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
print("FIN", flush=True)
