import pathlib
from PIL import Image, ImageChops

SRC = pathlib.Path("build/images")
OUT = pathlib.Path("build/square")
BG = (251, 251, 251)
SIZE = 1000
MARGIN = 0.07  # fracción del lado


def square(path):
    im = Image.open(path).convert("RGB")
    diff = ImageChops.difference(im, Image.new("RGB", im.size, BG)).convert("L").point(lambda v: 255 if v > 12 else 0)
    box = diff.getbbox() or (0, 0, *im.size)
    im = im.crop(box)
    inner = int(SIZE * (1 - 2 * MARGIN))
    im.thumbnail((inner, inner), Image.LANCZOS)
    canvas = Image.new("RGB", (SIZE, SIZE), BG)
    canvas.paste(im, ((SIZE - im.width) // 2, (SIZE - im.height) // 2))
    out = OUT / path.name
    canvas.save(out, "WEBP", quality=82, method=6)
    return out


if __name__ == "__main__":
    OUT.mkdir(parents=True, exist_ok=True)
    for f in sorted(SRC.glob("*.webp")):
        square(f)
    print(len(list(OUT.glob("*.webp"))), "imágenes")
