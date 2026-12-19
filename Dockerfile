```dockerfile
# Menggunakan PHP base image
FROM php:8.2-cli

# Mengatur direktori kerja di dalam container
WORKDIR /app

# Install dependensi sistem yang dibutuhkan oleh Laravel dan PostgreSQL
RUN apt-get update && apt-get install -y \
    libzip-dev \
    unzip \
    libpq-dev

# Install ekstensi PHP yang dibutuhkan
RUN docker-php-ext-install pdo_pgsql zip bcmath

# Install Composer (manajer paket untuk PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Salin file aplikasi ke dalam container
COPY . .

# Jalankan composer install untuk mengunduh semua library PHP
RUN composer install --no-dev --no-interaction --optimize-autoloader

# Atur izin folder yang benar untuk Laravel
RUN chown -R www-data:www-data storage bootstrap/cache
RUN chmod -R 775 storage bootstrap/cache
```