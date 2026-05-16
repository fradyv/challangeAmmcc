<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About To-Do App

To-Do App adalah program manajemen tugas sederhana menggunakan framework laravel dan data berupa hardcoded array. Terdapat beberapa fitur utama:
1. Autentikasi dan proteksi, yaitu memiliki fitur daftar, login, dan logout. Autentikasi berfungsi agar ketika terdapat user yang menggunakan program tidak dapat langsung mengakses dashboard tugas karena harus melewati keamanan yang berada dalam Middleware.
2. Manajemen tugas, mengelola tugas-tugas yang terdaftar dalam Controller, seperti fungsi untuk melihat seluruh daftar tugas, menambah tugas, serta integrasi API dengan JSON untuk melihat detail per tugas.
3. validasi dan UX, membuat custom peringatan dengan request seperti ketika ingin menambahkan tugas, dan menggunakan fungsi old() dalam blade agar data yang sudah diketik tidak hilang, terlebih ketika terjadi kesalahan validasi


## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
