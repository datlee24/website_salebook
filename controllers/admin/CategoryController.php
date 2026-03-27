<?php

// Quản lý danh mục sản phẩm trong trang quản trị
// Chức năng bao gồm: thêm, sửa, xóa, xem danh sách danh mục
class CategoryController
{
    protected $category;
    public function __construct()
    {
        checkIsAdmin();
        $this->category = new CategoryModel();
    }

    // Hiển thị danh sách danh mục
    public function list()
    {
        $categories = $this->category->getAll();
        // Hiển thị giao diện danh sách danh mục
        require_once PATH_ADMIN . 'category/list.php';
    }

    public function add()
    {
        // Xử lý thêm danh mục mới
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';

            if (empty($name)) {
                $_SESSION['error'] = "Tên danh mục không được để trống";
                header('Location: admin.php?act=add_category');
                exit;
            }

            if ($this->category->add($name, $description)) {
                $_SESSION['success'] = "Thêm danh mục thành công";
            } else {
                $_SESSION['error'] = "Thêm danh mục thất bại";
            }
            header('Location: admin.php?act=list_category');
            exit;
        }

        // Hiển thị giao diện thêm danh mục
        require_once PATH_ADMIN . 'category/add.php';
    }

    // Hiển thị thông tin chi tiết của danh mục
    public function info($id)
    {
        if (!$id) {
            $_SESSION['error'] = "ID danh mục không hợp lệ";
            header('Location: admin.php?act=list_category');
            exit;
        }
        // Lấy thông tin danh mục để hiển thị
        $category = $this->category->getById($id);
        if (!$category) {
            $_SESSION['error'] = "Danh mục không tồn tại";
            header('Location: admin.php?act=list_category');
            exit;
        }
        require_once PATH_ADMIN . 'category/info.php';
    }

    // Cập nhật thông tin danh mục
    public function edit($id)
    {
        if (!$id) {
            $_SESSION['error'] = "ID danh mục không hợp lệ";
            header('Location: admin.php?act=list_category');
            exit;
        }
        // Xử lý cập nhật danh mục
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';

            if (empty($name)) {
                $_SESSION['error'] = "Tên danh mục không được để trống";
                header('Location: admin.php?act=edit_category&id=' . $id);
                exit;
            }

            if ($this->category->update($id, $name, $description)) {
                $_SESSION['success'] = "Cập nhật danh mục thành công";
            } else {
                $_SESSION['error'] = "Cập nhật danh mục thất bại";
            }
            header('Location: admin.php?act=list_category');
            exit;
        }

        // Lấy thông tin danh mục để hiển thị
        $category = $this->category->getById($id);
        require_once PATH_ADMIN . 'category/edit.php';
    }

    // Xóa danh mục
    // Nếu danh mục có sản phẩm liên kết, sẽ không xóa được
    public function delete($id)
    {
        if (!$id) {
            $_SESSION['error'] = "ID danh mục không hợp lệ";
            header('Location: admin.php?act=list_category');
            exit;
        }
        // Xử lý xóa danh mục
        if ($this->category->delete($id)) {
            $_SESSION['success'] = "Xóa danh mục thành công";
        } else {
            $_SESSION['error'] = "Xóa danh mục thất bại hoặc danh mục có sản phẩm liên kết";
        }
        header('Location: admin.php?act=list_category');
        exit;
    }
}