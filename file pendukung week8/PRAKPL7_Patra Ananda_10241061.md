
## TUGAS WEEK 6 
Lanjutan Week5 Project 5 tabel - Motor_Modif_Shop

NAMA : Patra Ananda      
NIM : 10241061

-----

SOAL :       

```
Poin 1: Buat halaman list dengan fitur search (query parameter q), sorting kolom, dan pagination yang diproses di server
Poin 2: Validasi minimal 3 field di form (required, panjang karakter, format email/phone/tanggal, dan field unique)
Poin 3: Implementasi soft delete dengan kolom deleted_at + fitur restore (bisa lewat UI atau halaman Recycle Bin)
Bonus: Tambah 1 modul relasi sederhana (misal: booking, order, enrollment) dengan foreign key, bisa tambah & hapus data
Database: Harus ada foreign key constraints dan unique index, plus seed data (10+ baris tabel utama, 5+ baris tabel relasi)
```
---

## Penjelasan Terkait Website :  Patra Jaya Variasi    

Website ini adalah tempat jual beli sparepart motor terlengkap, dan berguna untuk penjual untuk memanagemen usahanya dengan adanya websitenya ini bisa melihat income secara realtime dengan data data pada produk yan dipasarkan.

-------
## JAWABAN : Patra Jaya Variasi

## 1.PRODUK 
![1](image.png)

Disini Page produk yang dijual oleh Patra Jaya Variasi, dan terdapat beberapa produk, ketika produk ditampilkan banyak, maka ada function untuk melihat produk di tab bar baru untuk melihat barang barang yang dijual apa saja seperti dibawah ini :
![2](image-1.png)

-------

## 2.Recycle Bin
![3](image-2.png)
Disini produk yang dihapus akan muncul di halaman page ini, dan ketika barang dihapus dari produk barang tersebut tidak benar benar terhapus dan akan tetap tersimpan di database, kecuali dihapus dengan methode dihalaman ini maka data barang atau produk tersebut benar benar hilang dari database

![4](image-3.png)
Foto ini saya menghapus barang dari produk 

![5](image-4.png)
Ketika saya hapus produk dari page halaman produk maka produk tersebut hanya terhapus di RecycleBin dan bisa kita kembalikan atau kita benar benar hapus dengan gambar dibawah ini : 
![6](image-5.png)
Saya mengembalikan barang Velg Kingspeed ke data produk
![7](image-6.png)
Produk telah dipulihkan dan kembali ke Page Produk :
![7](image-7.png)
terlihat king speed telah kembali di data produk

![](image-8.png)
ketika saya benar benar ingin hapus data barang Knalpot STD Racing, data barang tersebut benar benar hilang dan tidak tersimpan di database produk 
![alt text](image-9.png)
Terlihat dari gambar ini tidak ada produk yang telah saya hapus dari recyle bin
![alt text](image-10.png)
Saya Ingin pulihkan data produk yang dihapus dengan restore semuanya maka data yang dihapus tadi akan kembali ke data produk seperti digambar bawah ini : 
![alt text](image-11.png)
![alt text](image-12.png)


## Penjelasan Yang ditambahkan 

1. Saya tambahkan kolom delete di tabel produk
   ![2](image-13.png)

Tambahkan snytax ini ke SQL produk
```sql
ALTER TABLE `products` 
ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`,
ADD INDEX `idx_deleted_at` (`deleted_at`);
```
----
2. Model/Product di update
 ![alt text](image-14.png)  

-----
3. Controllers/RecycleBinController.php      
   Tambah file baru
![alt text](image-19.png)  

-----
4. Controllers/ProductsController.php
   Perbarui Code Untuk delete
![alt text](image-16.png)

----

5. Views/RecycleBin/index.php
   Buat file baru Untuk tampilan page RecyleBin
![alt text](image-18.png)

----

6. view Layout/Header.php tambahkan Side bar RecyleBin
   ![alt text](image-20.png)