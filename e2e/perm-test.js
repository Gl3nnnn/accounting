const { chromium, BASE } = require('./helpers');
(async () => {
  const browser = await chromium.launch({ headless: true });
  const page = await browser.newPage();
  await page.goto(BASE + '/login', { waitUntil: 'networkidle' });
  await page.fill('#login_name', 'ft_norole1');
  await page.fill('#password', 'x123456');
  await page.click('button[type="submit"]');
  await page.waitForLoadState('networkidle');
  console.log('after login URL:', page.url());
  const r = await page.goto(BASE + '/journal-h', { waitUntil: 'networkidle' });
  console.log('/journal-h ->', r.status());
  const g = await page.goto(BASE + '/statements', { waitUntil: 'networkidle' });
  console.log('/statements ->', g.status());
  await browser.close();
})();
