"""Genera exports/Precios_PROASIN.xlsx para completar los precios reales."""
import json
from openpyxl import Workbook
from openpyxl.styles import Alignment, Border, Font, PatternFill, Side
from openpyxl.formatting.rule import CellIsRule, FormulaRule
from openpyxl.worksheet.datavalidation import DataValidation

F = "Arial"
NAVY, GOLD, YEL = "0E2947", "FFB93D", "FFF2B3"
filas = json.load(open("exports/_productos.json"))
wb = Workbook()

# ---------------------------------------------------------------- Precios
ws = wb.active
ws.title = "Precios"
heads = ["N°", "ID producto", "ID variación", "Categoría", "Producto", "Presentación", "SKU", "Foto",
         "Precio de EJEMPLO actual (no es real)", "PRECIO REAL (CLP)", "PRECIO OFERTA (CLP) opcional", "Estado", "Comentarios"]
for c, h in enumerate(heads, 1):
    cell = ws.cell(row=1, column=c, value=h)
    cell.font = Font(name=F, bold=True, color="FFFFFF", size=11)
    cell.fill = PatternFill("solid", fgColor=GOLD if c in (10, 11) else NAVY)
    if c in (10, 11):
        cell.font = Font(name=F, bold=True, color=NAVY, size=11)
    cell.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
ws.row_dimensions[1].height = 48

thin = Side(style="thin", color="D5DCE6")
medio = Side(style="medium", color="9FB0C8")
grupo, prev = 0, None
for i, f in enumerate(filas, 2):
    clave = f["id"]
    if clave != prev:
        grupo += 1
        prev = clave
    gris = PatternFill("solid", fgColor="F3F6FA") if grupo % 2 == 0 else PatternFill()
    vals = [i - 1, f["id"], f["variacion"], f["categoria"], f["producto"], f["presentacion"], f["sku"], f["foto"],
            int(float(f["precio_ejemplo"])) if f["precio_ejemplo"] else None, None, None, None, None]
    for c, v in enumerate(vals, 1):
        cell = ws.cell(row=i, column=c, value=v)
        cell.font = Font(name=F, size=10, color="6B7A8F" if c in (1, 2, 3, 7, 8, 9) else "000000")
        cell.alignment = Alignment(vertical="center", wrap_text=c in (4, 5, 6, 13))
        cell.border = Border(bottom=thin, top=medio if (i == 2 or filas[i - 3]["id"] != f["id"]) else None)
        if c not in (10, 11):
            cell.fill = gris
    for c in (10, 11):
        cell = ws.cell(row=i, column=c)
        cell.fill = PatternFill("solid", fgColor=YEL)
        cell.font = Font(name=F, size=11, color="0000FF", bold=(c == 10))
        cell.number_format = '$#,##0'
        cell.alignment = Alignment(horizontal="right", vertical="center")
    ws.cell(row=i, column=9).number_format = '$#,##0'
    ws.cell(row=i, column=12, value=f'=IF(J{i}="","Falta precio",IF(K{i}="","OK",IF(K{i}<J{i},"Con oferta","Oferta debe ser menor")))')
    ws.cell(row=i, column=12).font = Font(name=F, size=10, bold=True)
    ws.cell(row=i, column=12).alignment = Alignment(horizontal="center", vertical="center")
ult = len(filas) + 1
for col, ancho in zip("ABCDEFGHIJKLM", (5, 10, 11, 30, 46, 24, 20, 11, 17, 17, 18, 20, 34)):
    ws.column_dimensions[col].width = ancho
ws.freeze_panes = "G2"
ws.auto_filter.ref = f"A1:M{ult}"
dv = DataValidation(type="whole", operator="greaterThanOrEqual", formula1="0", allow_blank=True,
                    showErrorMessage=True, errorTitle="Solo números enteros",
                    error="Escribe el precio en pesos chilenos como número entero, sin puntos, comas ni signo $. Ejemplo: 12990",
                    showInputMessage=True, promptTitle="Precio en pesos (CLP)", prompt="Número entero, sin puntos ni $. Ej: 12990")
ws.add_data_validation(dv)
dv.add(f"J2:K{ult}")
rng = f"L2:L{ult}"
ws.conditional_formatting.add(rng, CellIsRule(operator="equal", formula=['"Falta precio"'], fill=PatternFill("solid", bgColor="FADBD8"), font=Font(name=F, color="9C0006", bold=True)))
ws.conditional_formatting.add(rng, CellIsRule(operator="equal", formula=['"OK"'], fill=PatternFill("solid", bgColor="D5F0DD"), font=Font(name=F, color="1E6B3A", bold=True)))
ws.conditional_formatting.add(rng, CellIsRule(operator="equal", formula=['"Con oferta"'], fill=PatternFill("solid", bgColor="D6E8FF"), font=Font(name=F, color="0B4FA8", bold=True)))
ws.conditional_formatting.add(rng, CellIsRule(operator="equal", formula=['"Oferta debe ser menor"'], fill=PatternFill("solid", bgColor="FFE3B3"), font=Font(name=F, color="8A5100", bold=True)))
ws.page_setup.orientation = "landscape"
ws.page_setup.fitToWidth = 1
ws.page_setup.fitToHeight = 0
ws.sheet_properties.pageSetUpPr.fitToPage = True
ws.print_title_rows = "1:1"

# ----------------------------------------------------------- Instrucciones
wi = wb.create_sheet("Instrucciones", 0)
wi.sheet_view.showGridLines = False
wi.column_dimensions["A"].width = 3
for col, ancho in zip("BCDEFG", (52, 16, 22, 20, 20, 24)):
    wi.column_dimensions[col].width = ancho
