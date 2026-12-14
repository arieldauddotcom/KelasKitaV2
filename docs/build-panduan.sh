#!/usr/bin/env bash
# Bangun ulang PDF panduan.
#   docs/build-panduan.sh        -> docs/panduan.md    -> KelasKita-Panduan.pdf
#   docs/build-panduan.sh v2     -> docs/panduan-v2.md -> KelasKitaV2-Panduan.pdf
# Butuh: pandoc, Google Chrome, pdftotext (poppler), python3.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

CHROME="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
TMP="$(mktemp -d)"
META=()

case "${1:-v1}" in
  v1)
    SRC="docs/panduan.md"
    TITLE="Panduan KelasKita"
    OUT="$ROOT/KelasKita-Panduan.pdf"
    ;;
  v2)
    SRC="docs/panduan-v2.md"
    TITLE="Panduan KelasKita V2"
    OUT="$ROOT/KelasKitaV2-Panduan.pdf"
    META=(
      --metadata kicker="Panduan V2 · UTS"
      --metadata judul-sampul="KelasKita V2"
      --metadata sub-sampul="Versi UTS: beranda, tugas, dan mata kuliah dari V1, ditambah pengumuman, data mahasiswa, generator kelompok, dan kas kelas."
    )
    ;;
  *)
    echo "argumen tidak dikenal: $1 (pakai v1 atau v2)" >&2
    exit 1
    ;;
esac

HTML="$TMP/panduan.html"

build_html() {
  pandoc "$SRC" \
    -f markdown -t html5 --standalone --embed-resources \
    --resource-path=docs:. \
    --css docs/panduan.css \
    --template=docs/template.html \
    --toc --toc-depth=2 \
    --metadata lang=id \
    --metadata title="$TITLE" \
    ${META[@]+"${META[@]}"} \
    -o "$1"
}

print_pdf() {
  "$CHROME" --headless=new --disable-gpu --no-pdf-header-footer \
    --user-data-dir="$TMP/chrome" \
    --print-to-pdf="$1" "file://$2" >/dev/null 2>&1
}

echo "1/3 render HTML"
build_html "$HTML"

echo "2/3 cetak PDF (hitungan halaman awal)"
print_pdf "$OUT" "$HTML"

echo "3/3 sisipkan nomor halaman pada daftar isi"
pdftotext -layout "$OUT" "$TMP/doc.txt"

python3 - "$HTML" "$TMP/doc.txt" <<'PY'
import re, sys

html_path, txt_path = sys.argv[1], sys.argv[2]
html = open(html_path, encoding='utf-8').read()
pages = open(txt_path, encoding='utf-8').read().split('\f')
norm = lambda s: re.sub(r'\s+', ' ', s).strip()

LINK = re.compile(r'<a href="#([a-z0-9-]+)" id="toc-[a-z0-9-]+">((?:\d+)\.\s+[^<]+)</a>')
anchors = LINK.findall(html)
if not anchors:
    print("tidak ada judul bernomor ditemukan")
    sys.exit(1)

judul_semua = [norm(j) for _, j in anchors]
teks_halaman = [norm(p) for p in pages]

def halaman_daftar_isi(i):
    # Halaman daftar isi memuat banyak judul sekaligus; halaman isi hanya satu.
    return sum(1 for t in judul_semua if t in teks_halaman[i]) >= 3

def halaman(judul):
    target = norm(judul)
    for i, text in enumerate(teks_halaman):
        if i < 2 or halaman_daftar_isi(i):  # lewati sampul dan daftar isi
            continue
        if target in text:
            return i + 1
    return None

nomor = {}
for anchor, judul in anchors:
    n = halaman(judul)
    if n is None:
        print(f"  ! tidak ketemu: {norm(judul)}")
        continue
    nomor[anchor] = n
    print(f"  {norm(judul)} -> hal. {n}")

html = LINK.sub(lambda m: f'{m.group(0)}<span class="toc-pg">{nomor[m.group(1)]}</span>'
                if m.group(1) in nomor else m.group(0), html)

open(html_path, 'w', encoding='utf-8').write(html)
PY

print_pdf "$OUT" "$HTML"
rm -rf "$TMP"

echo "selesai: $OUT"
ls -lh "$OUT"
