<?php
/**
 * Husnex DB helper for zuberqureshi.com leads.
 */
function zq_lead_config(): array {
  $file = __DIR__ . '/db-config.php';
  if (!is_file($file)) {
    return [];
  }
  $cfg = require $file;
  return is_array($cfg) ? $cfg : [];
}

function zq_lead_pdo(): PDO {
  $cfg = zq_lead_config();
  $host = trim((string)($cfg['host'] ?? ''));
  $name = trim((string)($cfg['database'] ?? ''));
  $user = trim((string)($cfg['user'] ?? ''));
  $pass = (string)($cfg['password'] ?? '');
  $port = (int)($cfg['port'] ?? 3306);
  if ($host === '' || $name === '' || $user === '') {
    throw new RuntimeException('Lead database is not configured.');
  }
  $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $name);
  return new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_TIMEOUT => 12,
  ]);
}

function zq_lead_ensure_table(PDO $pdo): void {
  $pdo->exec("
    CREATE TABLE IF NOT EXISTS zuber_site_leads (
      id CHAR(36) NOT NULL,
      full_name VARCHAR(160) NOT NULL,
      email VARCHAR(190) NOT NULL,
      phone VARCHAR(40) NULL,
      subject VARCHAR(255) NULL,
      message TEXT NULL,
      status_label VARCHAR(190) NULL,
      city VARCHAR(160) NULL,
      goal VARCHAR(255) NULL,
      source_site VARCHAR(120) NOT NULL DEFAULT 'zuberqureshi.com',
      source_page VARCHAR(255) NOT NULL,
      page_name VARCHAR(160) NOT NULL,
      form_type VARCHAR(64) NOT NULL,
      utm_source VARCHAR(120) NULL,
      utm_medium VARCHAR(120) NULL,
      utm_campaign VARCHAR(160) NULL,
      utm_content VARCHAR(160) NULL,
      utm_term VARCHAR(160) NULL,
      referrer TEXT NULL,
      ip_address VARCHAR(64) NULL,
      user_agent TEXT NULL,
      raw_payload JSON NULL,
      created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
      PRIMARY KEY (id),
      INDEX idx_zuber_leads_page (source_page),
      INDEX idx_zuber_leads_form (form_type),
      INDEX idx_zuber_leads_email (email),
      INDEX idx_zuber_leads_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  ");
}

function zq_lead_uuid(): string {
  $data = random_bytes(16);
  $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
  $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
  return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}
