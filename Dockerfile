FROM php:8.2-apache

RUN a2enmod rewrite headers

COPY docker/apache-site.conf /etc/apache2/conf-available/imc-site.conf
RUN a2enconf imc-site

WORKDIR /var/www/html
COPY . /var/www/html/

EXPOSE 80
