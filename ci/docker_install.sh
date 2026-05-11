#!/bin/bash

# We need to install dependencies only for Docker
[[ ! -e /.dockerenv ]] && exit 0

set -xe

# Install git (the php image doesn't have it) which is required by composer
apt-get update -yqq
apt-get install -yqq git wget libicu-dev unzip
mkdir /tmp/cache

# Install & enable Xdebug for code coverage reports
pecl install xdebug
docker-php-ext-enable xdebug
# Install and run Composer
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer  
composer install --no-interaction

chmod +x vendor/bin/phpunit
chmod +x vendor/bin/phplint
chmod +x vendor/bin/yaml-lint
chmod +x vendor/phpunit/phpunit/phpunit
chmod +x vendor/nikic/php-parser/bin/php-parse
chmod +x vendor/overtrue/phplint/bin/phplint

# Install PHP extensions
#docker-php-ext-install mbstring mcrypt pdo_pgsql curl json intl gd xml zip bz2 opcache
# Install mysql driver
#docker-php-ext-install pdo_mysql

chmod +x ci/write_semver.sh

# Install GitVersion
wget --quiet https://github.com/GitTools/GitVersion/releases/download/6.4.0/gitversion-linux-x64-6.4.0.tar.gz
tar -xvzf ./gitversion-linux-x64-6.4.0.tar.gz
chmod +x ./gitversion
