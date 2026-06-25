<?php
session_start ();
$conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
$namapengguna = mysqli_real_escape_string ($conn, $_POST['namapengguna']);
$katalaluan = mysqli_real_escape_string ($conn, $_POST['katalaluan']);
if (empty ($namapengguna) || empty ($katalaluan)) {
    header ('location: index.php?notifikasi=Medan kosong.');
    exit ();
}
$sql = "SELECT * FROM pengguna WHERE namapengguna = '$namapengguna' AND katalaluan = '$katalaluan'";
$result = mysqli_query ($conn, $sql);
$resultLength = mysqli_num_rows ($result);
if ($resultLength < 1) {
    header ('location: index.php?notifikasi=Akaun tidak wujud.');
    exit ();
}
$_SESSION ['namapengguna'] = $namapengguna;
header ('location: index.php?notifikasi=Anda telah berjaya dilog masuk.');
exit ();