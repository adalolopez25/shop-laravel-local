@echo off
REM Script para iniciar Laravel en modo desarrollo con Vite
REM Ejecuta dos procesos: Laravel Server + Vite Dev Server

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║     INICIANDO LARAVEL + VITE EN MODO DESARROLLO            ║
echo ╚════════════════════════════════════════════════════════════╝
echo.

echo 1. Compilando assets iniciales con Vite...
call npm run build > nul 2>&1
if errorlevel 1 (
    echo ❌ Error al compilar assets
    pause
    exit /b 1
)
echo ✅ Assets compilados

echo.
echo 2. Iniciando Vite Dev Server en background...
start "Vite Dev Server" cmd /k npm run dev
echo ✅ Vite iniciado (watch mode)

echo.
echo 3. Iniciando Laravel Server...
echo.
echo   Servidor disponible en: http://127.0.0.1:8000
echo.
echo   Para terminar:
echo   - Cierra esta ventana para Laravel
echo   - Cierra la ventana de Vite para detener watch mode
echo.

php artisan serve --host=127.0.0.1 --port=8000

endlocal
