<?php

class Auth extends Controller{
    public function __construct()
    {
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }

        if(isset($_SESSION['pemilih'])){
            header("Location: " . BASE_URL . '/home');
        }
    }

    public function index(){

        $this->template('auth/header');
        $this->view('auth/login');
        $this->template('auth/footer');
    }

    public function login(){
        $this->index();
    }

    public function doLogin(){
        if($_SERVER['REQUEST_METHOD'] !== "POST"){
            header("Location: " . BASE_URL . '/auth?pesan=method_http_tidak_valid');
            exit();
        }

        $nis = $_POST['nis'];
        $nama = $_POST['nama'];

        $currentUser = $this->model('Pemilih_model')->getByNisAndName($nis, $nama);
        if (!$currentUser) {
            header("Location: " . BASE_URL . "/auth?pesan=username_tidak_ditemukan");
            exit();
        }

        $_SESSION['pemilih'] = $currentUser;

        header("Location: " . BASE_URL . '/home');
        exit();
    }

    public function logout(){
        unset($_SESSION['pemilih']);
        header("Location: " . BASE_URL . '/auth?pesan=logout_berhasil');
        exit();
    }
}
