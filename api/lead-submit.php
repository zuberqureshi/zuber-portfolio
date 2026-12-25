<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

require dirname(__DIR__) . '/includes/lead-db.php';

function zq_json(int $status, array $payload): void {
  http_response_code($status);
  echo json_encode($payload, JSON_UNESCAPED_SLASHES);
  exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
  zq_json(405, ['success' => false, 'message' => 'Method not allowed']);
}

$raw = file_get_contents('php://input') ?: '';
$json = json_decode($raw, true);
$in = is_array($json) ? $json : $_POST;

$hp = trim((string)($in['company_website'] ?? $in['zq_hp'] ?? ''));
if ($hp !== '') {
  zq_json(200, ['success' => true, 'message' => 'Thanks, we will get back to you.']);
}

$formType = strtolower(trim((string)($in['form_type'] ?? $in['formType'] ?? '')));
$allowed = [
  'contact' => ['page' => '/contact/', 'name' => 'Contact'],
  'fellowship' => ['page' => '/learning/fellowship/', 'name' => 'AI Builders Fellowship'],
  'career' => ['page' => '/learning/ai-engineering-career-program/', 'name' => 'AI Engineering Career Program'],
];
if (!isset($allowed[$formType])) {
  zq_json(400, ['success' => false, 'message' => 'Invalid form.']);
}

$name = trim((string)($in['name'] ?? $in['fullName'] ?? ''));
$email = strtolower(trim((string)($in['email'] ?? '')));
$phone = trim((string)($in['phone'] ?? ''));
$subject = trim((string)($in['subject'] ?? ''));
$message = trim((string)($in['message'] ?? ''));
$status = trim((string)($in['status'] ?? $in['status_label'] ?? ''));
$city = trim((string)($in['city'] ?? ''));
$goal = trim((string)($in['goal'] ?? ''));

if (strlen($name) < 2) {
  zq_json(400, ['success' => false, 'message' => 'Please enter your name.']);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  zq_json(400, ['success' => false, 'message' => 'Please enter a valid email.']);
}
if (($formType === 'fellowship' || $formType === 'career') && strlen(preg_replace('/\D+/', '', $phone) ?? '') < 8) {
  zq_json(400, ['success' => false, 'message' => 'Please enter a valid phone number.']);
}
if ($formType === 'contact' && ($subject === '' || $message === '')) {
  zq_json(400, ['success' => false, 'message' => 'Please fill subject and message.']);
}
if (($formType === 'fellowship' || $formType === 'career') && $status === '') {
  zq_json(400, ['success' => false, 'message' => 'Please select your current status.']);
}

$sourcePage = trim((string)($in['source_page'] ?? $in['sourcePage'] ?? ''));
if ($sourcePage === '' || $sourcePage[0] !== '/') {
  $sourcePage = $allowed[$formType]['page'];
}
$sourcePage = substr($sourcePage, 0, 255);
$pageName = $allowed[$formType]['name'];

$ip = (string)($_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '');
if (strpos($ip, ',') !== false) {
  $ip = trim(explode(',', $ip)[0]);
}
$ua = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500);
$referrer = substr((string)($_SERVER['HTTP_REFERER'] ?? ''), 0, 500);

$payload = [
  'formType' => $formType,
  'sourcePage' => $sourcePage,
  'pageName' => $pageName,
  'sourceSite' => 'zuberqureshi.com',
  'fullName' => $name,
  'email' => $email,
  'phone' => $phone,
  'subject' => $subject,
  'message' => $message,
  'statusLabel' => $status,
  'city' => $city,
  'goal' => $goal,
  'utmSource' => trim((string)($in['utm_source'] ?? '')),
  'utmMedium' => trim((string)($in['utm_medium'] ?? '')),
  'utmCampaign' => trim((string)($in['utm_campaign'] ?? '')),
  'utmContent' => trim((string)($in['utm_content'] ?? '')),
  'utmTerm' => trim((string)($in['utm_term'] ?? '')),
  'referrer' => $referrer,
];

$saved = false;
$leadId = null;
$errors = [];

try {
  $pdo = zq_lead_pdo();
  zq_lead_ensure_table($pdo);
  $leadId = zq_lead_uuid();
  $stmt = $pdo->prepare("
    INSERT INTO zuber_site_leads (
      id, full_name, email, phone, subject, message, status_label, city, goal,
      source_site, source_page, page_name, form_type,
      utm_source, utm_medium, utm_campaign, utm_content, utm_term,
      referrer, ip_address, user_agent, raw_payload
    ) VALUES (
      :id, :full_name, :email, :phone, :subject, :message, :status_label, :city, :goal,
      :source_site, :source_page, :page_name, :form_type,
      :utm_source, :utm_medium, :utm_campaign, :utm_content, :utm_term,
      :referrer, :ip_address, :user_agent, :raw_payload
    )
  ");
  $stmt->execute([
    ':id' => $leadId,
    ':full_name' => $name,
    ':email' => $email,
    ':phone' => $phone !== '' ? $phone : null,
    ':subject' => $subject !== '' ? $subject : null,
    ':message' => $message !== '' ? $message : null,
    ':status_label' => $status !== '' ? $status : null,
    ':city' => $city !== '' ? $city : null,
    ':goal' => $goal !== '' ? $goal : null,
    ':source_site' => 'zuberqureshi.com',
    ':source_page' => $sourcePage,
    ':page_name' => $pageName,
    ':form_type' => $formType,
    ':utm_source' => $payload['utmSource'] !== '' ? $payload['utmSource'] : null,
    ':utm_medium' => $payload['utmMedium'] !== '' ? $payload['utmMedium'] : null,
    ':utm_campaign' => $payload['utmCampaign'] !== '' ? $payload['utmCampaign'] : null,
    ':utm_content' => $payload['utmContent'] !== '' ? $payload['utmContent'] : null,
    ':utm_term' => $payload['utmTerm'] !== '' ? $payload['utmTerm'] : null,
    ':referrer' => $referrer !== '' ? $referrer : null,
    ':ip_address' => $ip !== '' ? $ip : null,
    ':user_agent' => $ua !== '' ? $ua : null,
    ':raw_payload' => json_encode($payload, JSON_UNESCAPED_SLASHES),
  ]);
  $saved = true;
} catch (Throwable $e) {
  $errors[] = 'db';
}

if (!$saved) {
  $cfg = zq_lead_config();
  $apiBase = rtrim((string)($cfg['api_base'] ?? 'https://prod-app-api.husnex.com/v1'), '/');
  $context = stream_context_create([
    'http' => [
      'method' => 'POST',
      'header' => "Content-Type: application/json\r\nAccept: application/json\r\n",
      'timeout' => 15,
      'content' => json_encode($payload, JSON_UNESCAPED_SLASHES),
      'ignore_errors' => true,
    ],
  ]);
  $apiResult = @file_get_contents($apiBase . '/zuber/leads', false, $context);
  $apiData = $apiResult ? json_decode($apiResult, true) : null;
  if (is_array($apiData) && !empty($apiData['success'])) {
    $saved = true;
    $leadId = $apiData['data']['id'] ?? $leadId;
  } else {
    $errors[] = 'api';
  }
}

if (!$saved) {
  zq_json(502, [
    'success' => false,
    'message' => 'Could not save your details right now. Please WhatsApp or email us.',
  ]);
}

zq_json(200, [
  'success' => true,
  'message' => 'Thanks! We received your details and will get back to you soon.',
  'id' => $leadId,
  'source_page' => $sourcePage,
  'form_type' => $formType,
]);
