#!/bin/bash

# Интервал в секундах (по умолчанию 60)
INTERVAL=${METRICS_INTERVAL:-60}

while true; do
    cd /var/www/app || exit 1

    # Полный путь к php, чтобы не зависеть от PATH
    /usr/local/bin/php artisan metrics:queue-backlog
    sleep "$INTERVAL"
done
