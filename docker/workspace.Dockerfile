FROM php:8.4-cli

# Install system dependencies and PHP extensions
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
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp

RUN docker-php-ext-install -j$(nproc) \
    gd \
    iconv \
    pdo \
    pdo_sqlite \
    intl \
    sockets \
    zip \
    mbstring \
    exif \
    pcntl \
    bcmath

RUN pecl install redis || echo "Redis already installed"
RUN docker-php-ext-enable redis

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Set working directory
WORKDIR /var/www/html

# Copy Supervisor and Cron configuration
COPY ./supervisor/default.conf /etc/supervisord.conf
COPY ./supervisor/crontab /etc/cron.d/laravel-cron
RUN chmod 644 /etc/supervisord.conf \
    && chmod 644 /etc/cron.d/laravel-cron \
    && crontab /etc/cron.d/laravel-cron

# Copy entrypoint script
COPY ./supervisor/init.sh /usr/local/bin/init.sh
RUN chmod +x /usr/local/bin/init.sh

# Copy application files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /etc/supervisord.conf \
    && chown -R www-data:www-data /etc/cron.d/laravel-cron \
    && chown -R www-data:www-data /var/www/html

# Use entrypoint to initialize directories and start Supervisor
ENTRYPOINT ["/usr/local/bin/init.sh"]
CMD ["supervisord", "-c", "/etc/supervisord.conf"]
