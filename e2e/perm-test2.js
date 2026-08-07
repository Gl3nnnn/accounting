const { chromium, BASE } = require('./helpers');
(async () => {
  const browser = await chromium.launch({ headless: true });
  const page = await browser.newPage();
  await page.goto(BASE + '/login', { waitUntil: 'networkidle' });
  await page.fill('#login_name', 'ft_norole1');
  await page.fill('#password', 'x123456');
  await page.click('button[type="submit"]');
  await page.waitForLoadState('networkidle');
  for (const p of ['/reports/general-ledger', '/posting', '/reports', '/reports/trial-balance', '/reports/income-statement', '/reports/balance-sheet']) {
    const r = await page.goto(BASE + p, { waitUntil: 'networkidle' });
    console.log(p, '->', r.status());
  }
  await browser.close();
})();
