<?php
require_once __DIR__ . '/config/koneksi.php';
$judul = 'Kepengurusan'; $aktif = 'kepengurusan'; $sub_judul = 'Struktur organisasi ' . cfg('periode');
$anak = pengurus_pohon();
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container-fluid px-lg-5">
    <?php if (empty($anak[0])): ?>
      <div class="kosong container">Struktur kepengurusan belum diisi.</div>
    <?php else: ?>
      <div class="tree-scroll"><div class="tree"><?php render_pohon($anak); ?></div></div>
      <p class="petunjuk-geser"><i class="fa-solid fa-arrows-left-right me-1"></i>Geser bagan ke kiri dan kanan untuk melihat seluruh struktur.</p>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
