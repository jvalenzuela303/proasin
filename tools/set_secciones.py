"""Etiquetas, reseña (short_description) y OFERTAS DE EJEMPLO (meta _oferta_ejemplo) para tres secciones de la portada."""
import sys

sys.path.insert(0, "tools")
from wp import WP
from set_mas_vendidos import MARK, sale_price

SECCIONES = {
    ("detergentes-precio", "Tu detergente al mejor precio"): {
        "Popeye Detergente líquido hipoalergénico Matic": (0.15,
            "Detergente líquido hipoalergénico para lavadora, certificado dermatológicamente, en bolsa de repuesto."),
        "OMO Piel sensible 500 ml": (0.10,
            "Detergente concentrado para piel sensible, hipoalergénico, que se prepara para obtener hasta 3 L y rinde 60 lavados."),
        "Rinso Lirios y Rosas 500 ml": (0.15,
            "Detergente concentrado con fragancia de lirios y rosas por 72 horas. Se prepara para obtener 3 L y rinde 60 lavados."),
        "Ariel Doble Poder concentrado 1,8 L": (0.10,
            "Detergente líquido concentrado de doble poder en botella de 1,8 L, que rinde hasta 3,6 L."),
        "Máximo Detergente líquido 1 L": (0.20,
            "Detergente líquido de la marca Máximo, en botella de 1 L."),
    },
    ("superficies-impecables", "Para superficies impecables"): {
        "Cif Crema multiuso": (0.10,
            "Crema limpiadora multiuso Cif Bioactive para sacar la suciedad difícil de distintas superficies."),
        "Virginia LustraMuebles Vainilla 250 ml": (0.15,
            "Lustramuebles con brillo máximo y aroma a vainilla, en envase de 250 ml."),
        "Virginia LustraMuebles Lavanda 250 ml": (0.15,
            "Lustramuebles con brillo máximo y aroma a lavanda, en envase de 250 ml."),
        "Fuzol Ultra Power Cocina 750 ml": (0.20,
            "Limpiador líquido antigrasa para la cocina que limpia y desengrasa sin esfuerzo, en repuesto de 750 ml."),
        "Atrapa Polvo 1 L": (0.10,
            "Atrapa polvo para muebles y superficies, de la línea División Industrial, en botella de 1 L."),
        "Shampoo de Alfombra": (0.10,
            "Shampoo para la limpieza de alfombras, en bidón de 5 L y botella de 1 L."),
    },
    ("bano-y-cocina", "Baño y Cocina"): {
        "Aqualimp Cloro Gel 5 L": (0.10,
            "Cloro gel de línea profesional en bidón de 5 L, para la limpieza y desinfección del baño."),
        "Igenix Clorogel Eucaliptus": (0.15,
            "Limpiador desinfectante Clorogel con aroma a eucaliptus."),
        "Quita Sarro": (0.20,
            "Quita sarro de la línea División Industrial, en bidón de 5 L y botella de 1 L."),
        "Quix Máximo Desengrase": (0.10,
            "Lavalozas Quix para desengrasar la loza con menos esfuerzo, en botellas de 750 ml y 500 ml."),
        "Virginia Lavalozas biodegradable limón (repuesto)": (0.15,
            "Lavalozas biodegradable concentrado con aroma a limón, en formato repuesto para reutilizar la botella."),
        "Quix Ultra Concentrado 300 ml": (0.20,
            "Lavalozas ultra concentrado que rinde 3 veces más, en botella de 300 ml."),
    },
}


def main():
    w = WP.from_env()
    tags = {t["slug"]: t["id"] for t in w.get("/wc/v3/products/tags", per_page=100)}
    by_name = {p["name"]: p for p in w.get("/wc/v3/products", per_page=100, status="publish")}
    faltan = [n for items in SECCIONES.values() for n in items if n not in by_name]
    if faltan:
        sys.exit(f"Productos no encontrados (no se cambió nada): {faltan}")
    for (slug, nombre), items in SECCIONES.items():
        tag_id = tags.get(slug) or w.post("/wc/v3/products/tags", {"name": nombre, "slug": slug})["id"]
        for name, (pct, review) in items.items():
            p = by_name[name]
            w.put(f"/wc/v3/products/{p['id']}", {"tags": [{"id": tag_id}], "short_description": review, "meta_data": MARK})
            if p["type"] == "variable":
                for v in w.get(f"/wc/v3/products/{p['id']}/variations", per_page=50):
                    w.put(f"/wc/v3/products/{p['id']}/variations/{v['id']}",
                          {"sale_price": sale_price(v["regular_price"], pct), "meta_data": MARK})
            else:
                w.put(f"/wc/v3/products/{p['id']}", {"sale_price": sale_price(p["regular_price"], pct)})
            print("ok:", slug, p["id"], name, f"{int(pct*100)}%", flush=True)
    print("FIN", flush=True)


if __name__ == "__main__":
    main()
