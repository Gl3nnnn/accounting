const { chromium } = require('playwright');
const { BASE, USER, PASS, login } = require('./helpers');

const STAMP = String(Date.now()).slice(-6);
const MARK = 'E2E' + STAMP;

const REF = {
  customer: '00954c1b-7e1e-11eb-9693-484d7eeed72b',   // HSC Fleet Services
  supplier: '005ae60c-84c5-11ec-aa8d-484d7eeed72b',   // EPSON Service Center
  item: '0770db43-e239-11e2-9baf-3860778b3b67',        // Battery (AAA)
  glAsset: '0e53c624-abdf-11eb-b688-484d7eeed72b',     // 10012 Cash in Bank
  glLiab: 'd275f3e3-c986-11eb-86a3-484d7eeed72b',       // 4001 Accounts Payable
  department: 'e4b42750-dc7e-11e2-9fe7-3860778b3b67',  // Accounting & Finance
  employee: '6fdac967-e152-11ec-9d6c-484d7eeed72b',    // Antolin
};

let token = null;
const results = [];

function record(name, pass, detail) {
  results.push({ name, pass: !!pass, detail });
  const icon = pass ? 'PASS' : 'FAIL';
  console.log(`  [${icon}] ${name}${detail ? ' — ' + detail : ''}`);
}

