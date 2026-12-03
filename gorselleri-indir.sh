#!/bin/sh
# Anı Apart Otel – fotoğrafları assets/images/ klasörüne indirir (macOS / Linux).
cd "$(dirname "$0")" || exit 1
mkdir -p assets/images
while IFS="$(printf '\t')" read -r name url; do
  [ -z "$name" ] && continue
  [ -s "assets/images/$name" ] && continue
  echo "indiriliyor: $name"
  curl -fsSL -A "Mozilla/5.0" -o "assets/images/$name" "$url" || { echo "  HATA: $url"; rm -f "assets/images/$name"; }
done < images.txt
echo "Bitti."
