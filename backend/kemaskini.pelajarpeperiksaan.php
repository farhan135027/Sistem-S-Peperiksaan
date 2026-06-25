<?php
session_start ();
if (isset ($_POST ['kemaskini'])) {
    $conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
    $nomborkadpengenalanlama = $_POST ['nomborkadpengenalanlama'];
    $kodpeperiksaanlama = $_POST ['kodpeperiksaanlama'];
    $nomborkadpengenalan = mysqli_real_escape_string ($conn, $_POST ['nomborkadpengenalan']);
    $kodpeperiksaan = mysqli_real_escape_string ($conn, $_POST ['kodpeperiksaan']);
    $subjek = mysqli_real_escape_string ($conn, $_POST ['subjek']);
    if (empty ($nomborkadpengenalanlama) || empty ($kodpeperiksaanlama) || empty ($nomborkadpengenalan) || empty ($kodpeperiksaan) || empty ($subjek)) {
        header ('location: pelajarpeperiksaan.php?notifikasi=Medan kosong.');
        exit ();
    }
    $sql = "UPDATE pelajarpeperiksaan SET nomborkadpengenalan = '$nomborkadpengenalan', kodpeperiksaan = '$kodpeperiksaan', subjek = '$subjek' WHERE nomborkadpengenalan = '$nomborkadpengenalanlama' AND kodpeperiksaan = '$kodpeperiksaanlama'";
    mysqli_query ($conn, $sql);
    $nomborkadpengenalanlama = "";
    $kodpeperiksaanlama = "";
    header ('location: pelajarpeperiksaan.php?notifikasi=Pelajar-Peperiksaan telah berjaya dikemas kini.');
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
        $kodpeperiksaan = mysqli_real_escape_string ($conn, $_POST ['kodpeperiksaan']);
        $subjek = mysqli_real_escape_string ($conn, $_POST ['subjek']);
        $sql = "SELECT * FROM pelajarpeperiksaan WHERE nomborkadpengenalan = '$nomborkadpengenalan' AND kodpeperiksaan = '$kodpeperiksaan'";
        $result = mysqli_query ($conn, $sql);
        while ($row = mysqli_fetch_assoc ($result)) {
            ?>
            <form action="" method="post">
                <input type="hidden" name="nomborkadpengenalanlama" value="<?php echo $row ['nomborkadpengenalan'] ?>">
                <input type="hidden" name="kodpeperiksaanlama" value="<?php echo $row ['kodpeperiksaan'] ?>">
                <?php
                $sql = "SELECT * FROM pelajar";
                $result = mysqli_query ($conn, $sql);
                ?>
                <select name="nomborkadpengenalan">
                    <?php
                    while ($row = mysqli_fetch_assoc ($result)) {
                        ?>
                        <option value="<?php echo $row ['nomborkadpengenalan'] ?>"><?php echo $row ['nomborkadpengenalan'] ?></option>
                        <?php
                    }
                    ?>
                </select>
                <?php
                $sql = "SELECT * FROM peperiksaan";
                $result = mysqli_query ($conn, $sql);
                ?>
                <select name="kodpeperiksaan">
                    <?php
                    while ($row = mysqli_fetch_assoc ($result)) {
                        ?>
                        <option value="<?php echo $row ['kodpeperiksaan'] ?>"><?php echo $row ['kodpeperiksaan'] ?></option>
                        <?php
                    }
                    ?>
                </select>
                <input type="text" name="subjek" placeholder="Subjek" autocomplete="off" value="<?php echo $subjek ?>">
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