#!/bin/bash

while IFS='=' read -r name value; do

  [[ -z $name ]] || [[ $name == \#* ]] && continue

  eval "export $name=\"${value//\"/\\\"}\""
done < /var/www/app/cron-env

export PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin

cd /var/www/app && \
/usr/local/bin/php artisan schedule:run
