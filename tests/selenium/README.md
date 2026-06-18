# Selenium UI Test - WhiteSwindler

## Prasyarat
1. Jalankan aplikasi Laravel:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```
2. Pastikan ChromeDriver tersedia di PATH.
3. Jalankan Selenium test menggunakan Maven/Gradle atau IDE.

Catatan:
- Repo saat ini **tidak** memiliki endpoint login admin (/admin atau /login-admin). File test `scenario3_admin_login_success()` menggunakan `/admin/login` sebagai placeholder.
- Jika endpoint login admin berbeda, sesuaikan `adminLoginUrl` dan locator input pada metode tersebut.

