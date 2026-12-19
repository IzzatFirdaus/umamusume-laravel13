FROM mcr.microsoft.com/devcontainers/php:8.5-bookworm

USER root
RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev unzip \
    && docker-php-ext-install -j2 sockets zip \
    && apt-get clean
RUN php -r 'exit(extension_loaded("pdo_sqlite") && extension_loaded("sockets") && extension_loaded("zip") ? 0 : 1);'
USER vscode
