# tools/separar_formatos.py
"""Separa los productos variables 1 L / 5 L en productos independientes (uno por formato).

Uso:
  python3 tools/separar_formatos.py            # simulacion: solo muestra el plan
  python3 tools/separar_formatos.py --aplicar  # ejecuta (respalda antes en backups/)

Por cada producto variable cuyas variaciones traen un tamano "1 L" o "5 L":
  * crea un producto nuevo por tamano ("<nombre> 1 L", "<nombre> 5 L"); si quedan otros
    atributos (color/aroma) el nuevo producto sigue siendo variable, si no es simple;
  * copia categorias, etiquetas, imagenes y descripciones; deja el mismo estado (publish/draft);
  * libera los SKU de las variaciones del original y los reasigna a los nuevos;
  * deja el original en borrador y escribe exports/formatos_redirecciones.json
    (URL antigua -> nuevas) para el snippet de redirecciones.
No copia GTIN/EAN (WooCommerce exige que sea unico): se informa para cargarlo a mano.
"""
import json
import pathlib
import re
import sys
import time

sys.path.insert(0, "tools")
from wp import WP

TAMANOS = {"1 L", "5 L"}
RE_TAM = re.compile(r"\b(\d+)\s*(?:l|lt|lts|litros?)\b", re.I)
SALIDA = pathlib.Path("exports/formatos_redirecciones.json")


def separar_tamano(opcion):
    """'Incolora 1 L' -> ('1 L', 'Incolora'); '5 L' -> ('5 L', ''); sin tamano -> (None, opcion)."""
    m = RE_TAM.search(opcion)
    if not m:
        return None, opcion.strip()
    resto = (opcion[: m.start()] + opcion[m.end():]).strip(" -")
    return f"{m.group(1)} L", resto


def clasificar(variaciones):
    """Devuelve {tamano: [(variacion, atributos_restantes)]} o None si no se puede separar."""
    grupos = {}
    for v in variaciones:
        tam, resto = None, []
        for a in v["attributes"]:
            t, r = separar_tamano(a["option"])
            if t:
                tam = t
            if r:
                resto.append({"name": a["name"], "option": r})
        if tam is None:
            return None
        grupos.setdefault(tam, []).append((v, resto))
    return grupos if set(grupos) == TAMANOS else None


def nombre_base(nombre):
    return RE_TAM.sub("", nombre).replace("  ", " ").strip(" -")


def plan_producto(p, variaciones):
    grupos = clasificar(variaciones)
    if grupos is None:
        return None
    nuevos = []
    for tam in sorted(grupos, key=lambda t: int(t.split()[0])):
        items = grupos[tam]
        base = {
            "name": f"{nombre_base(p['name'])} {tam}",
            "status": p["status"],
            "featured": p["featured"],
            "categories": [{"id": c["id"]} for c in p["categories"]],
            "tags": [{"id": t["id"]} for t in p["tags"]],
            "images": [{"id": i["id"]} for i in p["images"]],
            "description": p["description"],
            "short_description": p["short_description"],
        }
        if all(not resto for _, resto in items):
            v = items[0][0]
            base.update(type="simple", sku=v["sku"], regular_price=v["regular_price"],
                        sale_price=v["sale_price"], manage_stock=v["manage_stock"],
                        stock_quantity=v["stock_quantity"], stock_status=v["stock_status"])
            hijas = []
        else:
            opciones = {}
            for _, resto in items:
                for a in resto:
                    opciones.setdefault(a["name"], []).append(a["option"])
            base.update(type="variable", sku=f"{(p['sku'] or '').strip()}-{tam.replace(' ', '')}".lstrip("-"),
                        attributes=[{"name": n, "visible": True, "variation": True,
                                     "options": sorted(set(o))} for n, o in opciones.items()])
            hijas = [{"sku": v["sku"], "regular_price": v["regular_price"], "sale_price": v["sale_price"],
                      "manage_stock": v["manage_stock"], "stock_quantity": v["stock_quantity"],
                      "stock_status": v["stock_status"], "attributes": resto} for v, resto in items]
        nuevos.append({"tam": tam, "body": base, "variaciones": hijas,
                       "skus_a_liberar": [v["id"] for v, _ in items if v["sku"]]})
    return nuevos


def main(aplicar):
    w = WP.from_env()
    productos = w.get("/wc/v3/products", per_page=100, type="variable", status="any")
    planes = []
    for p in productos:
        vs = w.get(f"/wc/v3/products/{p['id']}/variations", per_page=100)
        plan = plan_producto(p, vs)
        if plan is None:
            print("omitido (no es 1 L / 5 L):", p["id"], p["name"])
            continue
        planes.append((p, plan))
        print(f"\n[{p['id']}] {p['name']} ({p['status']}) ->")
        for n in plan:
            print(f"   {n['body']['name']}  tipo={n['body']['type']}  sku={n['body'].get('sku')}"
                  f"  variaciones={len(n['variaciones'])}")
        if p.get("global_unique_id"):
            print("   ! tenia GTIN/EAN", p["global_unique_id"], "-> cargar a mano en el formato que corresponda")

    if not aplicar:
        print(f"\nSimulacion: {len(planes)} productos -> {sum(len(n) for _, n in planes)} nuevos. Use --aplicar.")
        return

    respaldo = pathlib.Path(f"backups/formatos-before-{time.strftime('%Y%m%d-%H%M')}.json")
    respaldo.write_text(json.dumps([p for p, _ in planes], ensure_ascii=False, indent=1))
    print("respaldo:", respaldo)

    redir = {}
    for p, plan in planes:
        # 1) liberar SKU de las variaciones originales
        for n in plan:
            for vid in n["skus_a_liberar"]:
                w.put(f"/wc/v3/products/{p['id']}/variations/{vid}", {"sku": ""})
        # 2) crear los nuevos
        creados = []
        for n in plan:
            nuevo = w.post("/wc/v3/products", n["body"])
            for h in n["variaciones"]:
                w.post(f"/wc/v3/products/{nuevo['id']}/variations", h)
            creados.append({"id": nuevo["id"], "name": nuevo["name"], "url": nuevo["permalink"]})
            print("creado:", nuevo["id"], nuevo["name"])
        # 3) original a borrador
        w.put(f"/wc/v3/products/{p['id']}", {"status": "draft"})
        redir[p["permalink"]] = creados
    SALIDA.write_text(json.dumps(redir, ensure_ascii=False, indent=1))
    print("redirecciones sugeridas:", SALIDA)


if __name__ == "__main__":
    main("--aplicar" in sys.argv)
