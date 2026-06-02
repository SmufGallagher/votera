<?php

class Auth extends Controller{
    public function __construct()
    {
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }
    }

    public function index(){
        if(isset($_SESSION['superadmin'])){
            header("Location: " . BASE_URL . '/dashboard');
            exit();
        }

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

        $username = $_POST['username'];
        $password = $_POST['password'];

        $currentUser = $this->model('Admin_model')->getByUsername($username);
        if (!$currentUser) {
            header("Location: " . BASE_URL . "/auth?pesan=username_tidak_ditemukan");
            exit();
        }
        

        $isMatch = password_verify($password, $currentUser['password']);
        if(!$isMatch){
            header("Location: " . BASE_URL . "/auth?pesan=password_tidak_sesuai");
            exit();
        }

        unset($currentUser['password']);
        $_SESSION['superadmin'] = $currentUser;

        header("Location: " . BASE_URL . '/dashboard');
        exit();
    }

    public function logout(){
        unset($_SESSION['superadmin']);
        header("Location: " . BASE_URL . '/auth?pesan=logout_berhasil');
        exit();
    }
}
