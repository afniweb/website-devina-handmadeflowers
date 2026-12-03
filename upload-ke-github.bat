@echo off
title Upload Website Devina_Handmadeflowers ke GitHub
cd /d "%~dp0"

echo ====================================================================
echo   UPLOAD PROJECT DEVINA_HANDMADEFLOWERS KE GITHUB
echo   Repo: https://github.com/afniweb/website-devina-handmadeflowers.git
echo ====================================================================
echo.

REM 1. Backup database bouquet_ecommerce ke database\bouquet_ecommerce.sql
if exist "D:\xampp\mysql\bin\mysqldump.exe" (
    echo [1/5] Membuat backup database ke database\bouquet_ecommerce.sql...
    D:\xampp\mysql\bin\mysqldump.exe -h 127.0.0.1 -P 3307 -u root bouquet_ecommerce > "database\bouquet_ecommerce.sql" 2>nul
    if errorlevel 1 (
        echo     (Info: Database belum menyala di port 3307, skip dump SQL)
        del /f /q "database\bouquet_ecommerce.sql" 2>nul
    ) else (
        echo     Backup database berhasil disimpan!
    )
)

REM 2. Inisialisasi Git jika belum ada
echo [2/5] Menyiapkan repositori Git...
if not exist ".git" (
    git init
)
git branch -M main

REM Set user.name dan user.email lokal jika belum dikonfigurasi
for /f "delims=" %%i in ('git config user.name 2^>nul') do set GIT_NAME=%%i
if "%GIT_NAME%"=="" git config user.name "afniweb"
for /f "delims=" %%i in ('git config user.email 2^>nul') do set GIT_EMAIL=%%i
if "%GIT_EMAIL%"=="" git config user.email "nurafniwulandari888@gmail.com"

REM 3. Set remote origin GitHub
echo [3/5] Menghubungkan ke repositori GitHub...
git remote remove origin 2>nul
git remote add origin https://github.com/afniweb/website-devina-handmadeflowers.git

REM 4. Stage & Commit semua file (termasuk semua foto & revisi)
echo [4/5] Menambahkan seluruh file proyek dan foto...
git add -A
git commit -m "Upload lengkap website Devina_Handmadeflowers (kode, 47 foto produk, revisi, dan database)"

REM 5. Push ke GitHub (branch main)
echo.
echo [5/5] Mengunggah ke GitHub (jika muncul jendela login GitHub, silakan Sign In)...
echo.
git push -u origin main
if errorlevel 1 (
    echo.
    echo [INFO] Jika repo GitHub sudah berisi file awal (misal README), coba tarik dulu lalu push...
    git pull origin main --allow-unrelated-histories --no-edit
    git push -u origin main
)

echo.
echo ====================================================================
echo   SELESAI! Silakan cek:
echo   https://github.com/afniweb/website-devina-handmadeflowers
echo ====================================================================
pause
