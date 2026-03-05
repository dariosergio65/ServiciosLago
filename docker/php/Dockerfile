FROM php:7.4-fpm

# Instalar extensiones requeridas
RUN apt-get update && apt-get install -y \
    libcurl4-openssl-dev \
    && docker-php-ext-install mysqli curl

# Configurar zona horaria
RUN echo "date.timezone = America/Argentina/Buenos_Aires" > /usr/local/etc/php/conf.d/timezone.ini

# Configurar charset latin1 (como el servidor)
RUN echo "default_charset = latin1" > /usr/local/etc/php/conf.d/charset.ini

WORKDIR /var/www/html