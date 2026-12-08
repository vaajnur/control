FROM php:7.4-fpm-alpine

RUN apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        oniguruma-dev \
        openssl-dev \
    && apk add --no-cache \
        bash \
        curl \
        libzip \
        unzip \
    && docker-php-ext-install -j$(nproc) \
        mbstring \
        pdo_mysql \
        mysqli \
        opcache \
    && apk del .build-deps \
    && rm -rf /tmp/* /var/cache/apk/* \
    && mkdir -p /var/lib/php/sessions \
    && chown www-data:www-data /var/lib/php/sessions \
    && chmod 773 /var/lib/php/sessions

COPY www.conf /usr/local/etc/php-fpm.d/zz-www.conf
COPY php.ini /usr/local/etc/php/conf.d/zz-control.ini

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 9087
CMD ["php-fpm"]
