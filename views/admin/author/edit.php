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

<h1 class="mt-4">Cập nhật tác giả: <?= htmlspecialchars($author['author_name']) ?></h1>

<form action="admin.php?act=edit_author&id=<?= $author['author_id'] ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="author_name" class="form-label">Tên tác giả</label>
        <input type="text" class="form-control" id="author_name" name="author_name" value="<?= htmlspecialchars($author['author_name']) ?>">
    </div>
    <div class="mb-3">
        <label for="biography" class="form-label">Giới thiệu</label>
        <textarea class="form-control" id="biography" name="biography" rows="3"><?= htmlspecialchars($author['biography']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Cập nhật tác giả</button>
    <a href="admin.php?act=list_author" class="btn btn-secondary">Quay lại</a>
</form>

<?php footerAdmin() ?>