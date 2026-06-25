<?php
session_start ();
if (isset ($_POST ['kemaskini'])) {
    $conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
    $kodpeperiksaanlama = $_POST ['kodpeperiksaanlama'];
    $kodpeperiksaan = mysqli_real_escape_string ($conn, $_POST ['kodpeperiksaan']);
    $namapeperiksaan = mysqli_real_escape_string ($conn, $_POST ['namapeperiksaan']);
    if (empty ($kodpeperiksaanlama) || empty ($kodpeperiksaan) || empty ($namapeperiksaan)) {
        header ('location: peperiksaan.php?notifikasi=Medan kosong.');
        exit ();
    }
    $sql = "UPDATE peperiksaan SET kodpeperiksaan = '$kodpeperiksaan', namapeperiksaan = '$namapeperiksaan' WHERE kodpeperiksaan = '$kodpeperiksaanlama'";
    mysqli_query ($conn, $sql);
    $kodpeperiksaanlama = "";
    header ('location: peperiksaan.php?notifikasi=Pelajar telah berjaya dikemas kini.');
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
        $kodpeperiksaan = mysqli_real_escape_string ($conn, $_POST ['kodpeperiksaan']);
        $sql = "SELECT * FROM peperiksaan WHERE kodpeperiksaan = '$kodpeperiksaan'";
        $result = mysqli_query ($conn, $sql);
        while ($row = mysqli_fetch_assoc ($result)) {
            ?>
            <form action="" method="post">
                <input type="hidden" name="kodpeperiksaanlama" value="<?php echo $row ['kodpeperiksaan'] ?>">
                <input type="text" name="kodpeperiksaan" placeholder="Kod peperiksaan" autocomplete="off" value="<?php echo $row ['kodpeperiksaan'] ?>">
                <input type="text" name="namapeperiksaan" placeholder="Nama peperiksaan" autocomplete="off" value="<?php echo $row ['namapeperiksaan'] ?>">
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