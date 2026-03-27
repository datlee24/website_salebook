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

<h1 class="mt-4">Chỉnh sửa sản phẩm : <?= htmlspecialchars($product['title']) ?></h1>

<form action="admin.php?act=edit_product&id=<?= $product['book_id'] ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="title" class="form-label">Tiêu đề</label>
        <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($product['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
        <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
    </div>
    <div class="mb-3">
        <label for="price" class="form-label">Giá</label>
        <input type="number" class="form-control" id="price" name="price" value="<?= $product['price'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="stock_quantity" class="form-label">Số lượng tồn kho</label>
        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" value="<?= $product['stock_quantity'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="category_id" class="form-label">Danh mục</label>
        <select class="form-select" id="category_id" name="category_id">
            <option value="<?= $product['category_id'] ?>" selected>
                -- <?= htmlspecialchars($product['category_name']) ?> --
            </option>

            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['category_id'] ?>" <?= $category['category_id'] == $product['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="author_id" class="form-label">Tác giả</label>
        <select class="form-select" id="author_id" name="author_id">
            <option value="<?= $product['author_id'] ?>" selected>
                -- <?= htmlspecialchars($product['author_name']) ?> --
            </option>
            <?php foreach ($authors as $author): ?>
                <option value="<?= $author['author_id'] ?>" <?= $author['author_id'] == $product['author_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($author['author_name']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="cover_image" class="form-label">Ảnh bìa</label>
        <input type="file" class="form-control" id="cover_image" name="cover_image">
        <?php if ($product['cover_image']): ?>
            <img src="<?= BASE_URL . 'uploads/imgproduct/' . $product['cover_image'] ?>" alt="Cover Image" class="img-thumbnail mt-2" style="max-width: 200px;">
        <?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary">Cập nhật sản phẩm</button>
</form>

<?php footerAdmin() ?>