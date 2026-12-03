
<!DOCTYPE html>
<html>
<head>
    <title>Borang Biodata Pelajar</title>
</head>
<body>

    <h2>BORANG BIODATA PELAJAR</h2>

    <form action="proses.php" method="POST">

        Nama Penuh:
        <input type="text" name="nama" required>
        <br><br>

        No. Kad Pengenalan:
        <input type="text" name="ic" required>
        <br><br>

        No. Pendaftaran:
        <input type="text" name="pendaftaran" required>
        <br><br>

        Kursus:
        <input type="text" name="kursus" required>
        <br><br>

        Semester:
        <input type="text" name="semester" required>
        <br><br>

        Jantina:
        <input type="radio" name="jantina" value="Lelaki" required> Lelaki
        <input type="radio" name="jantina" value="Perempuan"> Perempuan
        <br><br>

        No. Telefon:
        <input type="text" name="telefon" required>
        <br><br>

        Alamat:
        <textarea name="alamat" required></textarea>
        <br><br>

        <input type="submit" value="Hantar">

    </form>

</body>
</html>
