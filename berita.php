<?php
require_once __DIR__ . '/config/koneksi.php';
$judul = 'Berita'; $aktif = 'berita'; $sub_judul = 'Kabar dan kegiatan terbaru dari ' . cfg('singkatan', 'BEM') . '.';
$per = 9;
$total = (int)$pdo->query('SELECT COUNT(*) FROM berita')->fetchColumn();
$hal_total = max(1, (int)ceil($total / $per));
$hal = min(max(1, (int)($_GET['hal'] ?? 1)), $hal_total);
$st = $pdo->prepare('SELECT id, judul, ringkasan, gambar, tanggal FROM berita ORDER BY tanggal DESC, id DESC LIMIT ? OFFSET ?');
$st->bindValue(1, $per, PDO::PARAM_INT); $st->bindValue(2, ($hal - 1) * $per, PDO::PARAM_INT); $st->execute();
$daftar = $st->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <?php if (!$daftar): ?>
      <div class="kosong">Belum ada berita yang dipublikasikan.</div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($daftar as $b): ?><div class="col-md-6 col-lg-4"><?php include __DIR__ . '/includes/kartu_berita.php'; ?></div><?php endforeach; ?>
      </div>
      <?php if ($hal_total > 1): ?>
      <nav class="mt-5" aria-label="Halaman berita"><ul class="pagination justify-content-center">
        <li class="page-item<?= $hal <= 1 ? ' disabled' : '' ?>"><a class="page-link" href="?hal=<?= $hal - 1 ?>">Sebelumnya</a></li>
        <?php for ($i = 1; $i <= $hal_total; $i++): ?><li class="page-item<?= $i === $hal ? ' active' : '' ?>"><a class="page-link" href="?hal=<?= $i ?>"><?= $i ?></a></li><?php endfor; ?>
        <li class="page-item<?= $hal >= $hal_total ? ' disabled' : '' ?>"><a class="page-link" href="?hal=<?= $hal + 1 ?>">Berikutnya</a></li>
      </ul></nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
