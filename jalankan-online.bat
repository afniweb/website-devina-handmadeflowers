@echo off
title Link Online Publik (Data & WiFi Mana Saja) - Devina_Handmadeflowers
cd /d "%~dp0"
echo ============================================================
echo   Menyalakan Devina_Handmadeflowers agar bisa dibuka dari
echo   HP / Tablet (Paket Data 4G/5G maupun WiFi apa saja)...
echo ============================================================
echo.

REM 1. Pastikan Database MariaDB (port 3307) aktif
netstat -ano | findstr ":3307 " | findstr "LISTENING" >nul
if errorlevel 1 (
    echo [1/3] Menyalakan Database MariaDB di port 3307...
    start "MariaDB Devina (Port 3307)" /min D:\xampp\mysql\bin\mysqld.exe --defaults-file="%~dp0server-config\my-local.ini" --standalone
    timeout /t 3 /nobreak >nul
) else (
    echo [1/3] Database MariaDB di port 3307 sudah aktif.
)

REM 2. Pastikan Server Web Multi-Thread Apache (port 8000) aktif
netstat -ano | findstr ":8000 " | findstr "LISTENING" >nul
if errorlevel 1 (
    echo [2/3] Menyalakan Server Web Apache Multi-Thread di port 8000...
    start "Apache Web Server Devina (Port 8000)" /min D:\xampp\apache\bin\httpd.exe -f "%~dp0server-config\httpd-local.conf"
    timeout /t 2 /nobreak >nul
) else (
    echo [2/3] Server Web di port 8000 sudah aktif.
)

echo.
echo [3/3] Membuat link HTTPS publik via SSH Tunnel (localhost.run)...
echo       Salin link https://xxxx.app.lhr.life yang muncul di bawah ini
echo       lalu buka dari HP / Tablet dengan paket data atau WiFi apa saja!
echo       (Biarkan jendela ini tetap terbuka selama link dipakai)
echo ============================================================
echo.
ssh.exe -T -o StrictHostKeyChecking=no -o UserKnownHostsFile=NUL -o ServerAliveInterval=30 -R 80:127.0.0.1:8000 nokey@localhost.run
pause
