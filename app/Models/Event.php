<?php

require_once "Database.php";

class Event extends DB
{
    // ============================================
    // Menampilkan Semua Data
    // ============================================

    public function getAllData()
    {
        $sql = "SELECT * FROM event_registration
                ORDER BY id_pendaftaran DESC";

        return $this->conn->query($sql);
    }

    // ============================================
    // Menampilkan Data Berdasarkan ID
    // ============================================

    public function getDataById($id)
    {
        $sql = "SELECT * FROM event_registration
                WHERE id_pendaftaran = '$id'";

        return $this->conn->query($sql);
    }

    // ============================================
    // Menambah Data
    // ============================================

    public function tambahData($id, $nama, $email, $nohp, $event, $kategori, $tanggal, $status, $bukti)
    {
        $sql = "INSERT INTO event_registration
                VALUES
                (
                    '$id',
                    '$nama',
                    '$email',
                    '$nohp',
                    '$event',
                    '$kategori',
                    '$tanggal',
                    '$status',
                    '$bukti',
                    CURRENT_TIMESTAMP
                )";

        return $this->conn->query($sql);
    }

    // ============================================
    // Mengubah Data
    // ============================================

    public function editData($id, $nama, $email, $nohp, $event, $kategori, $tanggal, $status, $bukti)
    {
        $sql = "UPDATE event_registration SET

                nama_peserta = '$nama',
                email = '$email',
                no_hp = '$nohp',
                nama_event = '$event',
                kategori = '$kategori',
                tanggal_event = '$tanggal',
                status = '$status',
                bukti = '$bukti'

                WHERE id_pendaftaran = '$id'";

        return $this->conn->query($sql);
    }

    // ============================================
    // Menghapus Data
    // ============================================

    public function hapusData($id)
    {
        $sql = "DELETE FROM event_registration
                WHERE id_pendaftaran = '$id'";

        return $this->conn->query($sql);
    }

    // ============================================
    // Pencarian Data
    // ============================================

    public function cariData($keyword)
    {
        $sql = "SELECT * FROM event_registration
                WHERE nama_peserta LIKE '%$keyword%'
                OR nama_event LIKE '%$keyword%'
                OR kategori LIKE '%$keyword%'";

        return $this->conn->query($sql);
    }

    // ============================================
    // Laporan Data Event
    // ============================================

    public function laporanData()
    {
        $sql = "SELECT * FROM event_registration
                ORDER BY tanggal_event DESC";

        return $this->conn->query($sql);
    }

    // ============================================
    // Total Peserta
    // ============================================

    public function totalPeserta()
    {
        $sql = "SELECT COUNT(*) AS total
                FROM event_registration";

        $query = $this->conn->query($sql);

        return $query->fetch_assoc();
    }

    // ============================================
    // Total Event
    // ============================================

    public function totalEvent()
    {
        $sql = "SELECT COUNT(DISTINCT nama_event) AS total
                FROM event_registration";

        $query = $this->conn->query($sql);

        return $query->fetch_assoc();
    }
}