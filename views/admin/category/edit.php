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

<h1 class="mt-4">Sửa danh mục : <?= htmlspecialchars($category['category_name']) ?></h1>

<form action="admin.php?act=edit_category&id=<?= $category['category_id'] ?>" method="POST">
    <div class="mb-3">
        <label for="name" class="form-label">Tên danh mục</label>
        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($category['category_name']) ?>">
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
        <textarea class="form-control" id="description" name="description"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Cập nhật danh mục</button>
    <a href="admin.php?act=list_category" class="btn btn-secondary">Quay lại</a>
</form>

<?php footerAdmin() ?>