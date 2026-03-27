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

<h1 class="mt-4">Danh sách thể loại</h1>

<a href="admin.php?act=add_category" class="btn btn-success mb-3">Thêm thể loại mới</a>

<table class="table">
    <thead>
        <tr>
            <th scope="col">STT</th>
            <th scope="col">Tên thể loại</th>
            <th scope="col">Mô tả</th>
            <th scope="col">Tùy chọn</th>
        </tr>
    </thead>
    <tbody class="table-group-divider table-divider-color">
        <?php foreach ($categories as $index => $category): ?>
            <tr>
                <th scope="row"><?= $index + 1 ?></th>
                <td><?= htmlspecialchars($category['category_name']) ?></td>
                <td><?= isset($category['description']) ? htmlspecialchars($category['description']) : 'Chưa có mô tả' ?></td>
                <td>
                    <a href="admin.php?act=info_category&id=<?= $category['category_id'] ?>" class="btn btn-info">Xem</a>
                    <a href="admin.php?act=edit_category&id=<?= $category['category_id'] ?>" class="btn btn-primary">Sửa</a>
                    <a href="admin.php?act=delete_category&id=<?= $category['category_id'] ?>" class="btn btn-danger">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php footerAdmin() ?>