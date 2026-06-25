<?php
$conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
$kodpeperiksaan = mysqli_real_escape_string ($conn, $_POST ['kodpeperiksaan']);
$namapeperiksaan = mysqli_real_escape_string ($conn, $_POST ['namapeperiksaan']);
if (empty ($kodpeperiksaan) || empty ($namapeperiksaan)) {
    header ('location: peperiksaan.php?notifikasi=Medan kosong.');
    exit ();
}
$sql = "SELECT * FROM peperiksaan WHERE kodpeperiksaan = '$kodpeperiksaan'";
$result = mysqli_query ($conn, $sql);
$resultLength = mysqli_num_rows ($result);
if ($resultLength > 0) {
    header ('location: peperiksaan.php?notifikasi=Peperiksaan telah wujud.');
    exit ();
}
$sql = "INSERT INTO peperiksaan (kodpeperiksaan, namapeperiksaan) VALUES ('$kodpeperiksaan', '$namapeperiksaan')";
mysqli_query ($conn, $sql);
header ('location: peperiksaan.php?notifikasi=Peperiksaan telah berjaya ditambah.');
exit ();