#!/usr/bin/env bash
# cPanel Git pull deployment. Never import .env, DB, user uploads or local review data.
set -Eeuo pipefail
umask 022
DOMAIN=godeepafricasafari.com
MODE="${1:---check}"
[[ "$MODE" == --check || "$MODE" == --deploy ]] || { echo "Usage: bash scripts/cpanel-deploy.sh [--check|--deploy]" >&2; exit 2; }
fail() { printf 'Deployment stopped: %s\n' "$*" >&2; exit 1; }
log() { printf '%s\n' "$*"; }

REPO="$(git -C "$(dirname "${BASH_SOURCE[0]}")/.." rev-parse --show-toplevel)" || fail "Run from the cPanel-managed Git checkout."
REPO="$(cd "$REPO" && pwd -P)"
HOME_ROOT="$(cd "$HOME" && pwd -P)"
within_home() { [[ "$1" == "$HOME_ROOT/"* && "$1" != "$HOME_ROOT" ]]; }
within_home "$REPO" || fail "Repository is outside account home."
origin="$(git -C "$REPO" config --get remote.origin.url || true)"
[[ "$origin" =~ github\.com[:/]raydanielg/godepasafaris(\.git)?$ ]] || fail "Unexpected GitHub origin; verify the Go Deep repository."
[[ -z "$(git -C "$REPO" status --porcelain)" ]] || fail "Git working tree is not clean. Back up changes and uploaded files; do not reset or clean blindly."
REVISION="$(git -C "$REPO" rev-parse HEAD)"
log "Git HEAD: $REVISION"

# Configuration is a plain key=value file outside Git and the website.
CONFIG="${GODEEP_DEPLOY_CONFIG:-$HOME_ROOT/.godeep-deploy.conf}"
APP_ROOT=""
DOCUMENT_ROOT=""
PHP_BIN=""
RUN_MIGRATIONS=0
BACKUP_CONFIRMED=0
ALLOW_LEGACY_WEBROOT=0
ALLOW_SPLIT_PUBLIC=0
if [[ -f "$CONFIG" ]]; then
    config_real="$(realpath "$CONFIG")"
    within_home "$config_real" || fail "Deployment config must be within your account home."
    while IFS= read -r line || [[ -n "$line" ]]; do
        line="${line%$'\r'}"
        [[ -z "$line" || "$line" == '#'* ]] && continue
        [[ "$line" == *=* ]] || fail "Invalid deployment config line."
        key="${line%%=*}"; value="${line#*=}"
        case "$key" in
            APP_ROOT) APP_ROOT="$value" ;;
            DOCUMENT_ROOT) DOCUMENT_ROOT="$value" ;;
            PHP_BIN) PHP_BIN="$value" ;;
            RUN_MIGRATIONS) RUN_MIGRATIONS="$value" ;;
            BACKUP_CONFIRMED) BACKUP_CONFIRMED="$value" ;;
            ALLOW_LEGACY_WEBROOT) ALLOW_LEGACY_WEBROOT="$value" ;;
            ALLOW_SPLIT_PUBLIC) ALLOW_SPLIT_PUBLIC="$value" ;;
            *) fail "Unknown deployment config field: $key" ;;
        esac
    done < "$CONFIG"
fi
for value in "$RUN_MIGRATIONS" "$BACKUP_CONFIRMED" "$ALLOW_LEGACY_WEBROOT" "$ALLOW_SPLIT_PUBLIC"; do
    [[ "$value" == 0 || "$value" == 1 ]] || fail "Boolean settings must be 0 or 1."
done

# Choose a real CLI PHP >= 8.3, or use the exact MultiPHP version configured in the file.
if [[ -z "$PHP_BIN" ]]; then
    for candidate in /usr/local/bin/php /usr/local/bin/ea-php84 /usr/local/bin/ea-php83 "$(command -v php || true)"; do
        [[ -n "$candidate" && -x "$candidate" ]] || continue
        if "$candidate" -r 'exit(PHP_SAPI === "cli" && PHP_VERSION_ID >= 80300 ? 0 : 1);'; then PHP_BIN="$candidate"; break; fi
    done
