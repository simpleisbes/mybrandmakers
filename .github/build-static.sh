#!/usr/bin/env bash
# Renders the PHP pages to static HTML in _site/ for GitHub Pages (which cannot run PHP).
set -euo pipefail
rm -rf _site && mkdir _site
cp -r assets _site/
touch _site/.nojekyll

for f in *.php; do
  name="${f%.php}"
  [ "$name" = "contact-handler" ] && continue
  out="_site/$name.html"
  php -d display_errors=stderr "$f" > "$out"
  if [ ! -s "$out" ]; then
    # Page only sends a redirect header; reproduce it in HTML
    echo '<!DOCTYPE html><meta charset="utf-8"><meta http-equiv="refresh" content="0;url=./index.html"><title>Redirecting</title>' > "$out"
  fi
  sed -i -E 's#(href=["'"'"'](\./)?[a-z-]+)\.php#\1.html#g' "$out"
done
[ "$(wc -c < _site/index.html)" -gt 10000 ]

# No mail server on Pages: send form entries through WhatsApp instead
sed -i "s#fetch('contact-handler.php', {#sendLeadViaWhatsApp({#" _site/assets/js/main.js
cat >> _site/assets/js/main.js <<'JS'

function sendLeadViaWhatsApp(options) {
  const lines = [];
  options.body.forEach((value, key) => { if (value) lines.push(key + ': ' + value); });
  window.open('https://wa.me/919910259612?text=' + encodeURIComponent(lines.join('\n')), '_blank');
  return Promise.resolve({ json: () => ({ success: true }) });
}
JS
grep -q "contact-handler" _site/assets/js/main.js && { echo "form handler not replaced"; exit 1; }
echo "Built $(ls _site/*.html | wc -l) pages"
