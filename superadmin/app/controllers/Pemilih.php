<?php

class Pemilih extends Controller {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['superadmin'])) {
            header("Location: " . BASE_URL . "/auth?pesan=belum_login");
            exit();
        }
    }


    public function stream() {
    
        session_write_close();
        
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');

        $model = $this->model('Pemilih_model');

        while (true) {
        
            if (connection_aborted()) exit();

        
            $pemilih = $model->getAll(); 

            echo "data: " . json_encode($pemilih) . "\n\n";
            
            ob_flush();
            flush();
            
            sleep(3);
        }
    }

    public function index() {
        $keyword = trim($_GET['q'] ?? '');
        $data = [
            'active' => 'pemilih',
            'keyword' => $keyword,
            'pemilih' => $this->model('Pemilih_model')->getAll($keyword),
            'flash' => $this->getFlash()
        ];

        $this->template('main/header', $data);
        $this->view('main/pemilih/index', $data);
        $this->template('main/footer');
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            $this->redirectWithFlash('error', 'Method HTTP tidak valid.');
        }

        $data = $this->payload();
        $errors = $this->validate($data);

        if (!$errors && $this->model('Pemilih_model')->nisExists($data['nis'])) {
            $errors[] = 'NIS sudah terdaftar.';
        }

        if ($errors) {
            $this->redirectWithFlash('error', implode(' ', $errors));
        }

        try {
            $this->model('Pemilih_model')->create($data);
            $this->redirectWithFlash('success', 'Pemilih berhasil ditambahkan.');
        } catch (PDOException $e) {
            $this->redirectWithFlash('error', 'Gagal menambahkan pemilih. Periksa data dan coba lagi.');
        }
    }

    public function update($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== "POST" || !$id) {
            $this->redirectWithFlash('error', 'Permintaan update tidak valid.');
        }

        $model = $this->model('Pemilih_model');
        if (!$model->getById($id)) {
            $this->redirectWithFlash('error', 'Pemilih tidak ditemukan.');
        }

        $data = $this->payload();
        $errors = $this->validate($data);

        if (!$errors && $model->nisExists($data['nis'], $id)) {
            $errors[] = 'NIS sudah dipakai oleh pemilih lain.';
        }

        if ($errors) {
            $this->redirectWithFlash('error', implode(' ', $errors));
        }

        try {
            $model->update($id, $data);
            $this->redirectWithFlash('success', 'Pemilih berhasil diperbarui.');
        } catch (PDOException $e) {
            $this->redirectWithFlash('error', 'Gagal memperbarui pemilih. Periksa data dan coba lagi.');
        }
    }

    public function delete($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== "POST" || !$id) {
            $this->redirectWithFlash('error', 'Permintaan hapus tidak valid.');
        }

        try {
            $deleted = $this->model('Pemilih_model')->delete($id);
            if (!$deleted) {
                $this->redirectWithFlash('error', 'Pemilih tidak ditemukan.');
            }
            $this->redirectWithFlash('success', 'Pemilih berhasil dihapus.');
        } catch (PDOException $e) {
            $this->redirectWithFlash('error', 'Gagal menghapus pemilih karena masih terhubung dengan data suara.');
        }
    }

    private function payload() {
        return [
            'nis' => trim($_POST['nis'] ?? ''),
            'nama' => trim($_POST['nama'] ?? ''),
            'sudah_memilih' => isset($_POST['sudah_memilih']) ? 1 : 0
        ];
    }

    private function validate($data) {
        $errors = [];

        if ($data['nis'] === '') {
            $errors[] = 'NIS wajib diisi.';
        }
        if ($data['nama'] === '') {
            $errors[] = 'Nama wajib diisi.';
        }

        return $errors;
    }

    private function redirectWithFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        header("Location: " . BASE_URL . "/pemilih");
        exit();
    }

    private function getFlash() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