fi
[[ -n "$PHP_BIN" && -x "$PHP_BIN" ]] || fail "Set PHP_BIN to the domain's PHP 8.3+ CLI executable."
"$PHP_BIN" -r 'exit(PHP_SAPI === "cli" && PHP_VERSION_ID >= 80300 && extension_loaded("pdo_mysql") ? 0 : 1);' || fail "PHP CLI must be 8.3+ with pdo_mysql."

# Query hosting metadata if supported. Only the exact Go Deep domain is accepted.
# cPanel documents that fields may differ by host: fail closed if no exact document root.
UAPI="$(command -v uapi || true)"
[[ -n "$UAPI" ]] || { [[ ! -x /usr/local/cpanel/bin/uapi ]] || UAPI=/usr/local/cpanel/bin/uapi; }
DETECTED=""
if [[ -n "$UAPI" ]]; then
    DETECTED="$("$UAPI" --output=json DomainInfo domains_data format=list 2>/dev/null | "$PHP_BIN" -r '
        $j=json_decode(stream_get_contents(STDIN),true);
        if (empty($j["result"]["status"])) exit(1);
        $domain=$argv[1];
        $walk=function($node) use (&$walk,$domain) {
            if(!is_array($node)) return;
            $name=$node["domain"]??$node["servername"]??null;
            $path=$node["documentroot"]??$node["document_root"]??null;
            if(is_string($name)&&strtolower($name)===$domain&&is_string($path)&&str_starts_with($path,"/")){echo $path;exit(0);}
            foreach($node as $v) if(is_array($v)) $walk($v);
        };
        $walk($j["result"]["data"]??[]); exit(1);
    ' "$DOMAIN" || true)"
fi
if [[ -n "$DETECTED" ]]; then
    [[ -d "$DETECTED" ]] || fail "cPanel returned a nonexistent document root."
    DETECTED="$(cd "$DETECTED" && pwd -P)"
    if [[ -n "$DOCUMENT_ROOT" ]]; then
        [[ -d "$DOCUMENT_ROOT" ]] || fail "Configured document root does not exist."
        [[ "$(cd "$DOCUMENT_ROOT" && pwd -P)" == "$DETECTED" ]] || fail "Configured document root does not match cPanel's domain."
    fi
    DOCUMENT_ROOT="$DETECTED"
fi
[[ -n "$DOCUMENT_ROOT" && -d "$DOCUMENT_ROOT" ]] || fail "Confirm Domains > Document Root for $DOMAIN and put DOCUMENT_ROOT in $CONFIG."
DOCUMENT_ROOT="$(cd "$DOCUMENT_ROOT" && pwd -P)"
within_home "$DOCUMENT_ROOT" || fail "Document root is outside account home."

# Derive APP_ROOT only when its relationship to the verified public root is clear.
if [[ -z "$APP_ROOT" ]]; then
    if [[ -f "$DOCUMENT_ROOT/artisan" && -f "$DOCUMENT_ROOT/.env" ]]; then
        APP_ROOT="$DOCUMENT_ROOT"
    elif [[ "$(basename "$DOCUMENT_ROOT")" == public && -f "$(dirname "$DOCUMENT_ROOT")/artisan" && -f "$(dirname "$DOCUMENT_ROOT")/.env" ]]; then
        APP_ROOT="$(dirname "$DOCUMENT_ROOT")"
    else
        fail "Set APP_ROOT to the existing Laravel application directory (not a guessed folder)."
    fi
fi
[[ -d "$APP_ROOT" ]] || fail "Application root does not exist."
APP_ROOT="$(cd "$APP_ROOT" && pwd -P)"
within_home "$APP_ROOT" || fail "Application root is outside account home."
[[ -f "$APP_ROOT/artisan" && -f "$APP_ROOT/.env" && -f "$APP_ROOT/vendor/autoload.php" && -d "$APP_ROOT/public" ]] || fail "Application root is not an existing configured Laravel site."
APP_PUBLIC="$(cd "$APP_ROOT/public" && pwd -P)"
within_home "$APP_PUBLIC" || fail "Laravel public directory outside account home."

if [[ "$DOCUMENT_ROOT" == "$APP_PUBLIC" ]]; then
    SERVED_PUBLIC="$APP_PUBLIC"
