<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/includes/email.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('../register-tt-league.php'); }
require_csrf();

flash_old($_POST);
if (!spam_honeypot_ok('website_url')) { redirect('../register-tt-league.php?ok=1'); }

$errors = [];

$catMap = [
  'mens_team'      => ["Men's / Boys' Team",        2, "Men's / Boys'"],
  'womens_team'    => ["Women's / Girls' Team",     2, "Women's / Girls'"],
  'mens_singles'   => ["Men's / Boys' Singles",     1, "Men's / Boys'"],
  'womens_singles' => ["Women's / Girls' Singles",  1, "Women's / Girls'"],
  'mixed_doubles'  => ['Mixed Doubles',             2, 'Mixed'],
];

$category   = trim($_POST['category'] ?? '');
$institute  = trim($_POST['institute_name'] ?? '');
$p1Name     = strtoupper(trim($_POST['player1_name'] ?? ''));
$p2Name     = strtoupper(trim($_POST['player2_name'] ?? ''));
$p1Id       = trim($_POST['player1_student_id'] ?? '');
$p2Id       = trim($_POST['player2_student_id'] ?? '');
$whatsapp   = trim($_POST['contact_whatsapp'] ?? '');
$partnerFree= ($_POST['partner_free_entry'] ?? '') === 'yes';

// Deadline guard
if (time() >= strtotime('2026-12-19 00:00:00')) {
    $errors[] = 'Online registration closed on Friday 18 December 2026. Please WhatsApp 0330 2051914 for late entries.';
}

if (!isset($catMap[$category]))     $errors[] = 'Please choose a valid category.';
if ($institute === '')              $errors[] = 'Please enter the institute name.';
if ($p1Name === '')                 $errors[] = 'Please enter Player 1 name.';
if ($p1Id === '')                   $errors[] = 'Please enter Player 1 student ID / registration number.';

$whatsappDigits = preg_replace('/[^0-9]/', '', $whatsapp);
if (!preg_match('/^03\d{9}$/', $whatsappDigits)) {
    $errors[] = 'Please enter an 11-digit Pakistani mobile number starting with 03 (e.g. 0330 2051914).';
}

$needsPlayer2 = isset($catMap[$category]) && $catMap[$category][1] === 2;
if ($needsPlayer2) {
    if ($p2Name === '') $errors[] = 'Please enter Player 2 name (required for Team / Mixed Doubles).';
    if ($p2Id === '')   $errors[] = 'Please enter Player 2 student ID (required for Team / Mixed Doubles).';
}

