<?php
require_once __DIR__.'/../../config/database.php';require_once __DIR__.'/../../config/helpers.php';require_once __DIR__.'/../../auth/protect.php';
$p=db();$ready=$p->query("SELECT COUNT(*) FROM unit_motor WHERE status_unit='Tersedia'")->fetchColumn();$booking=$p->query("SELECT COUNT(*) FROM unit_motor WHERE status_unit='Booking'")->fetchColumn();
$sold=$p->query("SELECT COUNT(*) FROM penjualan WHERE MONTH(tanggal_jual)=MONTH(CURDATE()) AND YEAR(tanggal_jual)=YEAR(CURDATE())")->fetchColumn();
$asset=$p->query("SELECT COALESCE(SUM(harga_beli+biaya_rekondisi),0) FROM unit_motor WHERE status_unit!='Terjual'")->fetchColumn();$profit=$p->query("SELECT COALESCE(SUM(laba_bersih),0) FROM penjualan")->fetchColumn();
$chart=$p->query("SELECT CASE WHEN merk='Honda' THEN 'Honda CRF' WHEN merk='Kawasaki' THEN 'Kawasaki KLX' ELSE 'Lainnya' END label,COUNT(*) total FROM penjualan p JOIN detail_penjualan d ON d.id_penjualan=p.id_penjualan JOIN unit_motor u ON u.id_unit=d.id_unit GROUP BY label")->fetchAll();
$title='Dashboard';include __DIR__.'/../../includes/admin_header.php';
?>
<div class="admin-header"><div><span class="eyebrow">OPERASIONAL</span><h1>DASHBOARD</h1></div><a class="btn btn-outline-light" href="../../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></div>
<div class="row g-3">
<div class="col-md-4 col-xl-2"><div class="glass kpi-card"><i class="bi bi-check2-circle"></i><strong><?=$ready?></strong><span>Unit Ready</span></div></div>
<div class="col-md-4 col-xl-2"><div class="glass kpi-card"><i class="bi bi-calendar-check"></i><strong><?=$booking?></strong><span>Unit Booking</span></div></div>
<div class="col-md-4 col-xl-2"><div class="glass kpi-card"><i class="bi bi-bag-check"></i><strong><?=$sold?></strong><span>Terjual Bulan Ini</span></div></div>
<div class="col-md-6 col-xl-3"><div class="glass kpi-card"><i class="bi bi-wallet2"></i><strong><?=rupiah((float)$asset)?></strong><span>Nilai Aset Stok</span></div></div>
<div class="col-md-6 col-xl-3"><div class="glass kpi-card"><i class="bi bi-currency-dollar"></i><strong><?=rupiah((float)$profit)?></strong><span>Laba Bersih</span></div></div>
</div>
<div class="glass admin-card mt-4"><h3>Penjualan Per Merk</h3><canvas id="salesChart" height="110"></canvas></div>
<script>window.salesChartData=<?=json_encode($chart)?>;</script>
<?php include __DIR__.'/../../includes/admin_footer.php'; ?>
