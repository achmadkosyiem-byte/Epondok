<?php include 'header.php';
$role = $_SESSION['role'] ?? $_SESSION['active_role'] ?? '';
$lembaga_login = $_SESSION['lembaga'] ?? $_SESSION['active_lembaga'] ?? '';
// FIX: kenali semua variasi role yayasan, jangan cuma 'yayasan' dan 'admin_pondok'
$is_yayasan = in_array($role, ['yayasan','ketua_yayasan','ketua','admin_pondok','ketua_mts']) && (strpos(strtolower($lembaga_login),'yayasan')!==false || $role=='yayasan' || $role=='ketua_yayasan' || $role=='admin_pondok');
// Lebih aman: kalau active_jabatan Ketua + lembaga Yayasan, itu yayasan
if(($_SESSION['active_jabatan'] ?? '')=='Ketua' && (($_SESSION['active_lembaga'] ?? '')=='Yayasan' || stripos($_SESSION['active_lembaga'] ?? '', 'yayasan')!==false)) $is_yayasan = true;
// Kalau role-nya yayasan murni, pasti yayasan
if($role=='yayasan') $is_yayasan = true;
?>

<h1 class="text-2xl font-bold">📊 Dashboard <?= $is_yayasan ? 'Ketua Yayasan' : $lembaga_login ?></h1>
<p class="text-gray-500">Pondok Pesantren KUN FAYAKUN</p>

<?php if($is_yayasan): ?>
<?php
$lembaga_list = ['MI'=>'MI','MTs'=>'MTs','MA'=>'MA','ULA'=>'ULA','WUSTHA'=>'WUSTHA','EKSTRA'=>'EKSTRA'];
$siswa = []; $q = $conn->query("SELECT lembaga_kode, COUNT(*) jml FROM santri_lembaga WHERE status='Diterima' GROUP BY lembaga_kode");
while($r=$q->fetch_assoc()) $siswa[$r['lembaga_kode']] = $r['jml'];
$guru = []; $cek_guru = $conn->query("SHOW TABLES LIKE 'guru'");
if($cek_guru->num_rows > 0){ $q2 = $conn->query("SELECT lembaga, COUNT(*) jml FROM guru WHERE status='Aktif' GROUP BY lembaga"); while($r=$q2->fetch_assoc()) $guru[$r['lembaga']] = $r['jml']; }
else { $q2 = $conn->query("SELECT lembaga, COUNT(*) jml FROM users WHERE role LIKE 'admin_%' GROUP BY lembaga"); while($r=$q2->fetch_assoc()) $guru[$r['lembaga']] = $r['jml']; }
$total_siswa = array_sum($siswa); $total_guru = array_sum($guru);
$total_mondok = $conn->query("SELECT COUNT(*) c FROM santri WHERE status_tinggal='Mondok'")->fetch_assoc()['c'];
$total_nglaju = $conn->query("SELECT COUNT(*) c FROM santri WHERE status_tinggal='Nglaju'")->fetch_assoc()['c'];
?>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-4">
  <div class="bg-emerald-700 text-white p-4 rounded-xl shadow"><div class="text-3xl font-bold"><?= $total_siswa ?></div><div class="text-sm">Total Santri</div></div>
  <div class="bg-blue-600 text-white p-4 rounded-xl shadow"><div class="text-3xl font-bold"><?= $total_guru ?></div><div class="text-sm">Total Guru / Admin</div></div>
  <div class="bg-amber-500 text-white p-4 rounded-xl shadow"><div class="text-3xl font-bold"><?= $total_mondok ?></div><div class="text-sm">Santri Mondok</div></div>
  <div class="bg-purple-600 text-white p-4 rounded-xl shadow"><div class="text-3xl font-bold"><?= $total_nglaju ?></div><div class="text-sm">Santri Nglaju</div></div>
</div>
<div class="bg-white rounded-xl shadow mt-4 overflow-x-auto">
<table class="w-full text-sm">
<tr class="bg-emerald-800 text-white"><th class="p-4 text-left">Lembaga</th><th class="p-4">👨‍🏫 Jumlah Guru</th><th class="p-4">👥 Jumlah Siswa</th><th class="p-4">📊 Rasio</th><th class="p-4">Aksi</th></tr>
<?php foreach($lembaga_list as $kode=>$nama):
  $jGuru = $guru[$kode] ?? 0; $jSiswa = $siswa[$kode] ?? 0;
  $rasio = $jGuru>0 ? "1 : ".round($jSiswa/$jGuru) : "-";
?>
<tr class="border-b hover:bg-gray-50"><td class="p-4 font-bold">📚 <?= $nama ?></td>
<td class="p-4 text-center"><span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-bold"><?= $jGuru ?> Guru</span></td>
<td class="p-4 text-center"><span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-bold"><?= $jSiswa ?> Siswa</span></td>
<td class="p-4 text-center"><?= $rasio ?></td>
<td class="p-4 text-center"><a href="santri.php?lembaga=<?= $kode ?>" class="bg-emerald-700 text-white px-3 py-1 rounded text-xs">Lihat Siswa →</a></td></tr>
<?php endforeach; ?>
<tr class="bg-gray-100 font-bold"><td class="p-4">TOTAL</td><td class="p-4 text-center"><?= $total_guru ?> Guru</td><td class="p-4 text-center"><?= $total_siswa ?> Siswa</td><td class="p-4 text-center">-</td><td class="p-4"></td></tr>
</table>
</div>
<?php else: ?>
<?php
$jml_santri_lembaga = $conn->query("SELECT COUNT(*) c FROM santri_lembaga WHERE lembaga_kode='$lembaga_login' AND status='Diterima'")->fetch_assoc()['c'];
$jml_mondok = $conn->query("SELECT COUNT(*) c FROM santri WHERE status_tinggal='Mondok'")->fetch_assoc()['c'];
?>
<div class="grid grid-cols-2 md:grid-cols-3 gap-3 mt-4">
  <div class="bg-emerald-700 text-white p-4 rounded-xl shadow"><div class="text-3xl font-bold"><?= $jml_santri_lembaga ?></div><div class="text-sm">Santri <?= $lembaga_login ?></div></div>
  <div class="bg-amber-500 text-white p-4 rounded-xl shadow"><div class="text-3xl font-bold"><?= $jml_mondok ?></div><div class="text-sm">Santri Mondok</div></div>
  <div class="bg-blue-600 text-white p-4 rounded-xl shadow"><div class="text-3xl font-bold">Selamat Datang</div><div class="text-sm">Admin <?= $lembaga_login ?></div></div>
</div>
<div class="bg-white p-4 rounded-xl shadow mt-4">
  <h2 class="font-bold">Menu Cepat <?= $lembaga_login ?></h2>
  <div class="flex gap-2 mt-2 flex-wrap">
    <a href="santri.php" class="bg-emerald-700 text-white px-4 py-2 rounded">👥 Data Santri</a>
    <a href="absensi.php" class="bg-blue-600 text-white px-4 py-2 rounded">✅ Absensi</a>
    <a href="keuangan.php" class="bg-amber-500 text-white px-4 py-2 rounded">💰 Keuangan</a>
  </div>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>