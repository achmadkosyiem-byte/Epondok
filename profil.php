<?php
include 'header.php';
$asatid_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? '';
$user_id = $_SESSION['user_id'] ?? 0;
$cek = $conn->query("SELECT id FROM asatid WHERE username='$username'");
if($cek && $cek->num_rows>0){ $asatid_id = $cek->fetch_assoc()['id']; }

$tab = $_GET['tab'] ?? 'identitas';
$mode = $_GET['mode'] ?? 'lihat';
$pesan = ''; $error = '';

if(isset($_POST['simpan_akun'])){
  $nama_baru = $conn->real_escape_string(trim($_POST['nama']));
  $username_baru = $conn->real_escape_string(trim($_POST['username']));
  $pass_baru = trim($_POST['password_baru'] ?? '');
  if($nama_baru=='' || $username_baru==''){ $error="❌ Nama dan Username tidak boleh kosong!"; $tab='akun'; $mode='edit'; }
  else {
    $cekU = $conn->query("SELECT id FROM users WHERE username='$username_baru' AND id != $user_id");
    if($cekU && $cekU->num_rows>0){ $error="❌ Username '$username_baru' sudah dipakai orang lain!"; $tab='akun'; $mode='edit'; }
    else {
      if($pass_baru!=''){ $pass_hash = password_hash($pass_baru, PASSWORD_DEFAULT); $conn->query("UPDATE users SET nama='$nama_baru', username='$username_baru', password='$pass_hash' WHERE id=$user_id"); }
      else { $conn->query("UPDATE users SET nama='$nama_baru', username='$username_baru' WHERE id=$user_id"); }
      $conn->query("UPDATE asatid SET nama='$nama_baru', username='$username_baru' WHERE id=$asatid_id");
      $conn->query("UPDATE asatid SET nama='$nama_baru', username='$username_baru' WHERE username='$username'");
      $_SESSION['nama']=$nama_baru; $_SESSION['username']=$username_baru; $username=$username_baru;
      $pesan="✅ Akun berhasil disimpan!"; $tab='akun'; $mode='lihat';
    }
  }
}
if(isset($_POST['simpan_identitas'])){
  $nik=$conn->real_escape_string($_POST['nik']); $tl=$conn->real_escape_string($_POST['tempat_lahir']);
  $tgl=$_POST['tanggal_lahir']; $jk=$_POST['jenis_kelamin']; $al=$conn->real_escape_string($_POST['alamat']);
  $hp=$conn->real_escape_string($_POST['no_hp']); $em=$conn->real_escape_string($_POST['email']); $st=$_POST['status_pernikahan'];
  if($asatid_id>0){
    $conn->query("INSERT INTO asatid_profil(asatid_id,nik,tempat_lahir,tanggal_lahir,jenis_kelamin,alamat,no_hp,email,status_pernikahan) VALUES($asatid_id,'$nik','$tl','$tgl','$jk','$al','$hp','$em','$st') ON DUPLICATE KEY UPDATE nik='$nik',tempat_lahir='$tl',tanggal_lahir='$tgl',jenis_kelamin='$jk',alamat='$al',no_hp='$hp',email='$em',status_pernikahan='$st'");
    $conn->query("UPDATE asatid SET no_hp='$hp' WHERE id=$asatid_id");
  }
  $pesan="✅ Identitas berhasil disimpan!"; $tab='identitas'; $mode='lihat';
}
if(isset($_POST['tambah_pendidikan'])){
  $j=$conn->real_escape_string($_POST['jenjang']); $s=$conn->real_escape_string($_POST['nama_sekolah']);
  $jur=$conn->real_escape_string($_POST['jurusan']); $tm=(int)$_POST['tahun_masuk']; $tl2=(int)$_POST['tahun_lulus'];
  $conn->query("INSERT INTO asatid_pendidikan(asatid_id,jenjang,nama_sekolah,jurusan,tahun_masuk,tahun_lulus) VALUES($asatid_id,'$j','$s','$jur',$tm,$tl2)");
  $pesan="✅ Riwayat pendidikan ditambahkan!"; $tab='pendidikan'; $mode='lihat';
}
if(isset($_GET['hapus_pendidikan'])){ $id=(int)$_GET['hapus_pendidikan']; $conn->query("DELETE FROM asatid_pendidikan WHERE id=$id AND asatid_id=$asatid_id"); $pesan="✅ Pendidikan dihapus!"; $tab='pendidikan'; $mode='lihat'; }
if(isset($_POST['tambah_keluarga'])){
  $hub=$_POST['hubungan']; $nm=$conn->real_escape_string($_POST['nama']); $tl=$conn->real_escape_string($_POST['tempat_lahir']);
  $tgl=$_POST['tanggal_lahir']; $pd=$conn->real_escape_string($_POST['pendidikan']); $pk=$conn->real_escape_string($_POST['pekerjaan']);
  $conn->query("INSERT INTO asatid_keluarga(asatid_id,hubungan,nama,tempat_lahir,tanggal_lahir,pendidikan,pekerjaan) VALUES($asatid_id,'$hub','$nm','$tl','$tgl','$pd','$pk')");
  $pesan="✅ Data keluarga ditambahkan!"; $tab='keluarga'; $mode='lihat';
}
if(isset($_GET['hapus_keluarga'])){ $id=(int)$_GET['hapus_keluarga']; $conn->query("DELETE FROM asatid_keluarga WHERE id=$id AND asatid_id=$asatid_id"); $pesan="✅ Data keluarga dihapus!"; $tab='keluarga'; $mode='lihat'; }

