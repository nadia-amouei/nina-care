FROM php:8.4-alpine3.21

RUN apk add --no-cache \
    bash \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libxml2-dev \
    oniguruma-dev \
    curl-dev \
    mysql-client \
    git \
    autoconf \
    gcc \
    g++ \
    make \
    pkgconfig \
    nodejs \
    npm

RUN docker-php-ext-install pdo pdo_mysql mbstring zip xml curl gd

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin --filename=composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-interaction --prefer-dist

RUN npm install

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
