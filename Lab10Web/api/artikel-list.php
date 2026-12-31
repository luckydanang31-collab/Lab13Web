<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Silakan login.']);
    exit;
}
try {
    $conn = $db->conn;
    $keyword = trim($_GET['q'] ?? '');
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $perPage = 10;
    $page = ($page && $page > 0) ? $page : 1;
    // Karakter % dan _ diperlakukan sebagai teks biasa, bukan wildcard LIKE.
    $like = '%' . addcslashes($keyword, '\\%_') . '%';

    $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?");
    $countStmt->bind_param("s", $like);
    $countStmt->execute();
    $total = (int) $countStmt->get_result()->fetch_assoc()['total'];
    $countStmt->close();

    // Halaman di luar rentang dikembalikan ke halaman terakhir.
    $totalPages = (int) ceil($total / $perPage);
    $page = min($page, max(1, $totalPages));
    $offset = ($page - 1) * $perPage;

    $dataStmt = $conn->prepare("SELECT id, judul, LEFT(isi, 150) AS isi FROM artikel WHERE judul LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?");
    $dataStmt->bind_param("sii", $like, $perPage, $offset);
    $dataStmt->execute();
    $result = $dataStmt->get_result();
    $items = [];
    while ($row = $result->fetch_assoc()) $items[] = $row;
    $dataStmt->close();

    echo json_encode(['success' => true, 'data' => $items, 'pagination' => [
        'current_page' => $page, 'per_page' => $perPage,
        'total' => $total, 'total_pages' => $totalPages]], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
