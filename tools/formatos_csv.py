# tools/formatos_csv.py
"""Genera los CSV para el importador de WooCommerce (Productos > Importar) que separan 1 L / 5 L.

Lee backups/formatos-live-before.json (productos variables + variaciones de la tienda).
  python3 tools/formatos_csv.py [ids,separados,por,coma]   # sin ids = todos
Salida en exports/formatos/:
  1_liberar.csv  (actualiza por ID: variaciones originales quedan con SKU 'OLD-<sku>' y padre en borrador)
  2_crear.csv    (crea los productos nuevos por tamano)
Importar primero 1_liberar.csv (marcando 'Actualizar productos existentes'), luego 2_crear.csv.
"""
import csv
import json
import pathlib
import sys

sys.path.insert(0, "tools")
from separar_formatos import plan_producto

ATTR = {"Pro-Wax": "Color", "Kenmop": "Aroma"}
COLS = ["ID", "Type", "SKU", "Name", "Published", "Is featured?", "Visibility in catalog", "Short description",
        "Description", "Tax status", "In stock?", "Regular price", "Sale price", "Categories", "Tags", "Images",
        "Parent", "Attribute 1 name", "Attribute 1 value(s)", "Attribute 1 visible", "Attribute 1 global"]


def fila(**kw):
    return {c: kw.get(c, "") for c in COLS}


def main(ids):
    datos = json.load(open("backups/formatos-live-before.json"))
    out = pathlib.Path("exports/formatos")
    out.mkdir(parents=True, exist_ok=True)
    liberar, crear = [], []
    for x in datos:
        p, vs = x["p"], x["vs"]
        if ids and p["id"] not in ids:
            continue
        plan = plan_producto(p, vs)
        if plan is None:
            continue
        liberar.append(fila(ID=p["id"], Type="variable", Published=-1, SKU=p["sku"]))
        for v in vs:
            liberar.append(fila(ID=v["id"], Type="variation", SKU=f"OLD-{v['sku']}", Parent=p["sku"]))
        cats = ", ".join(c["name"] for c in p["categories"])
        tags = ", ".join(t["name"] for t in p["tags"])
        imgs = ", ".join(i["src"] for i in p["images"])
        for n in plan:
            b = n["body"]
            comun = dict(Name=b["name"], Published=1 if b["status"] == "publish" else -1,
                         **{"Is featured?": int(b["featured"]), "Visibility in catalog": "visible",
                            "Short description": b["short_description"], "Description": b["description"],
                            "Tax status": "taxable", "In stock?": 1})
            if b["type"] == "simple":
                crear.append(fila(Type="simple", SKU=b["sku"], Categories=cats, Tags=tags, Images=imgs,
                                  **{"Regular price": b["regular_price"], "Sale price": b["sale_price"]}, **comun))
            else:
                a = b["attributes"][0]
                nombre = next((v for k, v in ATTR.items() if k in p["name"]), a["name"])
                crear.append(fila(Type="variable", SKU=b["sku"], Categories=cats, Tags=tags, Images=imgs,
                                  **{"Attribute 1 name": nombre, "Attribute 1 value(s)": ", ".join(a["options"]),
                                     "Attribute 1 visible": 1, "Attribute 1 global": 0}, **comun))
                for h in n["variaciones"]:
                    crear.append(fila(Type="variation", SKU=h["sku"], Parent=b["sku"],
                                      Name=f"{b['name']} - {h['attributes'][0]['option']}", Published=1,
                                      **{"Visibility in catalog": "visible"},
                                      **{"Regular price": h["regular_price"], "Sale price": h["sale_price"],
                                         "Tax status": "taxable", "In stock?": 1,
                                         "Attribute 1 name": nombre,
                                         "Attribute 1 value(s)": h["attributes"][0]["option"],
                                         "Attribute 1 global": 0}))
    cols_lib = ["ID", "Type", "SKU", "Published", "Parent"]
    for nombre, filas, cols in (("1_liberar.csv", liberar, cols_lib), ("2_crear.csv", crear, COLS)):
        with open(out / nombre, "w", newline="", encoding="utf-8") as f:
            w = csv.DictWriter(f, fieldnames=cols, extrasaction="ignore")
            w.writeheader()
            w.writerows(filas)
        print(nombre, len(filas), "filas")


if __name__ == "__main__":
    main({int(i) for i in sys.argv[1].split(",")} if len(sys.argv) > 1 else set())