$asatid = $conn->query("SELECT * FROM asatid WHERE id=$asatid_id")->fetch_assoc();
$user_row = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
if(!$asatid){ $asatid=['nama'=>$user_row['nama']??'', 'username'=>$user_row['username']??'', 'no_hp'=>'']; }
else { if(!empty($user_row['nama'])) $asatid['nama']=$user_row['nama']; if(!empty($user_row['username'])) $asatid['username']=$user_row['username']; }
$profil = $conn->query("SELECT * FROM asatid_profil WHERE asatid_id=$asatid_id")->fetch_assoc() ?: [];
$list_pend = $conn->query("SELECT * FROM asatid_pendidikan WHERE asatid_id=$asatid_id ORDER BY tahun_lulus DESC");
$list_kel = $conn->query("SELECT * FROM asatid_keluarga WHERE asatid_id=$asatid_id ORDER BY FIELD(hubungan,'Istri','Suami','Anak','Ayah','Ibu','Saudara')");
function view($label,$val){ echo '<div class="border-b py-2"><div class="text-xs text-gray-500">'.$label.'</div><div class="font-bold">'.htmlspecialchars($val?:'-').'</div></div>'; }
?>
<h1 class="text-2xl font-bold">👤 Profil Saya</h1>
<p class="text-gray-500">Lengkapi identitas Anda, Ustadz/ah <b><?= htmlspecialchars($asatid['nama'] ?? '') ?></b> • Role: <b><?= htmlspecialchars($role) ?></b></p>
<?php if($pesan): ?><div class="bg-green-100 text-green-800 p-3 rounded mt-3 font-bold"><?= $pesan ?></div><?php endif; ?>
<?php if($error): ?><div class="bg-red-100 text-red-800 p-3 rounded mt-3 font-bold"><?= $error ?></div><?php endif; ?>

<div class="flex gap-2 mt-4 flex-wrap">
  <a href="profil.php?tab=akun&mode=lihat" class="px-4 py-2 rounded font-bold <?= $tab=='akun'?'bg-emerald-700 text-white':'bg-white' ?>">🔑 Akun</a>
  <a href="profil.php?tab=identitas&mode=lihat" class="px-4 py-2 rounded font-bold <?= $tab=='identitas'?'bg-emerald-700 text-white':'bg-white' ?>">🪪 Identitas</a>
  <a href="profil.php?tab=pendidikan&mode=lihat" class="px-4 py-2 rounded font-bold <?= $tab=='pendidikan'?'bg-emerald-700 text-white':'bg-white' ?>">🎓 Riwayat Pendidikan</a>
  <a href="profil.php?tab=keluarga&mode=lihat" class="px-4 py-2 rounded font-bold <?= $tab=='keluarga'?'bg-emerald-700 text-white':'bg-white' ?>">👨‍👩‍👧 Keluarga</a>
