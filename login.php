<?php session_start();
include_once 'config/koneksi.php';
$pesan='';

// ===== FUNGSI BANTU: Ubah Lembaga + Jabatan jadi kode role =====
function buat_kode_role($lembaga, $jabatan){
  $lembaga = trim((string)$lembaga);
  $jabatan = strtolower(trim((string)$jabatan));
  $upper = strtoupper($lembaga);

  // PRIORITAS 1: KETUA YAYASAN -> SELALU 'yayasan', jangan jadi ketua_mts
  if(strpos($jabatan,'ketua')!==false){
    if(strpos($upper,'YAYASAN')!==false || strpos($upper,'KUN')!==false || strpos($upper,'FAYAKUN')!==false || strpos($upper,'PONDOK')!==false || strpos($upper,'YAY')!==false || $lembaga=='' || $lembaga=='-'){
      return 'yayasan';
    }
  }
  // PRIORITAS 2: Kalau lembaganya memang Yayasan (jabatan apapun) -> yayasan
  if(strpos($upper,'YAYASAN')!==false || strpos($upper,'KUN FAYAKUN')!==false || $upper=='KUNFAYAKUN'){
    return 'yayasan';
  }

  // ===== PERBAIKAN: Kenali kode ber-suffix seperti MTs-kafa / MA-kafa / MI-kafa =====
  // Kalau lembaganya sudah "MTs-kafa", suffix-nya tetap "mts-kafa" (bukan jadi "mts" saja),
  // biar nyambung dengan role lama di tabel users: admin_mts-kafa
  if(preg_match('/^(RA|TK|SD|SMP|SMA|SMK|MI|MTS|MA|ULA|WUSTHA|EKSTRA)[-_ ]/i', $lembaga, $m)){
    $suffix = strtolower($m[1].substr($lembaga, strlen($m[1])));
    $suffix = strtolower(str_replace(' ','_',$suffix));
    // Normalisasi MTS -> mts
    $suffix = preg_replace('/^mts/i','mts',$suffix);
    if(strpos($jabatan,'kepala')!==false) return 'kepala_'.$suffix;
    if(strpos($jabatan,'bendahara')!==false) return 'bendahara_'.$suffix;
    if(strpos($jabatan,'ketua')!==false) return 'ketua_'.$suffix;
    return 'admin_'.$suffix;
  }

  $map = ['RA'=>'ra','TK'=>'tk','SD'=>'sd','SMP'=>'smp','SMA'=>'sma','SMK'=>'smk','MI'=>'mi','MTs'=>'mts','MA'=>'ma','ULA'=>'ula','WUSTHA'=>'wustha','EKSTRA'=>'ekstra'];
  if(isset($map[$lembaga])){ $suffix = $map[$lembaga]; }
  elseif(strpos($upper,'WUSTHA')!==false){ $suffix='wustha'; }
  elseif(strpos($upper,'MADRASAH ULA')!==false || $upper=='ULA'){ $suffix='ula'; }
  elseif(strpos($upper,'TSANAWIYAH')!==false || $upper=='MTS' || $upper=='MTS'){ $suffix='mts'; }
  elseif(strpos($upper,'ALIYAH')!==false || $upper=='MA'){ $suffix='ma'; }
  elseif(strpos($upper,'IBTIDAIYAH')!==false || $upper=='MI'){ $suffix='mi'; }
  elseif($upper=='RA'){ $suffix='ra'; }
  elseif($upper=='TK'){ $suffix='tk'; }
  elseif(strpos($upper,'EKSTRA')!==false){ $suffix='ekstra'; }
  elseif($lembaga=='70036407'){ $suffix='mts'; }
  else { $suffix = strtolower(str_replace(' ','_',$lembaga)); if($suffix=='') $suffix='mts'; }

  if(strpos($jabatan,'kepala')!==false) return 'kepala_'.$suffix;
  if(strpos($jabatan,'bendahara')!==false) return 'bendahara_'.$suffix;
  if(strpos($jabatan,'ketua')!==false) return 'ketua_'.$suffix;
  return 'admin_'.$suffix;
}

