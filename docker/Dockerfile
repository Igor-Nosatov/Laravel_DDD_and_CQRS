FROM php:8.4-fpm

# Рабочая директория
WORKDIR /var/www

# Устанавливаем зависимости
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev libzip-dev zip unzip \
    libfreetype6-dev libjpeg62-turbo-dev libgd-dev \
    jpegoptim optipng pngquant gifsicle vim supervisor cron \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip opcache \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Устанавливаем Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Создаём пользователя laravel
RUN useradd -G www-data,root -u 1000 -d /home/laravel laravel \
    && mkdir -p /home/laravel/.composer \
    && chown -R laravel:laravel /home/laravel

# Копируем код приложения
COPY --chown=laravel:laravel . /var/www

# Переключаемся на пользователя
USER laravel

# Expose порт для php-fpm
EXPOSE 9000

# Запуск PHP-FPM
CMD ["php-fpm", "-F"]
