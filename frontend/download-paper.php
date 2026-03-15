<?php

require_once __DIR__ . '/partials/config.php';

$paperId = isset($_GET['paper_id']) ? intval($_GET['paper_id']) : 0;
if ($paperId <= 0) {
    http_response_code(400);
    echo 'A valid paper id is required.';
    exit;
}

$stmt = $conn->prepare('SELECT subject, year, level, school, file_path FROM past_papers WHERE paper_id = ? LIMIT 1');
if (!$stmt) {
    http_response_code(500);
    echo 'Failed to prepare query.';
    exit;
}

$stmt->bind_param('i', $paperId);
$stmt->execute();
$result = $stmt->get_result();
$row = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$row) {
    http_response_code(404);
    echo 'Paper not found.';
    exit;
}

$relativePath = trim((string)($row['file_path'] ?? ''));
if ($relativePath === '') {
    http_response_code(404);
    echo 'Paper file missing.';
    exit;
}

$relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
if (strpos($relativePath, '://') !== false || strpos($relativePath, '..') !== false) {
    http_response_code(400);
    echo 'Invalid file path.';
    exit;
}

$uploadsRoot = realpath(__DIR__ . '/uploads');
$uploadsRoot = $uploadsRoot === false ? false : rtrim($uploadsRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
$fullPath = realpath(__DIR__ . '/' . $relativePath);
if ($uploadsRoot === false || $fullPath === false || stripos($fullPath, $uploadsRoot) !== 0) {
    http_response_code(404);
    echo 'Paper file not found.';
    exit;
}

if (!is_file($fullPath) || !is_readable($fullPath)) {
    http_response_code(404);
    echo 'Paper file not accessible.';
    exit;
}

$ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
$contentType = $ext === 'pdf' ? 'application/pdf' : 'application/octet-stream';

$subject = (string)($row['subject'] ?? 'paper');
$level = (string)($row['level'] ?? '');
$year = (string)($row['year'] ?? '');
$school = (string)($row['school'] ?? '');
$nameParts = array_filter([$subject, $level, $year, $school], fn($v) => trim($v) !== '');
$baseName = implode('-', $nameParts);
$safeName = preg_replace('/[^A-Za-z0-9_-]+/', '-', $baseName);
$safeName = trim($safeName, '-');
if ($safeName === '') $safeName = 'paper';

$downloadName = $safeName . '.' . ($ext ?: 'pdf');

if (ob_get_level()) {
    @ob_end_clean();
}

header('X-Content-Type-Options: nosniff');
header('Content-Type: ' . $contentType);
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Length: ' . filesize($fullPath));

readfile($fullPath);
exit;

