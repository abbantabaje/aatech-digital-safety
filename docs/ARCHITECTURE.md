# Architecture

AATech Digital Safety and Literacy Platform is a small, dependency-free PHP
application with a clear separation between **presentation**, **analysis**, and
**persistence** layers. There is no framework and no build step.

---

## 1. Request lifecycle

```
Browser
  │
  ▼
public/*.php  ──▶ src/web_init.php ──▶ src/bootstrap.php
  │                 (session, headers,   (config, autoloader,
  │                  i18n, db, analyzer)  error handling)
  │
  ▼
Controller logic (in the public entry file)
  │        │
  │        ├──▶ src/Repository/*   (data access, prepared statements)
  │        └──▶ src/Analyzer.php   (analysis)
  │                 ├── src/Heuristics.php        (rules — NOT AI)
  │                 └── src/AI/*                  (genuine AI provider)
  │
  ▼
src/View.php ──▶ templates/*.php (+ templates/layout.php)
  │
  ▼
HTML response
```

---

## 2. Layers

### Presentation (`public/`, `templates/`, `lang/`)

- Entry points are thin: they resolve the request, run the relevant controller
  logic, and hand data to a view.
- `src/View.php` renders a template and wraps it in a layout, so every page keeps
  a consistent header/footer and navigation.
- `src/Icon.php` provides inline SVG icons (CSP-safe: no external icon fonts).
- All output is escaped through `Security::e()`.

### Analysis (`src/Analyzer.php`, `src/Heuristics.php`, `src/AI/`)

Two independent layers, merged transparently:

| Layer | Class | Nature | Availability |
|---|---|---|---|
| Rule-based | `Heuristics` | Deterministic pattern rules (`TEXT_RULES`, URL analysis) | Always |
| AI | `AI\*` providers | A genuine model API call | Only when configured |

The `Analyzer`:

1. Runs the rule engine and labels each finding `source = heuristic`.
2. Calls the AI provider (if any) and labels each finding `source = ai`.
3. Merges the scores: `0.6 * aiScore + 0.4 * heuristicScore` when AI is
   available; otherwise the heuristic score alone.
4. Derives a risk level (`low` / `medium` / `high`) at thresholds 28 / 60.

`AnalysisResult` carries both score sources (`heuristicScore`, `aiScore`) and the
full, source-labelled signal list.

### Persistence (`src/Repository/`, `src/Database.php`)

- `Database` is a PDO singleton. It uses **real** prepared statements
  (`PDO::ATTR_EMULATE_PREPARES => false`).
- Repositories: `AnalysisRepository`, `ResourceRepository`, `SettingRepository`,
  `AuditRepository`.
- `AnalysisRepository` enforces privacy: the raw message is stored **only** when
  the caller passes `store_raw` *and* the repository was constructed with raw
  storage enabled.

### Cross-cutting (`src/`)

`Security`, `Csrf`, `Session`, `Auth`, `RateLimiter`, `I18n`.

---

## 3. The AI provider abstraction

```
AiProviderInterface
├── NullProvider               (unconfigured — always reports unavailable)
├── OpenAICompatibleProvider   (OpenAI, Groq, DeepSeek, OpenRouter, …)
└── GeminiProvider             (Google Generative Language API)
```

- `ProviderFactory` reads `AI_*` config and returns the right provider, or
  `NullProvider` when no key is set.
- Providers share `Prompt` (system/user prompt + robust JSON extraction) and
  `AiResponseMapper` (strict validation of the model's JSON).
- The interface guarantees that **only a real, successful API response** results
  in `AiResult::available === true`. `NullProvider` always returns
  `available = false` with a human-readable reason. Nothing is simulated.

See [`AI-CONFIGURATION.md`](AI-CONFIGURATION.md) for the full honesty model.

---

## 4. Data model

Seven tables (`database/schema.sql`), all `utf8mb4`:

| Table | Purpose |
|---|---|
| `admin_users` | Administrator accounts (bcrypt hashes). |
| `analyses` | One row per check: reference, hashes, scores, AI metadata, optional raw content. |
| `analysis_signals` | Warning signs, each tagged `source ENUM('heuristic','ai')`. |
| `resources` | Bilingual lessons (EN/HA titles, summaries, bodies). |
| `settings` | Editable runtime settings (no secrets). |
| `rate_limits` | Fixed-window counters for abuse protection. |
| `audit_log` | Record of privileged admin actions. |

The `source` column on `analysis_signals` is the structural guarantee that
rule-based and AI findings are never conflated.

---

## 5. Internationalisation

- `src/I18n.php` loads `lang/en.php` and `lang/ha.php` (flat key → string maps).
- Missing keys fall back to English, then to the key name (never fatal).
- The active locale is resolved from `?lang=`, then the session, then a default,
  and persisted in the session.
- Both language files currently hold the same number of keys (enforced by a test).

---

## 6. Security model

- CSRF tokens on all state-changing forms.
- Prepared statements everywhere; no string-built SQL.
- bcrypt password hashing with re-hash on login; login lockout.
- DB-backed rate limiting on the analyzer and the admin login.
- Hardened response headers and a strict `Content-Security-Policy` (`script-src
  'self'`, no inline scripts).
- Session cookie hardening (HttpOnly, SameSite).
- IP pseudonymisation (HMAC-SHA-256 with a secret salt).

---

## 7. Design principles

1. **Honesty over polish** — never present rules as AI; never fabricate output.
2. **Privacy by default** — store the least that is useful.
3. **No dependencies** — runs anywhere PHP and MySQL run; easy to audit.
4. **Child-first language** — plain words, short sentences, two languages.
5. **Transparency** — every score, every signal, and every limitation is
   explainable to a non-technical reader.
