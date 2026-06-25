<?php
$conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
$kodpeperiksaan = mysqli_real_escape_string ($conn, $_POST ['kodpeperiksaan']);
$sql = "DELETE FROM peperiksaan WHERE kodpeperiksaan = '$kodpeperiksaan'";
mysqli_query ($conn, $sql);
header ('location: peperiksaan.php?notifikasi=Peperiksaan telah berjaya dipadam.');
exit ();