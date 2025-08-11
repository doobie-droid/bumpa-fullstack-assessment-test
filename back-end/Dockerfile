FROM php:8.2-fpm

ARG user
ARG uid

WORKDIR /var/www
RUN apt-get update --fix-missing

RUN apt-get update --fix-missing && apt-get install -y \
    default-mysql-client \
    git \
    curl \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
 && docker-php-ext-install pdo_mysql bcmath zip opcache

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

RUN apt-get update

COPY . /var/www

COPY ./.env.example /var/www/.env.example

# Install composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Create system user to run Composer and Artisan Commands
RUN useradd -G www-data,root -u $uid -d /home/$user $user
RUN mkdir -p /home/$user/.composer && \
    chown -R $user:$user /home/$user

# Set working directory
WORKDIR /var/www

USER $user

COPY init.sh /usr/local/bin/init.sh
ENTRYPOINT ["sh", "/usr/local/bin/init.sh"]

EXPOSE 80 443