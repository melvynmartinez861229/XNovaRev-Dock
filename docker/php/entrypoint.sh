#!/bin/bash
set -e

echo "=== xNova Revolution - Docker Container ==="

# Crear directorios y dar permisos
echo "Configurando permisos..."
mkdir -p /var/www/html/cache/sessions
chmod -R 777 /var/www/html/cache /var/www/html/raports /var/www/html/includes
echo "✓ Permisos configurados"

# Esperar a que MariaDB esté listo
echo "Esperando a que MariaDB esté listo (timeout: 60s)..."
for i in {1..60}; do
    if (echo >/dev/tcp/db/3306) 2>/dev/null; then
        echo "✓ MariaDB está respondiendo en el puerto 3306"
        break
    fi
    if [ $i -eq 60 ]; then
        echo "ERROR: MariaDB no disponible después de 60s"
        exit 1
    fi
    echo "  Intento $i/60..."
    sleep 1
done

# Delay adicional para que MariaDB esté completamente inicializado
sleep 3

# Ejecutar auto-installer si no existe config.php
if [ ! -f /var/www/html/includes/config.php ]; then
    echo "Config no encontrado, ejecutando auto-installer..."
    php /var/www/html/autoinstall.php
    echo "Auto-installer completado"
else
    echo "Config ya existe, saltando auto-installer"
fi

echo "Iniciando Apache2..."
exec apache2-foreground
