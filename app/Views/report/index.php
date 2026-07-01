<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../../Models/Event.php";

$event = new Event();

$data = $event->laporanData();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Data Event</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../../../assets/css/style.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h3 class="mb-0">

                Laporan Data Event

            </h3>

        </div>

        <div class="card-body">

            <div class="mb-3">

                <a href="../dashboard/dashboard.php" class="btn btn-secondary">
                    Dashboard
                </a>

                <a href="../../../export_excel.php" class="btn btn-success">
                    Export Excel
                </a>

                <a href="../../../export_pdf.php" class="btn btn-danger">
                    Export PDF
                </a>

            </div>

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>ID</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Nama Event</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                while($row = mysqli_fetch_assoc($data)){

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

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="../../../assets/js/script.js"></script>

</body>
</html>