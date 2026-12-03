# website-devina-handmadeflowers

Website toko bouquet, mahar, parsel, dan hantaran seserahan **Devina_Handmadeflowers** berbasis Laravel.

## Fitur Utama
- Katalog produk lengkap: **Flower Bouquet**, **Snack Bouquet**, **Money Bouquet**, **Bouquet Pita Satin**, **Mahar**, dan **Seserahan**
- Tema elegan *cream soft* dan putih, responsif untuk laptop, tablet, dan HP
- Integrasi pemesanan WhatsApp & lokasi Google Maps Cirebon
- Fitur **Ulasan Pembeli** otomatis tersimpan di database
- Panel **Admin** & **Owner** (manajemen produk, harga, foto, pesanan, laporan PDF/Excel, pengaturan toko)
- Fitur **Lupa Kata Sandi** terverifikasi email

## Cara Menjalankan (Lokal)
1. Salin `.env.example` menjadi `.env` dan sesuaikan koneksi database MySQL (`bouquet_ecommerce`).
2. Jalankan `composer install`.
3. Import backup database dari `database/bouquet_ecommerce.sql` (atau jalankan `php artisan migrate --seed`).
4. Jalankan server melalui `jalankan-server.bat` atau `php artisan serve`.
