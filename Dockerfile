FROM php:8.2-apache

# Install common PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable Apache rewrite module
RUN a2enmod rewrite

# Install git and other utilities (optional but often useful)
RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip

# Cleanup
RUN apt-get clean && rm -rf /var/lib/apt/lists/*