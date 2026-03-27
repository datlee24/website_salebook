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

<h1 class="mt-4">Danh sách tác giả</h1>

<a href="admin.php?act=add_author" class="btn btn-primary mb-3">Thêm tác giả</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên tác giả</th>
            <th>Giới thiệu</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($authors as $author): ?>
            <tr>
                <td><?= $author['author_id'] ?></td>
                <td><?= htmlspecialchars($author['author_name']) ?></td>
                <td><?= htmlspecialchars($author['biography']) ?></td>
                <td>
                    <a href="admin.php?act=info_author&id=<?= $author['author_id'] ?>" class="btn btn-info">Xem</a>
                    <a href="admin.php?act=edit_author&id=<?= $author['author_id'] ?>" class="btn btn-warning">Sửa</a>
                    <a href="admin.php?act=delete_author&id=<?= $author['author_id'] ?>" class="btn btn-danger">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

<?php footerAdmin() ?>