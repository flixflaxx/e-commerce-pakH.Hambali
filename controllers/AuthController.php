<?php

namespace App\controllers;

use App\core\{Auth, Csrf, Session, Validator};
use App\models\User;

class AuthController {
    private User $user;

    public function __construct() {
        $this->user = new User();
    }

    public function showLogin(): void {
        if (Auth::check()) {
            $redirectUrl = Auth::isAdmin() ? '/admin/dashboard' : '/products';
            $csrf = Csrf::generate();
            echo "<!DOCTYPE html>
            <html>
            <head><title>Processing...</title></head>
            <body>
                <form id='logout-form' method='POST' action='" . BASE_URL . "/logout' style='display:none;'>
                    <input type='hidden' name='_csrf' value='{$csrf}'>
                </form>
                <script>
                    const nav = performance.getEntriesByType('navigation')[0];
                    if (nav && nav.type === 'back_forward') {
                        document.getElementById('logout-form').submit();
                    } else {
                        window.location.replace('{$redirectUrl}');
                    }
                </script>
            </body>
            </html>";
            return;
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void {
        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Token tidak valid.');
            redirect('/login');
        }

        $v = Validator::make($_POST, [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($v->fails()) {
            Session::flash('errors', $v->errors());
            Session::flash('old', $_POST);
            redirect('/login');
        }

        $user = $this->user->findByEmail($_POST['email']);
        if (!$user || !password_verify($_POST['password'], $user['password'])) {
            Session::flash('error', 'Email atau password salah.');
            Session::flash('old', $_POST);
            redirect('/login');
        }

        session_regenerate_id(true);
        Session::set('user', [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ]);

        redirect($user['role'] === 'admin' ? '/admin/dashboard' : '/products');
    }

    public function showRegister(): void {
        if (Auth::check()) {
            $redirectUrl = Auth::isAdmin() ? '/admin/dashboard' : '/products';
            $csrf = Csrf::generate();
            echo "<!DOCTYPE html>
            <html>
            <head><title>Processing...</title></head>
            <body>
                <form id='logout-form' method='POST' action='" . BASE_URL . "/logout' style='display:none;'>
                    <input type='hidden' name='_csrf' value='{$csrf}'>
                </form>
                <script>
                    const nav = performance.getEntriesByType('navigation')[0];
                    if (nav && nav.type === 'back_forward') {
                        document.getElementById('logout-form').submit();
                    } else {
                        window.location.replace('{$redirectUrl}');
                    }
                </script>
            </body>
            </html>";
            return;
        }
        require __DIR__ . '/../views/auth/register.php';
    }

    public function register(): void {
        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Token tidak valid.');
            redirect('/register');
        }

        $v = Validator::make($_POST, [
            'name'             => 'required|max:100',
            'email'            => 'required|email|max:150',
            'password'         => 'required|min:6',
            'password_confirm' => 'required',
        ]);

        if ($v->fails()) {
            Session::flash('errors', $v->errors());
            Session::flash('old', $_POST);
            redirect('/register');
        }

        if ($_POST['password'] !== $_POST['password_confirm']) {
            Session::flash('errors', ['password_confirm' => ['Konfirmasi password tidak cocok.']]);
            Session::flash('old', $_POST);
            redirect('/register');
        }

        if ($this->user->findByEmail($_POST['email'])) {
            Session::flash('errors', ['email' => ['Email sudah terdaftar.']]);
            Session::flash('old', $_POST);
            redirect('/register');
        }

        $this->user->create([
            'name'     => $_POST['name'],
            'email'    => $_POST['email'],
            'password' => password_hash($_POST['password'], PASSWORD_BCRYPT),
        ]);

        Session::flash('success', 'Registrasi berhasil. Silakan login.');
        redirect('/login');
    }

    public function logout(): void {
        Session::destroy();
        redirect('/login');
    }
}
