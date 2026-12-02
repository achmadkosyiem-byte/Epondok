<?php
// PENDAFTARAN PPDB - PUBLIK, TANPA LOGIN - 4 TAHAP - V3 FILE FULL
// ATURAN: SELALU FILE FULL TIMPA SAJA, JANGAN PATCH
// Tahap 1: Memilih Lembaga (boleh pilih banyak, tidak saling hapus) | 2: Identitas Calon Siswa | 3: Orang Tua/Wali | 4: Upload Berkas
include 'config/koneksi.php';
mysqli_report(MYSQLI_REPORT_OFF);
if(session_status()==PHP_SESSION_NONE) session_start();
$pesan=''; $error='';

// ===== 1. AMBIL LEMBAGA YANG MENGAKTIFKAN PPDB SAJA =====
$lembaga_ppdb = [];
try {
  $r = @$conn->query("SELECT * FROM lembaga WHERE ppdb_aktif=1 ORDER BY nama ASC");
  if($r){ while($row=$r->fetch_assoc()){ $lembaga_ppdb[]=$row; } }
} catch(Throwable $e){ $lembaga_ppdb=[]; }

$formal = []; $nonformal = []; $ekstra = [];
foreach($lembaga_ppdb as $l){
  $jj = strtoupper(trim($l['jenjang'] ?? ''));
  $nama_up = strtoupper(trim($l['nama'] ?? ''));
  if(strpos($jj,'WUSTHA')!==false || strpos($jj,'ULA')!==false || strpos($jj,'NON')!==false || strpos($nama_up,' WUSTHA')!==false || strpos($nama_up,' ULA')!==false){
    $nonformal[]=$l;
  } elseif(strpos($jj,'EKSTRA')!==false || strpos($nama_up,'EKSTRA')!==false){
    $ekstra[]=$l;
  } else {
    $formal[]=$l;
  }
}

// ===== 2. FUNGSI UPLOAD =====
function upload_satu($field, $prefix){
  if(!isset($_FILES[$field]) || !isset($_FILES[$field]['name']) || $_FILES[$field]['error']!==0 || $_FILES[$field]['size']==0) return '';
  $dir = 'uploads/ppdb/';
  if(!is_dir($dir)) @mkdir($dir,0777,true);
  $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
  $boleh = ['jpg','jpeg','png','pdf'];
  if(!in_array($ext,$boleh)) return 'ERROR_EXT';
  if($_FILES[$field]['size'] > 5*1024*1024) return 'ERROR_SIZE';
  $nama = $prefix.'_'.date('YmdHis').'_'.rand(100,999).'.'.$ext;
  if(move_uploaded_file($_FILES[$field]['tmp_name'], $dir.$nama)) return $dir.$nama;
  return '';
}
function upload_banyak($field, $prefix){
  $hasil = [];
  if(!isset($_FILES[$field]['name']) || !is_array($_FILES[$field]['name'])) return $hasil;
  $dir = 'uploads/ppdb/';
  if(!is_dir($dir)) @mkdir($dir,0777,true);
  foreach($_FILES[$field]['name'] as $i=>$nm){
    if(empty($nm) || $_FILES[$field]['error'][$i]!==0 || $_FILES[$field]['size'][$i]==0) continue;
    $ext = strtolower(pathinfo($nm, PATHINFO_EXTENSION));
    if(!in_array($ext,['jpg','jpeg','png','pdf'])) continue;
    if($_FILES[$field]['size'][$i] > 5*1024*1024) continue;
    $nama = $prefix.'_'.date('YmdHis').'_'.rand(100,999).'_'.$i.'.'.$ext;
    if(move_uploaded_file($_FILES[$field]['tmp_name'][$i], $dir.$nama)) $hasil[] = $dir.$nama;
  }
  return $hasil;
}
function esc($conn,$v){ return $conn->real_escape_string(trim((string)$v)); }
function tgl_or_null($conn,$v){ $v=trim((string)$v); if($v=='') return "NULL"; return "'".$conn->real_escape_string($v)."'"; }

