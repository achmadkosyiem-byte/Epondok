<?php
// Halaman Depan - KUN FAYAKUN
// Buka domain -> Kalau sudah login ke dashboard, kalau belum tampilkan halaman depan yayasan
include 'config/koneksi.php';
// MATIKAN exception mysqli - biar kalau tabel tidak ada tidak Fatal Error
mysqli_report(MYSQLI_REPORT_OFF);

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

// Ambil data lembaga - AMAN, pakai try/catch, kalau tabel tidak ada pakai default
$lembaga_list = [];
if(isset($conn)){
  try {
    $r = @$conn->query("SELECT * FROM lembaga ORDER BY nama ASC");
    if($r){ while($row=$r->fetch_assoc()){ $lembaga_list[]=$row; } }
  } catch (Throwable $e) { $lembaga_list = []; }
}
if(empty($lembaga_list)){
  $lembaga_list = [
    ['nama'=>'RA Kun Fayakun','deskripsi'=>'Raudhatul Athfal - Pendidikan anak usia dini berbasis Al-Qur\'an dan akhlak.','ikon'=>'🧒'],
    ['nama'=>'MI Kun Fayakun','deskripsi'=>'Madrasah Ibtidaiyah - Dasar agama kuat, akademik unggul.','ikon'=>'📖'],
    ['nama'=>'MTs Kun Fayakun','deskripsi'=>'Madrasah Tsanawiyah - Pembinaan tahfidz, bahasa Arab & Inggris.','ikon'=>'🕌'],
    ['nama'=>'MA Kun Fayakun','deskripsi'=>'Madrasah Aliyah - Siap kuliah, siap dakwah, siap kerja.','ikon'=>'🎓'],
    ['nama'=>'Pondok Pesantren','deskripsi'=>'Pondok Tahfidz & Kitab Kuning - 24 jam dibina ustadz/ah.','ikon'=>'🌙'],
  ];
}
// Cek PPDB - AMAN, kalau tabel ppdb_pengaturan tidak ada, anggap PPDB BUKA
$ppdb_buka = true;
if(isset($conn)){
  try {
    $r = @$conn->query("SELECT * FROM ppdb_pengaturan LIMIT 1");
    if($r && $r->num_rows>0){ $p=$r->fetch_assoc(); if(isset($p['status']) && $p['status']=='tutup') $ppdb_buka=false; }
  } catch (Throwable $e) { $ppdb_buka = true; }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Yayasan KUN FAYAKUN - Pondok Pesantren & Madrasah</title>
<meta name="description" content="Yayasan Kun Fayakun - RA, MI, MTs, MA & Pondok Pesantren. PPDB dibuka!">
<script src="https://cdn.tailwindcss.com"></script>
<style>
  .hero-bg{ background: linear-gradient(rgba(6,78,59,.88), rgba(6,78,59,.75)), url('https://images.unsplash.com/photo-1542816417-0983c9c9ad53?q=80&w=1600&auto=format&fit=crop'); background-size:cover; background-position:center; }
  html{ scroll-behavior:smooth; }
</style>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- ===== NAVBAR ===== -->
<header class="bg-white shadow sticky top-0 z-50">
  <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
    <a href="index.php" class="flex items-center gap-2">
      <div class="w-11 h-11 bg-emerald-800 text-white rounded-full flex items-center justify-center text-2xl">🕌</div>
      <div class="leading-tight">
        <div class="font-bold text-lg text-emerald-900">KUN FAYAKUN</div>
        <div class="text-[11px] text-gray-500">Yayasan • Pondok • Madrasah</div>
      </div>
    </a>
    <nav class="hidden md:flex gap-6 font-bold text-sm">
      <a href="#beranda" class="hover:text-emerald-700">Beranda</a>
      <a href="#tentang" class="hover:text-emerald-700">Tentang</a>
      <a href="#lembaga" class="hover:text-emerald-700">Lembaga</a>
      <a href="#program" class="hover:text-emerald-700">Program</a>
      <a href="#ppdb" class="hover:text-emerald-700">PPDB</a>
      <a href="#kontak" class="hover:text-emerald-700">Kontak</a>
    </nav>
    <div class="flex gap-2">
      <a href="pendaftaran.php" class="bg-yellow-400 text-black px-4 py-2 rounded-full font-bold text-sm">📝 Daftar PPDB</a>
      <a href="login.php" class="bg-emerald-800 text-white px-4 py-2 rounded-full font-bold text-sm">🔐 Login</a>
    </div>
  </div>
</header>

<!-- ===== HERO ===== -->
<section id="beranda" class="hero-bg text-white">
  <div class="max-w-6xl mx-auto px-4 py-16 md:py-24 text-center">
    <div class="inline-block bg-yellow-400 text-black px-4 py-1 rounded-full text-xs font-bold mb-4">
      <?= $ppdb_buka ? '✅ PPDB SEDANG DIBUKA - TAHUN AJARAN BARU' : '📢 PPDB SEGERA DIBUKA' ?>
    </div>
    <h1 class="text-3xl md:text-5xl font-bold leading-tight">Mendidik Generasi<br><span class="text-yellow-300">Qur'ani, Berakhlak & Berprestasi</span></h1>
    <p class="mt-4 text-emerald-100 max-w-2xl mx-auto">Yayasan Kun Fayakun menaungi RA, MI, MTs, MA & Pondok Pesantren. Tahfidz, Kitab Kuning, Bahasa Arab-Inggris, dan pembinaan karakter 24 jam bersama Ustadz/ah.</p>
    <div class="flex flex-wrap justify-center gap-3 mt-6">
      <a href="pendaftaran.php" class="bg-yellow-400 text-black px-6 py-3 rounded-full font-bold">📝 Daftar PPDB Sekarang →</a>
      <a href="#lembaga" class="bg-white text-emerald-900 px-6 py-3 rounded-full font-bold">Lihat Lembaga Kami</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-10 max-w-3xl mx-auto">
      <div class="bg-white/15 backdrop-blur rounded-xl p-4"><div class="text-2xl font-bold"><?= count($lembaga_list) ?>+</div><div class="text-xs">Lembaga</div></div>
      <div class="bg-white/15 backdrop-blur rounded-xl p-4"><div class="text-2xl font-bold">100+</div><div class="text-xs">Santri & Siswa</div></div>
      <div class="bg-white/15 backdrop-blur rounded-xl p-4"><div class="text-2xl font-bold">20+</div><div class="text-xs">Ustadz / ah</div></div>
      <div class="bg-white/15 backdrop-blur rounded-xl p-4"><div class="text-2xl font-bold">24 Jam</div><div class="text-xs">Pembinaan Pondok</div></div>
    </div>
  </div>
</section>

<!-- ===== TENTANG ===== -->
<section id="tentang" class="max-w-6xl mx-auto px-4 py-12">
  <div class="grid md:grid-cols-2 gap-8 items-center">
    <div>
      <div class="text-emerald-700 font-bold text-sm">TENTANG YAYASAN</div>
      <h2 class="text-2xl md:text-3xl font-bold mt-1">Bukan Sekadar Sekolah,<br>Tapi Tempat Tumbuhnya<br>Generasi <span class="text-emerald-700">Kun Fayakun</span></h2>
      <p class="text-gray-600 mt-3">Yayasan Kun Fayakun hadir untuk mendidik anak dari usia dini hingga remaja dengan fondasi iman, ilmu, dan akhlak. Satu atap: sekolah formal + pondok pesantren, jadi anak tidak hanya pintar, tapi juga hafal Qur'an dan berakhlak mulia.</p>
      <ul class="mt-4 space-y-2 text-sm">
        <li>✅ <b>Tahfidz Al-Qur'an</b> — target hafalan bertahap & terukur</li>
        <li>✅ <b>Kitab Kuning & Bahasa Arab</b> — dibina langsung ustadz pondok</li>
        <li>✅ <b>Kurikulum Nasional + Diniyah</b> — ijazah resmi, ilmu agama kuat</li>
        <li>✅ <b>Pembinaan Karakter</b> — sholat berjamaah, adab, kemandirian</li>
      </ul>
      <a href="#ppdb" class="inline-block bg-emerald-800 text-white px-5 py-2.5 rounded-full font-bold text-sm mt-5">Cek Info PPDB →</a>
    </div>
    <div class="bg-white rounded-2xl shadow p-5">
      <div class="text-center text-5xl mb-2">🕌</div>
      <h3 class="font-bold text-center text-lg">Visi Yayasan</h3>
      <p class="text-center text-gray-600 text-sm italic mt-1">"Mewujudkan generasi Qur'ani yang berilmu, berakhlak mulia, dan bermanfaat bagi umat."</p>
      <div class="grid grid-cols-3 gap-2 mt-4 text-center text-xs">
        <div class="bg-emerald-50 p-3 rounded-xl"><div class="text-xl">📖</div><b>Qur'ani</b><div class="text-gray-500">Hafal & Amal</div></div>
        <div class="bg-yellow-50 p-3 rounded-xl"><div class="text-xl">🤲</div><b>Berakhlak</b><div class="text-gray-500">Adab & Akhlak</div></div>
        <div class="bg-blue-50 p-3 rounded-xl"><div class="text-xl">🏆</div><b>Berprestasi</b><div class="text-gray-500">Akademik & Skill</div></div>
      </div>
      <div class="mt-4 bg-gray-50 rounded-xl p-3 text-sm">
        <b>📍 Alamat:</b> <span class="text-gray-600">Tongas, Jawa Timur, Indonesia</span><br>
        <b>📞 Kontak:</b> <span class="text-gray-600">Hubungi via tombol WhatsApp di bawah</span>
      </div>
    </div>
  </div>
</section>

<!-- ===== LEMBAGA ===== -->
<section id="lembaga" class="bg-white py-12">
  <div class="max-w-6xl mx-auto px-4">
    <div class="text-center">
      <div class="text-emerald-700 font-bold text-sm">LEMBAGA KAMI</div>
      <h2 class="text-2xl md:text-3xl font-bold">Satu Yayasan, Semua Jenjang</h2>
      <p class="text-gray-500 text-sm mt-1">Dari RA sampai Pondok — anak bisa sekolah di satu tempat dari kecil sampai lulus.</p>
    </div>
    <div class="grid md:grid-cols-3 gap-4 mt-6">
      <?php foreach($lembaga_list as $l): ?>
      <div class="border rounded-2xl p-5 hover:shadow-lg transition">
        <div class="text-4xl"><?= htmlspecialchars($l['ikon'] ?? '🏫') ?></div>
        <h3 class="font-bold text-lg mt-2"><?= htmlspecialchars($l['nama'] ?? $l['nama_lembaga'] ?? 'Lembaga') ?></h3>
        <p class="text-sm text-gray-600 mt-1"><?= htmlspecialchars($l['deskripsi'] ?? $l['keterangan'] ?? 'Pendidikan berbasis Al-Qur\'an dan akhlak.') ?></p>
        <a href="pendaftaran.php?lembaga=<?= urlencode($l['nama'] ?? '') ?>" class="inline-block mt-3 text-emerald-700 font-bold text-sm">Daftar di lembaga ini →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== PROGRAM ===== -->
<section id="program" class="max-w-6xl mx-auto px-4 py-12">
  <h2 class="text-2xl md:text-3xl font-bold text-center">Program Unggulan</h2>
  <div class="grid md:grid-cols-4 gap-4 mt-6 text-center">
    <div class="bg-white p-5 rounded-2xl shadow"><div class="text-4xl">📖</div><h3 class="font-bold mt-2">Tahfidz Qur'an</h3><p class="text-sm text-gray-600">Hafalan harian, setoran, & wisuda tahfidz</p></div>
    <div class="bg-white p-5 rounded-2xl shadow"><div class="text-4xl">🗣️</div><h3 class="font-bold mt-2">Bahasa Arab & Inggris</h3><p class="text-sm text-gray-600">Percakapan harian & muhadoroh</p></div>
    <div class="bg-white p-5 rounded-2xl shadow"><div class="text-4xl">💻</div><h3 class="font-bold mt-2">Ekstrakurikuler</h3><p class="text-sm text-gray-600">Pramuka, Hadrah, Olahraga, Komputer</p></div>
    <div class="bg-white p-5 rounded-2xl shadow"><div class="text-4xl">🌙</div><h3 class="font-bold mt-2">Pondok 24 Jam</h3><p class="text-sm text-gray-600">Sholat berjamaah, ngaji kitab, kemandirian</p></div>
  </div>
</section>

<!-- ===== PPDB ===== -->
<section id="ppdb" class="max-w-6xl mx-auto px-4 pb-12">
  <div class="bg-emerald-800 text-white rounded-3xl p-6 md:p-8 grid md:grid-cols-2 gap-6 items-center">
    <div>
      <h2 class="text-2xl md:text-3xl font-bold">PPDB <?= $ppdb_buka ? 'Telah Dibuka!' : 'Segera Dibuka' ?></h2>
      <p class="text-emerald-100 mt-2 text-sm">Daftarkan putra-putri Anda sekarang. Kuota terbatas per lembaga. Pendaftaran online, gratis, bisa dari HP.</p>
      <ol class="text-sm mt-3 space-y-1 list-decimal ml-5">
        <li>Klik tombol Daftar PPDB</li>
        <li>Isi data santri & wali</li>
        <li>Pilih lembaga (RA / MI / MTs / MA / Pondok)</li>
        <li>Tunggu konfirmasi dari panitia</li>
      </ol>
    </div>
    <div class="bg-white text-gray-800 rounded-2xl p-5 text-center">
      <div class="text-3xl">📝</div>
      <h3 class="font-bold text-lg">Form Pendaftaran Online</h3>
      <p class="text-sm text-gray-500">Isi 5 menit saja, langsung terkirim ke panitia PPDB.</p>
      <a href="pendaftaran.php" class="block bg-yellow-400 text-black font-bold py-3 rounded-full mt-3">DAFTAR PPDB SEKARANG</a>
      <a href="login.php" class="block text-sm text-emerald-700 font-bold mt-2">Sudah daftar? Cek status → Login</a>
    </div>
  </div>
</section>

<!-- ===== KONTAK / FOOTER ===== -->
<footer id="kontak" class="bg-emerald-950 text-white">
  <div class="max-w-6xl mx-auto px-4 py-10 grid md:grid-cols-3 gap-6">
    <div>
      <div class="flex items-center gap-2"><div class="w-10 h-10 bg-white text-emerald-900 rounded-full flex items-center justify-center text-xl">🕌</div><b class="text-lg">KUN FAYAKUN</b></div>
      <p class="text-emerald-200 text-sm mt-2">Yayasan pendidikan Islam — RA, MI, MTs, MA & Pondok Pesantren. Mendidik generasi Qur'ani, berakhlak & berprestasi.</p>
    </div>
    <div>
      <b>Menu Cepat</b>
      <ul class="text-sm text-emerald-200 mt-2 space-y-1">
        <li><a href="#lembaga">→ Lembaga Kami</a></li>
        <li><a href="pendaftaran.php">→ Daftar PPDB</a></li>
        <li><a href="login.php">→ Login Guru / Admin</a></li>
      </ul>
    </div>
    <div>
      <b>Hubungi Kami</b>
      <p class="text-sm text-emerald-200 mt-2">📍 Tongas, Jawa Timur, Indonesia<br>🌐 pondok.kunfayakun.sch.id<br>🕰️ Senin - Sabtu, 07.00 - 15.00 WIB</p>
      <a href="https://wa.me/6281234567890?text=Assalamualaikum,%20saya%20mau%20tanya%20PPDB%20Yayasan%20Kun%20Fayakun" target="_blank" class="inline-block bg-green-500 text-white px-4 py-2 rounded-full font-bold text-sm mt-3">💬 Chat WhatsApp Panitia</a>
    </div>
  </div>
  <div class="border-t border-emerald-800 text-center text-xs text-emerald-300 py-3">© <?= date('Y') ?> Yayasan Kun Fayakun • Dibuat untuk pendidikan umat</div>
</footer>

<a href="https://wa.me/6281234567890?text=Assalamualaikum,%20saya%20mau%20tanya%20PPDB%20Yayasan%20Kun%20Fayakun" target="_blank" class="fixed bottom-4 right-4 bg-green-500 text-white w-14 h-14 rounded-full flex items-center justify-center text-2xl shadow-lg z-50">💬</a>

</body></html>