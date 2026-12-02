<?php include 'header.php';
include 'asatid_fungsi.php';
$role = $_SESSION['role'] ?? '';
$lembaga_saya = $_SESSION['lembaga'] ?? '';
if(!in_array($role, ['yayasan','admin','superadmin','kepala','admin_pondok','admin_ra','admin_tk','admin_sd','admin_smp','admin_sma','admin_smk','admin_mi','admin_mts','admin_ma','admin_ula','admin_wustha','admin_ekstra'])){
  echo "<div class='bg-red-100 p-4 rounded'>❌ Khusus Yayasan & Admin Lembaga!</div>"; include 'footer.php'; exit;
}
if(!is_dir('uploads/asatid')) mkdir('uploads/asatid', 0777, true);
$conn->query("CREATE TABLE IF NOT EXISTS asatid (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100), jenis_kelamin VARCHAR(20) DEFAULT 'Laki-laki', lembaga VARCHAR(20) DEFAULT 'Belum Ditentukan', jabatan VARCHAR(50) DEFAULT 'Guru', tugas VARCHAR(100) DEFAULT '', no_hp VARCHAR(20), alamat TEXT, username VARCHAR(50) DEFAULT '', password VARCHAR(100) DEFAULT '', foto VARCHAR(255) DEFAULT '', status_kepegawaian VARCHAR(20) DEFAULT 'Induk', status VARCHAR(20) DEFAULT 'Aktif', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$conn->query("CREATE TABLE IF NOT EXISTS asatid_jabatan (id INT AUTO_INCREMENT PRIMARY KEY, asatid_id INT, lembaga VARCHAR(20), jabatan VARCHAR(50), tugas VARCHAR(100) DEFAULT '', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$kolom=[]; $qk=$conn->query("SHOW COLUMNS FROM asatid"); while($c=$qk->fetch_assoc()) $kolom[]=$c['Field'];
if(!in_array('username',$kolom)) $conn->query("ALTER TABLE asatid ADD username VARCHAR(50) DEFAULT ''");
if(!in_array('password',$kolom)) $conn->query("ALTER TABLE asatid ADD password VARCHAR(100) DEFAULT ''");
if(!in_array('foto',$kolom)) $conn->query("ALTER TABLE asatid ADD foto VARCHAR(255) DEFAULT ''");
if(!in_array('status_kepegawaian',$kolom)) $conn->query("ALTER TABLE asatid ADD status_kepegawaian VARCHAR(20) DEFAULT 'Induk'");
$cekMig=$conn->query("SELECT COUNT(*) c FROM asatid_jabatan")->fetch_assoc()['c'];
if($cekMig==0){
  $lama=$conn->query("SELECT id, lembaga, jabatan, tugas FROM asatid");
  while($l=$lama->fetch_assoc()){
    if($l['jabatan']!='' && $l['lembaga']!='Belum Ditentukan'){
      $conn->query("INSERT INTO asatid_jabatan(asatid_id,lembaga,jabatan,tugas) VALUES(".$l['id'].",'".$l['lembaga']."','".$l['jabatan']."','".$l['tugas']."')");
    }
  }
}
include 'asatid_proses.php';

$filter_jabatan=$_GET['jabatan']??'semua'; $filter_lembaga=$_GET['lembaga']??'semua'; $filter_kepegawaian=$_GET['kepegawaian']??'semua';
if(!$is_yayasan && $lembaga_saya!='') $filter_lembaga = $lembaga_saya;
$list=$conn->query("SELECT * FROM asatid ORDER BY nama ASC");
if($is_yayasan){
  $hitung=[]; $q=$conn->query("SELECT jabatan, COUNT(*) jml FROM asatid_jabatan GROUP BY jabatan"); while($r=$q->fetch_assoc()) $hitung[$r['jabatan']]=$r['jml'];
  $total=$conn->query("SELECT COUNT(*) c FROM asatid")->fetch_assoc()['c'];
  $j_induk=$conn->query("SELECT COUNT(*) c FROM asatid WHERE status_kepegawaian='Induk'")->fetch_assoc()['c'];
  $j_non=$conn->query("SELECT COUNT(*) c FROM asatid WHERE status_kepegawaian='Non Induk'")->fetch_assoc()['c'];
} else {
  $lem = $conn->real_escape_string($lembaga_saya);
  $hitung=[]; $q=$conn->query("SELECT jabatan, COUNT(*) jml FROM asatid_jabatan WHERE lembaga='$lem' GROUP BY jabatan"); while($r=$q->fetch_assoc()) $hitung[$r['jabatan']]=$r['jml'];
  $total=$conn->query("SELECT COUNT(DISTINCT a.id) c FROM asatid a JOIN asatid_jabatan j ON j.asatid_id=a.id WHERE j.lembaga='$lem'")->fetch_assoc()['c'];
  $j_induk=$conn->query("SELECT COUNT(DISTINCT a.id) c FROM asatid a JOIN asatid_jabatan j ON j.asatid_id=a.id WHERE j.lembaga='$lem' AND a.status_kepegawaian='Induk'")->fetch_assoc()['c'];
  $j_non=$conn->query("SELECT COUNT(DISTINCT a.id) c FROM asatid a JOIN asatid_jabatan j ON j.asatid_id=a.id WHERE j.lembaga='$lem' AND a.status_kepegawaian='Non Induk'")->fetch_assoc()['c'];
}
?>

<div class="flex justify-between items-center flex-wrap gap-2">
  <h1 class="text-2xl font-bold">👨‍🏫 Asatid / Asatidah <?= !$is_yayasan ? '— '.e($lembaga_saya) : '(Semua Lembaga)' ?></h1>
  <button onclick="bukaTambah(); document.getElementById('popupAsatid').classList.remove('hidden')" class="bg-emerald-700 text-white px-5 py-3 rounded-xl font-bold shadow">➕ Tambah Guru</button>
</div>

<div class="bg-blue-50 border border-blue-200 p-3 rounded-xl mt-3 text-sm">
  <b>📋 Aturan:</b> 1 Guru bisa punya banyak jabatan. <b>Induk</b> = guru tetap / induk di pondok ini. <b>Non Induk</b> = guru bantu / guru dari luar / guru tidak tetap.
  <br><span class="text-red-700 font-bold text-xs">🔒 Kepala / Bendahara / Admin hanya boleh diatur oleh Yayasan.</span>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-2 mt-4">
  <div class="bg-emerald-700 text-white p-3 rounded-xl"><div class="text-2xl font-bold"><?= $total ?></div><div class="text-xs">Total Guru</div></div>
  <div class="bg-teal-600 text-white p-3 rounded-xl"><div class="text-2xl font-bold"><?= $j_induk ?></div><div class="text-xs">🏠 Guru Induk</div></div>
  <div class="bg-orange-500 text-white p-3 rounded-xl"><div class="text-2xl font-bold"><?= $j_non ?></div><div class="text-xs">🚶 Guru Non Induk</div></div>
  <div class="bg-blue-600 text-white p-3 rounded-xl"><div class="text-2xl font-bold"><?= $hitung['Kepala'] ?? 0 ?></div><div class="text-xs">👑 Jabatan Kepala</div></div>
</div>

<div class="flex gap-2 mt-3 flex-wrap">
  <form method="GET" class="flex gap-2 flex-wrap" id="formFilterAsatid">
    <select name="kepegawaian" class="border p-2 rounded text-sm" onchange="simpanScrollAsatid(); this.form.submit()"><option value="semua">👥 Semua Kepegawaian</option><option value="Induk" <?= $filter_kepegawaian=='Induk'?'selected':'' ?>>🏠 Induk</option><option value="Non Induk" <?= $filter_kepegawaian=='Non Induk'?'selected':'' ?>>🚶 Non Induk</option></select>
    <?php if($is_yayasan): ?>
    <select name="lembaga" class="border p-2 rounded text-sm" onchange="simpanScrollAsatid(); this.form.submit()"><option value="semua">🏫 Semua Lembaga</option><option value="Belum Ditentukan">❓ Belum Ditentukan</option><?php $l2=$conn->query("SELECT kode,nama FROM lembaga"); while($l=$l2->fetch_assoc()): ?><option value="<?= $l['kode'] ?>"><?= $l['nama'] ?></option><?php endwhile; ?></select>
    <?php else: ?>
    <input type="hidden" name="lembaga" value="<?= e($lembaga_saya) ?>"><div class="border p-2 rounded text-sm bg-gray-100 font-bold">🏫 <?= e($lembaga_saya) ?> (terkunci)</div>
    <?php endif; ?>
    <select name="jabatan" class="border p-2 rounded text-sm" onchange="simpanScrollAsatid(); this.form.submit()"><option value="semua">🎭 Semua Jabatan</option><option value="Kepala">👑 Kepala</option><option value="Admin">🖥️ Operator / Admin</option><option value="Bendahara">💰 Bendahara</option><option value="Guru">📚 Guru</option></select>
  </form>
</div>

<div class="bg-white rounded-xl shadow mt-3 overflow-x-auto">
<table class="w-full">
<tr class="bg-emerald-800 text-white text-sm"><th class="p-4 text-left">Guru / Asatid</th><?php if($is_yayasan): ?><th class="p-4 text-left bg-amber-600">🔑 Akun Login</th><?php endif; ?><th class="p-4 text-center">Aksi</th></tr>
<?php while($r=$list->fetch_assoc()):
  if($filter_kepegawaian!='semua' && ($r['status_kepegawaian']??'Induk')!=$filter_kepegawaian) continue;
  $jabatans = jabatanGuru($conn, $r['id']);
  if($filter_jabatan!='semua'){ $ada=false; foreach($jabatans as $j) if($j['jabatan']==$filter_jabatan) $ada=true; if(!$ada) continue; }
  if($filter_lembaga!='semua'){ $ada=false; foreach($jabatans as $j) if($j['lembaga']==$filter_lembaga) $ada=true; if(!$ada) continue; }
  if(!$is_yayasan && $lembaga_saya!=''){ $ada=false; foreach($jabatans as $j) if($j['lembaga']==$lembaga_saya) $ada=true; if(!$ada) continue; }
  $status_warna = ($r['status']=='Aktif') ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
  $kepeg = $r['status_kepegawaian'] ?? 'Induk';
  $kepeg_badge = $kepeg=='Induk' ? 'bg-teal-100 text-teal-800 border-teal-300' : 'bg-orange-100 text-orange-800 border-orange-300';
  $kepeg_icon = $kepeg=='Induk' ? '🏠' : '🚶';
  $foto = (!empty($r['foto']) && file_exists($r['foto'])) ? $r['foto'] : '';
  $is_dilindungi = false;
  foreach($jabatans as $jj){ if(jabatanDilindungi($jj['jabatan']) && ($is_yayasan || $jj['lembaga']==$lembaga_saya)) $is_dilindungi = true; }
?>
<tr id="asatid-<?= $r['id'] ?>" class="border-b hover:bg-gray-50 scroll-mt-24">
  <td class="p-4">
    <div class="flex gap-3">
      <?php if($foto): ?>
        <img src="<?= e($foto) ?>" class="w-16 h-16 rounded-full object-cover border-2 border-emerald-200 shrink-0" alt="Foto <?= e($r['nama']) ?>">
      <?php else: ?>
        <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center text-3xl shrink-0 border-2 border-emerald-200"><?= $r['jenis_kelamin']=='Perempuan'?'🧕':'👳' ?></div>
      <?php endif; ?>
      <div class="flex-1">
        <div class="text-xl font-bold leading-tight"><?= e($r['nama']) ?> <span class="<?= $status_warna ?> px-2 py-0.5 rounded-full text-xs"><?= e($r['status']) ?></span><?php if(!$is_yayasan && $is_dilindungi): ?> <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs font-bold">🔒 Hanya Yayasan</span><?php endif; ?></div>
        <div class="text-xs text-gray-500 mt-1 flex flex-wrap gap-1 items-center">
          <span class="<?= $kepeg_badge ?> border px-2 py-0.5 rounded-full font-bold"><?= $kepeg_icon ?> <?= e($kepeg) ?></span>
          <span><?= $r['jenis_kelamin']=='Perempuan'?'Perempuan':'Laki-laki' ?> • 📱 <?= e($r['no_hp']?:'-') ?> • 📍 <?= e($r['alamat']?:'-') ?></span>
        </div>
        <div class="mt-2 flex flex-wrap gap-1">
          <?php foreach($jabatans as $j):
            if(!$is_yayasan && $j['lembaga']!=$lembaga_saya) continue;
            $badge = $j['jabatan']=='Kepala' ? 'bg-blue-100 text-blue-800 border-blue-300' : ($j['jabatan']=='Bendahara' ? 'bg-purple-100 text-purple-800 border-purple-300' : ($j['jabatan']=='Admin' ? 'bg-amber-100 text-amber-800 border-amber-300' : 'bg-emerald-100 text-emerald-800 border-emerald-300'));
            $icon = $j['jabatan']=='Kepala' ? '👑' : ($j['jabatan']=='Bendahara' ? '💰' : ($j['jabatan']=='Admin' ? '🖥️' : '📚'));
            $j_dilindungi = jabatanDilindungi($j['jabatan']);
          ?>
          <span class="<?= $badge ?> border px-2 py-1 rounded-full text-xs font-bold inline-flex items-center gap-1">
            <?= $icon ?> <?= e($j['jabatan']) ?> • <?= e($j['lembaga']) ?><?= $j['tugas']?' - '.e($j['tugas']):'' ?>
            <?php if($is_yayasan || !$j_dilindungi): ?>
            <a href="?hapus_jabatan=<?= $j['id'] ?>#asatid-<?= $r['id'] ?>" onclick="if(!confirm('Hapus jabatan <?= e($j['jabatan']) ?> di <?= e($j['lembaga']) ?>?')) return false; simpanScrollAsatid(<?= $r['id'] ?>); return true;" class="text-red-600 font-bold ml-1">✕</a>
            <?php else: ?>
            <span class="text-red-500 ml-1" title="Hanya Yayasan">🔒</span>
            <?php endif; ?>
          </span>
          <?php endforeach; ?>
        </div>
        <?php if($is_yayasan || !$is_dilindungi): ?>
        <button onclick="simpanScrollAsatid(<?= $r['id'] ?>); bukaTambahJabatan(<?= $r['id'] ?>,'<?= addslashes($r['nama']) ?>')" class="mt-2 bg-emerald-100 text-emerald-800 px-3 py-1.5 rounded-full text-xs font-bold">➕ Tambah Jabatan</button>
        <?php else: ?>
        <span class="mt-2 inline-block bg-gray-100 text-gray-500 px-3 py-1.5 rounded-full text-xs font-bold">🔒 Jabatan dikunci — hanya Yayasan</span>
        <?php endif; ?>
      </div>
    </div>
  </td>
  <?php if($is_yayasan): ?>
  <td class="p-4 bg-amber-50 align-top">
    <div class="text-xs font-bold">Username:</div><div class="font-mono text-base font-bold"><?= e($r['username'] ?? '-') ?></div>
    <div class="text-xs font-bold mt-1">Password:</div><div class="font-mono text-base font-bold"><?= e($r['password'] ?? '-') ?></div>
  </td>
  <?php endif; ?>
  <td class="p-4 text-center whitespace-nowrap align-top">
    <?php if($is_yayasan || !$is_dilindungi): ?>
    <button onclick="simpanScrollAsatid(<?= $r['id'] ?>); bukaEdit(<?= $r['id'] ?>,'<?= addslashes($r['nama']) ?>','<?= addslashes($r['jenis_kelamin']) ?>','<?= addslashes($r['tugas']) ?>','<?= addslashes($r['no_hp']) ?>','<?= addslashes($r['alamat']) ?>','<?= addslashes($r['status']) ?>','<?= addslashes($r['username'] ?? '') ?>','<?= addslashes($r['password'] ?? '') ?>','<?= addslashes($r['foto'] ?? '') ?>','<?= addslashes($kepeg) ?>')" class="bg-blue-600 text-white px-3 py-2 rounded text-xs">✏️ Edit</button><br>
    <a href="?hapus=<?= $r['id'] ?>" onclick="if(!confirm('Yakin hapus <?= e($r['nama']) ?> + semua jabatannya?')) return false; simpanScrollAsatid(<?= $r['id'] ?>); return true;" class="inline-block mt-1 bg-red-600 text-white px-3 py-2 rounded text-xs">🗑️ Hapus</a>
    <?php else: ?>
    <span class="inline-block bg-gray-100 text-gray-500 px-3 py-2 rounded text-xs font-bold">🔒 Hanya<br>Yayasan</span>
    <?php endif; ?>
    <?php if($is_yayasan): ?><br><a href="?reset=<?= $r['id'] ?>" onclick="if(!confirm('Reset password <?= e($r['nama']) ?> jadi 123456?')) return false; simpanScrollAsatid(<?= $r['id'] ?>); return true;" class="inline-block mt-1 bg-amber-500 text-white px-3 py-2 rounded text-xs">🔑 Reset</a><?php endif; ?>
  </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<script>
// ===== ANTI-LONCAT KE ATAS - ASATID =====
// Simpan posisi scroll + id guru sebelum pindah / reload, lalu balikin lagi habis reload
function simpanScrollAsatid(asatidId){
  try{
    sessionStorage.setItem('asatid_scroll', String(window.scrollY || 0));
    if(asatidId) sessionStorage.setItem('asatid_target', 'asatid-' + asatidId);
    else sessionStorage.removeItem('asatid_target');
  }catch(e){}
}
// Tangkap semua link hapus/reset di halaman ini, walau onclick-nya gagal
document.addEventListener('click', function(e){
  var a = e.target.closest('a[href*="hapus_jabatan="], a[href*="hapus="], a[href*="reset="]');
  if(a){
    var tr = e.target.closest('tr[id^="asatid-"]');
    if(tr) simpanScrollAsatid(tr.id.replace('asatid-',''));
    else simpanScrollAsatid();
  }
});
// Habis reload, balikin scroll ke posisi / orang yang sama
(function(){
  try{
    // 1. Kalau ada #asatid-XX di URL, utamakan itu
    if(window.location.hash && window.location.hash.indexOf('asatid-')===0){
      var el = document.querySelector(window.location.hash);
      if(el){ setTimeout(function(){ el.scrollIntoView({behavior:'instant', block:'start'}); }, 50); return; }
    }
    // 2. Kalau ada target guru yang disimpan, scroll ke guru itu
    var target = sessionStorage.getItem('asatid_target');
    if(target){
      var el2 = document.getElementById(target);
      if(el2){ setTimeout(function(){ el2.scrollIntoView({behavior:'instant', block:'start'}); }, 50); sessionStorage.removeItem('asatid_target'); sessionStorage.removeItem('asatid_scroll'); return; }
      // Kalau guru itu sudah terhapus, pakai posisi scroll lama saja
    }
    // 3. Kalau tidak ada target, pakai posisi scroll lama
    var y = sessionStorage.getItem('asatid_scroll');
    if(y !== null){
      var pos = parseInt(y, 10) || 0;
      if(pos > 0){ setTimeout(function(){ window.scrollTo(0, pos); }, 50); }
      sessionStorage.removeItem('asatid_scroll');
    }
  }catch(e){}
})();
</script>

<?php include 'asatid_popup.php'; ?>
<?php include 'footer.php'; ?>