// ===== 3. SIMPAN PENDAFTARAN =====
if(isset($_POST['daftar'])){
  $lembaga = trim($_POST['lembaga'] ?? '');
  $kategori = trim($_POST['kategori'] ?? '');
  $nama_santri = trim($_POST['nama_santri'] ?? '');
  $nik_siswa = trim($_POST['nik_siswa'] ?? '');
  $nisn = trim($_POST['nisn'] ?? '');
  $tempat_lahir = trim($_POST['tempat_lahir'] ?? '');
  $tgl_lahir = $_POST['tgl_lahir'] ?? '';
  $jk = $_POST['jk'] ?? 'L';
  $alamat_siswa = trim($_POST['alamat_siswa'] ?? $_POST['alamat'] ?? '');
  $asal_lembaga = trim($_POST['asal_lembaga'] ?? '');
  $npsn_asal = trim($_POST['npsn_asal'] ?? '');
  $alamat_asal_lembaga = trim($_POST['alamat_asal_lembaga'] ?? '');
  $nama_ayah = trim($_POST['nama_ayah'] ?? '');
  $tmp_lahir_ayah = trim($_POST['tmp_lahir_ayah'] ?? '');
  $tgl_lahir_ayah = $_POST['tgl_lahir_ayah'] ?? '';
  $nik_ayah = trim($_POST['nik_ayah'] ?? '');
  $pekerjaan_ayah = trim($_POST['pekerjaan_ayah'] ?? '');
  $penghasilan_ayah = trim($_POST['penghasilan_ayah'] ?? '');
  $pendidikan_ayah = trim($_POST['pendidikan_ayah'] ?? '');
  $nama_ibu = trim($_POST['nama_ibu'] ?? '');
  $tmp_lahir_ibu = trim($_POST['tmp_lahir_ibu'] ?? '');
  $tgl_lahir_ibu = $_POST['tgl_lahir_ibu'] ?? '';
  $nik_ibu = trim($_POST['nik_ibu'] ?? '');
  $pekerjaan_ibu = trim($_POST['pekerjaan_ibu'] ?? '');
  $penghasilan_ibu = trim($_POST['penghasilan_ibu'] ?? '');
  $pendidikan_ibu = trim($_POST['pendidikan_ibu'] ?? '');
  $nama_wali = trim($_POST['nama_wali'] ?? '');
  $tmp_lahir_wali = trim($_POST['tmp_lahir_wali'] ?? '');
  $tgl_lahir_wali = $_POST['tgl_lahir_wali'] ?? '';
  $nik_wali = trim($_POST['nik_wali'] ?? '');
  $pekerjaan_wali = trim($_POST['pekerjaan_wali'] ?? '');
  $penghasilan_wali = trim($_POST['penghasilan_wali'] ?? '');
  $pendidikan_wali = trim($_POST['pendidikan_wali'] ?? '');
  $hp_wali = trim($_POST['hp_wali'] ?? '');

  if($nama_santri=='' || $lembaga=='' || $hp_wali==''){
    $error = "❌ Nama santri, lembaga tujuan, dan No HP Wali wajib diisi!";
  } else {
    @$conn->query("CREATE TABLE IF NOT EXISTS ppdb_pendaftar (id INT AUTO_INCREMENT PRIMARY KEY, nama_santri VARCHAR(100), nisn VARCHAR(20), tempat_lahir VARCHAR(50), tgl_lahir DATE, jk VARCHAR(10), alamat TEXT, nama_ayah VARCHAR(100), nama_ibu VARCHAR(100), hp_wali VARCHAR(20), lembaga VARCHAR(100), kategori VARCHAR(20), status VARCHAR(20) DEFAULT 'Menunggu', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
    $kolom_baru = ["nik_siswa VARCHAR(20)", "alamat_siswa TEXT", "asal_lembaga VARCHAR(150)", "npsn_asal VARCHAR(20)", "alamat_asal_lembaga TEXT", "tmp_lahir_ayah VARCHAR(50)", "tgl_lahir_ayah DATE", "nik_ayah VARCHAR(20)", "pekerjaan_ayah VARCHAR(100)", "penghasilan_ayah VARCHAR(100)", "pendidikan_ayah VARCHAR(100)", "tmp_lahir_ibu VARCHAR(50)", "tgl_lahir_ibu DATE", "nik_ibu VARCHAR(20)", "pekerjaan_ibu VARCHAR(100)", "penghasilan_ibu VARCHAR(100)", "pendidikan_ibu VARCHAR(100)", "nama_wali VARCHAR(100)", "tmp_lahir_wali VARCHAR(50)", "tgl_lahir_wali DATE", "nik_wali VARCHAR(20)", "pekerjaan_wali VARCHAR(100)", "penghasilan_wali VARCHAR(100)", "pendidikan_wali VARCHAR(100)", "file_foto VARCHAR(255)", "file_ijazah VARCHAR(255)", "file_kk VARCHAR(255)", "file_akte VARCHAR(255)", "file_pendukung TEXT"];
    foreach($kolom_baru as $def){
      $nm = explode(' ',$def)[0];
      $cek = @$conn->query("SHOW COLUMNS FROM ppdb_pendaftar LIKE '$nm'");
      if($cek && $cek->num_rows==0){ @$conn->query("ALTER TABLE ppdb_pendaftar ADD COLUMN $def"); }
    }
    // Perbesar kolom lembaga & kategori biar muat banyak pilihan (Formal + Non Formal)
    @$conn->query("ALTER TABLE ppdb_pendaftar MODIFY lembaga VARCHAR(500)");
    @$conn->query("ALTER TABLE ppdb_pendaftar MODIFY kategori VARCHAR(200)");
    $f_foto = upload_satu('file_foto','foto');
    $f_ijazah = upload_satu('file_ijazah','ijazah');
    $f_kk = upload_satu('file_kk','kk');
    $f_akte = upload_satu('file_akte','akte');
    $f_pendukung_arr = upload_banyak('file_pendukung','pendukung');
    $f_pendukung = json_encode($f_pendukung_arr, JSON_UNESCAPED_SLASHES);
    if($f_foto=='ERROR_EXT' || $f_ijazah=='ERROR_EXT' || $f_kk=='ERROR_EXT' || $f_akte=='ERROR_EXT'){ $error="❌ File harus JPG / PNG / PDF (maks 5MB per file)!"; }
    elseif($f_foto=='ERROR_SIZE' || $f_ijazah=='ERROR_SIZE' || $f_kk=='ERROR_SIZE' || $f_akte=='ERROR_SIZE'){ $error="❌ Ukuran file maksimal 5MB per file!"; }
    else {
      $sql = "INSERT INTO ppdb_pendaftar (nama_santri,nik_siswa,nisn,tempat_lahir,tgl_lahir,jk,alamat,alamat_siswa,asal_lembaga,npsn_asal,alamat_asal_lembaga,nama_ayah,tmp_lahir_ayah,tgl_lahir_ayah,nik_ayah,pekerjaan_ayah,penghasilan_ayah,pendidikan_ayah,nama_ibu,tmp_lahir_ibu,tgl_lahir_ibu,nik_ibu,pekerjaan_ibu,penghasilan_ibu,pendidikan_ibu,nama_wali,tmp_lahir_wali,tgl_lahir_wali,nik_wali,pekerjaan_wali,penghasilan_wali,pendidikan_wali,hp_wali,lembaga,kategori,file_foto,file_ijazah,file_kk,file_akte,file_pendukung,status) VALUES (";
      $sql .= "'".esc($conn,$nama_santri)."',";
      $sql .= "'".esc($conn,$nik_siswa)."',";
      $sql .= "'".esc($conn,$nisn)."',";
      $sql .= "'".esc($conn,$tempat_lahir)."',";
      $sql .= tgl_or_null($conn,$tgl_lahir).",";
      $sql .= "'".esc($conn,$jk)."',";
      $sql .= "'".esc($conn,$alamat_siswa)."',";
      $sql .= "'".esc($conn,$alamat_siswa)."',";
      $sql .= "'".esc($conn,$asal_lembaga)."',";
      $sql .= "'".esc($conn,$npsn_asal)."',";
      $sql .= "'".esc($conn,$alamat_asal_lembaga)."',";
      $sql .= "'".esc($conn,$nama_ayah)."',";
      $sql .= "'".esc($conn,$tmp_lahir_ayah)."',";
      $sql .= tgl_or_null($conn,$tgl_lahir_ayah).",";
      $sql .= "'".esc($conn,$nik_ayah)."',";
      $sql .= "'".esc($conn,$pekerjaan_ayah)."',";
      $sql .= "'".esc($conn,$penghasilan_ayah)."',";
      $sql .= "'".esc($conn,$pendidikan_ayah)."',";
      $sql .= "'".esc($conn,$nama_ibu)."',";
      $sql .= "'".esc($conn,$tmp_lahir_ibu)."',";
      $sql .= tgl_or_null($conn,$tgl_lahir_ibu).",";
      $sql .= "'".esc($conn,$nik_ibu)."',";
      $sql .= "'".esc($conn,$pekerjaan_ibu)."',";
      $sql .= "'".esc($conn,$penghasilan_ibu)."',";
      $sql .= "'".esc($conn,$pendidikan_ibu)."',";
      $sql .= "'".esc($conn,$nama_wali)."',";
      $sql .= "'".esc($conn,$tmp_lahir_wali)."',";
      $sql .= tgl_or_null($conn,$tgl_lahir_wali).",";
      $sql .= "'".esc($conn,$nik_wali)."',";
      $sql .= "'".esc($conn,$pekerjaan_wali)."',";
      $sql .= "'".esc($conn,$penghasilan_wali)."',";
      $sql .= "'".esc($conn,$pendidikan_wali)."',";
      $sql .= "'".esc($conn,$hp_wali)."',";
      $sql .= "'".esc($conn,$lembaga)."',";
      $sql .= "'".esc($conn,$kategori)."',";
      $sql .= "'".esc($conn,$f_foto)."',";
      $sql .= "'".esc($conn,$f_ijazah)."',";
      $sql .= "'".esc($conn,$f_kk)."',";
      $sql .= "'".esc($conn,$f_akte)."',";
      $sql .= "'".esc($conn,$f_pendukung)."',";
      $sql .= "'Menunggu')";
      if($conn->query($sql)){
        $pesan = "✅ <b>Pendaftaran berhasil!</b><br>Ananda <b>".htmlspecialchars($nama_santri)."</b> terdaftar di <b>".htmlspecialchars($lembaga)."</b> (".htmlspecialchars($kategori).").<br>Panitia akan menghubungi Wali di nomor <b>".htmlspecialchars($hp_wali)."</b>."; $_POST=[];
      } else {
        $error = "❌ Gagal simpan: ".$conn->error;
      }
    }
  }
}
function old($k){ return htmlspecialchars($_POST[$k] ?? ''); }
$daftar_penghasilan = ['< Rp 500.000','Rp 500.000 - Rp 1.000.000','Rp 1.000.000 - Rp 2.000.000','Rp 2.000.000 - Rp 3.000.000','Rp 3.000.000 - Rp 5.000.000','> Rp 5.000.000','Tidak Berpenghasilan'];
$daftar_pendidikan = ['Tidak Sekolah','SD / MI','SMP / MTs','SMA / MA / SMK','D1 / D2 / D3','S1','S2 / S3'];
?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>PPDB - Yayasan Kun Fayakun</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>.step{display:none}.step.active{display:block}.step-dot{transition:all .2s}</style>
</head>
<body class="bg-gray-50">
<header class="bg-white shadow sticky top-0 z-50">
  <div class="max-w-3xl mx-auto px-4 py-3 flex justify-between items-center">
    <a href="index.php" class="flex items-center gap-2">
      <div class="w-10 h-10 bg-emerald-800 text-white rounded-full flex items-center justify-center text-xl">🕌</div>
      <div class="leading-tight"><div class="font-bold text-emerald-900">KUN FAYAKUN</div><div class="text-[11px] text-gray-500">PPDB Online</div></div>
    </a>
    <div class="flex gap-2">
      <a href="index.php" class="text-sm font-bold text-emerald-700">← Beranda</a>
      <a href="login.php" class="bg-emerald-800 text-white px-3 py-1.5 rounded-full font-bold text-sm">🔐 Login</a>
    </div>
  </div>
</header>
<div class="max-w-3xl mx-auto px-4 py-6">
  <div class="bg-emerald-800 text-white rounded-2xl p-5 text-center">
    <h1 class="text-2xl font-bold">📝 Formulir PPDB Online</h1>
    <p class="text-emerald-100 text-sm mt-1">Yayasan Kun Fayakun • Formal, Non Formal & Ekstrakurikuler • Tanpa login.</p>
  </div>
  <?php if($pesan): ?><div class="bg-green-100 text-green-800 p-4 rounded-xl mt-4 font-bold"><?= $pesan ?><br><a href="index.php" class="text-emerald-700 underline">← Kembali ke Beranda</a></div><?php endif; ?>
  <?php if($error): ?><div class="bg-red-100 text-red-800 p-4 rounded-xl mt-4 font-bold"><?= $error ?></div><?php endif; ?>
  <?php if(empty($lembaga_ppdb)): ?>
    <div class="bg-yellow-100 p-4 rounded-xl mt-4 font-bold text-center">⚠️ PPDB sedang ditutup untuk semua lembaga.<br>Silakan hubungi panitia via WhatsApp.</div>
  <?php else: ?>
  <div class="flex items-center justify-between mt-5 px-1 text-[11px] md:text-xs font-bold">
    <div class="text-center flex-1"><div id="dot-1" class="step-dot w-9 h-9 mx-auto rounded-full bg-emerald-700 text-white flex items-center justify-center">1</div><div class="mt-1">Memilih Lembaga</div></div>
    <div class="flex-1 h-1 bg-gray-200 -mt-5 mx-1"><div id="bar-1" class="h-1 bg-emerald-600" style="width:0%"></div></div>
    <div class="text-center flex-1"><div id="dot-2" class="step-dot w-9 h-9 mx-auto rounded-full bg-gray-300 flex items-center justify-center">2</div><div class="mt-1">Identitas Siswa</div></div>
    <div class="flex-1 h-1 bg-gray-200 -mt-5 mx-1"><div id="bar-2" class="h-1 bg-emerald-600" style="width:0%"></div></div>
    <div class="text-center flex-1"><div id="dot-3" class="step-dot w-9 h-9 mx-auto rounded-full bg-gray-300 flex items-center justify-center">3</div><div class="mt-1">Orang Tua / Wali</div></div>
    <div class="flex-1 h-1 bg-gray-200 -mt-5 mx-1"><div id="bar-3" class="h-1 bg-emerald-600" style="width:0%"></div></div>
    <div class="text-center flex-1"><div id="dot-4" class="step-dot w-9 h-9 mx-auto rounded-full bg-gray-300 flex items-center justify-center">4</div><div class="mt-1">Upload Berkas</div></div>
  </div>
  <form method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow p-5 mt-4 space-y-4" id="form-ppdb">
    <input type="hidden" name="lembaga" id="input-lembaga" value="<?= old('lembaga') ?>">
    <input type="hidden" name="kategori" id="input-kategori" value="<?= old('kategori') ?>">
    <div class="step active" data-step="1">
      <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
        <div class="font-bold">🏫 Tahap 1 — Pilih Lembaga Tujuan <span class="text-red-500">*</span></div>
        <p class="text-xs text-gray-500">Boleh pilih lebih dari satu. Contoh: Formal + Non Formal sekaligus. Menu yang tidak ada lembaga yang mengaktifkan PPDB tidak akan tampil.</p>
        <p class="text-xs text-gray-500 mt-1">Yang dipilih: <b id="pilihan-teks" class="text-emerald-700">Belum memilih</b></p>
      </div>
      <?php if(!empty($formal)): ?>
      <div class="bg-emerald-50 border-2 border-emerald-300 rounded-xl p-4 mt-4">
        <label class="font-bold">🏫 Pilih Lembaga Formal</label>
        <p class="text-xs text-gray-500">RA / TK / MI / MTs / MA yang membuka PPDB (<?= count($formal) ?> lembaga)</p>
        <select id="select-formal" onchange="pilihLembaga()" class="border p-3 rounded-lg w-full mt-2 font-bold">
          <option value="">-- Pilih Lembaga Formal --</option>
          <?php foreach($formal as $l): ?><option value="<?= htmlspecialchars($l['nama']) ?>"><?= htmlspecialchars($l['nama']) ?> - (<?= htmlspecialchars($l['jenjang']) ?>)</option><?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
      <?php if(!empty($nonformal)): ?>
      <div class="bg-blue-50 border-2 border-blue-300 rounded-xl p-4 mt-4">
        <label class="font-bold">🕌 Pilih Lembaga Non Formal</label>
        <p class="text-xs text-gray-500">Madrasah Ula / Wustha yang membuka PPDB (<?= count($nonformal) ?> lembaga)</p>
        <select id="select-nonformal" onchange="pilihLembaga()" class="border p-3 rounded-lg w-full mt-2 font-bold">
          <option value="">-- Pilih Lembaga Non Formal --</option>
          <?php foreach($nonformal as $l): ?><option value="<?= htmlspecialchars($l['nama']) ?>"><?= htmlspecialchars($l['nama']) ?> - (<?= htmlspecialchars($l['jenjang']) ?>)</option><?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
      <?php if(!empty($ekstra)): ?>
      <div class="bg-yellow-50 border-2 border-yellow-300 rounded-xl p-4 mt-4">
        <label class="font-bold">🎯 Pilih Ekstrakurikuler</label>
        <p class="text-xs text-gray-500">Ekstrakurikuler yang membuka PPDB (<?= count($ekstra) ?> lembaga)</p>
        <select id="select-ekstra" onchange="pilihLembaga()" class="border p-3 rounded-lg w-full mt-2 font-bold">
          <option value="">-- Pilih Ekstrakurikuler --</option>
          <?php foreach($ekstra as $l): ?><option value="<?= htmlspecialchars($l['nama']) ?>"><?= htmlspecialchars($l['nama']) ?> - (<?= htmlspecialchars($l['jenjang']) ?>)</option><?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
    </div>
    <div class="step" data-step="2">
      <h2 class="font-bold text-lg">👤 Tahap 2 — Identitas Calon Siswa</h2>
      <div class="space-y-4 mt-2">
        <div><label class="font-bold">Nama Lengkap Santri <span class="text-red-500">*</span></label><input name="nama_santri" required placeholder="Sesuai KK / Akta" class="border p-3 rounded-lg w-full mt-1" value="<?= old('nama_santri') ?>"></div>
        <div class="grid md:grid-cols-2 gap-4">
          <div><label class="font-bold">NIK Siswa</label><input name="nik_siswa" placeholder="16 digit sesuai KK" maxlength="16" class="border p-3 rounded-lg w-full mt-1" value="<?= old('nik_siswa') ?>"></div>
          <div><label class="font-bold">NISN (boleh kosong)</label><input name="nisn" placeholder="Contoh: 1234567890" class="border p-3 rounded-lg w-full mt-1" value="<?= old('nisn') ?>"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
          <div><label class="font-bold">Tempat Lahir</label><input name="tempat_lahir" placeholder="Contoh: Probolinggo" class="border p-3 rounded-lg w-full mt-1" value="<?= old('tempat_lahir') ?>"></div>
          <div><label class="font-bold">Tanggal Lahir</label><input type="date" name="tgl_lahir" class="border p-3 rounded-lg w-full mt-1" value="<?= old('tgl_lahir') ?>"></div>
        </div>
        <div><label class="font-bold">Jenis Kelamin</label><select name="jk" class="border p-3 rounded-lg w-full mt-1"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
        <div><label class="font-bold">Alamat Siswa <span class="text-red-500">*</span></label><textarea name="alamat_siswa" rows="2" required placeholder="Dusun / Desa, Kecamatan, Kabupaten - alamat tempat tinggal siswa sekarang" class="border p-3 rounded-lg w-full mt-1"><?= old('alamat_siswa') ?></textarea></div>
        <div class="bg-gray-50 border rounded-xl p-4 space-y-3">
          <div class="font-bold text-sm">🏫 Asal Lembaga / Sekolah Sebelumnya</div>
          <div><label class="font-bold text-sm">Asal Lembaga</label><input name="asal_lembaga" placeholder="Contoh: MI Nurul Huda / SDN 1 Tongas" class="border p-3 rounded-lg w-full mt-1" value="<?= old('asal_lembaga') ?>"></div>
          <div class="grid md:grid-cols-2 gap-4">
            <div><label class="font-bold text-sm">NPSN Asal Lembaga</label><input name="npsn_asal" placeholder="Contoh: 20512345" class="border p-3 rounded-lg w-full mt-1" value="<?= old('npsn_asal') ?>"></div>
            <div><label class="font-bold text-sm">Alamat Asal Lembaga</label><input name="alamat_asal_lembaga" placeholder="Alamat sekolah asal" class="border p-3 rounded-lg w-full mt-1" value="<?= old('alamat_asal_lembaga') ?>"></div>
          </div>
        </div>
      </div>
    </div>
    <div class="step" data-step="3">
      <h2 class="font-bold text-lg">👨‍👩‍👦 Tahap 3 — Identitas Orang Tua / Wali</h2>
      <p class="text-xs text-gray-500 mt-1">Wali diisi jika siswa tinggal / diwakilkan bukan oleh Ayah/Ibu. Boleh dikosongkan jika tidak ada.</p>
      <?php
      $blok = [['judul'=>'👨 Ayah','prefix'=>'ayah'],['judul'=>'👩 Ibu','prefix'=>'ibu'],['judul'=>'🧑 Wali (jika ada)','prefix'=>'wali']];
      foreach($blok as $b):
        $p = $b['prefix'];
        $nm = $p=='ayah'?'nama_ayah':($p=='ibu'?'nama_ibu':'nama_wali');
      ?>
      <div class="bg-gray-50 border rounded-xl p-4 mt-4 space-y-3">
        <div class="font-bold"><?= $b['judul'] ?></div>
        <div><label class="font-bold text-sm">Nama <?= ucfirst($p) ?></label><input name="<?= $nm ?>" placeholder="Nama lengkap" class="border p-3 rounded-lg w-full mt-1 bg-white" value="<?= old($nm) ?>"></div>
        <div class="grid md:grid-cols-2 gap-4">
          <div><label class="font-bold text-sm">Tempat Lahir</label><input name="tmp_lahir_<?= $p ?>" class="border p-3 rounded-lg w-full mt-1 bg-white" value="<?= old('tmp_lahir_'.$p) ?>"></div>
          <div><label class="font-bold text-sm">Tanggal Lahir</label><input type="date" name="tgl_lahir_<?= $p ?>" class="border p-3 rounded-lg w-full mt-1 bg-white" value="<?= old('tgl_lahir_'.$p) ?>"></div>
        </div>
        <div><label class="font-bold text-sm">NIK</label><input name="nik_<?= $p ?>" maxlength="16" placeholder="16 digit" class="border p-3 rounded-lg w-full mt-1 bg-white" value="<?= old('nik_'.$p) ?>"></div>
        <div class="grid md:grid-cols-2 gap-4">
          <div><label class="font-bold text-sm">Pekerjaan</label><input name="pekerjaan_<?= $p ?>" placeholder="Contoh: Petani / Wiraswasta / PNS" class="border p-3 rounded-lg w-full mt-1 bg-white" value="<?= old('pekerjaan_'.$p) ?>"></div>
          <div><label class="font-bold text-sm">Penghasilan</label><select name="penghasilan_<?= $p ?>" class="border p-3 rounded-lg w-full mt-1 bg-white"><option value="">-- Pilih --</option><?php foreach($daftar_penghasilan as $x): ?><option <?= old('penghasilan_'.$p)==$x?'selected':'' ?>><?= $x ?></option><?php endforeach; ?></select></div>
        </div>
        <div><label class="font-bold text-sm">Pendidikan Terakhir</label><select name="pendidikan_<?= $p ?>" class="border p-3 rounded-lg w-full mt-1 bg-white"><option value="">-- Pilih --</option><?php foreach($daftar_pendidikan as $x): ?><option <?= old('pendidikan_'.$p)==$x?'selected':'' ?>><?= $x ?></option><?php endforeach; ?></select></div>
      </div>
      <?php endforeach; ?>
      <div class="mt-4"><label class="font-bold">📱 No HP / WhatsApp Wali <span class="text-red-500">*</span></label><input name="hp_wali" required placeholder="Contoh: 0812xxxxxx" class="border p-3 rounded-lg w-full mt-1 font-bold" value="<?= old('hp_wali') ?>"></div>
    </div>
    <div class="step" data-step="4">
      <h2 class="font-bold text-lg">📂 Tahap 4 — Upload Berkas</h2>
      <p class="text-xs text-gray-500 mt-1">Format: JPG / PNG / PDF, maksimal 5MB per file.</p>
      <div class="space-y-4 mt-2">
        <div><label class="font-bold">📷 Foto Calon Siswa</label><input type="file" name="file_foto" accept=".jpg,.jpeg,.png,.pdf" class="border p-3 rounded-lg w-full mt-1 bg-white"></div>
        <div><label class="font-bold">🎓 Ijazah / SKL</label><input type="file" name="file_ijazah" accept=".jpg,.jpeg,.png,.pdf" class="border p-3 rounded-lg w-full mt-1 bg-white"></div>
        <div><label class="font-bold">👨‍👩‍👦 Kartu Keluarga (KK)</label><input type="file" name="file_kk" accept=".jpg,.jpeg,.png,.pdf" class="border p-3 rounded-lg w-full mt-1 bg-white"></div>
        <div><label class="font-bold">📜 Akte Kelahiran</label><input type="file" name="file_akte" accept=".jpg,.jpeg,.png,.pdf" class="border p-3 rounded-lg w-full mt-1 bg-white"></div>
        <div><label class="font-bold">📎 Dokumen Pendukung <span class="text-emerald-700">(boleh lebih dari 1)</span></label><input type="file" name="file_pendukung[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="border p-3 rounded-lg w-full mt-1 bg-white"><p class="text-xs text-gray-500 mt-1">SKTM / PIP / PKH / sejenisnya. Tahan Ctrl (PC) atau pilih beberapa file sekaligus di HP.</p><div id="list-pendukung" class="text-xs text-emerald-700 mt-1"></div></div>
      </div>
    </div>
    <div class="flex gap-3 pt-2">
      <button type="button" id="btn-back" onclick="gantiStep(-1)" class="hidden flex-1 bg-gray-200 font-bold py-3 rounded-xl">← Kembali</button>
      <button type="button" id="btn-next" onclick="gantiStep(1)" class="flex-1 bg-emerald-700 text-white font-bold py-3 rounded-xl">Lanjut →</button>
      <button type="submit" name="daftar" id="btn-submit" class="hidden flex-1 bg-emerald-700 text-white font-bold py-3 rounded-xl text-lg">✅ KIRIM PENDAFTARAN PPDB</button>
    </div>
  </form>
  <script>
  let step = 1;
  function pilihLembaga(){
    let dipilih = [];
    let lembagaArr = [];
    let kategoriArr = [];
    let map = [['select-formal','Formal'],['select-nonformal','Non Formal'],['select-ekstra','Ekstrakurikuler']];
    map.forEach(function(m){
      let el = document.getElementById(m[0]);
      if(el && el.value){ dipilih.push(el.value + ' (' + m[1] + ')'); lembagaArr.push(el.value); kategoriArr.push(m[1]); }
    });
    document.getElementById('input-lembaga').value = lembagaArr.join(', ');
    document.getElementById('input-kategori').value = kategoriArr.join(', ');
    document.getElementById('pilihan-teks').innerText = dipilih.length ? dipilih.join(' + ') : 'Belum memilih';
  }
  function tampilStep(){
    document.querySelectorAll('.step').forEach(function(el){ el.classList.toggle('active', parseInt(el.dataset.step)===step); });
    for(let i=1;i<=4;i++){ let d=document.getElementById('dot-'+i); if(d){ d.className='step-dot w-9 h-9 mx-auto rounded-full flex items-center justify-center '+(i<=step?'bg-emerald-700 text-white':'bg-gray-300'); } }
    for(let i=1;i<=3;i++){ let b=document.getElementById('bar-'+i); if(b) b.style.width = (step>i?'100%':'0%'); }
    document.getElementById('btn-back').classList.toggle('hidden', step===1);
    document.getElementById('btn-next').classList.toggle('hidden', step===4);
    document.getElementById('btn-submit').classList.toggle('hidden', step!==4);
    window.scrollTo({top:0,behavior:'smooth'});
  }
  function gantiStep(delta){
    if(delta===1){
      if(step===1 && !document.getElementById('input-lembaga').value){ alert('Pilih lembaga tujuan dulu di Tahap 1!'); return; }
      if(step===2){ let nama=document.querySelector('[name="nama_santri"]').value.trim(); let alamat=document.querySelector('[name="alamat_siswa"]').value.trim(); if(!nama || !alamat){ alert('Nama Santri dan Alamat Siswa wajib diisi!'); return; } }
      if(step===3){ let hp=document.querySelector('[name="hp_wali"]').value.trim(); if(!hp){ alert('No HP / WhatsApp Wali wajib diisi!'); return; } }
    }
    step = Math.min(4, Math.max(1, step+delta));
    tampilStep();
  }
  let inpPendukung = document.querySelector('[name="file_pendukung[]"]');
  if(inpPendukung){ inpPendukung.addEventListener('change', function(){ let n=this.files.length; document.getElementById('list-pendukung').innerText = n? (n+' file dipilih: '+Array.from(this.files).map(f=>f.name).join(', ')) : ''; }); }
  tampilStep();
  </script>
  <?php endif; ?>
</div>
</body></html>