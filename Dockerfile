FROM php:8.2-apache

# Pastikan hanya satu MPM (prefork) yang aktif
RUN rm -f /etc/apache2/mods-enabled/mpm_*.load /etc/apache2/mods-enabled/mpm_*.conf \
    && a2enmod mpm_prefork

RUN docker-php-ext-install mysqli pdo_mysql \
    && docker-php-ext-enable mysqli

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# Railway bagi PORT secara dinamik; Apache perlu listen pada port tu
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-80}/\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
