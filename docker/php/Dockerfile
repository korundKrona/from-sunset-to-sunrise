FROM php:8.5-fpm-alpine

ARG UID=1000
ARG GID=1000

RUN apk add --no-cache \
    git \
    unzip \
    icu-dev \
    libzip-dev \
    linux-headers \
    shadow \
    $PHPIZE_DEPS

RUN docker-php-ext-install \
    pdo_mysql \
    intl \
    zip

RUN pecl install redis \
    && docker-php-ext-enable redis

RUN addgroup -g ${GID} appgroup || true \
    && adduser -u ${UID} -G appgroup -s /bin/sh -D appuser

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN git config --system --add safe.directory /var/www/html

WORKDIR /var/www/html
RUN chown -R ${UID}:${GID} /var/www/html

USER ${UID}:${GID}
