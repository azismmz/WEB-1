<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Masukkan Data</title>
</head>

<body>
    <h1>Masukkan Identitas Anda</h1>

    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <pre>
Isikan Nama        : <input type="text" name="nama" />
Isikan No Telepon  : <input type="text" name="telp" />
Isikan Alamat      : <textarea name="alamat" rows="5" cols="40"></textarea>
<input type="submit" value="Tampil"/><input type="reset" value="Batal"/>
</pre>
    </form>

    <?php
    // Proses penampilan data jika form disubmit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama = $_POST['nama'] ?? '';
        $telp = $_POST['telp'] ?? '';
        $alamat = $_POST['alamat'] ?? '';

        // Tampilkan hanya jika field tidak kosong
        if (!empty($nama)) {
            echo "Nama : " . htmlspecialchars($nama) . " <br>";
        }
        if (!empty($telp)) {
            echo "No Telepon : " . htmlspecialchars($telp) . " <br>";
        }
        if (!empty($alamat)) {
            echo "Alamat : " . nl2br(htmlspecialchars($alamat)) . "";
        }
    }
    ?>

</body>

</html>