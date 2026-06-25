<?php
session_start ();
if (isset ($_POST ['kemaskini'])) {
    $conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
    $nomborkadpengenalanlama = $_POST ['nomborkadpengenalanlama'];
    $nomborkadpengenalan = mysqli_real_escape_string ($conn, $_POST ['nomborkadpengenalan']);
    $namapenuh = mysqli_real_escape_string ($conn, $_POST ['namapenuh']);
    $kelas = mysqli_real_escape_string ($conn, $_POST ['kelas']);
    if (empty ($nomborkadpengenalanlama) || empty ($nomborkadpengenalan) || empty ($namapenuh) || empty ($kelas)) {
        header ('location: pelajar.php?notifikasi=Medan kosong.');
        exit ();
    }
    $sql = "UPDATE pelajar SET nomborkadpengenalan = '$nomborkadpengenalan', namapenuh = '$namapenuh', kelas = '$kelas' WHERE nomborkadpengenalan = '$nomborkadpengenalanlama'";
    mysqli_query ($conn, $sql);
    $nomborkadpengenalanlama = "";
    header ('location: pelajar.php?notifikasi=Pelajar telah berjaya dikemas kini.');
    exit ();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem S-Peperiksaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Sistem S-Peperiksaan</h1>
    </header>
    <nav>
        <a href="index.php">Laman</a>
        <a href="pelajar.php">Pelajar</a>
        <a href="peperiksaan.php">Peperiksaan</a>
        <a href="pelajarpeperiksaan.php">Pelajar-Peperiksaan</a>
    </nav>
    <?php if (isset ($_GET ['notifikasi'])) { ?>
    <p id="notifikasi"><?php echo $_GET ['notifikasi'] ?></p>
    <?php } ?>
    <main>
        <?php
        $conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
        $nomborkadpengenalan = mysqli_real_escape_string ($conn, $_POST ['nomborkadpengenalan']);
        $sql = "SELECT * FROM pelajar WHERE nomborkadpengenalan = '$nomborkadpengenalan'";
        $result = mysqli_query ($conn, $sql);
        while ($row = mysqli_fetch_assoc ($result)) {
            ?>
            <form action="" method="post">
                <input type="hidden" name="nomborkadpengenalanlama" value="<?php echo $row ['nomborkadpengenalan'] ?>">
                <input type="text" name="nomborkadpengenalan" placeholder="Nombor kad pengenalan" autocomplete="off" value="<?php echo $row ['nomborkadpengenalan'] ?>">
                <input type="text" name="namapenuh" placeholder="Nama penuh" autocomplete="off" value="<?php echo $row ['namapenuh'] ?>">
                <input type="text" name="kelas" placeholder="Kelas" autocomplete="off" value="<?php echo $row ['kelas'] ?>">
                <input type="submit" value="Kemas kini" name="kemaskini">
            </form>
            <?php
        }
        ?>
    </main>
    <footer>
        <p>Hak cipta terpelihara &copy; 2018 SMK Bandar Damai Pedana</p>
    </footer>
</body>
</html>