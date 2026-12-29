/**
 * Screenshot generator for the AATech Digital Safety and Literacy Platform.
 *
 * This is OPTIONAL developer tooling - it is not needed to run the application.
 * It drives a Google Chrome / Chromium binary against a locally running server
 * and writes the screenshots used in the README and docs.
 *
 * Requirements:
 *   - Node.js 18+
 *   - a Chrome/Chromium binary
 *   - puppeteer-core:   npm install   (inside this tools/ folder)
 *
 * Usage:
 *   CHROME_PATH=/path/to/chrome  BASE_URL=http://127.0.0.1:8080  npm run shots
 *
 * Environment variables:
 *   CHROME_PATH  path to the Chrome/Chromium executable   (required)
 *   BASE_URL     base URL of the running app              (default http://127.0.0.1:8080)
 *   OUT_DIR      output folder for PNG files              (default ../docs/screenshots)
 *   ADMIN_USER   admin username for the admin screenshots (default admin)
 *   ADMIN_PASS   admin password                           (required for admin shots)
 */
const puppeteer = require('puppeteer-core');
const path = require('path');
const fs = require('fs');

const CHROME = process.env.CHROME_PATH;
const BASE = process.env.BASE_URL || 'http://127.0.0.1:8080';
const OUT = process.env.OUT_DIR || path.resolve(__dirname, '../docs/screenshots');
const ADMIN_USER = process.env.ADMIN_USER || 'admin';
const ADMIN_PASS = process.env.ADMIN_PASS || '';

if (!CHROME) {
  console.error('CHROME_PATH is required (path to a Chrome/Chromium binary).');
  process.exit(1);
}

fs.mkdirSync(OUT, { recursive: true });
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

const SCAM = [
  'URGENT!!! Your GTBank account will be BLOCKED in 24 hours due to a security check.',
  'Verify now or lose access: http://gtbank-secure-login.com/verify',
  'You must confirm your PIN, OTP and BVN to reactivate. Do not tell anyone.',
  'Forward this to 10 people so they can also protect their accounts!!',
].join(' ');
const BENIGN = 'Hi mum, I will be home by 7pm after football practice. Do we need anything from the market?';

(async () => {
  const browser = await puppeteer.launch({
    executablePath: CHROME,
    headless: 'new',
    args: ['--no-sandbox', '--disable-setuid-sandbox', '--disable-dev-shm-usage', '--hide-scrollbars'],
  });

  const shots = [];
  const shoot = async (page, name) => {
    const file = path.join(OUT, name + '.png');
    await page.screenshot({ path: file, fullPage: true });
    const kb = Math.round(fs.statSync(file).size / 1024);
    shots.push(`${name}.png (${kb} KB)`);
    console.log('  saved', name + '.png', kb + ' KB');
  };

  const page = await browser.newPage();
  await page.setViewport({ width: 1280, height: 900, deviceScaleFactor: 1 });
  page.__lang = 'en';

  const submit = async (message) => {
    await page.goto(`${BASE}/analyze.php?lang=${page.__lang}`, { waitUntil: 'networkidle0' });
    await page.type('#message', message);
    await Promise.all([
      page.waitForNavigation({ waitUntil: 'networkidle0' }),
      page.click('button[type="submit"]'),
    ]);
    await sleep(400);
  };

  console.log('Public pages:');
  await page.goto(BASE + '/', { waitUntil: 'networkidle0' });
  await shoot(page, '01-home-english');
  await page.goto(BASE + '/?lang=ha', { waitUntil: 'networkidle0' });
  await shoot(page, '02-home-hausa');

  page.__lang = 'en';
  await page.goto(BASE + '/analyze.php?lang=en', { waitUntil: 'networkidle0' });
  await shoot(page, '03-analyzer-form-english');
  await submit(SCAM);
  await shoot(page, '04-result-high-risk-english');
  await submit(BENIGN);
  await shoot(page, '05-result-low-risk-english');

  page.__lang = 'ha';
  await page.goto(BASE + '/analyze.php?lang=ha', { waitUntil: 'networkidle0' });
  await shoot(page, '06-analyzer-form-hausa');
  await submit(SCAM);
  await shoot(page, '07-result-high-risk-hausa');

  page.__lang = 'en';
  for (const [url, name] of [
    ['/resources.php?lang=en', '08-resources-english'],
    ['/resource.php?slug=scam-messages&lang=en', '09-resource-detail-english'],
    ['/about.php?lang=en', '10-about'],
    ['/privacy.php?lang=en', '11-privacy'],
  ]) {
    await page.goto(BASE + url, { waitUntil: 'networkidle0' });
    await shoot(page, name);
  }

  const mobile = await browser.newPage();
  await mobile.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true });
  await mobile.goto(BASE + '/?lang=en', { waitUntil: 'networkidle0' });
  await shoot(mobile, '12-home-mobile');
  await mobile.close();

  if (ADMIN_PASS) {
    console.log('Admin pages:');
    await page.goto(BASE + '/admin/login.php?lang=en', { waitUntil: 'networkidle0' });
    await shoot(page, '13-admin-login');
    await page.type('#username', ADMIN_USER);
    await page.type('#password', ADMIN_PASS);
    await Promise.all([
      page.waitForNavigation({ waitUntil: 'networkidle0' }),
      page.click('button[type="submit"]'),
    ]);
    await sleep(300);
    await shoot(page, '14-admin-dashboard');
    await page.goto(BASE + '/admin/submissions.php?lang=en', { waitUntil: 'networkidle0' });
    await shoot(page, '15-admin-submissions');

    const link = await page.$('table tbody tr td a, table tbody tr a');
    if (link) {
      await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle0' }), link.click()]);
      await sleep(300);
      await shoot(page, '16-admin-submission-detail');
    }
    await page.goto(BASE + '/admin/resources.php?lang=en', { waitUntil: 'networkidle0' });
    await shoot(page, '17-admin-resources');
    await page.goto(BASE + '/admin/audit.php?lang=en', { waitUntil: 'networkidle0' });
    await shoot(page, '18-admin-audit-log');
  }

  await browser.close();
  console.log(`\nTotal screenshots: ${shots.length}`);
})().catch((err) => {
  console.error('SCREENSHOT ERROR:', err.message);
  process.exit(1);
});
