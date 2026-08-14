# Staging-Server: Schritt für Schritt (ie.gourvita.com)

Ziel: Von einer **klassischen Magento-Installation in einem Ordner** zum **Release-Layout** (`releases/`, `shared/`, Symlink `current`), das die Deploy-Skripte erwarten.

**Staging-Basis-Pfad (`APP_PATH`, identisch mit GitHub-Workflow):**  
`/var/www/vhosts/ie.gourvita.com/staging`  
Plesk-DocumentRoot: `/var/www/vhosts/ie.gourvita.com/staging/pub` (Symlink auf `current/pub`).

Server: `83.171.239.112`, SSH-User `gourvita.ie_mwc`.

Alle Befehle per **SSH** auf dem Server ausführen; du brauchst Schreibrechte unter diesem Pfad.

---

## 0. Begriffe

| Pfad | Bedeutung |
|------|-----------|
| `APP_PATH` | `/var/www/vhosts/ie.gourvita.com/staging` – Magento-Wurzel (nicht `pub` allein) |
| `current` | Symlink auf das **aktive** Release unter `releases/<Zeitstempel>/` |
| `shared/` | Dauerhafte Dateien: `env.php`, `auth.json`, Medien, Logs – **bleiben** bei jedem Deploy |

Der Webserver muss am Ende auf **`APP_PATH/pub`** zeigen (`pub` → `current/pub`).

---

## 1. Backup

```bash
cd /var/www/vhosts/ie.gourvita.com/staging
tar czf ~/backup-staging-vor-release-layout-$(date +%Y%m%d).tar.gz \
  --exclude=var/cache --exclude=var/page_cache --exclude=generated \
  .
```

(Optional Wartungsmodus, wenn die Seite schon öffentlich ist:)

```bash
/opt/plesk/php/8.1/bin/php bin/magento maintenance:enable
```

---

## 2. Prüfen, ob du im Magento-Root bist

Im Ordner sollten u. a. **`bin/magento`**, **`app/`**, **`pub/`**, **`vendor/`** liegen:

```bash
test -f bin/magento && echo "OK: Magento-Root" || echo "Falscher Ordner"
```

Wenn dein Shop nur unter **`…/httpdocs/pub`** liegt, geh **ein Verzeichnis höher** zum Magento-Root (dort wo `bin/magento` liegt).

---

## 3. Release-Ordner anlegen und bestehenden Code als erstes Release verschieben

```bash
APP_PATH="/var/www/vhosts/ie.gourvita.com/staging"
cd "$APP_PATH"

TS=$(date +%Y%m%d%H%M%S)
mkdir -p releases/$TS shared

# Alles außer releases/ und shared/ ins erste Release legen
for item in * .[!.]*; do
  [ "$item" = "." ] || [ "$item" = ".." ] && continue
  [ "$item" = "releases" ] || [ "$item" = "shared" ] && continue
  [ -e "$item" ] || continue
  mv "$item" "releases/$TS/"
done
```

Danach existiert die Magento-Installation nur noch unter **`releases/$TS/`**.

---

## 4. `shared/` mit Konfiguration und persistenten Daten füllen

```bash
cd "$APP_PATH"
REL="releases/$TS"

mkdir -p shared/app/etc
cp "$REL/app/etc/env.php" shared/app/etc/env.php

# auth.json nur wenn vorhanden (Composer auf dem Server)
test -f "$REL/auth.json" && cp "$REL/auth.json" shared/auth.json || true
```

**Medien und var-Verzeichnisse** (wie in den Deploy-Skripten):

```bash
mkdir -p shared/pub/media shared/pub/sitemap shared/var/session shared/var/log shared/var/importexport

# Inhalt übernehmen (nicht nur leere Ordner)
rsync -a "$REL/pub/media/" shared/pub/media/ 2>/dev/null || true
rsync -a "$REL/pub/sitemap/" shared/pub/sitemap/ 2>/dev/null || true
rsync -a "$REL/var/session/" shared/var/session/ 2>/dev/null || true
rsync -a "$REL/var/log/" shared/var/log/ 2>/dev/null || true
rsync -a "$REL/var/importexport/" shared/var/importexport/ 2>/dev/null || true
```

---

## 5. Im Release Symlinks auf `shared/` setzen

```bash
cd "$APP_PATH"
REL="releases/$TS"

rm -f "$REL/app/etc/env.php"
ln -sfn "$APP_PATH/shared/app/etc/env.php" "$REL/app/etc/env.php"

test -f "$APP_PATH/shared/auth.json" && {
  rm -f "$REL/auth.json"
  ln -sfn "$APP_PATH/shared/auth.json" "$REL/auth.json"
}

rm -rf "$REL/pub/media" "$REL/pub/sitemap" "$REL/var/session" "$REL/var/log" "$REL/var/importexport"
ln -sfn "$APP_PATH/shared/pub/media" "$REL/pub/media"
ln -sfn "$APP_PATH/shared/pub/sitemap" "$REL/pub/sitemap"
ln -sfn "$APP_PATH/shared/var/session" "$REL/var/session"
ln -sfn "$APP_PATH/shared/var/log" "$REL/var/log"
ln -sfn "$APP_PATH/shared/var/importexport" "$REL/var/importexport"
```

