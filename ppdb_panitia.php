<?php include 'header.php';
include 'asatid_fungsi.php';
$username = $_SESSION['username'] ?? '';
// Cari ID asatid-nya dari username loginnya
$me = $conn->query("SELECT id, nama FROM asatid WHERE username='".$conn->real_escape_string($username)."'")->fetch_assoc();
if(!$me){
  echo "<div class='bg-red-100 p-4 rounded'>❌ Akun kamu belum terhubung ke Data Asatid. Minta Admin Lembaga isi username kamu di Data Asatid dulu.</div>"; include 'footer.php'; exit;
}
$aid = $me['id'];
// Cari PPDB yang dia jadi panitianya
$q = $conn->query("SELECT p.*, pp.peran FROM ppdb_panitia pp JOIN ppdb_periode p ON p.id=pp.periode_id WHERE pp.asatid_id=$aid ORDER BY p.created_at DESC");
?>
<h1 class="text-2xl font-bold">📝 PPDB Saya — Panitia</h1>
<p class="text-gray-500 text-sm">Halo <b><?= e($me['nama']) ?></b>, ini PPDB yang kamu jadi panitianya:</p>
<div class="grid md:grid-cols-2 gap-3 mt-4">
<?php while($p=$q->fetch_assoc()):
  $jml = $conn->query("SELECT COUNT(*) c FROM santri_lembaga WHERE lembaga_kode='".$p['lembaga']."'")->fetch_assoc()['c'] ?? 0;
  // List semua panitia di periode ini
  $pan=$conn->query("SELECT a.nama, pp.peran FROM ppdb_panitia pp JOIN asatid a ON a.id=pp.asatid_id WHERE pp.periode_id=".$p['id']);
  $pan_list=[]; while($pr=$pan->fetch_assoc()) $pan_list[]=$pr['peran'].': '.$pr['nama'];
?>
<div class="bg-white rounded-xl shadow p-4">
  <div class="flex justify-between"><b class="text-lg"><?= e($p['lembaga']) ?> — <?= e($p['tahun_ajaran']) ?></b><span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-bold">Saya: <?= e($p['peran']) ?></span></div>
  <div class="text-xs text-gray-500"><?= e($p['gelombang']) ?> • <?= $p['tgl_buka'] ?> s/d <?= $p['tgl_tutup'] ?> • Status: <?= e($p['status']) ?></div>
  <div class="grid grid-cols-2 gap-2 mt-3 text-center text-sm">
    <div class="bg-blue-50 rounded p-2"><div class="font-bold text-lg"><?= $p['kuota'] ?></div><div class="text-xs">Kuota</div></div>
    <div class="bg-emerald-50 rounded p-2"><div class="font-bold text-lg"><?= $jml ?></div><div class="text-xs">Pendaftar</div></div>
  </div>
  <div class="text-sm mt-3">💰 Biaya: <?= rupiah($p['biaya'] ?? 0) ?> | 📞 <?= e($p['kontak'] ?: '-') ?></div>
  <?php if(!empty($p['syarat'])): ?><div class="text-sm">📋 Syarat: <?= nl2br(e($p['syarat'])) ?></div><?php endif; ?>
  <div class="text-sm mt-2"><b>👥 Panitia:</b><br><?= implode('<br>', $pan_list) ?></div>
  <a href="pendaftaran.php" class="block text-center mt-3 bg-emerald-700 text-white py-2 rounded font-bold text-sm">✍️ Lihat / Input Pendaftar</a>
</div>
<?php endwhile; ?>
</div>
<?php if($q->num_rows==0): ?><div class="bg-white p-6 rounded-xl shadow text-center text-gray-500 mt-4">Kamu belum jadi panitia di PPDB manapun. Minta Admin Lembaga menambahkan kamu jadi panitia di Kelola PPDB.</div><?php endif; ?>
<?php include 'footer.php'; ?>