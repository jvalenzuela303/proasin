"""Reseña (short_description) para los productos que aún tienen solo 'Marca: ...'. No sobrescribe reseñas existentes."""
import re
import sys

sys.path.insert(0, "tools")
from wp import WP

RESENAS = {
    "Kensilk Renovador de gomas": "Renovador de gomas de la línea Kensilk para el cuidado de los neumáticos del vehículo.",
    "Abrillantador 1 L": "Abrillantador de la línea División Industrial, en botella de 1 L.",
    "Cera Piso Rojo": "Cera para pisos en color rojo, en bidón de 5 L y botella de 1 L.",
    "Clorinda Ropa Color": "Quitamanchas sin cloro para ropa de color, con doble poder de remoción de manchas, en envase de 930 g.",
    "Cloro doméstico desinfectante 5 L": "Cloro doméstico desinfectante para proteger la higiene del hogar, en bidón de 5 L.",
    "Clorox Ropa Quitamanchas Blancos Intensos": "Quitamanchas para ropa blanca que remueve manchas y desinfecta.",
    "Clorox Ropa Sin Cloro Ultra Quitamanchas 4 en 1": "Ultra quitamanchas 4 en 1 sin cloro para el lavado de la ropa.",
    "Jabón Líquido 1 L": "Jabón líquido de la línea División Industrial, en botella de 1 L.",
    "Líquido Descalcificador 1 L": "Líquido descalcificador de la línea División Industrial, en botella de 1 L.",
    "Ácido Muriático 1 L": "Ácido muriático en botella de 1 L, de uso industrial. Manipular con los cuidados habituales de los productos químicos.",
    "Desodorante Líquido 1 L": "Desodorante líquido ambiental de la línea División Industrial, en botellas de 1 L de color rojo, naranja y amarillo.",
    "Killer Casa y Jardín": "Insecticida en aerosol Killer para casa y jardín, de 390 cm³.",
    "Killer Mata arañas y cucarachas": "Insecticida en aerosol Killer para arañas y cucarachas, de 390 cm³.",
    "Killer Mata moscas y mosquitos": "Insecticida en aerosol Killer para moscas, mosquitos y zancudos, de 390 cm³.",
    "Killer Mata todo insecto": "Insecticida en aerosol Killer para todo tipo de insectos, de 390 cm³.",
    "Poett Ambientador Frescura de lavanda": "Ambientador en aerosol Poett con frescura de lavanda.",
    "Sapolio Ambientador Coco Tropical": "Ambientador en aerosol Sapolio con aroma a coco tropical, que controla los malos olores.",
    "Sapolio Ambientador Manzana y Canela": "Ambientador en aerosol Sapolio con aroma a manzana y canela, que controla los malos olores.",
    "Clorysol Algicida piscinas": "Algicida para piscinas que mantiene el agua libre de algas, de la línea Clorysol.",
    "Clorysol Cloro granulado (disolución rápida)": "Cloro granulado de disolución rápida para piscinas, de la línea Clorysol.",
    "Clorysol Decantador clarificante granulado": "Decantador clarificante granulado para piscinas, de la línea Clorysol.",
    "Clorysol Sube pH granulado": "Granulado que aumenta el pH y la alcalinidad del agua de la piscina, de la línea Clorysol.",
    "Fuzol Color Plus suavizante": "Suavizante hipoalergénico en bolsa de 1 L que rinde hasta 12 lavados.",
    "Soft Classic suavizante 1 L": "Suavizante Soft Classic de 1 L para dejar la ropa suave y perfumada.",
    "Soft Piel sensible suavizante 1 L": "Suavizante Soft para piel sensible, de 1 L, para dejar la ropa suave y perfumada.",
}


def sin_resena(p):
    txt = re.sub(r"<[^>]+>", "", p["short_description"]).strip()
    return not txt or txt.startswith("Marca:")


def main():
    w = WP.from_env()
    by_name = {p["name"]: p for p in w.get("/wc/v3/products", per_page=100, status="publish")}
    faltan = [n for n in RESENAS if n not in by_name]
    if faltan:
        sys.exit(f"Productos no encontrados (no se cambió nada): {faltan}")
    hechos = 0
    for name, texto in RESENAS.items():
        p = by_name[name]
        if not sin_resena(p):
            print("ya tiene reseña, se respeta:", name, flush=True)
            continue
        w.put(f"/wc/v3/products/{p['id']}", {"short_description": texto})
        hechos += 1
        print("ok:", p["id"], name, flush=True)
    print("FIN:", hechos, "reseñas agregadas", flush=True)


if __name__ == "__main__":
    main()
