```md
# Skenario Test Case Sistem Tampu Laundry
## Kelas 4F - Kelompok 6

---

# Positive Test Case

## TC-P-01 Login Dengan Data Valid
- Kategori: Login  
- Test Data: Username: tampu_bersih / Password: 12345  
- Expected Result: User berhasil masuk ke dashboard  
- Actual Result: Masuk ke halaman dashboard  
- Status: PASS  

---

## TC-P-02 Menambah Pelanggan Baru
- Kategori: Pelanggan  
- Test Data: Data pelanggan lengkap  
- Expected Result: Data pelanggan tersimpan  
- Actual Result: Data pelanggan tersimpan  
- Status: PASS  

---

## TC-P-03 Memilih Paket Laundry
- Kategori: Paket  
- Test Data: Paket Baju dan Celana  
- Expected Result: Paket dan harga tampil  
- Actual Result: Paket dan harga tampil  
- Status: PASS  

---

## TC-P-04 Transaksi Laundry
- Kategori: Transaksi  
- Test Data: Pelanggan Melati, 3 Kg  
- Expected Result: Harga dihitung otomatis  
- Actual Result: Harga dihitung otomatis  
- Status: PASS  

---

## TC-P-05 Menampilkan Laporan
- Kategori: Laporan  
- Test Data: Data transaksi tersedia  
- Expected Result: Laporan tampil  
- Actual Result: Laporan tampil  
- Status: PASS  

---

# Negative Test Case

## TC-N-01 Login Password Salah
- Kategori: Login  
- Test Data: Password salah  
- Expected Result: Login gagal, muncul pesan error  
- Actual Result: Login gagal, pesan user/password salah  
- Status: PASS  

---

## TC-N-02 Field Kosong
- Kategori: Login  
- Test Data: Username & password kosong  
- Expected Result: Validasi error  
- Actual Result: "Please fill out this field"  
- Status: PASS  

---

## TC-N-03 Nomor Telepon Tidak Valid
- Kategori: Pelanggan  
- Test Data: 00000  
- Expected Result: Data ditolak  
- Actual Result: Data ditolak  
- Status: PASS  

---

## TC-N-04 Transaksi Kosong
- Kategori: Transaksi  
- Test Data: Kosong  
- Expected Result: Transaksi ditolak  
- Actual Result: Transaksi ditolak  
- Status: PASS  

---

## TC-N-05 Tidak Memilih Paket
- Kategori: Paket  
- Test Data: Kosong  
- Expected Result: Validasi error  
- Actual Result: Error muncul  
- Status: PASS  

---

# Edge Test Case

## TC-E-01 Nama Pelanggan Sangat Panjang
- Kategori: Pelanggan  
- Test Data: Nama lebih dari 100 karakter  
- Expected Result: Sistem tetap menyimpan data pelanggan  
- Actual Result: Data berhasil disimpan  
- Status: PASS  

---

## TC-E-02 Nama Pelanggan Duplikat
- Kategori: Pelanggan  
- Test Data: Budi & Budi  
- Expected Result: Sistem membuat ID berbeda untuk setiap pelanggan  
- Actual Result: ID berbeda dan data tidak tertukar  
- Status: PASS  

---

## TC-E-03 Input Berat 0 Kg
- Kategori: Transaksi  
- Test Data: 0 Kg  
- Expected Result: Sistem menolak input berat 0  
- Actual Result: Sistem menolak input  
- Status: PASS  

---

## TC-E-04 Input Berat Desimal (0.1 Kg)
- Kategori: Transaksi  
- Test Data: 0.1 Kg  
- Expected Result: Sistem tidak menerima input desimal (hanya bilangan bulat)  
- Actual Result: Input tidak bisa diketik / tidak diterima  
- Status: PASS  

---

## TC-E-05 OTP Hampir Expired
- Kategori: Forgot Password  
- Test Data: OTP valid  
- Expected Result: OTP diterima dan reset password berhasil  
- Actual Result: OTP diterima dan reset berhasil  
- Status: PASS  
```
