const { chromium, BASE, login } = require('./helpers');
(async () => {
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext();
  const page = await context.newPage();
  await login(page);
  const issues = [];
  page.on('pageerror', (e) => issues.push(e.message));
  page.on('response', (r) => { if (r.status() >= 400) issues.push(r.status() + ' ' + r.url()); });
  for (const [name, url] of [
    ['ack-search', '/acknowledgement-receipts?search_text=test'],
    ['ack-search-empty', '/acknowledgement-receipts?search_text='],
    ['soa-search', '/statements?search_text=test'],
  ]) {
    issues.length = 0;
    const resp = await page.goto(BASE + url, { waitUntil: 'networkidle' });
    console.log(name, '-> HTTP', resp.status(), issues.length ? issues.join(' || ') : 'OK');
  }
  await browser.close();
})();
