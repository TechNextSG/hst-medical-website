"""Converts the live site's award graphics, promotion banner and Telegram badge (downloaded by
fetch_live_assets.py into _import/live/brand/) to WebP in hst-medical-core/assets/img/live/."""
import os

from PIL import Image

HERE = os.path.dirname(os.path.abspath(__file__))
SRC = os.path.join(HERE, "live", "brand")
OUT = os.path.join(HERE, "..", "wordpress", "wp-content", "plugins", "hst-medical-core", "assets", "img", "live")
os.makedirs(OUT, exist_ok=True)


def flat(im):
    if im.mode in ("RGBA", "LA", "P"):
        im = im.convert("RGBA")
        bg = Image.new("RGB", im.size, (255, 255, 255))
        bg.paste(im, mask=im.split()[3])
        return bg
    return im.convert("RGB")


JOBS = [
    # source, output, max side, keep alpha
    ("award-beauty-insider-2024-shou-wu-hair-plus.png", "award-beauty-insider-2024-shou-wu-hair-plus.webp", 300, False),
    ("award-beauty-insider-2024-sleep-aid.png", "award-beauty-insider-2024-sleep-aid.webp", 300, False),
    ("award-guardian-2024.jpeg", "award-guardian-2024.webp", 300, False),
    ("promo-20-off-storewide.jpg", "promo-20-off-storewide.webp", 1024, False),
    ("promo-20-off-storewide.jpg", "promo-20-off-storewide-640.webp", 640, False),
    ("follow-telegram.png", "follow-telegram.webp", 301, True),
]
for src, out, side, alpha in JOBS:
    im = Image.open(os.path.join(SRC, src))
    im = im.convert("RGBA") if alpha else flat(im)
    im.thumbnail((side, side), Image.LANCZOS)
    path = os.path.join(OUT, out)
    im.save(path, "WEBP", quality=72 if out.startswith("promo") else 82, method=6)
    print("%-48s %4dx%-4d %5.1f KB" % (out, im.width, im.height, os.path.getsize(path) / 1024))
