import os
for root, dirs, files in os.walk('.'):
    dirs[:] = [d for d in dirs if d not in {'vendor','node_modules','storage','bootstrap','public','tests'}]
    for f in files:
        if f.endswith(('.php','.blade.php')):
            path = os.path.join(root, f)
            try:
                txt = open(path, 'r', encoding='utf-8', errors='ignore').read()
            except Exception:
                continue
            if 'reports.show' in txt or 'reportSections' in txt or "route('reports.show'" in txt or 'route("reports.show"' in txt:
                print(path)
