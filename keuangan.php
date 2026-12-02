<?php include 'header.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $sid=$_POST['santri_id']; $jns=$_POST['jenis']; $nom=$_POST['nominal']; $ket=$_POST['keterangan'];
  $conn->query("INSERT INTO keuangan(santri_id,jenis,nominal,keterangan,tanggal) VALUES($sid,'$jns',$nom,'$ket',NOW())");
  echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ Pembayaran tersimpan!</div>";
}
$santri=$conn->query("SELECT * FROM santri ORDER BY nama");
$bayar=$conn->query("SELECT k.*, s.nama, s.nis FROM keuangan k JOIN santri s ON s.id=k.santri_id ORDER BY k.id DESC LIMIT 50");
?>
<h1 class="text-2xl font-bold">💰 Keuangan - KUN FAYAKUN</h1>
<form method="POST" class="bg-white p-4 rounded-xl shadow mt-3 grid md:grid-cols-4 gap-2">
<select name="santri_id" required class="border p-3 rounded"><option value="">Pilih Santri...</option><?php while($s=$santri->fetch_assoc()) echo "<option value='{$s['id']}'>{$s['nis']} - {$s['nama']}</option>"; ?></select>
<select name="jenis" class="border p-3 rounded"><option>SPP MI</option><option>SPP MTs</option><option>SPP MA</option><option>Syahriyah Pondok</option><option>Daftar Ulang</option><option>Uang Gedung</option><option>Lainnya</option></select>
<input name="nominal" type="number" required placeholder="Nominal Rp" class="border p-3 rounded">
<input name="keterangan" placeholder="Keterangan (cth: Juli 2026)" class="border p-3 rounded">
<button class="bg-emerald-700 text-white p-3 rounded md:col-span-4 font-bold">SIMPAN PEMBAYARAN</button>
</form>
<div class="bg-white rounded-xl shadow mt-3 overflow-x-auto"><table class="w-full text-sm"><tr class="bg-emerald-800 text-white"><th class="p-3 text-left">Tanggal</th><th class="p-3 text-left">Santri</th><th class="p-3">Jenis</th><th class="p-3">Nominal</th><th class="p-3">Keterangan</th></tr>
<?php while($r=$bayar->fetch_assoc()): ?><tr class="border-b"><td class="p-3"><?= e($r['tanggal']) ?></td><td class="p-3"><?= e($r['nama']) ?> (<?= e($r['nis']) ?>)</td><td class="p-3 text-center"><?= e($r['jenis']) ?></td><td class="p-3 text-right">Rp <?= number_format($r['nominal']) ?></td><td class="p-3"><?= e($r['keterangan']) ?></td></tr><?php endwhile; ?></table></div>
<?php include 'footer.php'; ?>