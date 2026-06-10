<?php
include "koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM guru");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pendataan Guru</title>
</head>
<body>

<h2>Sistem Pendataan Guru</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>NIP</th>
        <th>Nama Guru</th>
        <th>Mata Pelajaran</th>
        <th>No Telepon</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nip']; ?></td>
        <td><?php echo $row['nama_guru']; ?></td>
        <td><?php echo $row['mata_pelajaran']; ?></td>
        <td><?php echo $row['no_telp']; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>