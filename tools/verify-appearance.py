#!/usr/bin/env python3
"""Measure the shipped appearance source without booting Laravel or a browser.

Run: python tools/verify-appearance.py --output <private-report.json>
This checks numerical contrast and registry integrity, not rendered accessibility.
It reuses the established G-18 pair contract and decodes every backdrop pixel.
"""

from __future__ import annotations

import argparse
import hashlib
import json
import re
from pathlib import Path

import numpy as np
from PIL import Image

ROOT = Path(__file__).resolve().parent.parent
CSS_PATH = ROOT / "resources/css/app.css"
ROLES = {"brand-accent", "brand-accent-ink", "primary-action", "on-primary-action"}
SURFACES = ("page", "panel", "raised", "sunken", "brand-accent-soft")
PILOT = {
    "light": {
        "special-week": ("#8C2471", "#8C2471", "#8C2471", "#FFFFFF"),
        "rice-shower": ("#384A86", "#384A86", "#384A86", "#FFFFFF"),
        "gold-ship": ("#991F39", "#9A203A", "#991F39", "#FFFFFF"),
    },
    "dark": {
        "special-week": ("#EE6DCB", "#EE6DCB", "#EE6DCB", "#050A1B"),
        "rice-shower": ("#A6B6F5", "#A6B6F5", "#A6B6F5", "#050A1B"),
        "gold-ship": ("#FF8098", "#FF8098", "#FF8098", "#050A1B"),
    },
}


def block(source: str, selector: str) -> str:
    matches = list(re.finditer(re.escape(selector) + r"\s*\{", source))
    if len(matches) != 1:
        raise ValueError(f"Expected one {selector} block; found {len(matches)}")
    start = matches[0].end()
    depth = 1
    for offset in range(start, len(source)):
        depth += (source[offset] == "{") - (source[offset] == "}")
        if depth == 0:
            return source[start:offset]
    raise ValueError(f"Unclosed block: {selector}")


def tokens(body: str) -> dict[str, str]:
    pairs = re.findall(r"--color-([\w-]+)\s*:\s*([^;]+);", body)
    if len(pairs) != len(dict(pairs)):
        raise ValueError("Duplicate colour role within a block")
    return dict(pairs)


def rgb(value: str, registry: dict[str, str]) -> np.ndarray:
    if value.startswith("var(--color-"):
        return rgb(registry[value[12:-1]], registry)
    if re.fullmatch(r"#[0-9a-fA-F]{3}|#[0-9a-fA-F]{6}", value):
        digits = value[1:]
        if len(digits) == 3:
            digits = "".join(c * 2 for c in digits)
        return np.array([int(digits[i:i + 2], 16) for i in (0, 2, 4)], dtype=float)
    raise ValueError(f"Unsupported colour: {value}")


def luminance(channels: np.ndarray) -> np.ndarray:
    value = np.asarray(channels, dtype=float) / 255
    linear = np.where(value <= 0.04045, value / 12.92, ((value + 0.055) / 1.055) ** 2.4)
    return linear @ np.array([0.2126, 0.7152, 0.0722])


