<?php
require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../config/helpers.php';require_once __DIR__.'/../../auth/protect.php';require_role(['owner','admin_penjualan']);
$pdo=db();$prefill=$_SESSION['booking_prefill']??null;unset($_SESSION['booking_prefill']);
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_csrf();
 try{$pdo->beginTransaction();
  $idUnit=(int)$_POST['id_unit'];$lock=$pdo->prepare("SELECT * FROM unit_motor WHERE id_unit=? FOR UPDATE");$lock->execute([$idUnit]);$unit=$lock->fetch();if(!$unit||!in_array($unit['status_unit'],['Tersedia','Booking'],true))throw new Exception('Unit sudah tidak tersedia');
  $total=(float)$_POST['total_harga_jual'];$trade=(isset($_POST['is_tukar_tambah'])?1:0);$pot=$trade?(float)$_POST['potongan_tukar_tambah']:0;$akhir=(float)$_POST['total_bayar_akhir'];  $hpp=(float)$unit['harga_beli']+(float)$unit['biaya_rekondisi'];$laba=$total-$hpp;
  $inv='INV-GM-'.date('Ym').'-'.str_pad((string)rand(1,999),3,'0',STR_PAD_LEFT);
  $st=$pdo->prepare('INSERT INTO penjualan (no_invoice,tanggal_jual,nama_pembeli,nik_ktp,no_wa_pembeli,alamat_pembeli,metode_pembayaran,nama_leasing,uang_muka_dp,tenor_bulan,is_tukar_tambah,potongan_tukar_tambah,total_harga_jual,total_bayar_akhir,laba_bersih,id_user) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
  $st->execute([$inv,date('Y-m-d'),$_POST['nama_pembeli'],$_POST['nik_ktp'],$_POST['no_wa_pembeli'],$_POST['alamat_pembeli'],$_POST['metode_pembayaran'],$_POST['nama_leasing']??'Cash',(float)$_POST['uang_muka_dp'],(int)$_POST['tenor_bulan'],$trade,$pot,$total,$akhir,$laba,$_SESSION['user']['id_user']]);$idSale=(int)$pdo->lastInsertId();
  $pdo->prepare('INSERT INTO detail_penjualan (id_penjualan,id_unit,harga_satuan) VALUES (?,?,?)')->execute([$idSale,$idUnit,$total]);
  if($trade){
   $cat=$pdo->query("SELECT id_kategori FROM kategori ORDER BY id_kategori LIMIT 1")->fetchColumn();
   $kode='GM-TRADE-'.$pdo->query('SELECT COUNT(*)+1 FROM unit_motor')->fetchColumn();
   $old=$pdo->prepare("INSERT INTO unit_motor (kode_unit,id_kategori,merk,model,tahun_rakit,warna,kondisi,tipe_velg,odometer_km,no_rangka,no_mesin,no_polisi,kelengkapan_surat,status_pajak,harga_beli,biaya_rekondisi,harga_jual,status_unit,deskripsi) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
   $old->execute([
    $kode,$cat,$_POST['merk_motor_lama'],$_POST['model_motor_lama'],(int)$_POST['tahun_motor_lama'],'',
    'Bekas Mulus','Trail Ori 21-18',0,$_POST['no_rangka_lama'],$_POST['no_mesin_lama'],$_POST['no_polisi_lama'],
    'STNK & BPKB Lengkap','Pajak Hidup',$pot,0,$pot,'Rekondisi','Unit tukar tambah'
   ]);
   $idOld=(int)$pdo->lastInsertId();$pdo->prepare('INSERT INTO tukar_tambah (id_penjualan,id_unit_masuk_baru,merk_motor_lama,model_motor_lama,tahun_motor_lama,no_polisi_lama,no_rangka_lama,no_mesin_lama,harga_taksiran) VALUES (?,?,?,?,?,?,?,?,?)')->execute([$idSale,$idOld,$_POST['merk_motor_lama'],$_POST['model_motor_lama'],(int)$_POST['tahun_motor_lama'],$_POST['no_polisi_lama'],$_POST['no_rangka_lama'],$_POST['no_mesin_lama'],$pot]);
  }
  $pdo->prepare("UPDATE unit_motor SET status_unit='Terjual' WHERE id_unit=?")->execute([$idUnit]);
  if(!empty($_POST['id_booking'])){
   $pdo->prepare("UPDATE booking_unit SET status_booking='Selesai/Lunas' WHERE id_booking=?")->execute([(int)$_POST['id_booking']]);
  }
  $pdo->commit();header('Location: ../../print/invoice.php?id='.$idSale);exit;
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('err','Gagal transaksi: '.$e->getMessage());}
}
$available=$pdo->query("SELECT * FROM unit_motor WHERE status_unit IN ('Tersedia','Rekondisi','Booking') ORDER BY model")->fetchAll();$title='Kasir Penjualan';include __DIR__.'/../../includes/admin_header.php';
?>
<div class="admin-header"><div><span class="eyebrow">SALES</span><h1>KASIR PENJUALAN</h1></div></div>
<?php if($m=flash('err')):?><div class="alert alert-danger"><?=e($m)?></div><?php endif;?>
<form class="glass admin-card row g-3" method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<?php if($prefill):?><input type="hidden" name="id_booking" value="<?=$prefill['id_booking']?>"><div class="col-12 alert alert-warning">Pelunasan booking <?=e($prefill['kode_booking'])?></div><?php endif;?>
<div class="col-md-6"><label class="form-label">Unit Dijual</label><select class="form-select" name="id_unit" id="saleUnit" required><?php foreach($available as$u):?><option value="<?=$u['id_unit']?>" data-price="<?=$u['harga_jual']?>"><?=e($u['kode_unit'].' - '.$u['merk'].' '.$u['model'].' ['.$u['status_unit'].']')?></option><?php endforeach;?></select></div><div class="col-md-6"><label class="form-label">Nama Pembeli</label><input class="form-control" name="nama_pembeli" value="<?=e($prefill['nama_pemesan']??'')?>" required></div>
<div class="col-md-4"><label class="form-label">NIK KTP</label><input class="form-control" name="nik_ktp"></div><div class="col-md-4"><label class="form-label">No. WhatsApp</label><input class="form-control" name="no_wa_pembeli" value="<?=e($prefill['no_wa']??'')?>"></div><div class="col-md-4"><label class="form-label">Metode Pembayaran</label><select class="form-select" name="metode_pembayaran"><option>Cash Tunai</option><option>Transfer Bank</option><option>Kredit Leasing</option></select></div>
<div class="col-md-4"><label class="form-label">Leasing</label><select class="form-select" name="nama_leasing"><option>Cash</option><option>FIF</option><option>Adira</option><option>WOM</option></select></div><div class="col-md-4"><label class="form-label">DP / Uang Muka</label><input class="form-control" name="uang_muka_dp" id="saleDp" type="number" value="<?=e((string)($prefill['nominal_dp']??0))?>"></div><div class="col-md-4"><label class="form-label">Tenor Bulan</label><input class="form-control" name="tenor_bulan" type="number" value="0"></div>
<div class="col-12"><label class="form-label">Alamat Pembeli</label><textarea class="form-control" name="alamat_pembeli"></textarea></div>
<div class="col-md-4"><label class="form-label">Total Harga Jual</label><input class="form-control" name="total_harga_jual" id="saleTotal" type="number" readonly></div><div class="col-md-4"><label class="form-label">Total Bayar Akhir</label><input class="form-control" name="total_bayar_akhir" id="saleFinal" type="number" readonly></div><div class="col-md-4 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_tukar_tambah" id="tradeCheck"><label class="form-check-label" for="tradeCheck">Transaksi Tukar Tambah</label></div></div>
<div class="col-12 trade-fields d-none"><div class="glass p-3 row g-3"><div class="col-md-3"><label>Merk Lama</label><input class="form-control" name="merk_motor_lama"></div><div class="col-md-3"><label>Model Lama</label><input class="form-control" name="model_motor_lama"></div><div class="col-md-2"><label>Tahun Lama</label><input class="form-control" name="tahun_motor_lama" type="number"></div><div class="col-md-4"><label>Plat Lama</label><input class="form-control" name="no_polisi_lama"></div><div class="col-md-6"><label>No. Rangka Lama</label><input class="form-control" name="no_rangka_lama"></div><div class="col-md-6"><label>No. Mesin Lama</label><input class="form-control" name="no_mesin_lama"></div><div class="col-md-12"><label>Harga Taksiran</label><input class="form-control" name="potongan_tukar_tambah" id="tradeValue" type="number" value="0"></div></div></div>
<div class="col-12"><button class="btn btn-crf">PROSES PENJUALAN</button></div></form>
<script>window.salePage=true;</script>
<?php include __DIR__.'/../../includes/admin_footer.php'; ?>
