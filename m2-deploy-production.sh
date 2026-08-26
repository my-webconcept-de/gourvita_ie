#!/usr/bin/env bash
set -euo pipefail

# --- Modi ---
#   --dev   Nur Frontend-Theme MyWebconcept/gv, Magento developer mode (weniger Themes, kein di:compile)
#   --prod  Alle FRONTEND_THEMES, production mode (Standard / längere Laufzeit)
# Umgebung: PRODUCTION_DEPLOY_MODE=dev|prod (überschreibt Default prod)
PRODUCTION_DEPLOY_MODE="${PRODUCTION_DEPLOY_MODE:-prod}"

usage() {
  cat <<'USAGE'
Aufruf: m2-deploy-production.sh [--dev|--prod]

  --dev   Nur Theme MyWebconcept/gv, Magento developer mode (schneller, kein di:compile)
  --prod  Alle Frontend-Themes, Magento production mode (Default)

Umgebungsvariable: PRODUCTION_DEPLOY_MODE=dev|prod
USAGE
}

while [[ $# -gt 0 ]]; do
  case "${1:-}" in
    --dev)  PRODUCTION_DEPLOY_MODE=dev; shift ;;
    --prod|--production) PRODUCTION_DEPLOY_MODE=prod; shift ;;
    -h|--help) usage; exit 0 ;;
    *)
      echo "[ERR] Unbekanntes Argument: $1"
      usage
      exit 1
      ;;
  esac
done

### --- KONFIG --- (Server/Plesk anpassen)
# APP_PATH = Magento-Root ohne /pub (Plesk-Docroot: APP_PATH/pub -> current/pub)
# GitHub: Environment-Variable APP_PATH oder APP_PATH_PRODUCTION
if [[ -z "${APP_PATH:-}" ]]; then
  echo "[ERR] APP_PATH ist nicht gesetzt (z. B. export APP_PATH=/var/www/vhosts/ie.gourvita.com/production)."
  exit 1
fi

# OWNER="gourvita.ie_mwc:psacln"

# Magento 2.4.5-p14 (magento/framework 103.0.5) verlangt PHP ~8.1 – nicht 8.2
PHP_CLI="${PHP_CLI:-/opt/plesk/php/8.1/bin/php}"
# Kein phpenv-Shim – muss eine PHP-Datei/PHAR sein ($PHP_CLI "$COMPOSER_BIN")
COMPOSER_BIN="${COMPOSER_BIN:-/usr/local/psa/var/modules/composer/composer.phar}"

php_mage() {
  "$PHP_CLI" -d memory_limit=-1 "$@"
}

# Locales für SCD (Store-Views / Sprachen anpassen; en_IE bei Bedarf ergänzen)
LOCALES="en_US"

# Parallele Worker für setup:static-content:deploy
SCD_JOBS="${SCD_JOBS:-10}"

# Store-Codes für weltpixel:css:generate – mit bin/magento store:list abgleichen
WELTPIXEL_CSS_STORES="${WELTPIXEL_CSS_STORES:-default}"

# Frontend-Themes (Modus --prod)
FRONTEND_THEMES_ALL=(
  "MyWebconcept/gv"
  "MyWebconcept/gv_eilles"
  "MyWebconcept/gv_gourvita"
  "MyWebconcept/gv_jjd"
)
# Modus --dev: nur Haupt-Theme
FRONTEND_THEMES_DEV=(
  "MyWebconcept/gv"
)

# Haupt-Theme für RequireJS/r.js (WeltPixel Advanced Bundling)
BUNDLE_THEME_VENDOR="MyWebconcept"
BUNDLE_THEME_NAME="gv"
BUNDLE_THEME="${BUNDLE_THEME_VENDOR}/${BUNDLE_THEME_NAME}"

ARTIFACT_DIR="${ARTIFACT_DIR:-/tmp/m2-artifact-production/artifact}"

PHP_FPM_SERVICE=""
HEALTHCHECK_URL=""
KEEP_RELEASES=5
# Ordner unter releases/, die beim Aufräumen nie gelöscht werden (z. B. Referenzkopie)
RELEASES_NEVER_DELETE="install-baseline"
### --- ENDE KONFIG ---

if [[ "$PRODUCTION_DEPLOY_MODE" != "dev" && "$PRODUCTION_DEPLOY_MODE" != "prod" ]]; then
  echo "[ERR] PRODUCTION_DEPLOY_MODE muss dev oder prod sein (ist: $PRODUCTION_DEPLOY_MODE)"
  exit 1
