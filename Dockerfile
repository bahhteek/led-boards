FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libwebp-dev \
        libzip-dev \
        unzip \
        less \
        default-mysql-client \
        curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        mysqli \
        pdo_mysql \
        zip \
        gd \
        intl \
        exif \
        opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY docker/php.ini /usr/local/etc/php/conf.d/wordpress.ini
COPY docker/apache.conf /etc/apache2/conf-available/wordpress.conf
RUN a2enconf wordpress

COPY docker/wp-cli.phar /usr/local/bin/wp
RUN chmod +x /usr/local/bin/wp

WORKDIR /var/www/html
