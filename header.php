<?php
if(session_status()==PHP_SESSION_NONE) session_start();
include_once 'config/koneksi.php';
if(!function_exists('require_login')){
  function require_login(){
    if(empty($_SESSION['user_id'])){ header("Location: login.php"); exit; }
  }
}
require_login();
if(!function_exists('e')){ function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); } }
if(!function_exists('cek_role')){
  function cek_role($roles){
    if(!in_array($_SESSION['role'] ?? '', (array)$roles)){
      die("<h2>⛔ Akses Ditolak!</h2><p>Role kamu: ".e($_SESSION['role']??'-')." tidak boleh buka halaman ini.</p><a href='dashboard.php'>← Kembali ke Dashboard</a>");
    }
  }
}
if(!function_exists('rupiah')){ function rupiah($n){ return 'Rp '.number_format($n,0,',','.'); } }
if(!function_exists('tgl_indo')){
  function tgl_indo($tgl){
    if(!$tgl || $tgl=='0000-00-00') return '-';
    $b=['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $p=explode('-',$tgl); return (int)$p[2].' '.$b[(int)$p[1]-1].' '.$p[0];
  }
}
$nama = $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Guru';
$role = $_SESSION['role'] ?? '';
$halaman = basename($_SERVER['PHP_SELF']);
function aktif($file){ global $halaman; return $halaman==$file ? 'bg-emerald-700 text-white' : 'text-emerald-100 hover:bg-emerald-700'; }

// ===== PERBAIKAN MULTI-ROLE: Kepala & Bendahara juga dikenali =====
$is_admin_lembaga = in_array($role, ['admin_ra','admin_tk','admin_sd','admin_smp','admin_sma','admin_smk','admin_mi','admin_mts','admin_ma','admin_ula','admin_wustha','admin_ekstra']) || (strpos($role,'kepala_')===0);
$is_kepala_lembaga = (strpos($role,'kepala_')===0);
$is_yayasan = in_array($role, ['yayasan','admin','superadmin','kepala','adminpondok','ketua_yayasan']);
$is_ketua_yayasan = ($role=='ketua_yayasan' || $role=='yayasan');
$is_bendahara = (strpos($role,'bendahara')!==false);
$is_guru = !$is_admin_lembaga && !$is_yayasan && !$is_bendahara;

$is_panitia_ppdb = false; $peran_panitia = '';
if(isset($conn)){
  $u = $conn->real_escape_string($_SESSION['username'] ?? '');
  $n = $conn->real_escape_string($_SESSION['nama'] ?? '');
  $aid_cek = 0;
  if($u!=''){ $r=@$conn->query("SELECT id FROM asatid WHERE username='$u' LIMIT 1"); if($r && $r->num_rows>0) $aid_cek=$r->fetch_assoc()['id']; }
  if(!$aid_cek && $n!=''){ $r=@$conn->query("SELECT id FROM asatid WHERE nama LIKE '%$n%' LIMIT 1"); if($r && $r->num_rows>0) $aid_cek=$r->fetch_assoc()['id']; }
  if($aid_cek>0){ $r=@$conn->query("SELECT peran FROM ppdb_panitia WHERE asatid_id=$aid_cek LIMIT 1"); if($r && $r->num_rows>0){ $is_panitia_ppdb=true; $peran_panitia=$r->fetch_assoc()['peran']; } }
}

// ===== DATA UNTUK PEMILIH ROLE DI KANAN ATAS =====
$roles_list = $_SESSION['roles'] ?? [];
$active_role = $_SESSION['active_role'] ?? $role;
$active_lembaga = $_SESSION['active_lembaga'] ?? ($_SESSION['lembaga'] ?? '');
$active_label = $active_role;
foreach($roles_list as $rl){ if($rl['role']==$active_role && $rl['lembaga']==$active_lembaga){ $active_label = $rl['label']; break; } }
if($active_label==$active_role && $active_role=='yayasan') $active_label = 'Ketua Yayasan';
$current_url = $_SERVER['REQUEST_URI'] ?? 'dashboard.php';
$current_url = preg_replace('/[?&]switched=1/', '', $current_url);
?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>KUN FAYAKUN - Pondok</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  @media (max-width:768px){ #sidebar{ transform:translateX(-100%); transition:.3s; } #sidebar.buka{ transform:translateX(0); } }
</style>
</head>
<body class="bg-gray-100">
<div class="md:hidden bg-emerald-800 text-white p-3 flex justify-between items-center sticky top-0 z-50">
  <button onclick="document.getElementById('sidebar').classList.toggle('buka')" class="text-2xl">☰</button>
  <b>🕌 KUN FAYAKUN</b>
  <a href="logout.php" class="bg-red-600 px-2 py-1 rounded text-sm">Keluar</a>
</div>
<div class="flex min-h-screen">
<aside id="sidebar" class="w-64 bg-emerald-900 text-white fixed md:sticky top-0 h-screen z-40 flex flex-col shrink-0">
  <div class="p-4 text-center border-b border-emerald-700">
    <div class="text-4xl">🕌</div>
    <div class="font-bold text-lg leading-tight mt-1">KUN FAYAKUN</div>
    <div class="text-xs text-emerald-300">Yayasan KUNFAYAKUN</div>
  </div>

  <!-- KARTU NAMA DI ATAS MENU UTAMA SUDAH DIHAPUS DI V3 -->

  <div class="px-3 pt-3 text-xs text-emerald-400 font-bold">MENU UTAMA</div>
<nav class="p-3 space-y-1 flex-1 overflow-y-auto">
  <a href="dashboard.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('dashboard.php') ?>">🏠 Dashboard</a>
  <a href="profil.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('profil.php') ?>">👤 Profil Saya</a>

  <?php if($is_admin_lembaga): ?>
  <div class="pt-3 px-3 text-xs text-emerald-400 font-bold">ADMIN LEMBAGA<?= $is_kepala_lembaga ? ' / KEPALA' : '' ?></div>
  <a href="lembaga_saya.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('lembaga_saya.php') ?>">🏫 Lembaga Saya (<?= e($_SESSION['lembaga'] ?? '') ?>)</a>
  <a href="asatid.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('asatid.php') ?>">👥 Data Asatid</a>
  <a href="santri.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('santri.php') ?>">📚 Data Santri</a>
  <a href="ppdb_kelola.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('ppdb_kelola.php') ?>">📝 Kelola PPDB</a>
  <?php if($is_panitia_ppdb): ?><a href="ppdb_panitia.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('ppdb_panitia.php') ?>">📝 PPDB Saya (<?= e($peran_panitia) ?>)</a><?php endif; ?>
  <a href="jadwal.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('jadwal.php') ?>">🗓️ Jadwal</a>
  <a href="absensi.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('absensi.php') ?>">✅ Absensi</a>
  <a href="nilai.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('nilai.php') ?>">📝 Nilai</a>
  <?php endif; ?>

  <?php if($is_yayasan): ?>
  <div class="pt-3 px-3 text-xs text-emerald-400 font-bold">YAYASAN - AKSES PENUH</div>
  <a href="lembaga.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('lembaga.php') ?>">🏫 Data Lembaga</a>
  <a href="asatid.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('asatid.php') ?>">👥 Data Asatid (Semua Lembaga)</a>
  <a href="santri.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('santri.php') ?>">📚 Data Santri (Semua Lembaga)</a>
  <a href="ppdb_kelola.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('ppdb_kelola.php') ?>">📝 Kelola PPDB</a>
  <a href="jadwal.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('jadwal.php') ?>">🗓️ Jadwal</a>
  <a href="absensi.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('absensi.php') ?>">✅ Absensi</a>
  <a href="nilai.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('nilai.php') ?>">📝 Nilai</a>
  <a href="laporan.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('laporan.php') ?>">📊 Laporan Yayasan</a>
  <a href="keuangan.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('keuangan.php') ?>">💰 Keuangan (Semua Lembaga)</a>
  <a href="pengaturan.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('pengaturan.php') ?>">⚙️ Pengaturan</a>
  <a href="data_user.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('data_user.php') ?>">👤 Kelola User / Akun</a>
  <?php endif; ?>

  <?php if($is_ketua_yayasan): ?>
  <div class="pt-3 px-3 text-xs text-yellow-300 font-bold">KETUA YAYASAN</div>
  <a href="backup.php" class="block px-3 py-2.5 rounded-lg font-bold bg-yellow-500 text-black <?= $halaman=='backup.php'?'ring-2 ring-white':'' ?>">💾 Backup / Restore</a>
  <?php endif; ?>

  <?php if($is_bendahara): ?>
  <div class="pt-3 px-3 text-xs text-emerald-400 font-bold">BENDAHARA LEMBAGA</div>
  <a href="keuangan.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('keuangan.php') ?>">💰 Keuangan Lembaga</a>
  <?php if($is_panitia_ppdb): ?><a href="ppdb_panitia.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('ppdb_panitia.php') ?>">📝 PPDB Saya (<?= e($peran_panitia) ?>)</a><?php endif; ?>
  <?php endif; ?>

  <?php if($is_guru): ?>
  <div class="pt-3 px-3 text-xs text-emerald-400 font-bold">MENU GURU</div>
  <?php if($is_panitia_ppdb): ?><a href="ppdb_panitia.php" class="block px-3 py-2.5 rounded-lg font-bold <?= aktif('ppdb_panitia.php') ?>">📝 PPDB Saya (<?= e($peran_panitia) ?>)</a>
  <?php else: ?><p class="px-3 py-2 text-xs text-emerald-300">Kamu belum jadi panitia PPDB.<br>Menu lain disembunyikan.</p><?php endif; ?>
  <?php endif; ?>
</nav>
  <div class="p-3 border-t border-emerald-700">
    <a href="logout.php" class="block text-center bg-red-600 py-2 rounded-lg font-bold">🚪 Keluar</a>
  </div>
</aside>
<main class="flex-1 p-4 md:p-6 w-full min-w-0">

<!-- ===== BAR ATAS: ROLE AKTIF DI KANAN ATAS ===== -->
<div class="sticky top-0 z-30 -mx-4 md:-mx-6 -mt-4 md:-mt-6 mb-4 px-4 md:px-6 py-3 bg-gray-100/95 backdrop-blur border-b border-gray-200 flex justify-end items-center gap-2">
  <span class="hidden sm:block text-xs text-gray-500">Halo, <b class="text-gray-800"><?= e($nama) ?></b></span>
  <?php if(!empty($roles_list)): ?>
  <div class="relative" id="roleDropdownWrap">
    <button type="button" onclick="document.getElementById('roleDropdown').classList.toggle('hidden')" class="flex items-center gap-2 bg-emerald-800 hover:bg-emerald-700 text-white pl-3 pr-2 py-2 rounded-full text-sm font-bold shadow">
      <span class="w-6 h-6 rounded-full bg-white text-emerald-800 flex items-center justify-center text-xs">👤</span>
      <span><?= e($active_label) ?></span>
      <span class="text-xs">▾</span>
    </button>
    <div id="roleDropdown" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border overflow-hidden z-50">
      <div class="px-4 py-2 bg-gray-50 text-[11px] font-bold text-gray-500">GANTI ROLE — PILIH SALAH SATU:</div>
      <?php foreach($roles_list as $rr): $is_aktif = ($rr['role']==$active_role && $rr['lembaga']==$active_lembaga); ?>
      <a href="switch_role.php?role=<?= urlencode($rr['role']) ?>&lembaga=<?= urlencode($rr['lembaga']) ?>&return=<?= urlencode($current_url) ?>" onclick="try{sessionStorage.setItem('keep_scroll', String(window.scrollY||0));}catch(e){}" class="flex justify-between items-center px-4 py-3 text-sm font-bold hover:bg-emerald-50 <?= $is_aktif ? 'bg-emerald-50 text-emerald-800' : 'text-gray-800' ?>">
        <span><?= e($rr['label']) ?></span>
        <?php if($is_aktif): ?><span class="text-emerald-600">✅ Aktif</span><?php endif; ?>
      </a>
      <?php endforeach; ?>
      <a href="profil.php" class="block px-4 py-2.5 text-xs text-gray-500 hover:bg-gray-50 border-t">👤 Lihat Profil Saya →</a>
    </div>
  </div>
  <?php else: ?>
  <span class="bg-emerald-800 text-white px-3 py-2 rounded-full text-sm font-bold"><?= e($active_label) ?></span>
  <?php endif; ?>
</div>
<script>
// Tutup dropdown role kalau klik di luar
document.addEventListener('click', function(e){
  var wrap = document.getElementById('roleDropdownWrap');
  var dd = document.getElementById('roleDropdown');
  if(wrap && dd && !wrap.contains(e.target)) dd.classList.add('hidden');
});
// Habis ganti role, balikin posisi scroll ke tempat semula (tidak loncat ke atas)
(function(){
  try{
    var y = sessionStorage.getItem('keep_scroll');
    if(y !== null){
      var pos = parseInt(y, 10) || 0;
      if(pos > 0){ setTimeout(function(){ window.scrollTo(0, pos); }, 60); }
      sessionStorage.removeItem('keep_scroll');
    }
  }catch(e){}
})();
</script>