</div>

<?php if($tab=='akun'): ?>
<div class="bg-white p-5 rounded-xl shadow mt-3">
  <?php if($mode=='edit'): ?>
  <h2 class="font-bold mb-3">✏️ Edit Akun Login</h2>
  <form method="POST" class="grid md:grid-cols-2 gap-3">
    <div><label class="font-bold text-sm">Nama Lengkap *</label><input name="nama" required value="<?= htmlspecialchars($asatid['nama'] ?? '') ?>" class="border p-2 rounded w-full"></div>
    <div><label class="font-bold text-sm">Username *</label><input name="username" required value="<?= htmlspecialchars($asatid['username'] ?? '') ?>" class="border p-2 rounded w-full"></div>
    <div class="md:col-span-2"><label class="font-bold text-sm">Password Baru (kosongkan kalau tidak mau ganti)</label><input type="password" name="password_baru" placeholder="Isi kalau mau ganti password" class="border p-2 rounded w-full"></div>
    <div class="md:col-span-2 flex gap-2"><button name="simpan_akun" class="bg-emerald-700 text-white px-6 py-2 rounded font-bold flex-1">💾 SIMPAN</button><a href="profil.php?tab=akun&mode=lihat" class="bg-gray-200 px-6 py-2 rounded font-bold text-center flex-1">Batal</a></div>
  </form>
  <?php else: ?>
  <div class="flex justify-between items-center mb-2"><h2 class="font-bold">🔑 Akun Login</h2><a href="profil.php?tab=akun&mode=edit" class="bg-emerald-700 text-white px-4 py-2 rounded font-bold text-sm">✏️ Edit Akun</a></div>
  <div class="grid md:grid-cols-2 gap-3"><?php view('Nama Lengkap',$asatid['nama']??''); view('Username',$asatid['username']??''); view('Password','••••••••'); view('Role',$role); ?></div>
  <p class="text-xs text-gray-400 mt-3">Klik Edit Akun untuk mengubah nama, username, atau password.</p>
  <?php endif; ?>
