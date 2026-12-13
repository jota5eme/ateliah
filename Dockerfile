FROM php:8.2-cli

# Instalar dependências do sistema necessárias para compilar extensões do PHP
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    && rm -rf /var/lib/apt/lists/*

# Instalar extensões necessárias do PHP
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_pgsql \
        mbstring \
        zip \
        exif \
        pcntl \
        bcmath \
        gd

# Instalar o Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Definir o diretório de trabalho
WORKDIR /var/www

# Copiar todos os arquivos do projeto para dentro do container
COPY . /var/www

# Instalar as dependências do Laravel
RUN composer install --no-dev --optimize-autoloader

# Ajustar permissões das pastas essenciais
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Expor a porta 80
EXPOSE 80

# Comando que roda ao iniciar o site
CMD php artisan migrate --force && php artisan storage:link || true && php artisan serve --host=0.0.0.0 --port=80
