<?php
header('Content-Type: application/json');

require_once __DIR__ . '/partials/config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'A valid school id is required'], JSON_UNESCAPED_SLASHES);
    exit;
}

$stmt = $conn->prepare('SELECT * FROM schools WHERE id = ? LIMIT 1');
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to prepare query: ' . $conn->error], JSON_UNESCAPED_SLASHES);
    exit;
}

$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$school = $result->fetch_assoc();
$stmt->close();

if (!$school) {
    http_response_code(404);
    echo json_encode(['error' => 'School not found'], JSON_UNESCAPED_SLASHES);
    exit;
}

function mapGallery(array $school): array {
    if (!isset($school['gallery_images'])) {
        return [];
    }

    if (is_array($school['gallery_images'])) {
        return $school['gallery_images'];
    }

    $decoded = json_decode($school['gallery_images'], true);
    return is_array($decoded) ? $decoded : [];
}

function mapGalleryVideos(array $school): array {
    if (!isset($school['gallery_videos'])) {
        return [];
    }

    if (is_array($school['gallery_videos'])) {
        return $school['gallery_videos'];
    }

    $decoded = json_decode($school['gallery_videos'], true);
    return is_array($decoded) ? $decoded : [];
}

$mapped = [
    'id' => (int) $school['id'],
    'name' => $school['name'] ?? $school['schoolName'] ?? 'Unnamed School',
    'category' => strtolower($school['category'] ?? $school['schoolCategory'] ?? 'secondary'),
    'city' => $school['city'] ?? $school['schoolCity'] ?? '',
    'location' => $school['location'] ?? $school['schoolDistrict'] ?? $school['schoolAddress'] ?? '',
    'description' => $school['description'] ?? $school['schoolDescription'] ?? '',
    'website' => $school['website'] ?? $school['schoolWebsite'] ?? '',
    'contact_email' => $school['contact_email'] ?? $school['schoolEmail'] ?? '',
    'contact_phone' => $school['contact_phone'] ?? $school['schoolPhone'] ?? '',
    'students' => isset($school['students']) ? (int) $school['students'] : (isset($school['schoolStudents']) ? (int) $school['schoolStudents'] : 0),
    'logo' => $school['logo'] ?? $school['schoolLogo'] ?? '',
    'gallery_images' => mapGallery($school),
    'gallery_videos' => mapGalleryVideos($school),
    'upload_circular' => $school['upload_circular'] ?? '',
    'country' => $school['country'] ?? 'Uganda',
    'address' => $school['address'] ?? '',
    'faculty' => isset($school['faculty']) ? (int) $school['faculty'] : 0,
    'rating' => isset($school['rating']) ? (float) $school['rating'] : 0.0,
    'is_verified' => !empty($school['is_verified'])
];

echo json_encode(['school' => $mapped], JSON_UNESCAPED_SLASHES);
