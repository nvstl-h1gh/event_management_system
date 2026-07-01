<?php

session_start();

if (!isset($_SESSION['login'])) {

    header("Location: ../auth/login.php");
    exit();

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Data Event</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    <h3>Tambah Data Event</h3>

                </div>

                <div class="card-body">

                    <form action="../../Controllers/EventController.php"
                          method="POST"
                          enctype="multipart/form-data">

                        <div class="mb-3">

                            <label class="form-label">
                                ID Pendaftaran
                            </label>

                            <input
                                type="number"
                                name="id_pendaftaran"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Peserta
                            </label>

                            <input
                                type="text"
                                name="nama_peserta"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nomor HP
                            </label>

                            <input
                                type="text"
                                name="no_hp"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Event
                            </label>

                            <input
                                type="text"
                                name="nama_event"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Kategori Event
                            </label>

                            <select
                                name="kategori"
                                class="form-select">

                                <option value="">-- Pilih Kategori --</option>
                                <option value="Seminar">Seminar</option>
                                <option value="Workshop">Workshop</option>
                                <option value="Pelatihan">Pelatihan</option>
                                <option value="Lomba">Lomba</option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Tanggal Event
                            </label>

                            <input
                                type="date"
                                name="tanggal_event"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Status Pembayaran
                            </label>

                            <select
                                name="status"
                                class="form-select">

                                <option value="Pending">Pending</option>
                                <option value="Lunas">Lunas</option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Upload Bukti Pembayaran
                            </label>

                            <input
                                type="file"
                                name="bukti"
                                class="form-control">

                        </div>

                        <button
                            type="submit"
                            name="simpan"
                            class="btn btn-success">

                            Simpan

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