fi
if [[ "$PRODUCTION_DEPLOY_MODE" == "dev" ]]; then
  FRONTEND_THEMES=("${FRONTEND_THEMES_DEV[@]}")
  echo "[INFO] Deploy-Production: Modus dev — nur MyWebconcept/gv, developer mode"
else
  FRONTEND_THEMES=("${FRONTEND_THEMES_ALL[@]}")
  echo "[INFO] Deploy-Production: Modus prod — alle Themes, production mode"
fi

umask 022

RELEASES="$APP_PATH/releases"
SHARED="$APP_PATH/shared"
CURRENT_RELEASE="$APP_PATH/current"
NOW="$(date +%Y%m%d%H%M%S)"
NEW_RELEASE="$RELEASES/$NOW"
LOCKFILE="$APP_PATH/.deploy.lock"

magento_maintenance_disable() {
  local target="${1:-}"
  [[ -n "$target" && -x "$target/bin/magento" ]] || return 0
  if php_mage "$target/bin/magento" list 2>/dev/null | grep -q 'maintenance:disable'; then
    php_mage "$target/bin/magento" maintenance:disable || true
  else
    echo "[WARN] Magento-CLI nicht vollständig – maintenance:disable übersprungen ($target)"
  fi
}

cleanup_on_error() {
  echo "[ERR] Deployment fehlgeschlagen."
  magento_maintenance_disable "$CURRENT_RELEASE"
  magento_maintenance_disable "${NEW_RELEASE:-}"
  rm -f "$LOCKFILE" || true
}
trap cleanup_on_error ERR

if [[ -f "$LOCKFILE" ]]; then
  echo "[ABORT] Lockfile vorhanden: $LOCKFILE"
  exit 2
fi
echo "$NOW" > "$LOCKFILE"

[[ -x "$PHP_CLI" ]] || { echo "[ERR] PHP_CLI nicht ausführbar: $PHP_CLI"; rm -f "$LOCKFILE"; exit 3; }
[[ -r "$COMPOSER_BIN" ]] || { echo "[ERR] Composer PHAR fehlt: $COMPOSER_BIN"; rm -f "$LOCKFILE"; exit 3; }
[[ -d "$ARTIFACT_DIR" ]] || { echo "[ERR] Artifact fehlt: $ARTIFACT_DIR"; rm -f "$LOCKFILE"; exit 3; }

if [[ -x "$CURRENT_RELEASE/bin/magento" ]]; then
  echo "[INFO] Maintenance an (live: $CURRENT_RELEASE) – vor Deploy"
  php_mage "$CURRENT_RELEASE/bin/magento" maintenance:enable || {
    echo "[WARN] maintenance:enable auf current fehlgeschlagen – Deploy wird fortgesetzt"
  }
else
  echo "[WARN] Kein bin/magento unter current – Maintenance auf live übersprungen (Erst-Deploy?)"
fi

mkdir -p "$NEW_RELEASE"

echo "[INFO] Sync Artifact -> Release: $ARTIFACT_DIR -> $NEW_RELEASE"
rsync -a --delete --exclude=".git" --exclude=".github" "$ARTIFACT_DIR"/ "$NEW_RELEASE"/

echo "[INFO] Shared verknüpfen"
mkdir -p "$SHARED/app/etc"
if [[ ! -f "$SHARED/app/etc/env.php" ]]; then
  echo "[ERR] $SHARED/app/etc/env.php fehlt – bitte einmalig ablegen."
  rm -f "$LOCKFILE"; exit 4
fi

mkdir -p "$NEW_RELEASE/app/etc"
ln -sfn "$SHARED/app/etc/env.php" "$NEW_RELEASE/app/etc/env.php"

ln -sfn "$SHARED/auth.json" "$NEW_RELEASE/auth.json"

for d in pub/media pub/sitemap var/session var/log var/importexport; do
  mkdir -p "$SHARED/$d"
  rm -rf "$NEW_RELEASE/$d"
  ln -sfn "$SHARED/$d" "$NEW_RELEASE/$d"
done

CUSTOM_HTACCESS="$SHARED/pub/.htaccess"
if [[ -f "$CUSTOM_HTACCESS" ]]; then
  echo "[INFO] Custom pub/.htaccess aus shared übernehmen: $CUSTOM_HTACCESS"
  cp -f "$CUSTOM_HTACCESS" "$NEW_RELEASE/pub/.htaccess"
else
  echo "[WARN] $CUSTOM_HTACCESS fehlt – Standard pub/.htaccess aus Artifact bleibt"
fi

# chown -R "$OWNER" "$NEW_RELEASE"

cd "$NEW_RELEASE"

echo "[INFO] Composer install (no-dev)"
$PHP_CLI -d memory_limit=-1 "$COMPOSER_BIN" install --no-dev --no-progress

