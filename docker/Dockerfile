# BMIS web container: PHP 8.5 with Apache (mod_php), the extensions BMIS uses,
# and the app in /var/www/html. Build from the project root:
#   docker compose -f docker/compose.yml build
FROM php:8.5-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libjpeg62-turbo-dev libpng-dev libwebp-dev libfreetype6-dev \
 && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
 && docker-php-ext-install -j"$(nproc)" mysqli pdo_mysql gd calendar \
 && apt-get purge -y --auto-remove libjpeg62-turbo-dev libpng-dev libwebp-dev libfreetype6-dev \
 && apt-get install -y --no-install-recommends libjpeg62-turbo libpng16-16 libwebp7 libfreetype6 \
 && rm -rf /var/lib/apt/lists/*

COPY docker/php.ini /usr/local/etc/php/conf.d/bmis.ini
COPY docker/apache-bmis.conf /etc/apache2/conf-available/zz-bmis.conf
RUN a2enconf zz-bmis && a2enmod headers rewrite

COPY --chown=root:root . /var/www/html/
# .htaccess and .user.ini name wrap.php by its XAMPP path; point them at the container path.
RUN sed -i 's#C:/xampp/htdocs/BMIS-master#/var/www/html#g' /var/www/html/.htaccess /var/www/html/.user.ini \
 && mkdir -p /var/www/html/logs \
 && chown -R www-data:www-data /var/www/html/logs /var/www/html/Communication/image \
 && rm -rf /var/www/html/docker

COPY docker/entrypoint.sh /usr/local/bin/bmis-entrypoint
RUN chmod +x /usr/local/bin/bmis-entrypoint
ENTRYPOINT ["bmis-entrypoint"]
CMD ["apache2-foreground"]
