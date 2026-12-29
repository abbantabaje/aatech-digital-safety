# Deploying to free PHP hosting — step-by-step

This guide deploys the platform to a **free** PHP + MySQL host so it has a public
URL for demonstration. No paid services are required.

---

## 1. Which free host to use?

| Host | PHP | MySQL | Free subdomain | SSH/CLI | Card required | Notes |
|---|---|---|---|---|---|---|
| **InfinityFree** | 8.2 | ✅ | ✅ | ❌ | ❌ | **Recommended.** Real PHP+MySQL, no ads, generous. |
| 000webhost | 8.x | ✅ | ✅ | ❌ | ❌ | Simple; smaller limits, occasional downtime. |
| AwardSpace | 8.x | ✅ | ✅ | ❌ | ❌ | Free tier; features limited on free plan. |
| Railway / Fly.io | 8.x | ✅ | ✅ | ✅ (CLI) | often ✅ | Nicer DX but usually needs a card. |

**Recommendation for a UNICEF demo with zero cost and no card:** **InfinityFree**.

> Note: InfinityFree (and most free hosts) do **not** provide a terminal, so the
> CLI installer cannot run there. That is fine — you import the SQL manually
> (step 5) and create the admin user with a ready-made SQL statement (step 6).

---

## 2. Create the account and site (InfinityFree)

1. Sign up at <https://infinityfree.com> and verify your email.
2. **Create Account** → choose a free subdomain, e.g.
   `aatech-digital-safety.infinityfreeapp.com` (or attach your own domain).
3. Note down, from the **Control Panel → MySQL Databases** page:
   - **Database host** (e.g. `sqlXXX.infinityfree.com`)
   - **Database name** (e.g. `if0_12345678_aatech`)
   - **Database user** (e.g. `if0_12345678`)
   - **Database password**
4. Note the **FTP host, username and password** from **Control Panel → FTP**.

You will also want the **Online File Manager** (Control Panel → File Manager).

---

## 3. Upload the application

**Option A — FTP client (FileZilla etc.)**

Upload the repository to the web root. On InfinityFree the web root is a folder
named `htdocs/`.

Because the app expects its document root to be the `public/` folder, do this:

1. Upload the **whole project** into `htdocs/` (so `htdocs/src`, `htdocs/public`,
   `htdocs/config`, … exist).
2. Make `htdocs/public` the effective site root by adding this `htdocs/.htaccess`:

   ```apache
   RewriteEngine On
   RewriteCond %{REQUEST_URI} !^/public/
   RewriteRule ^(.*)$ /public/$1 [L]
   ```

   (If the host blocks `RewriteRule` to a subfolder, instead upload the
   **contents of `public/`** directly into `htdocs/` and move the other folders
   — `src`, `templates`, `config`, `lang`, `database`, `storage`, `vendor` — one
   level **above** `htdocs/`, then edit the `require __DIR__ . '/../src/...'`
   lines in the `public/*.php` files to point to the new location.)

**Option B — Online File Manager**

Zip the project locally, upload the zip via the File Manager, and **Extract** it
into `htdocs/`.

> Do **not** upload your local `.env`. Create it on the server in step 4.

---

## 4. Configure: run the setup wizard (recommended — no CLI, no SQL)

Free hosts have no terminal, so the project ships a **browser setup wizard**.
After uploading, open:

```
https://YOUR-SITE/install.php
```

Fill in the database details from step 2 (host, name, user, password) plus your
admin username/password, and submit. The wizard then:

- writes the `.env` file for you,
- creates all seven tables,
- loads the six bilingual lessons,
- creates your administrator account.

Leave the AI section unticked to run in honest rule-based mode.

> **After the wizard succeeds, delete `public/install.php` from the server.** It
> disables itself once installed, but deleting it is the safe final step.

