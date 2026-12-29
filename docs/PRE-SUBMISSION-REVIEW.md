# Pre-submission review — AATech Digital Safety and Literacy Platform

**Prepared for:** UNICEF Venture Fund submission
**Date:** 2026-12-30
**Repository:** https://github.com/abbantabaje/aatech-digital-safety (public, MIT)
**Documentation landing page:** https://abbantabaje.github.io/aatech-digital-safety/

This report reflects the actual, measured state of the project. It deliberately
separates **what works today**, **what needs configuration**, and **what is not
finished**. Nothing here is estimated or exaggerated.

> **Honesty notice.** This review was carried out against the real codebase and a
> live local instance (PHP 8.5 + MariaDB 10.11). No user-testing results,
> partnerships, statistics or AI capabilities have been invented.

---

## 1. What works today (verified)

### Application behaviour (measured on a live instance, 2026-12-30)

| Check | Result |
| --- | --- |
| `GET /` (home) | HTTP 200 |
| `GET /analyze.php` (analyzer UI) | HTTP 200 |
| `GET /resources.php` | HTTP 200 |
| `GET /privacy.php` | HTTP 200 |
| `GET /admin/login.php` | HTTP 200 |
| `GET /lang.php?lang=ha` (language switch) | HTTP 302 (sets Hausa session) |
| `POST /api/analyze.php` — English scam sample | `ok:true`, `risk_level:high`, `risk_score:78`, `category:phishing`, `is_scam:true`, 5 labelled signals |
| `POST /api/analyze.php` — Hausa sample | `ok:true`, Hausa labels/explanations returned (i18n confirmed) |
| AI status in response | `ai.available:false` with an honest message (no AI key configured) |
| Admin login (correct credentials) | 302 → dashboard; authenticated pages 200 |
| `/admin/` without session | 302 → login page |
| State-changing POST without CSRF token | HTTP 419 |
| Security headers | Content-Security-Policy, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy all present |
| Screenshots referenced by the docs | all 18 HTTP 200 on GitHub Pages |
| `LICENSE` | MIT, "Copyright (c) 2026 AATech Integrated Solutions Ltd" |

### Automated tests

`composer test` → **74 passed, 0 failed, 0 skipped (29 ms)** against live MariaDB
10.11.14. This number is real and reproducible.

### Architecture / code

- PHP 8.5, no framework, no Composer runtime dependency (autoloader is bundled).
- MariaDB via PDO with **real prepared statements**
  (`PDO::ATTR_EMULATE_PREPARES => false`).
- Two-layer analysis, honestly labelled in every API response:
  - **Rule-based heuristics** — deterministic, `source:heuristic`, *not* AI.
  - **Genuine AI provider** — `.env`-configured (`source:ai`), only used when a key
    is present. When absent, the app never fabricates an AI result.
- Providers implemented: OpenAI-compatible (OpenAI / Groq / DeepSeek / OpenRouter)
  and Gemini. `NullProvider` is used when unconfigured.
- Bilingual UI (English + Hausa) across the app and the analyzer output.
- MIT licensed, dependency-light, contains no third-party runtime.

---

## 2. What needs configuration (works once set, not a code change)

| Item | What is required | Effect when set |
| --- | --- | --- |
| Database | `DB_HOST/DB_NAME/DB_USER/DB_PASS` in `.env` (or via the setup wizard) | App connects and stores submissions |
| Site URL | `APP_URL` | Correct absolute links |
| Admin account | `ADMIN_USERNAME` / `ADMIN_PASSWORD` (min 10 chars) | Admin dashboard access |
| **Genuine AI** | `AI_ENABLED=true` + `AI_API_KEY` (+ provider/model) | Activates real AI analysis layer; risk score becomes `0.6*ai + 0.4*heuristic` |

The repository currently ships **without an AI key**, so the published app runs
the **rule-based layer only** and says so in the UI and API. This is by design,
not a bug.

---

## 3. What is not finished

1. **No live production deployment of the actual PHP/MySQL application yet.**
   - GitHub Pages (the current public URL) serves **rendered documentation only**.
     It is *not* the running application and is not presented as such.
   - A browser-based, self-disabling setup wizard (`public/install.php`) and a
     step-by-step guide (`docs/DEPLOY-FREE-HOSTING.md`) are now in the repo so the
     app can be deployed on CLI-less free hosts.
   - Automated deployment to the user's InfinityFree account was **not possible**:
     the control panel login is protected by a **Cloudflare Turnstile CAPTCHA**
     (and InfinityFree's MySQL is not reachable remotely). The panel needs to be
     driven by the account owner, or FTP credentials supplied to upload the files.
2. **Genuine AI has not been demonstrated end-to-end** on a live deployment,
   because no AI API key has been provided. The code path exists and is tested
   with mocks; a real key is required to show a live AI response.
3. **No real-world user testing** (with children or teachers) has been conducted.
   Only automated tests and my own end-to-end API checks exist. Any claim of user
   testing or feedback would be fabricated, so none is made.
4. **No partnerships, pilot deployments or outcome statistics** are claimed.

---

## 4. Corrections made during this review

- Reworded README feature rows so the **AI** row no longer implies AI is active in
  the published demo, and clarified that scam/phishing detection is rule-based and
  always on.
- Added a **deployment & honesty notice** to the README stating GitHub Pages is
  documentation only.
- Fixed the privacy link (was `docs/`, now the in-app `/privacy.php`).
- Added an explicit **"automated testing vs real-world user testing"** note.
- Corrected the documented test wall-time to the measured value (29 ms).
- Replaced estimated end-to-end numbers in `docs/TEST-REPORT.md` with actual
  measured values.
- Removed a **duplicate GitHub Pages workflow** (`static.yml`) that raced with the
  Jekyll workflow on the same concurrency group, causing non-deterministic pages.
- Added the **browser setup wizard** for hosts without a terminal.

---

## 5. Security note (action required by the account owner)

The GitHub token and the InfinityFree password were shared in plain text in chat.
Both should be **rotated/revoked** now that they have been used:
- GitHub → Settings → Developer settings → Personal access tokens → revoke.
- InfinityFree → change the account password.

---

## 6. Bottom line for the submission

- **Credible and genuine:** the code, the tests, the bilingual analyzer, the admin
  area, the security controls, the MIT licence and the honest documentation are all
  real and verifiable.
- **To be complete before/at submission:** (a) deploy the PHP/MySQL app to a real
  host and publish a live app URL, and (b) optionally configure one AI key to
  demonstrate the genuine AI layer. Both are configuration, not new development.
