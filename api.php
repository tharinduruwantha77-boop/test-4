<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

header('Content-Type: application/json; charset=UTF-8');

$action = (string)($_GET['action'] ?? 'data');

if ($action === 'data') {
    echo json_encode(sff_load_site_data(), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    header('Location: login.php');
    exit;
}

// All mutating actions require POST + Admin Session + CSRF Token
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

if (!sff_is_logged_in()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Authentication required. Please log in at login.php']);
    exit;
}

$csrf = (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf'] ?? ''));
if (!sff_verify_csrf($csrf)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Invalid security token (CSRF). Please refresh the page.']);
    exit;
}

if ($action === 'save') {
    $raw = (string)file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Invalid JSON payload']);
        exit;
    }

    if (file_exists(SFF_DATA_FILE)) {
        @copy(SFF_DATA_FILE, SFF_BACKUP_FILE);
    }

    $data['meta']['updatedAt'] = date('c');
    $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($encoded === false) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to encode JSON']);
        exit;
    }

    $tmp = SFF_DATA_FILE . '.tmp';
    if (file_put_contents($tmp, $encoded, LOCK_EX) === false || !rename($tmp, SFF_DATA_FILE)) {
        @unlink($tmp);
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Could not write data/site-data.json. Check folder permissions.']);
        exit;
    }

    echo json_encode(['ok' => true, 'updatedAt' => $data['meta']['updatedAt']]);
    exit;
}

if ($action === 'upload') {
    if (empty($_FILES['file']) || !is_array($_FILES['file'])) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'No file uploaded']);
        exit;
    }

    $file = $_FILES['file'];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Upload error code: ' . (int)$file['error']]);
        exit;
    }

    $origName = (string)($file['name'] ?? '');
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    $imgExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif'];
    $vidExts = ['mp4', 'webm', 'mov'];

    $isImage = in_array($ext, $imgExts, true);
    $isVideo = in_array($ext, $vidExts, true);

    if (!$isImage && !$isVideo) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Unsupported file format. Allowed: jpg, jpeg, png, webp, gif, jfif, mp4, webm, mov']);
        exit;
    }

    $maxBytes = $isVideo ? 60 * 1024 * 1024 : 12 * 1024 * 1024;
    if (($file['size'] ?? 0) > $maxBytes) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => $isVideo ? 'Video exceeds 60 MB limit' : 'Image exceeds 12 MB limit']);
        exit;
    }

    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = (string)finfo_file($finfo, (string)$file['tmp_name']);
        finfo_close($finfo);
        if ($isImage && !str_starts_with($mime, 'image/')) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Uploaded file is not a valid image']);
            exit;
        }
        if ($isVideo && !str_starts_with($mime, 'video/')) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Uploaded file is not a valid video']);
            exit;
        }
    }

    if (!is_dir(SFF_UPLOAD_DIR)) {
        mkdir(SFF_UPLOAD_DIR, 0755, true);
    }

    $safePrefix = $isVideo ? 'vid_' : 'img_';
    $filename = $safePrefix . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = SFF_UPLOAD_DIR . $filename;

    if (!move_uploaded_file((string)$file['tmp_name'], $dest)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to save uploaded file. Check uploads/ folder permissions.']);
        exit;
    }

    echo json_encode([
        'ok' => true,
        'url' => 'uploads/' . $filename,
        'kind' => $isVideo ? 'video' : 'image',
        'filename' => $filename
    ]);
    exit;
}

if ($action === 'reset') {
    if (!file_exists(SFF_DEFAULT_FILE)) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Default backup file not found']);
        exit;
    }
    copy(SFF_DEFAULT_FILE, SFF_DATA_FILE);
    echo json_encode(['ok' => true, 'data' => sff_load_site_data()]);
    exit;
}

if ($action === 'change_password') {
    $payload = json_decode((string)file_get_contents('php://input'), true);
    $newPass = (string)($payload['new_password'] ?? '');
    $newUser = trim((string)($payload['username'] ?? 'admin'));
    if (strlen($newPass) < 6) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Password must be at least 6 characters long']);
        exit;
    }
    $config = [
        'username' => $newUser !== '' ? $newUser : 'admin',
        'password_hash' => password_hash($newPass, PASSWORD_DEFAULT),
        'updated_at' => date('c'),
    ];
    file_put_contents(SFF_CONFIG_FILE, json_encode($config, JSON_PRETTY_PRINT), LOCK_EX);
    echo json_encode(['ok' => true]);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'error' => 'Unknown API action']);
