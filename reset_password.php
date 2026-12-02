<?php include 'header.php';
$id = (int)($_GET['id'] ?? 0);
$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
if(!$user){ echo "User tidak ditemukan!"; include 'footer.php'; exit; }
if($_SERVER['REQUEST_METHOD']=='POST'){
  $baru = password_hash($_POST['password_baru'], PASSWORD_DEFAULT);
  $conn->query("UPDATE users SET password='$baru' WHERE id=$id");
  echo "<div class='bg-green-100 p-3 rounded mb-3'>✅ Password <b>{$user['username']}</b> berhasil direset jadi: <b>{$_POST['password_baru']}</b></div>";
}
?>
<h1 class="text-2xl font-bold">🔑 Reset Password</h1>
<div class="bg-white p-4 rounded-xl shadow mt-3 max-w-md">
  <p class="mb-3">User: <b><?= e($user['nama']) ?></b> (<?= e($user['username']) ?> - <?= e($user['role']) ?>)</p>
  <form method="POST">
    <input name="password_baru" required placeholder="Password Baru, contoh: mts123" class="border p-3 rounded w-full">
    <button class="bg-red-600 text-white p-3 rounded w-full mt-2 font-bold">RESET PASSWORD</button>
    <a href="kelola_pengguna.php" class="block text-center mt-2 text-gray-600">← Kembali</a>
  </form>
</div>
<?php include 'footer.php'; ?>