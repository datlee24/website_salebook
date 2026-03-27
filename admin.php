<?php
// Đây là file admin.php, điểm vào chính của trang quản trị

// Khởi tạo session
session_start();

// Require các file cần thiết
require_once './commons/env.php'; // Khai báo biến môi trường
require_once './commons/function.php'; // Hàm hỗ trợ

// Tải các controller, model
// Sử dụng vòng lặp foreach để lấy từng file có đuôi .php và tải

# Tải các controller admin
foreach (glob('./controllers/admin/*.php') as $controllerFile) {
    require_once $controllerFile;
}

# Tải các model
foreach (glob('./models/*.php') as $modelFile) {
    require_once $modelFile;
}

// Route
$act = $_GET['act'] ?? '/';

// Điều hướng (trang admin)
// Các controller nằm trong thư mục controllers/admin
    match ($act) {
        '/' => (new AdminController())->dashboard(),
        'dashboard'=> (new AdminController())->dashboard(),
        'login'=> (new AuthController())->login(),
        'logout'=> (new AuthController())->logout(),

        'list_category' => (new CategoryController())->list(),
        'info_category' => (new CategoryController())->info($_GET['id'] ?? null),
        'add_category' => (new CategoryController())->add(),
        'edit_category' => (new CategoryController())->edit($_GET['id'] ?? null),
        'delete_category' => (new CategoryController())->delete($_GET['id'] ?? null),

        'list_product' => (new ProductController())->list(),
        'info_product' => (new ProductController())->info($_GET['id'] ?? null),
        'add_product' => (new ProductController())->add(),
        'edit_product' => (new ProductController())->edit($_GET['id'] ?? null),
        'delete_product' => (new ProductController())->delete($_GET['id'] ?? null),

        'list_author' => (new AuthorController())->list(),
        'info_author' => (new AuthorController())->info($_GET['id'] ?? null),
        'add_author' => (new AuthorController())->add(),
        'edit_author' => (new AuthorController())->edit($_GET['id'] ?? null),
        'delete_author' => (new AuthorController())->delete($_GET['id'] ?? null),

        'list_user' => (new UserController())->list(),
        'info_user' => (new UserController())->info($_GET['id'] ?? null),
        
        default => (new AuthController())->login()
    };