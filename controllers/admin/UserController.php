<?php

// Quản lý người dùng trong phần quản trị
// Chức năng bao gồm: xem danh sách, xem thông tin chi tiết
// Không có chức năng thêm, sửa, xóa người dùng trong phần quản trị
// vì người dùng được quản lý thông qua phần đăng ký và đăng nhập
class UserController{
    protected $userModel;
    public function __construct(){
        checkIsAdmin();
        $this->userModel = new UserModel();
    }

    // Hiển thị danh sách người dùng
    public function list()
    {
        $users = $this->userModel->getAll();
        require_once PATH_ADMIN . 'user/list.php';
    }

    // Hiển thị thông tin chi tiết của người dùng
    public function info($id)
    {
        if (!$id) {
            $_SESSION['error'] = "ID người dùng không hợp lệ";
            header('Location: admin.php?act=list_user');
            exit;
        }
        $user = $this->userModel->findById($id);
        if (!$user) {
            $_SESSION['error'] = "Người dùng không tồn tại";
            header('Location: admin.php?act=list_user');
            exit;
        }
        require_once PATH_ADMIN . 'user/info.php';
    }
}