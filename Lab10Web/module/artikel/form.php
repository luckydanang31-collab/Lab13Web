<?php
require __DIR__.'/../../config.php';
require_login('../../'); require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$judul = $isi = $error = '';
if ($id) {
    $s = $db->conn->prepare('SELECT judul, isi FROM artikel WHERE id = ?');
    $s->bind_param('i', $id); $s->execute();
    $row = $s->get_result()->fetch_assoc();
    if (!$row) { http_response_code(404); exit('Artikel tidak ditemukan.'); }
    ['judul' => $judul, 'isi' => $isi] = $row;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $judul = trim($_POST['judul'] ?? ''); $isi = trim($_POST['isi'] ?? '');
    if ($judul === '' || $isi === '') $error = 'Judul dan isi wajib diisi.';
    elseif (mb_strlen($judul) > 200) $error = 'Judul maksimal 200 karakter.';
    else {
        if ($id) { $s = $db->conn->prepare('UPDATE artikel SET judul=?, isi=? WHERE id=?'); $s->bind_param('ssi', $judul, $isi, $id); }
        else { $s = $db->conn->prepare('INSERT INTO artikel (judul, isi) VALUES (?, ?)'); $s->bind_param('ss', $judul, $isi); }
        $s->execute();
        header('Location: index.php'); exit;
    }
}
page_top($id ? 'Ubah Artikel' : 'Tambah Artikel', '../../'); ?>
<h1><?= $id ? 'Ubah' : 'Tambah' ?> Artikel</h1>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif ?>
<form method="post" novalidate>
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
<label for="judul">Judul</label><input id="judul" name="judul" value="<?= e($judul) ?>" required>
<label for="isi">Isi</label><textarea id="isi" name="isi" rows="6" required><?= e($isi) ?></textarea>
<button>Simpan</button>
</form>
<?php page_bottom();
