@echo off
title CargoTrace - Global Shipment Visibility Platform
echo ========================================================
echo    CargoTrace Platform - Starting Local Environment
echo ========================================================
echo.

cd /d "%~dp0"

echo [1/3] Memeriksa status MySQL Database...
netstat -ano | findstr :3306 >nul
if %errorlevel% neq 0 (
    echo Menjalankan MySQL dari XAMPP...
    start "" /b "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini" --standalone
    timeout /t 3 /nobreak >nul
) else (
    echo MySQL sudah aktif di port 3306.
)

echo.
echo [2/3] Memeriksa koneksi database...
C:\xampp\php\php.exe artisan migrate --force

echo.
echo [3/3] Menjalankan Server Laravel di http://localhost:8000...
echo Tekan Ctrl+C untuk menghentikan server.
echo.
start http://localhost:8000
C:\xampp\php\php.exe artisan serve --port=8000
pause
