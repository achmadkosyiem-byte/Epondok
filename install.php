<?php
// INSTALLER KUN FAYAKUN
// Buka: pondok.kunfayakun.sch.id/install.php

$pesan = "";
$berhasil = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $host = $_POST['host'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $db   = $_POST['db'];

    // 1. Coba konek ke database yang diisi
    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        $pesan = "❌ Gagal konek! Cek lagi: " . $conn->connect_error;
    } else {
        // 2. Buat config/koneksi.php dari inputan
        $isi_koneksi = "<?php\n"
        . "session_start();\n"
        . "\$host = '$host';\n"
        . "\$user = '$user';\n"
        . "\$pass = '$pass';\n"
        . "\$db   = '$db';\n"
        . "\$conn = new mysqli(\$host, \$user, \$pass, \$db);\n"
        . "if (\$conn->connect_error) { die(\"Koneksi gagal: \" . \$conn->connect_error); }\n"
        . "\$conn->set_charset(\"utf8mb4\");\n"
        . "function e(\$s){ return htmlspecialchars(\$s ?? '', ENT_QUOTES); }\n"
        . "function require_login(){ if(!isset(\$_SESSION['user_id'])){ header(\"Location: login.php\"); exit; } }\n"
        . "?>";

        file_put_contents(__DIR__ . '/config/koneksi.php', $isi_koneksi);

        // 3. Jalankan sekolah.sql
        $sql = file_get_contents(__DIR__ . '/sekolah.sql');
        // Buang CREATE DATABASE / USE biar pakai DB yang dipilih
        $sql = str_ireplace("CREATE DATABASE IF NOT EXISTS ds_sekolah;", "", $sql);
        $sql = str_ireplace("USE ds_sekolah;", "", $sql);
        $sql = str_ireplace("CREATE DATABASE IF NOT EXISTS db_pondok;", "", $sql);
        $sql = str_ireplace("USE db_pondok;", "", $sql);

        $conn->multi_query($sql);
        while ($conn->more_results()) { $conn->next_result(); }

        // 4. Tandai sudah terinstall
        file_put_contents(__DIR__ . '/installed.txt', date('Y-m-d H:i:s'));

        $pesan = "✅ INSTALL BERHASIL! Database <b>$db</b> sudah terisi tabel KUN FAYAKUN.";
        $berhasil = true;
    }
}

// Kalau sudah pernah install, jangan install ulang
if (file_exists(__DIR__ . '/installed.txt') && $_SERVER['REQUEST_METHOD'] != 'POST') {
    $pesan = "⚠️ Aplikasi sudah terinstall. Kalau mau install ulang, hapus file <b>installed.txt</b> di File Manager dulu.";
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Install - KUN FAYAKUN</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-emerald-900 min-h-screen flex items-center justify-center p-4">
<div class="bg-white rounded-2xl p-8 w-full max-w-md shadow-2xl">
<div class="text-center">
<div class="text-5xl">🕌</div>
<h1 class="text-2xl font-bold text-emerald-800 mt-2">Install KUN FAYAKUN</h1>
<p class="text-gray-500 text-sm">Masukkan database yang sudah dibuat di aaPanel</p>
</div>

<?php if($pesan) echo "<div class='bg-emerald-50 border p-3 rounded mt-4 text-sm'>$pesan</div>"; ?>

<?php if($berhasil): ?>
<div class="mt-4 text-center">
<a href="login.php" class="inline-block bg-emerald-700 text-white px-6 py-3 rounded-xl font-bold">KE HALAMAN LOGIN →</a>
<p class="text-xs text-gray-500 mt-3">Login: yayasan / yayasan123</p>
</div>
<?php elseif(!file_exists(__DIR__ . '/installed.txt')): ?>
<form method="POST" class="mt-6 space-y-3">
<div><label class="text-sm font-bold">Host</label><input name="host" value="localhost" required class="w-full border p-3 rounded-xl"></div>
<div><label class="text-sm font-bold">Nama Database (dari aaPanel)</label><input name="db" value="db_pondok" required placeholder="contoh: db_pondok" class="w-full border p-3 rounded-xl"></div>
<div><label class="text-sm font-bold">Username Database (dari aaPanel)</label><input name="user" value="db_pondok" required placeholder="contoh: db_pondok" class="w-full border p-3 rounded-xl"></div>
<div><label class="text-sm font-bold">Password Database (dari aaPanel)</label><input name="pass" type="text" required placeholder="Password dari aaPanel" class="w-full border p-3 rounded-xl"></div>
<button class="w-full bg-emerald-700 text-white p-3 rounded-xl font-bold">INSTALL SEKARANG</button>
</form>
<p class="text-xs text-gray-500 mt-4 bg-gray-50 p-3 rounded">Contoh sesuai database kamu:<br>Host: localhost<br>Database: db_pondok<br>Username: db_pondok<br>Password: AhpbaPz7wbD0ywH2</p>
<?php endif; ?>
</div>
</body>
</html>