elif [[ "$DOCUMENT_ROOT" == "$APP_ROOT" ]]; then
    [[ "$ALLOW_LEGACY_WEBROOT" == 1 ]] || fail "Legacy layout: the web root is the Laravel root. Prefer Laravel public/; or confirm this existing layout with ALLOW_LEGACY_WEBROOT=1."
    [[ -f "$APP_ROOT/.htaccess" && -f "$APP_PUBLIC/.htaccess" ]] || fail "Legacy layout requires root and public .htaccess."
    grep -Fq 'public/$1' "$APP_ROOT/.htaccess" || fail "Legacy root rewrite to public/ is not present; review document root."
    SERVED_PUBLIC="$APP_PUBLIC"
else
    [[ "$ALLOW_SPLIT_PUBLIC" == 1 ]] || fail "Separate public root: verify existing index.php and media mapping; set ALLOW_SPLIT_PUBLIC=1."
    [[ -f "$DOCUMENT_ROOT/index.php" && -f "$DOCUMENT_ROOT/.htaccess" ]] || fail "Separate public root is missing its live index.php or rewrite file."
    grep -q 'vendor/autoload.php' "$DOCUMENT_ROOT/index.php" || fail "Separate index.php does not reference Laravel vendor."
    grep -q 'bootstrap/app.php' "$DOCUMENT_ROOT/index.php" || fail "Separate index.php does not reference Laravel bootstrap."
    SERVED_PUBLIC="$DOCUMENT_ROOT"
    log "Separate public root: preserve its customized index.php, .htaccess and storage link."
fi
log "Repository: $REPO"
log "Application root: $APP_ROOT"
log "Domain document root: $DOCUMENT_ROOT"
log "PHP CLI: $PHP_BIN"
if [[ "$APP_ROOT" == "$REPO" ]]; then
    log "In-place checkout: Update from Remote already changes application files. Back up before pulling."
else
    command -v rsync >/dev/null || fail "rsync must be available for a separate application target."
fi
if [[ "$SERVED_PUBLIC" != "$APP_PUBLIC" ]]; then command -v rsync >/dev/null || fail "rsync is required for a separate document root."; fi

# Read only the necessary deployment settings; do not print credentials or replace .env.
"$PHP_BIN" -r '
try {
    $root=$argv[1]; require $root."/vendor/autoload.php";
    $v=Dotenv\Dotenv::parse(file_get_contents($root."/.env"));
    $debug=strtolower((string)($v["APP_DEBUG"]??"true"));
    exit(($v["APP_ENV"]??"")==="production" && in_array($debug,["false","0","(false)"],true) &&
        rtrim($v["APP_URL"]??"","/")==="https://godeepafricasafari.com" &&
        in_array($v["DB_CONNECTION"]??"",["mysql","mariadb"],true) &&
        !empty($v["APP_KEY"]) ? 0 : 1);
} catch(Throwable $e) { exit(1); }' "$APP_ROOT" || fail "Verify server .env: production, APP_DEBUG=false, canonical HTTPS URL, MySQL/MariaDB, and existing APP_KEY. No secrets were printed."
[[ -f "$REPO/public/build/manifest.json" && -f "$REPO/vendor/autoload.php" ]] || fail "Committed vendor and Vite production assets are missing."
[[ -w "$APP_ROOT/storage" && -w "$APP_ROOT/bootstrap/cache" && -w "$SERVED_PUBLIC" ]] || fail "Storage, cache, and public directory must be writable by cPanel account."

# Compare the source migration filenames with current production migration history.
# This is read-only; in a separate deployment this happens before copying files.
migration_status="$(cd "$APP_ROOT" && "$PHP_BIN" artisan migrate:status --path="$REPO/database/migrations" --realpath --no-ansi --no-interaction 2>&1)" || fail "Could not read migration status. Check DB connection and existing migrations in a private terminal."
if grep -qiE '(^|[[:space:]])pending([[:space:]]|$)' <<< "$migration_status"; then
    log "Pending migration(s) detected."
    [[ "$RUN_MIGRATIONS" == 1 && "$BACKUP_CONFIRMED" == 1 ]] || fail "Back up the production database and set RUN_MIGRATIONS=1 plus BACKUP_CONFIRMED=1 before this release."
