<?php
require_once __DIR__.'/../../config/database.php';
require_once __DIR__.'/../../config/helpers.php';
$units=db()->query("SELECT id_unit,model,merk,harga_jual FROM unit_motor WHERE status_unit!='Terjual' ORDER BY model")->fetchAll();
$title='Kalkulator Kredit';include __DIR__.'/../../includes/header.php';include __DIR__.'/navbar.php';
?>
<main class="container py-5 credit-page">
  <div class="row justify-content-center"><div class="col-lg-8"><div class="glass p-4">
    <span class="eyebrow">ESTIMASI TANPA KOMITMEN</span><h1>KALKULATOR KREDIT</h1>
    <div class="row g-3 mt-2">
      <div class="col-md-7"><label class="form-label">Pilihan Unit</label><select id="creditUnit" class="form-select"><?php foreach($units as$u):?><option value="<?=e($u['harga_jual'])?>"><?=e($u['merk'].' '.$u['model'])?></option><?php endforeach;?></select></div>
      <div class="col-md-5"><label class="form-label">Uang Muka (DP)</label><input id="creditDp" class="form-control" type="number" value="5000000"></div>
      <div class="col-12"><label class="form-label">Tenor</label><div class="btn-group w-100"><?php foreach([12,24,36] as$t):?><input type="radio" class="btn-check" name="tenor" id="t<?=$t?>" value="<?=$t?>" <?=$t==12?'checked':''?>><label class="btn btn-outline-light" for="t<?=$t?>"><?=$t?> Bulan</label><?php endforeach;?></div></div>
    </div>
    <div class="credit-result mt-4"><small>ESTIMASI CICILAN / BULAN</small><strong id="creditResult">Rp 0</strong></div>
  </div></div></div>
</main>
<?php include __DIR__.'/../../includes/footer.php'; ?>
