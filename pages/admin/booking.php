<?php
require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../config/helpers.php';require_once __DIR__.'/../../auth/protect.php';require_role(['owner','admin_penjualan']);
$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_csrf();
 try {
 if(isset($_POST['create'])){
  $pdo->beginTransaction();$unit=(int)$_POST['id_unit'];$lock=$pdo->prepare("SELECT status_unit FROM unit_motor WHERE id_unit=? FOR UPDATE");$lock->execute([$unit]);$status=$lock->fetchColumn();if(!in_array($status,['Tersedia','Rekondisi'],true))throw new Exception('Unit tidak tersedia');
  $code='BK-'.$pdo->query("SELECT DATE_FORMAT(NOW(),'%Y%m')")->fetchColumn().'-'.str_pad((string)rand(1,999),3,'0',STR_PAD_LEFT);
  $st=$pdo->prepare('INSERT INTO booking_unit (kode_booking,id_unit,nama_pemesan,no_wa,nominal_dp,tanggal_booking,batas_pelunasan,status_booking) VALUES (?,?,?,?,?,?,?,\'Aktif\')');$st->execute([$code,$unit,$_POST['nama_pemesan'],$_POST['no_wa'],(float)$_POST['nominal_dp'],$_POST['tanggal_booking'],$_POST['batas_pelunasan']]);$pdo->prepare("UPDATE unit_motor SET status_unit='Booking' WHERE id_unit=?")->execute([$unit]);$pdo->commit();
 }elseif(isset($_POST['cancel'])){
  $id=(int)$_POST['id_booking'];$b=$pdo->prepare('SELECT id_unit FROM booking_unit WHERE id_booking=?');$b->execute([$id]);$unit=$b->fetchColumn();$pdo->prepare("UPDATE booking_unit SET status_booking='Batal/Hangus' WHERE id_booking=?")->execute([$id]);$pdo->prepare("UPDATE unit_motor SET status_unit='Tersedia' WHERE id_unit=?")->execute([$unit]);
 }elseif(isset($_POST['finish'])){
  $id=(int)$_POST['id_booking'];$b=$pdo->prepare('SELECT * FROM booking_unit WHERE id_booking=?');$b->execute([$id]);$_SESSION['booking_prefill']=$b->fetch();header('Location: penjualan.php');exit;
 }
 flash('ok','Data booking diperbarui');header('Location: booking.php');exit;
 } catch(Throwable $e) {
  if($pdo->inTransaction())$pdo->rollBack();
  flash('err','Gagal: '.$e->getMessage());
  header('Location: booking.php');exit;
 }
}
$available=$pdo->query("SELECT * FROM unit_motor WHERE status_unit IN ('Tersedia','Rekondisi')")->fetchAll();$bookings=$pdo->query('SELECT b.*,u.kode_unit,u.merk,u.model FROM booking_unit b JOIN unit_motor u ON u.id_unit=b.id_unit ORDER BY b.tanggal_booking DESC')->fetchAll();$title='Booking';include __DIR__.'/../../includes/admin_header.php';
?>
<div class="admin-header"><div><span class="eyebrow">TANDA JADI</span><h1>BOOKING UNIT</h1></div><button class="btn btn-lime" data-bs-toggle="modal" data-bs-target="#newBooking"><i class="bi bi-plus"></i> Booking Baru</button></div>
<div class="glass admin-card"><div class="table-responsive"><table class="table table-dark-glass" data-table><thead><tr><th>Kode</th><th>Pemesan</th><th>Unit</th><th>DP</th><th>Batas</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($bookings as$b):?><tr><td><?=e($b['kode_booking'])?></td><td><?=e($b['nama_pemesan'])?></td><td><?=e($b['merk'].' '.$b['model'])?></td><td><?=rupiah((float)$b['nominal_dp'])?></td><td><?=tanggal_id($b['batas_pelunasan'])?></td><td><?=e($b['status_booking'])?></td><td><?php if($b['status_booking']==='Aktif'):?><form class="d-inline" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id_booking" value="<?=$b['id_booking']?>"><button class="btn btn-sm btn-lime" name="finish">Pelunasan</button><button class="btn btn-sm btn-outline-danger" name="cancel" onclick="return confirm('Batalkan booking?')">Batal</button></form><a class="btn btn-sm btn-outline-light" target="_blank" href="../../print/booking.php?id=<?=$b['id_booking']?>">Cetak</a><?php endif;?></td></tr><?php endforeach;?></tbody></table></div></div>
<div class="modal fade" id="newBooking"><div class="modal-dialog"><form class="modal-content bg-dark text-light" method="post"><div class="modal-header"><h5>Booking Baru</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="create" value="1"><label>Unit</label><select class="form-select mb-2" name="id_unit"><?php foreach($available as$u):?><option value="<?=$u['id_unit']?>"><?=e($u['kode_unit'].' - '.$u['merk'].' '.$u['model'])?></option><?php endforeach;?></select><label>Nama Pemesan</label><input class="form-control mb-2" name="nama_pemesan" required><label>No. WhatsApp</label><input class="form-control mb-2" name="no_wa"><label>Nominal DP</label><input class="form-control mb-2" type="number" name="nominal_dp" required><label>Tanggal Booking</label><input class="form-control mb-2" type="date" name="tanggal_booking" value="<?=date('Y-m-d')?>"><label>Batas Pelunasan</label><input class="form-control" type="date" name="batas_pelunasan" required></div><div class="modal-footer"><button class="btn btn-lime">SIMPAN BOOKING</button></div></form></div></div>
<?php include __DIR__.'/../../includes/admin_footer.php'; ?>
