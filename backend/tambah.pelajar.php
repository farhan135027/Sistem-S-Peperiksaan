<?php
$conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
$nomborkadpengenalan = mysqli_real_escape_string ($conn, $_POST ['nomborkadpengenalan']);
$namapenuh = mysqli_real_escape_string ($conn, $_POST ['namapenuh']);
$kelas = mysqli_real_escape_string ($conn, $_POST ['kelas']);
if (empty ($nomborkadpengenalan) || empty ($namapenuh) || empty ($kelas)) {
    header ('location: pelajar.php?notifikasi=Medan kosong.');
    exit ();
}
if (strlen ($nomborkadpengenalan) < 12 || strlen ($nomborkadpengenalan) > 12 ) {
    header ('location: pelajar.php?notifikasi=Nombor kad pengenalan kurang atau lebih daripada 12 angka.');
    exit ();
}
$sql = "SELECT * FROM pelajar WHERE nomborkadpengenalan = '$nomborkadpengenalan'";
$result = mysqli_query ($conn, $sql);
$resultLength = mysqli_num_rows ($result);
if ($resultLength > 0) {
    header ('location: pelajar.php?notifikasi=Pelajar telah wujud.');
    exit ();
}
$sql = "INSERT INTO pelajar (nomborkadpengenalan, namapenuh, kelas) VALUES ('$nomborkadpengenalan', '$namapenuh', '$kelas')";
mysqli_query ($conn, $sql);
header ('location: pelajar.php?notifikasi=Pelajar telah berjaya ditambah.');
exit ();