<?php
$conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
$nomborkadpengenalan = mysqli_real_escape_string ($conn, $_POST ['nomborkadpengenalan']);
$kodpeperiksaan = mysqli_real_escape_string ($conn, $_POST ['kodpeperiksaan']);
$sql = "DELETE FROM pelajarpeperiksaan WHERE nomborkadpengenalan = '$nomborkadpengenalan' AND kodpeperiksaan = '$kodpeperiksaan'";
mysqli_query ($conn, $sql);
header ('location: pelajarpeperiksaan.php?notifikasi=Pelajar-Peperiksaan telah berjaya dipadam.');
exit ();