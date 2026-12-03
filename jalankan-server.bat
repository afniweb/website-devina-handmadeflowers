@echo off
title Server Web & Database Devina_Handmadeflowers
cd /d "%~dp0"
echo ============================================================
echo   Menjalankan Database & Server Devina_Handmadeflowers...
echo   (Menggunakan drive internal D:\ agar stabil)
echo ============================================================
echo.

REM 1. Jalankan MariaDB (port 3307) di latar belakang jika belum aktif
netstat -ano | findstr ":3307 " | findstr "LISTENING" >nul
if errorlevel 1 (
    echo [1/2] Menyalakan Database MariaDB di port 3307...
    start "MariaDB Devina (Port 3307)" /min D:\xampp\mysql\bin\mysqld.exe --defaults-file="%~dp0server-config\my-local.ini" --standalone
    timeout /t 3 /nobreak >nul
) else (
    echo [1/2] Database MariaDB di port 3307 sudah aktif.
)

echo.
echo [2/2] Menyalakan Server Web untuk semua perangkat (0.0.0.0:8000)...
echo.
echo   - Buka di laptop ini   : http://127.0.0.1:8000
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /i "IPv4"') do (
    for /f "tokens=* delims= " %%b in ("%%a") do (
        echo   - Buka di HP / WiFi    : http://%%b:8000
    )
)
echo.
echo   (Biarkan jendela ini tetap terbuka selama website dipakai)
echo ============================================================
D:\xampp\apache\bin\httpd.exe -f "%~dp0server-config\httpd-local.conf"
pause
