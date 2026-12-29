<?php
/**
 * Browser-based setup wizard for shared hosting (no command line required).
 *
 * Use this when installing on a free host (e.g. InfinityFree, 000webhost,
 * AwardSpace) where you have no terminal but you do have FTP + phpMyAdmin.
 *
 * What it does:
 *   1. Writes the ".env" configuration file (database + admin settings).
 *   2. Creates the tables (database/schema.sql).
 *   3. Loads the seed data (database/seed.sql).
 *   4. Creates the administrator account.
 *
 * SECURITY: this file is for FIRST-TIME setup only. It refuses to run once an
 * installation marker exists, and you MUST delete it from the server once you
 * have signed in successfully.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$root    = dirname(__DIR__);
$envPath = $root . '/.env';
$lock    = $root . '/storage/installed.lock';

$errors  = [];
$done    = false;
$notice  = '';

/** Escape helper for the small amount of HTML printed below. */
function h(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

$isInstalled = is_file($lock) || (is_file($envPath) && is_readable($envPath) && str_contains((string) @file_get_contents($envPath), 'AATECH_INSTALLED=1'));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isInstalled) {
    $dbHost = trim((string) ($_POST['db_host'] ?? ''));
    $dbPort = (int) ($_POST['db_port'] ?? 3306);
    $dbName = trim((string) ($_POST['db_name'] ?? ''));
    $dbUser = trim((string) ($_POST['db_user'] ?? ''));
    $dbPass = (string) ($_POST['db_pass'] ?? '');
    $appUrl = rtrim(trim((string) ($_POST['app_url'] ?? '')), '/');

    $adUser = trim((string) ($_POST['admin_user'] ?? 'admin'));
    $adPass = (string) ($_POST['admin_pass'] ?? '');
    $adMail = trim((string) ($_POST['admin_email'] ?? ''));

    $aiEnabled = isset($_POST['ai_enabled']);
    $aiKey     = trim((string) ($_POST['ai_key'] ?? ''));
    $aiProv    = trim((string) ($_POST['ai_provider'] ?? 'openai'));
    $aiModel   = trim((string) ($_POST['ai_model'] ?? 'gpt-4o-mini'));
    $aiBase    = rtrim(trim((string) ($_POST['ai_base_url'] ?? 'https://api.openai.com/v1')), '/');

    if ($dbHost === '') {
        $errors[] = 'Database host is required.';
    }
    if ($dbName === '') {
        $errors[] = 'Database name is required.';
    }
    if ($dbUser === '') {
        $errors[] = 'Database user is required.';
    }
    if (strlen($adPass) < 10) {
        $errors[] = 'Administrator password must be at least 10 characters.';
    }
    if ($appUrl === '') {
        $errors[] = 'Site URL is required (used for links in the interface).';
    }

    if ($errors === []) {
        try {
            // 1. Connect. Try the database first; create it if the user may.
            $opts = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
            ];
            $dbNameSafe = str_replace('`', '', $dbName);
            try {
                $pdo = new PDO(
                    sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $dbHost, $dbPort, $dbNameSafe),
                    $dbUser,
                    $dbPass,
                    $opts
                );
            } catch (PDOException $e) {
                // Database may not exist yet (self-managed host).
                $pdo = new PDO(
                    sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $dbHost, $dbPort),
                    $dbUser,
                    $dbPass,
                    $opts
                );
                $pdo->exec(sprintf(
                    'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
                    $dbNameSafe
                ));
                $pdo->exec('USE `' . $dbNameSafe . '`');
            }

            // 2. Schema + seed.
            $schema = file_get_contents($root . '/database/schema.sql');
            $seed   = file_get_contents($root . '/database/seed.sql');
            if ($schema === false || $seed === false) {
                throw new RuntimeException('Cannot read database/schema.sql or database/seed.sql.');
            }
            $pdo->exec($schema);
            $pdo->exec($seed);

            // 3. Administrator.
            $sel = $pdo->prepare('SELECT id FROM admin_users WHERE username = :u');
            $sel->execute(['u' => $adUser]);
            if ($sel->fetch()) {
                $upd = $pdo->prepare('UPDATE admin_users SET password_hash = :h, email = :e WHERE username = :u');
                $upd->execute(['h' => password_hash($adPass, PASSWORD_DEFAULT), 'e' => $adMail, 'u' => $adUser]);
            } else {
                $ins = $pdo->prepare(
                    'INSERT INTO admin_users (username, email, password_hash, full_name, role)
                     VALUES (:u, :e, :h, :n, "admin")'
                );
                $ins->execute([
                    'u' => $adUser,
                    'e' => $adMail === '' ? $adUser . '@example.com' : $adMail,
                    'h' => password_hash($adPass, PASSWORD_DEFAULT),
                    'n' => 'Administrator',
                ]);
            }

            // 4. Write .env (only now that the database definitely works).
            $env  = "# AATech Digital Safety and Literacy Platform - generated by install.php\n";
            $env .= "# Delete public/install.php after setup.\n\n";
            $env .= "APP_NAME=\"AATech Digital Safety and Literacy Platform\"\n";
            $env .= "APP_ENV=production\n";
            $env .= "APP_DEBUG=false\n";
            $env .= 'APP_URL="' . $appUrl . "\"\n";
            $env .= "APP_TIMEZONE=\"Africa/Lagos\"\n\n";
            $env .= 'APP_KEY=' . bin2hex(random_bytes(16)) . "\n";
            $env .= 'IP_SALT=' . bin2hex(random_bytes(16)) . "\n\n";
            $env .= 'DB_HOST=' . $dbHost . "\n";
            $env .= 'DB_PORT=' . $dbPort . "\n";
            $env .= 'DB_NAME=' . $dbName . "\n";
            $env .= 'DB_USER=' . $dbUser . "\n";
            $env .= 'DB_PASS=' . $dbPass . "\n";
            $env .= "DB_CHARSET=utf8mb4\n\n";
            $env .= 'AI_ENABLED=' . ($aiEnabled && $aiKey !== '' ? 'true' : 'false') . "\n";
            $env .= 'AI_PROVIDER=' . $aiProv . "\n";
            $env .= 'AI_API_KEY=' . $aiKey . "\n";
            $env .= 'AI_MODEL=' . $aiModel . "\n";
            $env .= 'AI_BASE_URL=' . $aiBase . "\n";
            $env .= "AI_TIMEOUT=25\nAI_MAX_TOKENS=900\nAI_TEMPERATURE=0.2\n\n";
            $env .= "SESSION_NAME=aat_ds_sid\nSESSION_LIFETIME=7200\n";
            $env .= "RATE_LIMIT_WINDOW=600\nRATE_LIMIT_MAX=20\nMAX_MESSAGE_LENGTH=6000\n\n";
            $env .= 'ADMIN_USERNAME=' . $adUser . "\n";
            $env .= 'ADMIN_PASSWORD=' . $adPass . "\n";
            $env .= 'ADMIN_EMAIL=' . ($adMail === '' ? $adUser . '@example.com' : $adMail) . "\n\n";
            $env .= "AATECH_INSTALLED=1\n";

            if (@file_put_contents($envPath, $env) === false) {
                $notice = 'Tables and administrator were created, but the .env file could not be '
                    . 'written automatically. Create it manually using the values you entered.';
            }

            @file_put_contents($lock, date('c') . PHP_EOL);
            $done = true;
        } catch (Throwable $e) {
            $errors[] = 'Setup failed: ' . $e->getMessage();
        }
    }
}

