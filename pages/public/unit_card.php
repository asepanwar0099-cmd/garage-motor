<?php
$statusClass = $u['status_unit']==='Tersedia'?'ready':($u['status_unit']==='Booking'?'booking':'sold');
$statusLabel = $u['status_unit']==='Tersedia'?'READY STOCK':($u['status_unit']==='Booking'?'BOOKED':'SOLD OUT');
$fallback = stripos((string)$u['merk'], 'Honda') !== false
    ? base_url('assets/img/crf150l-real.jpg')
    : (stripos((string)$u['merk'], 'Kawasaki') !== false ? base_url('assets/img/klx-real.jpg') : base_url('assets/img/wr155r-real.png'));
?>
<article class="unit-card glass h-100">
  <div class="unit-image">
    <img src="<?= e(!empty($u['file_foto']) ? base_url('assets/uploads/unit/' . $u['file_foto']) : $fallback) ?>" alt="<?= e($u['model']) ?>">
    <span class="status-badge <?= $statusClass ?>"><?= $statusLabel ?></span>
  </div>
  <div class="p-3">
    <small class="text-secondary"><?= e($u['tahun_rakit']) ?> · <?= e($u['tipe_velg']) ?></small>
    <h3><?= e($u['merk']) ?> <?= e($u['model']) ?></h3>
    <div class="price"><?= rupiah((float)$u['harga_jual']) ?></div>
    <a class="btn btn-outline-light w-100 mt-3" href="detail.php?id=<?= (int)$u['id_unit'] ?>">LIHAT DETAIL</a>
  </div>
</article>
