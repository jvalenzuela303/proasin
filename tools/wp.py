# tools/wp.py
import os
import mimetypes
import time
import requests


class WP:
    def __init__(self, base, user, app_password):
        self.base = base.rstrip("/") + "/wp-json"
        self.s = requests.Session()
        self.s.auth = (user, app_password)

    @classmethod
    def from_env(cls):
        return cls(os.environ["WP_BASE"], os.environ["WP_USER"], os.environ["WP_APP_PASSWORD"])

    def _pause(self):
        time.sleep(1.5)

    def _check(self, r):
        if not r.ok:
            raise RuntimeError(f"{r.request.method} {r.url} -> {r.status_code}: {r.text[:300]}")
        return r.json()

    def get(self, path, **params):
        self._pause()
        return self._check(self.s.get(self.base + path, params=params, timeout=60))

    def post(self, path, payload):
        self._pause()
        return self._check(self.s.post(self.base + path, json=payload, timeout=120))

    def put(self, path, payload):
        self._pause()
        return self._check(self.s.put(self.base + path, json=payload, timeout=120))

    def upload_media(self, file_path, title):
        self._pause()
        mime = mimetypes.guess_type(file_path)[0] or "application/octet-stream"
        with open(file_path, "rb") as f:
            r = self.s.post(
                self.base + "/wp/v2/media",
                data=f.read(),
                headers={
                    "Content-Type": mime,
                    "Content-Disposition": f'attachment; filename="{os.path.basename(file_path)}"',
                },
                timeout=300,
            )
        media = self._check(r)
        self.put(f"/wp/v2/media/{media['id']}", {"title": title, "alt_text": title})
        return media["id"]
