#!/bin/bash

# We need to install dependencies only for Docker
[[ ! -e /.dockerenv ]] && exit 0

set -xe

# Install git (the php image doesn't have it) which is required by composer
apt-get update -yqq
apt-get install git -yqq
mkdir /tmp/cache

# Install & enable Xdebug for code coverage reports
pecl install xdebug
docker-php-ext-enable xdebug
# Install and run Composer
#curl -sS https://getcomposer.org/installer | php
#php composer.phar install

# Install phpunit, the tool that we will use for testing
#curl --location --output /usr/local/bin/phpunit "https://phar.phpunit.de/phpunit.phar"
chmod +x vendor/bin/phpunit
chmod +x vendor/phpunit/phpunit/phpunit

# Install PHP extensions
#docker-php-ext-install mbstring mcrypt pdo_pgsql curl json intl gd xml zip bz2 opcache
# Install mysql driver
#docker-php-ext-install pdo_mysql
