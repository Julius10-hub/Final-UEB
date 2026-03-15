<?php

require_once __DIR__ . '/partials/config.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

/* =========================
   HELPER FUNCTIONS
   ========================= */

function json_success($data = [], $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function move_upload($fileInfo, $destDir) {

    if (!isset($fileInfo['name']) || $fileInfo['name'] === '') {
        return null;
    }

    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }

    $cleanName = time() . "_" . preg_replace('/[^A-Za-z0-9_.-]/', '_', $fileInfo['name']);
    $destPath = rtrim($destDir, '/') . '/' . $cleanName;

    if (move_uploaded_file($fileInfo['tmp_name'], $destPath)) {
        return $destPath;
    }

    return null;
}


/* =========================
   GET REQUESTS
   ========================= */

if ($method === 'GET') {

    $type = $_GET['type'] ?? '';

    if ($type === 'schools') {

        $schools = [];

        $result = $conn->query("SELECT * FROM schools ORDER BY id DESC");

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $schools[] = $row;
            }
            $result->close();
        }

        json_success(['schools' => $schools]);
    }

    if ($type === 'events') {

        $events = [];

        $result = $conn->query("SELECT event_id, event_name, event_description, event_date, start_time, end_time, location, venue, district, country, organizer_email, organizer_phone, event_image, status, created_at, updated_at FROM events ORDER BY event_id DESC");

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $events[] = $row;
            }
            $result->close();
        }

        json_success(['events' => $events]);
    }

    if ($type === 'jobs') {

        $jobs = [];

        $result = $conn->query("SELECT job_id, job_title, organization, location, district, country, salary_period, experience_level, education_level, application_deadline, contact_person, contact_email, contact_phone, application_url, job_image, status, created_at, updated_at FROM jobs ORDER BY job_id DESC");

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $jobs[] = $row;
            }
            $result->close();
        }

        json_success(['jobs' => $jobs]);
    }

    if ($type === 'market') {

        $items = [];

        $result = $conn->query("SELECT item_id, product_name, product_description, category, price, currency, stock_qty, product_image, status, created_at, updated_at FROM market_items ORDER BY item_id DESC");

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $items[] = $row;
            }
            $result->close();
        }

        json_success(['market' => $items]);
    }

    if ($type === 'papers') {

        $papers = [];

        $level = trim((string)($_GET['level'] ?? ''));
        $subject = trim((string)($_GET['subject'] ?? ''));
        $year = intval($_GET['year'] ?? 0);
        $keyword = trim((string)($_GET['keyword'] ?? ''));

        $sql = "SELECT paper_id, subject, year, level, school, file_path, created_at, updated_at FROM past_papers";
        $conds = [];
        $params = [];
        $types = '';

        if ($level !== '') {
            $conds[] = "LOWER(level) LIKE ?";
            $params[] = '%' . strtolower($level) . '%';
            $types .= 's';
        }

        if ($subject !== '') {
            $conds[] = "LOWER(subject) LIKE ?";
            $params[] = '%' . strtolower($subject) . '%';
            $types .= 's';
        }

        if ($year > 0) {
            $conds[] = "year = ?";
            $params[] = $year;
            $types .= 'i';
        }

        if ($keyword !== '') {
            $conds[] = "(LOWER(subject) LIKE ? OR LOWER(level) LIKE ? OR LOWER(school) LIKE ?)";
            $kw = '%' . strtolower($keyword) . '%';
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
            $types .= 'sss';
        }

        if (!empty($conds)) {
            $sql .= " WHERE " . implode(" AND ", $conds);
        }

        $sql .= " ORDER BY paper_id DESC";

        if (!empty($params)) {
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                json_success(['error' => 'Failed to prepare papers query: ' . $conn->error], 500);
            }
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $papers[] = $row;
                }
            }
            $stmt->close();
        } else {
            $result = $conn->query($sql);
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $papers[] = $row;
                }
                $result->close();
            }
        }

        json_success(['papers' => $papers]);
    }

    json_success(['error' => 'Unsupported type'], 400);
}


