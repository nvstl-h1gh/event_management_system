<?php

session_start();

if (!isset($_SESSION['login'])) {

    header("Location: ../auth/login.php");
    exit();

}

require_once "../../Controllers/EventController.php";

$id = $_GET['id'];

$data = $controller->tampilDataById($id);

$row = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Data Event</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header bg-warning">

                    <h3>Edit Data Event</h3>

                </div>

                <div class="card-body">

                    <form action="../../Controllers/EventController.php"
                          method="POST"
                          enctype="multipart/form-data">

                        <input
                            type="hidden"
                            name="bukti_lama"
                            value="<?= $row['bukti']; ?>">

                        <div class="mb-3">

                            <label>ID Pendaftaran</label>

                            <input
                                type="number"
                                name="id_pendaftaran"
                                class="form-control"
                                value="<?= $row['id_pendaftaran']; ?>"
                                readonly>

                        </div>

                        <div class="mb-3">

                            <label>Nama Peserta</label>

                            <input
                                type="text"
                                name="nama_peserta"
                                class="form-control"
                                value="<?= $row['nama_peserta']; ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>Email</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="<?= $row['email']; ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>No HP</label>

                            <input
                                type="text"
                                name="no_hp"
                                class="form-control"
                                value="<?= $row['no_hp']; ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>Nama Event</label>

                            <input
                                type="text"
                                name="nama_event"
                                class="form-control"
                                value="<?= $row['nama_event']; ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>Kategori</label>

                            <select
                                name="kategori"
                                class="form-select">

                                <option value="Seminar" <?= ($row['kategori']=="Seminar") ? "selected" : ""; ?>>Seminar</option>

                                <option value="Workshop" <?= ($row['kategori']=="Workshop") ? "selected" : ""; ?>>Workshop</option>

                                <option value="Pelatihan" <?= ($row['kategori']=="Pelatihan") ? "selected" : ""; ?>>Pelatihan</option>

                                <option value="Lomba" <?= ($row['kategori']=="Lomba") ? "selected" : ""; ?>>Lomba</option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label>Tanggal Event</label>

                            <input
                                type="date"
                                name="tanggal_event"
                                class="form-control"
                                value="<?= $row['tanggal_event']; ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>Status</label>

                            <select
                                name="status"
                                class="form-select">

                                <option value="Pending" <?= ($row['status']=="Pending") ? "selected" : ""; ?>>Pending</option>

                                <option value="Lunas" <?= ($row['status']=="Lunas") ? "selected" : ""; ?>>Lunas</option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label>Bukti Pembayaran Lama</label>

                            <br>

                            <?php

                            if($row['bukti'] != ""){

                            ?>

                            <img src="../../../assets/uploads/<?= $row['bukti']; ?>" width="150">

                            <?php

                            }else{

                                echo "Belum ada bukti pembayaran.";

                            }

                            ?>

                        </div>

                        <div class="mb-3">

                            <label>Upload Bukti Baru</label>

                            <input
                                type="file"
                                name="bukti"
                                class="form-control">

                        </div>

                        <button
                            type="submit"
                            name="update"
                            class="btn btn-warning">

                            Update

                        </button>

                        <a href="index.php"
                           class="btn btn-secondary">

                            Kembali

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>