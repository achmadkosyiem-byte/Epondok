<?php include 'header.php';
// $is_yayasan SUDAH dari header.php, JANGAN ditimpa lagi!
$role = $_SESSION['role'] ?? '';
$lembaga_saya = $_SESSION['lembaga'] ?? '';
if(!in_array($role, ['yayasan','admin','superadmin','kepala','admin_pondok','admin_ra','admin_tk','admin_sd','admin_smp','admin_sma','admin_smk','admin_mi','admin_mts','admin_ma','admin_ula','admin_wustha','admin_ekstra'])){
  echo "<div class='bg-red-100 p-4 rounded'>❌ Khusus Yayasan & Admin Lembaga!</div>"; include 'footer.php'; exit;
}

// === PASTIKAN KOLOM ADA di tabel santri ===
$kolom=[]; $qk=$conn->query("SHOW COLUMNS FROM santri"); while($c=$qk->fetch_assoc()) $kolom[]=$c['Field'];
if(!in_array('lembaga',$kolom)) $conn->query("ALTER TABLE santri ADD lembaga VARCHAR(20) DEFAULT 'Belum Ditentukan'");
if(!in_array('kelas',$kolom)) $conn->query("ALTER TABLE santri ADD kelas VARCHAR(20) DEFAULT ''");

if (isset($_GET['terima'])) {
  $id = intval($_GET['terima']);
  $kelas = $_GET['kelas'] ?? 'Kelas 7A';
  $kelas_esc = $conn->real_escape_string($kelas);

  // 1. Ambil dulu data penempatannya, biar tahu santri_id & lembaga-nya
  $d = $conn->query("SELECT * FROM santri_lembaga WHERE id=$id")->fetch_assoc();
  if($d){
    $sid = intval($d['santri_id']);
    $lem_kode = $conn->real_escape_string($d['lembaga_kode']);

    // 2. Update penempatan ini jadi Diterima
    $conn->query("UPDATE santri_lembaga SET status='Diterima', kelas='$kelas_esc' WHERE id=$id");

    // 3. INI YANG KURANG TADI: pindahkan santri induk ke lembaga ini
    // Jadi langsung muncul di Data Santri lembaga tersebut
    $conn->query("UPDATE santri SET lembaga='$lem_kode', kelas='$kelas_esc', status='Aktif' WHERE id=$sid");

    // 4. (Opsional tapi penting) Tolak pengajuan di lembaga lain untuk santri yang sama,
    // biar tidak muncul 3x dan tidak diterima di 2 lembaga sekaligus.
    // Kalau mau santri bisa diterima di 2 lembaga, hapus 1 baris di bawah ini.
    $conn->query("UPDATE santri_lembaga SET status='Ditolak' WHERE santri_id=$sid AND id!=$id AND status='Menunggu'");

    echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ Santri ditempatkan di <b>$lem_kode - $kelas</b> dan sudah masuk ke Data Santri $lem_kode.</div>";
  }
}
if (isset($_GET['tolak'])) {
  $id = intval($_GET['tolak']);
  $conn->query("UPDATE santri_lembaga SET status='Ditolak' WHERE id=$id");
  echo "<div class='bg-red-100 p-3 rounded mb-3'>Santri ditolak di lembaga ini.</div>";
}

// === FILTER: Admin Lembaga cuma lihat lembaganya sendiri ===
$filter_lembaga = $_GET['lembaga'] ?? 'semua';
if(!$is_yayasan && $lembaga_saya != ''){
  $filter_lembaga = $lembaga_saya;
}
$where = "";
if($filter_lembaga != 'semua'){
  $lem_esc = $conn->real_escape_string($filter_lembaga);
  $where = "WHERE sl.lembaga_kode='$lem_esc'";
}

$q = $conn->query("SELECT sl.*, s.nis, s.nama, s.status_tinggal FROM santri_lembaga sl JOIN santri s ON s.id=sl.santri_id $where ORDER BY sl.id DESC");
?>
<h1 class="text-2xl font-bold">🏫 Penempatan Kelas <?= !$is_yayasan ? '— '.e($lembaga_saya) : '(Semua Lembaga)' ?></h1>
<p class="text-gray-500 text-sm">Admin Lembaga tempatkan kelas & jenjang. Yayasan hanya mendaftar, tidak menentukan kelas.</p>

<?php if($is_yayasan): ?>
<form method="GET" class="mt-3 flex gap-2">
  <select name="lembaga" class="border p-2 rounded text-sm" onchange="this.form.submit()">
    <option value="semua">🏫 Semua Lembaga</option>
    <?php $l2=$conn->query("SELECT kode,nama FROM lembaga"); while($l=$l2->fetch_assoc()): ?>
    <option value="<?= $l['kode'] ?>" <?= $filter_lembaga==$l['kode']?'selected':'' ?>><?= e($l['nama']) ?> (<?= $l['kode'] ?>)</option>
    <?php endwhile; ?>
  </select>
</form>
<?php else: ?>
<div class="mt-3 border p-2 rounded bg-emerald-100 font-bold text-sm inline-block">🏫 Hanya menampilkan pengajuan ke <?= e($lembaga_saya) ?></div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow mt-4 overflow-x-auto">
<table class="w-full text-sm">
<tr class="bg-emerald-800 text-white"><th class="p-3 text-left">NIS</th><th class="p-3 text-left">Nama</th><th class="p-3">Lembaga</th><th class="p-3">Kelas</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
<?php while($r = $q->fetch_assoc()): ?>
<tr class="border-b">
<td class="p-3"><?= e($r['nis']) ?></td>
<td class="p-3 font-bold"><?= e($r['nama']) ?><br><span class="text-xs font-normal text-gray-500"><?= e($r['status_tinggal']) ?></span></td>
<td class="p-3 text-center font-bold"><?= e($r['lembaga_kode']) ?></td>
<td class="p-3 text-center"><?= e($r['kelas'] ?: '-') ?></td>
<td class="p-3 text-center"><span class="px-2 py-1 rounded text-xs <?= $r['status']=='Diterima' ? 'bg-green-100 text-green-700' : ($r['status']=='Ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') ?>"><?= e($r['status']) ?></span></td>
<td class="p-3 text-center whitespace-nowrap">
<a href="?terima=<?= $r['id'] ?>&kelas=Kelas 7A<?= $is_yayasan ? '&lembaga='.$filter_lembaga : '' ?>" class="bg-emerald-600 text-white px-2 py-1 rounded text-xs">Terima 7A</a>
<a href="?terima=<?= $r['id'] ?>&kelas=Kelas 8A<?= $is_yayasan ? '&lembaga='.$filter_lembaga : '' ?>" class="bg-blue-600 text-white px-2 py-1 rounded text-xs">Terima 8A</a>
<a href="?tolak=<?= $r['id'] ?><?= $is_yayasan ? '&lembaga='.$filter_lembaga : '' ?>" class="bg-red-500 text-white px-2 py-1 rounded text-xs">Tolak</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
<?php include 'footer.php'; ?>