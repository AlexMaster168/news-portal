@echo off
chcp 65001 >nul
title News Portal - Database Setup

echo ========================================
echo    News Portal - Database Setup
echo ========================================
echo.

set PHP_PATH=C:\Users\AlexMaster\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.4_Microsoft.Winget.Source_8wekyb3d8bbwe
set COMPOSER_PATH=C:\Users\AlexMaster
set PROJECT_PATH=C:\Users\AlexMaster\news-portal

set PATH=%PHP_PATH%;%COMPOSER_PATH%;%PATH%

cd /d %PROJECT_PATH%

echo [1] Running migrations...
php artisan migrate --force

echo.
echo [2] Seeding database...
php artisan db:seed --force

echo.
echo ========================================
echo    Database setup complete!
echo ========================================
echo.
pause