$guessUrl = ($_SERVER['HTTPS'] ?? '') === 'on' ? 'https://' : 'http://';
$guessUrl .= $_SERVER['HTTP_HOST'] ?? 'localhost';
$guessUrl = preg_replace('#/(index\.php|install\.php).*$#', '', $guessUrl . ($_SERVER['REQUEST_URI'] ?? ''));
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Setup - AATech Digital Safety and Literacy Platform</title>
<style>
 body{font-family:system-ui,Arial,sans-serif;background:#eef3f8;color:#1a2b3c;margin:0;padding:24px}
 .wrap{max-width:720px;margin:0 auto;background:#fff;border-radius:14px;box-shadow:0 6px 24px rgba(0,0,0,.08);padding:28px}
 h1{font-size:1.4rem;margin:0 0 4px} .sub{color:#5a6b7b;margin:0 0 20px}
 label{display:block;font-weight:600;margin:14px 0 4px} input{width:100%;padding:10px;border:1px solid #c7d3df;border-radius:8px;font-size:1rem;box-sizing:border-box}
 .row{display:flex;gap:12px} .row>div{flex:1}
 fieldset{border:1px solid #dbe5ee;border-radius:10px;margin:18px 0;padding:8px 16px 16px}
 legend{font-weight:700;padding:0 6px}
 button{margin-top:18px;background:#0b6fb8;color:#fff;border:0;border-radius:9px;padding:12px 22px;font-size:1rem;font-weight:600;cursor:pointer}
 .err{background:#fdecea;border:1px solid #f5c2bd;color:#9b1c14;padding:12px 14px;border-radius:9px;margin-bottom:12px}
 .ok{background:#e7f6ec;border:1px solid #b6e0c2;color:#14622f;padding:14px;border-radius:9px}
 .warn{background:#fff8e5;border:1px solid #f2e0a8;color:#7a5b00;padding:12px 14px;border-radius:9px;margin-top:14px}
 code{background:#f1f5f9;padding:2px 6px;border-radius:5px}
 a{color:#0b6fb8}
</style>
</head>
<body>
<div class="wrap">
  <h1>AATech Digital Safety and Literacy Platform</h1>
  <p class="sub">First-time setup wizard &mdash; no command line needed.</p>

<?php if ($isInstalled): ?>
  <div class="warn">This application is already installed. For security, the setup wizard is disabled.
  Make sure you have <strong>deleted <code>public/install.php</code></strong>, then open
  <a href="admin/login.php">the admin panel</a>.</div>
<?php elseif ($done): ?>
  <div class="ok"><strong>Setup complete.</strong> Tables and seed data were created and the administrator
  account was set up.</div>
  <?php if ($notice !== ''): ?><div class="warn"><?= h($notice) ?></div><?php endif; ?>
  <p style="margin-top:16px"><strong>Next steps:</strong></p>
  <ol>
    <li><a href="admin/login.php">Open the admin panel</a> and sign in with the account you just created.</li>
    <li>Open the <a href="./">public site</a> and verify the checker, lessons and Hausa translation.</li>
    <li><strong style="color:#9b1c14">Delete <code>public/install.php</code> from the server now.</strong></li>
  </ol>
<?php else: ?>
  <?php foreach ($errors as $e): ?><div class="err"><?= h($e) ?></div><?php endforeach; ?>
  <p>Enter the database details from your hosting control panel (on free hosts this is usually a
  pre-created database, e.g. <code>if0_12345678_aatech</code>).</p>
  <form method="post" autocomplete="off">
    <fieldset>
      <legend>Database</legend>
      <div class="row">
        <div><label>Database host</label><input name="db_host" value="<?= h($_POST['db_host'] ?? '') ?>" placeholder="sql123.infinityfree.com" required></div>
        <div style="max-width:140px"><label>Port</label><input name="db_port" value="<?= h($_POST['db_port'] ?? '3306') ?>"></div>
      </div>
      <label>Database name</label><input name="db_name" value="<?= h($_POST['db_name'] ?? '') ?>" placeholder="if0_12345678_aatech" required>
      <div class="row">
        <div><label>Database user</label><input name="db_user" value="<?= h($_POST['db_user'] ?? '') ?>" required></div>
        <div><label>Database password</label><input name="db_pass" type="password" value=""></div>
      </div>
    </fieldset>

    <fieldset>
      <legend>Your site</legend>
      <label>Site URL</label><input name="app_url" value="<?= h($_POST['app_url'] ?? $guessUrl) ?>" required>
    </fieldset>

    <fieldset>
      <legend>Administrator account</legend>
      <div class="row">
        <div><label>Admin username</label><input name="admin_user" value="<?= h($_POST['admin_user'] ?? 'admin') ?>" required></div>
        <div><label>Admin email</label><input name="admin_email" value="<?= h($_POST['admin_email'] ?? 'aatechsolutionltd@gmail.com') ?>"></div>
      </div>
      <label>Admin password (min 10 characters)</label><input name="admin_pass" type="password" required>
    </fieldset>

    <fieldset>
      <legend>AI (optional &mdash; leave off for rule-based mode)</legend>
      <label><input type="checkbox" name="ai_enabled" style="width:auto" <?= isset($_POST['ai_enabled']) ? 'checked' : '' ?>> Enable genuine AI analysis</label>
      <div class="row">
        <div><label>Provider</label><input name="ai_provider" value="<?= h($_POST['ai_provider'] ?? 'openai') ?>"></div>
        <div><label>Model</label><input name="ai_model" value="<?= h($_POST['ai_model'] ?? 'gpt-4o-mini') ?>"></div>
      </div>
      <label>API key</label><input name="ai_key" placeholder="sk-... (leave blank to stay in rule-based mode)">
      <label>Base URL</label><input name="ai_base_url" value="<?= h($_POST['ai_base_url'] ?? 'https://api.openai.com/v1') ?>">
    </fieldset>

    <button type="submit">Run setup</button>
  </form>
  <div class="warn">If AI is left disabled (default), the platform runs in honest rule-based mode and
  says so on every result. It never fabricates AI output.</div>
<?php endif; ?>
</div>
</body>
</html>