if [[ -x "./vendor/bin/ece-patches" ]]; then
  echo "[INFO] Wende ECE-Patches an"
  php_mage ./vendor/bin/ece-patches apply || {
    echo "[WARN] ECE-Patches konnten nicht vollständig angewendet werden"
  }
else
  echo "[INFO] ECE-Patches Tool nicht gefunden, überspringe"
fi

echo "[INFO] Lokale Caches leeren (vor setup:upgrade; Redis/Sessions bleiben unangetastet)"
rm -rf generated/code generated/metadata var/cache var/page_cache

$PHP_CLI -d opcache.enable_cli=1 -r '
if (function_exists("opcache_reset")) { opcache_reset(); echo "OPcache reset\n"; }
else { echo "OPcache nicht verfügbar\n"; }
' || true

echo "[INFO] Maintenance im neuen Release sicherstellen (var/.maintenance.flag)"
php_mage bin/magento maintenance:enable || true
php_mage bin/magento cache:flush || true

if [[ -f deploy/pre-upgrade-fixes.php ]]; then
  echo "[INFO] Pre-upgrade DB-Fixes (Swissup checkoutfields 1071)"
  php_mage deploy/pre-upgrade-fixes.php "$NEW_RELEASE"
fi

echo "[INFO] DB-Upgrade"
php_mage bin/magento setup:upgrade -n

if [[ "$PRODUCTION_DEPLOY_MODE" == "prod" ]]; then
  echo "[INFO] Setze Magento auf Production Mode"
  php_mage bin/magento deploy:mode:set production --skip-compilation || {
    echo "[WARN] deploy:mode:set production fehlgeschlagen, versuche fortzusetzen"
  }

  if [ -d "generated/code" ] && [ -n "$(ls -A generated/code 2>/dev/null)" ]; then
    echo "[INFO] DI nach setup:upgrade neu kompilieren"
    rm -rf generated/code generated/metadata
  fi
  echo "[INFO] DI compile (server)"
  php_mage bin/magento setup:di:compile -n
else
  echo "[INFO] Setze Magento auf Developer Mode"
  php_mage bin/magento deploy:mode:set developer || {
    echo "[WARN] deploy:mode:set developer fehlgeschlagen, versuche fortzusetzen"
  }
  echo "[INFO] Modus dev: kein setup:di:compile (Interceptor/Proxies bei Bedarf zur Laufzeit)"
fi

if [[ "$PRODUCTION_DEPLOY_MODE" == "prod" ]]; then
  echo "[INFO] Static content deploy (Production) – kann mehrere Minuten dauern..."

  for locale in $LOCALES; do
    for theme in "${FRONTEND_THEMES[@]}"; do
      echo "[INFO] SCD frontend locale=$locale theme=$theme"
      php_mage bin/magento setup:static-content:deploy \
        -f -n "$locale" --jobs "$SCD_JOBS" \
        --theme "$theme" --area frontend
    done
  done

  echo "[INFO] Deploying adminhtml (en_US, de_DE)"
  php_mage bin/magento setup:static-content:deploy \
    -f -n en_US de_DE --jobs "$SCD_JOBS" --area adminhtml

  echo "[INFO] Static content deploy abgeschlossen"

  echo "[INFO] Prüfe requirejs / Bundling ($BUNDLE_THEME)"

  SKIP_BUNDLING=false
  if command -v npm &> /dev/null; then
    NPM_CMD=$(command -v npm)
    echo "[INFO] npm gefunden: $NPM_CMD"
    $NPM_CMD install requirejs --no-save || {
      echo "[WARN] npm install requirejs fehlgeschlagen"
    }
  elif [ -d "node_modules/requirejs" ]; then
    echo "[INFO] node_modules/requirejs bereits vorhanden"
  else
    echo "[WARN] npm nicht verfügbar und requirejs fehlt – Bundling übersprungen"
    SKIP_BUNDLING=true
  fi

  if [ "$SKIP_BUNDLING" != "true" ]; then
    echo "[INFO] Generiere RequireJS-Bundles (WeltPixel)"
    php_mage bin/magento weltpixel:requirejs:generate || {
      echo "[WARN] weltpixel:requirejs:generate fehlgeschlagen"
    }

    BUILD_JS="pub/static/advancedbundling_build_${BUNDLE_THEME_VENDOR}_${BUNDLE_THEME_NAME}.js"
    if [ -f "$BUILD_JS" ] && command -v node &> /dev/null && [ -f "node_modules/requirejs/bin/r.js" ]; then
      for locale in $LOCALES; do
        BASE_URL_DIR="pub/static/frontend/${BUNDLE_THEME_VENDOR}/${BUNDLE_THEME_NAME}/${locale}_tmp"
        OUT_DIR="pub/static/frontend/${BUNDLE_THEME_VENDOR}/${BUNDLE_THEME_NAME}/$locale"
        if [ ! -d "$BASE_URL_DIR" ]; then
          echo "[WARN] $BASE_URL_DIR fehlt – überspringe r.js für $locale"
          continue
        fi
        echo "[INFO] r.js Bundling $locale ($BUNDLE_THEME)"
        node node_modules/requirejs/bin/r.js -o "$BUILD_JS" "baseUrl=$BASE_URL_DIR" "dir=$OUT_DIR" || {
          echo "[WARN] r.js Bundling $locale fehlgeschlagen"
        }
      done
    else
      echo "[INFO] r.js Bundling übersprungen (Build-Datei, node oder r.js fehlt)"
    fi
  fi

  echo "[INFO] Generiere LESS (WeltPixel)"
  php_mage bin/magento weltpixel:less:generate

  for store in $WELTPIXEL_CSS_STORES; do
    echo "[INFO] Generiere CSS – Store $store"
    php_mage bin/magento weltpixel:css:generate --store "$store" || {
      echo "[WARN] weltpixel:css:generate --store $store fehlgeschlagen"
    }
  done
