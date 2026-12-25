-- Husnex DB: leads from zuberqureshi.com, separated by page + form type.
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Examples:
-- SELECT * FROM zuber_site_leads WHERE source_page = '/contact/' ORDER BY created_at DESC;
-- SELECT * FROM zuber_site_leads WHERE form_type = 'fellowship' ORDER BY created_at DESC;
-- SELECT form_type, source_page, COUNT(*) AS leads FROM zuber_site_leads GROUP BY form_type, source_page;