def t(cell, text, **kw):
    wi[cell] = text
    wi[cell].font = Font(name=F, size=kw.get("size", 11), bold=kw.get("bold", False), color=kw.get("color", "000000"))
    wi[cell].alignment = Alignment(wrap_text=True, vertical="top")
wi.merge_cells("B1:G1"); t("B1", "Lista de precios PROASIN", size=20, bold=True, color=NAVY)
wi.merge_cells("B2:G2"); t("B2", "Completa los precios reales de la tienda puntoproasin.cl", size=12, color="44546A")
t("B4", "Cómo completarla", size=14, bold=True, color=NAVY)
pasos = [
    "1. Ve a la hoja «Precios» y completa SOLO las celdas amarillas: «PRECIO REAL (CLP)» y, si corresponde, «PRECIO OFERTA (CLP)».",
    "2. Escribe el precio en pesos chilenos como número entero, sin puntos, comas ni signo $. Ejemplo: 12990.",
    "3. Los productos con varias presentaciones (por ejemplo 5 L y 1 L) tienen una fila por cada una: ponle precio a cada fila.",
    "4. El precio de oferta es opcional. Si lo pones, debe ser menor que el precio real. Déjalo vacío si no hay oferta.",
    "5. No cambies las columnas grises (ID, categoría, producto, presentación, SKU). Sirven para cargar los precios al sitio sin errores.",
    "6. La columna «Estado» te avisa qué falta: «Falta precio» (rojo), «OK» (verde), «Con oferta» (azul) u «Oferta debe ser menor» (naranjo).",
    "7. Al terminar, guarda el archivo y avísame: yo cargo los precios en la tienda.",
]
for k, p in enumerate(pasos):
    r = 5 + k
    wi.merge_cells(f"B{r}:G{r}")
    t(f"B{r}", p)
    wi.row_dimensions[r].height = 32
wi.merge_cells("B13:G13"); t("B13", "¿Los precios que escribes incluyen IVA?", size=12, bold=True, color=NAVY)
wi["B14"] = "Selecciona una opción →"
wi["B14"].font = Font(name=F, size=11)
wi["C14"] = None
wi["C14"].fill = PatternFill("solid", fgColor=YEL)
wi["C14"].font = Font(name=F, size=11, bold=True, color="0000FF")
wi["C14"].alignment = Alignment(horizontal="center")
dvi = DataValidation(type="list", formula1='"Sí incluyen IVA,No incluyen IVA"', allow_blank=True)
wi.add_data_validation(dvi); dvi.add("C14")
wi.merge_cells("C14:D14")
wi.merge_cells("B16:G16"); t("B16", "Ejemplo de cómo se ve una fila completa (datos ficticios, solo para mostrar el formato)", size=12, bold=True, color=NAVY)
enc = ["Producto", "Presentación", "PRECIO REAL (CLP)", "PRECIO OFERTA (CLP)", "Estado"]
for c, h in zip("BCDEF", enc):
    wi[f"{c}17"] = h
    wi[f"{c}17"].font = Font(name=F, bold=True, color="FFFFFF", size=10)
    wi[f"{c}17"].fill = PatternFill("solid", fgColor=NAVY)
    wi[f"{c}17"].alignment = Alignment(horizontal="center", wrap_text=True)
ej = ["Producto de ejemplo", "5 L", 12990, 10990]
for c, v in zip("BCDE", ej):
    wi[f"{c}18"] = v
    wi[f"{c}18"].font = Font(name=F, size=10, color="0000FF" if c in "DE" else "000000")
    wi[f"{c}18"].border = Border(bottom=thin)
for c in "DE":
    wi[f"{c}18"].number_format = '$#,##0'
    wi[f"{c}18"].fill = PatternFill("solid", fgColor=YEL)
wi["F18"] = '=IF(D18="","Falta precio",IF(E18="","OK",IF(E18<D18,"Con oferta","Oferta debe ser menor")))'
wi["F18"].font = Font(name=F, size=10, bold=True)
wi["F18"].alignment = Alignment(horizontal="center")
t("B20", "Avance", size=14, bold=True, color=NAVY)
filas_avance = [
    ("Filas por completar (productos y presentaciones)", f"=COUNTA(Precios!E2:E{ult})", "0"),
    ("Filas con precio real", f"=COUNT(Precios!J2:J{ult})", "0"),
    ("Filas que aún faltan", "=C21-C22", "0"),
    ("Porcentaje completado", "=IF(C21=0,0,C22/C21)", "0%"),
    ("Filas con oferta", f'=COUNTIF(Precios!L2:L{ult},"Con oferta")', "0"),
    ("Filas con error en la oferta", f'=COUNTIF(Precios!L2:L{ult},"Oferta debe ser menor")', "0"),
]
for k, (lab, fx, fmt) in enumerate(filas_avance):
    r = 21 + k
    wi[f"B{r}"] = lab; wi[f"B{r}"].font = Font(name=F, size=11)
    wi[f"C{r}"] = fx; wi[f"C{r}"].font = Font(name=F, size=11, bold=True); wi[f"C{r}"].number_format = fmt
    wi[f"C{r}"].alignment = Alignment(horizontal="center")
t("B28", "Nota: la columna «Precio de EJEMPLO actual» muestra los valores provisorios que hoy tiene el sitio solo para probar el diseño. No son precios reales.", size=10, color="6B7A8F")
wi.merge_cells("B28:G28"); wi.row_dimensions[28].height = 30
wi.page_setup.orientation = "portrait"
wi.page_setup.fitToWidth = 1
wi.page_setup.fitToHeight = 0
wi.sheet_properties.pageSetUpPr.fitToPage = True
wb.active = 0
wb.save("exports/Precios_PROASIN.xlsx")
print("guardado; filas de datos:", len(filas))
