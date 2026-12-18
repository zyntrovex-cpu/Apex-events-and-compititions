<?php
/**
 * Receives one "I will be attending" submission from make-your-post.php.
 * Validates CSRF + inputs, stores the row in event_posts, optionally
 * saves the generated poster image under uploads/posts/, and replies
 * {ok:true} as JSON. Errors reply {ok:false, error:"..."}.
 */

require_once dirname(__DIR__) . '/config/app.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function fail(string $msg, int $http = 400): void {
    http_response_code($http);
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Method not allowed.', 405);

if (!csrf_verify($_POST['_csrf'] ?? null)) fail('Session expired. Please refresh the page and try again.', 419);

$name      = trim((string)($_POST['name']      ?? ''));
$role      = trim((string)($_POST['role']      ?? ''));
$institute = trim((string)($_POST['institute'] ?? ''));
$contact   = trim((string)($_POST['contact']   ?? ''));

if ($name === '' || mb_strlen($name) > 80)           fail('Please add your name (max 80 characters).');
if ($institute === '' || mb_strlen($institute) > 120) fail('Please add your institute (max 120 characters).');
if ($role !== '' && mb_strlen($role) > 80)            fail('Role must be 80 characters or fewer.');

$digits = preg_replace('/\D/', '', $contact);
if ($contact === '' || strlen($digits) < 10 || strlen($digits) > 14 || preg_match('/[^\d\s()+\-]/', $contact)) {
    fail('Please add a valid contact number.');
}

$posterPath = null;
if (isset($_FILES['poster']) && ($_FILES['poster']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
    $posterPath = upload_file($_FILES['poster'], 'posts', 4 * 1024 * 1024);
    if ($posterPath === null) {
        // Non-fatal: still save the text details, just skip the picture.
        error_log('[APEX make-your-post] poster upload rejected');
    }
}

try {
    $stmt = db()->prepare('INSERT INTO event_posts
      (name, role, institute, contact, poster_path, ip_address, user_agent)
      VALUES (?,?,?,?,?,?,?)');
    $stmt->execute([
        $name,
        $role !== '' ? $role : null,
        $institute,
        $contact,
        $posterPath,
        $_SERVER['REMOTE_ADDR'] ?? null,
        mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
    ]);

    echo json_encode(['ok' => true, 'id' => (int)db()->lastInsertId()]);
} catch (Throwable $e) {
    error_log('[APEX make-your-post] ' . $e->getMessage());
    fail('We could not save your details right now. Please try again shortly.', 500);
}
