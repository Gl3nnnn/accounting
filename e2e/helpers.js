const { chromium } = require('playwright');

const BASE = process.env.BASE_URL || 'http://127.0.0.1:8001';
const USER = process.env.E2E_USER || 'jetus';
const PASS = process.env.E2E_PASS || 'patola123';

async function newContext(browser, viewport) {
  return browser.newContext({
    viewport,
    acceptDownloads: true,
  });
}

async function login(page) {
  await page.goto(`${BASE}/login`, { waitUntil: 'networkidle' });
  await page.fill('#login_name', USER);
  await page.fill('#password', PASS);
  await Promise.all([
    page.waitForNavigation({ waitUntil: 'networkidle' }),
    page.click('button[type="submit"]'),
  ]);
}

function attachWatchers(page) {
  const issues = { console: [], network: [], pageErrors: [] };
  page.on('console', (msg) => {
    if (msg.type() === 'error' || msg.type() === 'warning') {
      issues.console.push({ type: msg.type(), text: msg.text() });
    }
  });
  page.on('pageerror', (err) => {
    issues.pageErrors.push({ message: err.message, stack: (err.stack || '').split('\n').slice(0, 3).join(' | ') });
  });
  page.on('response', (resp) => {
    const status = resp.status();
    if (status >= 400) {
      issues.network.push({ status, url: resp.url() });
    }
  });
  page.on('requestfailed', (req) => {
    issues.network.push({ status: 'FAILED', url: req.url(), error: req.failure()?.errorText });
  });
  return issues;
}

async function checkLayout(page) {
  const layout = await page.evaluate(() => {
    const hasScroll = document.documentElement.scrollWidth > window.innerWidth + 1;
    const tables = [...document.querySelectorAll('table')].map((t) => ({
      cols: t.querySelectorAll('thead th').length || t.querySelectorAll('tr:first-child td, tr:first-child th').length,
      rows: t.querySelectorAll('tbody tr').length,
      wrapped: t.closest('div[class*="overflow"]') !== null,
    }));
    return {
      horizontalOverflow: hasScroll,
      bodyScrollWidth: document.documentElement.scrollWidth,
      viewportWidth: window.innerWidth,
      tables,
      hasNav: !!document.querySelector('nav, [data-nav-group]'),
      hasFlash: !!document.querySelector('[class*="text-emerald"], [class*="text-rose"], [role="alert"]'),
      mainContentExists: !!document.querySelector('#main-content, main'),
    };
  });
  return layout;
}

function summarize(issues) {
  const summary = {
    consoleErrors: issues.console.filter((c) => c.type === 'error'),
    consoleWarnings: issues.console.filter((c) => c.type === 'warning'),
    pageErrors: issues.pageErrors,
    httpErrors: issues.network.filter((n) => n.status >= 500),
    http4xx: issues.network.filter((n) => n.status >= 400 && n.status < 500),
    failedRequests: issues.network.filter((n) => n.status === 'FAILED'),
  };
  summary.total = summary.consoleErrors.length + summary.pageErrors.length + summary.httpErrors.length + summary.failedRequests.length;
  return summary;
}

module.exports = { BASE, USER, PASS, newContext, login, attachWatchers, checkLayout, summarize, chromium };
