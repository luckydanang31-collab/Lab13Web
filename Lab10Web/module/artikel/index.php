<?php
require __DIR__.'/../../config.php';
require_login('../../');
$admin = $_SESSION['user']['role'] === 'admin';
page_top('Daftar Artikel', '../../'); ?>
<section class="container">
<h2>Daftar Artikel</h2>
<?php if ($admin): ?><p><a class="btn" href="form.php">Tambah Artikel</a></p><?php endif ?>
<label for="keyword">Cari artikel</label>
<input type="search" id="keyword" placeholder="Ketik judul artikel..." autocomplete="off">
<p id="status" aria-live="polite"></p>
<div id="article-list" data-admin="<?= $admin ? '1' : '0' ?>" data-csrf="<?= e(csrf()) ?>"></div>
<nav id="pagination" aria-label="Navigasi halaman"></nav>
</section>
<script src="../../assets/js/artikel-list.js"></script>
<?php page_bottom();
