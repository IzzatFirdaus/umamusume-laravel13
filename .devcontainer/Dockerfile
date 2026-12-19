FROM mcr.microsoft.com/devcontainers/php:8.5-bookworm

USER root
RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev unzip \
    && docker-php-ext-install -j2 sockets zip \
    && apt-get clean
RUN php -r 'exit(extension_loaded("pdo_sqlite") && extension_loaded("sockets") && extension_loaded("zip") ? 0 : 1);'

# XDEBUG_MODE is a process environment variable (see devcontainer.json remoteEnv
# and post-create.sh); the image default keeps direct SSH sessions quiet too.
ENV XDEBUG_MODE=off
USER vscode
