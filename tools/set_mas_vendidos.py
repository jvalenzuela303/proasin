"""Etiqueta 'mas-vendidos', reseña (short_description) y OFERTAS DE EJEMPLO (meta _oferta_ejemplo) para productos elegidos."""
import sys

sys.path.insert(0, "tools")
from wp import WP

# nombre exacto -> (descuento de ejemplo, reseña basada en la etiqueta del producto)
ITEMS = {
    "Cera líquida Pro-Wax Brillo Intenso": (0.15,
        "Cera líquida con ceras naturales y sintéticas que deja brillo intenso y dureza. "
        "Sirve para pisos de flexit, linóleo, baldosas, mármol, piedra y cerámica."),
    "LA-200 Desengrasante industrial": (0.10,
        "Limpiador alcalino con solventes acuosolubles para trabajos pesados. "
        "Pensado para sacar grasa y suciedad de cocinas, campanas y sistemas de ventilación."),
    "Cloro Hogar": (0.20,
        "Cloro para proteger la higiene del hogar: elimina gérmenes y bacterias. "
        "Se vende en bidón de 5 L y botella de 1 L."),
    "Brizol Lavalozas concentrado": (0.15,
        "Detergente líquido concentrado para el lavado manual de loza, vajilla y utensilios de cocina. "
        "Rinde más porque se diluye."),
    "Jet Clean Detergente de ropa": (0.10,
        "Detergente líquido para ropa de la línea Jet Clean, con fórmula pensada para rendir el doble que un detergente común."),
    "Cristalux Limpiavidrios": (0.20,
        "Limpiavidrios para ventanas y superficies de vidrio, en bidón de 5 L y botella de 1 L."),
}
MARK = [{"key": "_oferta_ejemplo", "value": "1"}]


def sale_price(regular, pct):
    x = int(float(regular) * (1 - pct))
    return str(max(x // 100 * 100 - 10, 90))


def main():
    w = WP.from_env()
    tags = {t["slug"]: t["id"] for t in w.get("/wc/v3/products/tags", per_page=100)}
    tag_id = tags.get("mas-vendidos") or w.post("/wc/v3/products/tags", {"name": "Más vendidos", "slug": "mas-vendidos"})["id"]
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
