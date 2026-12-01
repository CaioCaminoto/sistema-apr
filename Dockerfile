FROM php:8.5-apache

WORKDIR /var/www/html

# Extensoes necessarias para Laravel e PostgreSQL.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpq-dev libicu-dev libzip-dev unzip \
    && docker-php-ext-install -j2 pdo_pgsql intl zip bcmath \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# O contexto e a raiz do repositorio; .dockerignore exclui dados locais.
COPY backend/ ./

RUN mkdir -p storage/framework/cache/data storage/framework/sessions \
        storage/framework/views storage/logs bootstrap/cache \
    && COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev \
        --no-interaction --prefer-dist --optimize-autoloader --no-scripts \
    && chown -R www-data:www-data storage bootstrap/cache

# Publica somente a interface estatica na raiz publica do Laravel.
COPY frontend/ ./public/

# Na imagem de deploy, a API e o site compartilham a mesma origem.
RUN sed -i 's|connect-src '\''self'\'' http://127.0.0.1:8000|connect-src '\''self'\''|g' \
        public/index.html public/dashboard.html public/imprimir.html \
    && printf 'Listen ${PORT}\n' > /etc/apache2/ports.conf \
    && printf 'ServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-available/apr-hardening.conf \
    && a2enconf apr-hardening \
    && printf 'StartServers 1\nMinSpareServers 1\nMaxSpareServers 2\nMaxRequestWorkers 3\nMaxConnectionsPerChild 500\n' \
        > /etc/apache2/mods-available/mpm_prefork.conf \
    && printf 'memory_limit=128M\npost_max_size=8M\nupload_max_filesize=2M\ndisplay_errors=Off\nlog_errors=On\nexpose_php=Off\n' \
        > /usr/local/etc/php/conf.d/apr.ini

COPY deploy/apache.conf /etc/apache2/sites-available/000-default.conf
COPY deploy/start.sh /usr/local/bin/apr-start
RUN sed -i 's/\r$//' /usr/local/bin/apr-start \
    && chmod 0755 /usr/local/bin/apr-start

ENV PORT=10000 \
    APP_ENV=production \
    APP_DEBUG=false \
    DB_CONNECTION=pgsql \
    SESSION_DRIVER=database \
    SESSION_ENCRYPT=true \
    SESSION_SECURE_COOKIE=true \
    SESSION_HTTP_ONLY=true \
    SESSION_SAME_SITE=lax \
    CACHE_STORE=database \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=warning

EXPOSE 10000
CMD ["/usr/local/bin/apr-start"]