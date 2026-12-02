<?php
// asatid_fungsi.php - Kumpulan fungsi, tidak ada HTML

function buatUsername($nama, $conn, $id_kecuali=0){
  $base = strtolower(trim(preg_replace('/[^a-z0-9]+/i','_', $nama), '_'));
  $u=$base; $i=1;
  while(true){ $cek=$conn->query("SELECT id FROM asatid WHERE username='$u' AND id!=$id_kecuali"); if($cek->num_rows==0) break; $i++; $u=$base.'_'.$i; }
  return $u;
}
function jabatanGuru($conn,$asatid_id){
  $arr=[]; $q=$conn->query("SELECT * FROM asatid_jabatan WHERE asatid_id=".(int)$asatid_id." ORDER BY id ASC");
  while($r=$q->fetch_assoc()) $arr[]=$r; return $arr;
}
function guruMilikSaya($conn, $asatid_id, $lembaga_saya, $is_yayasan){
  if($is_yayasan) return true;
  if($lembaga_saya=='') return false;
  $lem = $conn->real_escape_string($lembaga_saya);
  $q = $conn->query("SELECT id FROM asatid_jabatan WHERE asatid_id=".(int)$asatid_id." AND lembaga='$lem'");
  return $q && $q->num_rows > 0;
}
function jabatanDilindungi($jabatan){
  return in_array($jabatan, ['Kepala','Bendahara','Admin']);
}
function guruPunyaJabatanDilindungi($conn, $asatid_id, $lembaga_saya){
  $lem = $conn->real_escape_string($lembaga_saya);
  $q = $conn->query("SELECT id FROM asatid_jabatan WHERE asatid_id=".(int)$asatid_id." AND lembaga='$lem' AND jabatan IN ('Kepala','Bendahara','Admin')");
  return $q && $q->num_rows > 0;
}
function uploadFoto($file, $nama){
  if(!isset($file) || $file['error']!=0 || $file['size']==0) return '';
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  if(!in_array($ext, ['jpg','jpeg','png','webp'])) return '';
  if($file['size'] > 2*1024*1024) return '';
  $nama_file = 'guru_'.time().'_'.preg_replace('/[^a-z0-9]+/i','_', $nama).'.'.$ext;
  if(move_uploaded_file($file['tmp_name'], 'uploads/asatid/'.$nama_file)) return 'uploads/asatid/'.$nama_file;
  return '';
}
// Daftar jabatan - biar kalau mau nambah jabatan baru, edit di sini saja, tidak ubek-ubek asatid.php
function daftarJabatanYayasan(){
  return ['Kepala','Wakil Kepala','Bendahara','Admin','Guru','Wali Kelas','Waka Kurikulum','Waka Humas','Waka Kesiswaan','Guru BK','Staf Tata Usaha','Pembina Extra','Staf Perpustakaan','Satpam','Petugas Kebersihan','Pengasuh'];
}
function daftarJabatanLembaga(){
  return ['Guru','Wali Kelas','Waka Kurikulum','Waka Humas','Waka Kesiswaan','Wakil Kepala','Guru BK','Staf Tata Usaha','Pembina Extra','Staf Perpustakaan','Satpam','Petugas Kebersihan','Pengasuh'];
}
// ===== BARU: Daftar jabatan untuk menu DATA ASATID =====
// Kepala / Bendahara / Admin TIDAK ADA di sini untuk SIAPAPUN (Yayasan & Admin Lembaga juga tidak bisa).
// 3 jabatan itu HANYA bisa diatur lewat DATA LEMBAGA oleh Yayasan.
function daftarJabatanAsatid(){
  return ['Guru','Wakil Kepala','Wali Kelas','Waka Kurikulum','Waka Humas','Waka Kesiswaan','Guru BK','Staf Tata Usaha','Pembina Extra','Staf Perpustakaan','Satpam','Petugas Kebersihan','Pengasuh'];
}