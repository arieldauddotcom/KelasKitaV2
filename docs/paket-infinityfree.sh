#!/usr/bin/env bash
# Bangun paket deploy KelasKita untuk InfinityFree.
#
#   bash docs/paket-infinityfree.sh
#
# Hasil:
#   deploy-infinityfree/          isi folder ini = isi htdocs InfinityFree
#   KelasKita-infinityfree.zip    arsip siap unggah
#
# Paket sudah berisi vendor/ (tanpa paket dev), hasil `npm run build`,
# .env produksi dengan APP_KEY baru, dan install.php sekali pakai.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

PKG="$ROOT/deploy-infinityfree"
ZIP="$ROOT/KelasKita-infinityfree.zip"

TOKEN="$(php -r 'echo bin2hex(random_bytes(16));')"
APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"

rm -rf "$PKG" "$ZIP"
mkdir -p "$PKG/core"

echo "1/5 salin kode aplikasi"
rsync -a \
  --exclude '.git' --exclude 'node_modules' --exclude 'vendor' \
  --exclude 'tests' --exclude 'phpunit.xml' --exclude '.env' \
  --exclude 'database/*.sqlite' --exclude 'database/*.sqlite-journal' \
  --exclude 'storage/logs/*.log' \
  --exclude 'storage/framework/cache/data' \
  --exclude 'storage/framework/sessions' \
  --exclude 'storage/framework/views' \
  --exclude 'bootstrap/cache/*.php' \
  --exclude 'public/build' --exclude 'public/hot' --exclude 'public/storage' \
  --exclude 'ScreenshootV1' --exclude 'ScreenshootV2' \
  --exclude 'docs' --exclude '*.pdf' --exclude 'freebuff-chat-*.md' \
  --exclude 'freebuff-*.md' --exclude '.freebuff' --exclude '*.zip' \
  --exclude 'deploy-infinityfree' --exclude 'KelasKita-infinityfree.zip' \
  --exclude '.DS_Store' --exclude '.phpunit.result.cache' \
  --exclude 'AGENTS.md' --exclude 'CLAUDE.md' --exclude 'README.md' \
  ./ "$PKG/core/"

echo "2/5 pasang dependensi produksi"
(cd "$PKG/core" && composer install --no-dev --optimize-autoloader --no-interaction --quiet)

echo "3/5 build aset (Vite)"
(cd "$PKG/core" && npm ci --silent && npm run build --silent >/dev/null)
rm -rf "$PKG/core/node_modules" "$PKG/core/package-lock.json" "$PKG/core/.npmrc"

echo "4/5 susun htdocs"
mv "$PKG/core/public/build" "$PKG/build"
cp "$PKG/core/public/favicon.ico" "$PKG/favicon.ico" 2>/dev/null || true
cp "$PKG/core/public/robots.txt" "$PKG/robots.txt" 2>/dev/null || true
rm -rf "$PKG/core/public"

cp docs/infinityfree/index.php "$PKG/index.php"
cp docs/infinityfree/install.php "$PKG/install.php"
cp public/.htaccess "$PKG/.htaccess"
printf '\n# Halaman utama dilayani oleh index.php di folder ini.\nDirectoryIndex index.php\n' >> "$PKG/.htaccess"
cp docs/infinityfree/core.htaccess "$PKG/core/.htaccess"

TOKEN="$TOKEN" perl -pi -e 's/__TOKEN__/$ENV{TOKEN}/' "$PKG/install.php"
cp docs/infinityfree/env-infinityfree.txt "$PKG/core/.env"
APP_KEY="$APP_KEY" perl -pi -e 's/__APP_KEY__/$ENV{APP_KEY}/' "$PKG/core/.env"

# Folder tulis yang harus ada di server.
mkdir -p "$PKG/core/storage/framework/cache/data" \
         "$PKG/core/storage/framework/sessions" \
         "$PKG/core/storage/framework/views" \
         "$PKG/core/storage/logs" \
         "$PKG/core/bootstrap/cache"
find "$PKG/core/storage" "$PKG/core/bootstrap/cache" -type d -exec chmod 755 {} \;
find "$PKG/core/storage" "$PKG/core/bootstrap/cache" -type f -exec chmod 644 {} \;
chmod 755 "$PKG/core/vendor/bin" 2>/dev/null || true

cat > "$PKG/BACA-SAYA.txt" <<TXT
KelasKita untuk InfinityFree
Dibuat: $(date '+%Y-%m-%d %H:%M')

CARA PASANG
1. Unggah SEMUA isi folder ini ke htdocs. Cara termudah: unggah
   KelasKita-infinityfree.zip lewat File Manager, lalu Extract di dalam htdocs.
2. Buat database MySQL di panel InfinityFree (menu MySQL Databases).
   Catat host, nama database, username, dan password.
3. Isi DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD di core/.env.
   Ganti juga APP_URL menjadi https://domain-anda.
4. Buka https://domain-anda/install.php?token=$TOKEN
   Tambahkan &seed=1 kalau ingin data demo.
5. Hapus install.php setelah selesai.

TOKEN INSTALL: $TOKEN

Panduan lengkap: docs/deploy.md di repo.
TXT

# Jangan ikutkan berkas paket ke commit berikutnya.
grep -q '^/deploy-infinityfree$' .gitignore || printf '/deploy-infinityfree\n/KelasKita-infinityfree.zip\n' >> .gitignore

echo "5/5 buat arsip"
(cd "$PKG" && zip -qr "$ZIP" .)

echo
echo "selesai"
du -sh "$PKG" "$ZIP" | sed 's/^/  /'
echo "  token install: $TOKEN"
echo "  unggah isi deploy-infinityfree/ (atau arsip zip) ke htdocs"
