"""Aplica a WooCommerce el Excel 'Productos_proasin_16-11' y las fotos 'Imgenes proasin.zip'.

  python3 tools/aplicar_cambios_16_11.py <carpeta_fotos>             # revisión (no cambia nada)
  python3 tools/aplicar_cambios_16_11.py <carpeta_fotos> --aplicar   # aplica

Hace tres cosas:
  1. PRECIOS: Sapolio Manzana y Canela / Coco Tropical pasan a 4200 (según el Excel).
  2. FOTOS en productos existentes: la foto nueva queda primera y las anteriores se conservan.
  3. PRODUCTOS NUEVOS: se crean en borrador (sin publicar), con foto si el zip la trae.
Es idempotente: el registro backups/aplicado-16-11.json guarda lo hecho (ids creados y fotos previas).
Requiere WP_BASE, WP_USER y WP_APP_PASSWORD en el entorno.
"""
import json
import pathlib
import sys

from PIL import Image

sys.path.insert(0, "tools")
from wp import WP

LOG = pathlib.Path("backups/aplicado-16-11.json")
CONV = pathlib.Path("build/proasin_16-11")
BG = (251, 251, 251)

CP, PA, PE, AC = "Cuidado personal", "Papel y servilletas", "Paños, esponjas y traperos", "Accesorios y varios"
RO, IA, PI, CL = "Ropa: detergentes y suavizantes", "Insecticidas y ambientadores", "Piscinas", "Cloros y desinfectantes"

PRECIOS = {210: 4200, 212: 4200}  # Sapolio Manzana y Canela, Coco Tropical

# id de producto existente -> fotos del zip (sin extensión)
FOTOS_EXISTENTES = {
    339: ["cloro-hogar-bidon"], 331: ["cristalux-limpia-vidrios-bidon"], 326: ["kensilk-silicona-crema-botella"],
    322: ["car-clean-shampoo-botella"], 333: ["jet-clean-detergente-de-ropa-bidon"],
    335: ["brizol-industrial-lavalozas-concentrado-bidon"], 334: ["brizol-industrial-lavalozas-concentrado-botella-1l"],
    353: ["la-200-desengrasante-industrial-bidon"], 352: ["la-200-desengrasante-industrial-botella-1l"],
    204: ["killer-mata-todo-insecto-390cc"], 206: ["killer-casa-y-jardin-390cc"],
    202: ["killer-mata-aranas-y-cucarachas-390cc"], 208: ["killer-mata-moscas-y-mosquitos-390cc"],
    97: ["igenix-clorogel-eucalipto"], 95: ["clorina-ropa-color"],
    93: ["clorox-ropa-ultra-quitamanchas-sin-cloro-370ml"], 91: ["clorox-ropa-quitamanchas-blancos-intensos-370ml"],
    185: ["clorysol-piscinas-decantador-clarificante-granulado"], 109: ["quix-ultra-concentrado"],
    133: ["fuzol-color-plus-suavizante-1l"], 152: ["cif-crema-original"],
    138: ["soft-suavizante-celeste"], 135: ["soft-suavizante-piel-sensible"],
    129: ["ariel-doble-poder-detergente-liquido"], 127: ["rinso-detergente-liquido-lirios-y-rosas-72-horas"],
    124: ["omo-piel-sensible-para-preparar-500ml"], 122: ["popeye-detergente-liquido-hipoalergenico-matic"],
    111: ["virginia-lavalozas-biodegradable-limon-citrus"], 212: ["sapolio-coco-tropical"],
    210: ["sapolio-manzana-y-canela"], 348: ["kenmop-mantenedor-de-pisos-lavanda-1l"],
    349: ["kenmop-mantenedor-de-pisos-bidon-rojo"], 350: ["cera-liquida-pro-wax-botella-blanca"],
    351: ["cera-liquida-pro-wax-bidon", "cera-liquida-pro-wax-bidon-roja"],
    340: ["cera-radiert-1l"], 341: ["bidon-rojo-terracota-sin-etiqueta"], 131: ["maximo-detergente-liquido-botella"],
}

