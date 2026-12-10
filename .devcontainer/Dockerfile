# Imagen del curso Aplicaciones Web: Debian 12 con PHP 8.2 (con pdo_mysql) y MariaDB 10.11.
# Todo se instala al construir la imagen: el Codespace no abre hasta que la instalación termina.
FROM mcr.microsoft.com/devcontainers/base:bookworm

RUN apt-get update \
    && DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
        php-cli php-mysql php-mbstring php-xml php-curl \
        mariadb-server mariadb-client \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Errores de PHP visibles en el navegador (solo desarrollo).
RUN printf 'display_errors=1\nerror_reporting=E_ALL\nlog_errors=1\n' \
        > "$(php --ini | sed -n 's/^Scan for additional .ini files in: *//p')/99-desarrollo.ini"
