# Test report

**Project:** AATech Digital Safety and Literacy Platform
**Test type:** automated unit + integration tests (real execution, real database)
**Result:** **74 passed, 0 failed, 0 skipped**

---

## 1. How to reproduce

```bash
php tests/run.php            # run everything
php tests/run.php Heuristics # run one group (substring match)
```

The suite has **no external dependencies** (no PHPUnit, no Composer). It uses a
tiny custom runner in `tests/run.php` with assertion helpers. Database tests
**skip automatically** (instead of failing) if MySQL is unreachable.

---

## 2. Environment used for this run

| Item | Value |
|---|---|
| Date | 2026-12-29 (UTC) |
| PHP | 8.5.15-dev (cli) |
| Database | MariaDB 10.11.14 (Ubuntu 24.04) |
| OS | Linux |
| AI provider | Rule-based by default; genuine AI verified separately (§5) |
| Runner | `php tests/run.php` |

---

## 3. Coverage summary

| Group | What it verifies | Tests |
|---|---|---|
| `HeuristicsTest` | Rule engine: urgency, account threats, prize bait, credential theft, authority impersonation, forward requests, secrecy, caps, exclamation spam, suspicious TLDs, URL shorteners, IP-literal hosts, at-sign URL obfuscation, brand look-alikes, insecure links, de-duplication, score clamping | 21 |
| `AnalyzerTest` | Honest AI behaviour, the 60/40 blend formula, per-signal labelling, risk thresholds, EN/HA output | 8 |
| `AiResponseMapperTest` | Strict validation of model JSON, value clamping, JSON extraction from fenced / prose responses | 11 |
| `SecurityTest` | IP pseudonymisation, token entropy, HTML escaping, reference format | 8 |
| `I18nTest` | EN/HA locale handling, fallback, placeholders, key parity | 9 |
| `CsrfTest` | Token lifecycle and validation | 5 |
| `DatabaseTest` | Live schema, seed data, **privacy defaults**, signal-source integrity, stats | 9 |
| `RateLimiterTest` | Allow up to limit, block beyond, per-key isolation | 3 |
| **Total** | | **74** |

---

## 4. Raw output (actual run)

```
AATech Digital Safety and Literacy Platform - test suite
============================================================

AiResponseMapperTest
  [PASS] a valid model payload maps onto an AiResult
  [PASS] an invalid risk level becomes "unknown"
  [PASS] risk scores are clamped to 0-100
  [PASS] an unknown category becomes "other"
  [PASS] invalid severities are downgraded to low
  [PASS] long summary text is capped defensively
  [PASS] extracts JSON from a plain object
  [PASS] extracts JSON wrapped in markdown fences
  [PASS] extracts JSON surrounded by prose
  [PASS] returns null for non-JSON output
  [PASS] the system prompt pins the language and asks only for JSON
  11 passed, 0 failed, 0 skipped

AnalyzerTest
  [PASS] with no AI configured, score equals the rule-based score
  [PASS] unconfigured AI exposes a clear, honest message
  [PASS] every signal is explicitly labelled heuristic or ai
  [PASS] with AI configured, score is a 60/40 blend of AI and rules
  [PASS] AI category, scam flag and signals are surfaced
  [PASS] risk level thresholds are consistent
  [PASS] summary and advice are always populated in English
  [PASS] output is available in Hausa when requested
  8 passed, 0 failed, 0 skipped

CsrfTest
  [PASS] a token is generated and reused within the session
  [PASS] the hidden field embeds the current token
  [PASS] a matching token validates
  [PASS] a wrong or empty token is rejected
  [PASS] validation fails when no session token exists
  5 passed, 0 failed, 0 skipped

DatabaseTest
  [PASS] all schema tables exist
  [PASS] seed loaded six bilingual resources
  [PASS] an administrator account exists
  [PASS] the stored admin password is a bcrypt hash (never plaintext)
  [PASS] saving an analysis does NOT store the raw message by default (privacy)
  [PASS] saved signals preserve the heuristic vs ai distinction
  [PASS] dashboard statistics reflect stored analyses
  [PASS] the raw message is stored ONLY when explicitly opted in
  [PASS] raw storage stays disabled for the repo unless the caller opts in
  9 passed, 0 failed, 0 skipped

HeuristicsTest
  [PASS] detects urgency language
  [PASS] detects account threat
  [PASS] detects prize / lottery bait
  [PASS] detects credential request (credential theft)
  [PASS] detects authority impersonation
  [PASS] detects forward / chain request
  [PASS] detects secrecy pressure
  [PASS] detects excessive capitalisation
  [PASS] detects exclamation spam
  [PASS] detects suspicious TLD in URL
  [PASS] detects URL shortener
  [PASS] detects IP-literal host
  [PASS] detects user-info obfuscation (at-sign URL)
  [PASS] detects brand look-alike domain
  [PASS] accepts the genuine official domain
  [PASS] detects insecure http link
  [PASS] deduplicates repeated signal codes
  [PASS] a benign message produces no high-severity signals
  [PASS] score is capped at 100
  [PASS] score of empty signal list is zero
  [PASS] extracts http and www URLs
  21 passed, 0 failed, 0 skipped

I18nTest
  [PASS] supported locales are English and Hausa
  [PASS] locale normalisation accepts Hausa
  [PASS] unknown or empty locale falls back to English
  [PASS] English strings are returned for the English locale
  [PASS] Hausa strings are returned for the Hausa locale
  [PASS] placeholder replacement works
  [PASS] a missing key falls back to the key name (never crashes)
  [PASS] English and Hausa files expose the same number of keys (parity)
  [PASS] Hausa is a left-to-right Latin-script language
  9 passed, 0 failed, 0 skipped

RateLimiterTest
  [PASS] allows requests up to the limit
  [PASS] blocks requests beyond the limit
  [PASS] separate keys are limited independently
  3 passed, 0 failed, 0 skipped

SecurityTest
  [PASS] IP hashing is deterministic for the same salt and IP
  [PASS] IP hashing differs with a different salt (pseudonymisation)
  [PASS] the raw IP never appears in the stored value
  [PASS] public reference matches the documented format
  [PASS] public references are unique enough
  [PASS] HTML escaping neutralises script tags
  [PASS] random tokens have the expected entropy size
  [PASS] invalid client IP falls back to a safe default
  8 passed, 0 failed, 0 skipped

============================================================
TOTAL: 74 passed, 0 failed, 0 skipped  (29 ms)

All tests passed.
```

