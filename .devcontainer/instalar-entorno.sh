#!/usr/bin/env bash
# Prepara la base de datos del curso dentro de Codespaces.
# PHP (con pdo_mysql) y MariaDB ya vienen en la imagen (.devcontainer/Dockerfile).
# Este script crea la base y el usuario SOLO para desarrollo y descarga Adminer.
# También sirve para reparar el entorno: si falta algún paquete, lo instala.
# Se puede ejecutar varias veces sin romper nada.

set -u
cd "$(dirname "$0")/.." || exit 1

BASE="proyecto"
USUARIO="app"
CLAVE="app123"
ADMINER_VERSION="5.4.1"
ADMINER_URL="https://github.com/vrana/adminer/releases/download/v${ADMINER_VERSION}/adminer-${ADMINER_VERSION}.php"

SUDO=""
if [ "$(id -u)" -ne 0 ]; then SUDO="sudo"; fi

paso() { echo; echo "== $1"; }

falta_algun_paquete() {
  ! command -v php >/dev/null 2>&1 \
    || ! php -m 2>/dev/null | grep -qx 'pdo_mysql' \
    || ! command -v mysqladmin >/dev/null 2>&1
}

paso "1/4 Revisando PHP con pdo_mysql y MariaDB"
if falta_algun_paquete; then
  echo "Falta algún paquete; se instala ahora (tarda unos minutos)."
  $SUDO apt-get update -qq || echo "[AVISO] apt-get update marcó advertencias; se continúa."
  if ! DEBIAN_FRONTEND=noninteractive $SUDO apt-get install -y -qq --no-install-recommends \
       php-cli php-mysql php-mbstring php-xml php-curl mariadb-server mariadb-client; then
    echo "[FALLO] No se pudo instalar. Copia el mensaje de arriba y avisa a tu profesor."
    exit 1
  fi
fi
echo "[OK] $(php -r 'echo "PHP " . PHP_VERSION;') con pdo_mysql y MariaDB instalados."

paso "2/4 Iniciando MariaDB"
bash .devcontainer/iniciar-mariadb.sh || exit 1

paso "3/4 Creando la base '${BASE}' y el usuario '${USUARIO}' (solo desarrollo)"
$SUDO mysql <<SQL || { echo "[FALLO] No se pudo crear la base. Avisa a tu profesor."; exit 1; }
CREATE DATABASE IF NOT EXISTS ${BASE} CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER IF NOT EXISTS '${USUARIO}'@'localhost' IDENTIFIED BY '${CLAVE}';
CREATE USER IF NOT EXISTS '${USUARIO}'@'127.0.0.1' IDENTIFIED BY '${CLAVE}';
GRANT ALL PRIVILEGES ON ${BASE}.* TO '${USUARIO}'@'localhost';
GRANT ALL PRIVILEGES ON ${BASE}.* TO '${USUARIO}'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL
echo "[OK] Base y usuario listos."

paso "4/4 Descargando Adminer (administrador web de la base, opcional)"
mkdir -p dev
if [ -f dev/adminer.php ]; then
  echo "Adminer ya estaba descargado."
elif curl -fsSL --max-time 30 -o dev/adminer.php "$ADMINER_URL"; then
  echo "Adminer ${ADMINER_VERSION} descargado en dev/adminer.php"
else
  rm -f dev/adminer.php
  echo "[AVISO] No se pudo descargar Adminer. No es necesario para trabajar; se puede repetir con este mismo script."
fi

echo
echo "Listo. Ejecuta: php entorno/verificar-entorno.php"
echo "Datos de conexión (solo desarrollo): host 127.0.0.1 · puerto 3306 · base ${BASE} · usuario ${USUARIO} · clave ${CLAVE}"
