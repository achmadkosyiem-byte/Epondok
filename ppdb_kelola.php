<?php include 'header.php';
include 'asatid_fungsi.php';
$role = $_SESSION['role'] ?? '';
$lembaga_saya = $_SESSION['lembaga'] ?? '';
$is_yayasan = in_array($role, ['yayasan','superadmin','admin']);
$bisa_kelola = !$is_yayasan; // HANYA Admin Lembaga yang bisa kelola. Yayasan HANYA LIHAT.
if(!$is_yayasan && $lembaga_saya==''){
  echo "<div class='bg-red-100 p-4 rounded'>❌ Khusus Admin Lembaga & Yayasan!</div>"; include 'footer.php'; exit;
}
$conn->query("CREATE TABLE IF NOT EXISTS ppdb_periode (
  id INT AUTO_INCREMENT PRIMARY KEY,
  lembaga VARCHAR(20), tahun_ajaran VARCHAR(20), gelombang VARCHAR(20) DEFAULT 'Gelombang 1',
  tgl_buka DATE, tgl_tutup DATE, kuota INT DEFAULT 0,
  biaya INT DEFAULT 0, syarat TEXT, keterangan TEXT, kontak VARCHAR(50) DEFAULT '',
  status VARCHAR(20) DEFAULT 'Dibuka', dibuka_oleh VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS ppdb_panitia (
  id INT AUTO_INCREMENT PRIMARY KEY,
  periode_id INT, asatid_id INT, peran VARCHAR(30) DEFAULT 'Anggota',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$cek = $conn->query("SHOW COLUMNS FROM ppdb_periode"); $kol=[];
while($c=$cek->fetch_assoc()) $kol[]=$c['Field'];
if(!in_array('biaya',$kol)) $conn->query("ALTER TABLE ppdb_periode ADD biaya INT DEFAULT 0");
if(!in_array('syarat',$kol)) $conn->query("ALTER TABLE ppdb_periode ADD syarat TEXT");
if(!in_array('keterangan',$kol)) $conn->query("ALTER TABLE ppdb_periode ADD keterangan TEXT");
if(!in_array('kontak',$kol)) $conn->query("ALTER TABLE ppdb_periode ADD kontak VARCHAR(50) DEFAULT ''");

// === PROSES: Semua ditolak kalau Yayasan ===
if(isset($_POST['buka_ppdb']) || isset($_POST['edit_ppdb']) || isset($_GET['tutup']) || isset($_GET['buka_lagi']) || isset($_GET['hapus']) || isset($_GET['edit'])){
  if($is_yayasan){
    echo "<div class='bg-red-100 p-3 rounded mb-3 font-bold'>⛔ Yayasan HANYA BOLEH MELIHAT! Yang boleh Buka / Edit / Tutup / Hapus PPDB adalah Admin Lembaga-nya.</div>";
    // Bersihkan aksi supaya tidak jalan
    unset($_POST['buka_ppdb'], $_POST['edit_ppdb'], $_GET['tutup'], $_GET['buka_lagi'], $_GET['hapus'], $_GET['edit']);
  }
}
if(isset($_POST['buka_ppdb']) && $bisa_kelola){
  $lembaga = $lembaga_saya; // Admin Lembaga: lembaga terkunci, tidak bisa pilih lembaga lain
  $ta = $conn->real_escape_string($_POST['tahun_ajaran']); $gel = $conn->real_escape_string($_POST['gelombang']);
  $buka = $_POST['tgl_buka']; $tutup = $_POST['tgl_tutup']; $kuota = (int)$_POST['kuota'];
  $biaya = (int)($_POST['biaya'] ?? 0);
  $syarat = $conn->real_escape_string($_POST['syarat'] ?? '');
  $ket = $conn->real_escape_string($_POST['keterangan'] ?? '');
  $kontak = $conn->real_escape_string($_POST['kontak'] ?? '');
  $conn->query("INSERT INTO ppdb_periode(lembaga,tahun_ajaran,gelombang,tgl_buka,tgl_tutup,kuota,biaya,syarat,keterangan,kontak,status,dibuka_oleh) VALUES('$lembaga','$ta','$gel','$buka','$tutup',$kuota,$biaya,'$syarat','$ket','$kontak','Dibuka','".$conn->real_escape_string($_SESSION['username']??'')."')");
  $pid = $conn->insert_id;
  $gurus = $_POST['panitia_guru'] ?? []; $perans = $_POST['panitia_peran'] ?? []; $sudah = [];
  foreach($gurus as $i => $aid){ $aid=(int)$aid; if($aid<=0||in_array($aid,$sudah)) continue; $sudah[]=$aid; $peran=$conn->real_escape_string($perans[$i] ?? 'Anggota'); $conn->query("INSERT INTO ppdb_panitia(periode_id,asatid_id,peran) VALUES($pid,$aid,'$peran')"); }
  echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ PPDB <b>$lembaga - $ta - $gel</b> berhasil DIBUKA! Panitia: <b>".count($sudah)." orang</b></div>";
}
if(isset($_POST['edit_ppdb']) && $bisa_kelola){
  $pid = (int)$_POST['periode_id'];
  $cekP = $conn->query("SELECT lembaga FROM ppdb_periode WHERE id=$pid")->fetch_assoc();
  if(!$cekP){ echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Periode tidak ditemukan!</div>"; }
  elseif($cekP['lembaga']!=$lembaga_saya){ echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Bukan PPDB lembaga Anda!</div>"; }
  else {
    $ta = $conn->real_escape_string($_POST['tahun_ajaran']); $gel = $conn->real_escape_string($_POST['gelombang']);
    $buka = $_POST['tgl_buka']; $tutup = $_POST['tgl_tutup']; $kuota = (int)$_POST['kuota'];
    $biaya = (int)($_POST['biaya'] ?? 0);
    $syarat = $conn->real_escape_string($_POST['syarat'] ?? '');
    $ket = $conn->real_escape_string($_POST['keterangan'] ?? '');
    $kontak = $conn->real_escape_string($_POST['kontak'] ?? '');
    $conn->query("UPDATE ppdb_periode SET tahun_ajaran='$ta', gelombang='$gel', tgl_buka='$buka', tgl_tutup='$tutup', kuota=$kuota, biaya=$biaya, syarat='$syarat', keterangan='$ket', kontak='$kontak' WHERE id=$pid");
    $conn->query("DELETE FROM ppdb_panitia WHERE periode_id=$pid");
    $gurus = $_POST['panitia_guru'] ?? []; $perans = $_POST['panitia_peran'] ?? []; $sudah = [];
    foreach($gurus as $i => $aid){ $aid=(int)$aid; if($aid<=0||in_array($aid,$sudah)) continue; $sudah[]=$aid; $peran=$conn->real_escape_string($perans[$i] ?? 'Anggota'); $conn->query("INSERT INTO ppdb_panitia(periode_id,asatid_id,peran) VALUES($pid,$aid,'$peran')"); }
    echo "<div class='bg-blue-100 p-3 rounded mb-3'>✏️ PPDB berhasil DIEDIT! Panitia sekarang: <b>".count($sudah)." orang</b></div>";
  }
}
if(isset($_GET['tutup']) && $bisa_kelola){ $id=(int)$_GET['tutup']; $cek=$conn->query("SELECT lembaga FROM ppdb_periode WHERE id=$id")->fetch_assoc(); if($cek['lembaga']!=$lembaga_saya){ echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Bukan PPDB lembaga Anda!</div>"; } else { $conn->query("UPDATE ppdb_periode SET status='Ditutup' WHERE id=$id"); echo "<div class='bg-yellow-100 p-3 rounded mb-3'>🔒 PPDB ditutup.</div>"; } }
if(isset($_GET['buka_lagi']) && $bisa_kelola){ $id=(int)$_GET['buka_lagi']; $cek=$conn->query("SELECT lembaga FROM ppdb_periode WHERE id=$id")->fetch_assoc(); if($cek['lembaga']!=$lembaga_saya){ echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Bukan PPDB lembaga Anda!</div>"; } else { $conn->query("UPDATE ppdb_periode SET status='Dibuka' WHERE id=$id"); echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ PPDB dibuka lagi.</div>"; } }
if(isset($_GET['hapus']) && $bisa_kelola){ $id=(int)$_GET['hapus']; $cek=$conn->query("SELECT lembaga FROM ppdb_periode WHERE id=$id")->fetch_assoc(); if($cek['lembaga']!=$lembaga_saya){ echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Bukan PPDB lembaga Anda!</div>"; } else { $conn->query("DELETE FROM ppdb_periode WHERE id=$id"); $conn->query("DELETE FROM ppdb_panitia WHERE periode_id=$id"); echo "<div class='bg-yellow-100 p-3 rounded mb-3'>🗑️ Periode PPDB dihapus.</div>"; } }

// Mode EDIT - hanya Admin Lembaga
$edit_data = null; $edit_panitia = [];
if(isset($_GET['edit']) && $bisa_kelola){
  $eid = (int)$_GET['edit'];
  $edit_data = $conn->query("SELECT * FROM ppdb_periode WHERE id=$eid")->fetch_assoc();
  if($edit_data && $edit_data['lembaga']!=$lembaga_saya) $edit_data = null;
  if($edit_data){
    $qp = $conn->query("SELECT * FROM ppdb_panitia WHERE periode_id=$eid ORDER BY FIELD(peran,'Ketua','Sekretaris','Bendahara','Verifikator','Anggota')");
    while($r=$qp->fetch_assoc()) $edit_panitia[]=$r;
  }
}

$lem_filter = $is_yayasan ? ($_GET['lembaga'] ?? '') : $lembaga_saya;
$guru_list = [];
if($lem_filter!=''){
  $lem_e = $conn->real_escape_string($lem_filter);
  $q = $conn->query("SELECT DISTINCT a.id, a.nama FROM asatid a JOIN asatid_jabatan j ON j.asatid_id=a.id WHERE j.lembaga='$lem_e' AND a.status='Aktif' ORDER BY a.nama ASC");
  while($r=$q->fetch_assoc()) $guru_list[]=$r;
}
$periode_q = $is_yayasan ? $conn->query("SELECT * FROM ppdb_periode ORDER BY created_at DESC") : $conn->query("SELECT * FROM ppdb_periode WHERE lembaga='".$conn->real_escape_string($lembaga_saya)."' ORDER BY created_at DESC");
function opsi_guru($guru_list, $selected=0){
  $h='<option value="">— Pilih Guru —</option>';
  foreach($guru_list as $g) $h.='<option value="'.$g['id'].'"'.($g['id']==$selected?' selected':'').'>'.e($g['nama']).'</option>';
  return $h;
}
$opsi_guru_kosong = opsi_guru($guru_list, 0);
$is_edit = $edit_data ? true : false;
?>

<div class="flex justify-between items-center flex-wrap gap-2">
  <div>
    <h1 class="text-2xl font-bold">📝 Kelola PPDB <?= !$is_yayasan ? '— '.e($lembaga_saya) : '(Semua Lembaga)' ?></h1>
    <?php if($is_yayasan): ?>
      <p class="text-sm font-bold text-amber-700 bg-amber-100 inline-block px-2 py-1 rounded mt-1">👀 Mode Yayasan: HANYA MELIHAT — tidak bisa Buka / Edit / Tutup / Hapus</p>
    <?php else: ?>
      <p class="text-gray-500 text-sm">Admin Lembaga membuka PPDB lembaganya sendiri + menentukan panitianya.</p>
    <?php endif; ?>
  </div>
  <?php if($bisa_kelola): ?>
  <button onclick="bukaTambahPPDB()" class="bg-emerald-700 text-white px-5 py-3 rounded-xl font-bold shadow">➕ Buka PPDB Baru</button>
  <?php endif; ?>
</div>

<?php if($is_yayasan): ?>
<form method="GET" class="mt-3 flex gap-2">
  <select name="lembaga" onchange="this.form.submit()" class="border p-2 rounded text-sm">
    <option value="">— Filter Lembaga —</option>
    <?php $l=$conn->query("SELECT kode,nama FROM lembaga"); while($r=$l->fetch_assoc()): ?><option value="<?= $r['kode'] ?>" <?= $lem_filter==$r['kode']?'selected':'' ?>><?= $r['nama'] ?></option><?php endwhile; ?>
  </select>
</form>
<?php endif; ?>

<div class="grid md:grid-cols-2 gap-3 mt-4">
<?php while($p=$periode_q->fetch_assoc()):
  $pan=$conn->query("SELECT a.nama, pp.peran FROM ppdb_panitia pp JOIN asatid a ON a.id=pp.asatid_id WHERE pp.periode_id=".$p['id']." ORDER BY FIELD(pp.peran,'Ketua','Sekretaris','Bendahara','Verifikator','Anggota')");
  $pan_list=[]; while($pr=$pan->fetch_assoc()) $pan_list[]=$pr;
  $jml_daftar = $conn->query("SELECT COUNT(*) c FROM santri_lembaga WHERE lembaga_kode='".$p['lembaga']."'")->fetch_assoc()['c'] ?? 0;
  $sisa = max(0, $p['kuota'] - $jml_daftar);
?>
<div class="bg-white rounded-xl shadow overflow-hidden">
  <div class="p-4 pb-0 flex justify-between items-start">
    <div><div class="font-bold text-lg"><?= e($p['lembaga']) ?> — <?= e($p['tahun_ajaran']) ?></div><div class="text-xs text-gray-500"><?= e($p['gelombang']) ?> • <?= $p['tgl_buka'] ?> s/d <?= $p['tgl_tutup'] ?></div></div>
    <span class="<?= $p['status']=='Dibuka'?'bg-green-100 text-green-800':'bg-red-100 text-red-800' ?> px-3 py-1 rounded-full text-xs font-bold"><?= $p['status'] ?></span>
  </div>
  <div class="p-4 grid grid-cols-3 gap-2 text-center text-sm">
    <div class="bg-blue-50 rounded p-2"><div class="font-bold text-lg"><?= $p['kuota'] ?></div><div class="text-xs text-gray-500">Kuota</div></div>
    <div class="bg-emerald-50 rounded p-2"><div class="font-bold text-lg"><?= $jml_daftar ?></div><div class="text-xs text-gray-500">Pendaftar</div></div>
    <div class="bg-amber-50 rounded p-2"><div class="font-bold text-lg"><?= $sisa ?></div><div class="text-xs text-gray-500">Sisa Kuota</div></div>
  </div>
  <div class="px-4 text-sm space-y-1">
    <div>💰 <b>Biaya:</b> <?= rupiah($p['biaya'] ?? 0) ?> &nbsp;|&nbsp; 📞 <b>Kontak:</b> <?= e($p['kontak'] ?: '-') ?></div>
    <?php if(!empty($p['syarat'])): ?><div>📋 <b>Syarat:</b> <?= nl2br(e($p['syarat'])) ?></div><?php endif; ?>
    <?php if(!empty($p['keterangan'])): ?><div>📝 <b>Keterangan:</b> <?= nl2br(e($p['keterangan'])) ?></div><?php endif; ?>
    <div class="pt-1"><b>👥 Panitia (<?= count($pan_list) ?>):</b><br>
      <?php if(empty($pan_list)): ?><span class="text-red-500 text-xs">Belum ada panitia</span><?php else: foreach($pan_list as $pl): ?><span class="inline-block bg-gray-100 border px-2 py-0.5 rounded-full text-xs mr-1 mb-1"><b><?= e($pl['peran']) ?>:</b> <?= e($pl['nama']) ?></span><?php endforeach; endif; ?>
    </div>
  </div>
  <?php if($bisa_kelola): ?>
  <div class="p-3 bg-gray-50 flex gap-2">
    <a href="?edit=<?= $p['id'] ?>" class="flex-1 text-center bg-blue-600 text-white px-3 py-2 rounded text-xs font-bold">✏️ Edit</a>
    <?php if($p['status']=='Dibuka'): ?><a href="?tutup=<?= $p['id'] ?>" class="flex-1 text-center bg-amber-500 text-white px-3 py-2 rounded text-xs font-bold">🔒 Tutup</a><?php else: ?><a href="?buka_lagi=<?= $p['id'] ?>" class="flex-1 text-center bg-green-600 text-white px-3 py-2 rounded text-xs font-bold">🔓 Buka Lagi</a><?php endif; ?>
    <a href="?hapus=<?= $p['id'] ?>" onclick="return confirm('Hapus periode ini?')" class="flex-1 text-center bg-red-600 text-white px-3 py-2 rounded text-xs font-bold">🗑️ Hapus</a>
  </div>
  <?php else: ?>
  <div class="p-3 bg-gray-50 text-center text-xs text-gray-500 font-bold">👀 Yayasan hanya melihat — tidak bisa Edit / Tutup / Hapus</div>
  <?php endif; ?>
</div>
<?php endwhile; ?>
</div>
<?php if($periode_q->num_rows==0): ?><div class="bg-white p-6 rounded-xl shadow text-center text-gray-500 mt-4">Belum ada PPDB.<?php if($bisa_kelola): ?> Klik <b>➕ Buka PPDB Baru</b> di atas.<?php endif; ?></div><?php endif; ?>

<?php if($bisa_kelola): ?>
<!-- POPUP TAMBAH / EDIT - HANYA UNTUK ADMIN LEMBAGA -->
<div id="popupPPDB" class="<?= $is_edit ? '' : 'hidden' ?> fixed inset-0 bg-black/50 z-50 flex items-start md:items-center justify-center p-3 overflow-y-auto">
  <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl my-4">
    <div class="p-4 border-b flex justify-between items-center sticky top-0 bg-white rounded-t-2xl">
      <h2 class="font-bold text-lg"><?= $is_edit ? '✏️ Edit PPDB — '.e($edit_data['lembaga']).' — '.e($edit_data['tahun_ajaran']) : '➕ Buka PPDB Baru' ?></h2>
      <button onclick="tutupPopupPPDB()" class="bg-red-100 text-red-700 w-8 h-8 rounded-full font-bold">✕</button>
    </div>
    <form method="POST" class="p-4 space-y-3">
      <?php if($is_edit): ?><input type="hidden" name="edit_ppdb" value="1"><input type="hidden" name="periode_id" value="<?= $edit_data['id'] ?>"><?php else: ?><input type="hidden" name="buka_ppdb" value="1"><?php endif; ?>
      <div><label class="font-bold text-sm">🏫 Lembaga</label><input value="<?= e($is_edit ? $edit_data['lembaga'] : $lembaga_saya) ?> <?= $is_edit ? '(tidak bisa diganti)' : '(terkunci)' ?>" disabled class="border p-3 rounded w-full mt-1 bg-gray-100 font-bold"></div>
      <div class="grid grid-cols-2 gap-3">
        <div><label class="font-bold text-sm">📅 Tahun Ajaran</label><input name="tahun_ajaran" required value="<?= e($edit_data['tahun_ajaran'] ?? '2026/2027') ?>" class="border p-3 rounded w-full mt-1"></div>
        <div><label class="font-bold text-sm">🌊 Gelombang</label><select name="gelombang" class="border p-3 rounded w-full mt-1"><?php foreach(['Gelombang 1','Gelombang 2','Gelombang 3'] as $g): ?><option <?= ($edit_data['gelombang'] ?? '')==$g?'selected':'' ?>><?= $g ?></option><?php endforeach; ?></select></div>
        <div><label class="font-bold text-sm">👥 Kuota</label><input type="number" name="kuota" value="<?= $edit_data['kuota'] ?? 50 ?>" class="border p-3 rounded w-full mt-1"></div>
        <div><label class="font-bold text-sm">💰 Biaya Pendaftaran (Rp)</label><input type="number" name="biaya" value="<?= $edit_data['biaya'] ?? 0 ?>" class="border p-3 rounded w-full mt-1"></div>
        <div><label class="font-bold text-sm">📅 Tgl Buka</label><input type="date" name="tgl_buka" required value="<?= $edit_data['tgl_buka'] ?? date('Y-m-d') ?>" class="border p-3 rounded w-full mt-1"></div>
        <div><label class="font-bold text-sm">📅 Tgl Tutup</label><input type="date" name="tgl_tutup" required value="<?= $edit_data['tgl_tutup'] ?? '' ?>" class="border p-3 rounded w-full mt-1"></div>
      </div>
      <div><label class="font-bold text-sm">📞 Kontak Panitia (WA)</label><input name="kontak" value="<?= e($edit_data['kontak'] ?? '') ?>" placeholder="08..." class="border p-3 rounded w-full mt-1"></div>
      <div><label class="font-bold text-sm">📋 Syarat Pendaftaran</label><textarea name="syarat" rows="2" placeholder="Contoh: Fotokopi KK, Akte, Foto 3x4..." class="border p-3 rounded w-full mt-1"><?= e($edit_data['syarat'] ?? '') ?></textarea></div>
      <div><label class="font-bold text-sm">📝 Keterangan / Info Lain</label><textarea name="keterangan" rows="2" placeholder="Contoh: Tes seleksi tanggal... / Jalur beasiswa tersedia..." class="border p-3 rounded w-full mt-1"><?= e($edit_data['keterangan'] ?? '') ?></textarea></div>
      <div class="bg-blue-50 border border-blue-200 p-3 rounded-xl">
        <p class="font-bold">👥 Panitia PPDB — Pilih Peran, lalu Pilih Gurunya</p>
        <div id="listPanitia" class="space-y-2 mt-2">
          <?php if($is_edit && !empty($edit_panitia)): foreach($edit_panitia as $ep): ?>
          <div class="flex gap-2 panitia-row">
            <select name="panitia_peran[]" class="border p-2 rounded w-36 text-sm font-bold"><?php foreach(['Ketua','Sekretaris','Bendahara','Anggota','Verifikator'] as $pr): ?><option <?= $ep['peran']==$pr?'selected':'' ?>><?= $pr ?></option><?php endforeach; ?></select>
            <select name="panitia_guru[]" class="border p-2 rounded flex-1 text-sm"><?= opsi_guru($guru_list, $ep['asatid_id']) ?></select>
            <button type="button" onclick="this.parentElement.remove()" class="bg-red-100 text-red-700 px-2 rounded font-bold">✕</button>
          </div>
          <?php endforeach; else: ?>
          <div class="flex gap-2 panitia-row"><select name="panitia_peran[]" class="border p-2 rounded w-36 text-sm font-bold"><option>Ketua</option><option>Sekretaris</option><option>Bendahara</option><option>Anggota</option><option>Verifikator</option></select><select name="panitia_guru[]" class="border p-2 rounded flex-1 text-sm"><?= $opsi_guru_kosong ?></select><button type="button" onclick="this.parentElement.remove()" class="bg-red-100 text-red-700 px-2 rounded font-bold">✕</button></div>
          <div class="flex gap-2 panitia-row"><select name="panitia_peran[]" class="border p-2 rounded w-36 text-sm font-bold"><option>Ketua</option><option selected>Sekretaris</option><option>Bendahara</option><option>Anggota</option><option>Verifikator</option></select><select name="panitia_guru[]" class="border p-2 rounded flex-1 text-sm"><?= $opsi_guru_kosong ?></select><button type="button" onclick="this.parentElement.remove()" class="bg-red-100 text-red-700 px-2 rounded font-bold">✕</button></div>
          <?php endif; ?>
        </div>
        <?php if(empty($guru_list)): ?><p class="text-sm text-red-600 mt-2">⚠️ Belum ada guru aktif di lembaga ini. Tambahkan dulu di menu Data Asatid.</p><?php endif; ?>
        <button type="button" onclick="tambahPanitia()" class="mt-2 bg-white border border-blue-300 text-blue-700 px-3 py-2 rounded text-sm font-bold w-full">➕ Tambah Panitia Lagi</button>
      </div>
      <button class="w-full bg-emerald-700 text-white p-3 rounded-xl font-bold"><?= $is_edit ? '💾 SIMPAN PERUBAHAN' : '🚀 BUKA PPDB + SIMPAN PANITIA' ?></button>
      <button type="button" onclick="tutupPopupPPDB()" class="w-full bg-gray-100 p-3 rounded-xl font-bold">Batal</button>
    </form>
  </div>
</div>
<script>
const opsiGuruJS = `<?= str_replace(["\n","\r","`"], '', $opsi_guru_kosong) ?>`;
function tambahPanitia(){ const wrap=document.getElementById('listPanitia'); const div=document.createElement('div'); div.className='flex gap-2 panitia-row'; div.innerHTML=`<select name="panitia_peran[]" class="border p-2 rounded w-36 text-sm font-bold"><option>Ketua</option><option>Sekretaris</option><option>Bendahara</option><option selected>Anggota</option><option>Verifikator</option></select><select name="panitia_guru[]" class="border p-2 rounded flex-1 text-sm">`+opsiGuruJS+`</select><button type="button" onclick="this.parentElement.remove()" class="bg-red-100 text-red-700 px-2 rounded font-bold">✕</button>`; wrap.appendChild(div); }
function bukaTambahPPDB(){ if(window.location.search.includes('edit=')){ window.location.href='ppdb_kelola.php'; return; } document.getElementById('popupPPDB').classList.remove('hidden'); }
function tutupPopupPPDB(){ document.getElementById('popupPPDB').classList.add('hidden'); if(window.location.search.includes('edit=')){ window.history.replaceState({}, '', 'ppdb_kelola.php'); } }
document.getElementById('popupPPDB').addEventListener('click', function(e){ if(e.target===this) tutupPopupPPDB(); });
</script>
<?php endif; ?>
<?php include 'footer.php'; ?>