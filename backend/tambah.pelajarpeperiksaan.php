<?php
$conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
$nomborkadpengenalan = mysqli_real_escape_string ($conn, $_POST ['nomborkadpengenalan']);
$kodpeperiksaan = mysqli_real_escape_string ($conn, $_POST ['kodpeperiksaan']);
$subjek = mysqli_real_escape_string ($conn, $_POST ['subjek']);
if (empty ($nomborkadpengenalan) || empty ($kodpeperiksaan) || empty ($subjek)) {
    header ('location: pelajarpeperiksaan.php?notifikasi=Medan kosong.');
    exit ();
}
$sql = "SELECT * FROM pelajarpeperiksaan WHERE nomborkadpengenalan = '$nomborkadpengenalan' AND kodpeperiksaan = '$kodpeperiksaan'";
$result = mysqli_query ($conn, $sql);
$resultLength = mysqli_num_rows ($result);
if ($resultLength > 0) {
    header ('location: pelajarpeperiksaan.php?notifikasi=Pelajar-Peperiksaan telah wujud.');
    exit ();
}
$sql = "INSERT INTO pelajarpeperiksaan (nomborkadpengenalan, kodpeperiksaan, subjek) VALUES ('$nomborkadpengenalan', '$kodpeperiksaan' , '$subjek')";
mysqli_query ($conn, $sql);
header ('location: pelajarpeperiksaan.php?notifikasi=Pelajar-Peperiksaan telah berjaya ditambah.');
exit ();