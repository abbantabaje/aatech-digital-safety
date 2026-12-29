# AATech Digital Safety and Literacy Platform

An open-source, bilingual (English / Hausa) web application that helps children and
young people in Nigeria recognise **misinformation, fake news, scam and phishing
messages, and other harmful digital content** — and teaches them how to stay safe
online.

Built by **AATech Integrated Solutions Ltd** (Nigeria) as an honest, demonstrable
public-good tool. Prepared as a candidate submission to the **UNICEF Venture Fund**.

[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
![PHP](https://img.shields.io/badge/PHP-%3E%3D8.1-777bb4)
![MySQL](https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-00758f)

---

> **Deployment & honesty notice**
>
> - **GitHub Pages** (<https://abbantabaje.github.io/aatech-digital-safety/>) is the
>   project's **documentation and demonstration landing page only**. It is static
>   and **does not run the application**. The real PHP/MySQL application must be
>   deployed to a PHP host — see
>   [`docs/DEPLOY-FREE-HOSTING.md`](docs/DEPLOY-FREE-HOSTING.md).
> - **AI status:** the AI integration is fully implemented, but it only activates
>   when an API key is configured. As published, this repository runs in
>   **rule-based mode** and says so on every result. No AI output is ever
>   fabricated.

---

## Table of contents

1. [What it does](#what-it-does)
2. [An honest note about AI](#an-honest-note-about-ai)
3. [Features (implemented vs planned)](#features-implemented-vs-planned)
4. [Screenshots](#screenshots)
5. [Technology](#technology)
6. [Architecture](#architecture)
7. [Requirements](#requirements)
8. [Installation](#installation)
9. [Configuration](#configuration)
10. [Configuring genuine AI](#configuring-genuine-ai)
11. [Privacy and child-safety design](#privacy-and-child-safety-design)
12. [Security](#security)
13. [Testing](#testing)
14. [Project structure](#project-structure)
15. [Limitations](#limitations)
16. [Roadmap](#roadmap)
17. [License](#license)
18. [About AATech](#about-aatech)

---

## What it does

1. A young person pastes a suspicious **WhatsApp / SMS / email / social-media
   message** into the checker.
2. The platform analyses it in **two clearly separated layers**:
   - **Automated rule-based checks** — deterministic pattern matching that is
     always available and offline (this is *not* AI).
   - **A genuine AI model call** — used only when an API key is configured.
3. The user receives a **plain-language explanation** of every warning sign found,
   a risk score, and clear next-step advice — in **English or Hausa**.
4. A library of **digital-literacy lessons** teaches the underlying skills.

---

## An honest note about AI

> **The platform never fakes AI.** Keyword/pattern matching is always labelled as
> *"Automated rule-based checks"* and is **never** presented as artificial
> intelligence.

- When an AI provider **is** configured, the message is sent to a **real** model
  (OpenAI, Groq, DeepSeek, OpenRouter, Google Gemini, …) and the genuine response
  is shown, labelled `AI`.
- When no provider is configured, the platform says so explicitly:

  > *"AI analysis is not available for this deployment, so this result is based on
  > automated rule-based checks only. No AI output has been invented."*

Every individual warning sign is tagged in the database and in the interface with
its true source: `heuristic` (rule-based) or `ai`. See the screenshot
[04-result-high-risk-english.png](docs/screenshots/04-result-high-risk-english.png).

This design is deliberate: it keeps the tool trustworthy and usable even in
low-connectivity or zero-budget deployments, while making the added value of AI
transparent and verifiable.

---

## Features (implemented vs planned)

### Implemented and working

| # | Feature | Status |
|---|---------|--------|
| 1 | Suspicious-message analysis with **genuine AI provider integration** | ✅ Code implemented — AI layer activates only when an API key is configured; the published demo runs rule-based only |
| 2 | Scam and phishing detection (rule-based **always on**; AI adds a layer when configured) | ✅ Implemented |
| 3 | English **and** Hausa language support (full UI + content) | ✅ Implemented |
| 4 | Clear, plain-language explanation of each warning sign | ✅ Implemented |
| 5 | Educational resources on digital literacy and online safety (6 bilingual lessons) | ✅ Implemented |
| 6 | Child-friendly, responsive interface (mobile → desktop) | ✅ Implemented |
| 7 | Administration dashboard (stats, submissions, resources, audit log) | ✅ Implemented |
| 8 | Privacy protection: raw messages not stored by default, IP pseudonymisation | ✅ Implemented |
| 9 | Secure PHP + MySQL backend (PDO prepared statements, CSRF, hardened headers) | ✅ Implemented |
| 10 | MIT open-source licence | ✅ Implemented |
| 11 | JSON API for the analyzer (`/api/analyze.php`) | ✅ Implemented |
| 12 | Automated test suite (74 tests) with real results | ✅ Implemented |

### Planned (NOT yet built — see [Roadmap](#roadmap))

- Offline / low-bandwidth mode and Progressive Web App (PWA) support.
- WhatsApp bot and USSD/SMS gateway for feature-phone users.
- Additional Nigerian languages (Yoruba, Igbo, Pidgin).
- Image and screenshot OCR analysis.
- School / teacher classroom mode and reporting.
- Public, user-facing multi-language fact-check knowledge base.

> We state clearly: the items under *Planned* are **not implemented**. They are
> directions for future funded work. No user-testing results, partnerships,
> performance statistics or third-party achievements are claimed anywhere in this
> repository.

---

## Screenshots

All screenshots below are **real captures** of the running application
(headless Chrome, 1280 × 900 desktop / 390 × 844 mobile). See
[`docs/screenshots/`](docs/screenshots/).

| Home (English) | Home (Hausa) |
|---|---|
| ![Home EN](docs/screenshots/01-home-english.png) | ![Home HA](docs/screenshots/02-home-hausa.png) |

| Analyzer form | High-risk result (English) |
|---|---|
| ![Analyzer](docs/screenshots/03-analyzer-form-english.png) | ![Result EN](docs/screenshots/04-result-high-risk-english.png) |

| Low-risk result | High-risk result (Hausa) |
|---|---|
| ![Low risk](docs/screenshots/05-result-low-risk-english.png) | ![Result HA](docs/screenshots/07-result-high-risk-hausa.png) |

| Lessons library | Lesson detail |
|---|---|
| ![Resources](docs/screenshots/08-resources-english.png) | ![Lesson](docs/screenshots/09-resource-detail-english.png) |

| Admin dashboard | Admin submissions |
|---|---|
| ![Dashboard](docs/screenshots/14-admin-dashboard.png) | ![Submissions](docs/screenshots/15-admin-submissions.png) |

| Admin resources | Audit log |
|---|---|
| ![Admin resources](docs/screenshots/17-admin-resources.png) | ![Audit](docs/screenshots/18-admin-audit-log.png) |

*(The full set of 18 screenshots is in [`docs/screenshots/`](docs/screenshots/).)*

---

## Technology

- **Backend:** PHP 8.1+ (developed and tested on PHP 8.5), no framework required.
- **Database:** MySQL 8 / MariaDB 10.4+ via **PDO** with *real* prepared statements.
- **Frontend:** HTML5, CSS3 (custom, no build step), vanilla JavaScript.
- **AI:** pluggable `AiProviderInterface` — OpenAI-compatible endpoints
  (OpenAI, Groq, DeepSeek, OpenRouter, …) and Google Gemini.
- **Dependencies:** none required at runtime. Composer and the PHP extensions
  `pdo_mysql`, `curl`, `json`, `mbstring`, `openssl` are used.

---

## Architecture

The application follows a small, dependency-free **layered** design:

```
public/            Web root (entry points + assets). The only folder exposed.
  admin/           Admin entry points (auth-gated).
  api/analyze.php  JSON API.
templates/         Presentation (PHP templates + layout).
src/
  AI/              Provider abstraction (OpenAI-compatible, Gemini, Null).
  Repository/      Data access (analyses, resources, settings, audit).
  Heuristics.php   Deterministic rule engine (explicitly NOT AI).
  Analyzer.php     Merges rule-based + genuine AI results.
  Security.php / Csrf.php / Session.php / Auth.php / RateLimiter.php
  I18n.php         English / Hausa.
config/            Configuration loader (.env → array).
database/          schema.sql + seed.sql.
lang/              en.php, ha.php translation files.
tests/             Test runner + cases.
scripts/install.php  CLI installer.
```

**Analysis flow**

```
message ─▶ Heuristics (rules)  ─┐
                                 ├─▶ Analyzer ─▶ merged score + labelled signals ─▶ Result view / API
message ─▶ AI provider (real)  ─┘
```

The final score is a transparent blend: **60 % AI + 40 % rules** when a genuine
AI result is available, and **rules-only** otherwise. Every signal keeps its
`source` (`heuristic` / `ai`) all the way to the database.

---

## Requirements

- PHP **8.1+** with extensions: `pdo_mysql`, `curl`, `json`, `mbstring`, `openssl`.
- MySQL 8.0+ or MariaDB 10.4+.
- A web server (Apache, Nginx, or PHP's built-in server for development).
- (Optional) An API key for an AI provider to enable genuine AI analysis.

---

## Installation

### 1. Get the code

```bash
git clone https://github.com/abbantabaje/aatech-digital-safety.git
cd aatech-digital-safety
```

### 2. Create the database

```sql
CREATE DATABASE aatech_safety CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Configure environment

```bash
cp .env.example .env
```

Edit `.env` and set your database credentials (`DB_*`), a random `APP_KEY` and
`IP_SALT`, and your admin credentials (`ADMIN_*`). See [Configuration](#configuration).

### 4. Run the installer

The installer creates the tables, loads the bilingual seed data and creates the
administrator account:

```bash
php scripts/install.php
```

### 5. Point your web server at `public/`

**PHP built-in server (development):**

```bash
php -S 127.0.0.1:8080 -t public public/router.php
# then open http://127.0.0.1:8080
```

**Apache:** set the document root to the `public/` folder. A ready-made
`.htaccess` (CSP-friendly, blocks dot-files, disables directory listing) is
included.

**Nginx:** point `root` at `public/` and route PHP requests to PHP-FPM.

### Free PHP hosting

The app is designed to run on free MySQL-backed PHP hosts (e.g. InfinityFree,
000webhost, AwardSpace). Typical steps: upload the project, create a MySQL
database, import `database/schema.sql` and `database/seed.sql` (or run the
installer if CLI access is available), set the document root to `public/`, and
edit `.env`. No paid services are required to demonstrate it.

**Admin panel:** `https://your-domain/admin/login.php`

---

## Configuration

All settings live in `.env` (never committed). Full list in
[`.env.example`](.env.example).

| Variable | Purpose |
|---|---|
| `APP_NAME`, `APP_ENV`, `APP_DEBUG`, `APP_URL`, `APP_TIMEZONE` | Application basics |
| `APP_KEY` | Random secret used for app-level signing |
| `IP_SALT` | Secret salt for pseudonymising IP addresses |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_CHARSET` | Database |
| `AI_ENABLED`, `AI_PROVIDER`, `AI_API_KEY`, `AI_MODEL`, `AI_BASE_URL` | Genuine AI provider |
| `AI_TIMEOUT`, `AI_MAX_TOKENS`, `AI_TEMPERATURE` | AI request tuning |
| `RATE_LIMIT_WINDOW`, `RATE_LIMIT_MAX`, `MAX_MESSAGE_LENGTH` | Abuse protection |
| `SESSION_NAME`, `SESSION_LIFETIME` | Session hardening |
| `ADMIN_USERNAME`, `ADMIN_PASSWORD`, `ADMIN_EMAIL` | Initial administrator |

Generate secrets with:

```bash
php -r "echo bin2hex(random_bytes(16)), PHP_EOL;"
```

---

## Configuring genuine AI

1. Obtain an API key from a provider, for example:
   - OpenAI — `AI_PROVIDER=openai`, `AI_BASE_URL=https://api.openai.com/v1`
   - Groq — `AI_PROVIDER=groq`, `AI_BASE_URL=https://api.groq.com/openai/v1`
   - DeepSeek — `AI_PROVIDER=deepseek`, `AI_BASE_URL=https://api.deepseek.com/v1`
   - OpenRouter — `AI_PROVIDER=openrouter`, `AI_BASE_URL=https://openrouter.ai/api/v1`
   - Google Gemini — `AI_PROVIDER=gemini`, `AI_BASE_URL=https://generativelanguage.googleapis.com`
2. In `.env` set:

   ```env
   AI_ENABLED=true
   AI_PROVIDER=openai
   AI_API_KEY=sk-...your-real-key...
   AI_MODEL=gpt-4o-mini
   AI_BASE_URL=https://api.openai.com/v1
   ```

3. Reload the app. The dashboard's *AI provider status* will switch from
   **Not configured** to the provider/model name, and new analyses will include a
   genuine AI layer labelled `AI`.

If the API is unreachable or the key is invalid, the app reports the error and
**falls back to rule-based results only** — it never invents an AI answer.

---

## Privacy and child-safety design

- **Raw messages are not stored by default.** Only a SHA-256 hash, the length,
  the risk metadata and the generated warning signs are kept. Storing the raw
  text is an explicit, per-request opt-in a user must actively tick.
- **No child accounts and no personal profiles.** Users are not asked for a name,
  age, email or phone number to use the checker.
- **IP addresses are never stored raw.** They are pseudonymised with an
  HMAC-SHA-256 using the secret `IP_SALT`.
- **Data minimisation and retention:** the schema separates metadata from raw
  content, so raw text can be pruned independently without losing statistics.
- **Transparency:** the in-app privacy notice (route `/privacy.php`, available in
  both English and Hausa) explains plainly what is and is not collected.

> Note: this describes the technical behaviour of the code in this repository. A
> production rollout for children must additionally follow a child-data protection
> review (e.g. NDPR/NDPA compliance) before collecting any personal data.

---

## Security

- PDO with **real prepared statements** (`ATTR_EMULATE_PREPARES = false`) —
  no string-concatenated SQL.
- **CSRF tokens** on every state-changing form (`Csrf::assertValid()` → HTTP 419).
- **Password hashing** with bcrypt (`password_hash`), automatic re-hash on login.
- **Login lockout** after repeated failures; DB-backed **rate limiting** on the
  public analyzer and admin login.
- **Hardened HTTP headers:** `Content-Security-Policy`, `X-Frame-Options: DENY`,
  `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`.
- **Session hardening** (HttpOnly / SameSite), output escaping on every echo.
- **Admin audit log** for privileged actions.

Security is a process, not a badge. This project has been reviewed for common
web-application risks during development, but it has **not** undergone a formal
third-party penetration test.

---

## Testing

### Run the suite

```bash
php tests/run.php            # run everything
php tests/run.php Heuristics # run one group (substring match)
```

The suite is dependency-free. Database integration tests **skip automatically**
(not fail) when MySQL is unreachable.

> **Automated testing vs real-world user testing.** The 74 tests above are
> **automated software tests** run by developers against the code and a local
> database. **No real-world user testing, field trials, classroom pilots or
> feedback from children, teachers or partners has been carried out**, and no such
> results are claimed anywhere in this repository.

### What is covered

| Group | Focus | Tests |
|---|---|---|
| `HeuristicsTest` | Rule engine: urgency, threats, prize bait, credential theft, look-alike domains, TLDs, shorteners, caps, scoring | 21 |
| `AnalyzerTest` | Honest AI behaviour, 60/40 blend formula, labelling, thresholds, EN/HA output | 8 |
| `AiResponseMapperTest` | Strict validation of model JSON, clamping, JSON extraction | 11 |
| `SecurityTest` | IP pseudonymisation, tokens, escaping | 8 |
| `I18nTest` | EN/HA parity, fallback, placeholders | 9 |
| `CsrfTest` | Token lifecycle and validation | 5 |
| `DatabaseTest` | Live schema, seed, **privacy defaults**, signal source integrity | 9 |
| `RateLimiterTest` | Allow / block / per-key isolation | 3 |
| **Total** | | **74** |

### Actual result (real run)

```
TOTAL: 74 passed, 0 failed, 0 skipped  (29 ms)
All tests passed.
```

Full output: [`docs/TEST-REPORT.md`](docs/TEST-REPORT.md).

---

## Project structure

See [Architecture](#architecture) for the annotated tree, or browse the
repository folders: `public/`, `templates/`, `src/`, `config/`, `database/`,
`lang/`, `tests/`, `scripts/`.

Key documentation:

- [`docs/INSTALLATION.md`](docs/INSTALLATION.md) — detailed setup, incl. free hosting.
- [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) — design and data flow.
- [`docs/AI-CONFIGURATION.md`](docs/AI-CONFIGURATION.md) — genuine AI setup & honesty model.
- [`docs/TEST-REPORT.md`](docs/TEST-REPORT.md) — the actual test run output.
- [`docs/LIMITATIONS.md`](docs/LIMITATIONS.md) — known limitations.

---

## Limitations

We are deliberately candid about what this tool is and is not:

- **Rule-based checks are pattern matching, not AI.** They can be evaded and can
  produce false positives. They are labelled as such everywhere.
- **AI quality depends entirely on the configured model.** Results from an LLM are
  probabilistic and can be wrong. The app never presents AI output as fact.
- **No guarantee of accuracy.** Every result screen states plainly that a "low
  risk" score does **not** prove a message is safe, and a "high risk" score does
  not prove it is dangerous.
- **Two languages only** (English, Hausa). It does not yet cover Yoruba, Igbo or
  Nigerian Pidgin.
- **Text only** — no image/OCR or voice-note analysis yet.
- **No offline mode yet;** requires connectivity to the server.
- **Not a substitute for professional advice** or official channels (police, bank
  fraud desks, regulators).

---

## Roadmap

1. Offline-first PWA and low-bandwidth mode.
2. WhatsApp bot + SMS/USSD channel for feature phones.
3. Yoruba, Igbo and Nigerian Pidgin localisation.
4. Image/screenshot OCR analysis (forward a screenshot, get an explanation).
5. Teacher/school dashboard and classroom packs.
6. Community fact-check knowledge base with moderated submissions.

These are **planned**, not built.

---

## License

Released under the **MIT License** — see [`LICENSE`](LICENSE).

Copyright (c) 2026 AATech Integrated Solutions Ltd.

---

## About AATech

**AATech Integrated Solutions Ltd** — Nigeria
Email: [aatechsolutionltd@gmail.com](mailto:aatechsolutionltd@gmail.com)

This platform is an educational tool. It is not a substitute for professional
advice or official verification.
