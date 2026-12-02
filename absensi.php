<?php include 'header.php';
$lembaga = $_GET['lembaga'] ?? 'MTs';
if($_SERVER['REQUEST_METHOD']=='POST'){
  foreach($_POST['hadir'] as $sl_id => $status){
    $conn->query("INSERT INTO absensi(santri_lembaga_id,lembaga_kode,tanggal,status) VALUES($sl_id,'$lembaga',CURDATE(),'$status') ON DUPLICATE KEY UPDATE status='$status'");
  }
  echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ Absensi $lembaga hari ini tersimpan!</div>";
}
$q=$conn->query("SELECT sl.*, s.nama, s.nis FROM santri_lembaga sl JOIN santri s ON s.id=sl.santri_id WHERE sl.lembaga_kode='$lembaga' AND sl.status='Diterima'");
?>
<h1 class="text-2xl font-bold">✅ Absensi - <?= e($lembaga) ?></h1>
<div class="flex gap-2 mt-3"><?php foreach(['MI','MTs','MA','ULA','WUSTHA','EKSTRA'] as $l) echo "<a href='?lembaga=$l' class='px-3 py-2 rounded ".($l==$lembaga?'bg-emerald-700 text-white':'bg-white')."'>$l</a>"; ?></div>
<form method="POST" class="bg-white p-4 rounded-xl shadow mt-3">
<table class="w-full text-sm"><tr class="bg-gray-100"><th class="p-2 text-left">Santri</th><th class="p-2">Kelas</th><th class="p-2">Status Hari Ini</th></tr>
<?php while($r=$q->fetch_assoc()): ?><tr class="border-b"><td class="p-2 font-bold"><?= e($r['nama']) ?><br><span class="text-xs text-gray-500"><?= e($r['nis']) ?></span></td><td class="p-2 text-center"><?= e($r['kelas']) ?></td><td class="p-2 text-center"><select name="hadir[<?= $r['id'] ?>]" class="border p-2 rounded"><option value="Hadir">Hadir</option><option value="Sakit">Sakit</option><option value="Izin">Izin</option><option value="Alpa">Alpa</option></select></td></tr><?php endwhile; ?></table>
<button class="bg-emerald-700 text-white p-3 rounded w-full mt-3 font-bold">SIMPAN ABSENSI HARI INI</button>
</form>
<?php include 'footer.php'; ?>