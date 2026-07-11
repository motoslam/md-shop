FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libpq-dev \
    libicu-dev \
    && docker-php-ext-install pdo_pgsql mbstring exif pcntl bcmath gd sockets intl \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

ARG UID=1000
ARG GID=1000
RUN groupadd -g $GID ushop && \
    useradd -u $UID -g ushop -m ushop

WORKDIR /var/www/html

# Копируем права на пользователя
RUN chown -R ushop:ushop /var/www/html

USER ushop

EXPOSE 9000
CMD ["php-fpm"]