</div>
<?php elseif($tab=='identitas'): ?>
<div class="bg-white p-5 rounded-xl shadow mt-3">
  <?php if($mode=='edit'): ?>
  <h2 class="font-bold mb-3">✏️ Edit Identitas</h2>
  <form method="POST" class="grid md:grid-cols-2 gap-3">
    <div><label class="font-bold text-sm">NIK / KTP</label><input name="nik" value="<?= htmlspecialchars($profil['nik'] ?? '') ?>" class="border p-2 rounded w-full"></div>
    <div><label class="font-bold text-sm">No. HP / WA</label><input name="no_hp" value="<?= htmlspecialchars($profil['no_hp'] ?? $asatid['no_hp'] ?? '') ?>" class="border p-2 rounded w-full"></div>
    <div><label class="font-bold text-sm">Tempat Lahir</label><input name="tempat_lahir" value="<?= htmlspecialchars($profil['tempat_lahir'] ?? '') ?>" class="border p-2 rounded w-full"></div>
    <div><label class="font-bold text-sm">Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="<?= $profil['tanggal_lahir'] ?? '' ?>" class="border p-2 rounded w-full"></div>
    <div><label class="font-bold text-sm">Jenis Kelamin</label><select name="jenis_kelamin" class="border p-2 rounded w-full"><option <?= ($profil['jenis_kelamin']??'')=='Laki-laki'?'selected':'' ?>>Laki-laki</option><option <?= ($profil['jenis_kelamin']??'')=='Perempuan'?'selected':'' ?>>Perempuan</option></select></div>
    <div><label class="font-bold text-sm">Status Pernikahan</label><select name="status_pernikahan" class="border p-2 rounded w-full"><?php foreach(['Belum Menikah','Menikah','Duda','Janda'] as $s): ?><option <?= ($profil['status_pernikahan']??'')==$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></div>
    <div><label class="font-bold text-sm">Email</label><input name="email" value="<?= htmlspecialchars($profil['email'] ?? '') ?>" class="border p-2 rounded w-full"></div>
    <div class="md:col-span-2"><label class="font-bold text-sm">Alamat Lengkap</label><textarea name="alamat" rows="3" class="border p-2 rounded w-full"><?= htmlspecialchars($profil['alamat'] ?? '') ?></textarea></div>
    <div class="md:col-span-2 flex gap-2"><button name="simpan_identitas" class="bg-emerald-700 text-white px-6 py-2 rounded font-bold flex-1">💾 SIMPAN</button><a href="profil.php?tab=identitas&mode=lihat" class="bg-gray-200 px-6 py-2 rounded font-bold text-center flex-1">Batal</a></div>
  </form>
  <?php else: ?>
  <div class="flex justify-between items-center mb-2"><h2 class="font-bold">🪪 Identitas</h2><a href="profil.php?tab=identitas&mode=edit" class="bg-emerald-700 text-white px-4 py-2 rounded font-bold text-sm">✏️ Edit Identitas</a></div>
  <div class="grid md:grid-cols-2 gap-x-6"><?php view('Nama Lengkap',$asatid['nama']??''); view('NIK / KTP',$profil['nik']??''); view('Tempat, Tanggal Lahir',trim(($profil['tempat_lahir']??'').', '.($profil['tanggal_lahir']??''),', ')); view('Jenis Kelamin',$profil['jenis_kelamin']??''); view('Status Pernikahan',$profil['status_pernikahan']??''); view('No. HP / WA',$profil['no_hp']??$asatid['no_hp']??''); view('Email',$profil['email']??''); ?><div class="md:col-span-2"><?php view('Alamat Lengkap',$profil['alamat']??''); ?></div></div>
  <?php endif; ?>
</div>
<?php elseif($tab=='pendidikan'): ?>
<div class="bg-white p-5 rounded-xl shadow mt-3">
  <div class="flex justify-between items-center mb-3"><h2 class="font-bold">🎓 Riwayat Pendidikan</h2><a href="profil.php?tab=pendidikan&mode=edit" class="bg-emerald-700 text-white px-4 py-2 rounded font-bold text-sm">➕ Tambah / Edit</a></div>
  <?php if($mode=='edit'): ?>
  <form method="POST" class="grid md:grid-cols-3 gap-3 bg-gray-50 p-3 rounded mb-4">
    <select name="jenjang" class="border p-2 rounded"><option>SD / MI</option><option>SMP / MTs</option><option>SMA / MA</option><option>Pondok Pesantren</option><option>D1</option><option>D2</option><option>D3</option><option>S1</option><option>S2</option><option>S3</option></select>
    <input name="nama_sekolah" required placeholder="Nama Sekolah / Kampus / Pondok" class="border p-2 rounded md:col-span-2">
    <input name="jurusan" placeholder="Jurusan" class="border p-2 rounded">
    <input type="number" name="tahun_masuk" placeholder="Tahun Masuk" class="border p-2 rounded">
    <input type="number" name="tahun_lulus" placeholder="Tahun Lulus" class="border p-2 rounded">
    <div class="md:col-span-3 flex gap-2"><button name="tambah_pendidikan" class="bg-emerald-700 text-white px-4 py-2 rounded font-bold flex-1">➕ SIMPAN PENDIDIKAN</button><a href="profil.php?tab=pendidikan&mode=lihat" class="bg-gray-200 px-4 py-2 rounded font-bold text-center flex-1">Selesai</a></div>
  </form>
  <?php endif; ?>
  <table class="w-full text-sm border"><tr class="bg-gray-100"><th class="border p-2 text-left">Jenjang</th><th class="border p-2 text-left">Sekolah</th><th class="border p-2">Tahun</th><?php if($mode=='edit'): ?><th class="border p-2">Aksi</th><?php endif; ?></tr>
  <?php if($list_pend) while($r=$list_pend->fetch_assoc()): ?><tr><td class="border p-2"><?= htmlspecialchars($r['jenjang']) ?></td><td class="border p-2"><?= htmlspecialchars($r['nama_sekolah']) ?> <span class="text-gray-500">(<?= htmlspecialchars($r['jurusan']) ?>)</span></td><td class="border p-2 text-center"><?= $r['tahun_masuk'] ?> - <?= $r['tahun_lulus'] ?></td><?php if($mode=='edit'): ?><td class="border p-2 text-center"><a href="profil.php?tab=pendidikan&hapus_pendidikan=<?= $r['id'] ?>" onclick="return confirm('Hapus?')" class="text-red-600 font-bold">🗑️ Hapus</a></td><?php endif; ?></tr><?php endwhile; ?>
  </table>
