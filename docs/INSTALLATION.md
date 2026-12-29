# Installation guide

AATech Digital Safety and Literacy Platform — setup for local development and for
free PHP hosting.

---

## 1. Requirements

| Component | Minimum |
|---|---|
| PHP | 8.1 (tested on 8.5) |
| PHP extensions | `pdo_mysql`, `curl`, `json`, `mbstring`, `openssl` |
| Database | MySQL 8.0+ or MariaDB 10.4+ |
| Web server | Apache, Nginx, or PHP's built-in server |

Check your PHP extensions:

```bash
php -m | grep -E 'pdo_mysql|curl|mbstring|openssl'
```

---

## 2. Obtain the code

```bash
git clone https://github.com/abbantabaje/aatech-digital-safety.git
cd aatech-digital-safety
```

(If you downloaded a ZIP instead, unzip it and `cd` into the folder.)

---

## 3. Create the database

Using the MySQL client:

```sql
CREATE DATABASE aatech_safety
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE USER 'aatech'@'localhost' IDENTIFIED BY 'a-strong-password';
GRANT ALL PRIVILEGES ON aatech_safety.* TO 'aatech'@'localhost';
FLUSH PRIVILEGES;
```

> On restricted shared hosts you may only have a pre-created database and user.
> Note their exact names — you will enter them in `.env`.

---

## 4. Configure the environment

```bash
cp .env.example .env
```

Edit `.env`. At minimum set:

```env
APP_ENV=production
APP_URL="https://your-domain.example"

APP_KEY=<random 32 hex chars>
IP_SALT=<random 32 hex chars>

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=aatech_safety
DB_USER=aatech
DB_PASS=a-strong-password
DB_CHARSET=utf8mb4

ADMIN_USERNAME=admin
ADMIN_PASSWORD=<a-strong-password-12-chars-or-more>
ADMIN_EMAIL=you@example.com
```

Generate the two secrets:

```bash
php -r "echo bin2hex(random_bytes(16)), PHP_EOL;"   # run twice
```

`.env` is listed in `.gitignore` and must **never** be committed.

---

## 5. Install the schema, seed data and admin user

The CLI installer creates the tables, loads the six bilingual lessons, and creates
the administrator account from `ADMIN_*`:

```bash
php scripts/install.php
```

Expected output:

```
AATech Digital Safety and Literacy Platform - installer
========================================================
[ok] Database "aatech_safety" is ready.
[ok] Schema loaded (tables created).
[ok] Seed data loaded (settings + bilingual resources).
[ok] Administrator "admin" created.
```

**No CLI on your host?** Open the **browser setup wizard** at
`https://your-site/install.php` — it writes `.env`, creates the tables, loads the
seed and creates the admin, all without a terminal. Delete `install.php`
afterwards. (Manual fallback: import `database/schema.sql`, then
`database/seed.sql`, with phpMyAdmin and insert an admin row with a bcrypt hash.)

---

## 6. Point the web server at `public/`

Only `public/` should be web-accessible. Everything else (`src/`, `config/`,
`database/`, `.env`) must sit **outside** the document root.

### PHP built-in server (development)

```bash
php -S 127.0.0.1:8080 -t public public/router.php
```

Open <http://127.0.0.1:8080>.

### Apache

Set `DocumentRoot` to `.../aatech-digital-safety/public`. The bundled
`public/.htaccess` already:

- blocks access to dot-files (`.env`, `.git`),
- disables directory listing,
- sets sensible content types.

Ensure `AllowOverride All` is enabled for the directory.

### Nginx

```nginx
server {
    listen 80;
    server_name your-domain.example;
    root /var/www/aatech-digital-safety/public;
    index index.php;

    location / { try_files $uri $uri/ /index.php?$query_string; }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    location ~ /\.(?!well-known) { deny all; }
}
```

---

## 7. Verify

- Public site: `https://your-domain.example/`
- Analyzer: `/analyze.php`
- Lessons: `/resources.php`
- Admin: `/admin/login.php`
- JSON API: `POST /api/analyze.php`

Smoke test the API:

```bash
curl -s -X POST https://your-domain.example/api/analyze.php \
  -H 'Content-Type: application/json' \
  -d '{"message":"URGENT! Your account will be blocked. Send your OTP now.","language":"en"}'
```

---

## 8. Deploying to free PHP hosting

The app has **no paid dependencies** and runs on free MySQL-backed PHP hosts.

Typical steps for a free shared host (e.g. InfinityFree, 000webhost, AwardSpace):

1. **Create a MySQL database** in the host control panel; note the host, database
   name, user and password.
2. **Upload** the project (FTP or the host's file manager).
3. **Arrange the folders**: upload the *contents* of `public/` to the web root
   (e.g. InfinityFree's `htdocs/`) and keep the other folders (`src/`, `config/`,
   `templates/`, `lang/`, `database/`, `storage/`) one level **above** it. **No
   code edits are needed** — the entry files already resolve the app root as the
   folder above the web root.
4. **Configure in the browser (recommended)**: open `https://your-site/install.php`
   and run the setup wizard. It writes `.env`, creates the tables, loads the six
   bilingual lessons and creates the admin account — no terminal, no SQL. Delete
   `install.php` afterwards. See
   [DEPLOY-FREE-HOSTING.md](DEPLOY-FREE-HOSTING.md) for the full walkthrough.

   *Manual alternative:* import `database/schema.sql` then `database/seed.sql`
   with phpMyAdmin, create `.env` with the host's database credentials, and insert
   an admin row with a bcrypt hash generated by:
   ```bash
   php -r "echo password_hash('your-password', PASSWORD_DEFAULT), PHP_EOL;"
   ```
5. Visit `/admin/login.php` and sign in.

> Free hosts often enforce limits and may not offer `curl` egress to AI APIs.
> When no AI key can be used, the platform still works fully in rule-based mode
> and states this honestly on every result.

---

## 9. Enabling genuine AI (optional)

See [`AI-CONFIGURATION.md`](AI-CONFIGURATION.md).

---

## 10. Troubleshooting

| Symptom | Likely cause / fix |
|---|---|
| `Connection refused` | Database not running or wrong `DB_HOST`/`DB_PORT`. |
| `Access denied for user` | Wrong `DB_USER`/`DB_PASS`, or user lacks privileges on the DB. |
| Blank page | `APP_DEBUG=true` in `.env` to see the error; check `storage/logs/php-error.log`. |
| CSS not loading | Document root is not `public/`, or the web server blocks `/assets`. |
| 419 on forms | Session/cookie problem — ensure `APP_URL` scheme and cookies work. |
| AI never enabled | Check *AI provider status* on the dashboard; verify `AI_ENABLED=true` and `AI_API_KEY`. |
| Redirect loop on admin | Server is not sending HTTPS or cookies are blocked. |
