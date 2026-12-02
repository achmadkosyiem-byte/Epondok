<?php
include 'header.php';
$lem = $_SESSION['lembaga'] ?? '';
$d = $conn->query("SELECT * FROM lembaga WHERE jenjang='$lem' OR nama LIKE '%$lem%' LIMIT 1")->fetch_assoc();
?>
<h1 class="text-2xl font-bold">🏫 Lembaga Saya — <?= e($lem) ?></h1>
<?php if($d): ?>
<div class="bg-white p-5 rounded-xl shadow mt-4 space-y-2">
  <p><b>Nama:</b> <?= e($d['nama']) ?></p>
  <p><b>Jenjang:</b> <?= e($d['jenjang']) ?></p>
  <p><b>NPSN:</b> <?= e($d['npsn'] ?? '-') ?></p>
  <p><b>Kepala:</b> <?= e($d['kepala'] ?? '-') ?></p>
  <p><b>Alamat:</b> <?= e($d['alamat'] ?? '-') ?></p>
  <p class="text-sm text-gray-500 mt-3">Untuk ubah data ini, hubungi Yayasan.</p>
</div>
<?php else: ?>
<div class="bg-yellow-100 p-4 rounded mt-4">Data lembaga <?= e($lem) ?> belum diinput Yayasan.</div>
<?php endif; ?>
</main></div></body></html>