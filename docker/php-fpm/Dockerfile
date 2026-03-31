FROM php:8.4.4-fpm

RUN apt-get update && \
    apt-get install -y locales && \
    sed -i 's/# en_GB.UTF-8 UTF-8/en_GB.UTF-8 UTF-8/' /etc/locale.gen && \
    sed -i 's/# ru_RU.UTF-8 UTF-8/ru_RU.UTF-8 UTF-8/' /etc/locale.gen && \
    locale-gen

ENV LC_ALL ru_RU.UTF-8
ENV LANG ru_RU.UTF-8

RUN apt-get update && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libpng-dev \
        libldb-dev \
        libzip-dev \
        unzip \
        zip \
        libpq-dev \
        libgd-dev \
        libjpeg-dev \
        libgif-dev \
        apt-utils \
        zlib1g-dev \
        libssl-dev \
        libldap2-dev \
        supervisor \
        cron \
        && docker-php-ext-install -j$(nproc) sockets pcntl \
        && docker-php-ext-install -j$(nproc) gd \
        && docker-php-ext-install ldap \
        && docker-php-ext-enable  ldap \
        && docker-php-ext-install zip

RUN pecl install redis && docker-php-ext-enable redis

RUN docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql \
    && docker-php-ext-install pgsql pdo_pgsql

ARG XDEBUG
RUN if [ "$XDEBUG" = "true" ]; then \
      pecl install xdebug \
      && apt-get install -y --no-install-recommends git \
      && docker-php-ext-enable xdebug; \
    fi

USER root

COPY ./php.ini /usr/local/etc/php/php.ini

ARG PUID
ARG PGID
ENV PUID ${PUID}
ENV PGID ${PGID}

RUN groupmod -o -g ${PGID} www-data && \
    usermod -o -u ${PUID} -g www-data www-data

RUN mkdir -p /var/log/supervisor /var/run/supervisor && \
    chown -R www-data:www-data /var/log/supervisor /var/run/supervisor

COPY supervisor/supervisord.conf /etc/supervisor/supervisord.conf
COPY supervisor/conf.d/ /etc/supervisor/conf.d/

COPY php-metrics-wrapper.sh /usr/local/bin/php-metrics-wrapper.sh
RUN chmod +x /usr/local/bin/php-metrics-wrapper.sh

USER www-data

WORKDIR /var/www/app

RUN chown ${USER}:${USER} -R .

CMD ["supervisord", "-c", "/etc/supervisor/supervisord.conf", "-n"]
