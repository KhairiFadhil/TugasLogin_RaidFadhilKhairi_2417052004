<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit();
}

$is_admin = $_SESSION['nama'] === "admin";
$users = null;

if ($is_admin) {
    require "koneksi.php";

    if (isset($_GET["hapus_id"]) && ctype_digit($_GET["hapus_id"])) {
        $hapus_id = (int) $_GET["hapus_id"];

        if ($hapus_id > 0) {
            $stmt_hapus = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt_hapus->bind_param("i", $hapus_id);
            $stmt_hapus->execute();
            $stmt_hapus->close();
        }

        header("Location: dashboard.php");
        exit();
    }

    $users = $conn->query("SELECT id, nama FROM users ORDER BY id ASC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h2>Selamat Datang di Dashboard</h2>
    <p>Halo, <?php echo htmlspecialchars($_SESSION["nama"], ENT_QUOTES, "UTF-8"); ?>!</p>
    <a href="logout.php"><button>Logout</button></a>

    <?php if ($is_admin): ?>
        <hr>
        <h3>Manajemen Data Pengguna</h3>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($users && $users->num_rows > 0): ?>
                    <?php while ($user = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo (int) $user["id"]; ?></td>
                            <td><?php echo htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo (int) $user["id"]; ?>"><button>Edit</button></a>
                                <a href="dashboard.php?hapus_id=<?php echo (int) $user["id"]; ?>" onclick="return confirm('Yakin ingin menghapus pengguna ini?');">
                                    <button>Hapus</button>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">Data pengguna tidak tersedia.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>