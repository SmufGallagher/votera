<?php

class Kandidat extends Controller {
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
            'active' => 'kandidat',
            'kandidat' => $this->model('Kandidat_model')->getAll(),
            'sessions' => $this->model('VotingSession_model')->getAll(),
            'flash' => $this->getFlash()
        ];

        $this->template('main/header', $data);
        $this->view('main/kandidat/index', $data);
        $this->template('main/footer');
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            $this->redirectWithFlash('error', 'Method HTTP tidak valid.');
        }

        $data = $this->payload();
        $errors = $this->validate($data);

        if (!$errors && $this->model('Kandidat_model')->nomorUrutExists($data['session_id'], $data['nomor_urut'])) {
            $errors[] = 'Nomor urut sudah dipakai pada sesi tersebut.';
        }

        if ($errors) {
            $this->redirectWithFlash('error', implode(' ', $errors));
        }

        try {
            $this->model('Kandidat_model')->create($data);
            $this->redirectWithFlash('success', 'Kandidat berhasil ditambahkan.');
        } catch (PDOException $e) {
            $this->redirectWithFlash('error', 'Gagal menambahkan kandidat. Periksa data sesi dan coba lagi.');
        }
    }

    public function update($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== "POST" || !$id) {
            $this->redirectWithFlash('error', 'Permintaan update tidak valid.');
        }

        $model = $this->model('Kandidat_model');
        if (!$model->getById($id)) {
            $this->redirectWithFlash('error', 'Kandidat tidak ditemukan.');
        }

        $data = $this->payload();
        $errors = $this->validate($data);

        if (!$errors && $model->nomorUrutExists($data['session_id'], $data['nomor_urut'], $id)) {
            $errors[] = 'Nomor urut sudah dipakai pada sesi tersebut.';
        }

        if ($errors) {
            $this->redirectWithFlash('error', implode(' ', $errors));
        }

        try {
            $model->update($id, $data);
            $this->redirectWithFlash('success', 'Kandidat berhasil diperbarui.');
        } catch (PDOException $e) {
            $this->redirectWithFlash('error', 'Gagal memperbarui kandidat. Periksa data dan coba lagi.');
        }
    }

    public function delete($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== "POST" || !$id) {
            $this->redirectWithFlash('error', 'Permintaan hapus tidak valid.');
        }

        try {
            $deleted = $this->model('Kandidat_model')->delete($id);
            if (!$deleted) {
                $this->redirectWithFlash('error', 'Kandidat tidak ditemukan.');
            }
            $this->redirectWithFlash('success', 'Kandidat berhasil dihapus.');
        } catch (PDOException $e) {
            $this->redirectWithFlash('error', 'Gagal menghapus kandidat karena masih terhubung dengan data lain.');
        }
    }

    private function payload() {
        return [
            'session_id' => trim($_POST['session_id'] ?? ''),
            'nomor_urut' => trim($_POST['nomor_urut'] ?? ''),
            'nama_ketua' => trim($_POST['nama_ketua'] ?? ''),
            'nama_wakil' => trim($_POST['nama_wakil'] ?? ''),
            'slogan' => trim($_POST['slogan'] ?? ''),
            'visi' => trim($_POST['visi'] ?? ''),
            'misi' => trim($_POST['misi'] ?? '')
        ];
    }

    private function validate($data) {
        $errors = [];

        if ($data['session_id'] === '' || !ctype_digit((string) $data['session_id'])) {
            $errors[] = 'Sesi pemilihan wajib dipilih.';
        }
        if ($data['nomor_urut'] === '' || !ctype_digit((string) $data['nomor_urut']) || (int) $data['nomor_urut'] < 1) {
            $errors[] = 'Nomor urut harus berupa angka positif.';
        }
        if ($data['nama_ketua'] === '') {
            $errors[] = 'Nama ketua wajib diisi.';
        }
        if ($data['nama_wakil'] === '') {
            $errors[] = 'Nama wakil wajib diisi.';
        }

        return $errors;
    }

    private function redirectWithFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        header("Location: " . BASE_URL . "/kandidat");
        exit();
    }

    private function getFlash() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
