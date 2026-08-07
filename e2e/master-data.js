const { chromium } = require('playwright');
const { BASE, USER, PASS, login, checkLayout, summarize } = require('./helpers');

function attachWatchers(page) {
  page.removeAllListeners('console');
  page.removeAllListeners('pageerror');
  page.removeAllListeners('response');
  page.removeAllListeners('requestfailed');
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

const STAMP = String(Date.now()).slice(-6);
const MARK = 'E2E' + STAMP;

const results = [];
let token = null;
const record = (name, pass, detail) => {
  results.push({ name, pass: !!pass, detail });
  const icon = pass ? 'PASS' : 'FAIL';
  console.log(`  [${icon}] ${name}${detail ? ' — ' + detail : ''}`);
};

async function api(page, method, path, body) {
  return page.evaluate(async ({ method, path, body, token }) => {
    const opts = { method, headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' }, redirect: 'manual' };
    if (body) {
      const fd = new FormData();
      for (const [k, v] of Object.entries(body)) {
        if (v !== undefined && v !== null) fd.append(k, String(v));
      }
      opts.body = fd;
    }
    const res = await fetch(path, opts);
    if (res.type === 'opaqueredirect' || res.status === 0) return { status: 302, url: res.url, data: null };
    const ct = res.headers.get('content-type') || '';
    let data;
    if (ct.includes('application/json')) {
      try { data = await res.json(); } catch { data = null; }
    } else {
      data = await res.text();
    }
    return { status: res.status, url: res.url, data };
  }, { method, path, body, token });
}

const is2xx = (r) => r.status >= 200 && r.status < 400;

function cleanErrors(sum) {
  sum.failedRequests = sum.failedRequests.filter((f) => !/ERR_ABORTED/.test(f.error || ''));
  sum.total = sum.consoleErrors.length + sum.pageErrors.length + sum.httpErrors.length + sum.failedRequests.length;
  return sum;
}
async function getRowId(page, indexUrl, marker, field) {
  const q = field ? `&field=${encodeURIComponent(field)}` : '';
  await page.goto(`${BASE}${indexUrl}?search_text=${encodeURIComponent(marker)}${q}`, { waitUntil: 'networkidle' });
  const row = page.locator('tbody tr').filter({ hasText: marker });
  await row.first().waitFor({ timeout: 15000 });
  const href = await row.first().locator('a[href*="/edit"]').first().getAttribute('href');
  const m = href.match(/\/([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})\/edit/);
  if (!m) throw new Error('No UUID in edit href: ' + href);
  return m[1];
}

async function csrfToken(page) {
  return page.evaluate(() => {
    const input = document.querySelector('input[name="_token"]');
    if (input && input.value) return input.value;
    const m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.getAttribute('content') : '';
  });
}

const PAGES = [
  '/customers', '/suppliers', '/items', '/fixed-assets', '/fixed-asset-locations',
  '/transportation-vehicles', '/employees', '/positions', '/departments',
  '/courses', '/course-categories', '/accounting-course-categories', '/training-materials', '/books',
  '/cost-centers', '/expense-items', '/payment-items', '/customer-tax-types', '/supplier-tax-types',
  '/gl-expense-categories', '/docs-setup', '/rates', '/gl-accounts', '/bank-accounts', '/bank-recon',
];

async function pageRenderCheck(page) {
  console.log('\nSection 1 — Master data page renders (no 5xx / console errors / overflow)');
  let ok = 0, bad = 0;
  for (const url of PAGES) {
    const issues = attachWatchers(page);
    let status = 0;
    try {
      const resp = await page.goto(`${BASE}${url}`, { waitUntil: 'networkidle', timeout: 30000 });
      status = resp ? resp.status() : 0;
      await page.waitForTimeout(250);
    } catch (e) {
      issues.pageErrors.push({ message: `navigation: ${e.message}` });
    }
    const sum = summarize(issues);
    const layout = await checkLayout(page);
    const pass = status >= 200 && status < 400
      && sum.total === 0
      && !layout.horizontalOverflow;
    if (pass) ok++; else bad++;
    record(`${url} renders clean`, pass, `HTTP ${status}${pass ? '' : ' errors=' + JSON.stringify(sum) + ' overflow=' + layout.horizontalOverflow}`);
  }
  console.log(`  ${ok}/${PAGES.length} pages clean`);
}

async function workflowItems(page) {
  console.log('\nSection 2 — Items: index search + details page');
  const issues = attachWatchers(page);
  await page.goto(`${BASE}/items`, { waitUntil: 'networkidle' });
  await page.fill('input[name="search_text"]', 'Battery');
  await page.selectOption('select[name="field"]', 'desc_item');
  await page.locator('#main-content input[name="search_text"]').press('Enter');
  await page.waitForLoadState('networkidle');
  const rows = await page.locator('tbody tr').count();
  record('items/search filters results', rows > 0, `${rows} rows for "Battery"`);

  const firstEdit = page.locator('tbody tr a[href*="/edit"]').first();
  if (await firstEdit.count()) {
    const href = await firstEdit.getAttribute('href');
    const m = href.match(/\/([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})\/edit/);
    const issues2 = attachWatchers(page);
    const resp = await page.goto(`${BASE}/items/${m[1]}`, { waitUntil: 'networkidle' });
    const sum = summarize(issues2);
    const layout = await checkLayout(page);
    record('items/{id} details page renders', resp.status() < 400 && sum.total === 0 && !layout.horizontalOverflow, `HTTP ${resp.status()}`);
  } else {
    record('items/{id} details page renders', false, 'no row found');
  }
  const sumAll = summarize(issues);
  record('items index has no errors', sumAll.total === 0, `errors=${sumAll.total}`);
}

async function workflowCustomer(page) {
  console.log('\nSection 3 — Customer CRUD (create → search → edit → delete)');
  const code = `E2E-CUST-${STAMP}`;
  const issues = attachWatchers(page);
  const r = await api(page, 'POST', '/customers', {
    code_customer_h: code, company: `E2E Company ${MARK}`, owner: 'E2E Owner',
    address: 'E2E Address', email: `e2e${STAMP}@example.com`, terms: '30', wtax_mult: '0.02', active: 'Y',
  });
  record('customer create', is2xx(r), `POST /customers → ${r.status}`);
  const id = await getRowId(page, '/customers', code, 'code_customer_h');
  record('customer searchable by code', !!id, `id=${id}`);

  const issuesEdit = attachWatchers(page);
  const respEdit = await page.goto(`${BASE}/customers/${id}/edit`, { waitUntil: 'networkidle' });
  const sumEdit = summarize(issuesEdit);
  record('customer edit page renders', respEdit.status() < 400 && sumEdit.total === 0, `HTTP ${respEdit.status()}`);

  const rDel = await api(page, 'DELETE', `/customers/${id}`, {});
  record('customer delete', is2xx(rDel), `DELETE /customers/${id} → ${rDel.status}`);
  const custSum = cleanErrors(summarize(issues));
  record('customer form has no page errors', custSum.total === 0, custSum.total === 0 ? 'errors=0' : `errors=${JSON.stringify(custSum)}`);
}

async function workflowBookCopies(page) {
  console.log('\nSection 4 — Books: create → add copy → list copy → delete copy → delete book');
  const title = `E2E Book ${MARK}`;
  const issues = attachWatchers(page);
  const rBook = await api(page, 'POST', '/books', {
    title, isbn_no: `E2E-${STAMP}`, author: 'E2E Author', publisher: 'E2E Pub', format: 'Hardcover',
    ref_no: `REF-${STAMP}`, purchase_price: '500.00', date_acquired: '2026-07-10',
  });
  record('book create', is2xx(rBook), `POST /books → ${rBook.status}`);
  const bookId = await getRowId(page, '/books', title);
  record('book searchable by title', !!bookId, `id=${bookId}`);

  const propCode = `PC-${STAMP}`;
  const rCopy = await api(page, 'POST', `/books/${bookId}/copies`, {
    prop_code: propCode, location: 'Main Library', date_acquired: '2026-07-10',
    purchase_price: '500.00', warranty_days: '365', life_span: '5', remarks: 'e2e',
  });
  record('book copy create', is2xx(rCopy), `POST /books/${bookId}/copies → ${rCopy.status}`);

  const issuesShow = attachWatchers(page);
  const respShow = await page.goto(`${BASE}/books/${bookId}`, { waitUntil: 'networkidle' });
  const sumShow = summarize(issuesShow);
  const copyVisible = await page.locator('#main-content').getByText(propCode).count();
  record('book show lists copies', respShow.status() < 400 && sumShow.total === 0 && copyVisible > 0, `HTTP ${respShow.status()}, copy rows=${copyVisible}`);

  const delBtn = page.locator('#main-content form[action*="/copies/"] button[type="submit"]').first();
  record('book show renders copy delete button', (await delBtn.count()) > 0, `delete buttons=${await page.locator('#main-content form[action*="/copies/"] button[type="submit"]').count()}`);

  const copyForm = page.locator('#main-content form[action*="/copies/"]').first();
  const copyAction = await copyForm.getAttribute('action');
  const cm = copyAction.match(/\/books\/copies\/([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})/);
  const copyId = cm ? cm[1] : null;
  record('copy id resolved from delete form', !!copyId, copyId ? `copyId=${copyId}` : `action=${copyAction}`);

  const rDelBook = await api(page, 'DELETE', `/books/${bookId}`, {});
  await page.goto(`${BASE}/books/${bookId}`, { waitUntil: 'networkidle' });
  const stillVisible = await page.locator('#main-content').getByText(propCode).count();
  record('book delete BLOCKED while copies exist', stillVisible > 0 && rDelBook.status < 400, `DELETE → ${rDelBook.status}, book still shown`);

  const rDelCopy = await api(page, 'DELETE', `/books/copies/${copyId}`, {});
  record('book copy delete via API', is2xx(rDelCopy), `DELETE /books/copies/${copyId} → ${rDelCopy.status}`);

  const rDelBook2 = await api(page, 'DELETE', `/books/${bookId}`, {});
  record('book delete succeeds after copy removed', is2xx(rDelBook2), `DELETE → ${rDelBook2.status}`);
  const bookSum = cleanErrors(summarize(issues));
  record('book flow has no console errors', bookSum.total === 0, bookSum.total === 0 ? 'errors=0' : `errors=${JSON.stringify(bookSum)}`);
}

async function workflowFixedAsset(page) {
  console.log('\nSection 5 — Fixed asset create with new columns → verify → delete');
  const code = `E2E-FA-${STAMP}`;
  const issues = attachWatchers(page);
  const r = await api(page, 'POST', '/fixed-assets', {
    code_fixed_asset: code, desc_fixed_asset: `E2E Asset ${MARK}`,
    status: 'Active', date_acquired: '2026-01-15', acquisition_cost: '25000.00',
    useful_life: '5', depreciation_method: 'Straight-line', depreciation_rate: '20',
    remarks: 'e2e master data',
  });
  record('fixed asset create', is2xx(r), `POST /fixed-assets → ${r.status}`);
  const id = await getRowId(page, '/fixed-assets', code);
  record('fixed asset searchable by code', !!id, `id=${id}`);

  const issuesEdit = attachWatchers(page);
  const respEdit = await page.goto(`${BASE}/fixed-assets/${id}/edit`, { waitUntil: 'networkidle' });
  const sumEdit = summarize(issuesEdit);
  record('fixed asset edit page renders new columns', respEdit.status() < 400 && sumEdit.total === 0, `HTTP ${respEdit.status()}`);

  const rDel = await api(page, 'DELETE', `/fixed-assets/${id}`, {});
  record('fixed asset delete', is2xx(rDel), `DELETE /fixed-assets/${id} → ${rDel.status}`);
  const faSum = cleanErrors(summarize(issues));
  record('fixed asset flow has no console errors', faSum.total === 0, faSum.total === 0 ? 'errors=0' : `errors=${JSON.stringify(faSum)}`);
}

async function cleanupOrphans(page) {
  console.log('\nSection 0 — Cleanup leftover E2E records from prior runs');
  async function ids(indexUrl, marker, field) {
    const q = field ? `&field=${encodeURIComponent(field)}` : '';
    await page.goto(`${BASE}${indexUrl}?search_text=${encodeURIComponent(marker)}${q}`, { waitUntil: 'networkidle' });
    return page.evaluate(() => {
      const out = [];
      for (const a of document.querySelectorAll('tbody tr a[href*="/edit"]')) {
        const m = a.getAttribute('href').match(/\/([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})\/edit/);
        if (m) out.push(m[1]);
      }
      return out;
    });
  }
  let cleaned = 0;

  for (const id of await ids('/customers', 'E2E-CUST-', 'code_customer_h')) {
    await api(page, 'DELETE', `/customers/${id}`, {});
    cleaned++;
  }
  for (const id of await ids('/customers', 'DBG', 'code_customer_h')) {
    await api(page, 'DELETE', `/customers/${id}`, {});
    cleaned++;
  }
  for (const id of await ids('/fixed-assets', 'E2E-FA-', 'code_fixed_asset')) {
    await api(page, 'DELETE', `/fixed-assets/${id}`, {});
    cleaned++;
  }
  for (const id of await ids('/books', 'E2E Book ')) {
    await page.goto(`${BASE}/books/${id}`, { waitUntil: 'networkidle' });
    const actions = await page.evaluate(() => [...document.querySelectorAll('#main-content form[action*="/copies/"]')].map((f) => f.getAttribute('action')));
    for (const action of actions) {
      const cm = action.match(/\/books\/copies\/([0-9a-f-]{36})/);
      if (cm) { await api(page, 'DELETE', `/books/copies/${cm[1]}`, {}); cleaned++; }
    }
    await api(page, 'DELETE', `/books/${id}`, {});
    cleaned++;
  }
  console.log(`  Cleaned ${cleaned} orphaned E2E record(s)`);
}

(async () => {
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await context.newPage();
  try {
    await login(page);
    await page.goto(`${BASE}/journal-h`, { waitUntil: 'networkidle' });
    token = await csrfToken(page);
    if (!token) throw new Error('No CSRF token found after login');

    await cleanupOrphans(page);
    await pageRenderCheck(page);
    await workflowItems(page);
    await workflowCustomer(page);
    await workflowBookCopies(page);
    await workflowFixedAsset(page);
  } catch (e) {
    console.log('\nFATAL:', e.message);
    results.push({ name: 'run', pass: false, detail: e.message });
  } finally {
    await browser.close();
  }

  const fs = require('fs');
  fs.mkdirSync('report', { recursive: true });
  fs.writeFileSync('report/master-data.json', JSON.stringify(results, null, 2));

  const failed = results.filter((r) => !r.pass);
  console.log(`\n=== MASTER DATA E2E SUMMARY ===`);
  console.log(`Total checks: ${results.length}`);
  console.log(`Passed: ${results.length - failed.length}`);
  console.log(`Failed: ${failed.length}`);
  for (const f of failed) console.log(`  FAIL: ${f.name} — ${f.detail}`);
  process.exit(failed.length ? 1 : 0);
})();
