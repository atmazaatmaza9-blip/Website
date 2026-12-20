<?php
require_once __DIR__ . '/config/koneksi.php';
$judul = 'Kontak'; $aktif = 'kontak'; $sub_judul = 'Sampaikan pertanyaan, saran, atau aspirasi Anda.';
$wa = preg_replace('/\D/', '', cfg('telepon'));
if ($wa !== '' && $wa[0] === '0') { $wa = '62' . substr($wa, 1); }
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-6">
        <h2 class="section-judul">Informasi kontak</h2>
        <ul class="info-kontak mt-3">
          <?php if (cfg('alamat')): ?><li><i class="fa-solid fa-location-dot"></i><div><strong>Alamat kampus</strong><?= e(cfg('alamat')) ?></div></li><?php endif; ?>
          <?php if (cfg('email')): ?><li><i class="fa-solid fa-envelope"></i><div><strong>Email</strong><a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a></div></li><?php endif; ?>
          <?php if (cfg('telepon')): ?><li><i class="fa-solid fa-phone"></i><div><strong>Nomor telepon</strong><?= e(cfg('telepon')) ?><?php if ($wa): ?> · <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">Chat WhatsApp</a><?php endif; ?></div></li><?php endif; ?>
        </ul>
      </div>
      <div class="col-lg-6">
        <h2 class="section-judul">Media sosial</h2>
        <ul class="info-kontak mt-3">
          <?php $ada = false; foreach (['instagram' => ['Instagram', 'fa-instagram'], 'facebook' => ['Facebook', 'fa-facebook-f'], 'youtube' => ['YouTube', 'fa-youtube'], 'tiktok' => ['TikTok', 'fa-tiktok']] as $k => [$nm, $ik]):
            if (cfg($k) && preg_match('#^https?://#i', cfg($k))): $ada = true; ?>
            <li><i class="fa-brands <?= $ik ?>"></i><div><strong><?= $nm ?></strong><a href="<?= e(cfg($k)) ?>" target="_blank" rel="noopener noreferrer"><?= e(cfg($k)) ?></a></div></li>
          <?php endif; endforeach; ?>
          <?php if (!$ada): ?><li class="text-muted">Akun media sosial belum ditambahkan.</li><?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
