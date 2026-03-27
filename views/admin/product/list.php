<?php headerAdmin() ?>
<style>
    .table th, .table td {
        vertical-align: middle !important;
    }
    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
        transition: background 0.2s;
    }
</style>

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

<h1 class="mt-4">Danh sách sản phẩm</h1>
<a href="admin.php?act=add_product" class="btn btn-primary mb-3">Thêm sản phẩm</a>

<table class="table table-bordered table-hover align-middle">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Tiêu đề</th>
            <th>Tác giả</th>
            <th>Danh mục</th>
            <th>Mô tả</th>
            <th>Hình ảnh bìa</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['book_id'] ?></td>
                <td><?= htmlspecialchars($product['title']) ?></td>
                <td><?= htmlspecialchars($product['author_name']) ?></td>
                <td><?= htmlspecialchars($product['category_name']) ?></td>
                <td style="max-width:200px; white-space:pre-line;"><?= htmlspecialchars($product['description']) ?></td>
                <td class="text-center">
                    <img src="<?= BASE_URL . 'uploads/imgproduct/' . $product['cover_image'] ?>" alt="Cover Image" style="width:70px; height:100px; object-fit:cover; border-radius:4px;">
                </td>
                <td>
                    <a href="admin.php?act=info_product&id=<?= $product['book_id'] ?>" class="btn btn-info btn-sm">Xem</a>
                    <a href="admin.php?act=edit_product&id=<?= $product['book_id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <a href="admin.php?act=delete_product&id=<?= $product['book_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<?php footerAdmin() ?>