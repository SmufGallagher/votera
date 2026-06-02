<?php

class Kandidat extends Controller {
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['pemilih'])) {
            header("Location: " . BASE_URL . "/auth?pesan=belum_login");
            exit();
        }
    }

    public function index() {
        $activeSession = $this->model('VotingSession_model')->getActiveSession();

        $kandidatList = $this->model('Kandidat_model')->getKandidatByActiveSession();

        $data = [
            'active_session' => $activeSession,
            'kandidat' => $kandidatList,
            'active' => 'kandidat'
        ];

        $this->template('main/header', $data);
        $this->view('main/kandidat/index', $data);
        $this->template('main/footer');
    }
}