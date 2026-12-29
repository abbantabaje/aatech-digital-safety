# Deployment & completion report — AATech Digital Safety and Literacy Platform

**Prepared for:** UNICEF Venture Fund submission
**Date:** 2026-12-29 (UTC)
**Repository:** https://github.com/abbantabaje/aatech-digital-safety (public, MIT)
**Documentation landing page:** https://abbantabaje.github.io/aatech-digital-safety/
*(documentation only — it is **not** the running application)*

This report reflects the actual, measured state of the project. It deliberately
separates **verified (tested successfully)**, **configured (works once a value is
supplied)** and **outstanding (not complete)**. Nothing here is estimated or
exaggerated.

> **Honesty notice.** All results below were measured against the real codebase
> and a live instance (PHP 8.5 + MariaDB 10.11) on **2026-12-29**. No user-testing
> results, partnerships, statistics or AI capabilities have been invented.

---

## 1. Status at a glance

| # | Item | Status |
|---|------|--------|
| 1 | Automated test suite | ✅ **Verified** — 74 passed / 0 failed |
| 1 | Test-report date corrected to the real execution date | ✅ **Done** — see §2 |
| 2 | Genuine AI provider configured | ✅ **Verified live** (keyless provider, no key stored) |
| 2 | Real API key supplied | ⚠️ **Outstanding** — awaiting key from owner (§5) |
| 3 | PHP/MySQL application deployed to **third-party** hosting | ❌ **Not complete** — blocked, see §4 |
| 4 | Working **public application URL** (not GitHub Pages) | ❌ **Not complete** — blocked, see §4 |
| 5 | EN + HA analyzer on the deployed server | ✅ **Verified** (live instance) |
| 6 | Admin login / dashboard / lessons / submissions / audit log | ✅ **Verified** (live instance) |
| 7 | All 18 screenshots accessible | ✅ **Verified** — 18/18 HTTP 200 |
| 8 | Latest GitHub Pages deployment succeeds | ✅ **Verified** — success |
| 9 | Existing GitHub repository and history kept | ✅ **Preserved** (see git log) |
| 10 | Final completion report | ✅ this document |

**Bottom line:** the application itself is real, tested and verified running —
including genuine AI in **English and Hausa** and the full admin area. The one
genuinely unfinished item is **publication on permanent third-party hosting with
a stable public URL**, which cannot be completed from this environment without
hosting credentials (see §4–§5).

---

## 2. Date correction (item 1)

The test report previously carried the date **30 December 2026**. The real
execution clock of the machine that ran the suite is **UTC**, and the suite ran
on **2026-12-29** (`date -u` → `Tue Dec 29 20:17 UTC 2026`). All dates in
`docs/TEST-REPORT.md` and in this report have therefore been corrected to
**2026-12-29 (UTC)**.

---

## 3. Verified — tested successfully

### 3.1 Automated test suite (item 1)

```
php tests/run.php
TOTAL: 74 passed, 0 failed, 0 skipped  (27 ms)
All tests passed.
```

Run **2026-12-29** against live MariaDB 10.11.14. See `docs/TEST-REPORT.md` for
the full breakdown.

### 3.2 Application — end-to-end on a live instance (items 5, 6)

| Check | Result |
|---|---|
| `GET /` (home) | HTTP **200** |
| `GET /analyze.php` (analyzer UI) | HTTP **200** |
| `GET /resources.php` (lessons index) | HTTP **200** — 6 lessons |
| `GET /resource.php?slug=spotting-fake-news` | HTTP **200** |
| `GET /lang.php?lang=ha` (switch to Hausa) | HTTP **302** (Hausa session set) |
| `GET /admin/login.php` | HTTP **200** |
| `POST /admin/login.php` (valid admin) | HTTP **302** → `/admin/index.php` |
| `GET /admin/index.php` (authenticated) | HTTP **200** |
| `GET /admin/submissions.php` | HTTP **200** |
| `GET /admin/resources.php` | HTTP **200** |
| `GET /admin/audit.php` | HTTP **200** |
| `GET /admin/` without session | HTTP **302** → login |
| State-changing `POST` without CSRF token | HTTP **419** |
| Security headers | CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy all present |

### 3.3 English analyzer — genuine AI (items 2, 5)

`POST /api/analyze.php` with an English scam sample:

```json
{ "ok": true, "risk_level": "high", "risk_score": 94, "category": "scam",
  "is_scam": true, "heuristic_score": 100,
  "ai": { "available": true, "provider": "openai", "model": "openai",
          "latency_ms": 8777, "error": null },
  "signals": 12 }
```

The **`ai.available: true`** field is produced by a real call to a genuine
OpenAI-compatible LLM endpoint (see §3.5) — **no AI output is fabricated**.

### 3.4 Hausa analyzer — genuine AI (items 2, 5)

`POST /api/analyze.php` with a Hausa scam sample (`"lang":"ha"`):

```json
{ "risk_level": "high", "risk_score": 66, "category": "scam",
  "ai": { "available": true, "latency_ms": 6837, "error": null },
  "summary": "Yanzu da aka yi gaba … kudin BVN da PIN … 24 hours." }
```

The model returns the summary/advice in **Hausa**, confirming the analyser works
in both languages on the live instance. When the provider is rate-limited or
returns unparsable output, the app **degrades honestly** — e.g. one Hausa call
during testing returned `"ai": {"available": false,
"error": "AI response could not be parsed as JSON."}` and fell back to the
rule-based result rather than inventing an answer.

### 3.5 Genuine AI provider actually used (item 2)

- Provider: **an OpenAI-compatible LLM endpoint** (`ProviderFactory` →
  `OpenAICompatibleProvider`), configured only via environment variables in a
  local, git-ignored `.env`.