# (nombre, categoría, precio Excel o None, fotos del zip)
NUEVOS = [
    ("Clorysol Cloro en pastillas 1 kg (50 pastillas)", PI, 6000, []),
    ("Nova Elite papel higiénico 20 m x 4 unidades", PA, 2800, []),
    ("Ovella XL toalla de papel", PA, 2500, ["ovella-xl-toalla-de-papel"]),
    ("Lysoform Desinfectante aerosol", IA, 4200, ["lysoform-desinfectante-aerosol"]),
    ("Igenix Desinfectante aerosol tradicional", CL, 3200, ["igenix-desinfectante-aerosol-tradicional"]),
    ("Sapolio Ambientador Antitabaco", IA, 4200, ["sapolio-antitabaco"]),
    ("Sapolio Ambientador Arrullos de bebé", IA, 4200, ["sapolio-arrullos-de-bebe"]),
    ("Sapolio Ambientador Jardín de rosas", IA, 4200, ["sapolio-jardin-de-rosas"]),
    ("Igenix Clorogel Lavanda", CL, 1700, ["igenix-clorogel-lavanda"]),
    ("OMO Ultra concentrado 500 ml (rinde 3 L)", RO, 5500, ["omo-ultraconcentrado-500ml-rinde-3l"]),
    ("OMO Ultrapower 400 ml", RO, 1300, ["omo-ultrapower-400ml"]),
    ("Tork Toalla de cocina doble hoja 24 m", PA, 2000, ["tork-toalla-de-cocina-doble-hoja-24-m"]),
    ("Suan Servilletas clásica 300", PA, 1400, ["suan-servilletas-clasica-300"]),
    ("Abolengo Servilletas 40 unidades", PA, 280, ["abolengo-servilletas-40"]),
    ("Nova Clásica toalla de papel 3 rollos 12 m", PA, 1400, ["nova-clasica-toalla-de-papel-3-rollos-12-m"]),
    ("Suan Papel higiénico rendidor 6 rollos 20 m", PA, 1800, ["suan-papel-higienico-rendidor-6-rollos"]),
    ("Confort Papel higiénico doble hoja 4 rollos 50 m", PA, 3000, ["confort-papel-higienico-4-rollos-doble-hoja-50-m"]),
    ("Elite Papel higiénico ultra suave 4 rollos 50 m", PA, 3200, ["elite-papel-higienico-ultra-suave-4-rollos-50-m"]),
    ("Ballerina Jabón líquido Violetas silvestres", CP, 1800, ["ballerina-jabon-liquido-violetas-silvestres"]),
    ("Ballerina Jabón líquido Doble humectación Coco y jazmín", CP, 1800, ["ballerina-jabon-liquido-doble-humectacion-coco-y-jazmin"]),
    ("Ballerina Acondicionador Brillo luminoso Manzanilla", CP, 1800, ["ballerina-acondicionador-brillo-luminoso-manzanilla"]),
    ("Ballerina Acondicionador Acción antioxidante Maqui y acaí", CP, 1800, ["ballerina-acondicionador-accion-antioxidante-maqui-y-acai"]),
    ("Ballerina Acondicionador Hidratación y suavidad Palta y almendra", CP, 1800, ["ballerina-acondicionador-hidratacion-y-suavidad-palta-almendra"]),
    ("Ballerina Shampoo Delicado y natural hipoalergénico", CP, 1800, ["ballerina-shampoo-delicado-y-natural"]),
    ("Ballerina Shampoo Brillo luminoso Manzanilla", CP, 1800, ["ballerina-shampoo-brillo-luminoso-manzanilla"]),
    ("Ballerina Shampoo Hidratación y suavidad Palta y almendra", CP, 1800, ["ballerina-shampoo-hidratacion-y-suavidad-palta-almendra"]),
    ("OMO Lavado a mano 400 g", RO, 1600, ["omo-lavado-a-mano-400g"]),
    ("OMO Ultrapower concentrado 800 g", RO, 2600, ["omo-ultrapower-concentrado-800g"]),
    ("Bio Frescura Matic 800 g Naranja", RO, 1900, ["bio-frescura-matic-naranja-800g"]),
    ("Bio Frescura Matic 800 g Verde", RO, 1900, ["bio-frescura-matic-verde-800g"]),
    ("Bio Frescura Matic 800 g Azul", RO, 1900, ["bio-frescura-matic-azul-800g"]),
    ("Esponja clásica de cocina", PE, 200, []),
    ("Ariel Downy detergente en polvo 700 g", RO, None, ["ariel-detergente-en-polvo"]),
    ("Rendipel Pro toalla de papel hoja simple 170 m", PA, 3000, ["rendipel-pro-toalla-de-papel-institucional"]),
    ("Paño amarillo multiuso cocina", PE, 250, ["pano-multiuso-amarillo"]),
    ("Lux Jabón barra Soft Touch x4 70 g", CP, 650, ["lux-jabon-soft-touch-rosas"]),
    ("Popeye Jabón hipoalergénico bebé 170 g", CP, 1300, ["popeye-bebe-jabon-hipoalergenico"]),
    ("Biopaper Sabanilla médica 2 unidades x 48 m", PA, 7000, ["biopaper-sabanilla-medica-clasica-12-rollos-48-m"]),
    ("Basuring Bolsas de basura negras 70x90 cm 10 un", AC, 1000, ["basuring-bolsas-de-basura-70x90-10-un"]),
    ("Basuring Bolsas de basura negras 50x70 cm 10 un", AC, 750, ["basuring-bolsas-de-basura-50x70-10-un"]),
    ("Basuring Bolsas de basura negras 50x55 cm 20 un", AC, 800, ["basuring-bolsas-de-basura-50x55-20-un"]),
    ("Basuring Bolsas de basura negras 80x110 cm 10 un", AC, 1500, []),
    ("Excell Trapero húmedo 2 en 1 Lavanda 10 un", PE, 3700, ["excell-trapero-humedo-2-en-1-limpiador-abrillantador-lavanda-10-un"]),
    ("Excell Trapero húmedo abrillantador piso flotante 10 un", PE, 4700, ["excell-trapero-humedo-abrillantador-piso-flotante-10-un"]),
    ("Virutex Paño desinfectante Lavanda 10 un", PE, 2700, ["virutex-pano-desinfectante-lavanda-10-un"]),
    ("Babysec Aqua Premium toallitas húmedas 70 un", CP, 2000, ["babysec-aqua-premium-toallas-humedas-70-un"]),
    ("Babysec Aqua Premium toallitas húmedas 45 un", CP, 1500, ["babysec-aqua-premium-toallas-humedas-45-un"]),
    ("Emubaby Toallitas húmedas Superior 75 un", CP, 1300, ["emubaby-toallitas-humedas-superior-75-un"]),
    ("Cleanso Toallitas húmedas 80 un + 10 extra", CP, 1200, []),
    ("Don Ahorrito Trapero húmedo todo piso 12 un", PE, 1500, ["don-ahorrito-trapero-humedo-todo-piso-12-un"]),
    ("Oleans Trapero húmedo desechable para pisos 10 un", PE, 1300, []),
    ("Cleanso Trapero húmedo de limpieza 10 un", PE, 1300, []),
    ("Igenol Jabón barra hipoalergénico 200 g", CP, None, ["igenol-jabon-hipoalergenico-bebe"]),
    ("Kotex Protector diario Cuidado diario 20 un", CP, 800, []),
    ("Ladysoft Toallas higiénicas nocturna 7 un", CP, 1400, ["ladysoft-nocturna-ultradelgada-7-un"]),
    ("Ladysoft Toallas higiénicas ultradelgada seca 8 un", CP, 1400, ["ladysoft-ultradelgada-8-un"]),
    ("Trapero microfibra grueso 50x70 cm", PE, 1800, []),
    ("Trapero de algodón 50x70 cm", PE, 900, ["trapero-algodon-blanco"]),
    ("Pañal blanco chico 40x40 cm", PE, 900, []),
    ("Pañal blanco grande 80x80 cm", PE, 1800, []),
    ("Trapero amarillo 50x70 cm", PE, 800, ["trapero-amarillo"]),
    ("Sponge paño esponja", PE, 1300, ["pano-esponja-dom-3-unidades"]),
    ("Encendedor Ronson Clearlite", AC, 400, ["display-encendedores-ronson-clearlite", "encendedores-ronson-colores-set-5", "encendedor-ronson-rojo"]),
    ("Escobillón Pronto chico", AC, 3000, []),
    ("Escobillón Pronto grande", AC, 4500, []),
    ("Esponja rejilla", PE, None, []),
    ("Esponjas fibra verde y roja", PE, None, ["esponjas-fibra-verde-y-roja"]),
    ("Virutilla de olla plateada", PE, 350, []),
    ("Virutilla de olla gruesa", PE, None, []),
    ("Fibras Purity Eco trabajos difíciles 5 un", PE, None, ["fibras-purity-eco-trabajos-dificiles-5-unidades"]),
    ("Gatillos pulverizador colores", AC, 1200, ["gatillos-pulverizador-colores"]),
    ("Virutilla Brillabol fina grado 2", PE, None, ["virutilla-brillabol-fina-grado-2"]),
    ("Virutilla Brillabol mediana grado 4", PE, None, ["virutilla-brillabol-mediana-grado-4"]),
    ("Virutilla lana para ollas set 6 un", PE, 1800, ["virutilla-lana-para-ollas-set-6-unidades"]),
    ("Dove Shampoo Humectación Coco Antioxi 370 ml", CP, 3600, ["shampoo-dove-humectacion-coco-antioxi-370ml"]),
    ("Dove Shampoo Nutrición Tri-Óleos 370 ml", CP, 3600, ["shampoo-dove-nutricion-tri-oleos-370ml"]),
    ("Dove Shampoo Reconstrucción Aminoácido 370 ml", CP, 3600, ["shampoo-dove-reconstruccion-aminoacido-370ml"]),
    ("Dove Acondicionador Humectación Coco Antioxi 370 ml", CP, 3600, ["acondicionador-dove-humectacion-coco-antioxi-370ml"]),
    ("Dove Acondicionador Nutrición Tri-Óleos 370 ml", CP, 3600, ["acondicionador-dove-nutricion-tri-oleos-370ml"]),
    ("Dove Acondicionador Reconstrucción Aminoácido 370 ml", CP, 3600, ["acondicionador-dove-reconstruccion-aminoacido-370ml"]),
    ("Pantene Shampoo Bambú Control Caída 400 ml", CP, 3900, ["shampoo-pantene-bambu-control-caida-400ml"]),
    ("Pantene Shampoo Restauración 400 ml", CP, 3900, ["shampoo-pantene-restauracion-400ml"]),
    ("Pantene Acondicionador Hidratación Extrema 400 ml", CP, 4300, ["acondicionador-pantene-hidratacion-extrema-400ml"]),
    ("Pantene Acondicionador Restauración 400 ml", CP, None, ["acondicionador-pantene-restauracion-400ml"]),
    ("Dove Desodorante aerosol Fresh Care Granada y Verbena 150 ml", CP, None, ["desodorante-aerosol-dove-fresh-care-granada-verbena-150ml"]),
    ("Dove Desodorante aerosol Men+Care Protección Total 72h", CP, 2800, ["desodorante-aerosol-dove-men-care-proteccion-total-72h"]),
    ("Dove Desodorante aerosol Tono Uniforme Orquídea", CP, None, ["desodorante-aerosol-dove-tono-uniforme-orquidea"]),
    ("Dove Desodorante barra Invisible Dry 45 g", CP, 2600, ["desodorante-barra-dove-invisible-dry-45g"]),
    ("Dove Desodorante barra Tono Uniforme Caléndula y Peach Blossom 45 g", CP, None, ["desodorante-barra-dove-tono-uniforme-calendula-peachblossom-45g"]),
    ("Gillette Máquina de afeitar Prestobarba2", CP, None, ["maquina-afeitar-gillette-prestobarba2"]),
    ("Gillette Máquina de afeitar Prestobarba3 1 unidad", CP, 1200, ["maquina-afeitar-gillette-prestobarba3-1-unidad"]),
    ("Schick Máquina de afeitar Quattro 4 You Piel delicada", CP, 1300, ["maquina-afeitar-schick-quattro4you-piel-delicada"]),
    ("Schick Máquina de afeitar Xtreme3 Piel sensible", CP, 1000, ["maquina-afeitar-schick-xtreme3-piel-sensible"]),
    ("Wilkinson Máquina de afeitar", CP, None, ["maquina-afeitar-wilkinson"]),
    ("Colonia Celeste Babyland 210 ml", CP, 2000, ["colonia-celeste-babyland-210ml"]),
    ("Colgate Cepillo dental Extra Clean", CP, 500, ["cepillo-dental-colgate"]),
    ("Paño microfibra 40x40 cm delgado", PE, 1000, ["pano-microfibra-azul-rey-40x40cm", "pano-microfibra-celeste", "set-panos-microfibra-colores"]),
    ("Paño microfibra 40x40 cm grueso", PE, 1800, ["pano-microfibra-azul-rey-40x40cm", "pano-microfibra-celeste", "set-panos-microfibra-colores"]),
    ("Máximo Detergente líquido 5 L", RO, 3200, ["maximo-detergente-liquido-bidon"]),
]