---

## 5. Manual end-to-end verification

In addition to the automated suite, the following live HTTP checks were run
against the application (PHP built-in server + MariaDB) on **2026-12-29 (UTC)**:

| Check | Result |
|---|---|
| `GET /` (English) | 200 OK |
| `GET /lang.php?lang=ha` (Hausa switch) then `GET /` | 302 switch; UI rendered in Hausa |
| `POST /api/analyze.php` — English scam sample (BVN suspended / send OTP) | 200 OK, `ok: true`, risk `high`, score **82**, category `scam`, `is_scam: true` |
| ↳ same request, AI field | **`ai.available: true`**, provider `openai`, latency **7476 ms**, AI-sourced signals present (`urgency_pressure`, `request_for_sensitive_data`, `impersonation`) |
| `POST /api/analyze.php` — Hausa scam sample | 200 OK, risk `medium`, score **57**, `ai.available: true`, latency **9918 ms**, Hausa AI labels returned |
| `POST /api/analyze.php` when the AI provider returns an error | degrades gracefully — `ai.available: false` with the provider's real error message; the rule-based result is still returned (nothing is fabricated) |
| Security headers | `Content-Security-Policy`, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy` all present |
| Admin login (`POST /admin/login.php` with CSRF) | 302 redirect to `/admin/index.php` |
| Authenticated admin pages: `/admin/index.php`, `/admin/submissions.php`, `/admin/resources.php`, `/admin/audit.php` | all 200 OK after authentication |
| Admin guard: `/admin/` with no session | 302 redirect to `/admin/login.php` |
| CSRF: `POST /admin/login.php` without a token | rejected with HTTP 419 |
| Lessons: `/resources.php` and `/resource.php?slug=spotting-fake-news` | 200 OK; **6** lessons in the database |
| Stored data after the run | 14 analyses, 2 audit rows |
| Screenshots (documentation) | all **18** resolve with HTTP 200 on GitHub Pages |

> The risk scores quoted above are the actual output of these runs (the message
> text and the active rules determine the value); they are not estimates.


---

## 6. Notes & limitations of this report

- The automated suite runs in **rule-based mode** (the 74 tests never call an
  external API); the AI code path is additionally covered by a deterministic stub
  provider (`AnalyzerTest`).
- Genuine AI was **separately verified on a live instance** using a real
  OpenAI-compatible provider (see §5). That provider is free and keyless
  (Pollinations, `https://text.pollinations.ai/openai`), so **no paid API key is
  stored in the repository**. A production deployment can switch to
  OpenAI/Groq/Gemini with its own key through `.env`.
- No **user testing**, field trials, or load/performance benchmarks were performed.
  No such results are claimed anywhere in this project.
- A formal third-party security penetration test has **not** been carried out.
