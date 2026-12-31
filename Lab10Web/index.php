<?php
require __DIR__.'/config.php';
require_login();
$total = $db->conn->query('SELECT COUNT(*) t FROM artikel')->fetch_assoc()['t'];
page_top('Dashboard'); ?>
<h1>Dashboard</h1>
<p>Halo, <?= e($_SESSION['user']['username']) ?> (<?= e($_SESSION['user']['role']) ?>). Total artikel: <?= (int)$total ?>.</p>
<?php page_bottom();