</div>
<?php elseif($tab=='keluarga'): ?>
<div class="bg-white p-5 rounded-xl shadow mt-3">
  <div class="flex justify-between items-center mb-3"><h2 class="font-bold">👨‍👩‍👧 Keluarga</h2><a href="profil.php?tab=keluarga&mode=edit" class="bg-emerald-700 text-white px-4 py-2 rounded font-bold text-sm">➕ Tambah / Edit</a></div>
  <?php if($mode=='edit'): ?>
  <form method="POST" class="grid md:grid-cols-3 gap-3 bg-gray-50 p-3 rounded mb-4">
    <select name="hubungan" class="border p-2 rounded"><option>Istri</option><option>Suami</option><option>Anak</option><option>Ayah</option><option>Ibu</option><option>Saudara</option></select>
    <input name="nama" required placeholder="Nama Lengkap" class="border p-2 rounded md:col-span-2">
    <input name="tempat_lahir" placeholder="Tempat Lahir" class="border p-2 rounded">
    <input type="date" name="tanggal_lahir" class="border p-2 rounded">
    <input name="pendidikan" placeholder="Pendidikan Terakhir" class="border p-2 rounded">
    <input name="pekerjaan" placeholder="Pekerjaan" class="border p-2 rounded md:col-span-2">
    <div class="md:col-span-3 flex gap-2"><button name="tambah_keluarga" class="bg-emerald-700 text-white px-4 py-2 rounded font-bold flex-1">➕ SIMPAN KELUARGA</button><a href="profil.php?tab=keluarga&mode=lihat" class="bg-gray-200 px-4 py-2 rounded font-bold text-center flex-1">Selesai</a></div>
  </form>
  <?php endif; ?>
  <table class="w-full text-sm border"><tr class="bg-gray-100"><th class="border p-2 text-left">Hubungan</th><th class="border p-2 text-left">Nama</th><th class="border p-2 text-left">Pekerjaan</th><?php if($mode=='edit'): ?><th class="border p-2">Aksi</th><?php endif; ?></tr>
  <?php if($list_kel) while($r=$list_kel->fetch_assoc()): ?><tr><td class="border p-2"><?= htmlspecialchars($r['hubungan']) ?></td><td class="border p-2"><?= htmlspecialchars($r['nama']) ?> <span class="text-gray-500">(<?= $r['tanggal_lahir'] ?>)</span></td><td class="border p-2"><?= htmlspecialchars($r['pekerjaan']) ?></td><?php if($mode=='edit'): ?><td class="border p-2 text-center"><a href="profil.php?tab=keluarga&hapus_keluarga=<?= $r['id'] ?>" onclick="return confirm('Hapus?')" class="text-red-600 font-bold">🗑️ Hapus</a></td><?php endif; ?></tr><?php endwhile; ?>
  </table>
</div>
<?php endif; ?>
</div></body></html>