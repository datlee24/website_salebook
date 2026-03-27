<?php

// Quản lý sản phẩm trong trang quản trị
class ProductController
{
    protected $productModel;
    protected $categoryModel;
    protected $authorModel;
    public function __construct()
    {
        checkIsAdmin();
        // Khởi tạo model ProductModel
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->authorModel = new AuthorModel();
    }

    // Hiển thị danh sách sản phẩm
    public function list()
    {
        // Lấy danh sách sản phẩm từ model
        $products = $this->productModel->getAll();
        // Hiển thị giao diện danh sách sản phẩm
        require_once PATH_ADMIN . 'product/list.php';
    }

    // Thêm sản phẩm mới
    public function add()
    {
        // Xử lý thêm sản phẩm mới
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $author_id = $_POST['author_id'] ?? '';
            $category_id = $_POST['category_id'] ?? '';
            $description = $_POST['description'] ?? '';
            $cover_image = $_FILES['cover_image']['name'] ?? '';
            $price = $_POST['price'] ?? '';
            $stock_quantity = $_POST['stock_quantity'] ?? '';

            // Kiểm tra các trường bắt buộc
            if (empty($title) || empty($author_id) || empty($category_id) || empty($price) || empty($stock_quantity)) {
                $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin sản phẩm";
                header('Location: admin.php?act=add_product');
                exit;
            }

            // Kiểm tra giá và số lượng tồn kho
            if (!is_numeric($price) || $price < 5000 || $price > 1000000) {
                $_SESSION['error'] = "Giá phải trong khoảng từ 5000 đến 1000000";
                header('Location: admin.php?act=add_product');
                exit;
            }

            // Kiểm tra số lượng tồn kho
            if (!is_numeric($stock_quantity) || $stock_quantity < 0) {
                $_SESSION['error'] = "Số lượng tồn kho phải là số dương";
                header('Location: admin.php?act=add_product');
                exit;
            }

            // Tiền kiểm tra dữ liệu ảnh gửi lên
            $cover_image = '';
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                $cover_image = time() . '_' . basename($_FILES['cover_image']['name']);
                $target_dir = PATH_ROOT . 'uploads/imgproduct/';
            }

