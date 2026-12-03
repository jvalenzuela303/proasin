"""Asigna PRECIOS DE EJEMPLO (CLP) y publica los productos. Marca todo con meta _precio_ejemplo=1."""
import json
import re
import sys

sys.path.insert(0, "tools")
from wp import WP

SIZE = {"5 L": 6990, "1 L": 1990, "750 ml": 2990, "500 ml": 2490, "300 ml": 2490, "250 ml": 2490}
FAMILY = [  # (fragmento del nombre, {tamaño: precio})
    ("Pro-Wax", {"5 L": 9990, "1 L": 2990}),
    ("Cera Piso Rojo", {"5 L": 8990, "1 L": 2490}),
    ("Kenmop", {"5 L": 7490, "1 L": 2190}),
    ("LA-200", {"5 L": 7990, "1 L": 2290}),
    ("Alcohol Gel", {"5 L": 8990, "1 L": 2490}),
    ("Cloro Hogar", {"5 L": 3990, "1 L": 990}),
]
CATEGORY = {
    "Piscinas": 8990, "Insecticidas y ambientadores": 3490, "Ropa: detergentes y suavizantes": 4990,
    "Cocina y lavalozas": 2990, "Cloros y desinfectantes": 2990, "Vidrios, muebles y multiuso": 2990,
}
MARK = [{"key": "_precio_ejemplo", "value": "1"}]


def size_of(text):
    m = re.search(r"(\d+(?:,\d+)?)\s?(L|ml)\b", text)
    return f"{m.group(1)} {m.group(2)}" if m else None


def price_for(name, label, category):
    size = size_of(label) or size_of(name)
    for frag, table in FAMILY:
        if frag in name and size in table:
            return table[size]
    if size in SIZE:
        return SIZE[size]
    return CATEGORY.get(category, 2990)


def main():
    w = WP.from_env()
    cats = {c["id"]: c["name"] for c in w.get("/wc/v3/products/categories", per_page=100)}
    out = []
    for p in w.get("/wc/v3/products", per_page=100, status="any"):
        cat = cats.get(p["categories"][0]["id"], "") if p["categories"] else ""
        if any(m["key"] == "_precio_ejemplo" for m in p["meta_data"]):
            print("ya tiene precio de ejemplo:", p["name"])
            continue
        if p["type"] == "variable":
            for v in w.get(f"/wc/v3/products/{p['id']}/variations", per_page=50):
                label = " ".join(a["option"] for a in v["attributes"])
                price = price_for(p["name"], label, cat)
                w.put(f"/wc/v3/products/{p['id']}/variations/{v['id']}",
                      {"regular_price": str(price), "stock_status": "instock", "meta_data": MARK})
                out.append({"id": p["id"], "variacion": v["id"], "nombre": p["name"], "opcion": label, "precio": price})
            w.put(f"/wc/v3/products/{p['id']}", {"status": "publish", "meta_data": MARK})
        else:
            price = price_for(p["name"], "", cat)
            w.put(f"/wc/v3/products/{p['id']}",
                  {"regular_price": str(price), "stock_status": "instock", "status": "publish", "meta_data": MARK})
            out.append({"id": p["id"], "nombre": p["name"], "precio": price})
        print("ok:", p["name"])
    json.dump(out, open("catalog/precios-ejemplo.json", "w"), ensure_ascii=False, indent=2)
    print("filas:", len(out))


if __name__ == "__main__":
    main()
