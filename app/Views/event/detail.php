<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../../Controllers/EventController.php";

$controller = new EventController();

$data = $controller->tampilDataById($_GET['id']);

$row = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Data Event</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../../assets/css/style.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-info text-white">

            <h3 class="mb-0">
                Detail Data Event
            </h3>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="30%">ID Pendaftaran</th>

                    <td><?= $row['id_pendaftaran']; ?></td>

                </tr>

                <tr>

                    <th>Nama Peserta</th>

                    <td><?= $row['nama_peserta']; ?></td>

                </tr>

                <tr>

                    <th>Email</th>

                    <td><?= $row['email']; ?></td>

                </tr>

                <tr>

                    <th>No HP</th>

                    <td><?= $row['no_hp']; ?></td>

                </tr>

                <tr>

                    <th>Nama Event</th>

                    <td><?= $row['nama_event']; ?></td>

                </tr>

                <tr>

                    <th>Kategori</th>

                    <td><?= $row['kategori']; ?></td>

                </tr>

                <tr>

                    <th>Tanggal Event</th>

                    <td><?= $row['tanggal_event']; ?></td>

                </tr>

                <tr>

                    <th>Status</th>

                    <td>

                        <?php

                        if ($row['status'] == "Lunas") {

                            echo "<span class='badge bg-success'>Lunas</span>";

                        } elseif ($row['status'] == "Pending") {

                            echo "<span class='badge bg-warning text-dark'>Pending</span>";

                        } else {

                            echo "<span class='badge bg-danger'>Belum Bayar</span>";

                        }

                        ?>

                    </td>

                </tr>

                <tr>

                    <th>Bukti Pembayaran</th>

                    <td>

                        <?php

                        if ($row['bukti'] != "") {

                        ?>

                            <img
                                src="../../../assets/uploads/<?= $row['bukti']; ?>"
                                class="img-thumbnail"
                                width="300">

                        <?php

                        } else {

                            echo "<span class='text-danger'>Belum ada bukti pembayaran.</span>";

                        }

                        ?>

                    </td>

                </tr>

            </table>

            <a href="index.php" class="btn btn-secondary">

                Kembali

            </a>

            <a href="edit.php?id=<?= $row['id_pendaftaran']; ?>" class="btn btn-warning">

                Edit Data

            </a>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

        <script src="../../../assets/js/script.js"></script>

</body>
</html>