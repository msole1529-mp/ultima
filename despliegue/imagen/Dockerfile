FROM php:8.2-apache
RUN docker-php-ext-install mysqli pdo pdo_mysql \
    && apt-get update && apt-get install -y curl && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www/html
COPY index.php .
EXPOSE 80




