<?php
require_once __DIR__ . '/config/koneksi.php';
$judul = 'Program Kerja'; $aktif = 'proker'; $sub_judul = 'Rangkaian program yang kami rencanakan dan jalankan.';
$daftar = $pdo->query("SELECT * FROM program_kerja ORDER BY FIELD(status,'Berjalan','Direncanakan','Selesai'), created_at DESC, id DESC")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <?php if (!$daftar): ?>
      <div class="kosong">Belum ada program kerja yang ditampilkan.</div>
    <?php else: ?>
      <div class="row g-4"><?php foreach ($daftar as $p): ?><div class="col-md-6 col-lg-4"><?php include __DIR__ . '/includes/kartu_proker.php'; ?></div><?php endforeach; ?></div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