function ambil_semua_jabatan($conn, $asatid_id, $nama_asatid){
  $roles = [];
  // ===== SUMBER 1: asatid_jabatan (Guru + jabatan lain) =====
  $q = @$conn->query("SELECT * FROM asatid_jabatan WHERE asatid_id=".((int)$asatid_id)." ORDER BY id ASC");
  if($q && $q->num_rows>0){
    while($j = $q->fetch_assoc()){
      $lembaga = $j['lembaga'] ?? $j['nama_lembaga'] ?? $j['jenjang'] ?? '';
      $jabatan = $j['jabatan'] ?? $j['role'] ?? $j['posisi'] ?? $j['sebagai'] ?? 'Admin';
      if(trim($lembaga)==='' && strpos(strtolower($jabatan),'ketua')===false) continue;
      if(trim($lembaga)==='') $lembaga = 'Yayasan';
      $kode = buat_kode_role($lembaga, $jabatan);
      if($kode=='yayasan') $label='Ketua Yayasan';
      else $label=ucfirst($jabatan).' '.$lembaga;
      $roles[] = ['role'=>$kode,'jabatan'=>ucfirst($jabatan),'lembaga'=>($kode=='yayasan'?'Yayasan':$lembaga),'label'=>$label];
    }
  }
  // ===== PERBAIKAN BUG UTAMA: SUMBER 2 SELALU DICEK, TIDAK HANYA KALAU $roles KOSONG =====
  // Jabatan Kepala / Bendahara / Admin yang ditugaskan lewat Data Lembaga
  // harus tetap masuk walau orangnya sudah punya jabatan Guru di asatid_jabatan.
  // Ini yang bikin Kosim & Ali kehilangan Admin-nya: dulu kalau sudah ada Guru, blok ini tidak jalan.
  if(trim($nama_asatid)!==''){
    $nama_esc = $conn->real_escape_string($nama_asatid);
    $ql = @$conn->query("SELECT kode, nama, jenjang, kepala, bendahara, admin_lembaga FROM lembaga WHERE kepala='$nama_esc' OR bendahara='$nama_esc' OR admin_lembaga='$nama_esc'");
    if($ql){
      while($row = $ql->fetch_assoc()){
        // Pakai KODE lembaga kalau ada (misal MTs-kafa), baru fallback ke jenjang / nama
        $lem_key = trim($row['kode'] ?? '');
        if($lem_key=='') $lem_key = trim($row['jenjang'] ?? '');
        if($lem_key=='') $lem_key = trim($row['nama'] ?? '');
        if(trim($row['kepala'] ?? '')==$nama_asatid) $roles[] = ['role'=>buat_kode_role($lem_key,'Kepala'),'jabatan'=>'Kepala','lembaga'=>$lem_key,'label'=>'Kepala '.$lem_key];
        if(trim($row['bendahara'] ?? '')==$nama_asatid) $roles[] = ['role'=>buat_kode_role($lem_key,'Bendahara'),'jabatan'=>'Bendahara','lembaga'=>$lem_key,'label'=>'Bendahara '.$lem_key];
        if(trim($row['admin_lembaga'] ?? '')==$nama_asatid) $roles[] = ['role'=>buat_kode_role($lem_key,'Admin'),'jabatan'=>'Admin','lembaga'=>$lem_key,'label'=>'Admin '.$lem_key];
      }
    }
  }
  $unik = []; $hasil = [];
  foreach($roles as $r){ $k=$r['role'].'|'.$r['lembaga']; if(!isset($unik[$k])){ $unik[$k]=1; $hasil[]=$r; } }
  // Urutan: Yayasan PALING ATAS, baru Kepala, Ketua, Bendahara, Admin, Guru paling bawah
  usort($hasil, function($a,$b){
    if($a['role']=='yayasan' && $b['role']!='yayasan') return -1;
    if($b['role']=='yayasan' && $a['role']!='yayasan') return 1;
    $bobot = ['Kepala'=>1,'Ketua'=>1,'Bendahara'=>2,'Admin'=>3,'Guru'=>9];
    return ($bobot[$a['jabatan']]??9) <=> ($bobot[$b['jabatan']]??9);
  });
  return $hasil;
}

