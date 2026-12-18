
FROM docker.io/library/php:8.2-apache

RUN docker-php-ext-install mysqli

RUN apt-get update && \
    apt-get install -y nano && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

EXPOSE 80
