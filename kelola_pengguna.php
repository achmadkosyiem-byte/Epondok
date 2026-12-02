<?php include 'header.php';

if(isset($_GET['hapus'])){
  $id = (int)$_GET['hapus'];
  if($id != ($_SESSION['user_id'] ?? 0)){
    $conn->query("DELETE FROM users WHERE id=$id");
    echo "<div class='bg-yellow-100 p-3 rounded mb-3'>🗑️ Pengguna berhasil dihapus!</div>";
  } else { echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Tidak bisa hapus akun sendiri!</div>"; }
}

// TAMBAH PENGGUNA
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['aksi']) && $_POST['aksi']=='tambah'){
  $u = $_POST['username']; $p = password_hash($_POST['password'], PASSWORD_DEFAULT); $nm = $_POST['nama']; $role = $_POST['role']; $lem = $_POST['lembaga'];
  $cek = $conn->query("SELECT id FROM users WHERE username='$u'");
  if($cek->num_rows > 0){ echo "<div class='bg-red-100 p-3 rounded mb-3'>❌ Username <b>$u</b> sudah dipakai!</div>"; }
  else { $conn->query("INSERT INTO users(username,password,nama,role,lembaga) VALUES('$u','$p','$nm','$role','$lem')"); echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ Akun $nm berhasil dibuat!</div>"; }
}

// EDIT PENGGUNA - GANTI ROLE
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['aksi']) && $_POST['aksi']=='edit'){
  $id = (int)$_POST['id']; $nm = $_POST['nama']; $role = $_POST['role']; $lem = $_POST['lembaga'];
  $conn->query("UPDATE users SET nama='$nm', role='$role', lembaga='$lem' WHERE id=$id");
  // Jika ganti password diisi, update juga passwordnya
  if(!empty($_POST['password'])){
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("UPDATE users SET password='$p' WHERE id=$id");
  }
  echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ Data <b>$nm</b> berhasil diupdate! Role baru: <b>$role</b></div>";
}

$tab = $_GET['tab'] ?? 'semua';
$roles = ['yayasan'=>'🏛️ Yayasan','admin_pondok'=>'🕌 Pondok','admin_mi'=>'📗 MI','admin_mts'=>'📘 MTs','admin_ma'=>'📙 MA','admin_ula'=>'📖 Ula','admin_wustha'=>'📖 Wustha','admin_ekstra'=>'⚽ Ekstra'];
$where = ($tab != 'semua' && isset($roles[$tab])) ? "WHERE role='$tab'" : "";
$list = $conn->query("SELECT * FROM users $where ORDER BY nama ASC");
$hitung = []; $q = $conn->query("SELECT role, COUNT(*) as jml FROM users GROUP BY role");
while($r=$q->fetch_assoc()) $hitung[$r['role']] = $r['jml'];
$total = array_sum($hitung);
?>

<div class="flex justify-between items-center flex-wrap gap-2">
  <h1 class="text-2xl font-bold">👤 Kelola Pengguna</h1>
  <button onclick="document.getElementById('popupTambah').classList.remove('hidden')" class="bg-emerald-700 text-white px-5 py-3 rounded-xl font-bold shadow">➕ Tambah Pengguna</button>
</div>

<div class="flex gap-2 mt-4 flex-wrap">
  <a href="?tab=semua" class="px-4 py-2 rounded-full text-sm font-bold <?= $tab=='semua'?'bg-emerald-700 text-white shadow':'bg-white' ?>">📋 Semua (<?= $total ?>)</a>
  <?php foreach($roles as $key=>$label): ?>
  <a href="?tab=<?= $key ?>" class="px-4 py-2 rounded-full text-sm font-bold <?= $tab==$key?'bg-emerald-700 text-white shadow':'bg-white' ?>"><?= $label ?> (<?= $hitung[$key] ?? 0 ?>)</a>
  <?php endforeach; ?>
</div>

<div class="bg-white rounded-xl shadow mt-3 overflow-x-auto">
<table class="w-full text-sm">
<tr class="bg-emerald-800 text-white"><th class="p-4 text-left">Nama</th><th class="p-4">Username</th><th class="p-4">Role</th><th class="p-4">Lembaga</th><th class="p-4">Aksi</th></tr>
<?php if($list->num_rows==0): ?><tr><td colspan="5" class="p-6 text-center text-gray-500">Belum ada pengguna di kategori ini.</td></tr><?php endif; ?>
<?php while($r=$list->fetch_assoc()): ?>
<tr class="border-b hover:bg-gray-50"><td class="p-4 font-bold"><?= e($r['nama']) ?></td><td class="p-4 text-center"><?= e($r['username']) ?></td><td class="p-4 text-center"><span class="bg-emerald-100 text-emerald-800 px-2 py-1 rounded-full text-xs font-bold"><?= e($r['role']) ?></span></td><td class="p-4 text-center"><?= e($r['lembaga']) ?></td>
<td class="p-4 text-center whitespace-nowrap flex gap-1 justify-center">
<button onclick="bukaEdit('<?= $r['id'] ?>','<?= e($r['nama']) ?>','<?= e($r['role']) ?>','<?= e($r['lembaga']) ?>')" class="bg-blue-600 text-white px-3 py-2 rounded text-xs">✏️ Edit Role</button>
<a href="reset_password.php?id=<?= $r['id'] ?>" class="bg-amber-500 text-white px-3 py-2 rounded text-xs">🔑 Reset</a>
<a href="?tab=<?= $tab ?>&hapus=<?= $r['id'] ?>" onclick="return confirm('Yakin hapus <?= e($r['nama']) ?>?')" class="bg-red-600 text-white px-3 py-2 rounded text-xs">🗑️</a>
</td></tr>
<?php endwhile; ?>
</table>
</div>