else
  echo "[INFO] Modus dev: kein static-content:deploy, kein Bundling, kein LESS/CSS (wird zur Laufzeit generiert)"
fi

echo "[INFO] Symlink public -> pub (Document Root / Hoster)"
rm -rf "$NEW_RELEASE/public"
ln -sfn pub "$NEW_RELEASE/public"

echo "[INFO] Symlink-Switch: $APP_PATH/current -> $NEW_RELEASE"
ln -sfn "$NEW_RELEASE" "$APP_PATH/current"

# Plesk-DocumentRoot: APP_PATH/pub (z. B. .../production/pub) -> current/pub
if [[ -e "$APP_PATH/pub" && ! -L "$APP_PATH/pub" ]]; then
  echo "[WARN] $APP_PATH/pub ist kein Symlink – Plesk-Docroot ggf. auf current/pub setzen"
else
  echo "[INFO] Symlink $APP_PATH/pub -> current/pub"
  ln -sfn current/pub "$APP_PATH/pub"
fi

# Wenn der Docroot auf $APP_PATH/pub zeigt statt $APP_PATH/current/pub → Magento-Root = APP_PATH
if [[ ! -e "$APP_PATH/var" ]]; then
  echo "[INFO] Symlink $APP_PATH/var -> current/var"
  ln -sfn "$APP_PATH/current/var" "$APP_PATH/var"
elif [[ -d "$APP_PATH/var" && ! -L "$APP_PATH/var" ]] && [[ ! -d "$APP_PATH/var/session" ]]; then
  echo "[INFO] Ersetze $APP_PATH/var (ohne session) durch Symlink -> current/var"
  rm -rf "$APP_PATH/var"
  ln -sfn "$APP_PATH/current/var" "$APP_PATH/var"
fi

echo "[INFO] Maintenance aus (live: $CURRENT_RELEASE)"
magento_maintenance_disable "$CURRENT_RELEASE"

echo "[INFO] Cache flush"
php_mage bin/magento cache:flush || true
if [[ -n "$PHP_FPM_SERVICE" ]]; then
  echo "[INFO] PHP-FPM reload: $PHP_FPM_SERVICE"
  systemctl reload "$PHP_FPM_SERVICE" || true
fi

# chown -R "$OWNER" "$APP_PATH/current"
find "$APP_PATH/current" -type d -exec chmod 755 {} \;
find "$APP_PATH/current" -type f -exec chmod 644 {} \;

echo "[INFO] Alte Releases aufräumen (behalte die neuesten $KEEP_RELEASES, nie: $RELEASES_NEVER_DELETE)"
ls -1dt -- "$RELEASES"/* 2>/dev/null | grep -vE "/${RELEASES_NEVER_DELETE}\$" | tail -n +$((KEEP_RELEASES+1)) | xargs -r rm -rf --

if [[ -n "$HEALTHCHECK_URL" ]]; then
  echo "[INFO] Healthcheck: $HEALTHCHECK_URL"
  if curl -fsSL -m 15 "$HEALTHCHECK_URL" >/dev/null; then
    echo "[OK] Healthcheck"
  else
    echo "[WARN] Healthcheck fehlgeschlagen"
  fi
fi

rm -f "$LOCKFILE"
echo "[DONE] Production-Deployment $NOW"