# producto variable en borrador: Desodorante ambiental 5 L (4 aromas, mismo precio)
DESODORANTE_5L = ("Desodorante ambiental 5 L", IA, 10000, ["Manzana", "Vainilla", "Jardín", "Orange"])


def cargar_log():
    if LOG.exists():
        return json.load(open(LOG))
    return {"creados": {}, "fotos": {}, "precios": {}, "media": {}}


def guardar_log(log):
    LOG.write_text(json.dumps(log, ensure_ascii=False, indent=1))


def convertir(src_dir, stem):
    for ext in (".webp", ".png"):
        f = pathlib.Path(src_dir) / (stem + ext)
        if f.exists():
            break
    else:
        raise FileNotFoundError(stem)
    CONV.mkdir(parents=True, exist_ok=True)
    out = CONV / (stem + ".webp")
    if not out.exists():
        im = Image.open(f)
        if im.mode in ("RGBA", "LA", "P"):
            im = im.convert("RGBA")
            bg = Image.new("RGB", im.size, BG)
            bg.paste(im, mask=im.split()[3])
            im = bg
        else:
            im = im.convert("RGB")
        im.thumbnail((1200, 1200))
        im.save(out, "WEBP", quality=80, method=6)
    return out


def main():
    src = sys.argv[1]
    aplicar = "--aplicar" in sys.argv
    log = cargar_log()
    faltan = {s for fs in FOTOS_EXISTENTES.values() for s in fs} | {s for *_, fs in NUEVOS for s in fs}
    for s in sorted(faltan):
        convertir(src, s)  # falla temprano si falta alguna foto
    usadas = faltan
    print(f"fotos usadas: {len(usadas)} | existentes con foto nueva: {len(FOTOS_EXISTENTES)} | nuevos: {len(NUEVOS) + 1}")
    if not aplicar:
        print("Modo revisión: no se cambió nada. Agrega --aplicar.")
        return

    w = WP.from_env()

    def media(stem):
        if stem not in log["media"]:
            log["media"][stem] = w.upload_media(str(convertir(src, stem)), stem.replace("-", " "))
            guardar_log(log)
        return log["media"][stem]

    cats = {c["name"]: c["id"] for c in w.get("/wc/v3/products/categories", per_page=100)}
    for n in {c for _, c, _, _ in NUEVOS} | {DESODORANTE_5L[1]}:
        if n not in cats:
            cats[n] = w.post("/wc/v3/products/categories", {"name": n})["id"]
            print("categoría creada:", n)

    for pid, precio in PRECIOS.items():
        if str(pid) in log["precios"]:
            continue
        p = w.get(f"/wc/v3/products/{pid}")
        w.put(f"/wc/v3/products/{pid}", {"regular_price": str(precio)})
        log["precios"][str(pid)] = {"antes": p["regular_price"], "despues": str(precio), "nombre": p["name"]}
        guardar_log(log)
        print("precio:", p["name"], p["regular_price"], "->", precio)

    for pid, stems in FOTOS_EXISTENTES.items():
        if str(pid) in log["fotos"]:
            continue
        p = w.get(f"/wc/v3/products/{pid}")
        nuevas = [media(s) for s in stems]
        previas = [i["id"] for i in p["images"]]
        w.put(f"/wc/v3/products/{pid}", {"images": [{"id": i} for i in nuevas + [x for x in previas if x not in nuevas]]})
        log["fotos"][str(pid)] = {"previas": previas, "nuevas": nuevas, "nombre": p["name"]}
        guardar_log(log)
        print("foto:", p["name"], stems)

    for nombre, cat, precio, stems in NUEVOS:
        if nombre in log["creados"]:
            continue
        body = {"name": nombre, "type": "simple", "status": "draft", "categories": [{"id": cats[cat]}],
                "images": [{"id": media(s)} for s in stems]}
        if precio:
            body["regular_price"] = str(precio)
        c = w.post("/wc/v3/products", body)
        log["creados"][nombre] = c["id"]
        guardar_log(log)
        print("creado:", c["id"], nombre, precio or "(sin precio)")

    nombre, cat, precio, aromas = DESODORANTE_5L
    if nombre not in log["creados"]:
        c = w.post("/wc/v3/products", {
            "name": nombre, "type": "variable", "status": "draft", "categories": [{"id": cats[cat]}],
            "attributes": [{"name": "Aroma", "visible": True, "variation": True, "options": aromas}]})
        for a in aromas:
            w.post(f"/wc/v3/products/{c['id']}/variations",
                   {"regular_price": str(precio), "attributes": [{"name": "Aroma", "option": a}]})
        log["creados"][nombre] = c["id"]
        guardar_log(log)
        print("creado (variable):", c["id"], nombre)
    print("Listo.")


if __name__ == "__main__":
    main()
