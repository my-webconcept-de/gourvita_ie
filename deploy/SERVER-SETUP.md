# Gourvita IE Deployment – Server & GitHub

## GitHub Repository

`my-webconcept-de/gourvita_ie`

### Branches

- Push auf **`staging`** → Deploy nach Staging (Umgebung `Staging`).
- Push auf **`production`** → Deploy nach Production (Umgebung `Production`).

### Environments

GitHub-Umgebungen **Staging** und **Production** (Plesk-Server).

Pro Environment setzen:

| Variable / Secret | Staging | Production |
|-------------------|---------|------------|
| `APP_PATH` | `/var/www/vhosts/ie.gourvita.com/staging` | `/var/www/vhosts/ie.gourvita.com/production` |
| `SSH_HOST` | `83.171.239.112` | `83.171.239.112` |
| `SSH_USER` | `gourvita.ie_mwc` | `gourvita.ie_mwc` |
| `SSH_PRIVATE_KEY` | Deploy-Key (Environment-Secret) | derselbe Key |
| `SSH_KEY_PASSPHRASE` | Passphrase des Keys | dieselbe Passphrase |

Ohne `SSH_HOST`/`SSH_USER` auf dem Environment gilt die Repo-Variable. `APP_PATH` ist Magento-Root **ohne** `/pub`.

### Repository-Variablen (`Settings → Secrets and variables → Actions → Variables`)

| Variable | Beschreibung |
|----------|----------------|
| `SSH_HOST` | Hostname oder IP des Servers (`83.171.239.112`) |
| `SSH_USER` | Plesk-System-User (`gourvita.ie_mwc`) |
| `APP_PATH` (Environment Staging / Production) | Magento-Root **ohne** `/pub` |
| `APP_PATH_STAGING` | Fallback: **`/var/www/vhosts/ie.gourvita.com/staging`** |
| `APP_PATH_PRODUCTION` | Fallback: **`/var/www/vhosts/ie.gourvita.com/production`** |
| `PHP_CLI` | **`/opt/plesk/php/8.1/bin/php`** |
| `COMPOSER_BIN` | `/usr/local/psa/var/modules/composer/composer.phar` |
| `STAGING_DEPLOY_MODE` / `PRODUCTION_DEPLOY_MODE` | Optional `dev` oder `prod` (Default `prod`) |
| `STAGING_SKIP_BUILD` | Optional `1` für Schnell-Deploy ohne SCD |

Plesk-DocumentRoot ist `APP_PATH/pub` (Symlink auf `current/pub`):

- Production: `/var/www/vhosts/ie.gourvita.com/production/pub`
- Staging: `/var/www/vhosts/ie.gourvita.com/staging/pub`

### Repository-Secrets (`Settings → Secrets and variables → Actions → Secrets`)

| Secret | Beschreibung |
|--------|----------------|
| `SSH_PRIVATE_KEY` | Privater SSH-Key (PEM), Zeilenumbrüche erhalten |
| `SSH_KEY_PASSPHRASE` | Optional, nur wenn der Key passwortgeschützt ist |
| `COMPOSER_AUTH` | JSON wie `~/.composer/auth.json` (Magento `repo.magento.com`, Mirasvit, o. Ä.) |

Ohne `COMPOSER_AUTH` schlägt der Workflow beim Composer-Install fehl.

## PHP-Version

Dieses Projekt ist **Magento 2.4.5-p14**. `magento/framework` 103.0.5 verlangt `php ~7.4.0||~8.1.0`,
also **PHP 8.1** – mit 8.2 bricht schon `composer install` ab.

- GitHub-Runner: `php-version: '8.1'` im Workflow
- Server: `PHP_CLI=/opt/plesk/php/8.1/bin/php`
- Plesk → Domain → Hosting-Einstellungen: **PHP 8.1 FPM** (bei LiteSpeed als FPM-Application)

Verfügbare Plesk-PHP-Versionen prüfen:

```bash
ls -1 /opt/plesk/php/*/bin/php
/opt/plesk/php/8.1/bin/php -v
```

## Einmalige Server-Einrichtung

Verzeichnis unter dem gewählten `APP_PATH` (Beispiel):

```text
APP_PATH/                    z. B. .../ie.gourvita.com/production
  current          -> Symlink auf releases/<timestamp>
  pub              -> current/pub   (Plesk-DocumentRoot)
  releases/
  shared/
    app/etc/env.php
    auth.json
    pub/media/
    pub/sitemap/
    var/session/
    var/log/
    var/importexport/
  .deploy.lock       (wird vom Deploy-Skript verwaltet)
```

- `env.php` und `auth.json` liegen nur unter **`shared/`**, nicht im Release-Artefakt.
- Plesk Document Root: **`production/pub`** bzw. **`staging/pub`** (relativ zum vHost).
- `COMPOSER_BIN` muss die echte Composer-Datei/PHAR sein (kein phpenv-Shim), sie wird als
  `$PHP_CLI "$COMPOSER_BIN"` aufgerufen.

### Plesk-Stolpersteine (aus der .com- / .nl-Migration)

| Symptom | Ursache / Lösung |
|---------|------------------|
| `vhostmng-structure failed: Cannot create directory …/pub` | `current`-Symlink fehlt oder zeigt ins Leere. Erst `releases/`, `shared/`, `current` und `pub → current/pub` anlegen, dann den Document Root in Plesk setzen. |
| 403 Forbidden auf alle PHP-Dateien | Plesk → Apache & nginx: **„Follow symbolic links einschränken“ deaktivieren** (Release-Layout arbeitet mit Symlinks). |
| `MIME type … x-httpd-phpXX … access denied` | Falsche PHP-Handler-Version in den Hosting-Einstellungen. Auf **PHP 8.1 FPM** stellen. |
| `open_basedir restriction in effect … /home/gourvitanl/…` | Shared-Symlinks zeigen noch auf alte cPanel-Pfade. Auf `…/ie.gourvita.com/<env>/shared/…` umbiegen; `open_basedir` = `{WEBSPACEROOT}{/}:{TMP}{/}`. |

## Referenz

- Workflow: [`.github/workflows/deploy-direct.yml`](../.github/workflows/deploy-direct.yml)
- **Staging Schritt für Schritt** (Magento schon im Ordner): [`STAGING-SERVER-STEPS.md`](STAGING-SERVER-STEPS.md)
