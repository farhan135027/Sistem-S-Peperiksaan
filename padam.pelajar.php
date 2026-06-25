<?php
$conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
$nomborkadpengenalan = mysqli_real_escape_string ($conn, $_POST ['nomborkadpengenalan']);
$sql = "DELETE FROM pelajar WHERE nomborkadpengenalan = '$nomborkadpengenalan'";
mysqli_query ($conn, $sql);
header ('location: pelajar.php?notifikasi=Pelajar telah berjaya dipadam.');
exit ();