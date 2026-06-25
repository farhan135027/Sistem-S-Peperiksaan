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
        <form method="post">
            <input type="text" name="pertanyaan" autocomplete="off">
            <input type="submit" value="Tapis" name="submit">
        </form>
        <!-- Senarai pelajar (table) -->
        <table>
            <tr>
                <th>Nombor kad pengenalan</th>
                <th>Nama penuh</th>
                <th>Kelas</th>
                <?php
                // Jika pengguna telah log masuk,
                if (isset ($_SESSION ['namapengguna'])) {
                    ?>
                    <th>Tindakan</th>
                    <?php
                }
                ?>
            </tr>
            <?php
            $conn = mysqli_connect ('database', 'root', 'admin', 'farhan');
            // Jika pengguna telah menekan butang 'Tapis',
            if (isset ($_POST ['submit'])) {
                $pertanyaan = mysqli_real_escape_string ($conn, $_POST ['pertanyaan']);
                // Cari pelajar yang berkaitan dengan apa yang dicari.
                $sql = "SELECT * FROM pelajar WHERE nomborkadpengenalan LIKE '%$pertanyaan%' OR namapenuh LIKE '%$pertanyaan%' OR kelas LIKE '%$pertanyaan%'";
            } else {
                $sql = "SELECT * FROM pelajar";
            }
            $result = mysqli_query ($conn, $sql);
            while ($row = mysqli_fetch_assoc ($result)) {
                ?>
                <tr>
                    <td><?php echo $row ['nomborkadpengenalan'] ?></td>
                    <td><?php echo $row ['namapenuh'] ?></td>
                    <td><?php echo $row ['kelas'] ?></td>
                    <?php
                    if (isset ($_SESSION ['namapengguna'])) {
                        ?>
                        <td>
                        <form action="kemaskini.pelajar.php" method="post">
                            <input type="hidden" name="nomborkadpengenalan" value="<?php echo $row ['nomborkadpengenalan'] ?>">
                            <input type="submit" value="Kemas kini" name="submit">
                        </form>
                        <form action="padam.pelajar.php" method="post">
                            <input type="hidden" name="nomborkadpengenalan" value="<?php echo $row ['nomborkadpengenalan'] ?>">
                            <input type="submit" value="Padam" name="submit">
                        </form>
                        </td>
                        <?php
                    }
                    ?>
                </tr>
                <?php
            }
            ?>
        </table>
        <?php
        if (isset ($_SESSION ['namapengguna'])) {
            ?>
            <form action="tambah.pelajar.php" method="post">
                <input type="text" name="nomborkadpengenalan" placeholder="Nombor kad pengenalan" autocomplete="off">
                <input type="text" name="namapenuh" placeholder="Nama penuh" autocomplete="off">
                <input type="text" name="kelas" placeholder="Kelas" autocomplete="off">
                <input type="submit" value="Tambah" name="submit">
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