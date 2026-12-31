<?php
require __DIR__.'/../config.php';
header('Content-Type: application/json; charset=utf-8');
function out($code, $body) { http_response_code($code); echo json_encode($body, JSON_UNESCAPED_UNICODE); exit; }
if (empty($_SESSION['user'])) out(401, ['success'=>false,'message'=>'Silakan login.']);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) out(400, ['success'=>false,'message'=>'ID tidak valid.']);
$s = $db->conn->prepare('SELECT id, judul, isi FROM artikel WHERE id = ?');
$s->bind_param('i', $id); $s->execute();
$row = $s->get_result()->fetch_assoc();
$row ? out(200, ['success'=>true,'data'=>$row]) : out(404, ['success'=>false,'message'=>'Artikel tidak ditemukan.']);
