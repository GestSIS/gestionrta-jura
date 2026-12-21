FROM docker.io/php:8.6-fpm

RUN apt update && apt install -y zlib1g-dev libpng-dev libzip-dev && rm -rf /var/lib/apt/lists/*

RUN mkdir -p /usr/share/man/man1 \
    && apt-get update \
    && apt-get install -y --no-install-recommends curl \
    && docker-php-ext-install gd \
    # gmp
    && apt-get install -y --no-install-recommends libgmp-dev \
    && docker-php-ext-install gmp \
    # mbstring (absent de l'image officielle depuis PHP 8.6)
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install mbstring \
    # pdo_mysql
    && docker-php-ext-install pdo_mysql \
    # zip
    && docker-php-ext-install zip \
    # clean up
    && apt-get autoclean -y \
    && rm -rf /var/lib/apt/lists/* \
    && rm -rf /tmp/pear/

# Install nvm & node
SHELL ["/bin/bash", "--login", "-i", "-c"]
RUN curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.40.4/install.sh | bash
RUN source /root/.bashrc && nvm install node 
RUN npm install --global pnpm@12
SHELL ["/bin/bash", "--login", "-c"]

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN composer global require laravel/installer

# Utilisateur non-root avec l'UID/GID de l'hôte : les fichiers créés dans le bind mount lui appartiennent
ARG UID=1000
ARG GID=1000
RUN groupadd -g $GID dev && useradd -m -u $UID -g $GID dev
USER dev

CMD [ "sh" ]
