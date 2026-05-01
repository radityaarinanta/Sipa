<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$body        = json_decode(file_get_contents('php://input'), true);
$nim         = trim($body['nim']         ?? '');
$nim_confirm = trim($body['nim_confirm'] ?? '');

if ($nim === '' || $nim_confirm === '') {
    http_response_code(400);
    echo json_encode(['error' => 'NIM dan konfirmasi NIM wajib diisi.']);
    exit;
}

if ($nim_confirm !== $nim) {
    http_response_code(401);
    echo json_encode(['error' => 'NIM tidak cocok! Periksa kembali NIM alumni.']);
    exit;
}

$sql  = "UPDATE `alumni` SET `_status` = 'Tervalidasi', `_validated_at` = NOW() WHERE `NIM` = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $nim);
$stmt->execute();

if ($stmt->affected_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => "NIM '$nim' tidak ditemukan."]);
    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();
$conn->close();

echo json_encode([
    'success' => true,
    'message' => "Alumni NIM $nim berhasil divalidasi.",
    'nim'     => $nim,
], JSON_UNESCAPED_UNICODE);