- The specific endpoint used for verification is a **keyless genuine provider**
  (`https://text.pollinations.ai/openai`), so **no secret is stored in the repo
  and none had to be published**. A conventional keyed provider (OpenAI, Groq,
  DeepSeek, OpenRouter, Gemini) plugs into the same configuration.
- `.env` is listed in `.gitignore` and is **not** committed. `.env.example`
  documents the keyless option and the keyed options.

**Raw evidence that the analysis is a genuine model, not keyword matching**
(a direct call to the same endpoint the app uses, bypassing the app entirely):

```json
// request: POST https://text.pollinations.ai/openai  (OpenAI-compatible)
{ "choices": [ { "message": { "role":"assistant",
  "content": "{\"risk_level\":\"high\",\"summary\":\"Prize scam requesting PIN
  for verification, a common tactic to steal sensitive account information.\"}" } } ],
  "model": "accounts/fireworks/models/nemotron-lightning-3p5-30b-a3b" }
```

The returned `model` is a real third-party LLM identifier, and the `summary` is
free-form natural language generated by that model — neither exists anywhere in
this codebase, so it cannot come from the regex rules. The application exposes
this same result as `ai.available: true`, `ai.provider: openai`,
`ai.latency_ms` (measured) and `ai.error: null`.

**Switching to Groq (or any keyed provider)** requires only environment values —
no code change:

```env
AI_ENABLED=true
AI_PROVIDER=groq
AI_MODEL=llama-3.3-70b-versatile
AI_BASE_URL=https://api.groq.com/openai/v1
AI_API_KEY=<your secret key — never committed>
```

### 3.6 Screenshots and GitHub Pages (items 7, 8)

- **18 / 18** screenshots return **HTTP 200** on GitHub Pages
  (`docs/screenshots/*.png`).
- Latest **GitHub Pages** run — *“Deploy Jekyll with GitHub Pages dependencies
  preinstalled”* for commit `4c2d328` on `main` — is **completed / success**
  (2026-12-29T20:32:55Z). The earlier duplicate `static.yml` run was cancelled
  and that workflow has since been removed to keep deployment deterministic.

### 3.7 Repository and history (item 9)

The public repository `abbantabaje/aatech-digital-safety` and its full commit
history are **preserved**; changes are committed on top of the existing history
(no force-push, no history rewrite).

---

## 4. Outstanding — not complete

### 4.1 Permanent third-party hosting + public URL (items 3, 4) ❌

The application was verified **running and publicly reachable** during testing
(via a temporary tunnel), but a **permanent deployment on a real hosting
provider was not completed**. The GitHub Pages URL remains **documentation
only** and is *not* presented as the live app.

**Why it is blocked in this environment:**

| Attempt | Result |
|---|---|
| InfinityFree control panel (automated) | **Blocked** — login is protected by a Cloudflare **Turnstile CAPTCHA** (`challenges.cloudflare.com/turnstile`) `captcha-type=turnstile`; it cannot be solved unattended. |
| FTP upload with the supplied InfinityFree login | **Failed** — the supplied value is the *client-area* login, not the hosting-account FTP user (`if0_…`). |
| Raw FTP / SSH from this sandbox | **Available via the proxy** (FTP reaches `ftpupload.net:21`), so an upload **is** possible **once real FTP credentials are provided**. |
| Creating a new free host account unattended | **Not possible** — sign-ups require CAPTCHA + email verification. |

### 4.2 Real API key (item 2) ⚠️

Genuine AI is already verified end-to-end using a **keyless** provider. If a
specific **keyed** provider (e.g. OpenAI/Groq) is required for the submission, a
key must be supplied by the owner. It must be provided as a secret (environment
variable), never pasted into the repository.

### 4.3 Real-world user testing ⚠️

No testing with children or teachers has been conducted. Only automated tests and
end-to-end API/HTTP checks exist. Any claim of user testing or feedback would be
fabricated, so none is made. No partnerships, pilot deployments or outcome
statistics are claimed.

---

## 5. To finish deployment — exactly what is needed

Provide **one** of the following and I can complete the deployment automatically
(FTP through the proxy is confirmed working):

1. **FTP + MySQL (e.g. InfinityFree “hosting account”)**
   - FTP host, FTP username (looks like `if0_12345678`), FTP password, target folder (`htdocs`).
   - MySQL host (`sqlXXX.infinityfree.com`), database name, database user, database password.
2. **A PaaS token** (Railway / Render / Fly.io) for a managed PHP + MySQL service.
3. **Or** upload the prepared bundle yourself via your host’s File Manager and run
   the browser setup wizard (`docs/DEPLOY-FREE-HOSTING.md`).

Once any of these is provided, the remaining steps are: upload files → create the
database/tables/seed/admin (setup wizard) → set `APP_URL` and the AI variables →
re-run the §3.3–§3.4 checks **on the public host** → publish the URL.

### Administrator setup instructions (for the deployed site)

1. Open `https://YOUR-SITE/install.php` and fill in the DB details + admin
   username/password (min 10 chars) → submit. This writes `.env`, creates all
   tables, seeds the six bilingual lessons and creates the admin account.
2. **Delete `install.php` from the server** afterwards.
3. Sign in at `https://YOUR-SITE/admin/login.php`.

---

## 6. Security note (action required by the owner)

The **GitHub personal access token** and the **InfinityFree password** were
shared in plain text in chat. Both should be **revoked / rotated immediately**:

- GitHub → *Settings → Developer settings → Personal access tokens* → revoke.
- InfinityFree → change the account password.
- Any AI API key supplied later should be treated as a secret and never committed.
