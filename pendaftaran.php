<?php
require_once __DIR__ . '/config/koneksi.php';
$judul = 'Pendaftaran'; $aktif = 'pendaftaran'; $sub_judul = 'Bergabunglah menjadi bagian dari ' . cfg('singkatan', 'BEM') . '.';
$buka = cfg('pendaftaran_dibuka', '1') === '1';
$divisi = baris_ke_array(cfg('daftar_divisi'));
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <div class="row justify-content-center"><div class="col-lg-8">
      <?php tampil_flash(); ?>
      <?php if (!$buka): ?>
        <div class="kosong">Pendaftaran sedang ditutup. Pantau terus berita dan media sosial kami untuk informasi pembukaan berikutnya.</div>
      <?php else: ?>
      <form class="form-kartu" action="<?= url('proses/pendaftaran_proses.php') ?>" method="post" novalidate>
        <?= csrf_field() ?><input type="hidden" name="aksi" value="daftar">
        <div class="row g-3">
          <div class="col-12"><label class="form-label" for="nama">Nama lengkap</label><input class="form-control" id="nama" name="nama" required maxlength="100" autocomplete="name" value="<?= e(old('nama')) ?>"></div>
          <div class="col-md-6"><label class="form-label" for="nim">NIM</label><input class="form-control" id="nim" name="nim" required maxlength="20" value="<?= e(old('nim')) ?>"></div>
          <div class="col-md-6"><label class="form-label" for="whatsapp">Nomor WhatsApp</label><input class="form-control" id="whatsapp" name="whatsapp" type="tel" required maxlength="20" placeholder="081234567890" value="<?= e(old('whatsapp')) ?>"></div>
          <div class="col-md-6"><label class="form-label" for="fakultas">Fakultas</label><input class="form-control" id="fakultas" name="fakultas" required maxlength="100" value="<?= e(old('fakultas')) ?>"></div>
          <div class="col-md-6"><label class="form-label" for="prodi">Program studi</label><input class="form-control" id="prodi" name="prodi" required maxlength="100" value="<?= e(old('prodi')) ?>"></div>
          <div class="col-md-6"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" required maxlength="120" autocomplete="email" value="<?= e(old('email')) ?>"></div>
          <div class="col-md-6"><label class="form-label" for="divisi">Divisi yang diminati</label>
            <select class="form-select" id="divisi" name="divisi" required>
              <option value="">Pilih divisi</option>
              <?php foreach ($divisi as $d): ?><option value="<?= e($d) ?>"<?= old('divisi') === $d ? ' selected' : '' ?>><?= e($d) ?></option><?php endforeach; ?>
            </select></div>
          <div class="col-12"><label class="form-label" for="alasan">Alasan bergabung</label><textarea class="form-control" id="alasan" name="alasan" rows="5" required minlength="20" maxlength="2000"><?= e(old('alasan')) ?></textarea>
            <div class="form-text text-end" id="hitungAlasan">0 / 2000</div></div>
        </div>
        <button class="btn btn-marun btn-lg mt-4" type="submit">Kirim pendaftaran</button>
      </form>
      <?php endif; ?>
    </div></div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
