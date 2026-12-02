<?php
// asatid_proses.php - Semua proses simpan / hapus. Variabel $conn, $is_yayasan, $lembaga_saya sudah ada dari asatid.php
// ATURAN BARU: Kepala / Bendahara / Admin TIDAK BOLEH ditambah / dihapus lewat Data Asatid oleh SIAPAPUN.
// Hanya bisa diatur lewat Data Lembaga oleh Yayasan.

if(isset($_POST['tambah_jabatan'])){
  $aid=(int)$_POST['asatid_id_jabatan']; $lembaga=$_POST['lembaga_jabatan']; $jabatan=$_POST['jabatan_baru']; $tugas=$_POST['tugas_jabatan'];
  if(!$is_yayasan && $lembaga_saya!='') $lembaga = $lembaga_saya;
  // KUNCI 1: 3 jabatan dilindungi ditolak untuk SEMUA role di halaman Data Asatid
  if(jabatanDilindungi($jabatan)){
    echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Jabatan <b>$jabatan</b> tidak bisa ditambah dari Data Asatid! Silakan atur lewat <b>Data Lembaga</b> (hanya Yayasan).</div>";
  } elseif(!$is_yayasan && !guruMilikSaya($conn,$aid,$lembaga_saya,$is_yayasan)){
    echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Guru ini bukan guru lembaga Anda!</div>";
  } else {
    $cek=$conn->query("SELECT id FROM asatid_jabatan WHERE asatid_id=$aid AND lembaga='$lembaga' AND jabatan='$jabatan'");
    if($cek->num_rows>0){ echo "<div class='bg-yellow-100 p-3 rounded mb-3'>⚠️ Guru ini sudah punya jabatan $jabatan di $lembaga!</div>"; }
    else { $conn->query("INSERT INTO asatid_jabatan(asatid_id,lembaga,jabatan,tugas) VALUES($aid,'$lembaga','$jabatan','$tugas')"); $conn->query("UPDATE asatid SET lembaga='$lembaga', jabatan='$jabatan', tugas='$tugas' WHERE id=$aid"); echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ Jabatan baru ditambahkan: <b>$jabatan di $lembaga</b></div>"; }
  }
}
if(isset($_GET['hapus_jabatan'])){
  $jid=(int)$_GET['hapus_jabatan'];
  $cekJ=$conn->query("SELECT * FROM asatid_jabatan WHERE id=$jid")->fetch_assoc();
  // KUNCI 2: Hapus jabatan dilindungi ditolak untuk SEMUA role di halaman Data Asatid
  if($cekJ && jabatanDilindungi($cekJ['jabatan'])){
    echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Jabatan <b>{$cekJ['jabatan']}</b> tidak bisa dihapus dari Data Asatid! Silakan hapus / ganti lewat <b>Data Lembaga</b> (hanya Yayasan).</div>";
  } elseif(!$is_yayasan && (!$cekJ || $cekJ['lembaga']!=$lembaga_saya)){
    echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Jabatan ini bukan di lembaga Anda!</div>";
  } else {
    $conn->query("DELETE FROM asatid_jabatan WHERE id=$jid"); echo "<div class='bg-yellow-100 p-3 rounded mb-3'>🗑️ 1 jabatan dihapus. Gurunya tetap ada.</div>";
  }
}
if(isset($_GET['reset'])){
  $id=(int)$_GET['reset']; $conn->query("UPDATE asatid SET password='123456' WHERE id=$id");
  $d=$conn->query("SELECT username FROM asatid WHERE id=$id")->fetch_assoc();
  if($d && $d['username']!=''){ $hash=password_hash('123456',PASSWORD_DEFAULT); $conn->query("UPDATE users SET password='$hash' WHERE username='".$d['username']."'"); }
  echo "<div class='bg-amber-100 p-3 rounded mb-3'>🔑 Password di-reset jadi <b>123456</b></div>";
}
if($_SERVER['REQUEST_METHOD']=='POST' && !isset($_POST['tambah_jabatan'])){
  if(!empty($_POST['id']) && !$is_yayasan && guruPunyaJabatanDilindungi($conn,(int)$_POST['id'],$lembaga_saya)){
    echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Guru ini punya jabatan <b>Kepala / Bendahara / Admin</b>, hanya boleh diedit oleh <b>Yayasan</b>!</div>";
  } elseif(!empty($_POST['id']) && !$is_yayasan && !guruMilikSaya($conn,(int)$_POST['id'],$lembaga_saya,$is_yayasan)){
    echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Guru ini bukan guru lembaga Anda, tidak bisa diedit!</div>";
  } else {
  $nama=$_POST['nama']; $jk=$_POST['jenis_kelamin']; $tugas=$_POST['tugas']; $hp=$_POST['no_hp']; $alamat=$_POST['alamat']; $status=$_POST['status'];
  $status_kepegawaian=$_POST['status_kepegawaian'] ?? 'Induk';
  $username_input=trim($_POST['username']??''); $password_input=trim($_POST['password']??'');
  if(!empty($_POST['id'])){
    $id=(int)$_POST['id'];
    if($username_input=='') $username_input=buatUsername($nama,$conn,$id);
    $foto_baru = uploadFoto($_FILES['foto'] ?? null, $nama);
    $sql_foto=""; if($foto_baru!=''){ $lama=$conn->query("SELECT foto FROM asatid WHERE id=$id")->fetch_assoc()['foto']; if($lama && file_exists($lama)) unlink($lama); $sql_foto=", foto='$foto_baru'"; }
    $sql_pass=""; if($password_input!='') $sql_pass=", password='$password_input'";
    $conn->query("UPDATE asatid SET nama='$nama', jenis_kelamin='$jk', tugas='$tugas', no_hp='$hp', alamat='$alamat', status='$status', status_kepegawaian='$status_kepegawaian', username='$username_input' $sql_pass $sql_foto WHERE id=$id");
    $hash=$password_input!=''?password_hash($password_input,PASSWORD_DEFAULT):null;
    $cekU=$conn->query("SELECT id FROM users WHERE username='$username_input'");
    if($cekU->num_rows>0){ if($hash) $conn->query("UPDATE users SET nama='$nama', password='$hash' WHERE username='$username_input'"); else $conn->query("UPDATE users SET nama='$nama' WHERE username='$username_input'"); }
    elseif($password_input!=''){ $conn->query("INSERT INTO users(username,password,nama,role,lembaga) VALUES('$username_input','$hash','$nama','admin_mts','Belum Ditentukan')"); }
    echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ Data $nama diupdate!</div>";
  } else {
    $username_input=$username_input==''?buatUsername($nama,$conn):$username_input;
    if($password_input=='') $password_input='123456';
    $foto_baru = uploadFoto($_FILES['foto'] ?? null, $nama);
    $lembaga_baru = (!$is_yayasan && $lembaga_saya!='') ? $lembaga_saya : 'Belum Ditentukan';
    $conn->query("INSERT INTO asatid(nama,jenis_kelamin,lembaga,jabatan,tugas,no_hp,alamat,username,password,foto,status_kepegawaian,status) VALUES('$nama','$jk','$lembaga_baru','Guru','$tugas','$hp','$alamat','$username_input','$password_input','$foto_baru','$status_kepegawaian','$status')");
    $new_id=$conn->insert_id;
    $conn->query("INSERT INTO asatid_jabatan(asatid_id,lembaga,jabatan,tugas) VALUES($new_id,'$lembaga_baru','Guru','$tugas')");
    $hash=password_hash($password_input,PASSWORD_DEFAULT);
    $cekU=$conn->query("SELECT id FROM users WHERE username='$username_input'");
    if($cekU->num_rows==0){ $conn->query("INSERT INTO users(username,password,nama,role,lembaga) VALUES('$username_input','$hash','$nama','admin_mts','Belum Ditentukan')"); }
    echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ Guru $nama ditambah! Lembaga: <b>$lembaga_baru</b> | Username: <b>$username_input</b> | Password: <b>$password_input</b></div>";
  }
  }
}
if(isset($_GET['hapus'])){
  $id=(int)$_GET['hapus'];
  if(!$is_yayasan && guruPunyaJabatanDilindungi($conn,$id,$lembaga_saya)){
    echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Guru ini punya jabatan <b>Kepala / Bendahara / Admin</b>, hanya boleh dihapus oleh <b>Yayasan</b>!</div>";
  } elseif(!$is_yayasan && !guruMilikSaya($conn,$id,$lembaga_saya,$is_yayasan)){
    echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Guru ini bukan guru lembaga Anda, tidak bisa dihapus!</div>";
  } else {
    $d=$conn->query("SELECT username,foto FROM asatid WHERE id=$id")->fetch_assoc(); $conn->query("DELETE FROM asatid WHERE id=$id"); $conn->query("DELETE FROM asatid_jabatan WHERE asatid_id=$id"); if($d){ if($d['foto'] && file_exists($d['foto'])) unlink($d['foto']); if($d['username']!='') $conn->query("DELETE FROM users WHERE username='".$d['username']."'"); } echo "<div class='bg-yellow-100 p-3 rounded mb-3'>🗑️ Guru + Foto + Semua Jabatannya dihapus!</div>";
  }
}