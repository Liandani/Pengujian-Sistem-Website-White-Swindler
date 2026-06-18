# TODO - Pengujian White Swindler (BBK2MAB2)

## BAB 1: Latar Belakang
- [ ] Menulis deskripsi sistem White Swindler
- [ ] Menulis alasan perlu diuji
- [ ] Menentukan fitur target pengujian

## BAB 2: Black Box Manual (EP & BVA)
Fokus fitur:
- [ ] Login Admin (dengan skema admin yang akan ditambahkan)
- [ ] Pengiriman Cerita Penipuan
- [ ] Pencarian Konten (filter komik: GET /comics?category=...)

## BAB 3: White Box Manual (Basis Path Testing)
- [ ] Basis path untuk StoryController@store
- [ ] Basis path untuk ComicController@index (filter category)
- [ ] Hitung Cyclomatic Complexity dan independent paths

## BAB 4: Implementasi PEST
- [x] Unit test: independent path StoryController@store (cek validasi content kosong)
  - file: `tests/Unit/SubmitStoryTest.php`
- [x] Feature test:
  - [x] Login Admin
    - file: `tests/Feature/AdminLoginTest.php`
  - [x] Search/Filter komik
    - file: `tests/Feature/SearchAndSubmitTest.php`
  - [x] Submit cerita sukses & gagal
    - file: `tests/Feature/SearchAndSubmitTest.php`

## BAB 5: Implementasi Selenium (Python + pytest)
- [x] Endpoint admin login agar UI test scenario 3 dapat berjalan
  - routes/view/controller: `routes/admin.php`, `app/Http/Controllers/AdminAuthController.php`, `resources/views/admin/login.blade.php`
- [x] Implement Selenium UI test dengan ChromeDriver (pytest)
  - file: `selenium-tests/base_test.py`
  - fixture discovery: `selenium-tests/conftest.py`
  - test skenario:
    - [x] Scenario 1: homepage → halaman komik
      - file: `selenium-tests/test_pages.py`, `selenium-tests/test_search.py`
    - [x] Scenario 2: form kirim cerita → submit sukses
      - file: `selenium-tests/test_story.py`
    - [x] Scenario 3: login admin berhasil
      - file: `selenium-tests/test_login.py`

## BAB 6: Hasil dan Analisis
- [x] Rekapitulasi hasil unit/feature/selenium
- [x] Tabel hasil unit test
- [x] Tabel hasil feature test
- [x] Tabel hasil selenium test
- [ ] Analisis temuan & kesimpulan (opsional / jika dibutuhkan untuk laporan akhir)


