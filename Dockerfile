FROM php:8.4-fpm
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev libonig-dev libzip-dev unzip git \
    && docker-php-ext-install pdo_pgsql mbstring zip bcmath \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Меняем пользователя и группу пула PHP-FPM с www-data на root
RUN sed -i 's/user = www-data/user = root/g' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/group = www-data/group = root/g' /usr/local/etc/php-fpm.d/www.conf
    
WORKDIR /var/www/html

# Запускаем PHP-FPM с флагом -R (разрешает работу от root)
CMD ["php-fpm", "-R"]
