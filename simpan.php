<?php
$koneksi = mysqli_connect("localhost", "root", "", "web_visitor");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$email = $_POST['email'];
$nama = $_POST['nama'];
$komentar = $_POST['komentar'];

$sql = "INSERT INTO komentar (email, nama, komentar) VALUES ('$email', '$nama', '$komentar')";

if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('Komentar berhasil dikirim!'); window.location.href='index2.php';</script>";
} else {
    echo "<script>alert('Gagal menyimpan komentar.'); window.location.href='index2.php';</script>";
}

mysqli_close($koneksi);
?>
