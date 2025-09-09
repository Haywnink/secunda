FROM php:8.3-fpm-alpine

# Системные зависимости
RUN apk add --no-cache bash git curl libpq-dev oniguruma-dev icu-dev libzip-dev zip unzip

# PHP расширения
RUN docker-php-ext-install pdo pdo_mysql pdo_pgsql mbstring intl zip

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Установка зависимостей (без dev)
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-scripts --no-interaction --no-progress || true

# Копируем весь проект
COPY . .

# Финальный composer install
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress

CMD ["php-fpm"]
