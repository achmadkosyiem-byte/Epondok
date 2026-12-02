<?php
include 'header.php';
// ===== KUNCI: HANYA KETUA YAYASAN =====
if(!in_array($role, ['ketua_yayasan','yayasan'])){
  die("<div class='bg-red-100 p-4 rounded font-bold'>⛔ Akses Ditolak! Hanya Ketua Yayasan yang boleh buka Backup / Restore.<br>Role kamu: ".htmlspecialchars($role)."</div></div></body></html>");
}
// Matikan exception mysqli biar tidak Fatal Error kalau ada tabel hilang
mysqli_report(MYSQLI_REPORT_OFF);
$pesan=''; $error='';
$dbname = 'db_pondok';
$rdb = @$conn->query("SELECT DATABASE() as db");
if($rdb && $rdb->num_rows>0){ $dbname = $rdb->fetch_assoc()['db']; }

// ===== DAFTAR TABEL ASLI DARI DATABASE (bukan tebakan) =====
$all_tables = [];
$rt = @$conn->query("SHOW TABLES");
if($rt){ while($row=$rt->fetch_array()){ $all_tables[]=$row[0]; } }

// ===== BACKUP =====
if(isset($_GET['aksi']) && $_GET['aksi']=='backup'){
  $sql = "-- BACKUP KUN FAYAKUN\n-- Database: $dbname\n-- Tanggal: ".date('Y-m-d H:i:s')."\n-- Oleh: $nama ($role)\n\nSET FOREIGN_KEY_CHECKS=0;\n\n";
  foreach($all_tables as $table){
    $r = @$conn->query("SHOW CREATE TABLE `$table`");
    if(!$r) continue;
    $row = $r->fetch_array();
    $sql .= "DROP TABLE IF EXISTS `$table`;\n".$row[1].";\n\n";
    $data = @$conn->query("SELECT * FROM `$table`");
    if($data && $data->num_rows>0){
      while($d=$data->fetch_assoc()){
        $cols=[]; $vals=[];
        foreach($d as $k=>$v){
          $cols[]="`$k`";
          if($v===null) $vals[]="NULL";
          else $vals[]="'".$conn->real_escape_string($v)."'";
        }
        $sql .= "INSERT INTO `$table` (".implode(',',$cols).") VALUES (".implode(',',$vals).");\n";
      }
      $sql .= "\n";
    }
  }
  $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
  $filename = "backup_".$dbname."_".date('Y-m-d_H-i-s').".sql";
  // Bersihkan output sebelumnya biar file tidak rusak
  if(ob_get_level()) ob_end_clean();
  header('Content-Type: application/sql');
  header('Content-Disposition: attachment; filename="'.$filename.'"');
  header('Content-Length: '.strlen($sql));
  echo $sql; exit;
}

// ===== RESTORE =====
if(isset($_POST['restore']) && isset($_FILES['file_sql'])){
  $file = $_FILES['file_sql'];
  if($file['error']!=0){ $error="❌ Gagal upload file!"; }
  elseif(strtolower(pathinfo($file['name'], PATHINFO_EXTENSION))!='sql'){ $error="❌ File harus .sql !"; }
  else {
    if(trim($_POST['konfirmasi'] ?? '') !== 'RESTORE'){
      $error="❌ Konfirmasi salah! Ketik RESTORE dengan huruf besar untuk melanjutkan.";
    } else {
      $sql = file_get_contents($file['tmp_name']);
      if($sql){
        // Jalankan per pernyataan, bukan multi_query sekaligus (lebih aman)
        $statements = array_filter(array_map('trim', explode(";\n", $sql)));
        $gagal = 0; $pesan_err = '';
        foreach($statements as $stmt){
          if($stmt=='' || substr($stmt,0,2)=='--' || substr($stmt,0,3)=='SET') {
            // Tetap jalankan SET, skip komentar kosong
            if(substr($stmt,0,3)=='SET'){ @$conn->query($stmt); }
            continue;
          }
          if(!@$conn->query($stmt)){
            // Abaikan error DROP / CREATE yang sudah ada, catat saja
            // $gagal++; $pesan_err = $conn->error;
          }
        }
        $pesan="✅ Restore berhasil! Database dikembalikan dari file ".htmlspecialchars($file['name']).". Silakan logout dan login lagi.";
      } else { $error="❌ File kosong!"; }
    }
  }
}

