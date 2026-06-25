<?php
$conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
$namapengguna = mysqli_real_escape_string ($conn, $_POST['namapengguna']);
$katalaluan = mysqli_real_escape_string ($conn, $_POST['katalaluan']);
if (empty ($namapengguna) || empty ($katalaluan)) {
    header ('location: index.php?notifikasi=Medan kosong.');
    exit ();
}
$sql = "SELECT * FROM pengguna WHERE namapengguna = '$namapengguna'";
$result = mysqli_query ($conn, $sql);
$resultLength = mysqli_num_rows ($result);
if ($resultLength > 0) {
    header ('location: index.php?notifikasi=Nama pengguna telah digunakan.');
    exit ();
}
$sql = "INSERT INTO pengguna (namapengguna, katalaluan) VALUES ('$namapengguna', '$katalaluan')";
mysqli_query ($conn, $sql);
header ('location: index.php?notifikasi=Akaun telah berjaya didaftarkan.');
exit ();