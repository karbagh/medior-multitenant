FROM php:8.4-fpm

RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip-dev \
    zip \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libonig-dev \
    libxml2-dev \
    libgd-dev \
    libmagickwand-dev \
    libjpeg62-turbo-dev \
    supervisor \
    telnet \
    cron \
    sqlite3 \
    libsqlite3-dev

RUN docker-php-ext-configure zip
RUN docker-php-ext-configure gd --with-freetype=/usr/include/ --with-jpeg=/usr/include/ --with-webp=/usr/include/

RUN docker-php-ext-install -j$(nproc) \
    iconv \
    pdo \
    pdo_sqlite \
    intl \
    sockets \
    zip \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd

RUN pecl install redis || echo "Redis already installed"
RUN docker-php-ext-enable redis

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin \
    --filename=composer

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Expose port for PHP-FPM
EXPOSE 9000

# Run PHP-FPM
CMD ["php-fpm"]
