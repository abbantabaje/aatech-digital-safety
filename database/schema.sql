-- =============================================================================
-- AATech Digital Safety and Literacy Platform
-- Database schema (MySQL 5.7+ / MariaDB 10.3+)
-- Charset: utf8mb4 (full Unicode, required for Hausa special characters)
-- =============================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- ---------------------------------------------------------------------------
-- Administrator accounts
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username        VARCHAR(64)  NOT NULL,
    email           VARCHAR(160) NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,
    full_name       VARCHAR(128) NOT NULL DEFAULT '',
    role            ENUM('admin','analyst') NOT NULL DEFAULT 'admin',
    failed_attempts INT UNSIGNED NOT NULL DEFAULT 0,
    locked_until    DATETIME     NULL,
    last_login_at   DATETIME     NULL,
    last_login_ip_hash CHAR(64)  NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admin_username (username),
    UNIQUE KEY uq_admin_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Analyses (metadata only by default - raw message is NOT stored unless the
-- user explicitly opts in AND the deployment enables retention, see privacy).
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS analyses (
    id               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    reference        CHAR(12)     NOT NULL,
    lang             CHAR(2)      NOT NULL DEFAULT 'en',
    content_sha256   CHAR(64)     NOT NULL,
    content_length   INT UNSIGNED NOT NULL DEFAULT 0,
    risk_level       ENUM('low','medium','high','unknown') NOT NULL DEFAULT 'unknown',
    risk_score       TINYINT UNSIGNED NOT NULL DEFAULT 0,
    is_scam          TINYINT(1)   NOT NULL DEFAULT 0,
    category         VARCHAR(64)  NULL,
    ai_used          TINYINT(1)   NOT NULL DEFAULT 0,
    ai_provider      VARCHAR(32)  NULL,
    ai_model         VARCHAR(80)  NULL,
    ai_latency_ms    INT UNSIGNED NULL,
    ai_error         VARCHAR(255) NULL,
    summary          TEXT         NULL,
    advice           TEXT         NULL,
    raw_stored       TINYINT(1)   NOT NULL DEFAULT 0,
    raw_content      TEXT         NULL,
    ip_hash          CHAR(64)     NULL,
    created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_analyses_reference (reference),
    KEY idx_analyses_created (created_at),
    KEY idx_analyses_risk (risk_level),
    KEY idx_analyses_ai (ai_used)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Individual warning signs detected for an analysis.
-- "source" distinguishes genuine AI output from rule-based heuristic checks -
-- the application never labels a rule as if it were AI.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS analysis_signals (
    id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    analysis_id  BIGINT UNSIGNED NOT NULL,
    source       ENUM('heuristic','ai') NOT NULL,
    code         VARCHAR(64)     NOT NULL,
    severity     ENUM('info','low','medium','high') NOT NULL DEFAULT 'info',
    weight       TINYINT UNSIGNED NOT NULL DEFAULT 0,
    detail       VARCHAR(500)    NOT NULL DEFAULT '',
    created_at   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_signals_analysis (analysis_id),
    KEY idx_signals_code (code),
    CONSTRAINT fk_signals_analysis FOREIGN KEY (analysis_id)
        REFERENCES analyses (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Educational resources (bilingual).
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS resources (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug            VARCHAR(120) NOT NULL,
    category        VARCHAR(64)  NOT NULL DEFAULT 'general',
    icon            VARCHAR(32)  NOT NULL DEFAULT 'book',
    title_en        VARCHAR(200) NOT NULL,
    title_ha        VARCHAR(200) NOT NULL,
    summary_en      TEXT         NOT NULL,
    summary_ha      TEXT         NOT NULL,
    body_en         MEDIUMTEXT   NOT NULL,
    body_ha         MEDIUMTEXT   NOT NULL,
    reading_minutes TINYINT UNSIGNED NOT NULL DEFAULT 3,
    sort_order      INT NOT NULL DEFAULT 0,
    is_published    TINYINT(1)   NOT NULL DEFAULT 1,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_resources_slug (slug),
    KEY idx_resources_published (is_published, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Simple settings key/value store (non-secret runtime toggles only).
-- Secrets (AI keys, DB credentials) live in ".env", never in the database.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS settings (
    setting_key   VARCHAR(64)  NOT NULL,
    setting_value TEXT         NULL,
    updated_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Rate limiting buckets (per pseudonymised IP / action).
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS rate_limits (
    id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    bucket       VARCHAR(48)     NOT NULL,
    key_hash     CHAR(64)        NOT NULL,
    window_start INT UNSIGNED    NOT NULL,
    hits         INT UNSIGNED    NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY uq_rate (bucket, key_hash, window_start),
    KEY idx_rate_window (window_start)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Administrator audit trail.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS audit_log (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    admin_id    INT UNSIGNED    NULL,
    action      VARCHAR(64)     NOT NULL,
    entity      VARCHAR(64)     NULL,
    entity_id   VARCHAR(64)     NULL,
    detail      VARCHAR(255)    NULL,
    ip_hash     CHAR(64)        NULL,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_audit_admin (admin_id),
    KEY idx_audit_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
