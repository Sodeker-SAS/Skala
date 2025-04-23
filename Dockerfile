FROM php:8.2-fpm

# Instalar dependencias del sistema y extensiones PHP requeridas
RUN apt-get update && \
    apt-get install -y \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev && \
    docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install -j$(nproc) gd zip pdo pdo_mysql

RUN apt update && apt install -y libicu-dev \
    && docker-php-ext-install intl \
    && docker-php-ext-enable intl

# Instalar extensiones necesarias
RUN apt-get update && apt-get install -y libzip-dev && docker-php-ext-install pdo_mysql zip

# Configurar límites de tamaño de archivo en PHP
RUN echo "upload_max_filesize=20M" >> /usr/local/etc/php/conf.d/uploads.ini
RUN echo "post_max_size=20M" >> /usr/local/etc/php/conf.d/uploads.ini
RUN echo "memory_limit=128M" >> /usr/local/etc/php/conf.d/uploads.ini
RUN echo "max_execution_time=300" >> /usr/local/etc/php/conf.d/uploads.ini


# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    unzip \
    curl \
    libzip-dev \
    && docker-php-ext-install pdo_mysql zip

# Instalar Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Crear comando personalizado para correr el servidor
RUN echo 'php artisan serve --host=0.0.0.0 --port=8000' > /usr/local/bin/serve && chmod +x /usr/local/bin/serve

# Establecer el directorio de trabajo
WORKDIR /var/www/html

