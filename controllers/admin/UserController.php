<?php

namespace App\controllers\admin;

use App\core\{Auth, Csrf, Session};
use App\models\User;

class UserController {
    private User $user;

    public function __construct() {
        $this->user = new User();
    }

    public function index(): void {
        Auth::requireAdmin();
        $users = $this->user->findAll();
        require __DIR__ . '/../../views/admin/users/index.php';
    }

    public function updateRole(int $id): void {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Token tidak valid.']);
            return;
        }

        $currentUser = Auth::user();
        if ($currentUser['id'] == $id) {
            echo json_encode(['success' => false, 'message' => 'Tidak bisa mengubah role sendiri.']);
            return;
        }

        $role = $_POST['role'] ?? '';
        if ($this->user->updateRole($id, $role)) {
            echo json_encode(['success' => true, 'message' => 'Role berhasil diperbarui.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Role tidak valid.']);
        }
    }

    public function destroy(int $id): void {
        Auth::requireAdmin();
        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Token tidak valid.');
            redirect('/admin/users');
            return;
        }

        $currentUser = Auth::user();
        if ($currentUser['id'] == $id) {
            Session::flash('error', 'Tidak bisa menghapus akun sendiri.');
            redirect('/admin/users');
            return;
        }

        $this->user->delete($id);
        Session::flash('success', 'User berhasil dihapus.');
        redirect('/admin/users');
    }
}
