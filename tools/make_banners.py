"""Compone 3 ilustraciones de banner (producto sobre fondo transparente, con sombra suave)."""
import pathlib
from PIL import Image, ImageFilter

CUT = pathlib.Path("build/cutouts")
OUT = pathlib.Path("build/banners")
W, H, BASE = 1000, 560, 530

BANNERS = {
    "banner-1": [("prowax5l", 400, -300), ("la200_5l", 450, -140), ("cristalux5l", 420, 10), ("jetclean5l", 440, 160), ("clorohogar5l", 400, 310)],
    "banner-2": [("decantador", 380, -300), ("subeph", 410, -110), ("tabletas", 330, 60), ("algicida", 490, 220)],
    "banner-4": [("desod_rojo", 330, -400), ("cristalux5l", 430, -190), ("kenmop5l", 470, 20), ("jetclean5l", 440, 230), ("desod_amarillo", 340, 410)],
    "banner-3": [("jetclean1l", 400, -230), ("la200_5l", 500, 0), ("brizol1l", 400, 230)],
}


def paste_with_shadow(canvas, im, cx, base):
    w, h = im.size
    sh = Image.new("RGBA", canvas.size, (0, 0, 0, 0))
    ell = Image.new("RGBA", (int(w * 0.95), 26), (0, 0, 0, 120))
    sh.paste(ell, (cx - ell.width // 2, base - 12), ell)
    canvas.alpha_composite(sh.filter(ImageFilter.GaussianBlur(10)))
    canvas.alpha_composite(im, (cx - w // 2, base - h))


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    for name, items in BANNERS.items():
        canvas = Image.new("RGBA", (W, H), (0, 0, 0, 0))
        for cut, height, dx in items:
            im = Image.open(CUT / f"{cut}.png").convert("RGBA")
            im = im.resize((round(im.width * height / im.height), height), Image.LANCZOS)
            paste_with_shadow(canvas, im, W // 2 + dx, BASE)
        canvas.save(OUT / f"{name}.webp", "WEBP", quality=88, method=6)
        print(name, (OUT / f"{name}.webp").stat().st_size // 1024, "KB")


if __name__ == "__main__":
    main()
