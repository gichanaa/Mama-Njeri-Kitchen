"""Download the reference photographs into this folder on an internet-connected computer."""
import json
from pathlib import Path
from urllib.request import Request, urlopen

folder = Path(__file__).resolve().parent
sources = json.loads((folder / 'sources.json').read_text())
failed = []
for filename, url in sources.items():
    target = folder / filename
    if target.exists() and target.read_bytes()[:3] == b'\xff\xd8\xff':
        print(f'Already present: {filename}')
        continue
    try:
        request = Request(url, headers={'User-Agent': 'Mozilla/5.0'})
        with urlopen(request, timeout=25) as response:
            data = response.read()
        if not data.startswith(b'\xff\xd8\xff'):
            raise ValueError('Response is not a JPEG image')
        target.write_bytes(data)
        print(f'Downloaded: {filename}')
    except Exception as error:
        failed.append(filename)
        print(f'FAILED: {filename}: {error}')
if failed:
    print('Download suitable replacement photographs from the permitted sources and save them using these filenames:', ', '.join(failed))
    raise SystemExit(1)
print('All image files are present.')