if($_SERVER['REQUEST_METHOD']=='POST'){
  $u = trim($_POST['username'] ?? '');
  $p = trim($_POST['password'] ?? '');
  $login_ok = false;

  // ===== 1. LOGIN VIA TABEL USERS =====
  $u_esc = $conn->real_escape_string($u);
  $q = $conn->query("SELECT * FROM users WHERE username='$u_esc'");
  if($q && $q->num_rows>0){
    $user = $q->fetch_assoc();
    if(password_verify($p, $user['password']) || $p == ($user['password'] ?? '')){
      $role_users = $user['role'] ?? '';
      $_SESSION['user_id']=$user['id']; $_SESSION['username']=$user['username']; $_SESSION['nama']=$user['nama']; $_SESSION['role']=$role_users; $_SESSION['lembaga']=$user['lembaga'] ?? '';
      if($role_users=='yayasan' || $role_users=='ketua_yayasan' || $role_users=='admin_pondok'){
        $_SESSION['role']='yayasan';
        $_SESSION['lembaga']='Yayasan';
        $_SESSION['active_role']='yayasan';
        $_SESSION['active_jabatan']='Ketua';
        $_SESSION['active_lembaga']='Yayasan';
        $cek_asatid = @$conn->query("SELECT * FROM asatid WHERE username='$u_esc' LIMIT 1");
        if($cek_asatid && $cek_asatid->num_rows>0){
          $a = $cek_asatid->fetch_assoc();
          $roles = ambil_semua_jabatan($conn, $a['id'], $a['nama']);
          $ada_yayasan = false; foreach($roles as $r){ if($r['role']=='yayasan') $ada_yayasan=true; }
          if(!$ada_yayasan) array_unshift($roles, ['role'=>'yayasan','jabatan'=>'Ketua','lembaga'=>'Yayasan','label'=>'Ketua Yayasan']);
          $_SESSION['roles'] = $roles;
        } else {
          $_SESSION['roles'] = [['role'=>'yayasan','jabatan'=>'Ketua','lembaga'=>'Yayasan','label'=>'Ketua Yayasan']];
        }
      } else {
        $cek_asatid = @$conn->query("SELECT * FROM asatid WHERE username='$u_esc' LIMIT 1");
        if($cek_asatid && $cek_asatid->num_rows>0){
          $a = $cek_asatid->fetch_assoc();
          $roles = ambil_semua_jabatan($conn, $a['id'], $a['nama']);
          if(!empty($roles)){
            $_SESSION['roles'] = $roles;
            $_SESSION['active_role'] = $roles[0]['role'];
            $_SESSION['active_jabatan'] = $roles[0]['jabatan'];
            $_SESSION['active_lembaga'] = $roles[0]['lembaga'];
            $_SESSION['role'] = $roles[0]['role'];
            $_SESSION['lembaga'] = $roles[0]['lembaga'];
          }
        }
      }
      $login_ok=true;
    }
  }

  // ===== 2. LOGIN VIA TABEL ASATID =====
  if(!$login_ok){
    $qa = $conn->query("SELECT * FROM asatid WHERE username='$u_esc' AND status='Aktif'");
    if($qa && $qa->num_rows>0){
      $a = $qa->fetch_assoc();
      if($p === $a['password']){
        $roles = ambil_semua_jabatan($conn, $a['id'], $a['nama']);
        if(empty($roles)){
          $j = $conn->query("SELECT * FROM asatid_jabatan WHERE asatid_id=".$a['id']." ORDER BY id DESC LIMIT 1")->fetch_assoc();
          $lembaga = $j['lembaga'] ?? $a['lembaga'] ?? '';
          $roles = [['role'=>buat_kode_role($lembaga,'Admin'),'jabatan'=>'Admin','lembaga'=>$lembaga,'label'=>'Admin '.$lembaga]];
        }
        $aktif = $roles[0];
        $role = $aktif['role'];
        $lembaga = $aktif['lembaga'];
        $_SESSION['user_id']=$a['id']; $_SESSION['username']=$a['username']; $_SESSION['nama']=$a['nama']; $_SESSION['role']=$role; $_SESSION['lembaga']=$lembaga;
        $_SESSION['roles']=$roles;
        $_SESSION['active_role']=$aktif['role'];
        $_SESSION['active_jabatan']=$aktif['jabatan'];
        $_SESSION['active_lembaga']=$aktif['lembaga'];
        $hash = password_hash($p, PASSWORD_DEFAULT);
        $cekU = $conn->query("SELECT id FROM users WHERE username='$u_esc'");
        if($cekU && $cekU->num_rows>0) $conn->query("UPDATE users SET password='$hash', nama='".$conn->real_escape_string($a['nama'])."' WHERE username='$u_esc'");
        else $conn->query("INSERT INTO users(username,password,nama,role,lembaga) VALUES('$u_esc','$hash','".$conn->real_escape_string($a['nama'])."','".$conn->real_escape_string($role)."','".$conn->real_escape_string($lembaga)."')");
        $login_ok=true;
      }
    }
  }
  if($login_ok){ header("Location: dashboard.php"); exit; }
  else $pesan="❌ Username / Password salah!";
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login - KUN FAYAKUN</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-emerald-900 min-h-screen flex items-center justify-center p-4">
<div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
  <div class="text-center"><div class="text-4xl">🕌</div><h1 class="text-2xl font-bold mt-2">KUN FAYAKUN</h1><p class="text-gray-500 text-sm">Yayasan KUNFAYAKUN</p></div>
  <?php if($pesan): ?><div class="bg-red-100 text-red-800 p-3 rounded mt-4 text-sm font-bold"><?= $pesan ?></div><?php endif; ?>
  <form method="POST" class="space-y-3 mt-4">
    <div><label class="font-bold text-sm">Username</label><input name="username" required placeholder="Contoh: mohammad_kosim" class="border p-3 rounded w-full mt-1"></div>
    <div><label class="font-bold text-sm">Password</label><input type="password" name="password" required placeholder="Password" class="border p-3 rounded w-full mt-1"></div>
    <button class="w-full bg-emerald-700 text-white p-3 rounded font-bold">🔐 MASUK</button>
  </form>
  <a href="index.php" class="block text-center mt-3 bg-gray-100 hover:bg-gray-200 text-gray-700 p-3 rounded font-bold text-sm">← Kembali ke Halaman Utama</a>
</div>
</body></html>