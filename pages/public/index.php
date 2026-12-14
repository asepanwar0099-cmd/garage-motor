<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';
$units = db()->query("SELECT u.*, f.file_foto FROM unit_motor u LEFT JOIN foto_unit_motor f ON f.id_unit=u.id_unit AND f.is_utama=1 WHERE u.status_unit!='Terjual' ORDER BY u.created_at DESC LIMIT 6")->fetchAll();
$ready = db()->query("SELECT COUNT(*) FROM unit_motor WHERE status_unit='Tersedia'")->fetchColumn();
$title='Showroom';
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/navbar.php';
?>
<header class="hero">
  <div class="hero-overlay"></div><div class="container hero-content">
    <span class="eyebrow">ENDURO · SUPERMOTO · TRAIL</span>
    <h1>GARAGE MOTOR</h1><p class="lead">Kalirejo, Pringsewu, Lampung</p>
    <div class="d-flex gap-3 mt-4"><a class="btn btn-crf" href="katalog.php">LIHAT KATALOG</a><a class="btn btn-outline-light" href="#lokasi">LOKASI SHOWROOM</a></div>
    <div class="hero-stat glass"><strong><?= (int)$ready ?></strong><span>UNIT SIAP GAS</span></div>
  </div>
</header>
<main class="container py-5">
  <section class="feature-strip glass mb-5">
    <div><i class="bi bi-shield-check"></i><span><strong>UNIT TERPERCAYA</strong><small>Sudah dicek & siap jalan</small></span></div>
    <div><i class="bi bi-arrow-left-right"></i><span><strong>TUKAR TAMBAH</strong><small>Taksiran transparan</small></span></div>
    <div><i class="bi bi-cash-stack"></i><span><strong>CASH & KREDIT</strong><small>Proses cepat & mudah</small></span></div>
  </section>
  <div class="section-heading"><span>TERBARU</span><h2>UNIT PILIHAN</h2></div>
  <div class="row g-4"><?php foreach ($units as $u): ?>
    <div class="col-md-6 col-lg-4"><?php include __DIR__ . '/unit_card.php'; ?></div>
  <?php endforeach; ?></div>
  <section id="lokasi" class="glass p-4 mt-5 row g-4 align-items-center">
    <div class="col-lg-7"><span class="eyebrow">JANGKAU SHOWROOM</span><h2>LOKASI & KONTAK</h2>
      <p><i class="bi bi-geo-alt-fill text-danger"></i> <?= e($settings['alamat_lengkap']) ?></p>
      <p><i class="bi bi-clock-fill text-lime"></i> <?= e($settings['jam_operasional']) ?></p>
      <a class="btn btn-lime" target="_blank" href="https://wa.me/<?= e($settings['no_wa_admin']) ?>?text=Halo Garage Motor, saya ingin konsultasi">CHAT WHATSAPP</a>
    </div>
    <div class="col-lg-5"><?= $settings['embed_google_maps'] ?: '<div class="map-placeholder"><i class="bi bi-map"></i><span>Google Maps</span></div>' ?></div>
  </section>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
