<?php

session_start();

require_once __DIR__ . "/../Models/User.php";

class AuthController
{
    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function register()
    {
        if (isset($_POST['register'])) {

            $nama = trim($_POST['nama']);
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            if ($nama == "" || $username == "" || $password == "") {

                header("Location: ../Views/auth/register.php?pesan=kosong");
                exit;

            }

            if ($this->user->register($nama, $username, $password)) {

                header("Location: ../Views/auth/login.php?pesan=berhasil");

            } else {

                header("Location: ../Views/auth/register.php?pesan=gagal");

            }

        }
    }

    public function login()
    {

        if (isset($_POST['login'])) {

            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            $user = $this->user->login($username, $password);

            if ($user) {

                $_SESSION['login'] = true;
                $_SESSION['id'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['username'] = $user['username'];

                header("Location: ../../index.php");

            } else {

                header("Location: ../Views/auth/login.php?pesan=gagal");

            }

        }

    }

}

$auth = new AuthController();

if(isset($_POST['register'])){
    $auth->register();
}

if(isset($_POST['login'])){
    $auth->login();
}