def contrast(foreground: np.ndarray, background: np.ndarray) -> float:
    a, b = luminance(foreground), luminance(background)
    return float(np.min((np.maximum(a, b) + 0.05) / (np.minimum(a, b) + 0.05)))


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--output", type=Path)
    parser.add_argument("--edges", type=Path, help="Output directory from node tools/frontend-lab.mjs --edges")
    args = parser.parse_args()
    source = re.sub(r"/\*.*?\*/", "", CSS_PATH.read_text(), flags=re.S)
    light = tokens(block(source, "@theme static"))
    dark = light | tokens(block(source, "html[data-theme='dark']"))
    dawn_body = block(source, "html[data-theme='dreamers-dawn']")
    dawn = tokens(dawn_body)
    model = (ROOT / "app/Models/Preference.php").read_text()
    ids = re.findall(r"'([^']+)'", re.search(r"const CHARACTER_ACCENTS = \[([^]]+)\]", model)[1])
    assertions: list[dict] = []
    measurements: list[dict] = []
    fill_diagnostics: list[dict] = []

    def check(name: str, passed: bool) -> None:
        assertions.append({"name": name, "pass": bool(passed)})

    def measure(group: str, label: str, fg: np.ndarray, bg: np.ndarray, threshold: float) -> float:
        ratio = contrast(fg, bg)
        measurements.append({"group": group, "pair": label, "ratio": round(ratio, 5), "threshold": threshold, "pass": ratio >= threshold})
        return ratio

    check("102 unique existing colour names", len(light) == 102)
    check("Dawn explicitly defines the complete same 102 roles", set(dawn) == set(light))
    check("Ten unique backend accent identifiers", len(ids) == len(set(ids)) == 10)
    role_source = (ROOT / "resources/js/composables/useRole.ts").read_text()
    check("19 existing useRole mappings", len(re.findall(r": '--color-[\w-]+'", role_source)) == 19)
    selectors = re.findall(r"([^{}]+\[data-character-accent='[^']+'\])\s*\{", source)
    check("20 distinct character selectors", len(selectors) == len(set(selectors)) == 20)

    # DESIGN §2.4. The two dark utilities draw an opaque edge. Fail closed
    # when a utility or a primary consumer no longer provides that edge.
    selector = "html[data-theme='dark']:not([data-character-accent]) &"
    for suffix, declaration in (
        ("border", "border-color: var(--color-rule);"),
        ("inset-border", "box-shadow: inset 0 0 0 1px var(--color-rule);"),
    ):
        utility = block(source, "@utility primary-action-" + suffix)
        check("dark edge " + suffix, declaration in block(utility, selector))

    uses = []
    for path in sorted((ROOT / "resources/js").rglob("*")):
        if path.suffix not in {".ts", ".vue"}:
            continue
        code = re.sub(r"/\*.*?\*/|<!--.*?-->", "", path.read_text(), flags=re.S)
        for line in code.splitlines():
            if re.search(r"(?<![\w:-])bg-primary-action\b", line):
                uses.append((path.relative_to(ROOT), line))
    check("primary action consumers present", bool(uses))
    for path, line in uses:
        check(f"{path} primary action edge",
              "primary-action-inset-border" in line or
              ("primary-action-border" in line and re.search(r"(?<![\w-])border\s", line) is not None))

    g18 = (ROOT / "tests/Feature/DesignTokensTest.php").read_text()
    contract = g18.split("function g18ContractPairs(): array", 1)[1].split("\n}", 1)[0]
    pairs = re.findall(r"'([^']+)' => \['foreground' => '([^']+)', 'background' => '([^']+)', 'type' => '([^']+)'\]", contract)
    check("49 established G-18 pairs", len(pairs) == 49)
    matrices = []

    for base, base_tokens in (("light", light), ("dark", dark)):
        for accent in [None, *ids]:
            overlay = {}
            if accent is not None:
                selector = ("html:is(:not([data-theme]), [data-theme='light'])" if base == "light" else "html[data-theme='dark']") + f"[data-character-accent='{accent}']"
                overlay = tokens(block(source, selector))
                check(f"{base}/{accent}: exactly four permitted roles", set(overlay) == ROLES)
                if accent in PILOT[base]:
                    actual = tuple(overlay[key].upper() for key in ("brand-accent", "brand-accent-ink", "primary-action", "on-primary-action"))
                    check(f"{base}/{accent}: accepted pilot unchanged", actual == PILOT[base][accent])
            palette = base_tokens | overlay
            color = lambda name: rgb(palette[name], palette)
            group = f"{base}/{accent or 'none'}"
            normal = measure(group, "on-primary-action / primary-action", color("on-primary-action"), color("primary-action"), 4.5)
            hover, inks, boundaries = [], [], []
            for surface in SURFACES:
                bg = color(surface)
                hover_fill = color("primary-action") * 0.9 + bg * 0.1
                hover.append(measure(group, f"action hover 90% over {surface}", color("on-primary-action"), hover_fill, 4.5))
                inks.append(measure(group, f"accent ink / {surface}", color("brand-accent-ink"), bg, 4.5))
                for state, fill in (("normal", color("primary-action")), ("hover", hover_fill)):
                    if base == "dark" and accent is None:
                        fill_diagnostics.append({"group": group, "surface": surface, "state": state,
                                                 "fill_ratio": round(contrast(fill, bg), 5)})
                        edge = color("rule")
                    else:
                        edge = fill
                    label = "action fill" if state == "normal" else "action hover boundary"
                    if base == "dark" and accent is None:
                        label = f"action {state} boundary"
                    boundaries.append(measure(group, f"{label} / {surface}", edge, bg, 3))
            stripe = measure(group, "decorative brand stripe / brand-chrome", color("brand-accent"), color("brand-chrome"), 1.2)
            matrices.append({"base": base, "accent": accent, "roles": {name: palette[name] for name in sorted(ROLES)}, "surfaces": {name: palette[name] for name in SURFACES}, "normal": round(normal, 3), "minimum_hover": round(min(hover), 3), "minimum_accent_text": round(min(inks), 3), "minimum_action_boundary": round(min(boundaries), 3), "decorative_stripe_ratio": round(stripe, 3)})

    color = lambda name: rgb(dawn[name], dawn)
    for label, fg, bg, kind in pairs:
        measure("dreamers-dawn/g18", label, color(fg), color(bg), {"text": 4.5, "boundary": 3, "hairline": 1.2}[kind])
    for surface in SURFACES:
        measure("dreamers-dawn/controls", f"primary / {surface}", color("on-primary-action"), color("primary-action"), 4.5)
        measure("dreamers-dawn/controls", f"primary hover 90% over {surface}", color("on-primary-action"), 0.9 * color("primary-action") + 0.1 * color(surface), 4.5)
        measure("dreamers-dawn/controls", f"primary boundary / {surface}", color("primary-action"), color(surface), 3)
        measure("dreamers-dawn/controls", f"primary hover boundary / {surface}", 0.9 * color("primary-action") + 0.1 * color(surface), color(surface), 3)
        measure("dreamers-dawn/controls", f"focus ring / {surface}", color("ring"), color(surface), 3)
        measure("dreamers-dawn/controls", f"risk text / {surface}", color("risk"), color(surface), 4.5)
    for grade in ("g", "f", "e", "d", "c", "b", "a", "s", "ss"):
        measure("dreamers-dawn/grades", grade, color("ink-strong"), color(f"grade-{grade}"), 4.5)
    for mood in ("great", "good", "normal", "bad", "awful"):
        measure("dreamers-dawn/moods", mood, color("on-mood"), color(f"mood-{mood}"), 4.5)
    for stat in ("speed", "stamina", "power", "guts", "wit"):
        measure("dreamers-dawn/stat-ink", stat, color(f"stat-{stat}-ink"), color(f"stat-{stat}-bg"), 4.5)

    image_path = ROOT / "resources/img/backdrop-dreamers-dawn.png"
    original = ROOT / "docs/design-research/bg-dawn_uma_specialweek.png"
    check("Supplied artwork copied without modification", image_path.read_bytes() == original.read_bytes())
    scrim = re.search(r"linear-gradient\(rgb\((\d+) (\d+) (\d+) / (\d+)%\), rgb\(\1 \2 \3 / \4%\)\)", dawn_body)
    if scrim is None:
        raise ValueError("Dawn backdrop must have an explicit uniform scrim")
    image = Image.open(image_path).convert("RGBA")
    pixels = np.asarray(image, dtype=float)
    alpha = pixels[:, :, 3:4] / 255
    underlying = pixels[:, :, :3] * alpha + color("page") * (1 - alpha)
    opacity = int(scrim[4]) / 100
    composited = np.array([int(scrim[i]) for i in (1, 2, 3)]) * opacity + underlying * (1 - opacity)
    for role, threshold in (("ink", 4.5), ("ink-muted", 4.5), ("brand-accent-ink", 4.5), ("risk", 4.5), ("rule", 3), ("ring", 3)):
        measure("dreamers-dawn/backdrop", role, color(role), composited, threshold)
    measure("dreamers-dawn/backdrop", "primary hover", color("on-primary-action"), color("primary-action") * 0.9 + composited * 0.1, 4.5)

    if args.edges:
        for accent in ("special-week", "gold-ship"):
            path = args.edges / f"Dashboard-standard-1440-light-open-{accent}-{accent}.png"
            with Image.open(path) as clip:
                pixels = clip.convert("RGB")
                stripe = rgb(PILOT["light"][accent][0], light)
                check(f"{accent} rendered stripe", all(
                    np.array_equal(pixels.getpixel((5, pixels.height - offset)), stripe)
                    for offset in (1, 2)
                ))
                check(f"{accent} stripe backing", np.array_equal(
                    pixels.getpixel((5, pixels.height - 3)), rgb(light["brand-chrome"], light)
                ))

        # Lab clips include a six CSS pixel margin around the actual enabled control at DPR 1.
        # Sample across the straight edge, away from rounded corners and label text.
        for target in ("Career-RaceDecision", "Veterans-Index"):
            for surface in SURFACES:
                for hover in ("false", "true"):
                    label = f"{surface}-{hover}"
                    path = args.edges / f"{target}-standard-1440-dark-open-none-{label}.png"
                    with Image.open(path) as clip:
                        pixels = clip.convert("RGB")
                        y = pixels.height // 2
                        adjacent = np.array(pixels.getpixel((5, y)))
                        edge = np.array(pixels.getpixel((6, y)))
                        check(f"{target} {label} backing", np.array_equal(adjacent, rgb(dark[surface], dark)))
                        check(f"{target} {label} rule", np.array_equal(edge, rgb(dark["rule"], dark)))
                        measure(target, label, edge, adjacent, 3)

    failures = [row for row in assertions + measurements if not row["pass"]]
    report = {
        "scope": "Static source and decoded pixels, including supplied Chromium clips" if args.edges else "Static source and decoded pixels",
        "css_sha256": hashlib.sha256(CSS_PATH.read_bytes()).hexdigest(),
        "artwork": {"path": str(image_path.relative_to(ROOT)), "sha256": hashlib.sha256(image_path.read_bytes()).hexdigest(), "bytes": image_path.stat().st_size, "dimensions": list(image.size), "scrim_opacity": opacity, "pixels_measured": image.width * image.height},
        "fill_diagnostics": fill_diagnostics,
        "assertions": assertions, "matrix": matrices, "measurements": measurements,
        "checks": len(assertions) + len(measurements), "failures": failures,
    }
    if args.output:
        args.output.parent.mkdir(parents=True, exist_ok=True)
        args.output.write_text(json.dumps(report, indent=2) + "\n")
    print(f"Static appearance checks: {report['checks']}; failures: {len(failures)}")
    for row in matrices:
        print(f"{row['base']:5} {(row['accent'] or 'none'):16} normal {row['normal']:.3f}; hover {row['minimum_hover']:.3f}; ink {row['minimum_accent_text']:.3f}; boundary {row['minimum_action_boundary']:.3f}; stripe {row['decorative_stripe_ratio']:.3f}")
    for row in failures:
        print(json.dumps(row))
    return bool(failures)


if __name__ == "__main__":
    raise SystemExit(main())
