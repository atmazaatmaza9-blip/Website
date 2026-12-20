<?php
require_once __DIR__ . '/config/koneksi.php';
$judul = 'Beranda'; $aktif = 'beranda';

$berita = $pdo->query('SELECT id, judul, ringkasan, gambar, tanggal FROM berita ORDER BY tanggal DESC, id DESC LIMIT 3')->fetchAll();
$proker = $pdo->query('SELECT * FROM program_kerja ORDER BY unggulan DESC, created_at DESC, id DESC LIMIT 3')->fetchAll();
$n_pengurus = (int)$pdo->query('SELECT COUNT(*) FROM pengurus')->fetchColumn();
$n_berjalan = (int)$pdo->query("SELECT COUNT(*) FROM program_kerja WHERE status = 'Berjalan'")->fetchColumn();

$hero = cfg('hero_gambar') ? gambar_url('kegiatan', cfg('hero_gambar')) : (is_file(__DIR__ . '/assets/img/hero.jpg') ? url('assets/img/hero.jpg') : '');
include __DIR__ . '/includes/header.php';
?>
<section class="hero"<?= $hero ? ' style="background-image:url(\'' . e($hero) . '\')"' : '' ?>>
  <div class="container">
    <span class="periode"><?= e(cfg('periode')) ?> · <?= e(cfg('nama_kampus')) ?></span>
    <h1><?= e(cfg('hero_judul', 'Bergerak Bersama, Membangun Perubahan.')) ?></h1>
    <p class="lead"><?= e(cfg('hero_deskripsi')) ?></p>
    <div class="d-flex flex-wrap gap-3">
      <a href="<?= url('tentang.php') ?>" class="btn btn-emas btn-lg">Kenali BEM Kami</a>
      <?php if (cfg('pendaftaran_dibuka', '1') === '1'): ?><a href="<?= url('pendaftaran.php') ?>" class="btn btn-garis btn-lg">Gabung bersama kami</a><?php endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-7">
        <h2 class="section-judul">Mengenal <?= e(cfg('nama_organisasi')) ?></h2>
        <p class="section-sub mb-4"><?= e(cfg('tentang_deskripsi')) ?></p>
        <a href="<?= url('tentang.php') ?>" class="btn btn-marun">Baca selengkapnya</a>
      </div>
      <div class="col-lg-5">
        <dl class="intro-fakta">
          <div><dt>Periode</dt><dd><?= e(cfg('periode', '-')) ?></dd></div>
          <div><dt>Kampus</dt><dd><?= e(cfg('nama_kampus', '-')) ?></dd></div>
          <div><dt>Jumlah pengurus</dt><dd><?= $n_pengurus ?> orang</dd></div>
          <div><dt>Program berjalan</dt><dd><?= $n_berjalan ?> program</dd></div>
        </dl>
      </div>
    </div>
  </div>
</section>

<section class="section abu">
  <div class="container">
    <div class="section-head">
      <div><h2 class="section-judul">Berita terbaru</h2><p class="section-sub mb-0">Kabar dan kegiatan terkini dari BEM.</p></div>
      <a class="lihat-semua" href="<?= url('berita.php') ?>">Lihat semua berita</a>
    </div>
    <?php if (!$berita): ?>
      <div class="kosong">Belum ada berita yang dipublikasikan.</div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($berita as $b): ?>
      <div class="col-md-6 col-lg-4"><?php include __DIR__ . '/includes/kartu_berita.php'; ?></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div><h2 class="section-judul">Program kerja unggulan</h2><p class="section-sub mb-0">Program yang menjadi fokus kepengurusan kami.</p></div>
      <a class="lihat-semua" href="<?= url('program_kerja.php') ?>">Lihat semua program</a>
    </div>
    <?php if (!$proker): ?>
      <div class="kosong">Belum ada program kerja yang ditampilkan.</div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($proker as $p): ?>
      <div class="col-md-6 col-lg-4"><?php include __DIR__ . '/includes/kartu_proker.php'; ?></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php if (cfg('pendaftaran_dibuka', '1') === '1'): ?>
<section class="cta">
  <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div><h2>Ingin ikut menggerakkan kampus?</h2><p>Pendaftaran anggota BEM sedang dibuka. Isi formulirnya, panitia akan menghubungi Anda.</p></div>
    <a href="<?= url('pendaftaran.php') ?>" class="btn btn-emas btn-lg">Daftar sekarang</a>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
