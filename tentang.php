<?php
require_once __DIR__ . '/config/koneksi.php';
$judul = 'Tentang BEM'; $aktif = 'tentang'; $sub_judul = cfg('nama_organisasi') . ' ' . cfg('nama_kampus');
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-6">
        <h2 class="section-judul">Siapa kami</h2>
        <p><?= nl2br(e(cfg('tentang_deskripsi'))) ?></p>
        <h2 class="section-judul mt-5">Sejarah organisasi</h2>
        <?php foreach (baris_ke_array(cfg('sejarah')) as $par): ?><p><?= e($par) ?></p><?php endforeach; ?>
      </div>
      <div class="col-lg-6">
        <div class="blok-visi mb-4"><h2 class="h4 mb-3">Visi</h2><p><?= e(cfg('visi')) ?></p></div>
        <h2 class="h4">Misi</h2>
        <ol class="daftar-poin mb-4"><?php foreach (baris_ke_array(cfg('misi')) as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ol>
        <h2 class="h4">Tujuan organisasi</h2>
        <ul class="daftar-poin"><?php foreach (baris_ke_array(cfg('tujuan')) as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
