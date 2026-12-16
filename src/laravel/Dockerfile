FROM php:8.5-apache

# actualizamos el sistema
RUN apt-get update

# instalamos librerías y dependencias necesarias
RUN apt-get install -y git unzip zip curl libonig-dev libxml2-dev libzip-dev 
RUN docker-php-ext-install pdo_mysql mbstring xml zip

# activamos la reescritura en apache
RUN a2enmod rewrite
RUN rm -rf /var/lib/apt/lists/*

# montamos composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# montamos Node.js
RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash - && apt-get install -y nodejs && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html