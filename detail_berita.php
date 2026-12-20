<?php
require_once __DIR__ . '/config/koneksi.php';
$st = $pdo->prepare('SELECT * FROM berita WHERE id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$b = $st->fetch();
if (!$b) { http_response_code(404); set_flash('warning', 'Berita yang Anda cari tidak ditemukan.'); redirect('berita.php'); }
$judul = 'Berita'; $aktif = 'berita';
$lain = $pdo->prepare('SELECT id, judul, ringkasan, gambar, tanggal FROM berita WHERE id <> ? ORDER BY tanggal DESC, id DESC LIMIT 3');
$lain->execute([$b['id']]); $lain = $lain->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <article class="artikel">
      <h1 class="mb-3" style="font-size:clamp(1.8rem,4vw,2.6rem)"><?= e($b['judul']) ?></h1>
      <p class="text-muted mb-4"><i class="fa-regular fa-calendar me-1"></i><?= e(tgl_indo($b['tanggal'])) ?></p>
      <?php if ($b['gambar']): ?><img class="gambar-utama" src="<?= e(gambar_url('berita', $b['gambar'])) ?>" alt="<?= e($b['judul']) ?>"><?php endif; ?>
      <div class="isi">
        <?php foreach (preg_split('/\R{2,}/', trim($b['isi'])) as $par): ?><p><?= nl2br(e(trim($par))) ?></p><?php endforeach; ?>
      </div>
      <a href="<?= url('berita.php') ?>" class="btn btn-marun mt-3"><i class="fa-solid fa-arrow-left me-2"></i>Kembali ke berita</a>
    </article>
  </div>
</section>
<?php if ($lain): ?>
<section class="section abu">
  <div class="container">
    <h2 class="section-judul mb-4">Berita lainnya</h2>
    <div class="row g-4"><?php foreach ($lain as $b): ?><div class="col-md-6 col-lg-4"><?php include __DIR__ . '/includes/kartu_berita.php'; ?></div><?php endforeach; ?></div>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
