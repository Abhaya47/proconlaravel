FROM php:8.4.13-fpm-alpine3.22

##install os dependencies add more if you need extra stuff
RUN apk add --no-cache curl php84-pdo_mysql

# Install Composer globally
RUN curl -sS https://getcomposer.org/installer | php \
    && mv composer.phar /usr/local/bin/composer \
    && chmod +x /usr/local/bin/composer
RUN chmod u+w /var/www/html
RUN docker-php-ext-install mysqli

ENTRYPOINT ["php", "-S", "0.0.0.0:80", "-t", "/var/www/html/public"]