            $addProduct = $this->productModel->add(
                $title,
                $description,
                $price,
                $stock_quantity,
                $category_id,
                $author_id,
                $cover_image
            );
            // Kiểm tra nếu thêm sản phẩm thành công
            if ($addProduct) {
                // Chỉ lưu ảnh nếu có và thêm sản phẩm thành công
                move_uploaded_file($_FILES['cover_image']['tmp_name'], $target_dir . $cover_image);
                $_SESSION['success'] = "Thêm sản phẩm thành công";
            } else {
                $_SESSION['error'] = "Thêm sản phẩm thất bại";
            }
            header('Location: admin.php?act=list_product');
            exit;
        }

        // Lấy danh sách danh mục để hiển thị trong form thêm sản phẩm
        $categories = $this->categoryModel->getAll();
        $authors = $this->authorModel->getAll();
        // Hiển thị giao diện thêm sản phẩm
        require_once PATH_ADMIN . 'product/add.php';
    }

    public function info($id)
    {
        // Kiểm tra ID sản phẩm hợp lệ
        if (!$id) {
            $_SESSION['error'] = "ID sản phẩm không hợp lệ";
            header('Location: admin.php?act=list_product');
            exit;
        }
        // Lấy thông tin sản phẩm để hiển thị
        $product = $this->productModel->findById($id);
        if (!$product) {
            $_SESSION['error'] = "Sản phẩm không tồn tại";
            header('Location: admin.php?act=list_product');
            exit;
        }
        require_once PATH_ADMIN . 'product/info.php';
    }

    public function edit($id)
    {
        if (!$id) {
            $_SESSION['error'] = "ID sản phẩm không hợp lệ";
            header('Location: admin.php?act=list_product');
            exit;
        }

        // Xử lý cập nhật sản phẩm
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $author_id = $_POST['author_id'] ?? '';
            $category_id = $_POST['category_id'] ?? '';
            $description = $_POST['description'] ?? '';
            $cover_image = $_FILES['cover_image']['name'] ?? '';
            $price = $_POST['price'] ?? '';
            $stock_quantity = $_POST['stock_quantity'] ?? '';

            // Kiểm tra các trường bắt buộc
            if (empty($title) || empty($author_id) || empty($category_id) || empty($price) || empty($stock_quantity)) {
                $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin sản phẩm";
                header('Location: admin.php?act=edit_product&id=' . $id);
                exit;
            }

            // Kiểm tra giá và số lượng tồn kho
            if (!is_numeric($price) || $price < 5000 || $price > 1000000) {
                $_SESSION['error'] = "Giá phải trong khoảng từ 5000 đến 1000000";
                header('Location: admin.php?act=add_product');
                exit;
            }

            // Kiểm tra số lượng tồn kho
            if (!is_numeric($stock_quantity) || $stock_quantity < 0) {
                $_SESSION['error'] = "Số lượng tồn kho phải là số dương";
                header('Location: admin.php?act=add_product');
                exit;
            }

            $product = $this->productModel->findById($id);

            // Tiền kiểm tra dữ liệu ảnh gửi lên
            $cover_image = $product['cover_image'] ?? '';
            // Xác nhận ảnh có được upload không ?
            $uploaded = false;
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
                $cover_image = time() . '_' . basename($_FILES['cover_image']['name']);
                $target_dir = PATH_ROOT . 'uploads/imgproduct/';
                $uploaded = true;
            }
            else{
                $uploaded = false;
            }

            if ($this->productModel->update($id, $title, $description, $price, $stock_quantity, $category_id, $author_id, $cover_image)) {
                // nếu có ảnh và đã xác nhận có ảnh upload lên
                if ($cover_image && $uploaded) {
                    // Xóa ảnh cũ nếu có
                    if ($product['cover_image']) {
                        $old_cover_image_path = PATH_ROOT . 'uploads/imgproduct/' . $product['cover_image'];
                        if (file_exists($old_cover_image_path)) {
                            unlink($old_cover_image_path);
                        }
                    }
                    // Lưu ảnh mới
                    move_uploaded_file($_FILES['cover_image']['tmp_name'], $target_dir . $cover_image);
                }
                
                $_SESSION['success'] = "Cập nhật sản phẩm thành công";
            } else {
                $_SESSION['error'] = "Cập nhật sản phẩm thất bại";
            }
            header('Location: admin.php?act=list_product');
            exit;
        }

        // Lấy thông tin sản phẩm để hiển thị
        $product = $this->productModel->findById($id);
        if (!$product) {
            $_SESSION['error'] = "Sản phẩm không tồn tại";
            header('Location: admin.php?act=list_product');
            exit;
        }
        // Lấy danh sách danh mục và tác giả để hiển thị trong form chỉnh sửa sản phẩm
        $categories = $this->categoryModel->getAll();
        $authors = $this->authorModel->getAll();
        // Hiển thị giao diện chỉnh sửa sản phẩm
        require_once PATH_ADMIN . 'product/edit.php';
    }

    // Xóa sản phẩm
    public function delete($id)
    {
        if (!$id) {
            $_SESSION['error'] = "ID sản phẩm không hợp lệ";
            header('Location: admin.php?act=list_product');
            exit;
        }
        $product = $this->productModel->findById($id);
        // Xử lý xóa sản phẩm
        if ($this->productModel->delete($id)) {
            // Xóa ảnh bìa nếu có
            if ($product['cover_image']) {
                $cover_image_path = PATH_ROOT . 'uploads/imgproduct/' . $product['cover_image'];
                if (file_exists($cover_image_path)) {
                    unlink($cover_image_path);
                }
            }
            $_SESSION['success'] = "Xóa sản phẩm thành công";
        } else {
            $_SESSION['error'] = "Xóa sản phẩm thất bại";
        }
        header('Location: admin.php?act=list_product');
        exit;
    }

}