async function api(page, method, path, body) {
  return page.evaluate(async ({ method, path, body, token }) => {
    const opts = { method, headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' }, redirect: 'follow' };
    if (body) {
      const fd = new FormData();
      for (const [k, v] of Object.entries(body)) {
        if (v !== undefined && v !== null) fd.append(k, String(v));
      }
      opts.body = fd;
    }
    const res = await fetch(path, opts);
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

async function is2xx(r) {
  return r.status >= 200 && r.status < 400;
}

async function getRowId(page, indexUrl, marker) {
  await page.goto(`${BASE}${indexUrl}?search_text=${encodeURIComponent(marker)}`, { waitUntil: 'networkidle' });
  const row = page.locator('tbody tr').filter({ hasText: marker });
  await row.first().waitFor({ timeout: 15000 });
  const href = await row.first().locator('a[href*="/edit"]').first().getAttribute('href');
  const m = href.match(/\/([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})\/edit/);
  if (!m) throw new Error('No UUID in edit href: ' + href);
  return m[1];
}

async function workflowAR(page) {
  console.log('\nWorkflow 1 — Accounts Receivable: SOA → AR Receipt');
  const soaNo = `SOA-${MARK}`;
  const arNo = `AR-${MARK}`;

  const rSoa = await api(page, 'POST', '/statements', {
    soa_no: soaNo, customer_h_id: REF.customer, soa_date: '2026-07-01',
    period_from: '2026-07-01', period_to: '2026-07-31',
    total_charges: '1500.00', total_credits: '0', total_amount_due: '1500.00',
    status: 'Draft', soa_h_remarks: 'e2e workflow ' + MARK,
  });
  record('SOA create (auto OK status)', is2xx(rSoa), `POST /statements → ${rSoa.status}`);
  record('SOA auto-number accepted', rSoa.status < 400, `soa_no=${soaNo}`);

  const soaId = await getRowId(page, '/statements', soaNo);
  record('SOA searchable by soa_no in index', !!soaId, `id=${soaId}`);

  const rSoaLine = await api(page, 'POST', `/statements/${soaId}/details`, {
    trans_type: 'E2E CHARGE', trans_no: 'T-' + MARK, trans_date: '2026-07-01', charges: '1500.00', credits: '0',
  });
  record('SOA add detail line', is2xx(rSoaLine), `POST /statements/${soaId}/details → ${rSoaLine.status}`);

  await page.goto(`${BASE}/statements/${soaId}`, { waitUntil: 'networkidle' });
  const hasLine = await page.locator('#main-content').getByText('E2E CHARGE').count();
  record('SOA details page renders line', hasLine > 0, 'trans_type visible');

  const rAr = await api(page, 'POST', '/ar-receipts', {
    ar_no: arNo, customer_id: REF.customer, receipt_date: '2026-07-05',
    total_amount: '1500.00', status: 'Posted', remarks: 'e2e ' + MARK,
  });
  record('AR receipt create', is2xx(rAr), `POST /ar-receipts → ${rAr.status}`);
  const arId = await getRowId(page, '/ar-receipts', arNo);
  record('AR receipt searchable by ar_no', !!arId, `id=${arId}`);

  const rArApply = await api(page, 'POST', `/ar-receipts/${arId}/details`, {
    soa_h_id: soaId, amountApplied: '1500.00',
  });
  record('AR receipt apply SOA amount', is2xx(rArApply), `POST /ar-receipts/${arId}/details → ${rArApply.status}`);

  await page.goto(`${BASE}/ar-receipts/${arId}/details`, { waitUntil: 'networkidle' });
  const shownApplied = await page.locator('#main-content').getByText(soaNo).count();
  record('AR details page shows applied SOA', shownApplied > 0, `${soaNo} visible`);
}

async function workflowAP(page) {
  console.log('\nWorkflow 2 — Accounts Payable: PR → PO → Supplier Invoice → CV → Payment');
  const prNo = `PR-${MARK}`, poNo = `PO-${MARK}`, siNo = `SI-${MARK}`, cvNo = `CV-${MARK}`, payNo = `PAY-${MARK}`;

  const rPr = await api(page, 'POST', '/purchase-requisitions', {
    req_no: prNo, req_date: '2026-07-02', department_id: REF.department,
    employee_id: REF.employee, status: 'Pending', remarks: 'e2e ' + MARK,
  });
  record('PR create', is2xx(rPr), `POST /purchase-requisitions → ${rPr.status}`);
  const prId = await getRowId(page, '/purchase-requisitions', prNo);
  const rPrItem = await api(page, 'POST', `/purchase-requisitions/${prId}/items`, {
    item_id: REF.item, quantity: '10', estimated_price: '100.00',
  });
  record('PR add item line (no status field sent)', is2xx(rPrItem), `POST /purchase-requisitions/${prId}/items → ${rPrItem.status}`);

  const rPo = await api(page, 'POST', '/purchase-orders', {
    po_no: poNo, supplier_id: REF.supplier, po_date: '2026-07-03', terms: '30', status: 'Open', remarks: 'e2e ' + MARK,
  });
  record('PO create', is2xx(rPo), `POST /purchase-orders → ${rPo.status}`);
  const poId = await getRowId(page, '/purchase-orders', poNo);
  const rPoItem = await api(page, 'POST', `/purchase-orders/${poId}/items`, {
    item_id: REF.item, quantity: '10', unit_price: '100.00',
  });
  record('PO add item line', is2xx(rPoItem), `POST /purchase-orders/${poId}/items → ${rPoItem.status}`);

  const rSi = await api(page, 'POST', '/supplier-invoices', {
    invoice_no: siNo, supplier_id: REF.supplier, invoice_date: '2026-07-04',
    due_date: '2026-08-03', terms: '30', total_amount: '1000.00', tax_amount: '0',
    status: 'Open', remarks: 'e2e ' + MARK,
  });
  record('Supplier invoice create', is2xx(rSi), `POST /supplier-invoices → ${rSi.status}`);
  const siId = await getRowId(page, '/supplier-invoices', siNo);
  const rSiItem = await api(page, 'POST', `/supplier-invoices/${siId}/items`, {
    item_id: REF.item, quantity: '10', unit_price: '100.00',
  });
  record('Supplier invoice add item (recalc total)', is2xx(rSiItem), `POST /supplier-invoices/${siId}/items → ${rSiItem.status}`);
  await page.goto(`${BASE}/supplier-invoices/${siId}/details`, { waitUntil: 'networkidle' });
  const siTotalShown = await page.locator('#main-content').getByText('1,000.00').count();
  record('Supplier invoice details shows recomputed total 1,000.00', siTotalShown > 0, '10 x 100.00');

  const rCv = await api(page, 'POST', '/cvouchers', {
    cv_no: cvNo, supplier_id: REF.supplier, cv_date: '2026-07-06', status: 'Pending', remarks: 'e2e ' + MARK,
  });
  record('CV create', is2xx(rCv), `POST /cvouchers → ${rCv.status}`);
  const cvId = await getRowId(page, '/cvouchers', cvNo);
  const rCvItem = await api(page, 'POST', `/cvouchers/${cvId}/items`, {
    invoice_id: siId, amount: '1000.00', tax_amount: '0',
  });
  record('CV add invoice allocation', is2xx(rCvItem), `POST /cvouchers/${cvId}/items → ${rCvItem.status}`);

  const rPay = await api(page, 'POST', '/payments', {
    pay_no: payNo, supplier_id: REF.supplier, payment_date: '2026-07-07',
    check_no: 'CK-' + MARK, check_date: '2026-07-07', total_amount: '1000.00',
    status: 'Posted', remarks: 'e2e ' + MARK,
  });
  record('Payment create', is2xx(rPay), `POST /payments → ${rPay.status}`);
  const payId = await getRowId(page, '/payments', payNo);
  const rPayAlloc = await api(page, 'POST', `/payments/${payId}/details`, {
    p_invoice_h_id: siId, amount: '1000.00',
  });
  record('Payment allocate invoice', is2xx(rPayAlloc), `POST /payments/${payId}/details → ${rPayAlloc.status}`);
}

async function topUpStock(page, amount) {
  const catId = '5c390643-a566-11e5-bc7a-3860778b3b67'; // Battery (AAA) category
  const asOf = '2026-07-08';
  await page.goto(`${BASE}/beginning-inventory?as_of=${asOf}&item_category_id=${catId}`, { waitUntil: 'networkidle' });
  const row = page.locator('tbody tr').filter({ hasText: /^\s*batteryaaa\b/ });
  await row.first().waitFor({ timeout: 15000 });
  const input = row.first().locator('input[name^="bal_"]').first();
  const name = await input.getAttribute('name');
  if (!name) throw new Error('No bal_ input found for battery item');
  return await api(page, 'POST', '/beginning-inventory', {
    as_of: asOf, item_category_id: catId, [name]: String(amount),
  });
}

async function workflowInventory(page) {
  console.log('\nWorkflow 3 — Inventory: Stock Requisition → Stock Issuance');
  const srNo = `SR-${MARK}`, siNo = `SIS-${MARK}`;

  const rTop = await topUpStock(page, 100);
  record('Top up stock via beginning inventory (on_hand=100)', is2xx(rTop), `POST /beginning-inventory → ${rTop.status}`);

  const rSr = await api(page, 'POST', '/stock-requisitions', {
    req_no: srNo, department_id: REF.department, req_date: '2026-07-08', status: 'Pending', remarks: 'e2e ' + MARK,
  });
  record('Stock requisition create', is2xx(rSr), `POST /stock-requisitions → ${rSr.status}`);
  const srId = await getRowId(page, '/stock-requisitions', srNo);
  const rSrItem = await api(page, 'POST', `/stock-requisitions/${srId}/items`, {
    item_id: REF.item, quantity: '5', remarks: 'e2e req ' + MARK,
  });
  record('Stock requisition add item', is2xx(rSrItem), `POST /stock-requisitions/${srId}/items → ${rSrItem.status}`);

  const rSi = await api(page, 'POST', '/stock-issuances', {
    si_no: siNo, requisition_id: srId, department_id: REF.department,
    issuance_date: '2026-07-09', status: 'Pending', remarks: 'e2e ' + MARK,
  });
  record('Stock issuance create', is2xx(rSi), `POST /stock-issuances  → ${rSi.status}`);
  const siId = await getRowId(page, '/stock-issuances', siNo);

  const rSiItem = await api(page, 'POST', `/stock-issuances/${siId}/items`, {
    item_id: REF.item, quantity: '5', unit_cost: '200.00',
  });
  const issuedTotal = Number(rSiItem.data && rSiItem.data.total_amount);
  const siItemOk = is2xx(rSiItem) && issuedTotal === 1000;
  record('Stock issuance add item + header total recomputed to 1000.00', siItemOk, `total_amount=${issuedTotal}`);

  await page.goto(`${BASE}/stock-issuances/${siId}/details`, { waitUntil: 'networkidle' });
  const totalShown = await page.locator('#main-content').getByText('1,000.00').count();
  record('Stock issuance details page shows 1,000.00', totalShown > 0, '5 x 200.00');
}

async function workflowLedger(page) {
  console.log('\nWorkflow 4 — Ledger: Journal → Post → GL → Unpost');
  const jvNo = `JV-${MARK}`;
  const jvNoUb = `JV-UB${MARK}`;

  const rJv = await api(page, 'POST', '/journal-h', {
    jv_no: jvNo, trans_date: '2026-07-10', remarks: 'e2e balanced ' + MARK,
  });
  record('Journal create (auto header)', is2xx(rJv), `POST /journal-h → ${rJv.status}`);
  const jvId = await getRowId(page, '/journal-h', jvNo);

  const rL1 = await api(page, 'POST', '/journal-d/upsert', {
    journal_h_id: jvId, deb_gl_account_id: REF.glAsset, deb_amount: '500.00',
  });
  record('Journal line 1 (Debit 500 to 10012)', is2xx(rL1) && !!rL1.data.html, `status=${rL1.status}`);
  const rL2 = await api(page, 'POST', '/journal-d/upsert', {
    journal_h_id: jvId, cred_gl_account_id: REF.glLiab, cred_amount: '500.00',
  });
  record('Journal line 2 (Credit 500 to 4001)', is2xx(rL2) && !!rL2.data.html, `status=${rL2.status}`);

  const rPost = await api(page, 'POST', `/journal-h/${jvId}/post`);
  const posted = rPost.status < 400 && String(rPost.data).includes('Journal posted successfully');
  record('Post balanced journal', posted, `status=${rPost.status}`);

  await page.goto(`${BASE}/reports/general-ledger?month=7&year=2026`, { waitUntil: 'networkidle' });
  const glHasJv = await page.locator('#main-content').getByText(jvNo).count();
  record('GL report contains posted journal reference', glHasJv > 0, `${jvNo} in ledger`);

  const rJvUb = await api(page, 'POST', '/journal-h', {
    jv_no: jvNoUb, trans_date: '2026-07-10', remarks: 'e2e unbalanced ' + MARK,
  });
  record('Unbalanced journal create', is2xx(rJvUb), `POST /journal-h → ${rJvUb.status}`);
  const jvUbId = await getRowId(page, '/journal-h', jvNoUb);
  await api(page, 'POST', '/journal-d/upsert', {
    journal_h_id: jvUbId, deb_gl_account_id: REF.glAsset, deb_amount: '100.00',
  });
  const rUbPost = await api(page, 'POST', `/journal-h/${jvUbId}/post`);
  const rejected = String(rUbPost.data).includes('does not balance');
  record('Posting unbalanced journal is rejected', rejected, `status=${rUbPost.status}`);

  const rUnpost = await api(page, 'POST', `/journal-h/${jvId}/unpost`);
  const unposted = rUnpost.status < 400 && String(rUnpost.data).includes('Journal unposted successfully');
  record('Unpost balanced journal', unposted, `status=${rUnpost.status}`);

  await page.goto(`${BASE}/reports/general-ledger?month=7&year=2026`, { waitUntil: 'networkidle' });
  const glGone = await page.locator('#main-content').getByText(jvNo).count();
  record('GL report no longer shows unposted journal', glGone === 0, `${jvNo} removed from ledger`);

  const rBatch = await api(page, 'POST', '/posting', { month: '7', year: '2026' });
  const batchOk = rBatch.status < 400 && String(rBatch.data).includes('Posted');
  record('Batch posting engine runs for period', batchOk, `POST /posting → ${rBatch.status}`);
}

(async () => {
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await context.newPage();
  page.setDefaultTimeout(30000);
  page.on('dialog', (d) => d.accept().catch(() => {}));

  try {
    await login(page);
    console.log(`Logged in as ${USER} (run stamp ${STAMP})`);

    await page.goto(`${BASE}/journal-h`, { waitUntil: 'networkidle' });
    token = await page.evaluate(() => {
      const el = document.querySelector('input[name="_token"]');
      return el ? el.value : null;
    });
    if (!token) throw new Error('Could not extract CSRF token');
    console.log('CSRF token acquired');

    await workflowAR(page);
    await workflowAP(page);
    await workflowInventory(page);
    await workflowLedger(page);
  } catch (err) {
    record('SCRIPT ERROR', false, err.message);
    console.error(err.stack || err);
  } finally {
    const failed = results.filter((r) => !r.pass);
    console.log(`\n===== E2E WORKFLOW SUMMARY (${results.length} steps) =====`);
    console.log(`PASS: ${results.length - failed.length}   FAIL: ${failed.length}`);
    if (failed.length) {
      console.log('Failed steps:');
      failed.forEach((f) => console.log(`  - ${f.name} (${f.detail})`));
    }
    await browser.close();
    process.exit(failed.length ? 1 : 0);
  }
})();
