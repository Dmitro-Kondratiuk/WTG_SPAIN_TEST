FROM php:8.4-fpm

WORKDIR /var/www/wtg_spain

RUN apt-get update && apt-get install -y \
    git curl unzip \
    libpng-dev libonig-dev libxml2-dev libzip-dev \
    libssl-dev libcurl4-openssl-dev

ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

RUN chmod +x /usr/local/bin/install-php-extensions && \
    install-php-extensions \
        bz2 \
        curl \
        fileinfo \
        gd \
        intl \
        mbstring \
        openssl \
        pdo_pgsql \
        pdo_mysql \
        exif \
        zip \
        redis \
        opcache

RUN git clone https://github.com/xdebug/xdebug.git /tmp/xdebug \
    && cd /tmp/xdebug \
    && phpize \
    && ./configure \
    && make -j$(nproc) \
    && make install \
    && docker-php-ext-enable xdebug \
    && rm -rf /tmp/xdebug

RUN echo "memory_limit = 256M" >> /usr/local/etc/php/conf.d/docker-php-config.ini && \
    echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/docker-php-config.ini && \
    echo "upload_max_filesize = 100M" >> /usr/local/etc/php/conf.d/docker-php-config.ini && \
    echo "post_max_size = 100M" >> /usr/local/etc/php/conf.d/docker-php-config.ini

RUN echo "[xdebug]" > /usr/local/etc/php/conf.d/xdebug.ini && \
    echo "xdebug.mode=develop,debug" >> /usr/local/etc/php/conf.d/xdebug.ini && \
    echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/xdebug.ini && \
    echo "xdebug.client_host=host.docker.internal" >> /usr/local/etc/php/conf.d/xdebug.ini && \
    echo "xdebug.client_port=9003" >> /usr/local/etc/php/conf.d/xdebug.ini && \
    echo "xdebug.log=/var/log/xdebug.log" >> /usr/local/etc/php/conf.d/xdebug.ini

RUN apt-get update && apt-get install -y \
    nodejs \
    npm \
    && apt-get clean && rm -rf /var/lib/apt/lists/*


RUN docker-php-ext-install pcntl

RUN apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY services/php.sh /
RUN chmod +x /php.sh

CMD ["/php.sh"]