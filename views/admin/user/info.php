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

<h1 class="mt-4">Thông tin người dùng</h1>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($user['full_name']) ?></h5>
        <p class="card-text">Email: <?= htmlspecialchars($user['email']) ?></p
        <p class="card-text">Vai trò: <?= htmlspecialchars($user['role']) ?></p>
        <button class="btn btn-white" onclick="window.history.back()">Quay lại</button>
    </div>
</div>

<?php footerAdmin() ?>