#!/bin/sh
set -eu

cd /var/www/html

# O Render fornece o endereco publico e o hostname em tempo de execucao.
export APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL:-}}"
export SANCTUM_STATEFUL_DOMAINS="${SANCTUM_STATEFUL_DOMAINS:-${RENDER_EXTERNAL_HOSTNAME:-}}"
export CORS_ALLOWED_ORIGINS="${CORS_ALLOWED_ORIGINS:-$APP_URL}"

# Falha antes de iniciar se a configuracao estiver incompleta.
: "${APP_KEY:?Configure APP_KEY no Render}"
: "${APP_URL:?Configure APP_URL no Render}"
: "${DB_URL:?Configure DB_URL com o PostgreSQL do Render}"
: "${SANCTUM_STATEFUL_DOMAINS:?Configure o dominio do Render no Sanctum}"

[ "$APP_ENV" = production ] || exit 1
[ "$APP_DEBUG" = false ] || exit 1
[ "$DB_CONNECTION" = pgsql ] || exit 1
[ "$SESSION_SECURE_COOKIE" = true ] || exit 1
[ "$SESSION_ENCRYPT" = true ] || exit 1

case "$APP_URL" in
    https://*) ;;
    *) echo 'APP_URL deve utilizar HTTPS.' >&2; exit 1 ;;
esac

# Executa os comandos como o mesmo usuario dos processos PHP.
# Nao imprime credenciais, nao recria tabelas nem gera APP_KEY.
runuser -u www-data -- php artisan package:discover --ansi
runuser -u www-data -- php artisan migrate --force
runuser -u www-data -- php artisan db:seed --force

exec apache2-foreground