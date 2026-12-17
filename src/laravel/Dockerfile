FROM php:8.5-cli

# Instalamos dependencias
RUN apt-get update && apt-get install -y git unzip libzip-dev

# Instalamos extensiones PHP
RUN docker-php-ext-install pdo_mysql zip

# Instalamos Node.js y npm
COPY --from=node:24 /usr/local/bin/node /usr/local/bin/node
COPY --from=node:24 /usr/local/lib/node_modules /usr/local/lib/node_modules

RUN ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm
RUN ln -s /usr/local/lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx

# Instalamos Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1
ENV COMPOSER_HOME=/opt/composer

# Instalamos el instalador de Laravel
RUN composer global require laravel/installer

ENV PATH="/opt/composer/vendor/bin:${PATH}"

# Establecemos el directorio de trabajo
WORKDIR /workspace

# Mantenemos activo el contenedor
CMD ["sleep", "infinity"]