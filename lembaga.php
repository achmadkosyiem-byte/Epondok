<?php
// DATA LEMBAGA - V5 PERBAIKAN SYNC PENGURUS
// Perbaikan: Jabatan Guru TIDAK lagi dihapus saat seseorang ditugaskan jadi Kepala/Bendahara/Admin.
// Jabatan dilindungi hanya diganti di lembaga itu saja, tidak menghapus jabatan lain.
// FILE FULL - TIMPA SAJA
include 'config/koneksi.php';
mysqli_report(MYSQLI_REPORT_OFF);
if(session_status()==PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$role_user = strtolower(trim($_SESSION['role'] ?? $_SESSION['level'] ?? $_SESSION['jabatan'] ?? ''));
$pesan=''; $error='';

// ===== 1. AUTO-MIGRATE DATABASE =====
function kolom_ada($conn, $tabel, $kolom){
  $q = @$conn->query("SHOW COLUMNS FROM `$tabel` LIKE '$kolom'");
  return $q && $q->num_rows>0;
}
function tabel_ada($conn, $tabel){
  $q = @$conn->query("SHOW TABLES LIKE '$tabel'");
  return $q && $q->num_rows>0;
}
function auto_migrate_database($conn){
  if(tabel_ada($conn,'lembaga')){
    if(!kolom_ada($conn,'lembaga','kode')) @$conn->query("ALTER TABLE lembaga ADD COLUMN kode VARCHAR(20) NULL");
    if(!kolom_ada($conn,'lembaga','ppdb_aktif')) @$conn->query("ALTER TABLE lembaga ADD COLUMN ppdb_aktif TINYINT(1) NOT NULL DEFAULT 1");
    if(!kolom_ada($conn,'lembaga','status')) @$conn->query("ALTER TABLE lembaga ADD COLUMN status VARCHAR(20) DEFAULT 'Aktif'");
    if(!kolom_ada($conn,'lembaga','kepala')) @$conn->query("ALTER TABLE lembaga ADD COLUMN kepala VARCHAR(100) NULL");
    if(!kolom_ada($conn,'lembaga','bendahara')) @$conn->query("ALTER TABLE lembaga ADD COLUMN bendahara VARCHAR(100) NULL");
    if(!kolom_ada($conn,'lembaga','admin_lembaga')) @$conn->query("ALTER TABLE lembaga ADD COLUMN admin_lembaga VARCHAR(100) NULL");
    if(!kolom_ada($conn,'lembaga','nama')) @$conn->query("ALTER TABLE lembaga ADD COLUMN nama VARCHAR(150) NULL");
    if(!kolom_ada($conn,'lembaga','jenjang')) @$conn->query("ALTER TABLE lembaga ADD COLUMN jenjang VARCHAR(20) NULL");
  }
  if(!tabel_ada($conn,'asatid_jabatan')){
    @$conn->query("CREATE TABLE IF NOT EXISTS asatid_jabatan (id INT AUTO_INCREMENT PRIMARY KEY, asatid_id INT NOT NULL, lembaga VARCHAR(100) NULL, jabatan VARCHAR(50) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
  } else {
    if(!kolom_ada($conn,'asatid_jabatan','asatid_id')) @$conn->query("ALTER TABLE asatid_jabatan ADD COLUMN asatid_id INT NOT NULL DEFAULT 0");
    if(!kolom_ada($conn,'asatid_jabatan','lembaga')) @$conn->query("ALTER TABLE asatid_jabatan ADD COLUMN lembaga VARCHAR(100) NULL");
    if(!kolom_ada($conn,'asatid_jabatan','jabatan')) @$conn->query("ALTER TABLE asatid_jabatan ADD COLUMN jabatan VARCHAR(50) NULL");
  }
  if(tabel_ada($conn,'santri_lembaga') && !kolom_ada($conn,'santri_lembaga','lembaga_kode')) @$conn->query("ALTER TABLE santri_lembaga ADD COLUMN lembaga_kode VARCHAR(20) NULL");
  if(tabel_ada($conn,'ppdb_pendaftar') && !kolom_ada($conn,'ppdb_pendaftar','lembaga')) @$conn->query("ALTER TABLE ppdb_pendaftar ADD COLUMN lembaga VARCHAR(200) NULL");
  if(tabel_ada($conn,'users') && !kolom_ada($conn,'users','lembaga')) @$conn->query("ALTER TABLE users ADD COLUMN lembaga VARCHAR(100) NULL");
}
auto_migrate_database($conn);

// ===== 2. FUNGSI SYNC =====
function cari_asatid_id($conn, $tbl_guru, $col_nama_guru, $nama){
  $nama = trim((string)$nama);
  if($nama=='') return 0;
  $nama_esc = $conn->real_escape_string($nama);
  // Cari di SEMUA tabel yang mungkin: asatid dulu, lalu guru
  foreach(['asatid','guru'] as $tbl){
    if(!tabel_ada($conn,$tbl)) continue;
    $cols=@$conn->query("SHOW COLUMNS FROM $tbl");
    $col_list=[]; if($cols){ while($c=$cols->fetch_assoc()){ $col_list[]=$c['Field']; } }
    foreach(['nama','nama_guru','nama_lengkap'] as $cn){
      if(in_array($cn,$col_list)){
        $q = @$conn->query("SELECT id FROM `$tbl` WHERE `$cn`='$nama_esc' LIMIT 1");
        if($q && $q->num_rows>0) return (int)$q->fetch_assoc()['id'];
      }
    }
  }
  if($tbl_guru!='' && $col_nama_guru!=''){
    $q = @$conn->query("SELECT * FROM `$tbl_guru` WHERE `$col_nama_guru`='$nama_esc' LIMIT 1");
    if($q && $q->num_rows>0){
      $row = $q->fetch_assoc();
      foreach(['id','id_asatid','id_guru','asatid_id'] as $c){ if(isset($row[$c])) return (int)$row[$c]; }
    }
  }
  return 0;
}
function semua_key_lembaga($kode, $jenjang, $nama){
  return array_unique(array_filter([trim((string)$kode), trim((string)$jenjang), trim((string)$nama)]));
}
function update_semua_tabel_lembaga($conn, $old_kode, $old_jenjang, $old_nama, $new_kode, $new_jenjang, $new_nama){
  $daftar = [];
  if(trim($old_kode)!=='' && trim($new_kode)!=='' && $old_kode!==$new_kode) $daftar[] = ['santri_lembaga','lembaga_kode',$old_kode,$new_kode];
  if(trim($old_kode)!=='' && trim($new_kode)!=='' && $old_kode!==$new_kode) $daftar[] = ['asatid_jabatan','lembaga',$old_kode,$new_kode];
  if(trim($old_jenjang)!=='' && trim($new_jenjang)!=='' && $old_jenjang!==$new_jenjang) $daftar[] = ['asatid_jabatan','lembaga',$old_jenjang,$new_jenjang];
  if(trim($old_kode)!=='' && trim($new_kode)!=='' && $old_kode!==$new_kode) $daftar[] = ['users','lembaga',$old_kode,$new_kode];
  if(trim($old_jenjang)!=='' && trim($new_jenjang)!=='' && $old_jenjang!==$new_jenjang) $daftar[] = ['users','lembaga',$old_jenjang,$new_jenjang];
  if(trim($old_kode)!=='' && trim($new_kode)!=='' && $old_kode!==$new_kode){ $daftar[] = ['guru','lembaga',$old_kode,$new_kode]; $daftar[] = ['asatid','lembaga',$old_kode,$new_kode]; }
  if(trim($old_jenjang)!=='' && trim($new_jenjang)!=='' && $old_jenjang!==$new_jenjang){ $daftar[] = ['guru','lembaga',$old_jenjang,$new_jenjang]; $daftar[] = ['asatid','lembaga',$old_jenjang,$new_jenjang]; }
  if(trim($old_nama)!=='' && trim($new_nama)!=='' && $old_nama!==$new_nama) $daftar[] = ['ppdb_pendaftar','lembaga',$old_nama,$new_nama];
  foreach($daftar as $d){
    list($tabel,$kolom,$lama,$baru) = $d;
    if(!tabel_ada($conn,$tabel)) continue;
    if(!kolom_ada($conn,$tabel,$kolom)) continue;
    $lama_esc = $conn->real_escape_string($lama);
    $baru_esc = $conn->real_escape_string($baru);
    @$conn->query("UPDATE `$tabel` SET `$kolom`='$baru_esc' WHERE `$kolom`='$lama_esc'");
  }
  if(trim($old_nama)!=='' && trim($new_nama)!=='' && $old_nama!==$new_nama && tabel_ada($conn,'ppdb_pendaftar') && kolom_ada($conn,'ppdb_pendaftar','lembaga')){
    $old_esc = $conn->real_escape_string($old_nama);
    $new_esc = $conn->real_escape_string($new_nama);
    @$conn->query("UPDATE ppdb_pendaftar SET lembaga = REPLACE(lembaga, '$old_esc', '$new_esc') WHERE lembaga LIKE '%$old_esc%'");
  }
  if(trim($old_kode)!=='' && trim($new_kode)!=='' && $old_kode!==$new_kode && tabel_ada($conn,'ppdb_pendaftar') && kolom_ada($conn,'ppdb_pendaftar','lembaga')){
    $old_esc = $conn->real_escape_string($old_kode);
    $new_esc = $conn->real_escape_string($new_kode);
    @$conn->query("UPDATE ppdb_pendaftar SET lembaga = REPLACE(lembaga, '$old_esc', '$new_esc') WHERE lembaga LIKE '%$old_esc%'");
  }
}
function hapus_jabatan_lembaga($conn, $asatid_id, $keys, $jabatan){
  if($asatid_id<=0 || empty($keys)) return;
  $in = []; foreach($keys as $k){ $in[] = "'".$conn->real_escape_string($k)."'"; }
  @$conn->query("DELETE FROM asatid_jabatan WHERE asatid_id=$asatid_id AND jabatan='".$conn->real_escape_string($jabatan)."' AND lembaga IN (".implode(',',$in).")");
}
function tambah_jabatan_lembaga($conn, $tbl_guru, $col_nama_guru, $nama, $lembaga_key, $jabatan){
  $nama = trim((string)$nama);
  if($nama=='') return;
  $asatid_id = cari_asatid_id($conn, $tbl_guru, $col_nama_guru, $nama);
  if($asatid_id<=0) return;
  $lem_esc = $conn->real_escape_string($lembaga_key);
  $jab_esc = $conn->real_escape_string($jabatan);
  $cek = @$conn->query("SELECT id FROM asatid_jabatan WHERE asatid_id=$asatid_id AND jabatan='$jab_esc' AND lembaga='$lem_esc' LIMIT 1");
  if($cek && $cek->num_rows>0) return;
  @$conn->query("INSERT INTO asatid_jabatan (asatid_id, lembaga, jabatan) VALUES ($asatid_id, '$lem_esc', '$jab_esc')");
}
// ===== PERBAIKAN UTAMA SYNC: Jangan hapus Guru / jabatan lain =====
function sync_pengurus_ke_asatid($conn, $tbl_guru, $col_nama_guru, $kode_baru, $jenjang_baru, $nama_baru, $old, $new, $old_keys){
  $lembaga_key_baru = trim($kode_baru)!='' ? trim($kode_baru) : trim($jenjang_baru);
  if($lembaga_key_baru=='') $lembaga_key_baru = trim($nama_baru);
  $new_keys = semua_key_lembaga($kode_baru, $jenjang_baru, $nama_baru);
  $all_keys = array_unique(array_merge($old_keys, $new_keys));
  $map = ['kepala'=>'Kepala', 'bendahara'=>'Bendahara', 'admin_lembaga'=>'Admin'];
  foreach($map as $field=>$jabatan){
    $nama_lama = trim($old[$field] ?? '');
    $nama_baru = trim($new[$field] ?? '');
    // Kalau orangnya sama, cuma pindahkan jabatan dilindungi itu ke kode baru, JANGAN hapus jabatan lain (Guru tetap ada)
    if($nama_lama!=='' && $nama_lama===$nama_baru){
      $id_sama = cari_asatid_id($conn, $tbl_guru, $col_nama_guru, $nama_lama);
      if($id_sama>0){
        hapus_jabatan_lembaga($conn, $id_sama, $old_keys, $jabatan);
        tambah_jabatan_lembaga($conn, $tbl_guru, $col_nama_guru, $nama_lama, $lembaga_key_baru, $jabatan);
      }
      continue;
    }
    if($nama_lama===$nama_baru) continue;
    // Orang lama diganti: hapus HANYA jabatan dilindungi itu di lembaga ini, Guru-nya tetap aman
    if($nama_lama!==''){
      $id_lama = cari_asatid_id($conn, $tbl_guru, $col_nama_guru, $nama_lama);
      hapus_jabatan_lembaga($conn, $id_lama, $all_keys, $jabatan);
    }
    // Orang baru: tambah jabatan dilindungi, TANPA menghapus Guru / jabatan lain miliknya
    // (BARIS DELETE "jabatan != ..." YANG DULU MENGHAPUS GURU SUDAH DIHAPUS DI SINI)
    if($nama_baru!==''){
      tambah_jabatan_lembaga($conn, $tbl_guru, $col_nama_guru, $nama_baru, $lembaga_key_baru, $jabatan);
    }
  }
}

if(isset($_GET['toggle_ppdb'])){
  $id=(int)$_GET['toggle_ppdb'];
  @$conn->query("UPDATE lembaga SET ppdb_aktif = 1 - ppdb_aktif WHERE id=$id");
  header("Location: lembaga.php"); exit;
}
if(isset($_GET['toggle_status'])){
  $id=(int)$_GET['toggle_status'];
  $r=@$conn->query("SELECT status FROM lembaga WHERE id=$id");
  if($r && $row=$r->fetch_assoc()){
    $baru=($row['status']=='Aktif')?'Nonaktif':'Aktif';
    @$conn->query("UPDATE lembaga SET status='$baru' WHERE id=$id");
  }
  header("Location: lembaga.php"); exit;
}
if(isset($_GET['hapus'])){
  $id=(int)$_GET['hapus'];
  $r_del = @$conn->query("SELECT * FROM lembaga WHERE id=$id");
  if($r_del && $row_del=$r_del->fetch_assoc()){
    $keys_del = semua_key_lembaga($row_del['kode']??'', $row_del['jenjang']??'', $row_del['nama']??'');
    $in_del = []; foreach($keys_del as $k){ $in_del[] = "'".$conn->real_escape_string($k)."'"; }
    if(!empty($in_del)) @$conn->query("DELETE FROM asatid_jabatan WHERE lembaga IN (".implode(',',$in_del).")");
  }
  @$conn->query("DELETE FROM lembaga WHERE id=$id");
  header("Location: lembaga.php"); exit;
}
$guru_list=[]; $tbl_guru=''; $col_nama_guru='';
foreach(['guru','asatid','asatidz','ustadz','data_guru','tb_guru','pengajar','ustadzah'] as $tbl){
  $cek=@$conn->query("SHOW TABLES LIKE '$tbl'");
  if($cek && $cek->num_rows>0){ $tbl_guru=$tbl; break; }
}
if($tbl_guru){
  $cols=@$conn->query("SHOW COLUMNS FROM $tbl_guru");
  $col_list=[]; if($cols){ while($c=$cols->fetch_assoc()){ $col_list[]=$c['Field']; } }
  foreach(['nama','nama_guru','nama_lengkap','nama_asatid','nama_ustadz'] as $cn){ if(in_array($cn,$col_list)){ $col_nama_guru=$cn; break; } }
  if($col_nama_guru){
    $r=@$conn->query("SELECT * FROM $tbl_guru ORDER BY $col_nama_guru ASC");
    if($r){ while($row=$r->fetch_assoc()){ $nm=trim($row[$col_nama_guru] ?? ''); if($nm) $guru_list[]=$nm; }}
  }
}
$guru_list=array_unique($guru_list);
if(isset($_POST['simpan'])){
  $id_edit=(int)($_POST['id_edit']??0);
  $kode=trim($_POST['kode']??''); $nama=trim($_POST['nama']??'');
  $jenjang=trim($_POST['jenjang']??''); $status=trim($_POST['status']??'Aktif');
  $ppdb=isset($_POST['ppdb_aktif'])?1:0;
  $kepala=trim($_POST['kepala']??'');
  $bendahara=trim($_POST['bendahara']??'');
  $admin_lembaga=trim($_POST['admin_lembaga']??'');
  if($nama==''||$jenjang==''){ $error="❌ Nama Lembaga dan Jenjang wajib diisi!"; }
  else {
    $new = ['kepala'=>$kepala, 'bendahara'=>$bendahara, 'admin_lembaga'=>$admin_lembaga];
    if($id_edit>0){
      $old = ['kepala'=>'','bendahara'=>'','admin_lembaga'=>''];
      $old_keys = []; $old_kode=''; $old_jenjang=''; $old_nama='';
      $r_old = @$conn->query("SELECT kepala, bendahara, admin_lembaga, kode, jenjang, nama FROM lembaga WHERE id=$id_edit");
      if($r_old && $row_old=$r_old->fetch_assoc()){
        $old = ['kepala'=>$row_old['kepala']??'', 'bendahara'=>$row_old['bendahara']??'', 'admin_lembaga'=>$row_old['admin_lembaga']??''];
        $old_kode=$row_old['kode']??''; $old_jenjang=$row_old['jenjang']??''; $old_nama=$row_old['nama']??'';
        $old_keys = semua_key_lembaga($old_kode, $old_jenjang, $old_nama);
      }
      $stmt=$conn->prepare("UPDATE lembaga SET kode=?, nama=?, jenjang=?, status=?, ppdb_aktif=?, kepala=?, bendahara=?, admin_lembaga=? WHERE id=?");
      $stmt->bind_param("ssssisssi",$kode,$nama,$jenjang,$status,$ppdb,$kepala,$bendahara,$admin_lembaga,$id_edit);
      if($stmt->execute()){
        $pesan="✅ Lembaga berhasil diupdate! Database (Asatid, Santri, PPDB, Users) otomatis ikut ter-update.";
        update_semua_tabel_lembaga($conn, $old_kode, $old_jenjang, $old_nama, $kode, $jenjang, $nama);
        sync_pengurus_ke_asatid($conn, $tbl_guru, $col_nama_guru, $kode, $jenjang, $nama, $old, $new, $old_keys);
      } else $error="❌ Gagal: ".$stmt->error;
      $stmt->close();
    } else {
      $stmt=$conn->prepare("INSERT INTO lembaga (kode,nama,jenjang,status,ppdb_aktif,kepala,bendahara,admin_lembaga) VALUES (?,?,?,?,?,?,?,?)");
      $stmt->bind_param("ssssisss",$kode,$nama,$jenjang,$status,$ppdb,$kepala,$bendahara,$admin_lembaga);
      if($stmt->execute()){
        $pesan="✅ Lembaga berhasil ditambahkan! Database otomatis ikut ter-update.";
        $old = ['kepala'=>'','bendahara'=>'','admin_lembaga'=>''];
        sync_pengurus_ke_asatid($conn, $tbl_guru, $col_nama_guru, $kode, $jenjang, $nama, $old, $new, []);
      } else $error="❌ Gagal: ".$conn->error;
      $stmt->close();
    }
  }
}
$lembaga_list=[];
try{ $r=@$conn->query("SELECT * FROM lembaga ORDER BY jenjang ASC, nama ASC"); if($r){ while($row=$r->fetch_assoc()){ $lembaga_list[]=$row; } } }catch(Throwable $e){}
$edit=null;
if(isset($_GET['edit'])){ $id=(int)$_GET['edit']; $r=@$conn->query("SELECT * FROM lembaga WHERE id=$id"); if($r) $edit=$r->fetch_assoc(); }
function kategori($jj){
  $jj=strtoupper(trim($jj));
  if(in_array($jj,['RA','TK','MI','MTS','MA','SD','SMP','SMA','SMK'])) return ['Formal','bg-emerald-100 text-emerald-800'];
  if(in_array($jj,['ULA','WUSTHA'])) return ['Non Formal','bg-blue-100 text-blue-800'];
  if(in_array($jj,['EKSTRA','EKSTRAKURIKULER'])) return ['Ekstrakurikuler','bg-yellow-100 text-yellow-800'];
  return ['Formal','bg-emerald-100 text-emerald-800'];
}
include 'header.php';
?>
<div class="max-w-6xl mx-auto px-4 py-6">
  <div class="flex flex-wrap justify-between items-center gap-3">
    <div>
      <h1 class="text-2xl font-bold">🏫 Data Lembaga</h1>
      <p class="text-sm text-gray-500">Login sebagai: <b><?= htmlspecialchars($_SESSION['username'] ?? $_SESSION['nama'] ?? 'User') ?></b> (Role: <b><?= htmlspecialchars($role_user ?: 'tidak terdeteksi') ?></b>) • Sumber Pengurus: <b><?= $tbl_guru ? "Tabel $tbl_guru ($col_nama_guru)" : 'tidak ketemu' ?></b> • Total Asatid/Guru: <b><?= count($guru_list) ?></b></p>
      <p class="text-xs text-emerald-700 mt-1">🔄 <b>AUTO-UPDATE DATABASE AKTIF:</b> Simpan di sini → Lembaga + Asatid + Santri + PPDB + Users otomatis ikut berubah. Tidak perlu edit 2x / ALTER manual.</p>
    </div>
    <button onclick="document.getElementById('modal').classList.remove('hidden')" class="bg-emerald-700 text-white px-4 py-2 rounded-full font-bold">+ Buat Lembaga</button>
  </div>
  <?php if($pesan): ?><div class="bg-green-100 text-green-800 p-3 rounded-xl mt-4 font-bold"><?= $pesan ?></div><?php endif; ?>
  <?php if($error): ?><div class="bg-red-100 text-red-800 p-3 rounded-xl mt-4 font-bold"><?= $error ?></div><?php endif; ?>
  <?php if(empty($guru_list)): ?><div class="bg-yellow-100 p-3 rounded-xl mt-4 text-sm">⚠️ Data Asatid/Guru tidak ketemu (tabel <b>guru / asatid</b> kosong / nama tabel beda).</div><?php endif; ?>
  <div class="bg-white rounded-2xl shadow mt-4 overflow-x-auto">
    <table class="w-full text-sm min-w-[900px]">
      <thead class="bg-emerald-800 text-white">
        <tr><th class="p-3 text-left">Kode</th><th class="p-3 text-left">Nama Lembaga</th><th class="p-3 text-left">Jenjang</th><th class="p-3 text-left">Kategori</th><th class="p-3 text-left">Kepala</th><th class="p-3 text-left">Bendahara</th><th class="p-3 text-left">Admin</th><th class="p-3 text-center">Status</th><th class="p-3 text-center">PPDB</th><th class="p-3 text-center">Aksi</th></tr>
      </thead>
      <tbody>
        <?php if(empty($lembaga_list)): ?><tr><td colspan="10" class="p-6 text-center text-gray-500">Belum ada lembaga. Klik + Buat Lembaga.</td></tr><?php endif; ?>
        <?php foreach($lembaga_list as $l):
          [$kat,$cls]=kategori($l['jenjang']??'');
          $ppdb_on=(int)($l['ppdb_aktif']??1)===1;
          $aktif=($l['status']??'Aktif')=='Aktif';
        ?>
        <tr class="border-t">
          <td class="p-3 font-bold"><?= htmlspecialchars($l['kode'] ?? $l['id']) ?></td>
          <td class="p-3 font-bold"><?= htmlspecialchars($l['nama'] ?? $l['nama_lembaga'] ?? '') ?></td>
          <td class="p-3"><span class="bg-gray-100 px-2 py-1 rounded font-bold"><?= htmlspecialchars($l['jenjang']) ?></span></td>
          <td class="p-3"><span class="<?= $cls ?> px-2 py-1 rounded-full text-xs font-bold"><?= $kat ?></span></td>
          <td class="p-3"><?= htmlspecialchars($l['kepala'] ?? $l['kepala_lembaga'] ?? '-') ?></td>
          <td class="p-3"><?= htmlspecialchars($l['bendahara'] ?? '-') ?></td>
          <td class="p-3"><?= htmlspecialchars($l['admin_lembaga'] ?? $l['admin'] ?? '-') ?></td>
          <td class="p-3 text-center"><a href="?toggle_status=<?= $l['id'] ?>" class="px-2 py-1 rounded-full text-xs font-bold <?= $aktif?'bg-green-100 text-green-800':'bg-red-100 text-red-800' ?>"><?= $aktif?'✅ Aktif':'⛔ Nonaktif' ?></a></td>
          <td class="p-3 text-center"><a href="?toggle_ppdb=<?= $l['id'] ?>" class="px-3 py-1 rounded-full text-xs font-bold <?= $ppdb_on?'bg-emerald-600 text-white':'bg-gray-200 text-gray-600' ?>"><?= $ppdb_on?'🟢 PPDB BUKA':'⚪ PPDB TUTUP' ?></a></td>
          <td class="p-3 text-center whitespace-nowrap"><a href="?edit=<?= $l['id'] ?>" class="text-blue-600 font-bold">Edit</a> | <a href="?hapus=<?= $l['id'] ?>" onclick="return confirm('Hapus lembaga ini?')" class="text-red-600 font-bold">Hapus</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div id="modal" class="<?= $edit ? '' : 'hidden' ?> fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
  <div class="bg-white rounded-2xl p-5 w-full max-w-md max-h-[90vh] overflow-y-auto">
    <div class="flex justify-between items-center">
      <h2 class="font-bold text-lg"><?= $edit ? '✏️ Edit Lembaga' : '➕ Buat Lembaga' ?></h2>
      <a href="lembaga.php" class="text-gray-400 text-xl">✕</a>
    </div>
    <form method="POST" class="space-y-3 mt-3">
      <input type="hidden" name="id_edit" value="<?= $edit['id'] ?? 0 ?>">
      <div><label class="font-bold text-sm">Kode Lembaga</label><input name="kode" required class="border p-3 rounded-lg w-full" value="<?= htmlspecialchars($edit['kode'] ?? '') ?>"></div>
      <div><label class="font-bold text-sm">Nama Lembaga</label><input name="nama" required class="border p-3 rounded-lg w-full" value="<?= htmlspecialchars($edit['nama'] ?? $edit['nama_lembaga'] ?? '') ?>"></div>
      <div>
        <label class="font-bold text-sm">Jenjang</label>
        <select name="jenjang" required class="border p-3 rounded-lg w-full font-bold">
          <option value="">-- Pilih Jenjang --</option>
          <optgroup label="Formal">
            <option value="RA" <?= ($edit['jenjang']??'')=='RA'?'selected':'' ?>>RA</option>
            <option value="TK" <?= ($edit['jenjang']??'')=='TK'?'selected':'' ?>>TK</option>
            <option value="MI" <?= ($edit['jenjang']??'')=='MI'?'selected':'' ?>>MI</option>
            <option value="MTs" <?= ($edit['jenjang']??'')=='MTs'?'selected':'' ?>>MTs</option>
            <option value="MA" <?= ($edit['jenjang']??'')=='MA'?'selected':'' ?>>MA</option>
          </optgroup>
          <optgroup label="Non Formal">
            <option value="ULA" <?= ($edit['jenjang']??'')=='ULA'?'selected':'' ?>>ULA</option>
            <option value="WUSTHA" <?= ($edit['jenjang']??'')=='WUSTHA'?'selected':'' ?>>WUSTHA</option>
          </optgroup>
          <optgroup label="Ekstrakurikuler">
            <option value="EKSTRA" <?= ($edit['jenjang']??'')=='EKSTRA'?'selected':'' ?>>EKSTRA</option>
          </optgroup>
        </select>
      </div>
      <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 space-y-3">
        <div class="font-bold text-sm text-blue-900">👥 Pengurus Lembaga — dari Data Asatid / Guru (<?= count($guru_list) ?> orang)</div>
        <p class="text-xs text-blue-700">Simpan di sini → otomatis update juga di Data Asatid / GANTI ROLE + semua tabel database.</p>
        <div>
          <label class="font-bold text-sm">👑 Kepala Lembaga</label>
          <select name="kepala" class="border p-3 rounded-lg w-full">
            <option value="">-- Pilih Kepala dari Asatid / Guru --</option>
            <?php foreach($guru_list as $u): ?><option value="<?= htmlspecialchars($u) ?>" <?= ($edit['kepala']??$edit['kepala_lembaga']??'')==$u?'selected':'' ?>><?= htmlspecialchars($u) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="font-bold text-sm">💰 Bendahara Lembaga</label>
          <select name="bendahara" class="border p-3 rounded-lg w-full">
            <option value="">-- Pilih Bendahara dari Asatid / Guru --</option>
            <?php foreach($guru_list as $u): ?><option value="<?= htmlspecialchars($u) ?>" <?= ($edit['bendahara']??'')==$u?'selected':'' ?>><?= htmlspecialchars($u) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="font-bold text-sm">🛠️ Admin Lembaga</label>
          <select name="admin_lembaga" class="border p-3 rounded-lg w-full">
            <option value="">-- Pilih Admin dari Asatid / Guru --</option>
            <?php foreach($guru_list as $u): ?><option value="<?= htmlspecialchars($u) ?>" <?= ($edit['admin_lembaga']??$edit['admin']??'')==$u?'selected':'' ?>><?= htmlspecialchars($u) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div><label class="font-bold text-sm">Status</label><select name="status" class="border p-3 rounded-lg w-full"><option value="Aktif" <?= ($edit['status']??'Aktif')=='Aktif'?'selected':'' ?>>Aktif</option><option value="Nonaktif" <?= ($edit['status']??'')=='Nonaktif'?'selected':'' ?>>Nonaktif</option></select></div>
      <label class="flex items-center gap-2 bg-yellow-50 border border-yellow-300 rounded-xl p-3 cursor-pointer"><input type="checkbox" name="ppdb_aktif" value="1" <?= ($edit ? ((int)($edit['ppdb_aktif']??1)===1 ? 'checked':'') : 'checked') ?>><span class="text-sm"><b>✅ Aktifkan PPDB</b><br><span class="text-gray-500">Bisa diubah Ketua Yayasan & Admin.</span></span></label>
      <button name="simpan" class="bg-emerald-700 text-white py-3 rounded-xl font-bold w-full">💾 Simpan Lembaga</button>
      <a href="lembaga.php" class="block text-center text-sm text-gray-500">Batal</a>
    </form>
  </div>
</div>
<?php if($edit): ?><script>document.getElementById('modal').classList.remove('hidden');</script><?php endif; ?>
<?php if(file_exists('footer.php')) include 'footer.php'; ?>