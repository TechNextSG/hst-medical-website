"""Check every product packshot's background: sample the border pixels of each WebP and report how close to pure white it is.
Uses ImageMagick (magick) to read pixels; prints images whose border is not white."""
import glob, os, subprocess, json, statistics

DIR = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\plugins\hst-medical-core\assets\img\products"
bad = []
files = sorted(glob.glob(os.path.join(DIR, "*.webp")))
for f in files:
    # shave to a 3px border ring: mean of the border = background estimate; also count non-white border pixels
    out = subprocess.run(["magick", f, "-alpha", "remove", "-background", "white", "-flatten", "(", "+clone", "-shave", "3x3", "-fill", "black", "-colorize", "100", "-bordercolor", "white", "-border", "3", ")",
                          "-compose", "multiply", "-composite", "-format", "%[fx:mean]", "info:"], capture_output=True, text=True)
    # simpler robust stats: min channel value along the 4 edges
    edges = subprocess.run(["magick", f, "-alpha", "remove", "-background", "white", "-flatten", "-crop", "100%x2+0+0", "+repage", "-format", "%[fx:minima.r*255],%[fx:mean*255]\n", "info:"], capture_output=True, text=True).stdout.strip()
    sides = []
    for geom in ("100%x2+0+0", "100%x2+0-0", "2x100%+0+0", "2x100%-0+0"):
        g = "-gravity"
        r = subprocess.run(["magick", f, "-alpha", "remove", "-background", "white", "-flatten", "-gravity", "NorthWest" if "+0+0" in geom else ("South" if "x2" in geom else "East"),
                            "-crop", geom.replace("-0", "+0"), "+repage", "-format", "%[fx:mean*255]", "info:"], capture_output=True, text=True).stdout.strip()
        try:
            sides.append(float(r))
        except ValueError:
            pass
    m = min(sides) if sides else 0
    if m < 250:
        bad.append((os.path.basename(f), round(m, 1), [round(s) for s in sides]))
print(f"{len(files)} images checked; {len(bad)} with a non-white edge (mean < 250/255):")
for b in bad:
    print("  ", b)