Nach einer Migration von cPanel: prüfen, dass **kein** Symlink mehr auf `/home/gourvitanl/…`
zeigt, sonst greift die `open_basedir`-Beschränkung von Plesk:

```bash
find "$APP_PATH" -maxdepth 4 -type l -lname '/home/*' -printf '%p -> %l\n'
```

---

## 6. Aktives Release: Symlink `current`

```bash
cd "$APP_PATH"
ln -sfn "$APP_PATH/releases/$TS" "$APP_PATH/current"
ln -sfn current/pub "$APP_PATH/pub"
```

**Wichtig:** `current` und `pub` müssen existieren, **bevor** der Document Root in Plesk gesetzt
wird – sonst bricht Plesk mit `vhostmng-structure failed: Cannot create directory …/pub` ab.

---

## 7. Webserver / vHost

- **DocumentRoot** (Plesk Website-Stamm) auf:

  **`/var/www/vhosts/ie.gourvita.com/staging/pub`**

- PHP-Version: **8.1 (FPM)** – dieselbe wie `PHP_CLI` in **`m2-deploy-staging.sh`**.
- Plesk → *Apache & nginx-Einstellungen*: **„Follow symbolic links einschränken“ aus**.
- `open_basedir`: `{WEBSPACEROOT}{/}:{TMP}{/}`.

---

## 8. Rechte

Der Benutzer, unter dem **PHP/Web** läuft, muss `var/`, `pub/static`, `generated` schreiben können – typisch:

```bash
cd "$APP_PATH"
# OWNER in m2-deploy-staging.sh anpassen, z. B. gourvita.ie_mwc:psacln
sudo chown -R gourvita.ie_mwc:psacln current/
find current/var current/generated pub/static -type d -exec chmod 775 {} \; 2>/dev/null || true
```

`BENUTZER:GRUPPE` = derselbe Wert wie **`OWNER`** im Deploy-Skript.

---

## 9. Test auf dem Server

```bash
cd /var/www/vhosts/ie.gourvita.com/staging/current
/opt/plesk/php/8.1/bin/php bin/magento --version
/opt/plesk/php/8.1/bin/php bin/magento maintenance:disable
```

Store-Codes für `weltpixel:css:generate` in den Deploy-Skripten abgleichen:

```bash
/opt/plesk/php/8.1/bin/php bin/magento store:list
```

Die Skripte nutzen `WELTPIXEL_CSS_STORES` (Default `default`) und brechen bei unbekannten
Codes nicht ab, überspringen dann aber die CSS-Generierung für diesen Store.

Im Browser Staging-URL prüfen.

---

## 10. Zugangssperre für Staging (optional)

Das Modul **MyWebconcept_StagingGate** ist in diesem Projekt **nicht** installiert (nur
`MyWebconcept_Gourvita` und `MyWebconcept_Extend`). Falls Staging geschützt werden soll, geht das
über Apache Basic Auth in der Root-`.htaccess`.

[m2-deploy-staging.sh](../m2-deploy-staging.sh) bevorzugt `$SHARED/.htaccess` gegenüber dem
Repo-Template [deploy/htaccess/root.staging.htaccess](htaccess/root.staging.htaccess). Für einen
Passwortschutz also einmalig auf dem Server:

```bash
APP_PATH="/var/www/vhosts/ie.gourvita.com/staging"
cp "$APP_PATH/current/deploy/htaccess/root.staging.htaccess" "$APP_PATH/shared/.htaccess"
htpasswd -c "$APP_PATH/shared/.htpasswd" staging
# danach den AuthType-Block in shared/.htaccess einkommentieren
```

Solange eine Sperre aktiv ist, gehört der Full Page Cache (LiteMage) auf Staging ausgeschaltet:
LiteMage liefert gecachte Seiten aus, bevor PHP startet.

---

## 11. Deploy-Skript an den Server anpassen (im Git-Repo)

In **`m2-deploy-staging.sh`** (lokal committen):

- **`OWNER`** = euer Webserver-User:Gruppe (`gourvita.ie_mwc:psacln`)
- **`PHP_CLI`** = `/opt/plesk/php/8.1/bin/php`
- **`COMPOSER_BIN`** = echter Pfad zur `composer.phar` auf dem Server
- **`WELTPIXEL_CSS_STORES`** = Store-Codes aus `bin/magento store:list`
- **`LOCALES`** = Locale-Codes der Store-Views (Default `en_US`)

Erst danach ist der **GitHub-Deploy** konsistent mit dem Server.

---

## Kurz-Checkliste

- [ ] Backup erstellt  
- [ ] Code unter `releases/<TS>/`, `shared/` befüllt, `current` gesetzt  
- [ ] keine Symlinks mehr auf `/home/gourvitanl/…`  
- [ ] vHost zeigt auf `…/staging/pub`, Symlink-Einschränkung aus, PHP 8.1 FPM  
- [ ] Rechte / OWNER passen  
- [ ] Store-Codes in `WELTPIXEL_CSS_STORES` geprüft  
- [ ] `m2-deploy-staging.sh` im Repo angepasst und gepusht  
- [ ] GitHub: `SSH_*`, `APP_PATH`, `PHP_CLI`, `COMPOSER_AUTH` gesetzt, Branch `staging` getestet  

Wenn etwas schiefgeht: Backup aus Schritt 1 zurückspielen und den Fehler an der Stelle beheben (meist Pfade oder Rechte).
