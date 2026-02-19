@echo off
REM Script para iniciar Laravel con certificados SSL configurados en Windows

setlocal enabledelayedexpansion

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║   INICIANDO LARAVEL CON CERTIFICADOS SSL CONFIGURADOS     ║
echo ╚════════════════════════════════════════════════════════════╝
echo.

echo 1. Verificando sincronización de hora del sistema...
echo.
echo   Hora actual:
powershell -Command "Get-Date"
echo.
echo   IMPORTANTE: Si la hora está muy atrasada, Cloudinary rechazará las solicitudes.
echo   Sincroniza la hora en: Configuración ^> Hora y zona horaria
echo.

echo 2. Configurando PHP para usar certificados SSL...
set CURL_CA_BUNDLE=%CD%\storage\cert\cacert.pem
set PHP_CURL_CA_BUNDLE=%CD%\storage\cert\cacert.pem

echo   CURL_CA_BUNDLE=%CURL_CA_BUNDLE%
echo.

echo 3. Iniciando Laravel Development Server...
echo.

php artisan serve --host=127.0.0.1 --port=8000

endlocal
