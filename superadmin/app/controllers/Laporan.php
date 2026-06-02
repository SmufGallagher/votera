<?php

class Laporan extends Controller {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['superadmin'])) {
            header("Location: " . BASE_URL . "/auth?pesan=belum_login");
            exit();
        }
    }

    public function index() {
        $suaraModel = $this->model('Suara_model');
        $pemilihModel = $this->model('Pemilih_model');
        $sessionModel = $this->model('VotingSession_model');

        $kandidatSuara = $suaraModel->getPerolehanSuara();
        $totalSuara = $suaraModel->getTotalSuara();
        
        $allPemilih = $pemilihModel->getAll();
        $belumMemilih = 0;
        foreach ($allPemilih as $p) {
            if ((int)$p['sudah_memilih'] === 0) {
                $belumMemilih++;
            }
        }

        $allSessions = $sessionModel->getAll();
        $statusVoting = 'Persiapan';
        if (!empty($allSessions)) {
            $statusVoting = ucfirst($allSessions[0]['status']);
        }

        $data = [
            'active' => 'laporan',
            'total_suara' => $totalSuara,
            'belum_memilih' => $belumMemilih,
            'status_voting' => $statusVoting,
            'kandidat' => $kandidatSuara,
            'flash' => $this->getFlash()
        ];

        $this->template('main/header', $data);
        $this->view('main/laporan/index', $data);
        $this->template('main/footer');
    }

    public function stream() {
        session_write_close();
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');

        $suaraModel = $this->model('Suara_model');
        $pemilihModel = $this->model('Pemilih_model');

        while (true) {
            $kandidatSuara = $suaraModel->getPerolehanSuara();
            $totalSuara = $suaraModel->getTotalSuara();
            $allPemilih = $pemilihModel->getAll();
            
            $belumMemilih = 0;
            foreach ($allPemilih as $p) {
                if ((int)$p['sudah_memilih'] === 0) $belumMemilih++;
            }

            $data = [
                'total_suara' => $totalSuara,
                'belum_memilih' => $belumMemilih,
                'kandidat' => $kandidatSuara
            ];

            echo "data: " . json_encode($data) . "\n\n";
            
            ob_flush();
            flush();

            sleep(3);
        }
    }

    private function getFlash() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}