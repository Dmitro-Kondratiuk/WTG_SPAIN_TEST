#!/bin/sh
set -e
set -u
set -x
cd /var/www/wtg_spain

if [ ! -d "vendor" ]; then
  /usr/bin/composer install
fi

php-fpm -F