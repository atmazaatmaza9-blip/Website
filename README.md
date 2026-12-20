# Website BEM — PHP Native + MySQL

## Cara menjalankan di XAMPP
1. Salin folder `web_bem` ke `C:\xampp\htdocs\` (hasilnya: `C:\xampp\htdocs\web_bem\`).
2. Buka **XAMPP Control Panel**, klik **Start** pada **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin` → tab **Import** → pilih file `database/bem.sql` → **Import**.
   Database `db_bem` beserta seluruh tabelnya dibuat otomatis. (Mengimpor ulang akan mengosongkan data.)
4. Buka website: **http://localhost/web_bem/**
5. Buka admin: **http://localhost/web_bem/admin/login.php**
   - Username: `admin`
   - Password: `admin123`

## Pengaturan koneksi
Edit `config/koneksi.php` bila perlu (`DB_USER`, `DB_PASS`, `DB_NAME`, `BASE_URL`).
Bawaan XAMPP: user `root`, password kosong. Jika folder proyek bukan `web_bem`, ubah `BASE_URL`.

## Langkah pertama setelah login
1. **Pengaturan Website** — isi nama kampus, periode, kontak, visi/misi, unggah **logo** dan **foto hero** (foto kegiatan mahasiswa).
2. **Kelola Kepengurusan** — ganti nama placeholder, tambah/atur atasan & urutan agar bagan sesuai struktur Anda.
3. **Kelola Berita** dan **Program Kerja** — tambah konten pertama.

## Mengganti password admin
Jalankan di terminal (ganti `PasswordBaru`):
    C:\xampp\php\php.exe -r "echo password_hash('PasswordBaru', PASSWORD_DEFAULT);"
Salin hasilnya, lalu di phpMyAdmin buka tabel `admin` → Edit → tempel pada kolom `password`.

## Catatan
- Bootstrap, Font Awesome, dan Google Fonts dimuat dari CDN, jadi perlu koneksi internet saat membuka website.
- Ekstensi PHP yang dipakai: `pdo_mysql`, `mbstring`, `fileinfo` (aktif secara bawaan di XAMPP).
- Folder `uploads/` menolak eksekusi script lewat `.htaccess` (Apache). Folder `config/`, `includes/`, `database/` tidak dapat diakses langsung dari browser.
