<?php
require __DIR__.'/config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $u = trim($_POST['username'] ?? '');
    $stmt = $db->conn->prepare('SELECT id, username, password, role FROM users WHERE username = ?');
    $stmt->bind_param('s', $u);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row && password_verify($_POST['password'] ?? '', $row['password'])) {
        session_regenerate_id(true);
        unset($row['password']);
        $_SESSION['user'] = $row;
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password salah.';
}
page_top('Login'); ?>
<h1>Login</h1>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif ?>
<form method="post">
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
<label for="username">Username</label><input id="username" name="username" required>
<label for="password">Password</label><input id="password" type="password" name="password" required>
<button>Masuk</button>
</form>
<?php page_bottom();