Then skip to [step 7](#7-verify-the-deployment).

### If you prefer to configure manually

Create a file named `.env` in `htdocs/` (next to `composer.json`):

```env
APP_NAME="AATech Digital Safety and Literacy Platform"
APP_ENV=production
APP_DEBUG=false
APP_URL="https://aatech-digital-safety.infinityfreeapp.com"
APP_TIMEZONE="Africa/Lagos"

APP_KEY=PASTE_A_RANDOM_32_HEX_STRING
IP_SALT=PASTE_A_DIFFERENT_RANDOM_32_HEX_STRING

DB_HOST=sqlXXX.infinityfree.com
DB_PORT=3306
DB_NAME=if0_12345678_aatech
DB_USER=if0_12345678
DB_PASS=YOUR_DATABASE_PASSWORD
DB_CHARSET=utf8mb4

AI_ENABLED=false
AI_PROVIDER=openai
AI_API_KEY=
AI_MODEL=gpt-4o-mini
AI_BASE_URL=https://api.openai.com/v1

SESSION_NAME=aat_ds_sid
SESSION_LIFETIME=7200
RATE_LIMIT_WINDOW=600
RATE_LIMIT_MAX=20
MAX_MESSAGE_LENGTH=6000

ADMIN_USERNAME=admin
ADMIN_PASSWORD=ChangeMe_StrongPassword123
ADMIN_EMAIL=aatechsolutionltd@gmail.com
```

Generate the two secrets with any offline tool, e.g.:

```bash
php -r "echo bin2hex(random_bytes(16)), PHP_EOL;"   # run twice
```

(If AI is left `AI_ENABLED=false`, the app runs in honest rule-based mode and
says so on every result — perfectly fine for a demo.)

---

## 5. Import the database

Open **Control Panel → phpMyAdmin**, select your database, then **Import**:

1. `database/schema.sql` → Go
2. `database/seed.sql` → Go

This creates all seven tables and the six bilingual lessons.

---

## 6. Create the administrator account

phpMyAdmin → your database → **SQL** tab → run this (replace the hash by
generating one — see below):

```sql
INSERT INTO admin_users (username, password_hash, email, is_active, created_at)
VALUES (
  'admin',
  '$2y$10$REPLACE_WITH_A_REAL_BCRYPT_HASH',
  'aatechsolutionltd@gmail.com',
  1,
  UTC_TIMESTAMP()
)
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);
```

Generate the bcrypt hash **locally** (free hosts have no terminal):

```bash
php -r "echo password_hash('ChangeMe_StrongPassword123', PASSWORD_DEFAULT), PHP_EOL;"
```

Paste the printed `$2y$…` value into the SQL above, then run it. The username and
password must match `ADMIN_USERNAME` / `ADMIN_PASSWORD` in `.env`.

---

## 7. Verify the deployment

Visit:

- Public site — `https://aatech-digital-safety.infinityfreeapp.com/`
- Analyzer — `/analyze.php`
- Lessons — `/resources.php`
- Admin — `/admin/login.php` (sign in with your admin credentials)
- API — `POST /api/analyze.php`

Quick API check from your machine:

```bash
curl -s -X POST https://aatech-digital-safety.infinityfreeapp.com/api/analyze.php \
  -H 'Content-Type: application/json' \
  -d '{"message":"URGENT! Your account will be blocked. Send your OTP now.","language":"en"}'
```

You should get JSON with `"ok": true` and a risk assessment.

---

## 8. Common free-host issues

| Symptom | Fix |
|---|---|
| `Database connection failed` | `DB_HOST` on free hosts is **not** `localhost`; use the host from the control panel (e.g. `sqlXXX.infinityfree.com`). |
| Blank page | Set `APP_DEBUG=true` temporarily; check `storage/logs/php-error.log`. |
| "Security check" / JS challenge on InfinityFree | Normal anti-bot page on some free hosts; it may need a browser (not curl). |
| CSS missing | The effective document root is wrong — re-check step 3. |
| AI never enabled | Expected on free hosts that block outbound `curl`. The app will state rule-based-only mode. |
| 419 on forms | Session/cookie issue — ensure the site is served over the correct URL in `APP_URL`. |

---

## 9. Alternative: a container host (Railway / Fly.io)

If you can use a card, `Railway` and `Fly.io` give a cleaner, more reliable demo
with a terminal (so `php scripts/install.php` works). The steps are the same as
above except that you also:

- provide a PHP 8.1+ runtime with `pdo_mysql` and `curl`,
- set the document root to `public/`,
- set the `DB_*` env vars from the managed MySQL service,
- run `php scripts/install.php` once to create the schema, seed and admin user.
