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

<h1 class="mt-4">Chi tiết danh mục : <?= htmlspecialchars($category['category_name']) ?></h1>

<p><strong>Mô tả:</strong> <?= $category['description']  ?? 'Chưa có mô tả' ?></p>

<button class="btn btn-white" onclick="window.history.back()">Quay lại</button>

<?php footerAdmin() ?>