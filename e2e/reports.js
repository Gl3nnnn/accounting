const { chromium } = require('playwright');
const { BASE, USER, PASS, login, attachWatchers, summarize } = require('./helpers');

// Report routes. Most render fine with the default 8/2026 period; a few
// legacy reports need their historically-populated periods.
const REPORTS = [
  { name: 'Trial Balance', url: '/reports/trial-balance?month=8&year=2026' },
  { name: 'Income Statement', url: '/reports/income-statement?month=8&year=2026' },
  { name: 'Balance Sheet', url: '/reports/balance-sheet?month=8&year=2026' },
  { name: 'General Ledger', url: '/reports/general-ledger?month=8&year=2026' },
  { name: 'Retained Earnings', url: '/reports/retained-earnings?month=8&year=2026' },
  { name: 'Cash Flow', url: '/reports/cash-flow?month=8&year=2026' },
  { name: 'AR Company Charge', url: '/reports/ar-company-charge?month=8&year=2026' },
  { name: 'AR Personal Accounts', url: '/reports/ar-personal-accounts?month=8&year=2026' },
  { name: 'Customer Ledger', url: '/reports/customer-ledger?month=8&year=2026' },
  { name: 'Collections', url: '/reports/collections?month=8&year=2026' },
  { name: 'Purchases', url: '/reports/purchases?month=8&year=2026' },
  { name: 'Accounts Payable', url: '/reports/accounts-payable?month=8&year=2026' },
  { name: 'Summary of Inventory', url: '/reports/inventory-summary?month=8&year=2026' },
  { name: 'Inventory Reports', url: '/reports/inventory?month=8&year=2026' },
  { name: 'Summary of Expenses', url: '/reports/expense-summary?month=6&year=2021' },
  { name: 'Summary of AE Expenses', url: '/reports/ae-expenses?month=6&year=2021' },
  { name: 'Transportation Expenses', url: '/reports/transportation-expenses?month=6&year=2021' },
  { name: 'VAT Relief Schedule', url: '/reports/vat-relief?month=8&year=2026' },
  { name: 'Summary Lists', url: '/reports/summary-lists?month=8&year=2026' },
  { name: 'Sales Refunds Summary', url: '/reports/sales-refunds-summary?month=2&year=2017' },
  { name: 'Disbursement Journal', url: '/reports/disbursement-journal?month=8&year=2026' },
  { name: 'Custom Report Writer', url: '/reports/custom-writer?month=8&year=2026' },
];

const CSVS = [
  { name: 'Trial Balance CSV', url: '/reports/trial-balance/csv?month=8&year=2026' },
  { name: 'Income Statement CSV', url: '/reports/income-statement/csv?month=8&year=2026' },
  { name: 'Balance Sheet CSV', url: '/reports/balance-sheet/csv?month=8&year=2026' },
  { name: 'AR Company Charge CSV', url: '/reports/ar-company-charge/csv?month=8&year=2026' },
  { name: 'Retained Earnings CSV', url: '/reports/retained-earnings/csv?month=8&year=2026' },
  { name: 'Cash Flow CSV', url: '/reports/cash-flow/csv?month=8&year=2026' },
  { name: 'General Ledger CSV', url: '/reports/general-ledger/csv?month=8&year=2026' },
];

const results = [];

function record(name, pass, detail) {
  results.push({ name, pass: !!pass, detail });
  const icon = pass ? 'PASS' : 'FAIL';
  console.log(`  [${icon}] ${name}${detail ? ' — ' + detail : ''}`);
}

async function gotoClean(page, url, expectCsv = false) {
  const issues = attachWatchers(page);
  let status = null;
  const onResp = (resp) => {
    if (resp.url() === url) status = resp.status();
  };
  page.on('response', onResp);
  try {
    await page.goto(url, { waitUntil: 'networkidle', timeout: 60000 });
    await page.waitForTimeout(400);
  } finally {
    page.off('response', onResp);
  }
  const s = summarize(issues);
  let contentType = null;
  if (expectCsv) {
    contentType = await page.evaluate(() => document.contentType || '');
  }
  return { status, contentType, summary: s };
}

(async () => {
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, acceptDownloads: true });
  const page = await context.newPage();
  page.setDefaultTimeout(30000);
  page.on('dialog', (d) => d.accept().catch(() => {}));

  try {
    await login(page);
    console.log(`Logged in as ${USER}`);
    page.setDefaultTimeout(60000);

    // Hub renders all 22 report cards.
    const hub = await gotoClean(page, `${BASE}/reports`);
    const hubOk = hub.status === 200;
    record('Reports hub renders (HTTP 200)', hubOk, `status=${hub.status}`);
    const cardCount = await page.locator('.grid.gap-4 a[href*="/reports/"]').count();
    record('Reports hub shows 22 report cards', cardCount === 22, `cards=${cardCount}`);
    record('Reports hub clean console/network', hub.summary.total === 0, `errors=${hub.summary.total}`);

    // Each report page renders without 5xx / page errors / horizontal overflow.
    for (const r of REPORTS) {
      const res = await gotoClean(page, `${BASE}${r.url}`);
      const pageOk = res.status === 200 && res.summary.httpErrors.length === 0 && res.summary.pageErrors.length === 0;
      const overflow = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth + 1);
      record(`${r.name} renders`, pageOk, `status=${res.status}, errors=${res.summary.httpErrors.length + res.summary.pageErrors.length}`);
      if (!overflow) {
        record(`${r.name} no horizontal overflow`, true);
      } else {
        record(`${r.name} no horizontal overflow`, false, `scrollWidth=${await page.evaluate(() => document.documentElement.scrollWidth)}`);
      }
    }

    // CSV endpoints stream as attachments (via the context's API request,
    // which shares the browser session cookies).
    for (const c of CSVS) {
      try {
        const res = await context.request.get(`${BASE}${c.url}`);
        const ct = res.headers()['content-type'] || '';
        const disp = res.headers()['content-disposition'] || '';
        const ok = res.status() === 200 && ct.includes('text/csv') && disp.includes('attachment');
        record(`${c.name} streams`, ok, `status=${res.status()}, ct=${ct}, disposition=${disp.includes('attachment')}`);
      } catch (err) {
        record(`${c.name} streams`, false, err.message);
      }
    }
  } catch (err) {
    record('SCRIPT ERROR', false, err.message);
    console.error(err.stack || err);
  } finally {
    const failed = results.filter((r) => !r.pass);
    console.log(`\n===== E2E REPORTS SUMMARY (${results.length} checks) =====`);
    console.log(`PASS: ${results.length - failed.length}   FAIL: ${failed.length}`);
    if (failed.length) {
      console.log('Failed checks:');
      failed.forEach((f) => console.log(`  - ${f.name} (${f.detail})`));
    }
    await browser.close();
    process.exit(failed.length ? 1 : 0);
  }
})();
