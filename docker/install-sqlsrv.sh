#!/bin/sh
# Installs GPG-verified Microsoft ODBC Driver 18 for Alpine and compiles
# microsoft/sqlsrv + microsoft/pdo_sqlsrv (^5.14) via bind-mounted PHP PIE.
set -eu

case "$(uname -m)" in
    x86_64) ARCH="amd64" ;;
    aarch64|arm64) ARCH="arm64" ;;
    *) echo "Unsupported Alpine architecture: $(uname -m)" >&2; exit 1 ;;
esac

DRIVER_VER="18.7.2.1-1"
DRIVER_URL_BASE="https://download.microsoft.com/download/5b705670-6f53-4df8-a084-d6c6098d95d7"
DRIVER_PKG="msodbcsql18_${DRIVER_VER}_${ARCH}.apk"
DRIVER_SIG="msodbcsql18_${DRIVER_VER}_${ARCH}.sig"

apk add --no-cache libstdc++ unixodbc
apk add --no-cache --virtual .sqlsrv-build-deps \
    ${PHPIZE_DEPS} \
    libtool \
    automake \
    unixodbc-dev \
    curl \
    gnupg \
    unzip

WORK_DIR="$(mktemp -d)"
export GNUPGHOME="${WORK_DIR}/gnupg"
export COMPOSER_HOME="${WORK_DIR}/composer"
export HOME="${WORK_DIR}/home"
mkdir -p "$GNUPGHOME" "$COMPOSER_HOME" "$HOME"
chmod 700 "$GNUPGHOME"

curl -fsSL -o "${WORK_DIR}/${DRIVER_PKG}" "${DRIVER_URL_BASE}/${DRIVER_PKG}"
curl -fsSL -o "${WORK_DIR}/${DRIVER_SIG}" "${DRIVER_URL_BASE}/${DRIVER_SIG}"
curl -fsSL -o "${WORK_DIR}/microsoft.asc" "https://packages.microsoft.com/keys/microsoft.asc"
curl -fsSL -o "${WORK_DIR}/microsoft-2025.asc" "https://packages.microsoft.com/keys/microsoft-2025.asc"

gpg --batch --import "${WORK_DIR}/microsoft.asc" "${WORK_DIR}/microsoft-2025.asc"
gpg --batch --verify "${WORK_DIR}/${DRIVER_SIG}" "${WORK_DIR}/${DRIVER_PKG}"

ACCEPT_EULA=Y apk add --no-cache --allow-untrusted "${WORK_DIR}/${DRIVER_PKG}"

pie install --no-interaction --no-cache "microsoft/sqlsrv:^5.14"
pie install --no-interaction --no-cache "microsoft/pdo_sqlsrv:^5.14"

apk del --no-network .sqlsrv-build-deps
rm -rf "$WORK_DIR" /tmp/pear

php -m | grep -qx 'sqlsrv'
php -m | grep -qx 'pdo_sqlsrv'
