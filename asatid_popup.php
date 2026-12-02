<?php
// asatid_popup.php - Cuma popup + javascript. Variabel $is_yayasan, $lembaga_saya, $conn sudah ada dari asatid.php
?>
<!-- Popup Tambah / Edit Guru -->
<div id="popupAsatid" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" onclick="if(event.target==this) this.classList.add('hidden')">
  <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden max-h-[90vh] overflow-y-auto">
    <div class="bg-emerald-800 text-white p-4 flex justify-between items-center"><h2 id="judulPopup" class="font-bold text-lg">➕ Tambah Guru</h2><button onclick="document.getElementById('popupAsatid').classList.add('hidden')" class="bg-red-600 w-8 h-8 rounded-full font-bold">✕</button></div>
    <form method="POST" enctype="multipart/form-data" class="p-4 space-y-3">
      <input type="hidden" name="id" id="asatid_id">
      <div class="flex gap-3 items-center bg-gray-50 p-3 rounded-xl border">
        <img id="previewFoto" src="" class="w-20 h-20 rounded-full object-cover border-2 border-emerald-200 hidden">
        <div id="previewIcon" class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center text-3xl shrink-0">📸</div>
        <div class="flex-1">
          <label class="font-bold text-sm">📸 Foto Guru</label>
          <p class="text-xs text-gray-500">JPG / PNG, max 2MB</p>
          <input type="file" name="foto" id="asatid_foto" accept="image/*" onchange="previewGambar(this)" class="border p-2 rounded w-full mt-1 text-sm bg-white">
        </div>
      </div>
      <div><label class="font-bold text-sm">👤 Nama Lengkap Guru *</label><input name="nama" id="asatid_nama" required placeholder="Tulis Nama Guru..." class="border p-3 rounded w-full mt-1"></div>
      <div class="grid grid-cols-2 gap-2">
        <div><label class="font-bold text-sm">🧕 / 👳 Jenis Kelamin</label><select name="jenis_kelamin" id="asatid_jk" class="border p-3 rounded w-full mt-1"><option>Laki-laki</option><option>Perempuan</option></select></div>
        <div><label class="font-bold text-sm">📌 Status Aktif</label><select name="status" id="asatid_status" class="border p-3 rounded w-full mt-1"><option>Aktif</option><option>Nonaktif</option></select></div>
      </div>
      <div class="bg-teal-50 border border-teal-200 p-3 rounded-xl">
        <label class="font-bold text-sm">🏠 Status Kepegawaian *</label>
        <p class="text-xs text-gray-500">Induk = guru tetap pondok ini. Non Induk = guru bantu / dari luar / tidak tetap.</p>
        <div class="grid grid-cols-2 gap-2 mt-2">
          <label class="flex items-center gap-2 bg-white border p-3 rounded cursor-pointer"><input type="radio" name="status_kepegawaian" id="kepeg_induk" value="Induk" checked class="w-4 h-4"> <span class="text-sm font-bold">🏠 Induk</span></label>
          <label class="flex items-center gap-2 bg-white border p-3 rounded cursor-pointer"><input type="radio" name="status_kepegawaian" id="kepeg_non" value="Non Induk" class="w-4 h-4"> <span class="text-sm font-bold">🚶 Non Induk</span></label>
        </div>
      </div>
      <div class="bg-amber-50 border border-amber-200 p-3 rounded">
        <p class="font-bold text-sm">🔑 Akun Login Guru</p><p class="text-xs text-gray-500">Kosongkan, Username otomatis & Password jadi <b>123456</b></p>
        <div class="grid grid-cols-2 gap-2 mt-2">
          <div><label class="font-bold text-xs">Username</label><input name="username" id="asatid_username" placeholder="Otomatis: ahmad_fauzi" class="border p-3 rounded w-full mt-1"></div>
          <div><label class="font-bold text-xs">Password</label><input name="password" id="asatid_password" placeholder="Kosong = 123456" class="border p-3 rounded w-full mt-1"></div>
        </div>
      </div>
      <div><label class="font-bold text-sm">📝 Tugas / Keterangan</label><input name="tugas" id="asatid_tugas" placeholder="Contoh: Guru Fiqih" class="border p-3 rounded w-full mt-1"></div>
      <div><label class="font-bold text-sm">📱 No HP / WA</label><input name="no_hp" id="asatid_hp" placeholder="08..." class="border p-3 rounded w-full mt-1"></div>
      <div><label class="font-bold text-sm">📍 Alamat</label><textarea name="alamat" id="asatid_alamat" placeholder="Alamat..." class="border p-3 rounded w-full mt-1"></textarea></div>
      <div class="flex gap-2 pt-2"><button type="button" onclick="document.getElementById('popupAsatid').classList.add('hidden')" class="flex-1 bg-gray-200 p-3 rounded font-bold">Batal</button><button class="flex-1 bg-emerald-700 text-white p-3 rounded font-bold">💾 SIMPAN GURU</button></div>
    </form>
  </div>
</div>

