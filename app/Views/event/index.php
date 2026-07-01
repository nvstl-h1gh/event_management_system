<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../../Controllers/EventController.php";

$controller = new EventController();

if (isset($_GET['cari'])) {
    $data = $controller->cariData($_GET['keyword']);
} else {
    $data = $controller->tampilData();
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Event</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../../assets/css/style.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row">

        <div class="col-md-12">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h3 class="mb-0">Data Pendaftaran Event</h3>

                </div>

                <div class="card-body">

                    <div class="row mb-3">

                        <div class="col-md-6">

                            <a href="tambah.php" class="btn btn-success">
                                Tambah Data
                            </a>

                            <a href="../dashboard/dashboard.php" class="btn btn-secondary">
                                Dashboard
                            </a>

                            <a href="../report/index.php" class="btn btn-dark">
                                Report
                            </a>

                        </div>

                        <div class="col-md-6">

                            <form method="GET">

                                <div class="input-group">

                                    <input
                                        type="text"
                                        name="keyword"
                                        class="form-control"
                                        placeholder="Cari Nama Peserta / Event">

                                    <button
                                        type="submit"
                                        name="cari"
                                        class="btn btn-primary">

                                        Cari

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                    <table class="table table-bordered table-hover table-striped align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>No</th>
                                <th>ID</th>
                                <th>Nama Peserta</th>
                                <th>Email</th>
                                <th>No HP</th>
                                <th>Event</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Bukti</th>
                                <th width="220">Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        $no = 1;

                        while ($row = mysqli_fetch_assoc($data)) {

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

                            <td>

                                <?php if ($row['bukti'] != "") { ?>

                                    <img src="../../../assets/uploads/<?= $row['bukti']; ?>"
                                         width="80"
                                         class="img-thumbnail">

                                <?php } else { ?>

                                    <span class="text-danger">
                                        Tidak Ada
                                    </span>

                                <?php } ?>

                            </td>

                            <td>

                                <a href="detail.php?id=<?= $row['id_pendaftaran']; ?>"
                                   class="btn btn-info btn-sm">

                                    Detail

                                </a>

                                <a href="edit.php?id=<?= $row['id_pendaftaran']; ?>"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <a href="../../Controllers/EventController.php?hapus=<?= $row['id_pendaftaran']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">

                                    Hapus

                                </a>

                            </td>

                        </tr>

                        <?php

                        }

                        ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

        <script src="../../../assets/js/script.js"></script>

</body>
</html>