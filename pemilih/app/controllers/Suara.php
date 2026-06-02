<?php

class Suara extends Controller {
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['pemilih'])) {
            header("Location: " . BASE_URL . "/auth?pesan=belum_login");
            exit();
        }
    }

    public function index() {
        $pemilih = $_SESSION['pemilih'];
        
        $activeSession = $this->model('VotingSession_model')->getActiveSession();

        if (!$activeSession) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Tidak ada sesi pemilihan yang aktif saat ini.'];
            header("Location: " . BASE_URL . "/home");
            exit();
        }

        $hasVoted = $this->model('Suara_model')->checkHasVoted($pemilih['id'], $activeSession['id']);
        if ($hasVoted) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Anda sudah menggunakan hak pilih Anda pada sesi ini!'];
            header("Location: " . BASE_URL . "/home");
            exit();
        }

        $allKandidat = $this->model('Kandidat_model')->getAll();
        $kandidatSesi = array_filter($allKandidat, function($k) use ($activeSession) {
            return $k['session_id'] == $activeSession['id'];
        });

        $data = [
            'active' => 'bilik_suara',
            'session' => $activeSession,
            'kandidat' => $kandidatSesi
        ];

        $this->template('main/header', $data);
        $this->view('main/suara/index', $data);
        $this->template('main/footer');
    }

    public function coblos() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/suara");
            exit();
        }

        $pemilihId = $_SESSION['pemilih']['id'];
        $kandidatId = filter_input(INPUT_POST, 'kandidat_id', FILTER_VALIDATE_INT);
        $sessionId = filter_input(INPUT_POST, 'session_id', FILTER_VALIDATE_INT);

        if (!$kandidatId || !$sessionId) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Parameter data pencoblosan tidak valid.'];
            header("Location: " . BASE_URL . "/suara");
            exit();
        }

        $hasVoted = $this->model('Suara_model')->checkHasVoted($pemilihId, $sessionId);
        if ($hasVoted) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Aksi ilegal terdeteksi. Anda sudah memilih sebelumnya!'];
            header("Location: " . BASE_URL . "/home");
            exit();
        }

        $sukses = $this->model('Suara_model')->coblos($pemilihId, $kandidatId, $sessionId);

        if ($sukses) {
            $_SESSION['pemilih']['sudah_memilih'] = 1;
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Suara Anda berhasil disimpan! Terima kasih telah berpartisipasi dalam demokrasi Votera.'];
            header("Location: " . BASE_URL . "/home");
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Terjadi kesalahan sistem saat menyimpan suara Anda. Silakan coba lagi.'];
            header("Location: " . BASE_URL . "/suara");
        }
        exit();
    }

    public function stream() {
        session_write_close();
        header("Content-Type: text/event-stream");
        header("Cache-Control: no-cache, no-store, must-revalidate");
        header("Connection: keep-alive");
        header("X-Accel-Buffering: no");

        if (ob_get_level() > 0) {
            while (ob_get_level() > 0) ob_end_clean();
        }

        $pemilihId = $_SESSION['pemilih']['id'] ?? 0;
        $suaraModel = $this->model('Suara_model');
        $sessionModel = $this->model('VotingSession_model');
        $kandidatModel = $this->model('Kandidat_model');

        while (true) {
            $session = $sessionModel->getActiveSession();
            $isActive = !empty($session);
            $kandidatList = [];
            $hasVoted = false;

            if ($isActive) {
                $hasVoted = $suaraModel->checkHasVoted($pemilihId, $session['id']);
                $allKandidat = $kandidatModel->getAll();
                $kandidatList = array_values(array_filter($allKandidat, function($k) use ($session) {
                    return $k['session_id'] == $session['id'];
                }));
            }

            $data = [
                'is_active' => $isActive,
                'has_voted' => $hasVoted,
                'kandidat' => $kandidatList
            ];

            echo "data: " . json_encode($data) . "\n\n";
            
            flush();
            sleep(3);
        }
    }
}
