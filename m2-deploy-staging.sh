#!/usr/bin/env bash
set -euo pipefail

# --- Modi ---
#   --dev   FRONTEND_THEMES_DEV (gv + gv_gourvita + gv_jjd + gv_eilles), Magento developer mode
#   --prod  Alle FRONTEND_THEMES, production mode (Standard / längere Laufzeit)
# Umgebung: STAGING_DEPLOY_MODE=dev|prod (überschreibt Default prod)
#           STAGING_SKIP_BUILD=1 oder --skip-build (kein SCD/WeltPixel/DI – danach m2-build-staging.sh)
STAGING_DEPLOY_MODE="${STAGING_DEPLOY_MODE:-prod}"
STAGING_SKIP_BUILD="${STAGING_SKIP_BUILD:-0}"

usage() {
  cat <<'USAGE'
Aufruf: m2-deploy-staging.sh [--dev|--prod] [--skip-build]

  --dev         Themes wie in FRONTEND_THEMES_DEV, developer mode
  --prod        Alle Frontend-Themes, production mode (Default)
  --skip-build  Schnell-Deploy ohne SCD/WeltPixel/DI (Build danach: m2-build-staging.sh)

Umgebungsvariablen:
  STAGING_DEPLOY_MODE=dev|prod
  STAGING_SKIP_BUILD=1
USAGE
}

while [[ $# -gt 0 ]]; do
  case "${1:-}" in
    --dev)  STAGING_DEPLOY_MODE=dev; shift ;;
    --prod|--production) STAGING_DEPLOY_MODE=prod; shift ;;
    --skip-build) STAGING_SKIP_BUILD=1; shift ;;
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
# GitHub: Environment-Variable APP_PATH oder APP_PATH_STAGING
if [[ -z "${APP_PATH:-}" ]]; then
  echo "[ERR] APP_PATH ist nicht gesetzt (z. B. export APP_PATH=/var/www/vhosts/ie.gourvita.com/staging)."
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

# Staging: weniger Locales für kürzere Laufzeit (Store-Locales mit bin/magento store:list prüfen)
LOCALES="en_US"

# Parallele Worker für setup:static-content:deploy
SCD_JOBS="${SCD_JOBS:-10}"

# Store-Codes für weltpixel:css:generate – mit bin/magento store:list abgleichen
WELTPIXEL_CSS_STORES="${WELTPIXEL_CSS_STORES:-default}"

# Frontend-Themes (Gourvita IE) – bei neuen Stores ggf. ergänzen (Modus --prod)
FRONTEND_THEMES_ALL=(
  "MyWebconcept/gv"
  "MyWebconcept/gv_gourvita"
  "MyWebconcept/gv_jjd"
  "MyWebconcept/gv_eilles"
)
# Modus --dev: Basis-Theme + Store-Theme(s), die auf Staging genutzt werden (SCD pro aktivem Theme)
FRONTEND_THEMES_DEV=(
  "MyWebconcept/gv"
  "MyWebconcept/gv_gourvita"
  "MyWebconcept/gv_jjd"
  "MyWebconcept/gv_eilles"
)

ARTIFACT_DIR="${ARTIFACT_DIR:-/tmp/m2-artifact-staging/artifact}"

PHP_FPM_SERVICE=""
HEALTHCHECK_URL=""
KEEP_RELEASES=5
# Ordner unter releases/, die beim Aufräumen nie gelöscht werden (z. B. Referenzkopie)
RELEASES_NEVER_DELETE="install-baseline"
### --- ENDE KONFIG ---

if [[ "$STAGING_DEPLOY_MODE" != "dev" && "$STAGING_DEPLOY_MODE" != "prod" ]]; then
  echo "[ERR] STAGING_DEPLOY_MODE muss dev oder prod sein (ist: $STAGING_DEPLOY_MODE)"
  exit 1
fi
if [[ "$STAGING_DEPLOY_MODE" == "dev" ]]; then
  FRONTEND_THEMES=("${FRONTEND_THEMES_DEV[@]}")
  echo "[INFO] Deploy-Staging: Modus dev — Themes: ${FRONTEND_THEMES_DEV[*]}, developer mode"
else
  FRONTEND_THEMES=("${FRONTEND_THEMES_ALL[@]}")
  echo "[INFO] Deploy-Staging: Modus prod — alle Themes, production mode"
fi
if [[ "$STAGING_SKIP_BUILD" == "1" ]]; then
  echo "[INFO] Deploy-Staging: --skip-build aktiv (Build danach: m2-build-staging.sh)"
fi

umask 022

RELEASES="$APP_PATH/releases"
SHARED="$APP_PATH/shared"
NOW="$(date +%Y%m%d%H%M%S)"
NEW_RELEASE="$RELEASES/$NOW"
LOCKFILE="$APP_PATH/.deploy.lock"

