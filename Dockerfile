# Use official PHP with Apache
FROM php:8.2-apache

# Install required packages
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy custom Apache config
COPY apache/000-default.conf /etc/apache2/sites-available/000-default.conf

# Copy project files
COPY src/ /var/www/html/

# Install PHPMailer and Stripe
WORKDIR /var/www/html
RUN composer require phpmailer/phpmailer stripe/stripe-php

# Set permissions
RUN chown -R www-data:www-data /var/www/html/

# Expose Apache port
EXPOSE 80