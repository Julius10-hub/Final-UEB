<?php

require_once __DIR__ . '/partials/config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    http_response_code(400);
    echo 'A valid school id is required.';
    exit;
}

$stmt = $conn->prepare('SELECT name, upload_circular FROM schools WHERE id = ? LIMIT 1');
if (!$stmt) {
    http_response_code(500);
    echo 'Failed to prepare query.';
    exit;
}

$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$row) {
    http_response_code(404);
    echo 'School not found.';
    exit;
}

$relativePath = trim((string)($row['upload_circular'] ?? ''));
if ($relativePath === '') {
    http_response_code(404);
    echo 'No circular uploaded for this school.';
    exit;
}

// Only allow downloads from within this frontend's uploads directory.
$relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
if (strpos($relativePath, '://') !== false || strpos($relativePath, '..') !== false) {
    http_response_code(400);
    echo 'Invalid circular path.';
    exit;
}

$uploadsRoot = realpath(__DIR__ . '/uploads');
$uploadsRoot = $uploadsRoot === false ? false : rtrim($uploadsRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
$fullPath = realpath(__DIR__ . '/' . $relativePath);
if ($uploadsRoot === false || $fullPath === false || stripos($fullPath, $uploadsRoot) !== 0) {
    http_response_code(404);
    echo 'Circular file not found.';
    exit;
}

if (!is_file($fullPath) || !is_readable($fullPath)) {
    http_response_code(404);
    echo 'Circular file not accessible.';
    exit;
}

$ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
$contentType = 'application/octet-stream';
if ($ext === 'pdf') $contentType = 'application/pdf';
if ($ext === 'doc') $contentType = 'application/msword';
if ($ext === 'docx') $contentType = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';

$schoolName = (string)($row['name'] ?? 'school');
$safeSchoolName = preg_replace('/[^A-Za-z0-9_-]+/', '-', $schoolName);
$safeSchoolName = trim($safeSchoolName, '-');
if ($safeSchoolName === '') $safeSchoolName = 'school';

$downloadName = $safeSchoolName . '-circular.' . ($ext ?: 'pdf');

if (ob_get_level()) {
    @ob_end_clean();
}

header('X-Content-Type-Options: nosniff');
header('Content-Type: ' . $contentType);
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Length: ' . filesize($fullPath));

readfile($fullPath);
exit;