cleanup_on_error() {
  echo "[ERR] Deployment fehlgeschlagen."
  if [[ -x "${NEW_RELEASE:-}/bin/magento" ]]; then
    if php_mage "$NEW_RELEASE/bin/magento" list 2>/dev/null | grep -q 'maintenance:disable'; then
      php_mage "$NEW_RELEASE/bin/magento" maintenance:disable || true
    else
      echo "[WARN] Magento-CLI nicht vollständig – maintenance:disable übersprungen"
    fi
  fi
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

STAGING_ROOT_HTACCESS="$SHARED/.htaccess"
DEPLOY_ROOT_HTACCESS="$NEW_RELEASE/deploy/htaccess/root.staging.htaccess"
if [[ -f "$STAGING_ROOT_HTACCESS" ]]; then
  echo "[INFO] Staging root .htaccess aus shared übernehmen: $STAGING_ROOT_HTACCESS"
  cp -f "$STAGING_ROOT_HTACCESS" "$NEW_RELEASE/.htaccess"
elif [[ -f "$DEPLOY_ROOT_HTACCESS" ]]; then
  echo "[INFO] Staging root .htaccess aus Deploy-Template übernehmen"
  cp -f "$DEPLOY_ROOT_HTACCESS" "$NEW_RELEASE/.htaccess"
else
  echo "[WARN] Kein Staging root .htaccess – Standard .htaccess aus Artifact bleibt"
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

php_mage bin/magento maintenance:enable || true
php_mage bin/magento cache:flush || true

if [[ -f deploy/pre-upgrade-fixes.php ]]; then
  echo "[INFO] Pre-upgrade DB-Fixes (Swissup checkoutfields 1071)"
  php_mage deploy/pre-upgrade-fixes.php "$NEW_RELEASE"
fi

echo "[INFO] Maintenance an + DB-Upgrade"
php_mage bin/magento setup:upgrade -n

if [[ "$STAGING_DEPLOY_MODE" == "prod" ]]; then
  echo "[INFO] Setze Magento auf Production Mode"
  php_mage bin/magento deploy:mode:set production --skip-compilation || {
    echo "[WARN] deploy:mode:set production fehlgeschlagen, versuche fortzusetzen"
  }
else
  echo "[INFO] Setze Magento auf Developer Mode"
  php_mage bin/magento deploy:mode:set developer || {
    echo "[WARN] deploy:mode:set developer fehlgeschlagen, versuche fortzusetzen"
  }
  echo "[INFO] Modus dev: kein setup:di:compile (Interceptor/Proxies bei Bedarf zur Laufzeit)"
fi

if [[ "$STAGING_SKIP_BUILD" != "1" ]]; then
  BUILD_SCRIPT="$(dirname "$(readlink -f "$0")")/m2-build-staging.sh"
  if [[ -x "$BUILD_SCRIPT" ]]; then
    bash "$BUILD_SCRIPT" "$NEW_RELEASE"
  else
    if [[ "$STAGING_DEPLOY_MODE" == "prod" ]]; then
      if [ -d "generated/code" ] && [ -n "$(ls -A generated/code 2>/dev/null)" ]; then
        echo "[INFO] DI nach setup:upgrade neu kompilieren"
        rm -rf generated/code generated/metadata
      fi
      echo "[INFO] DI compile (server)"
      php_mage bin/magento setup:di:compile -n
    fi

    echo "[INFO] Static content deploy (Staging) – kann einige Minuten dauern..."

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

    echo "[INFO] Generiere LESS (WeltPixel)"
    php_mage bin/magento weltpixel:less:generate

    for store in $WELTPIXEL_CSS_STORES; do
      echo "[INFO] Generiere CSS – Store $store"
      php_mage bin/magento weltpixel:css:generate --store "$store" || {
        echo "[WARN] weltpixel:css:generate --store $store fehlgeschlagen"
      }
    done
  fi
else
  echo "[INFO] Build übersprungen (--skip-build). Danach ausführen:"
  echo "       export APP_PATH=$APP_PATH STAGING_DEPLOY_MODE=$STAGING_DEPLOY_MODE"
  echo "       bash $APP_PATH/m2-build-staging.sh"
fi

echo "[INFO] Symlink public -> pub (Document Root / Hoster)"
rm -rf "$NEW_RELEASE/public"
ln -sfn pub "$NEW_RELEASE/public"

echo "[INFO] Symlink-Switch: $APP_PATH/current -> $NEW_RELEASE"
ln -sfn "$NEW_RELEASE" "$APP_PATH/current"

# Plesk-DocumentRoot: APP_PATH/pub (z. B. .../staging/pub) -> current/pub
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

echo "[INFO] Maintenance aus"
php_mage bin/magento maintenance:disable || true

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
echo "[DONE] Staging-Deployment $NOW"
