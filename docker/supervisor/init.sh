#!/bin/bash

# Create log directories and files if they don't exist
mkdir -p /var/www/html/storage/logs/supervisor
touch /var/www/html/storage/logs/supervisor/supervisord.log
mkdir -p /var/www/html/storage/logs/supervisor/scheduler
touch /var/www/html/storage/logs/supervisor/scheduler/scheduler.err.log
touch /var/www/html/storage/logs/supervisor/scheduler/scheduler.out.log
mkdir -p /var/www/html/storage/logs/supervisor/queue
touch /var/www/html/storage/logs/supervisor/queue/queue.err.log
touch /var/www/html/storage/logs/supervisor/queue/queue.out.log

# Set ownership and permissions
chown -R www-data:www-data /var/www/html/storage/logs/supervisor
chmod -R 755 /var/www/html/storage/logs/supervisor

# Execute the CMD (supervisord)
exec "$@"
