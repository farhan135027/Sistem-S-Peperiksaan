<?php session_start () ?>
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
        if (isset ($_SESSION ['namapengguna'])) {
            ?>
            <form action="logkeluar.php" method="post">
                <input type="submit" value="Log keluar">
            </form>
            <?php
        } else {
            ?>
            <form action="logmasuk.php" method="post">
                <input type="text" name="namapengguna" placeholder="Nama pengguna" autocomplete="off">
                <input type="password" name="katalaluan" placeholder="Kata laluan">
                <input type="submit" value="Log masuk">
            </form>
            <form action="daftar.php" method="post">
                <input type="text" name="namapengguna" placeholder="Nama pengguna" autocomplete="off">
                <input type="password" name="katalaluan" placeholder="Kata laluan">
                <input type="submit" value="Daftar">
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