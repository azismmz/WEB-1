<!DOCTYPE html>
<html>

<head>
    <title> Data Mahasiswa </title>
    <meta charset="utf-8">
</head>

<body>
    <?php
    $nama = $_POST['nama'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $jeniskel = $_POST['jeniskel'] ?? '';
    $pekerjaan = $_POST['pekerjaan'] ?? '';
    $hobi1 = $_POST['hobi1'] ?? '';
    $hobi2 = $_POST['hobi2'] ?? '';

    $hobi3 = $_POST['hobi3'] ? $_POST['hobi3'] : 'Tidak Ada Inputan';

    // if ($_POST['hobi3']) {
    //     $hobi3 = $_POST['hobi3'];
    // } else {
    //     $hobi3 = 'Tidak Ada Inputan';
    // }
    ?>

    <table border="1" bgcolor="Cyan">
        <tr>
            <td colspan="2" align="center"><b>Data Mahasiswa</b></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><?php echo $nama; ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><?php echo $alamat; ?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td><?php echo $jeniskel; ?></td>
        </tr>
        <tr>
            <td>Pekerjaan</td>
            <td><?php echo $pekerjaan; ?></td>
        </tr>
        <tr>
            <td>Hobi</td>
            <td><?php echo $hobi1 . ($hobi2 ? ', ' . $hobi2 : '') . ($hobi3 ? ', ' . $hobi3 : ''); ?></td>
        </tr>
    </table>

    <p><a href="forminputanmahasiswa.php">INPUT DATA LAGI</a></p>

</body>

</html>