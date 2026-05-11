<?php
session_start();

if ($_SESSION['nama'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

require 'koneksi.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM users WHERE id = $id");
$user = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $nama_baru = $_POST['nama'];
    $password_baru = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $conn->query("UPDATE users SET nama='$nama_baru', password='$password_baru' WHERE id=$id");
    
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pengguna</title>
</head>
<body>

<h2>Edit Data Pengguna</h2>

<form method="POST" action="">
    
    <label>Nama Pengguna:</label><br>
    <input type="text" name="nama" value="<?php echo $user['nama']; ?>"><br><br>

    <label>Password Baru:</label><br>
    <input type="password" name="password" placeholder="Masukkan password baru"><br><br>

    <button type="submit" name="update">Simpan Perubahan</button>
</form>

<br>
<a href="dashboard.php"><button>Batal</button></a>

</body>
</html>