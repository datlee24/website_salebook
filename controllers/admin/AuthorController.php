<?php

// Quản lý tác giả
class AuthorController{
    protected $authorModel;

    public function __construct()
    {
        checkIsAdmin();
        $this->authorModel = new AuthorModel();
    }

    // Hiển thị danh sách tác giả
    public function list()
    {
        $authors = $this->authorModel->getAll();
        require_once PATH_ADMIN . 'author/list.php';
    }

    // Hiển thị thông tin chi tiết của tác giả
    public function info($id)
    {
        if (!$id) {
            $_SESSION['error'] = "ID tác giả không hợp lệ";
            header('Location: admin.php?act=list_author');
            exit;
        }
        $author = $this->authorModel->findById($id);
        if (!$author) {
            $_SESSION['error'] = "Tác giả không tồn tại";
            header('Location: admin.php?act=list_author');
            exit;
        }
        require_once PATH_ADMIN . 'author/info.php';
    }

    // Thêm tác giả mới
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['author_name'] ?? '';
            $bio = $_POST['biography'] ?? '';

            if (empty($name)) {
                $_SESSION['error'] = "Tên tác giả không được để trống";
                header('Location: admin.php?act=add_author');
                exit;
            }

            if ($this->authorModel->add($name, $bio)) {
                $_SESSION['success'] = "Thêm tác giả thành công";
            } else {
                $_SESSION['error'] = "Thêm tác giả thất bại";
            }
            header('Location: admin.php?act=list_author');
            exit;
        }
        require_once PATH_ADMIN . 'author/add.php';
    }

    // Chỉnh sửa thông tin tác giả
    public function edit($id)
    {
        if (!$id) {
            $_SESSION['error'] = "ID tác giả không hợp lệ";
            header('Location: admin.php?act=list_author');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['author_name'] ?? '';
            $bio = $_POST['biography'] ?? '';

            if (empty($name)) {
                $_SESSION['error'] = "Tên tác giả không được để trống";
                header('Location: admin.php?act=edit_author&id=' . $id);
                exit;
            }

            if ($this->authorModel->update($id, $name, $bio)) {
                $_SESSION['success'] = "Cập nhật tác giả thành công";
            } else {
                $_SESSION['error'] = "Cập nhật tác giả thất bại";
            }
            header('Location: admin.php?act=list_author');
            exit;
        }
        $author = $this->authorModel->findById($id);
        if (!$author) {
            $_SESSION['error'] = "Tác giả không tồn tại";
            header('Location: admin.php?act=list_author');
            exit;
        }
        require_once PATH_ADMIN . 'author/edit.php';
    }

    // Xóa tác giả
    // Nếu tác giả đang được sử dụng trong sản phẩm thì không xóa được
    public function delete($id)
    {
        if (!$id) {
            $_SESSION['error'] = "ID tác giả không hợp lệ";
            header('Location: admin.php?act=list_author');
            exit;
        }

        if ($this->authorModel->delete($id)) {
            $_SESSION['success'] = "Xóa tác giả thành công";
        } else {
            $_SESSION['error'] = "Xóa tác giả thất bại do có thể tác giả này đang được sử dụng trong các sản phẩm";
        }
        header('Location: admin.php?act=list_author');
        exit;
    }
}