<!-- POPUP TAMBAH -->
<div id="popupTambah" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" onclick="if(event.target==this) this.classList.add('hidden')">
  <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
    <div class="bg-emerald-800 text-white p-4 flex justify-between items-center"><h2 class="font-bold text-lg">➕ Tambah Pengguna Baru</h2><button onclick="document.getElementById('popupTambah').classList.add('hidden')" class="bg-red-600 w-8 h-8 rounded-full font-bold">✕</button></div>
    <form method="POST" class="p-4 space-y-3">
      <input type="hidden" name="aksi" value="tambah">
      <div><label class="font-bold text-sm">👤 Nama Lengkap *</label><input name="nama" required placeholder="Contoh: Ahmad Fauzi" class="border p-3 rounded w-full mt-1"></div>
      <div><label class="font-bold text-sm">🔑 Username Login *</label><input name="username" required placeholder="Contoh: admin_mts" class="border p-3 rounded w-full mt-1"></div>
      <div><label class="font-bold text-sm">🔒 Password *</label><input name="password" required placeholder="Contoh: mts123" class="border p-3 rounded w-full mt-1"></div>
      <div class="grid grid-cols-2 gap-2">
        <div><label class="font-bold text-sm">🎭 Role / Jabatan *</label><select name="role" class="border p-3 rounded w-full mt-1"><option value="admin_mts">Admin MTs</option><option value="admin_mi">Admin MI</option><option value="admin_ma">Admin MA</option><option value="admin_ula">Admin Ula</option><option value="admin_wustha">Admin Wustha</option><option value="admin_ekstra">Admin Ekstra</option><option value="admin_pondok">Admin Pondok</option><option value="yayasan">Yayasan</option></select></div>
        <div><label class="font-bold text-sm">🏫 Lembaga *</label><select name="lembaga" class="border p-3 rounded w-full mt-1"><option value="MTs">MTs</option><option value="MI">MI</option><option value="MA">MA</option><option value="ULA">ULA</option><option value="WUSTHA">WUSTHA</option><option value="EKSTRA">EKSTRA</option><option value="YAYASAN">YAYASAN</option></select></div>
      </div>
      <div class="flex gap-2 pt-2"><button type="button" onclick="document.getElementById('popupTambah').classList.add('hidden')" class="flex-1 bg-gray-200 p-3 rounded font-bold">Batal</button><button class="flex-1 bg-emerald-700 text-white p-3 rounded font-bold">✅ SIMPAN AKUN</button></div>
    </form>
  </div>
</div>

<!-- POPUP EDIT ROLE -->
<div id="popupEdit" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" onclick="if(event.target==this) this.classList.add('hidden')">
  <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
    <div class="bg-blue-700 text-white p-4 flex justify-between items-center"><h2 class="font-bold text-lg">✏️ Edit Pengguna & Ganti Role</h2><button onclick="document.getElementById('popupEdit').classList.add('hidden')" class="bg-red-600 w-8 h-8 rounded-full font-bold">✕</button></div>
    <form method="POST" class="p-4 space-y-3">
      <input type="hidden" name="aksi" value="edit">
      <input type="hidden" name="id" id="edit_id">
      <div><label class="font-bold text-sm">👤 Nama Lengkap</label><p class="text-xs text-gray-500">Bisa diubah namanya</p><input name="nama" id="edit_nama" required class="border p-3 rounded w-full mt-1"></div>
      <div><label class="font-bold text-sm">🎭 Ganti Role / Jabatan *</label><p class="text-xs text-gray-500">Pilih role baru, contoh: dari Admin MTs jadi Yayasan</p><select name="role" id="edit_role" class="border p-3 rounded w-full mt-1"><option value="yayasan">🏛️ Yayasan</option><option value="admin_pondok">🕌 Admin Pondok</option><option value="admin_mi">📗 Admin MI</option><option value="admin_mts">📘 Admin MTs</option><option value="admin_ma">📙 Admin MA</option><option value="admin_ula">📖 Admin Ula</option><option value="admin_wustha">📖 Admin Wustha</option><option value="admin_ekstra">⚽ Admin Ekstra</option></select></div>
      <div><label class="font-bold text-sm">🏫 Ganti Lembaga *</label><p class="text-xs text-gray-500">Sesuaikan dengan role barunya</p><select name="lembaga" id="edit_lembaga" class="border p-3 rounded w-full mt-1"><option value="YAYASAN">YAYASAN</option><option value="MI">MI</option><option value="MTs">MTs</option><option value="MA">MA</option><option value="ULA">ULA</option><option value="WUSTHA">WUSTHA</option><option value="EKSTRA">EKSTRA</option></select></div>
      <div><label class="font-bold text-sm">🔒 Ganti Password (Opsional)</label><p class="text-xs text-gray-500">Kosongkan saja kalau tidak mau ganti password</p><input name="password" placeholder="Kosongkan jika tidak diganti..." class="border p-3 rounded w-full mt-1"></div>
      <div class="flex gap-2 pt-2"><button type="button" onclick="document.getElementById('popupEdit').classList.add('hidden')" class="flex-1 bg-gray-200 p-3 rounded font-bold">Batal</button><button class="flex-1 bg-blue-700 text-white p-3 rounded font-bold">💾 SIMPAN PERUBAHAN</button></div>
    </form>
  </div>
</div>

<script>
function bukaEdit(id, nama, role, lembaga){
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_nama').value = nama;
  document.getElementById('edit_role').value = role;
  document.getElementById('edit_lembaga').value = lembaga;
  document.getElementById('popupEdit').classList.remove('hidden');
}
</script>

<?php include 'footer.php'; ?>