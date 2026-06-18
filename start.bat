@echo off
chcp 65001 >nul
title News Portal - Laravel Server

echo ========================================
echo    News Portal - Starting Server
echo ========================================
echo.

set PHP_PATH=C:\Users\AlexMaster\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.4_Microsoft.Winget.Source_8wekyb3d8bbwe
set COMPOSER_PATH=C:\Users\AlexMaster
set PROJECT_PATH=C:\Users\AlexMaster\news-portal

set PATH=%PHP_PATH%;%COMPOSER_PATH%;%PATH%

echo [1/2] Checking PHP...
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP not found!
    pause
    exit /b 1
)
echo PHP OK!

echo [2/2] Starting Laravel server on http://localhost:8000
echo.
echo Press Ctrl+C to stop server
echo ========================================
echo.

cd /d %PROJECT_PATH%
php artisan serve --host=0.0.0.0 --port=8000

pause