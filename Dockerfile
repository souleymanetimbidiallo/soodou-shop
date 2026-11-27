FROM php:8.3-apache

# Seul le dossier public/ est exposé : le code, la configuration et le SQL restent hors de la racine web
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

RUN docker-php-ext-install pdo_mysql \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && echo "upload_max_filesize = 4M" > "$PHP_INI_DIR/conf.d/uploads.ini" \
    && echo "expose_php = Off" > "$PHP_INI_DIR/conf.d/security.ini"

COPY . /var/www/html/

# Les photos envoyées depuis le back-office sont enregistrées ici
RUN chown -R www-data:www-data /var/www/html/public/images/products
