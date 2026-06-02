<?php

class VotingSession extends Controller {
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
        $data = [
            'active' => 'voting_session',
            'sessions' => $this->model('VotingSession_model')->getAll(),
            'flash' => $this->getFlash()
        ];

        $this->template('main/header', $data);
        $this->view('main/voting_session/index', $data);
        $this->template('main/footer');
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            $this->redirectWithFlash('error', 'Method HTTP tidak valid.');
        }

        $data = $this->payload();
        $errors = $this->validate($data);

        if ($errors) {
            $this->redirectWithFlash('error', implode(' ', $errors));
        }

        try {
            $this->model('VotingSession_model')->create($data);
            $this->redirectWithFlash('success', 'Sesi pemilihan berhasil ditambahkan.');
        } catch (PDOException $e) {
            $this->redirectWithFlash('error', 'Gagal menambahkan sesi pemilihan. Periksa format data.');
        }
    }

    public function update($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== "POST" || !$id) {
            $this->redirectWithFlash('error', 'Permintaan update tidak valid.');
        }

        $model = $this->model('VotingSession_model');
        if (!$model->getById($id)) {
            $this->redirectWithFlash('error', 'Sesi pemilihan tidak ditemukan.');
        }

        $data = $this->payload();
        $errors = $this->validate($data);

        if ($errors) {
            $this->redirectWithFlash('error', implode(' ', $errors));
        }

        try {
            $model->update($id, $data);
            $this->redirectWithFlash('success', 'Sesi pemilihan berhasil diperbarui.');
        } catch (PDOException $e) {
            $this->redirectWithFlash('error', 'Gagal memperbarui sesi pemilihan. Periksa data kembali.');
        }
    }

    public function delete($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== "POST" || !$id) {
            $this->redirectWithFlash('error', 'Permintaan hapus tidak valid.');
        }

        try {
            $deleted = $this->model('VotingSession_model')->delete($id);
            if (!$deleted) {
                $this->redirectWithFlash('error', 'Sesi pemilihan tidak ditemukan.');
            }
            $this->redirectWithFlash('success', 'Sesi pemilihan berhasil dihapus.');
        } catch (PDOException $e) {
            $this->redirectWithFlash('error', 'Gagal menghapus sesi karena masih terhubung dengan data kandidat atau suara.');
        }
    }

    private function payload() {
        return [
            'title' => trim($_POST['title'] ?? ''),
            'starts_at' => trim($_POST['starts_at'] ?? ''),
            'ends_at' => trim($_POST['ends_at'] ?? ''),
            'status' => trim($_POST['status'] ?? 'persiapan')
        ];
    }

    private function validate($data) {
        $errors = [];

        if ($data['title'] === '') {
            $errors[] = 'Nama sesi wajib diisi.';
        }
        if ($data['starts_at'] === '') {
            $errors[] = 'Waktu mulai wajib ditentukan.';
        }
        if ($data['ends_at'] === '') {
            $errors[] = 'Waktu selesai wajib ditentukan.';
        }
        if (!in_array($data['status'], ['persiapan', 'aktif', 'selesai'])) {
            $errors[] = 'Status sesi tidak valid.';
        }
        
        if ($data['starts_at'] !== '' && $data['ends_at'] !== '') {
            if (strtotime($data['starts_at']) >= strtotime($data['ends_at'])) {
                $errors[] = 'Waktu mulai harus lebih awal dibanding waktu selesai.';
            }
        }

        return $errors;
    }

    private function redirectWithFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        header("Location: " . BASE_URL . "/votingsession");
        exit();
    }

    private function getFlash() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    public function closeActiveSession() {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Method HTTP tidak valid.'];
            header("Location: " . BASE_URL . "/dashboard");
            exit();
        }

        try {
            $updated = $this->model('VotingSession_model')->closeActiveSession();
            
            if ($updated > 0) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Sesi pemilihan yang aktif berhasil dihentikan!'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Tidak ada sesi pemilihan yang sedang aktif saat ini.'];
            }
        } catch (PDOException $e) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menutup sesi pemilihan: ' . $e->getMessage()];
        }

        header("Location: " . BASE_URL . "/votingsession");
        exit();
    }
}