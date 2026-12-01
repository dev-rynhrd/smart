FROM dunglas/frankenphp:1-php8.6-alpine

# Set the working directory in the container
WORKDIR /var/www/smart

# Install minimal dev utilities & PHP extensions (OPcache is built into PHP 8.5+ core)
RUN apk update && apk upgrade --no-cache && apk add --no-cache \
    ca-certificates \
    git \
    unzip \
    bash \
    && install-php-extensions \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    gmp \
    zip \
    intl

# Install GPG-verified Microsoft ODBC Driver 18 and compile sqlsrv/pdo_sqlsrv via official PIE
COPY docker/install-sqlsrv.sh /tmp/install-sqlsrv.sh
RUN --mount=type=bind,from=ghcr.io/php/pie:bin,source=/pie,target=/usr/local/bin/pie \
    sh /tmp/install-sqlsrv.sh && rm -f /tmp/install-sqlsrv.sh

# Configure PHP settings, safe git directory for bind mounts, and Composer
RUN git config --global --add safe.directory /var/www/smart
COPY docker/docker-php-size.ini /usr/local/etc/php/conf.d
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Copy Node.js 24 musl binaries directly to match Alpine runtime and prod node-builder
COPY --from=node:24-alpine /usr/local/bin/node /usr/local/bin/node
COPY --from=node:24-alpine /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -sf ../lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -sf ../lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx

# Copy and set the entrypoint script
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Expose ports: 80 (FrankenPHP / HTTP), 5173 (Vite dev server)
EXPOSE 80 5173

# Container startup entrypoint
ENTRYPOINT ["entrypoint.sh"]