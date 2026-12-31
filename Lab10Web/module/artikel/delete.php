<?php
require __DIR__.'/../../config.php';
require_login('../../'); require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
check_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$s = $db->conn->prepare('DELETE FROM artikel WHERE id = ?');
$s->bind_param('i', $id); $s->execute();
header('Location: index.php');
