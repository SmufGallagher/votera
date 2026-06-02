<?php

class Dashboard extends Controller {
    public function __construct()
    {
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }

        if(!isset($_SESSION['superadmin'])){
            header("Location: " . BASE_URL . '/auth?pesan=belum_login');
            exit();
        }
    }

    public function stream() {
        session_write_close();
        header("Content-Type: text/event-stream");
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: no');

        set_time_limit(0);

        $pemilihModel = $this->model('Pemilih_model');
        $suaraModel = $this->model('Suara_model');
        $kandidatModel = $this->model('Kandidat_model');
        $sessionModel = $this->model('VotingSession_model');

        while(true) {
            $allPemilih = $pemilihModel->getAll();
            $totalPemilih = count($allPemilih);
            $sudahMemilih = $suaraModel->getTotalSuara();
            $belumMemilih = $totalPemilih - $sudahMemilih;
            $persentase = $totalPemilih > 0 ? round(($sudahMemilih / $totalPemilih) * 100) : 0;
            
            $allSessions = $sessionModel->getAll();
            $statusSistem = 'NON-AKTIF';
            $now = time();
            foreach ($allSessions as $sess) {
                if ($now >= strtotime($sess['starts_at']) && $now <= strtotime($sess['ends_at']) && $sess['status'] === 'aktif') {
                    $statusSistem = 'AKTIF';
                    break;
                }
            }

            $data = [
                'total_pemilih' => $totalPemilih,
                'sudah_memilih' => $sudahMemilih,
                'belum_memilih' => $belumMemilih,
                'persentase' => $persentase,
                'status_sistem' => $statusSistem
            ];

            echo "data: " . json_encode($data) . "\n\n";
            
            if (ob_get_level() > 0) ob_flush();
            flush();

            sleep(1);
        }
    }

    public function index(){
        $pemilihModel = $this->model('Pemilih_model');
        $kandidatModel = $this->model('Kandidat_model');
        $sessionModel = $this->model('VotingSession_model');
        $suaraModel = $this->model('Suara_model');

    
        $allPemilih = $pemilihModel->getAll();
        $allKandidat = $kandidatModel->getAll();
        $allSessions = $sessionModel->getAll();

    
        $totalPemilih = count($allPemilih);
        $sudahMemilih = $suaraModel->getTotalSuara();
        $belumMemilih = $totalPemilih - $sudahMemilih;
        $persentase = $totalPemilih > 0 ? round(($sudahMemilih / $totalPemilih) * 100) : 0;

    
        $totalKandidat = count($allKandidat);

    
        $statusSistem = 'NON-AKTIF';
        $now = time();
        foreach ($allSessions as $sess) {
            $start = strtotime($sess['starts_at']);
            $end = strtotime($sess['ends_at']);
            if ($now >= $start && $now <= $end && $sess['status'] === 'aktif') {
                $statusSistem = 'AKTIF';
                break;
            }
        }

        $data = [
            'active' => 'dashboard',
            'total_pemilih' => $totalPemilih,
            'sudah_memilih' => $sudahMemilih,
            'belum_memilih' => $belumMemilih,
            'persentase' => $persentase,
            'total_kandidat' => $totalKandidat,
            'status_sistem' => $statusSistem
        ];

        $this->template('main/header', $data);
        $this->view('main/dashboard/index', $data);
        $this->template('main/footer');
    }
}