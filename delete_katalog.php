<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// Ambil data dulu untuk hapus file gambar juga
$result = mysqli_query($conn, "SELECT foto FROM katalog WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if ($row) {
    $fotoPath = $row['foto'];
    if (file_exists($fotoPath)) {
        unlink($fotoPath); // hapus file foto di folder img
    }
}

// Hapus data dari database
mysqli_query($conn, "DELETE FROM katalog WHERE id=$id");

header("Location: katalog.php");
exit;
?>
