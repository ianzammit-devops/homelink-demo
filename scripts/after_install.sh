#!/bin/bash
set -euxo pipefail
export HOME=/root
export COMPOSER_HOME=/root/.composer

# Install/update PHP dependencies
cd /var/www/html
composer install --no-dev --optimize-autoloader --no-interaction

# Fix permissions
chown -R apache:apache /var/www/html
chmod -R 755 /var/www/html
chmod 640 /var/www/html/.env

# Restart services
systemctl start httpd
systemctl restart php-fpm