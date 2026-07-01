<?php

require_once __DIR__ . '/../Models/Event.php';

class ReportController
{

    private $event;

    public function __construct()
    {

        $this->event = new Event();

    }

    // ============================================
    // Menampilkan Laporan
    // ============================================

    public function tampilLaporan()
    {

        $data = $this->event->laporanData();

        return $data;

    }

}

$report = new ReportController();

?>