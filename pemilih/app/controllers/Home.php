<?php

class Home extends Controller {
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

    public function stream() {
    session_write_close(); 
    
    header("Content-Type: text/event-stream");
    header('Cache-Control: no-cache');
    header('Connection: keep-alive');
    
    $suaraModel = $this->model('Suara_model');
    $sessionModel = $this->model('VotingSession_model');

    $lastStatus = (bool)$sessionModel->getActiveSession();

    while (true) {
        $activeSession = $sessionModel->getActiveSession();
        $isActive = (bool)$activeSession;
        
        $totalVotes = 0;
        if ($isActive) {
            $voteData = $suaraModel->getCounts($activeSession['id']);
            $totalVotes = $voteData ? $voteData['total_votes'] : 0;
        }

        $statusChanged = ($isActive !== $lastStatus);
        
        $data = [
            'total_votes' => $totalVotes,
            'status_changed' => $statusChanged,
            'debug_random' => $sessionModel,
            'ends_at' => date('d M Y, H:i', strtotime($activeSession['ends_at']))
        ];

        echo "data: " . json_encode($data) . "\n\n";
        
        if (ob_get_level() > 0) ob_flush();
        flush();
        
        $lastStatus = $isActive;
        sleep(3);
    }
}

    public function index() {
        $activeSession = $this->model('VotingSession_model')->getActiveSession();
        
        $totalVotes = 0;
        $hasVoted = false;
        
        if ($activeSession) {
            $voteData = $this->model('Suara_model')->getCounts($activeSession['id']);
            $totalVotes = $voteData ? $voteData['total_votes'] : 0;
            
            $hasVoted = $this->model('Suara_model')->checkHasVoted(
                $_SESSION['pemilih']['id'], 
                $activeSession['id']
            );
            $_SESSION['pemilih']['sudah_memilih'] = $hasVoted ? 1 : 0;
        }

        $data = [
            'active' => 'dashboard',
            'active_session' => $activeSession,
            'total_votes' => $totalVotes
        ];

        $this->template('main/header', $data);
        $this->view('main/home/index', $data);
        $this->template('main/footer');
    }
}