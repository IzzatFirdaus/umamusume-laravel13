"""Run with Python 3 and Pillow. Samples are local to the refusal alert."""
import json
import re
from pathlib import Path
from PIL import Image

folder = Path(__file__).parent / 'final'


def luminance(rgb):
    def linear(c):
        x = c / 255
        return x / 12.92 if x <= .04045 else ((x + .055) / 1.055) ** 2.4
    return sum(w * linear(c) for w, c in zip((.2126, .7152, .0722), rgb))


def sample(pair):
    low, high = sorted(map(luminance, pair))
    return dict(pixels=pair, ratio=(high + .05) / (low + .05))


for line in (folder / 'runs.jsonl').read_text().splitlines():
    run = json.loads(line)
    if run['task'] != 'matrix':
        continue
    for check in run['checks']:
        for key, suffix in [('reading', 'repeated'), ('forced', 'forced')]:
            if key not in check:
                continue
            details = check[key]
            file = folder / f"green-matrix-{run['frame']}-{suffix}.png"
            with Image.open(file) as image:
                rgb = image.convert('RGB')
            x, y, width, height = details['rect']
            mid = round(x + width / 2)
            top = round(y)
            interior = rgb.crop((round(x)+6, top+6, round(x+width)-6, round(y+height)-6))
            colors = dict((c, n) for n, c in interior.getcolors(interior.width * interior.height))
            ink = tuple(map(int, re.findall(r'\d+', details['ink'])))
            assert ink in colors
            text = sample([ink, max(colors, key=colors.get)])
            outline = sample([rgb.getpixel((mid, top-d)) for d in (4, 5)])
            print(json.dumps(dict(file=file.name, text=text, outline=outline)))
