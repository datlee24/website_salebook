<?php

class AdminController{

    public function __construct(){
        // Sử dụng checkIsAdmin để đảm bảo người dùng đã đăng nhập là quản trị viên
        print_r($_SESSION);
        // Nếu không, sẽ chuyển hướng về trang đăng nhập
        checkIsAdmin();
    }

    // Hiển thị trang quản trị
    // Đây là trang chính của quản trị viên, nơi có thể quản lý các phần khác
    public function dashboard()
    {
        // Hiển thị trang quản trị
        require_once PATH_ADMIN . 'dashboard.php';
    }
}