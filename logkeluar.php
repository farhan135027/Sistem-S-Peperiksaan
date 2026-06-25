<?php
session_start ();
session_unset ();
session_destroy ();
header ('location: index.php?notifikasi=Anda telah berjaya dilog keluar.');
exit ();