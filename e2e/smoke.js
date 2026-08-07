const { chromium } = require('playwright');
(async () => {
  const browser = await chromium.launch({ headless: true });
  const page = await browser.newPage();
  await page.goto('http://127.0.0.1:8001/login', { waitUntil: 'networkidle' });
  console.log('TITLE:', await page.title());
  console.log('LOGIN INPUTS:', await page.locator('input').count());
  await browser.close();
})();
