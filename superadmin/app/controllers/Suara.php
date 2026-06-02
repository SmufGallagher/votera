<?php

class Suara extends Controller {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['superadmin'])) {
            header("Location: " . BASE_URL . "/auth?pesan=belum_login");
            exit();
        }
    }

    public function index() {
        $suaraModel = $this->model('Suara_model');

        $data = [
            'active' => 'suara',
            'perolehan' => $suaraModel->getPerolehanSuara(),
            'total_suara' => $suaraModel->getTotalSuara(),
            'golput' => $suaraModel->getTotalGolput(),
            'flash' => $_SESSION['flash'] ?? null,
        ];
        unset($_SESSION['flash']);

        $this->template('main/header', $data);
        $this->view('main/suara/index', $data);
        $this->template('main/footer');
    }

    public function delete($id) {
        $sukses = $this->model('Suara_model')->delete($id);
        $_SESSION['flash'] = $sukses
            ? ['type' => 'success', 'message' => 'Data suara berhasil dihapus.']
            : ['type' => 'error', 'message' => 'Gagal menghapus data suara.'];
        header("Location: " . BASE_URL . "/suara");
        exit();
    }

    public function reset() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/suara");
            exit();
        }
        $sukses = $this->model('Suara_model')->resetAll();
        $_SESSION['flash'] = $sukses
            ? ['type' => 'success', 'message' => 'Seluruh data suara berhasil direset.']
            : ['type' => 'error', 'message' => 'Gagal mereset data suara.'];
        header("Location: " . BASE_URL . "/suara");
        exit();
    }

    public function stream() {
        session_write_close();

        header("Content-Type: text/event-stream");
        header("Cache-Control: no-cache");
        header("Connection: keep-alive");
        header("X-Accel-Buffering: no");

        if (ob_get_level() > 0) {
            while (ob_get_level() > 0) ob_end_clean();
        }

        $suaraModel = $this->model('Suara_model');

        while (true) {
            if (connection_aborted()) break;

            $data = [
                'perolehan' => $suaraModel->getPerolehanSuara(),
                'total_suara' => $suaraModel->getTotalSuara(),
                'golput' => $suaraModel->getTotalGolput(),
            ];

            echo "data: " . json_encode($data) . "\n\n";

            flush();
            sleep(3);
        }
    }
}