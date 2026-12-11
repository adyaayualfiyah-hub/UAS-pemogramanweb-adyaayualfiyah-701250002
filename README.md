# UAS-pemogramanweb-adyaayualfiyah-701250002
# 🚗 Sistem Pengelolaan Parkir Mobil

**Ujian Akhir Semester - Pemrograman Web 2**
UIN Sulthan Thaha Saifuddin Jambi

| | |
|---|---|
| **Nama** | [Adya Ayu Alfiyah] |
| **NIM** | 701250002 |
| **Kelas** | [Sistem informasi 3A ] |
| **Dosen Pengampu** | [laylin puad M.kom] |
| **Kode MK** | S1SIF2021 - SIF63004 |

## 📖 Deskripsi

Aplikasi web berbasis PHP untuk mengelola parkir mobil. Aplikasi ini mencatat
mobil yang masuk, memvalidasi data, menghitung biaya parkir berdasarkan jenis
kendaraan dan lama parkir, serta menampilkan struk dan daftar mobil yang sedang
terparkir.

Dibuat dengan menerapkan konsep **OOP (Object-Oriented Programming)**,
percabangan logika, dan perulangan.

## ✨ Fitur

- Input data mobil masuk (plat nomor, nama pemilik, jenis mobil)
- Validasi: data kosong, parkiran penuh, dan plat nomor duplikat
- Perhitungan biaya parkir otomatis berdasarkan jenis mobil
- Diskon 10% untuk parkir lebih dari 5 jam
- Mobil keluar dan cetak struk biaya
- Tampilan daftar mobil terparkir dan sisa slot

## 💰 Tarif Parkir

| Jenis Mobil | Tarif per Jam |
|---|---|
| Mobil Kecil | Rp 5.000 |
| SUV | Rp 7.000 |
| Truk | Rp 10.000 |

Parkir lebih dari 5 jam mendapat diskon 10%.

## 🛠️ Teknologi

- PHP 8+
- Bootstrap 5.3
- Git & GitHub
- XAMPP (Apache)

## 🧩 Penerapan Konsep

### OOP
| Konsep | Implementasi |
|---|---|
| Class | `Mobil` dan `Parkir` |
| Object | `new Mobil(...)`, `new Parkir(5)` |
| Property | `$platNomor`, `$pemilik`, `$jenis`, `$daftarMobil`, `$kapasitas` |
| Method | `getTarifPerJam()`, `masuk()`, `keluar()`, `hitungBiaya()` |
| Encapsulation | Property `private` yang diakses lewat getter |

### Logika
- `if`: validasi input kosong, slot penuh, plat duplikat, dan diskon
- `switch-case`: penentuan tarif berdasarkan jenis mobil dan pemilihan aksi form

### Perulangan
- `foreach`: pengecekan plat duplikat, pencarian mobil saat keluar, dan menampilkan tabel

## 📁 Struktur Folder

```
UAS-PemrogramanWeb-Nama-701250002/
├── index.php
├── classes/
│   ├── Mobil.php
│   └── Parkir.php
└── README.md
```



