<?php
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../config/helpers.php';
$id=(int)($_GET['id']??0);
$stmt=db()->prepare('SELECT * FROM unit_motor WHERE id_unit=:id');$stmt->execute(['id'=>$id]);$u=$stmt->fetch();
if(!$u){http_response_code(404);exit('Unit tidak ditemukan');}
$photos=db()->prepare('SELECT * FROM foto_unit_motor WHERE id_unit=:id ORDER BY is_utama DESC');$photos->execute(['id'=>$id]);$photos=$photos->fetchAll();
$title=$u['model'];include __DIR__.'/../../includes/header.php';include __DIR__.'/navbar.php';
$wa=db()->query('SELECT no_wa_admin FROM pengaturan_showroom LIMIT 1')->fetchColumn();
$waText='Halo Garage Motor, saya tertarik '.$u['merk'].' '.$u['model'].' tahun '.$u['tahun_rakit'].' plat '.$u['no_polisi'].' dengan harga '.rupiah((float)$u['harga_jual']);
?>
<main class="container detail-page py-5">
  <a href="katalog.php" class="text-secondary"><i class="bi bi-arrow-left"></i> Kembali ke katalog</a>
  <div class="row g-4 mt-2">
    <div class="col-lg-7"><div class="glass detail-gallery">
      <?php if($photos):?><div id="gallery" class="carousel slide" data-bs-ride="carousel"><div class="carousel-inner"><?php foreach($photos as$i=>$p):?><div class="carousel-item <?=$i===0?'active':''?>"><img src="<?=e(base_url('assets/uploads/unit/'.$p['file_foto']))?>" class="d-block w-100" alt=""></div><?php endforeach;?></div><button class="carousel-control-prev" data-bs-target="#gallery" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button><button class="carousel-control-next" data-bs-target="#gallery" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button></div>
      <?php else:
        $fallback = stripos((string)$u['merk'],'Honda')!==false?'../../assets/img/crf150l-real.jpg':(stripos((string)$u['merk'],'Kawasaki')!==false?'../../assets/img/klx-real.jpg':'../../assets/img/wr155r-real.png');
      ?><div class="detail-real-photo"><img src="<?=e($fallback)?>" alt="<?=e($u['merk'].' '.$u['model'])?>"></div><?php endif;?>
    </div></div>
    <div class="col-lg-5"><div class="glass p-4 detail-info">
      <span class="status-badge <?=$u['status_unit']=='Tersedia'?'ready':($u['status_unit']=='Booking'?'booking':'sold')?>"><?=$u['status_unit']=='Tersedia'?'READY STOCK':e($u['status_unit'])?></span>
      <h1><?=$u['tahun_rakit'].' '.e($u['merk'].' '.$u['model'])?></h1><div class="price mb-3"><?=rupiah((float)$u['harga_jual'])?></div>
      <dl class="row spec-list"><dt class="col-5">Plat Nomor</dt><dd class="col-7"><?=e($u['no_polisi'])?></dd><dt class="col-5">Pajak</dt><dd class="col-7"><?=e($u['status_pajak'])?></dd><dt class="col-5">Surat</dt><dd class="col-7"><?=e($u['kelengkapan_surat'])?></dd><dt class="col-5">Kondisi</dt><dd class="col-7"><?=e($u['kondisi'])?></dd><dt class="col-5">Odometer</dt><dd class="col-7"><?=number_format((int)$u['odometer_km'])?> km</dd></dl>
      <p><?=nl2br(e($u['deskripsi']))?></p>
      <?php if($u['link_video_mesin']):?><a class="btn btn-outline-light w-100 mb-2" target="_blank" href="<?=e($u['link_video_mesin'])?>"><i class="bi bi-play-circle"></i> CEK SUARA MESIN</a><?php endif;?>
      <a class="btn btn-lime w-100" target="_blank" href="https://wa.me/<?=$wa?>?text=<?=urlencode($waText)?>"><i class="bi bi-whatsapp"></i> KONSULTASI WHATSAPP</a>
    </div></div>
  </div>
</main>
<?php include __DIR__.'/../../includes/footer.php'; ?>
