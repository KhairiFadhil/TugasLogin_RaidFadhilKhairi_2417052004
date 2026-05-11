<?php
session_start();

if (!isset($_SESSION["nama"]) || $_SESSION["nama"] !== "admin") {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    header("Location: dashboard.php");
    exit();
}

require "koneksi.php";

$id = (int) $_GET["id"];
$pesan = "";

$stmt_user = $conn->prepare("SELECT id, nama FROM users WHERE id = ?");
$stmt_user->bind_param("i", $id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows === 0) {
    $stmt_user->close();
    header("Location: dashboard.php");
    exit();
}

$user = $result_user->fetch_assoc();
$stmt_user->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_baru = trim($_POST["nama"] ?? "");
    $password_baru = $_POST["password"] ?? "";

    if ($nama_baru === "" || $password_baru === "") {
        $pesan = "Nama dan password baru wajib diisi.";
    } else {
        $password_hash_baru = password_hash($password_baru, PASSWORD_BCRYPT);
        $stmt_update = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
        $stmt_update->bind_param("ssi", $nama_baru, $password_hash_baru, $id);

        if ($stmt_update->execute()) {
            $stmt_update->close();
            header("Location: dashboard.php");
            exit();
        }

        $pesan = "Gagal memperbarui data pengguna.";
        $stmt_update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna</title>
</head>
<body>
    <h2>Edit Pengguna</h2>

    <?php if ($pesan !== ""): ?>
        <p><?php echo htmlspecialchars($pesan, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="nama">Nama</label><br>
        <input
            type="text"
            id="nama"
            name="nama"
            value="<?php echo htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8"); ?>"
            required
        ><br><br>

        <label for="password">Password Baru</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="dashboard.php"><button type="button">Batal</button></a>
    </form>
</body>
</html>
