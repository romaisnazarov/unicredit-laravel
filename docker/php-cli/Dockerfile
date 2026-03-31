FROM php:8.4.4-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
        locales \
        libfreetype6-dev \
        libpng-dev \
        libzip-dev \
        unzip \
        zip \
        libpq-dev \
        libjpeg-dev \
        libgif-dev \
        apt-utils \
        cron \
        supervisor \
        zlib1g-dev \
        libssl-dev \
        libldap2-dev \
        git \
        nano \
        vim \
        procps \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

RUN pecl install redis && docker-php-ext-enable redis

RUN sed -i 's/# en_GB.UTF-8 UTF-8/en_GB.UTF-8 UTF-8/' /etc/locale.gen && \
    sed -i 's/# ru_RU.UTF-8 UTF-8/ru_RU.UTF-8 UTF-8/' /etc/locale.gen && \
    locale-gen

ENV LC_ALL ru_RU.UTF-8
ENV LANG ru_RU.UTF-8


RUN docker-php-ext-install -j$(nproc) sockets pcntl \
    && docker-php-ext-install -j$(nproc) gd \
    && docker-php-ext-install ldap \
    && docker-php-ext-enable ldap \
    && docker-php-ext-install zip \
    && docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql \
    && docker-php-ext-install pgsql pdo_pgsql


RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && composer --version


COPY ./php.ini /usr/local/etc/php/php.ini

ARG PUID=1000
ARG PGID=1000
ENV PUID ${PUID}
ENV PGID ${PGID}
RUN groupmod -o -g ${PGID} www-data && \
    usermod -o -u ${PUID} -g www-data www-data

RUN mkdir -p /var/log/supervisor /var/run/supervisor && \
        chown www-data:www-data /var/log/supervisor /var/run/supervisor

COPY --chown=www-data:www-data ./supervisor/supervisord.conf /etc/supervisor/
COPY --chown=www-data:www-data ./supervisor/conf.d/ /etc/supervisor/conf.d/

COPY cron-wrapper.sh /usr/local/bin/cron-wrapper.sh
RUN chmod +x /usr/local/bin/cron-wrapper.sh

RUN echo "* * * * * root /usr/local/bin/cron-wrapper.sh >> /var/log/cron.log 2>&1" > /etc/crontab && \
    chmod 644 /etc/crontab

# Добавляем скрипт для метрик и делаем его исполняемым
COPY metrics-backlog-wrapper.sh /usr/local/bin/metrics-backlog-wrapper.sh
RUN chmod +x /usr/local/bin/metrics-backlog-wrapper.sh

# Регистрируем крон, который будет запускать метрики каждую минуту
RUN echo "* * * * * /usr/local/bin/metrics-backlog-wrapper.sh >> /var/log/metrics-backlog.log 2>&1" >> /etc/crontab && \
    chmod 644 /etc/crontab

RUN mkdir -p /var/www/.composer && \
    chown -R www-data:www-data /var/www/.composer

ENV COMPOSER_HOME=/var/www/.composer
ENV COMPOSER_CACHE_DIR=/var/www/.composer/cache

USER www-data

WORKDIR /var/www/app

RUN chown www-data:www-data -R .

CMD ["php", "-a"]
