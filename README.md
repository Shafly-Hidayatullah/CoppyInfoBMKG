# Final Project PPPL : InfoBMKG

1. Bernadetta Graciela - 5026231009
2. Shafly Hidayatullah - 5026231036
3. Yudhistira Armico Fidly - 5026231067
4. Rafindita Sumar Ramadhan - 5026231129
5. Muhammad Farrel Danendra - 5026231175

# How to use this repository

1. Clone project ini di direktori yang disuka
```
git clone https://github.com/armicof/InfoBMKG.git
```

2. Masuk ke bagian dalam dari project
```
cd InfoBMKG
```
3. Copy file .env.example ke file .env
```
cp .env.example .env
```
4. Instal Library
```
composer install
```
5. Generate key
```
php artisan key:generate
```
6. Sesuaikan koneksi di file .env
7. Masukkan skema
```
php artisan migrate
```
8. Masukkan beberapa data dasar
```
php artisan db:seed
```
11. Jalankan Laravel
```
php artisan serve
```

Semangat