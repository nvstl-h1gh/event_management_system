<?php

require_once "config/database.php";

$database = new Database();
$conn = $database->connect();

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Data_Event.xls");

?>

<table border="1">

    <tr>
        <th>No</th>
        <th>ID</th>
        <th>Nama Peserta</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Nama Event</th>
        <th>Kategori</th>
        <th>Tanggal Event</th>
        <th>Status</th>
    </tr>

<?php

$no = 1;

$query = mysqli_query(
    $conn,
    "SELECT * FROM event_registration ORDER BY id_pendaftaran DESC"
);

while($row = mysqli_fetch_assoc($query)){

?>

<tr>

    <td><?= $no++; ?></td>
    <td><?= $row['id_pendaftaran']; ?></td>
    <td><?= $row['nama_peserta']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['no_hp']; ?></td>
    <td><?= $row['nama_event']; ?></td>
    <td><?= $row['kategori']; ?></td>
    <td><?= $row['tanggal_event']; ?></td>
    <td><?= $row['status']; ?></td>

</tr>

<?php
}
?>

</table>