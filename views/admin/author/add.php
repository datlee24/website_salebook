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

<h1 class="mt-4">Thêm tác giả</h1>
<form action="admin.php?act=add_author" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="author_name" class="form-label">Tên tác giả</label>
        <input type="text" class="form-control" id="author_name" name="author_name" required>
    </div>
    <div class="mb-3">
        <label for="biography" class="form-label">Giới thiệu</label>
        <textarea class="form-control" id="biography" name="biography" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Thêm tác giả</button>
    <a href="admin.php?act=list_author" class="btn btn-secondary">Quay lại</a>
</form>

<?php footerAdmin() ?>