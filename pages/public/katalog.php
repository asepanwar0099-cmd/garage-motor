<?php
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../config/helpers.php';
$where=['1=1']; $params=[];
$merk=$_GET['merk']??''; $velg=$_GET['velg']??''; $kondisi=$_GET['kondisi']??''; $min=$_GET['min']??''; $max=$_GET['max']??'';
if($merk){$where[]='u.merk=:merk';$params['merk']=$merk;} if($velg){$where[]='u.tipe_velg=:velg';$params['velg']=$velg;}
if($kondisi){$where[]='u.kondisi=:kondisi';$params['kondisi']=$kondisi;} if($min){$where[]='u.harga_jual>=:min';$params['min']=$min;}
if($max){$where[]='u.harga_jual<=:max';$params['max']=$max;}
$stmt=db()->prepare("SELECT u.*,f.file_foto FROM unit_motor u LEFT JOIN foto_unit_motor f ON f.id_unit=u.id_unit AND f.is_utama=1 WHERE ".implode(' AND ',array_merge($where,['u.status_unit!=\'Terjual\'']))." ORDER BY u.created_at DESC");
$stmt->execute($params); $units=$stmt->fetchAll();
$title='Katalog Unit'; include __DIR__.'/../../includes/header.php'; include __DIR__.'/navbar.php';
?>
<main class="container catalog-page py-5">
  <div class="section-heading"><span>STOCK SHOWROOM</span><h1>KATALOG UNIT</h1></div>
  <form class="glass filter-bar row g-2 p-3 mb-4" method="get">
    <div class="col-md-2"><select class="form-select" name="merk"><option value="">Semua Merk</option><?php foreach(['Honda','Kawasaki','Yamaha','Lainnya'] as $v):?><option <?= $merk==$v?'selected':''?>><?= $v ?></option><?php endforeach;?></select></div>
    <div class="col-md-2"><select class="form-select" name="velg"><option value="">Semua Tipe Velg</option><?php foreach(['Trail Ori 21-18','Supermoto 17-17'] as $v):?><option <?= $velg==$v?'selected':''?>><?= $v ?></option><?php endforeach;?></select></div>
    <div class="col-md-2"><select class="form-select" name="kondisi"><option value="">Semua Kondisi</option><?php foreach(['Baru','Bekas Mulus','Modif Supermoto'] as $v):?><option <?= $kondisi==$v?'selected':''?>><?= $v ?></option><?php endforeach;?></select></div>
    <div class="col-md-2"><input class="form-control" name="min" type="number" placeholder="Harga min" value="<?=e($min)?>"></div>
    <div class="col-md-2"><input class="form-control" name="max" type="number" placeholder="Harga max" value="<?=e($max)?>"></div>
    <div class="col-md-2"><button class="btn btn-crf w-100">FILTER</button></div>
  </form>
  <div class="row g-4"><?php foreach($units as $u):?><div class="col-md-6 col-lg-4"><?php include __DIR__.'/unit_card.php';?></div><?php endforeach;?></div>
</main>
<?php include __DIR__.'/../../includes/footer.php'; ?>
