<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/database.php";
require_once "../app/Models/User.php";

class AuthController {

    public function index() {
        require_once "../app/Views/login.php";
    }

    public function login() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $db    = new Database();
        $model = new User($db);

        $user = $model->login($username, $password);

        if ($user) {
            $_SESSION['user'] = $user['username'];
            header("Location: index.php?c=dashboard&m=index");
            exit;
        } else {
            echo "<script>alert('Login gagal!');window.location='index.php?c=auth&m=index';</script>";
            exit;
        }
    }

    // ===============================
    //          REGISTER
    // ===============================
    public function register() {
        require_once "../app/Views/register.php";
    }

    public function registerProcess() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $db = new Database();
        $model = new User($db);   // INI BENAR!


        // cek username sudah ada
        if ($model->checkUsername($username)) {
            echo "<script>alert('Username sudah digunakan');window.location='index.php?c=auth&m=register';</script>";
            exit;
        }

        // simpan user baru
        $save = $model->createUser($username, $password);

        if ($save) {
            echo "<script>alert('Registrasi berhasil! Silakan login');window.location='index.php?c=auth&m=index';</script>";
        } else {
            echo "<script>alert('Registrasi gagal');window.location='index.php?c=auth&m=register';</script>";
        }
        exit;
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?c=auth&m=index");
        exit;
    }
}
