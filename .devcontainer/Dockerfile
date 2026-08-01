FROM php:8.4-cli

ARG USERNAME=vscode
ARG USER_UID=1000
ARG USER_GID=$USER_UID

# Systempakete
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        zip \
        curl \
        libzip-dev \
        libicu-dev \
        libpng-dev \
        libjpeg-dev \
        libonig-dev \
        libxml2-dev \
        mariadb-client \
        nodejs \
        npm \
    && rm -rf /var/lib/apt/lists/*


# PHP Extensions
RUN docker-php-ext-configure gd --with-jpeg \
    && docker-php-ext-install \
        mysqli \
        pdo_mysql \
        zip \
        intl \
        gd \
        mbstring \
        xml


# Xdebug
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

COPY xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


# VS Code User
RUN groupadd \
        --gid $USER_GID \
        $USERNAME \
    && useradd \
        --uid $USER_UID \
        --gid $USER_GID \
        -m \
        $USERNAME


USER $USERNAME


WORKDIR /workspace