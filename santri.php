<?php include 'header.php';
// $is_yayasan & $is_admin_lembaga SUDAH dari header.php, JANGAN ditimpa lagi!
$role = $_SESSION['role'] ?? '';
$lembaga_saya = $_SESSION['lembaga'] ?? '';
if(!in_array($role, ['yayasan','admin','superadmin','kepala','admin_pondok','admin_ra','admin_tk','admin_sd','admin_smp','admin_sma','admin_smk','admin_mi','admin_mts','admin_ma','admin_ula','admin_wustha','admin_ekstra'])){
  echo "<div class='bg-red-100 p-4 rounded'>❌ Khusus Yayasan & Admin Lembaga!</div>"; include 'footer.php'; exit;
}

// === PASTIKAN KOLOM lembaga ADA (kalau belum ada, dibuat otomatis) ===
$kolom=[]; $qk=$conn->query("SHOW COLUMNS FROM santri"); while($c=$qk->fetch_assoc()) $kolom[]=$c['Field'];
if(!in_array('lembaga',$kolom)) $conn->query("ALTER TABLE santri ADD lembaga VARCHAR(20) DEFAULT 'Belum Ditentukan'");

$cari = $_GET['cari'] ?? '';
$filter_lembaga = $_GET['lembaga'] ?? 'semua';
// === PAKSA: Admin Lembaga cuma boleh lihat lembaganya sendiri ===
if(!$is_yayasan && $lembaga_saya != ''){
  $filter_lembaga = $lembaga_saya;
}
$cari_esc = $conn->real_escape_string($cari);
$where = "WHERE (nama LIKE '%$cari_esc%' OR nis LIKE '%$cari_esc%')";
if($filter_lembaga != 'semua'){
  $lem_esc = $conn->real_escape_string($filter_lembaga);
  $where .= " AND lembaga='$lem_esc'";
}
$q = $conn->query("SELECT * FROM santri $where ORDER BY id DESC");

// === ANGKA ATAS: Yayasan = semua, Admin Lembaga = cuma lembaganya ===
if($is_yayasan){
  $total = $conn->query("SELECT COUNT(*) c FROM santri")->fetch_assoc()['c'];
  $total_l = $conn->query("SELECT COUNT(*) c FROM santri WHERE status='Aktif'")->fetch_assoc()['c'];
  $total_p = $conn->query("SELECT COUNT(*) c FROM santri WHERE jk='Perempuan'")->fetch_assoc()['c'];
  $total_laki = $conn->query("SELECT COUNT(*) c FROM santri WHERE jk='Laki-laki'")->fetch_assoc()['c'];
} else {
  $lem_esc2 = $conn->real_escape_string($lembaga_saya);
  $total = $conn->query("SELECT COUNT(*) c FROM santri WHERE lembaga='$lem_esc2'")->fetch_assoc()['c'];
  $total_l = $conn->query("SELECT COUNT(*) c FROM santri WHERE lembaga='$lem_esc2' AND status='Aktif'")->fetch_assoc()['c'];
  $total_p = $conn->query("SELECT COUNT(*) c FROM santri WHERE lembaga='$lem_esc2' AND jk='Perempuan'")->fetch_assoc()['c'];
  $total_laki = $conn->query("SELECT COUNT(*) c FROM santri WHERE lembaga='$lem_esc2' AND jk='Laki-laki'")->fetch_assoc()['c'];
}
?>
<h1 class="text-2xl font-bold">👥 Data Santri <?= !$is_yayasan ? '— '.e($lembaga_saya) : '(Semua Lembaga)' ?></h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-2 mt-4">
  <div class="bg-emerald-700 text-white p-3 rounded-xl"><div class="text-2xl font-bold"><?= $total ?></div><div class="text-xs">Total Santri <?= !$is_yayasan ? e($lembaga_saya) : '' ?></div></div>
  <div class="bg-teal-600 text-white p-3 rounded-xl"><div class="text-2xl font-bold"><?= $total_l ?></div><div class="text-xs">✅ Aktif</div></div>
  <div class="bg-blue-600 text-white p-3 rounded-xl"><div class="text-2xl font-bold"><?= $total_laki ?></div><div class="text-xs">👳 Laki-laki</div></div>
  <div class="bg-pink-600 text-white p-3 rounded-xl"><div class="text-2xl font-bold"><?= $total_p ?></div><div class="text-xs">🧕 Perempuan</div></div>
</div>

<form class="mt-3 flex gap-2 flex-wrap" method="GET">
  <input name="cari" value="<?= e($cari) ?>" placeholder="Cari Nama / NIS..." class="border p-3 rounded flex-1">
  <?php if($is_yayasan): ?>
  <select name="lembaga" class="border p-3 rounded" onchange="this.form.submit()">
    <option value="semua">🏫 Semua Lembaga</option>
    <option value="Belum Ditentukan" <?= $filter_lembaga=='Belum Ditentukan'?'selected':'' ?>>❓ Belum Ditentukan</option>
    <?php $l2=$conn->query("SELECT kode,nama FROM lembaga"); while($l=$l2->fetch_assoc()): ?>
    <option value="<?= $l['kode'] ?>" <?= $filter_lembaga==$l['kode']?'selected':'' ?>><?= e($l['nama']) ?> (<?= $l['kode'] ?>)</option>
    <?php endwhile; ?>
  </select>
  <?php else: ?>
  <input type="hidden" name="lembaga" value="<?= e($lembaga_saya) ?>">
  <div class="border p-3 rounded bg-emerald-100 font-bold text-sm">🏫 <?= e($lembaga_saya) ?> saja</div>
  <?php endif; ?>
  <button class="bg-emerald-700 text-white px-4 rounded">Cari</button>
</form>

<div class="bg-white rounded-xl shadow mt-3 overflow-x-auto"><table class="w-full text-sm"><tr class="bg-emerald-800 text-white"><th class="p-3 text-left">NIS</th><th class="p-3 text-left">Nama</th><th class="p-3">JK</th><th class="p-3">Lembaga</th><th class="p-3">Tinggal</th><th class="p-3">HP Wali</th><th class="p-3">Status</th></tr>
<?php while($r=$q->fetch_assoc()): ?><tr class="border-b"><td class="p-3"><?= e($r['nis']) ?></td><td class="p-3 font-bold"><?= e($r['nama']) ?><br><span class="text-xs text-gray-500">Ayah: <?= e($r['ayah']) ?></span></td><td class="p-3 text-center"><?= e($r['jk']) ?></td><td class="p-3 text-center"><span class="bg-emerald-100 px-2 py-1 rounded-full text-xs font-bold"><?= e($r['lembaga'] ?? '-') ?></span></td><td class="p-3 text-center"><?= e($r['status_tinggal']) ?></td><td class="p-3 text-center"><?= e($r['hp_wali']) ?></td><td class="p-3 text-center"><?= e($r['status']) ?></td></tr><?php endwhile; ?></table></div>
<?php include 'footer.php'; ?>