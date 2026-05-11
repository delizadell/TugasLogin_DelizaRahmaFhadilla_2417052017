<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

require 'koneksi.php';

if ($_SESSION['nama'] == 'admin' && isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM users WHERE id = $id");
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<p>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</p>
<a href="logout.php"><button>Logout</button></a>

<?php if ($_SESSION['nama'] == 'admin'): ?>

    <h3>Menu Admin: Kelola Pengguna</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM users");
        while ($row = $result->fetch_assoc()) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>"><button>Edit</button></a>
                <a href="dashboard.php?hapus=<?php echo $row['id']; ?>"><button>Hapus</button></a>
            </td>
        </tr>
        <?php } ?>
    </table>

<?php endif; ?>

</body>
</html>