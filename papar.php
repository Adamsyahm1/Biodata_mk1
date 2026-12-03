
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Pelajar</title>
</head>
<body>

    <h2>BIODATA PELAJAR</h2>

    Nama Penuh: <?php echo $_SESSION['nama']; ?>
    <br><br>

    No. Kad Pengenalan: <?php echo $_SESSION['ic']; ?>
    <br><br>

    No. Pendaftaran: <?php echo $_SESSION['pendaftaran']; ?>
    <br><br>

    Kursus: <?php echo $_SESSION['kursus']; ?>
    <br><br>

    Semester: <?php echo $_SESSION['semester']; ?>
    <br><br>

    Jantina: <?php echo $_SESSION['jantina']; ?>
    <br><br>

    No. Telefon: <?php echo $_SESSION['telefon']; ?>
    <br><br>

    Alamat: <?php echo $_SESSION['alamat']; ?>
    <br><br>

    <a href="index.php">Kembali</a>

</body>
</html>
