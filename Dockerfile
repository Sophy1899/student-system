FROM php:8.3-fpm-alpine

RUN apk add --no-cache bash git unzip nodejs npm libzip-dev oniguruma-dev icu-dev zlib-dev sqlite-dev
RUN docker-php-ext-install pdo pdo_mysql pdo_sqlite mbstring xml tokenizer zip
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html

COPY composer.json composer.lock* ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs

COPY package.json package-lock.json* ./
RUN npm install

COPY . .
RUN if [ ! -f .env ]; then cp .env.example .env; fi \
 && touch database/database.sqlite \
 && if grep -q '^# DB_DATABASE=' .env; then \
      sed -i 's~^# DB_DATABASE=.*~DB_DATABASE=/var/www/html/database/database.sqlite~' .env; \
    elif grep -q '^DB_DATABASE=' .env; then \
      sed -i 's~^DB_DATABASE=.*~DB_DATABASE=/var/www/html/database/database.sqlite~' .env; \
    else \
      echo 'DB_DATABASE=/var/www/html/database/database.sqlite' >> .env; \
    fi
RUN php artisan key:generate --ansi
RUN php artisan migrate --force
RUN npm run build

RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000
CMD ["sh", "-lc", "php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]
