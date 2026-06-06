<?php

namespace App\controllers\admin;

use App\core\{Auth, Csrf, Session, Validator};
use App\models\Product;

class ProductController {
    private Product $product;

    public function __construct() {
        $this->product = new Product();
    }

    public function index(): void {
        Auth::requireAdmin();
        $products = $this->product->findAll();
        require __DIR__ . '/../../views/admin/products/index.php';
    }

    public function create(): void {
        Auth::requireAdmin();
        require __DIR__ . '/../../views/admin/products/create.php';
    }

    public function store(): void {
        Auth::requireAdmin();
        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Token tidak valid.');
            redirect('/admin/products/create');
        }

        $v = Validator::make($_POST, [
            'name'     => 'required|max:200',
            'price'    => 'required|numeric',
            'stock'    => 'required|numeric',
            'category' => 'required|max:100',
        ]);

        if ($v->fails()) {
            Session::flash('errors', $v->errors());
            Session::flash('old', $_POST);
            redirect('/admin/products/create');
        }

        $existingProduct = $this->product->findByName($_POST['name']);
        if ($existingProduct) {
            Session::flash('error', 'Produk dengan nama tersebut sudah ada.');
            Session::flash('old', $_POST);
            redirect('/admin/products/create');
            return;
        }

        $image = $this->handleUpload();
        if ($image === false) {
            redirect('/admin/products/create');
        }

        $this->product->create([
            'name'        => $_POST['name'],
            'description' => $_POST['description'] ?? '',
            'price'       => $_POST['price'],
            'stock'       => $_POST['stock'],
            'sizes'       => $this->processSizes($_POST),
            'category'    => $_POST['category'],
            'image'       => $image,
            'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        ]);

        Session::flash('success', 'Produk berhasil ditambahkan.');
        redirect('/admin/products');
    }

    public function edit(int $id): void {
        Auth::requireAdmin();
        $product = $this->product->findById($id);
        if (!$product) { http_response_code(404); echo '<h1>Tidak ditemukan</h1>'; return; }
        require __DIR__ . '/../../views/admin/products/edit.php';
    }

    public function update(int $id): void {
        Auth::requireAdmin();
        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Token tidak valid.');
            redirect('/admin/products/' . $id . '/edit');
        }

        $v = Validator::make($_POST, [
            'name'     => 'required|max:200',
            'price'    => 'required|numeric',
            'stock'    => 'required|numeric',
            'category' => 'required|max:100',
        ]);

        if ($v->fails()) {
            Session::flash('errors', $v->errors());
            Session::flash('old', $_POST);
            redirect('/admin/products/' . $id . '/edit');
        }

        $existingProduct = $this->product->findByName($_POST['name']);
        if ($existingProduct && $existingProduct['id'] !== $id) {
            Session::flash('error', 'Produk dengan nama tersebut sudah ada.');
            Session::flash('old', $_POST);
            redirect('/admin/products/' . $id . '/edit');
            return;
        }

        $data = [
            'name'        => $_POST['name'],
            'description' => $_POST['description'] ?? '',
            'price'       => $_POST['price'],
            'stock'       => $_POST['stock'],
            'sizes'       => $this->processSizes($_POST),
            'category'    => $_POST['category'],
            'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        ];

        $image = $this->handleUpload();
        if ($image === false) {
            redirect('/admin/products/' . $id . '/edit');
        }
        if ($image !== null) {
            $data['image'] = $image;
        }

        $this->product->update($id, $data);
        Session::flash('success', 'Produk berhasil diperbarui.');
        redirect('/admin/products');
    }

    public function destroy(int $id): void {
        Auth::requireAdmin();
        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Token tidak valid.');
            redirect('/admin/products');
        }
        $this->product->delete($id);
        Session::flash('success', 'Produk berhasil dihapus.');
        redirect('/admin/products');
    }

    private function processSizes(array $post): ?string {
        $selected = $post['sizes'] ?? [];
        if (empty($selected) || !is_array($selected)) return null;
        // Filter hanya ukuran valid
        $valid = ['S','M','L','XL','XXL'];
        $sizes = array_values(array_intersect($selected, $valid));
        return empty($sizes) ? null : json_encode($sizes);
    }

    private function handleUpload(): string|null|false {
        if (empty($_FILES['image']['name'])) return null;

        $file = $_FILES['image'];
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        if (!in_array($mime, $allowed)) {
            Session::flash('error', 'Format gambar tidak valid. Gunakan JPG, PNG, atau WEBP.');
            return false;
        }
        if ($file['size'] > MAX_FILE_SIZE) {
            Session::flash('error', 'Ukuran gambar maksimal 2MB.');
            return false;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('img_') . '.' . $ext;
        $dest = UPLOAD_DIR . $filename;

        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
        move_uploaded_file($file['tmp_name'], $dest);

        return $filename;
    }
}
