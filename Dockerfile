FROM php:8.3-apache
RUN docker-php-ext-install mysqli && a2enmod rewrite headers
COPY . /var/www/html/
RUN chmod +x /var/www/html/docker-start.sh
WORKDIR /var/www/html
EXPOSE 8080
CMD ["/var/www/html/docker-start.sh"]
