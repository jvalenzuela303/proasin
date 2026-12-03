"""Carga a WooCommerce los precios completados en exports/Precios_PROASIN.xlsx.

Uso:
  python3 tools/cargar_precios_excel.py [archivo.xlsx]               # solo revisa (no cambia nada)
  python3 tools/cargar_precios_excel.py [archivo.xlsx] --aplicar     # carga los precios
  ... --despublicar-sin-precio   # con --aplicar: pasa a borrador los productos sin ningún precio real
Requiere WP_BASE, WP_USER y WP_APP_PASSWORD en el entorno.
"""
import argparse
import sys
from collections import defaultdict

from openpyxl import load_workbook

sys.path.insert(0, "tools")
from wp import WP

MARCAS = [{"key": "_precio_ejemplo", "value": ""}, {"key": "_oferta_ejemplo", "value": ""}]


def entero(v):
    if v is None or (isinstance(v, str) and not v.strip()):
        return None
    if isinstance(v, str):
        v = v.replace("$", "").replace(".", "").replace(",", "").strip()
    n = float(v)
    if n != int(n) or n < 0:
        raise ValueError(f"no es un entero válido: {v!r}")
    return int(n)


def leer(path):
    wb = load_workbook(path, data_only=True)
    ws = wb["Precios"]
    cab = {str(ws.cell(1, c).value or "").strip(): c for c in range(1, ws.max_column + 1)}

    def col(*nombres):
        for n in nombres:
            for k, v in cab.items():
                if k.upper().startswith(n.upper()):
                    return v
        sys.exit(f"No encuentro la columna {nombres[0]!r} en la hoja Precios. Columnas: {list(cab)}")

    c_pid, c_vid = col("ID producto"), col("ID variación")
    c_prod, c_pres = col("Producto"), col("Presentación")
    c_real, c_ofe = col("PRECIO REAL"), col("PRECIO OFERTA")
    c_com = cab.get("Comentarios")
    filas, errores, comentarios = [], [], []
    for r in range(2, ws.max_row + 1):
        pid, vid, prod, pres = ws.cell(r, c_pid).value, ws.cell(r, c_vid).value, ws.cell(r, c_prod).value, ws.cell(r, c_pres).value
        if pid is None:
            continue
        nombre = f"{prod} — {pres}" if pres and pres != "—" else prod
        if c_com and ws.cell(r, c_com).value:
            comentarios.append((r, nombre, str(ws.cell(r, c_com).value).strip()))
        try:
            real, oferta = entero(ws.cell(r, c_real).value), entero(ws.cell(r, c_ofe).value)
        except ValueError as e:
            errores.append(f"Fila {r} ({nombre}): {e}")
            continue
        if real is None and oferta is not None:
            errores.append(f"Fila {r} ({nombre}): tiene oferta pero no precio real")
            continue
        if real is not None and real <= 0:
            errores.append(f"Fila {r} ({nombre}): el precio real debe ser mayor que 0")
            continue
        if real is not None and oferta is not None and oferta >= real:
            errores.append(f"Fila {r} ({nombre}): la oferta ({oferta}) debe ser menor que el precio real ({real})")
            continue
        filas.append({"fila": r, "pid": int(pid), "vid": int(vid) if vid else None, "nombre": nombre, "real": real, "oferta": oferta})
    iva = wb["Instrucciones"]["C14"].value
    return filas, errores, iva, comentarios


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("archivo", nargs="?", default="exports/Precios_PROASIN.xlsx")
    ap.add_argument("--aplicar", action="store_true")
    ap.add_argument("--despublicar-sin-precio", action="store_true")
    a = ap.parse_args()

    filas, errores, iva, comentarios = leer(a.archivo)
    con = [f for f in filas if f["real"] is not None]
    sin = [f for f in filas if f["real"] is None]
    print(f"Archivo: {a.archivo}")
    print(f"¿Incluyen IVA?: {iva or '(sin responder)'}")
    print(f"Filas con precio real: {len(con)} | sin precio: {len(sin)} | con oferta: {sum(1 for f in con if f['oferta'])} | con errores: {len(errores)}")
    for r, n, c in comentarios:
        print(f"  COMENTARIO fila {r} ({n}): {c}")
    for e in errores:
        print("  ERROR:", e)
    if errores:
        sys.exit("Corrige los errores en el Excel antes de cargar. No se cambió nada.")
    if not a.aplicar:
        print("\nModo revisión: no se cambió nada. Agrega --aplicar para cargar los precios.")
        return
    if not con:
        sys.exit("No hay ningún precio real para cargar.")

    w = WP.from_env()
    for f in con:
        datos = {"regular_price": str(f["real"]), "sale_price": str(f["oferta"]) if f["oferta"] else "", "meta_data": MARCAS}
        ruta = f"/wc/v3/products/{f['pid']}" + (f"/variations/{f['vid']}" if f["vid"] else "")
        w.put(ruta, datos)
        print("ok:", f["nombre"], f["real"], f["oferta"] or "")
    if a.despublicar_sin_precio:
        por_prod = defaultdict(list)
        for f in filas:
            por_prod[f["pid"]].append(f)
        for pid, rows in por_prod.items():
            if all(r["real"] is None for r in rows):
                w.put(f"/wc/v3/products/{pid}", {"status": "draft"})
                print("a borrador (sin precio real):", rows[0]["nombre"])
    print("Listo.")


if __name__ == "__main__":
    main()
