# Skenario Test Case Sistem Tampu Laundry

## Kelas 4F - Kelompok 6

# Positive Test Case

## TC-P-01 Login Dengan Data Valid

* Kategori: Login

* Test Data:

  * Username: tampu_bersih
  * Password: 12345

* Expected Result:

  * User berhasil masuk ke dashboard

* Actual Result:

  * Masuk ke halaman dashboard

* Status:

  * PASS

## TC-P-02 Menambah Pelanggan Baru

* Kategori: Pelanggan

* Test Data:

  * Data pelanggan lengkap

* Expected Result:

  * Data pelanggan tersimpan

* Actual Result:

  * Data pelanggan tersimpan

* Status:

  * PASS

## TC-P-03 Memilih Paket Laundry

* Kategori: Paket

* Test Data:

  * Paket Baju dan Celana

* Expected Result:

  * Paket dan harga tampil

* Actual Result:

  * Paket dan harga tampil

* Status:

  * PASS

## TC-P-04 Transaksi Laundry

* Kategori: Transaksi

* Test Data:

  * Pelanggan: Melati
  * Berat Laundry: 3 Kg

* Expected Result:

  * Harga dihitung otomatis

* Actual Result:

  * Harga dihitung otomatis

* Status:

  * PASS

## TC-P-05 Menampilkan Laporan

* Kategori: Laporan

* Test Data:

  * Data transaksi tersedia

* Expected Result:

  * Laporan tampil

* Actual Result:

  * Laporan tampil

* Status:

  * PASS

# Negative Test Case

## TC-N-01 Login Dengan User dan Password Salah

* Kategori: Login

* Test Data:

  * Username: tampu_bersih
  * Password: 1234

* Expected Result:

  * Login gagal dan muncul pesan password salah

* Actual Result:

  * Login gagal dan menampilkan pesan user atau password salah

* Status:

  * PASS

## TC-N-02 Login Dengan Field Kosong

* Kategori: Login

* Test Data:

  * Username: Kosong
  * Password: Kosong

* Expected Result:

  * Validasi gagal

* Actual Result:

  * Muncul pesan "Please fill out this field"

* Status:

  * PASS

## TC-N-03 Nomor Telepon Tidak Valid

* Kategori: Pelanggan

* Test Data:

  * Nomor Telepon: 00000

* Expected Result:

  * Data ditolak

* Actual Result:

  * Data ditolak

* Status:

  * PASS

## TC-N-04 Data Transaksi Tidak Lengkap

* Kategori: Transaksi

* Test Data:

  * Data Kosong

* Expected Result:

  * Transaksi ditolak

* Actual Result:

  * Transaksi ditolak

* Status:

  * PASS

## TC-N-05 Tidak Memilih Paket

* Kategori: Paket

* Test Data:

  * Kosong

* Expected Result:

  * Muncul pesan "Please fill out this field"

* Actual Result:

  * Pesan error muncul

* Status:

  * PASS

# Edge Test Case

## TC-E-01 Menambahkan Pelanggan Dengan Nama Sangat Panjang

* Kategori: Pelanggan

* Test Data:

  * Nama 20 karakter

* Expected Result:

  * Sistem tetap menyimpan data pelanggan

* Actual Result:

  * Data berhasil disimpan

* Status:

  * FAIL

## TC-E-02 Menambahkan 2 Pelanggan Dengan Nama Sama

* Kategori: Pelanggan

* Test Data:

  * Nama: Budi
  * Nama: Budi

* Expected Result:

  * Sistem membuat ID pelanggan berbeda

* Actual Result:

  * ID pelanggan berbeda dan data tidak tertukar

* Status:

  * FAIL

## TC-E-03 Memilih Paket Yang Tidak Ada Di Daftar

* Kategori: Paket

* Test Data:

  * Tambah paket

* Expected Result:

  * Sistem menerima paket dan menampilkan harga sesuai input

* Actual Result:

  * Paket berhasil dipilih

* Status:

  * FAIL

## TC-E-04 Input Berat Laundry Minimum 0,1 Kg

* Kategori: Transaksi

* Test Data:

  * Berat Laundry 0,1 Kg

* Expected Result:

  * Sistem dapat menghitung harga otomatis

* Actual Result:

  * Harga tidak muncul

* Status:

  * FAIL

## TC-E-05 OTP Dimasukkan Saat Masa Berlaku Hampir Habis

* Kategori: Forgot Password

* Test Data:

  * OTP Valid

* Expected Result:

  * Sistem menerima OTP dan menampilkan form password baru

* Actual Result:

  * OTP diterima dan dapat reset password

* Status:

  * FAIL
