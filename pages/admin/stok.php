<?php
require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../config/helpers.php';require_once __DIR__.'/../../auth/protect.php';require_role(['owner','admin_gudang']);
$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
require_csrf();
$id=(int)$_POST['id_unit'];$biaya=(float)$_POST['biaya_rekondisi'];$harga=(float)$_POST['harga_jual'];
$st=$pdo->prepare('UPDATE unit_motor SET biaya_rekondisi=biaya_rekondisi+:biaya,harga_jual=:harga,status_unit=:status WHERE id_unit=:id');
$st->execute([':biaya'=>$biaya,':harga'=>$harga,':status'=>$_POST['status_unit'],':id'=>$id]);flash('ok','Data unit diperbarui');header('Location: stok.php');exit;
}
$units=$pdo->query('SELECT * FROM unit_motor ORDER BY created_at DESC')->fetchAll();$title='Stok & Rekondisi';include __DIR__.'/../../includes/admin_header.php';
?>
<div class="admin-header"><div><span class="eyebrow">INVENTORI</span><h1>STOK & REKONDISI</h1></div></div>
<div class="glass admin-card"><div class="table-responsive"><table class="table table-dark-glass align-middle" data-table><thead><tr><th>Kode</th><th>Unit</th><th>HPP</th><th>Rekondisi</th><th>Harga Jual</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($units as$u):?><tr><td><?=e($u['kode_unit'])?></td><td><strong><?=e($u['merk'].' '.$u['model'])?></strong></td><td><?=rupiah((float)$u['harga_beli'])?></td><td><?=rupiah((float)$u['biaya_rekondisi'])?></td><td><?=rupiah((float)$u['harga_jual'])?></td><td><?=e($u['status_unit'])?></td><td><button class="btn btn-sm btn-outline-light" data-bs-toggle="modal" data-bs-target="#u<?=$u['id_unit']?>">Edit</button></td></tr>
<div class="modal fade" id="u<?=$u['id_unit']?>"><div class="modal-dialog"><form class="modal-content bg-dark text-light" method="post"><div class="modal-header"><h5><?=$u['kode_unit']?></h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id_unit" value="<?=$u['id_unit']?>"><label>Biaya Rekondisi Tambahan</label><input class="form-control mb-2" type="number" name="biaya_rekondisi" value="0"><label>Harga Jual</label><input class="form-control mb-2" type="number" name="harga_jual" value="<?=$u['harga_jual']?>"><label>Status</label><select class="form-select" name="status_unit"><?php foreach(['Tersedia','Rekondisi','Booking','Terjual'] as$s):?><option <?=$u['status_unit']===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select></div><div class="modal-footer"><button class="btn btn-lime">Simpan</button></div></form></div></div>
<?php endforeach;?></tbody></table></div></div>
<?php include __DIR__.'/../../includes/admin_footer.php'; ?>
