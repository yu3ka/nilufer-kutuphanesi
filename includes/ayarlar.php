<?php
// Bilgisayara göre değişen ayarlar yalnız bu dosyadadır.

// Veritabanı bağlantısı. XAMPP'in varsayılan ayarları aşağıdaki gibidir.
const DB_SUNUCU = 'localhost';
const DB_ADI = 'nilufer_kutuphanesi';
const DB_KULLANICI = 'root';
const DB_SIFRE = '';

// Tarih ve ceza hesabını yapan Python. Adlar sırayla denenir, ilk çalışan kullanılır.
// Hiçbiri bulunamazsa başa tam yolu yazın, örnek: 'C:/Python313/python.exe'
const PYTHON_KOMUTLARI = PHP_OS_FAMILY === 'Windows'
    ? ['python', 'py']
    : ['/usr/local/bin/python3', 'python3'];
