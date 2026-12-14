FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql
RUN a2enmod rewrite headers

COPY . /var/www/html
RUN chown -R www-data:www-data /var/www/html/assets/uploads

EXPOSE 80
