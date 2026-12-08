FROM php:8.3-apache AS web

# Εγκατάσταση των GPG keys και άλλων απαιτούμενων πακέτων
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    apt-transport-https \
    gnupg \
    debian-archive-keyring \
    libzip-dev \
    zip \
    unzip \
    curl \
    git \
    nano && apt-get clean && rm -rf /var/lib/apt/lists/*

# Ενεργοποίηση Apache mod_rewrite
RUN a2enmod rewrite

# Εγκατάσταση PHP extensions
RUN docker-php-ext-install pdo_mysql zip

# Εγκατάσταση Node.js και npm
RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash - && \
    apt-get install -y nodejs

# Ρύθμιση DocumentRoot του Apache για Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Όρια για μεγάλα αρχεία (PHP και Apache)
RUN printf "upload_max_filesize=500M\npost_max_size=1100M\nmax_execution_time=300\nmax_input_time=300\n" > /usr/local/etc/php/conf.d/uploads.ini
RUN echo "LimitRequestBody 1153433600" > /etc/apache2/conf-available/uploads.conf && a2enconf uploads

# Ορισμός Working Directory
WORKDIR /var/www/html

# Αντιγραφή του project
COPY . /var/www/html

# Εγκατάσταση Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Ορισμός περιβάλλοντος για τον Composer
ENV COMPOSER_ALLOW_SUPERUSER=1

# Εγκατάσταση των npm εξαρτήσεων
RUN npm install && npm run build

# Φάκελοι που εξαιρούνται από το .dockerignore
RUN mkdir -p storage/app/public storage/app/private storage/logs \
    storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache

RUN composer install --no-dev --optimize-autoloader

RUN php artisan storage:link

# Αντιγραφή .env και δημιουργία κλειδιού Laravel
RUN cp .env.example .env
RUN php artisan key:generate

RUN touch storage/logs/laravel.log

# Ορισμός σωστών δικαιωμάτων σε storage & bootstrap/cache
RUN chown -R www-data:www-data storage bootstrap/cache

# Αντιγραφή του entrypoint script (και διόρθωση τερματισμών γραμμής των Windows)
COPY docker-entrypoint.sh /usr/local/bin/
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh && chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