/* =========================
   POST REQUESTS
   ========================= */

if ($method === 'POST') {

    /* =========================
       0. DELETE SCHOOL
       ========================= */

    if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['school_id'])) {
        $schoolId = intval($_POST['school_id']);
        if ($schoolId <= 0) {
            json_success(['error' => 'Invalid school id'], 400);
        }

        $stmt = $conn->prepare("DELETE FROM schools WHERE id = ?");
        if (!$stmt) {
            json_success(['error' => 'Failed to prepare delete: ' . $conn->error], 500);
        }
        $stmt->bind_param("i", $schoolId);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        if ($affected === 0) {
            json_success(['error' => 'School not found'], 404);
        }

        json_success(['success' => true, 'deleted_id' => $schoolId]);
    }

    /* =========================
       0b. DELETE EVENT / JOB / PAPER
       ========================= */

    if (isset($_POST['action']) && $_POST['action'] === 'delete_event' && isset($_POST['event_id'])) {
        $eventId = intval($_POST['event_id']);
        if ($eventId <= 0) json_success(['error' => 'Invalid event id'], 400);

        $stmt = $conn->prepare("DELETE FROM events WHERE event_id = ?");
        if (!$stmt) json_success(['error' => 'Failed to prepare delete: ' . $conn->error], 500);
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        if ($affected === 0) json_success(['error' => 'Event not found'], 404);
        json_success(['success' => true, 'deleted_id' => $eventId]);
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete_job' && isset($_POST['job_id'])) {
        $jobId = intval($_POST['job_id']);
        if ($jobId <= 0) json_success(['error' => 'Invalid job id'], 400);

        $stmt = $conn->prepare("DELETE FROM jobs WHERE job_id = ?");
        if (!$stmt) json_success(['error' => 'Failed to prepare delete: ' . $conn->error], 500);
        $stmt->bind_param("i", $jobId);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        if ($affected === 0) json_success(['error' => 'Job not found'], 404);
        json_success(['success' => true, 'deleted_id' => $jobId]);
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete_paper' && isset($_POST['paper_id'])) {
        $paperId = intval($_POST['paper_id']);
        if ($paperId <= 0) json_success(['error' => 'Invalid paper id'], 400);

        $stmt = $conn->prepare("DELETE FROM past_papers WHERE paper_id = ?");
        if (!$stmt) json_success(['error' => 'Failed to prepare delete: ' . $conn->error], 500);
        $stmt->bind_param("i", $paperId);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        if ($affected === 0) json_success(['error' => 'Paper not found'], 404);
        json_success(['success' => true, 'deleted_id' => $paperId]);
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete_market_item' && isset($_POST['item_id'])) {
        $itemId = intval($_POST['item_id']);
        if ($itemId <= 0) json_success(['error' => 'Invalid item id'], 400);

        $stmt = $conn->prepare("DELETE FROM market_items WHERE item_id = ?");
        if (!$stmt) json_success(['error' => 'Failed to prepare delete: ' . $conn->error], 500);
        $stmt->bind_param("i", $itemId);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        if ($affected === 0) json_success(['error' => 'Market item not found'], 404);
        json_success(['success' => true, 'deleted_id' => $itemId]);
    }

    /* =========================
       1. SAVE SCHOOL
       ========================= */

    if (isset($_POST['name']) && isset($_POST['category'])) {
        $schoolId    = isset($_POST['school_id']) ? intval($_POST['school_id']) : 0;
        $name        = trim($_POST['name'] ?? '');
        $category    = trim($_POST['category'] ?? '');
        $city        = trim($_POST['city'] ?? '');
        $location    = trim($_POST['location'] ?? '');
        $students    = intval($_POST['students'] ?? 0);
        $website     = trim($_POST['website'] ?? '');
        $email       = trim($_POST['contact_email'] ?? '');
        $phone       = trim($_POST['contact_phone'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $country     = trim($_POST['country'] ?? 'Uganda');
        $address     = trim($_POST['address'] ?? '');
        $faculty     = intval($_POST['faculty'] ?? 0);
        $rating      = floatval($_POST['rating'] ?? 0.0);
        $isVerified  = 0;
        if (isset($_POST['is_verified'])) {
            $check = strtolower(trim((string) $_POST['is_verified']));
            if (in_array($check, ['1', 'true', 'yes', 'on'], true)) {
                $isVerified = 1;
            }
        }

        if ($name === '' || $category === '' || $location === '') {
            json_success(['error' => 'Name, category, and location are required'], 400);
        }

        $name        = $conn->real_escape_string($name);
        $category    = $conn->real_escape_string($category);
        $city        = $conn->real_escape_string($city);
        $location    = $conn->real_escape_string($location);
        $country     = $conn->real_escape_string($country);
        $website     = $conn->real_escape_string($website);
        $email       = $conn->real_escape_string($email);
        $phone       = $conn->real_escape_string($phone);
        $description = $conn->real_escape_string($description);
        $address     = $conn->real_escape_string($address);

        /* LOGO UPLOAD */
        $logoPath = null;
        if (isset($_FILES['schoolLogo']) && $_FILES['schoolLogo']['name'] !== '') {
            $uploaded = move_upload($_FILES['schoolLogo'], "uploads/logos");
            if ($uploaded) {
                $logoPath = $uploaded;
            }
        }

        /* CIRCULAR / BROCHURE */
        $circularPath = null;
        if (isset($_FILES['schoolCircular']) && $_FILES['schoolCircular']['name'] !== '') {
            $circularPath = move_upload($_FILES['schoolCircular'], "uploads/circulars");
        }

        /* GALLERY IMAGES */
        $galleryImages = [];
        if (isset($_FILES['schoolImages']['name'][0]) && $_FILES['schoolImages']['name'][0] !== '') {
            foreach ($_FILES['schoolImages']['tmp_name'] as $key => $tmp) {
                $imagePath = move_upload(
                    [
                        'name' => $_FILES['schoolImages']['name'][$key],
                        'tmp_name' => $tmp
                    ],
                    "uploads/images"
                );
                if ($imagePath) {
                    $galleryImages[] = $imagePath;
                }
            }
        }
        $galleryJson = !empty($galleryImages) ? json_encode($galleryImages) : null;

        /* GALLERY VIDEOS */
        $galleryVideos = [];
        if (isset($_FILES['schoolVideos']['name'][0]) && $_FILES['schoolVideos']['name'][0] !== '') {
            foreach ($_FILES['schoolVideos']['tmp_name'] as $key => $tmp) {
                $videoPath = move_upload(
                    [
                        'name' => $_FILES['schoolVideos']['name'][$key],
                        'tmp_name' => $tmp
                    ],
                    "uploads/videos"
                );
                if ($videoPath) {
                    $galleryVideos[] = $videoPath;
                }
            }
        }
        $videosJson = !empty($galleryVideos) ? json_encode($galleryVideos) : null;

        if ($schoolId > 0) {
            $stmt = $conn->prepare("SELECT logo, upload_circular, gallery_images, gallery_videos FROM schools WHERE id = ? LIMIT 1");
            if (!$stmt) {
                json_success(['error' => 'Failed to prepare school lookup: ' . $conn->error], 500);
            }
            $stmt->bind_param("i", $schoolId);
            $stmt->execute();
            $result = $stmt->get_result();
            $existing = $result ? $result->fetch_assoc() : null;
            $stmt->close();

            if (!$existing) {
                json_success(['error' => 'School not found'], 404);
            }

            $logoToSave = $logoPath ?? $existing['logo'];
            $circularToSave = $circularPath ?? $existing['upload_circular'];
            $galleryToSave = $galleryJson ?? $existing['gallery_images'];
            $videosToSave = $videosJson ?? $existing['gallery_videos'];

            $sql = "UPDATE schools
                    SET name=?, category=?, city=?, location=?, country=?, description=?, address=?, students=?, faculty=?, rating=?, is_verified=?, website=?, contact_email=?, contact_phone=?, logo=?, gallery_images=?, gallery_videos=?, upload_circular=?
                    WHERE id=?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                json_success(['error' => 'Failed to prepare update: ' . $conn->error], 500);
            }
            $stmt->bind_param(
                "sssssssiidisssssssi",
                $name,
                $category,
                $city,
                $location,
                $country,
                $description,
                $address,
                $students,
                $faculty,
                $rating,
                $isVerified,
                $website,
                $email,
                $phone,
                $logoToSave,
                $galleryToSave,
                $videosToSave,
                $circularToSave,
                $schoolId
            );

            if (!$stmt->execute()) {
                json_success(['error' => 'Failed to update school: ' . $stmt->error], 500);
            }
            $stmt->close();

            $schoolResult = $conn->query("SELECT * FROM schools WHERE id = " . intval($schoolId));
            $schoolRecord = $schoolResult ? $schoolResult->fetch_assoc() : null;
            if ($schoolResult) {
                $schoolResult->free();
            }

            json_success([
                'success' => true,
                'id' => $schoolId,
                'school' => $schoolRecord
            ]);
        }

        $sql = "INSERT INTO schools
                (name, category, city, location, country, description, address, students, faculty, rating, is_verified, website, contact_email, contact_phone, logo, gallery_images, gallery_videos, upload_circular)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            json_success(['error' => 'Failed to prepare insert: ' . $conn->error], 500);
        }
        $logoToSave = $logoPath;
        $galleryToSave = $galleryJson;
        $videosToSave = $videosJson;
        $circularToSave = $circularPath;

        $stmt->bind_param(
            "sssssssiidisssssss",
            $name,
            $category,
            $city,
            $location,
            $country,
            $description,
            $address,
            $students,
            $faculty,
            $rating,
            $isVerified,
            $website,
            $email,
            $phone,
            $logoToSave,
            $galleryToSave,
            $videosToSave,
            $circularToSave
        );

        if (!$stmt->execute()) {
            json_success(['error' => 'Failed to save school: ' . $stmt->error], 500);
        }

        $insertedId = $conn->insert_id;
        $stmt->close();

        $schoolResult = $conn->query("SELECT * FROM schools WHERE id = " . intval($insertedId));
        $schoolRecord = $schoolResult ? $schoolResult->fetch_assoc() : null;
        if ($schoolResult) {
            $schoolResult->free();
        }

        json_success([
            'success' => true,
            'id' => $insertedId,
            'school' => $schoolRecord
        ]);
    }


    /* =========================
       2. SAVE EVENT
       ========================= */

    if (isset($_POST['event_name']) && isset($_POST['event_date'])) {

        $eventId = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;

        $eventName = trim((string)($_POST['event_name'] ?? ''));
        $eventDate = trim((string)($_POST['event_date'] ?? ''));

        if ($eventName === '' || $eventDate === '') {
            json_success(['error' => 'Event name and date are required'], 400);
        }

        $eventDescription = trim((string)($_POST['event_description'] ?? ''));
        $startTime = trim((string)($_POST['start_time'] ?? ''));
        $endTime = trim((string)($_POST['end_time'] ?? ''));
        $location = trim((string)($_POST['location'] ?? ''));
        $venue = trim((string)($_POST['venue'] ?? ''));
        $district = trim((string)($_POST['district'] ?? ''));
        $country = trim((string)($_POST['country'] ?? 'Uganda'));
        $organizerEmail = trim((string)($_POST['organizer_email'] ?? ''));
        $organizerPhone = trim((string)($_POST['organizer_phone'] ?? ''));
        $status = trim((string)($_POST['status'] ?? 'upcoming'));

        $eventImagePath = null;
        if (isset($_FILES['event_image']) && ($_FILES['event_image']['name'] ?? '') !== '') {
            $eventImagePath = move_upload($_FILES['event_image'], "uploads/events");
        }

        if ($eventId > 0) {
            $stmt = $conn->prepare("SELECT event_image FROM events WHERE event_id = ? LIMIT 1");
            if (!$stmt) json_success(['error' => 'Failed to prepare event lookup: ' . $conn->error], 500);
            $stmt->bind_param("i", $eventId);
            $stmt->execute();
            $res = $stmt->get_result();
            $existing = $res ? $res->fetch_assoc() : null;
            $stmt->close();
            if (!$existing) json_success(['error' => 'Event not found'], 404);

            $imageToSave = $eventImagePath ?? $existing['event_image'];

            $sql = "UPDATE events
                    SET event_name=?, event_description=?, event_date=?, start_time=?, end_time=?, location=?, venue=?, district=?, country=?, organizer_email=?, organizer_phone=?, event_image=?, status=?
                    WHERE event_id=?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) json_success(['error' => 'Failed to prepare update: ' . $conn->error], 500);
            $stmt->bind_param(
                "sssssssssssssi",
                $eventName,
                $eventDescription,
                $eventDate,
                $startTime,
                $endTime,
                $location,
                $venue,
                $district,
                $country,
                $organizerEmail,
                $organizerPhone,
                $imageToSave,
                $status,
                $eventId
            );
            if (!$stmt->execute()) json_success(['error' => 'Failed to update event: ' . $stmt->error], 500);
            $stmt->close();

            json_success(['success' => true, 'id' => $eventId]);
        }

        $sql = "INSERT INTO events
                (event_name, event_description, event_date, start_time, end_time, location, venue, district, country, organizer_email, organizer_phone, event_image, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) json_success(['error' => 'Failed to prepare insert: ' . $conn->error], 500);
        $stmt->bind_param(
            "sssssssssssss",
            $eventName,
            $eventDescription,
            $eventDate,
            $startTime,
            $endTime,
            $location,
            $venue,
            $district,
            $country,
            $organizerEmail,
            $organizerPhone,
            $eventImagePath,
            $status
        );
        if (!$stmt->execute()) json_success(['error' => 'Failed to save event: ' . $stmt->error], 500);
        $insertedId = $conn->insert_id;
        $stmt->close();

        json_success(['success' => true, 'id' => $insertedId]);
    }


    /* =========================
       3. SAVE JOB
       ========================= */

    if (isset($_POST['job_title']) && isset($_POST['organization'])) {

        $jobId = isset($_POST['job_id']) ? intval($_POST['job_id']) : 0;

        $jobTitle = trim((string)($_POST['job_title'] ?? ''));
        $org = trim((string)($_POST['organization'] ?? ''));
        if ($jobTitle === '' || $org === '') {
            json_success(['error' => 'Job title and organization are required'], 400);
        }

        $location = trim((string)($_POST['location'] ?? ''));
        $district = trim((string)($_POST['district'] ?? ''));
        $country = trim((string)($_POST['country'] ?? 'Uganda'));
        $salaryPeriod = trim((string)($_POST['salary_period'] ?? 'monthly'));
        $experienceLevel = trim((string)($_POST['experience_level'] ?? ''));
        $educationLevel = trim((string)($_POST['education_level'] ?? ''));
        $deadline = trim((string)($_POST['application_deadline'] ?? ''));
        $contactPerson = trim((string)($_POST['contact_person'] ?? ''));
        $contactEmail = trim((string)($_POST['contact_email'] ?? ''));
        $contactPhone = trim((string)($_POST['contact_phone'] ?? ''));
        $applicationUrl = trim((string)($_POST['application_url'] ?? ''));
        $status = trim((string)($_POST['status'] ?? 'open'));

        $jobImagePath = null;
        if (isset($_FILES['job_image']) && ($_FILES['job_image']['name'] ?? '') !== '') {
            $jobImagePath = move_upload($_FILES['job_image'], "uploads/jobs");
        }

        if ($jobId > 0) {
            $stmt = $conn->prepare("SELECT job_image FROM jobs WHERE job_id = ? LIMIT 1");
            if (!$stmt) json_success(['error' => 'Failed to prepare job lookup: ' . $conn->error], 500);
            $stmt->bind_param("i", $jobId);
            $stmt->execute();
            $res = $stmt->get_result();
            $existing = $res ? $res->fetch_assoc() : null;
            $stmt->close();
            if (!$existing) json_success(['error' => 'Job not found'], 404);

            $imageToSave = $jobImagePath ?? $existing['job_image'];

            $sql = "UPDATE jobs
                    SET job_title=?, organization=?, location=?, district=?, country=?, salary_period=?, experience_level=?, education_level=?, application_deadline=?, contact_person=?, contact_email=?, contact_phone=?, application_url=?, job_image=?, status=?
                    WHERE job_id=?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) json_success(['error' => 'Failed to prepare update: ' . $conn->error], 500);
            $stmt->bind_param(
                "sssssssssssssssi",
                $jobTitle,
                $org,
                $location,
                $district,
                $country,
                $salaryPeriod,
                $experienceLevel,
                $educationLevel,
                $deadline,
                $contactPerson,
                $contactEmail,
                $contactPhone,
                $applicationUrl,
                $imageToSave,
                $status,
                $jobId
            );
            if (!$stmt->execute()) json_success(['error' => 'Failed to update job: ' . $stmt->error], 500);
            $stmt->close();

            json_success(['success' => true, 'id' => $jobId]);
        }

        $sql = "INSERT INTO jobs
                (job_title, organization, location, district, country, salary_period, experience_level, education_level, application_deadline, contact_person, contact_email, contact_phone, application_url, job_image, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) json_success(['error' => 'Failed to prepare insert: ' . $conn->error], 500);
        $stmt->bind_param(
            "sssssssssssssss",
            $jobTitle,
            $org,
            $location,
            $district,
            $country,
            $salaryPeriod,
            $experienceLevel,
            $educationLevel,
            $deadline,
            $contactPerson,
            $contactEmail,
            $contactPhone,
            $applicationUrl,
            $jobImagePath,
            $status
        );
        if (!$stmt->execute()) json_success(['error' => 'Failed to save job: ' . $stmt->error], 500);
        $insertedId = $conn->insert_id;
        $stmt->close();

        json_success(['success' => true, 'id' => $insertedId]);
    }

    /* =========================
       4. SAVE MARKET ITEM
       ========================= */

    if (isset($_POST['product_name']) && isset($_POST['price'])) {

        $itemId = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;

        $productName = trim((string)($_POST['product_name'] ?? ''));
        $price = floatval($_POST['price'] ?? 0);

        if ($productName === '') {
            json_success(['error' => 'Product name is required'], 400);
        }

        $productDescription = trim((string)($_POST['product_description'] ?? ''));
        $category = trim((string)($_POST['category'] ?? ''));
        $currency = trim((string)($_POST['currency'] ?? 'UGX'));
        $stockQty = isset($_POST['stock_qty']) && $_POST['stock_qty'] !== '' ? intval($_POST['stock_qty']) : null;
        $status = trim((string)($_POST['status'] ?? 'available'));

        $productImagePath = null;
        if (isset($_FILES['product_image']) && ($_FILES['product_image']['name'] ?? '') !== '') {
            $productImagePath = move_upload($_FILES['product_image'], "uploads/market");
        }

        if ($itemId > 0) {
            $stmt = $conn->prepare("SELECT product_image FROM market_items WHERE item_id = ? LIMIT 1");
            if (!$stmt) json_success(['error' => 'Failed to prepare market item lookup: ' . $conn->error], 500);
            $stmt->bind_param("i", $itemId);
            $stmt->execute();
            $res = $stmt->get_result();
            $existing = $res ? $res->fetch_assoc() : null;
            $stmt->close();
            if (!$existing) json_success(['error' => 'Market item not found'], 404);

            $imageToSave = $productImagePath ?? $existing['product_image'];

            $sql = "UPDATE market_items
                    SET product_name=?, product_description=?, category=?, price=?, currency=?, stock_qty=?, product_image=?, status=?
                    WHERE item_id=?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) json_success(['error' => 'Failed to prepare update: ' . $conn->error], 500);
            $stmt->bind_param(
                "sssdsissi",
                $productName,
                $productDescription,
                $category,
                $price,
                $currency,
                $stockQty,
                $imageToSave,
                $status,
                $itemId
            );
            if (!$stmt->execute()) json_success(['error' => 'Failed to update market item: ' . $stmt->error], 500);
            $stmt->close();

            json_success(['success' => true, 'id' => $itemId]);
        }

        $sql = "INSERT INTO market_items
                (product_name, product_description, category, price, currency, stock_qty, product_image, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) json_success(['error' => 'Failed to prepare insert: ' . $conn->error], 500);
        $stmt->bind_param(
            "sssdsiss",
            $productName,
            $productDescription,
            $category,
            $price,
            $currency,
            $stockQty,
            $productImagePath,
            $status
        );
        if (!$stmt->execute()) json_success(['error' => 'Failed to save market item: ' . $stmt->error], 500);
        $insertedId = $conn->insert_id;
        $stmt->close();

        json_success(['success' => true, 'id' => $insertedId]);
    }

    /* =========================
       4. SAVE PAST PAPER
       ========================= */

    if (isset($_POST['subject']) && isset($_POST['year']) && isset($_POST['level'])) {
        $paperId = isset($_POST['paper_id']) ? intval($_POST['paper_id']) : 0;

        $subject = trim((string)($_POST['subject'] ?? ''));
        $year = intval($_POST['year'] ?? 0);
        $level = trim((string)($_POST['level'] ?? ''));
        $school = trim((string)($_POST['school'] ?? ''));

        if ($subject === '' || $year <= 0 || $level === '') {
            json_success(['error' => 'Subject, year, and level are required'], 400);
        }

        $paperPath = null;
        if (isset($_FILES['file_path']) && ($_FILES['file_path']['name'] ?? '') !== '') {
            $paperPath = move_upload($_FILES['file_path'], "uploads/past_papers");
        }

        if ($paperId > 0) {
            $stmt = $conn->prepare("SELECT file_path FROM past_papers WHERE paper_id = ? LIMIT 1");
            if (!$stmt) json_success(['error' => 'Failed to prepare paper lookup: ' . $conn->error], 500);
            $stmt->bind_param("i", $paperId);
            $stmt->execute();
            $res = $stmt->get_result();
            $existing = $res ? $res->fetch_assoc() : null;
            $stmt->close();
            if (!$existing) json_success(['error' => 'Paper not found'], 404);

            $pathToSave = $paperPath ?? $existing['file_path'];
            if (!$pathToSave) json_success(['error' => 'Paper file is required'], 400);

            $stmt = $conn->prepare("UPDATE past_papers SET subject=?, year=?, level=?, school=?, file_path=? WHERE paper_id=?");
            if (!$stmt) json_success(['error' => 'Failed to prepare update: ' . $conn->error], 500);
            $stmt->bind_param("sisssi", $subject, $year, $level, $school, $pathToSave, $paperId);
            if (!$stmt->execute()) json_success(['error' => 'Failed to update paper: ' . $stmt->error], 500);
            $stmt->close();

            json_success(['success' => true, 'id' => $paperId]);
        }

        if (!$paperPath) json_success(['error' => 'Paper file is required'], 400);

        $stmt = $conn->prepare("INSERT INTO past_papers (subject, year, level, school, file_path) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) json_success(['error' => 'Failed to prepare insert: ' . $conn->error], 500);
        $stmt->bind_param("sisss", $subject, $year, $level, $school, $paperPath);
        if (!$stmt->execute()) json_success(['error' => 'Failed to save paper: ' . $stmt->error], 500);
        $insertedId = $conn->insert_id;
        $stmt->close();

        json_success(['success' => true, 'id' => $insertedId]);
    }

    json_success(['error' => 'No recognized payload'], 400);
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;
?>