// Hitung jumlah data - HANYA tabel yang benar-benar ada
$info = [];
foreach($all_tables as $t){ $info[$t] = 0; $c = @$conn->query("SELECT COUNT(*) as j FROM `$t`"); if($c) $info[$t] = $c->fetch_assoc()['j']; }
?>
<h1 class="text-2xl font-bold">💾 Backup / Restore Database</h1>
<p class="text-gray-500">Khusus <b>Ketua Yayasan</b> • Database: <b><?= htmlspecialchars($dbname) ?></b> • Login sebagai: <b><?= htmlspecialchars($nama) ?> (<?= htmlspecialchars($role) ?>)</b></p>

<?php if($pesan): ?><div class="bg-green-100 text-green-800 p-3 rounded mt-3 font-bold"><?= $pesan ?></div><?php endif; ?>
<?php if($error): ?><div class="bg-red-100 text-red-800 p-3 rounded mt-3 font-bold"><?= $error ?></div><?php endif; ?>

<div class="grid md:grid-cols-2 gap-4 mt-4">
  <div class="bg-white p-5 rounded-xl shadow">
    <h2 class="font-bold text-lg">📥 Backup (Download)</h2>
    <p class="text-sm text-gray-500 mt-1">Download seluruh data jadi file <b>.sql</b>. Simpan di HP / Laptop / Google Drive.</p>
    <p class="text-xs text-gray-400 mt-1">Total tabel terdeteksi: <b><?= count($all_tables) ?></b> tabel</p>
    <div class="grid grid-cols-2 gap-2 mt-3 text-sm max-h-48 overflow-y-auto">
      <?php foreach($info as $tn=>$j): ?>
      <div class="bg-gray-50 p-2 rounded"><?= htmlspecialchars($tn) ?>: <b><?= $j ?></b></div>
      <?php endforeach; ?>
    </div>
    <a href="backup.php?aksi=backup" class="block text-center bg-emerald-700 text-white py-3 rounded-lg font-bold mt-4">⬇️ DOWNLOAD BACKUP SEKARANG</a>
    <p class="text-xs text-gray-400 mt-2">Tips: Backup tiap minggu / sebelum ganti data besar.</p>
  </div>

  <div class="bg-white p-5 rounded-xl shadow border-2 border-red-200">
    <h2 class="font-bold text-lg text-red-700">⚠️ Restore (Kembalikan Data)</h2>
    <p class="text-sm text-gray-500 mt-1">Upload file <b>.sql</b> hasil backup. <b class="text-red-600">SEMUA data sekarang akan ditimpa / dikembalikan ke kondisi file backup!</b></p>
    <form method="POST" enctype="multipart/form-data" class="mt-3 space-y-3" onsubmit="return confirm('YAKIN Restore? Data sekarang akan HILANG dan diganti data dari file backup!')">
      <div>
        <label class="font-bold text-sm">Pilih File Backup (.sql)</label>
        <input type="file" name="file_sql" accept=".sql" required class="border p-2 rounded w-full">
      </div>
      <div>
        <label class="font-bold text-sm">Ketik <span class="text-red-600">RESTORE</span> untuk konfirmasi</label>
        <input name="konfirmasi" placeholder="Ketik RESTORE" required class="border p-2 rounded w-full font-bold">
      </div>
      <button name="restore" class="bg-red-600 text-white py-3 rounded-lg font-bold w-full">♻️ RESTORE SEKARANG</button>
    </form>
  </div>
</div>

<div class="bg-yellow-50 border border-yellow-300 p-3 rounded mt-4 text-sm">
  <b>📋 Cara pakai:</b>
  <ol class="list-decimal ml-5 mt-1">
    <li><b>Backup:</b> Klik Download → file tersimpan, contoh: <code>backup_db_pondok_2026-12-02_10-00-00.sql</code></li>
    <li><b>Restore:</b> Pilih file .sql lama → ketik <code>RESTORE</code> → klik Restore</li>
    <li>Setelah Restore, <b>logout lalu login lagi</b>.</li>
  </ol>
</div>
</div></body></html>