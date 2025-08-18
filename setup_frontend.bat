@echo off
echo Configurando el frontend de la inmobiliaria...

echo.
echo 1. Ejecutando migraciones...
php artisan migrate

echo.
echo 2. Creando enlace simbolico para storage...
php artisan storage:link

echo.
echo 3. Ejecutando seeders...
php artisan db:seed

echo.
echo 4. Limpiando cache...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo.
echo Setup completado! Ahora puedes acceder a tu sitio web.
echo Usuario admin: admin@inmobiliariafyc.com
echo Contraseña: password

pause