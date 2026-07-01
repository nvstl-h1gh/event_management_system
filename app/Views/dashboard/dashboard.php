<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../../Models/Event.php";

$event = new Event();

$totalPeserta = $event->totalPeserta();
$totalEvent   = $event->totalEvent();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Event Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="../../../assets/css/style.css" rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">

        <div class="container">

            <a class="navbar-brand" href="#">
                Event Management System
            </a>

            <div class="ms-auto">

                <a href="../event/index.php" class="btn btn-outline-light btn-sm">
                    Data Event
                </a>

                <a href="../report/index.php" class="btn btn-outline-light btn-sm">
                    Report
                </a>

                <span class="text-white ms-3 me-3">
                    <?= $_SESSION['nama']; ?>
                </span>

                <a href="../../../logout.php" class="btn btn-light btn-sm">
                    Logout
                </a>

            </div>

        </div>

    </nav>

    <div class="container mt-5">

        <div class="row">

            <div class="col-md-4 mb-3">

                <div class="card text-bg-primary shadow">

                    <div class="card-body">

                        <h5>Total Peserta</h5>

                        <h2><?= $totalPeserta['total']; ?></h2>

                    </div>

                </div>

            </div>

            <div class="col-md-4 mb-3">

                <div class="card text-bg-success shadow">

                    <div class="card-body">

                        <h5>Total Event</h5>

                        <h2><?= $totalEvent['total']; ?></h2>

                    </div>

                </div>

            </div>

            <div class="col-md-4 mb-3">

                <div class="card text-bg-dark shadow">

                    <div class="card-body">

                        <h5>User Login</h5>

                        <h5><?= $_SESSION['nama']; ?></h5>

                    </div>

                </div>

            </div>

        </div>

        <div class="card shadow mt-4">

            <div class="card-body">

                <h4>Selamat Datang</h4>

                <hr>

                <p class="text-muted">
                    Tanggal :
                    <?= date("d F Y"); ?>
                </p>

                <p>
                    Selamat datang di aplikasi
                    <b>Event Management System</b>.
                </p>

                <p>
                    Gunakan menu yang tersedia untuk mengelola data pendaftaran event.
                </p>

                <hr>

                <a href="../event/index.php" class="btn btn-primary">
                    Kelola Data Event
                </a>

                <a href="../report/index.php" class="btn btn-success">
                    Laporan
                </a>

                <a href="../../../export_excel.php" class="btn btn-warning">
                    Export Excel
                </a>

                <a href="../../../export_pdf.php" class="btn btn-danger">
                    Export PDF
                </a>

            </div>

        </div>

        <footer class="text-center mt-5 mb-3">

            <hr>

            <p class="text-secondary">

                © <?= date("Y"); ?> Event Management System

            </p>

        </footer>

    </div>
            <script src="../../../assets/js/script.js"></script>

</body>
</html>