<!-- Popup Tambah Jabatan -->
<div id="popupJabatan" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" onclick="if(event.target==this) this.classList.add('hidden')">
  <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
    <div class="bg-blue-700 text-white p-4 flex justify-between items-center"><h2 class="font-bold">➕ Tambah Jabatan</h2><button onclick="document.getElementById('popupJabatan').classList.add('hidden')" class="bg-red-600 w-8 h-8 rounded-full font-bold">✕</button></div>
    <form method="POST" class="p-4 space-y-3">
      <input type="hidden" name="tambah_jabatan" value="1">
      <input type="hidden" name="asatid_id_jabatan" id="jabatan_asatid_id">
      <div><label class="font-bold text-sm">👤 Guru</label><input id="jabatan_nama_guru" readonly class="border p-3 rounded w-full mt-1 bg-gray-100 font-bold"></div>
      <div><label class="font-bold text-sm">🏫 Lembaga *</label>
      <?php if($is_yayasan): ?>
      <select name="lembaga_jabatan" class="border p-3 rounded w-full mt-1"><?php $l3=$conn->query("SELECT kode,nama FROM lembaga"); while($l=$l3->fetch_assoc()): ?><option value="<?= $l['kode'] ?>"><?= $l['nama'] ?> (<?= $l['kode'] ?>)</option><?php endwhile; ?></select>
      <?php else: ?>
      <input type="hidden" name="lembaga_jabatan" value="<?= e($lembaga_saya) ?>"><input value="<?= e($lembaga_saya) ?> (terkunci)" disabled class="border p-3 rounded w-full mt-1 bg-gray-100 font-bold">
      <?php endif; ?>
      </div>
      <div><label class="font-bold text-sm">🎭 Jabatan *</label>
      <select name="jabatan_baru" class="border p-3 rounded w-full mt-1">
        <?php foreach(daftarJabatanAsatid() as $jb): ?>
        <option><?= $jb ?></option>
        <?php endforeach; ?>
      </select>
      <p class="text-xs text-red-600 font-bold mt-1">🔒 Kepala / Bendahara / Admin tidak ada di sini — hanya bisa diatur lewat Data Lembaga oleh Yayasan.</p>
      </div>
      <div><label class="font-bold text-sm">📝 Tugas / Keterangan</label><input name="tugas_jabatan" placeholder="Contoh: Wali Kelas 7A / Guru Fiqih" class="border p-3 rounded w-full mt-1"></div>
      <div class="flex gap-2 pt-2"><button type="button" onclick="document.getElementById('popupJabatan').classList.add('hidden')" class="flex-1 bg-gray-200 p-3 rounded font-bold">Batal</button><button class="flex-1 bg-blue-700 text-white p-3 rounded font-bold">💾 SIMPAN JABATAN</button></div>
    </form>
  </div>
</div>

<script>
function previewGambar(input){
  if(input.files && input.files[0]){
    var reader = new FileReader();
    reader.onload = function(e){ document.getElementById('previewFoto').src=e.target.result; document.getElementById('previewFoto').classList.remove('hidden'); document.getElementById('previewIcon').classList.add('hidden'); };
    reader.readAsDataURL(input.files[0]);
  }
}
function bukaTambah(){ document.getElementById('judulPopup').innerText='➕ Tambah Guru'; document.getElementById('asatid_id').value=''; document.getElementById('asatid_nama').value=''; document.getElementById('asatid_tugas').value=''; document.getElementById('asatid_hp').value=''; document.getElementById('asatid_alamat').value=''; document.getElementById('asatid_username').value=''; document.getElementById('asatid_password').value=''; document.getElementById('asatid_foto').value=''; document.getElementById('previewFoto').src=''; document.getElementById('previewFoto').classList.add('hidden'); document.getElementById('previewIcon').classList.remove('hidden'); document.getElementById('kepeg_induk').checked=true; }
function bukaEdit(id,nama,jk,tugas,hp,alamat,status,username,password,foto,kepeg){ document.getElementById('judulPopup').innerText='✏️ Edit Guru'; document.getElementById('asatid_id').value=id; document.getElementById('asatid_nama').value=nama; document.getElementById('asatid_jk').value=jk; document.getElementById('asatid_tugas').value=tugas; document.getElementById('asatid_hp').value=hp; document.getElementById('asatid_alamat').value=alamat; document.getElementById('asatid_status').value=status; document.getElementById('asatid_username').value=username; document.getElementById('asatid_password').value=password; if(kepeg=='Non Induk'){ document.getElementById('kepeg_non').checked=true; } else { document.getElementById('kepeg_induk').checked=true; } if(foto){ document.getElementById('previewFoto').src=foto; document.getElementById('previewFoto').classList.remove('hidden'); document.getElementById('previewIcon').classList.add('hidden'); } else { document.getElementById('previewFoto').classList.add('hidden'); document.getElementById('previewIcon').classList.remove('hidden'); } document.getElementById('popupAsatid').classList.remove('hidden'); }
function bukaTambahJabatan(id,nama){ document.getElementById('jabatan_asatid_id').value=id; document.getElementById('jabatan_nama_guru').value=nama; document.getElementById('popupJabatan').classList.remove('hidden'); }
</script>