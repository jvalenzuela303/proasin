"""Etiqueta 'favoritos', reseña (short_description) y OFERTAS DE EJEMPLO (meta _oferta_ejemplo) para la sección 'Los favoritos'."""
import sys

sys.path.insert(0, "tools")
from wp import WP
from set_mas_vendidos import MARK, sale_price

# nombre exacto -> (descuento de ejemplo, reseña basada en la etiqueta del producto)
ITEMS = {
    "Mantenedor de Pisos Kenmop": (0.10,
        "Mantenedor de pisos para la limpieza y mantención diaria, con aromas lavanda, vainilla, primavera y frutal."),
    "Jet Clean Detergente multiuso": (0.15,
        "Detergente multiuso de la línea Jet Clean, en bidón de 5 L y botella de 1 L."),
    "Car Clean Shampoo de auto": (0.20,
        "Shampoo para lavar el auto, de la línea Car Clean, en bidón de 5 L y botella de 1 L."),
    "Kensilk Silicona crema": (0.10,
        "Silicona en crema de la línea Kensilk para el cuidado del vehículo, en bidón de 5 L y botella de 1 L."),
    "Alcohol Gel": (0.15,
        "Alcohol gel para la higiene de manos, en bidón de 5 L y botella de 1 L."),
    "Clorysol Cloro en tabletas (disolución lenta)": (0.10,
        "Cloro en tabletas de disolución lenta para el tratamiento de piscinas, de la línea Clorysol."),
}


def main():
    w = WP.from_env()
    tags = {t["slug"]: t["id"] for t in w.get("/wc/v3/products/tags", per_page=100)}
    tag_id = tags.get("favoritos") or w.post("/wc/v3/products/tags", {"name": "Los favoritos", "slug": "favoritos"})["id"]
    by_name = {p["name"]: p for p in w.get("/wc/v3/products", per_page=100, status="publish")}
    for name, (pct, review) in ITEMS.items():
        p = by_name[name]
        w.put(f"/wc/v3/products/{p['id']}", {"tags": [{"id": tag_id}], "short_description": review, "meta_data": MARK})
        if p["type"] == "variable":
            for v in w.get(f"/wc/v3/products/{p['id']}/variations", per_page=50):
                w.put(f"/wc/v3/products/{p['id']}/variations/{v['id']}",
                      {"sale_price": sale_price(v["regular_price"], pct), "meta_data": MARK})
        else:
            w.put(f"/wc/v3/products/{p['id']}", {"sale_price": sale_price(p["regular_price"], pct)})
        print("ok:", p["id"], name, f"{int(pct*100)}%", flush=True)


if __name__ == "__main__":
    main()
