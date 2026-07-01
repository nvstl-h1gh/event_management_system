<?php

require_once __DIR__ . '/../Models/Event.php';
class EventController
{

    private $event;

    // Constructor
    public function __construct()
    {

        $this->event = new Event();

    }

    // ===========================================
    // Menampilkan Semua Data
    // ===========================================

    public function tampilData()
    {

        $data = $this->event->getAllData();

        return $data;

    }

    // ===========================================
    // Menampilkan Data Berdasarkan ID
    // ===========================================

    public function tampilDataById($id)
    {

        $data = $this->event->getDataById($id);

        return $data;

    }

    // ===========================================
    // Menyimpan Data
    // ===========================================

    public function simpanData()
    {

        $id_pendaftaran = $_POST['id_pendaftaran'];
        $nama_peserta   = $_POST['nama_peserta'];
        $email          = $_POST['email'];
        $no_hp          = $_POST['no_hp'];
        $nama_event     = $_POST['nama_event'];
        $kategori       = $_POST['kategori'];
        $tanggal_event  = $_POST['tanggal_event'];
        $status         = $_POST['status'];

        $bukti = $_FILES['bukti']['name'];
        $tmp   = $_FILES['bukti']['tmp_name'];

        move_uploaded_file(
            $tmp,
            "../../assets/uploads/" . $bukti
        );

        $this->event->tambahData(

            $id_pendaftaran,
            $nama_peserta,
            $email,
            $no_hp,
            $nama_event,
            $kategori,
            $tanggal_event,
            $status,
            $bukti

        );

        header("Location: ../Views/event/index.php");

    }

    // ===========================================
    // Mengubah Data
    // ===========================================

    public function updateData()
    {

        $id_pendaftaran = $_POST['id_pendaftaran'];
        $nama_peserta   = $_POST['nama_peserta'];
        $email          = $_POST['email'];
        $no_hp          = $_POST['no_hp'];
        $nama_event     = $_POST['nama_event'];
        $kategori       = $_POST['kategori'];
        $tanggal_event  = $_POST['tanggal_event'];
        $status         = $_POST['status'];

        if ($_FILES['bukti']['name'] != "") {

            $bukti = $_FILES['bukti']['name'];

            move_uploaded_file(

                $_FILES['bukti']['tmp_name'],

                "../../assets/uploads/" . $bukti

            );

        } else {

            $bukti = $_POST['bukti_lama'];

        }

        $this->event->editData(

            $id_pendaftaran,
            $nama_peserta,
            $email,
            $no_hp,
            $nama_event,
            $kategori,
            $tanggal_event,
            $status,
            $bukti

        );

        header("Location: ../Views/event/index.php");

    }

    // ===========================================
    // Menghapus Data
    // ===========================================

    public function hapusData($id)
    {

        $this->event->hapusData($id);

        header("Location: ../Views/event/index.php");

    }

    // ===========================================
    // Pencarian Data
    // ===========================================

    public function cariData($keyword)
    {

        $data = $this->event->cariData($keyword);

        return $data;

    }

}

$controller = new EventController();

if (isset($_POST['simpan'])) {

    $controller->simpanData();

}

if (isset($_POST['update'])) {

    $controller->updateData();

}

if (isset($_GET['hapus'])) {

    $controller->hapusData($_GET['hapus']);

}

?>