# tools/import_catalog.py
import json
import pathlib
import sys

sys.path.insert(0, "tools")
from wp import WP

IMG = pathlib.Path("build/square")


def main(limit=0):
    w = WP.from_env()
    cat = json.load(open("catalog/catalog.json"))

    existing = {c["name"]: c["id"] for c in w.get("/wc/v3/products/categories", per_page=100)}
    for name in cat["categories"]:
        if name not in existing:
            existing[name] = w.post("/wc/v3/products/categories", {"name": name})["id"]

    done = {p["name"] for p in w.get("/wc/v3/products", per_page=100, status="any")}
    products = cat["products"][:limit] if limit else cat["products"]
    for p in products:
        if p["name"] in done:
            print("ya existe:", p["name"])
            continue
        media = [w.upload_media(str(IMG / f"{i}.webp"), p["name"]) for i in p["images"]]
        attrs = {}
        for v in p.get("variations", []):
            attrs.setdefault(v["attribute"], []).append(v["value"])
        body = {
            "name": p["name"],
            "type": "variable" if attrs else "simple",
            "status": "draft",
            "featured": bool(p.get("featured")),
            "categories": [{"id": existing[p["category"]]}],
            "images": [{"id": m} for m in media],
            "short_description": f"Marca: {p['brand']}" if p.get("brand") else "",
            "attributes": [
                {"name": n, "visible": True, "variation": True, "options": o}
                for n, o in attrs.items()
            ],
        }
        created = w.post("/wc/v3/products", body)
        for n, opts in attrs.items():
            for o in opts:
                w.post(f"/wc/v3/products/{created['id']}/variations",
                       {"attributes": [{"name": n, "option": o}]})
        print("creado:", created["id"], p["name"])


if __name__ == "__main__":
    main(int(sys.argv[1]) if len(sys.argv) > 1 else 0)
