FROM php:7.4-fpm

# Instalar extensiones necesarias
RUN apt-get update && apt-get install -y \
    libcurl4-openssl-dev \
    && docker-php-ext-install mysqli curl pdo_mysql

# Configurar zona horaria
RUN echo "date.timezone = America/Argentina/Buenos_Aires" > /usr/local/etc/php/conf.d/timezone.ini

# Configurar charset latin1 (como el servidor)
RUN echo "default_charset = ISO-8859-1" > /usr/local/etc/php/conf.d/charset.ini

# Forzar mbstring a usar ISO-8859-1
RUN echo "mbstring.internal_encoding = ISO-8859-1" >> /usr/local/etc/php/conf.d/charset.ini \
    && echo "mbstring.http_input = ISO-8859-1" >> /usr/local/etc/php/conf.d/charset.ini \
    && echo "mbstring.http_output = ISO-8859-1" >> /usr/local/etc/php/conf.d/charset.ini

WORKDIR /var/www/html