else
    log "No pending migrations reported."
fi
if [[ "$MODE" == --check ]]; then
    log "Preflight passed. No files, data, or caches changed."
    exit 0
fi
[[ "$BACKUP_CONFIRMED" == 1 ]] || fail "Confirm backup of production DB, app, .env and media, then set BACKUP_CONFIRMED=1."

# Copy only committed files for separate targets. Runtime media, secrets,
# live storage, caches and customized public entrypoints are not mirrored/deleted.
stage=""
cleanup_stage() {
    if [[ -n "$stage" && "$stage" == "$HOME_ROOT/.godeep-stage."* && -d "$stage" ]]; then
        rm -rf -- "$stage"
    fi
}
trap cleanup_stage EXIT
if [[ "$APP_ROOT" != "$REPO" || "$SERVED_PUBLIC" != "$APP_PUBLIC" ]]; then
    stage="$(mktemp -d "$HOME_ROOT/.godeep-stage.XXXXXXXX")"
    git -C "$REPO" archive "$REVISION" | tar -xf - -C "$stage"
    public_exclusions=(--exclude=/storage --exclude=/uploads --exclude=/images/blog --exclude=/images/safaris --exclude=/images/kilimanjaro --exclude=/images/destinations --exclude=/images/impact/stories --exclude=/images/impact/gallery --exclude=/deploy-revision.txt --exclude=/.htaccess --exclude=/.user.ini)
    if [[ "$APP_ROOT" != "$REPO" ]]; then
        for dir in app config lang resources routes vendor; do
            [[ -d "$stage/$dir" ]] || fail "Missing committed directory: $dir"
            rsync -rlt --safe-links -- "$stage/$dir/" "$APP_ROOT/$dir/"
        done
        rsync -rlt --safe-links --exclude='*.sqlite*' -- "$stage/database/" "$APP_ROOT/database/"
        rsync -rlt --safe-links --exclude=/cache -- "$stage/bootstrap/" "$APP_ROOT/bootstrap/"
        for f in artisan composer.json composer.lock; do
            cp -- "$stage/$f" "$APP_ROOT/$f"
        done
        rsync -rlt --safe-links "${public_exclusions[@]}" -- "$stage/public/" "$APP_PUBLIC/"
        # Existing host-specific .htaccess / PHP handler rules are retained.
        if [[ ! -f "$APP_PUBLIC/.htaccess" ]]; then cp -- "$stage/public/.htaccess" "$APP_PUBLIC/.htaccess"; fi
        log "Application source and public assets copied without deleting destination files."
    fi
    if [[ "$SERVED_PUBLIC" != "$APP_PUBLIC" ]]; then
        rsync -rlt --safe-links "${public_exclusions[@]}" --exclude=/index.php -- "$stage/public/" "$SERVED_PUBLIC/"
        log "Separate document-root assets copied; live entrypoint and media preserved."
    fi
fi

cd "$APP_ROOT"
# Clear generated config/routes/views, not the application cache or sessions.
"$PHP_BIN" artisan config:clear --no-interaction
"$PHP_BIN" artisan route:clear --no-interaction
"$PHP_BIN" artisan view:clear --no-interaction
"$PHP_BIN" artisan event:clear --no-interaction
"$PHP_BIN" artisan clear-compiled --no-interaction
if [[ "$RUN_MIGRATIONS" == 1 ]]; then
    "$PHP_BIN" artisan migrate --force --no-interaction
fi
"$PHP_BIN" artisan route:list --path=kilimanjaro --no-interaction > /dev/null
# Release proof: only publish after all required tasks succeed. No environment or user data.
marker="$(mktemp "$SERVED_PUBLIC/.deploy-revision.XXXXXXXX")"
printf 'commit=%s\ndeployed_utc=%s\n' "$REVISION" "$(date -u +%FT%TZ)" > "$marker"
chmod 644 "$marker"
mv -- "$marker" "$SERVED_PUBLIC/deploy-revision.txt"
log "Deployment tasks succeeded for $REVISION."
log "Verify https://$DOMAIN/deploy-revision.txt (and actual Kilimanjaro/Arusha pages)."
