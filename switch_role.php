<?php
// SWITCH ROLE V2 - Ganti role, balik ke halaman yang sama, posisi scroll tetap
// FILE FULL - TIMPA SAJA
if(session_status()==PHP_SESSION_NONE) session_start();
if(empty($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$role_baru = trim($_GET['role'] ?? '');
$lembaga_baru = trim($_GET['lembaga'] ?? '');
$return = trim($_GET['return'] ?? 'dashboard.php');
// Cegah open redirect: hanya boleh balik ke file lokal di folder ini, tidak boleh ke http:// luar
if($return=='' || stripos($return,'http://')!==false || stripos($return,'https://')!==false || stripos($return,'//')===0){
  $return = 'dashboard.php';
}
// Pastikan role yang dipilih memang punya user ini
$boleh = false;
foreach(($_SESSION['roles'] ?? []) as $r){
  if($r['role']==$role_baru && $r['lembaga']==$lembaga_baru){ $boleh = true; break; }
}
if($boleh && $role_baru!==''){
  $_SESSION['role'] = $role_baru;
  $_SESSION['active_role'] = $role_baru;
  $_SESSION['active_lembaga'] = $lembaga_baru;
  $_SESSION['lembaga'] = $lembaga_baru;
  // Simpan jabatan aktif untuk header
  foreach(($_SESSION['roles'] ?? []) as $r){
    if($r['role']==$role_baru && $r['lembaga']==$lembaga_baru){
      $_SESSION['active_jabatan'] = $r['jabatan'] ?? '';
      break;
    }
  }
  // Tandai habis ganti role, biar halaman tujuan tahu (tidak perlu, tapi aman)
  $sep = (strpos($return, '?')!==false) ? '&' : '?';
  header("Location: ".$return.$sep."switched=1");
  exit;
}
// Kalau role tidak valid, balik ke halaman semula saja
header("Location: ".$return);
exit;