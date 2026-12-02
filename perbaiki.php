<?php include 'header.php';
if(($_SESSION['role'] ?? '')!='yayasan' && ($_SESSION['role'] ?? '')!='admin_pondok'){ echo "Khusus Yayasan!"; exit; }
$map = ['MI'=>'admin_mi','MTs'=>'admin_mts','MA'=>'admin_ma','ULA'=>'admin_ula','WUSTHA'=>'admin_wustha','EKSTRA'=>'admin_ekstra','70036407'=>'admin_mts'];
$list = $conn->query("SELECT * FROM asatid WHERE status='Aktif'");
echo "<h1 class='text-2xl font-bold mb-3'>🔧 Perbaiki Akun Login Guru</h1><div class='bg-white p-4 rounded shadow'><table class='w-full text-sm'><tr class='bg-emerald-800 text-white'><th class='p-2 text-left'>Nama</th><th class='p-2'>Username</th><th class='p-2'>Password</th><th class='p-2'>Role Baru</th><th class='p-2'>Status</th></tr>";
while($a=$list->fetch_assoc()){
  $j = $conn->query("SELECT * FROM asatid_jabatan WHERE asatid_id=".$a['id']." ORDER BY id DESC LIMIT 1")->fetch_assoc();
  $lembaga = $j['lembaga'] ?? $a['lembaga'];
  $role = $map[$lembaga] ?? 'admin_mts';
  $hash = password_hash($a['password'], PASSWORD_DEFAULT);
  $cekU = $conn->query("SELECT id FROM users WHERE username='".$a['username']."'");
  if($cekU->num_rows>0) $conn->query("UPDATE users SET password='$hash', nama='".$a['nama']."', role='$role', lembaga='$lembaga' WHERE username='".$a['username']."'");
  else $conn->query("INSERT INTO users(username,password,nama,role,lembaga) VALUES('".$a['username']."','$hash','".$a['nama']."','$role','$lembaga')");
  echo "<tr class='border-b'><td class='p-2 font-bold'>".e($a['nama'])."</td><td class='p-2 text-center'>".e($a['username'])."</td><td class='p-2 text-center'>".e($a['password'])."</td><td class='p-2 text-center'>$role ($lembaga)</td><td class='p-2 text-center text-green-700 font-bold'>✅ Diperbaiki</td></tr>";
}
echo "</table></div><p class='mt-3 text-sm'>Sekarang coba logout lalu login lagi sebagai <b>mohammad_kosim / kosim123</b>. Kalau sudah bisa, <b>hapus file perbaiki_akun.php ini</b> biar aman.</p>";
include 'footer.php';