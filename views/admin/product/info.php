<?php headerAdmin() ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger" role="alert">
        <?= $_SESSION['error'] ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success" role="alert">
        <?= $_SESSION['success'] ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="container mt-4">
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h3>Chi tiết sản phẩm</h3>
        </div>
        <div class="panel-body row">
            <div class="col-md-4 text-center">
                <img src="<?= BASE_URL . 'uploads/imgproduct/' . htmlspecialchars($product['cover_image']) ?>"
                     alt="Ảnh bìa" class="img-thumbnail" style="max-width: 100%; height: 300px; object-fit: cover;">
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th>ID</th>
                        <td><?= $product['book_id'] ?></td>
                    </tr>
                    <tr>
                        <th>Tiêu đề</th>
                        <td><?= htmlspecialchars($product['title']) ?></td>
                    </tr>
                    <tr>
                        <th>Tác giả</th>
                        <td><?= htmlspecialchars($product['author_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Danh mục</th>
                        <td><?= htmlspecialchars($product['category_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Mô tả</th>
                        <td><?= nl2br(htmlspecialchars($product['description'])) ?></td>
                    </tr>
                    <tr>
                        <th>Giá</th>
                        <td><?= number_format($product['price'], 0, ',', '.') ?> đ</td>
                    </tr>
                    <tr>
                        <th>Số lượng</th>
                        <td><?= $product['stock_quantity'] ?></td>
                    </tr>
                </table>
                <a href="admin.php?act=list_product" class="btn btn-default">
                    <span class="glyphicon glyphicon-arrow-left"></span> Quay lại danh sách
                </a>
                <a href="admin.php?act=edit_product&id=<?= $product['book_id'] ?>" class="btn btn-warning">
                    <span class="glyphicon glyphicon-edit"></span> Sửa sản phẩm
                </a>
            </div>
        </div>
    </div>
</div>

<?php footerAdmin() ?>