// Payment screenshot
$screenshotPath = null;
$hasFile = isset($_FILES['payment_screenshot']) && ($_FILES['payment_screenshot']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
if ($hasFile) {
    if (($_FILES['payment_screenshot']['error'] ?? 0) !== UPLOAD_ERR_OK) {
        $errors[] = 'Payment screenshot upload failed. Please try again (max 5 MB, JPG/PNG/PDF).';
    } else {
        $screenshotPath = upload_file($_FILES['payment_screenshot'], 'payments', 5 * 1024 * 1024);
        if (!$screenshotPath) {
            $errors[] = 'Payment screenshot must be a JPG, PNG, WebP or PDF under 5 MB.';
        }
    }
}
if (!$partnerFree && !$screenshotPath && !$errors) {
    $errors[] = 'Please upload your JazzCash payment screenshot, or tick the partner free-entry box.';
}

if ($errors) {
    flash_errors($errors);
    redirect('../register-tt-league.php');
}

[$categoryLabel, $playerCount, $divisionLabel] = $catMap[$category];
$teamName = $institute . ' — ' . $categoryLabel;
$teamSize = $playerCount;
$fee = ($playerCount === 1) ? 500 : 1000;
if ($partnerFree) $fee = 0;

$participants = [
    ['name' => $p1Name, 'student_id' => $p1Id, 'role' => 'Player 1'],
];
if ($needsPlayer2 && $p2Name !== '') {
    $participants[] = ['name' => $p2Name, 'student_id' => $p2Id, 'role' => 'Player 2'];
} elseif (!$needsPlayer2 && $p2Name !== '') {
    // Optional singles partner note (per spec, Player 2 is optional for Singles).
    $participants[] = ['name' => $p2Name, 'student_id' => $p2Id, 'role' => 'Optional Player 2'];
}

$notesParts = [
    'All Karachi Table Tennis League 2026',
    'Category: ' . $categoryLabel,
    'Division: ' . $divisionLabel,
    'Fee: Rs ' . number_format($fee),
    $partnerFree ? 'Partner free entry: YES' : 'Partner free entry: no',
];
if ($screenshotPath) $notesParts[] = 'Payment screenshot: ' . $screenshotPath;
$notes = implode(' | ', $notesParts);

// Locate (or infer) the competition id so this lives under the TT League in admin.
$compId = null;
try {
    $s = db()->prepare("SELECT id FROM competitions WHERE slug IN ('all-karachi-table-tennis-league-2026','table-tennis-league-2026','tt-league-2026') OR name LIKE '%Table Tennis League%' ORDER BY id DESC LIMIT 1");
    $s->execute();
    $compId = $s->fetchColumn();
    if ($compId === false) $compId = null;
} catch (Throwable $e) {
    $compId = null;
}

try {
    db()->beginTransaction();

    // Detect the optional payment_screenshot column (added by migration).
    $hasScreenshotCol = false;
    try {
        $col = db()->query("SHOW COLUMNS FROM event_registrations LIKE 'payment_screenshot'");
        $hasScreenshotCol = $col && $col->fetch() !== false;
    } catch (Throwable $e) { $hasScreenshotCol = false; }

    if ($hasScreenshotCol) {
        $stmt = db()->prepare('INSERT INTO event_registrations
          (competition_id,institution_name,institution_type,city,coordinator_name,coordinator_role,coordinator_email,coordinator_phone,team_name,team_size,category_level,participants_json,notes,payment_screenshot,consent_given,ip_address)
          VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([
            $compId, $institute, 'University / College', 'Karachi',
            $p1Name, 'Player', '', $whatsappDigits,
            $teamName, $teamSize, $divisionLabel,
            json_encode($participants, JSON_UNESCAPED_UNICODE),
            $notes, $screenshotPath, 1, $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } else {
        $stmt = db()->prepare('INSERT INTO event_registrations
          (competition_id,institution_name,institution_type,city,coordinator_name,coordinator_role,coordinator_email,coordinator_phone,team_name,team_size,category_level,participants_json,notes,consent_given,ip_address)
          VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([
            $compId, $institute, 'University / College', 'Karachi',
            $p1Name, 'Player', '', $whatsappDigits,
            $teamName, $teamSize, $divisionLabel,
            json_encode($participants, JSON_UNESCAPED_UNICODE),
            $notes, 1, $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    }

    $regId = (int)db()->lastInsertId();

    // Mirror into participants table so admin lists show each player.
    try {
        $pStmt = db()->prepare('INSERT INTO participants (registration_id,full_name,class_grade,age) VALUES (?,?,?,?)');
        foreach ($participants as $p) {
            $pStmt->execute([$regId, $p['name'], $p['role'] . ' · ID ' . $p['student_id'], null]);
        }
    } catch (Throwable $e) { /* participants table may not exist; non-fatal */ }

    db()->commit();

    // Notify admin at info@apexcompetitions.org
    notify_admin_submission('TT League registration', 'TT League #' . $regId . ' — ' . $institute . ' (' . $categoryLabel . ')', [
        'Category'        => $categoryLabel,
        'Institute'       => $institute,
        'Player 1'        => $p1Name . ' · ID ' . $p1Id,
        'Player 2'        => $p2Name !== '' ? $p2Name . ' · ID ' . $p2Id : '—',
        'WhatsApp'        => $whatsappDigits,
        'Fee'             => 'Rs ' . number_format($fee),
        'Partner free'    => $partnerFree ? 'YES' : 'no',
        'Payment proof'   => $screenshotPath ?: '—',
        'IP'              => $_SERVER['REMOTE_ADDR'] ?? '',
    ]);

    flash('register_tt_ok', '1');
    unset($_SESSION['_flash']['old']);
} catch (Throwable $e) {
    if (db()->inTransaction()) db()->rollBack();
    error_log('[APEX tt-league] ' . $e->getMessage());
    flash_errors(['We could not save your registration right now. Please try again shortly, or WhatsApp 0330 2051914.']);
}

redirect('../register-tt-league.php');
