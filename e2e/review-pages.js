const { chromium, BASE, login, attachWatchers, checkLayout, summarize } = require('./helpers');

const VIEWPORTS = [
  { name: 'desktop', width: 1440, height: 900 },
  { name: 'tablet', width: 768, height: 1024 },
  { name: 'mobile', width: 390, height: 844 },
];

const IDS = {
  statements: '5a42eea8-44de-4c06-a3a5-03b851cc5d42',
  payments: '000070d8-e2c0-11eb-9a06-484d7eeed72b',
  arReceipts: '818a836c-c736-4c2e-9fa6-ef8058fa6e4a',
  ackReceipts: '9fc65436-2ba3-4ae3-8c89-3ec66875bbb0',
  supplierInvoices: '6a3baa38-8bf9-4f82-844a-97c571bd2113',
  purchaseRequisitions: '0013e4b1-e134-11e5-9f42-3860778b3b67',
  purchaseOrders: '3f23c6ee-2e53-4f57-b302-5bc4285e00cc',
  cvouchers: '63e2ef77-b910-461e-84e4-96f1d8855196',
  stockRequisitions: '437b69f1-12f4-4b9d-b752-8cc8e4cc257d',
  stockIssuances: '6d24d5c8-05ff-46b2-ab32-0d5424c06846',
  journalH: '031b4856-f571-4ea3-81e1-0be72f20089f',
};

const PAGES = [
  { name: 'dashboard', views: ['/'] },
  { name: 'statements', views: ['/statements', '/statements/create', `/statements/${IDS.statements}/edit`, `/statements/${IDS.statements}`] },
  { name: 'payments', views: ['/payments', '/payments/create', `/payments/${IDS.payments}/edit`, `/payments/${IDS.payments}`] },
  { name: 'ar-receipts', views: ['/ar-receipts', '/ar-receipts/create', `/ar-receipts/${IDS.arReceipts}/edit`, `/ar-receipts/${IDS.arReceipts}/details`] },
  { name: 'acknowledgement-receipts', views: ['/acknowledgement-receipts', '/acknowledgement-receipts/create', `/acknowledgement-receipts/${IDS.ackReceipts}/edit`, `/acknowledgement-receipts/${IDS.ackReceipts}`] },
  { name: 'supplier-invoices', views: ['/supplier-invoices', '/supplier-invoices/create', `/supplier-invoices/${IDS.supplierInvoices}/edit`, `/supplier-invoices/${IDS.supplierInvoices}/details`] },
  { name: 'purchase-requisitions', views: ['/purchase-requisitions', '/purchase-requisitions/create', `/purchase-requisitions/${IDS.purchaseRequisitions}/edit`, `/purchase-requisitions/${IDS.purchaseRequisitions}`] },
  { name: 'purchase-orders', views: ['/purchase-orders', '/purchase-orders/create', `/purchase-orders/${IDS.purchaseOrders}/edit`, `/purchase-orders/${IDS.purchaseOrders}/details`] },
  { name: 'cvouchers', views: ['/cvouchers', '/cvouchers/create', `/cvouchers/${IDS.cvouchers}/edit`, `/cvouchers/${IDS.cvouchers}`] },
  { name: 'stock-requisitions', views: ['/stock-requisitions', '/stock-requisitions/create', `/stock-requisitions/${IDS.stockRequisitions}/edit`, `/stock-requisitions/${IDS.stockRequisitions}/details`] },
  { name: 'stock-issuances', views: ['/stock-issuances', '/stock-issuances/create', `/stock-issuances/${IDS.stockIssuances}/edit`, `/stock-issuances/${IDS.stockIssuances}/details`] },
  { name: 'beginning-inventory', views: ['/beginning-inventory'] },
  { name: 'journal-h', views: ['/journal-h', '/journal-h/create', `/journal-h/${IDS.journalH}/edit`, `/journal-h/${IDS.journalH}/details`] },
  { name: 'reports-general-ledger', views: ['/reports/general-ledger'] },
  { name: 'reports-index', views: ['/reports'] },
  { name: 'posting', views: ['/posting'] },
];

(async () => {
  const browser = await chromium.launch({ headless: true });
  const results = [];
  for (const vp of VIEWPORTS) {
    const context = await browser.newContext({ viewport: { width: vp.width, height: vp.height } });
    const page = await context.newPage();
    await login(page);
    for (const p of PAGES) {
      for (const view of p.views) {
        const issues = attachWatchers(page);
        const url = `${BASE}${view}`;
        const started = Date.now();
        let status = 0;
        try {
          const resp = await page.goto(url, { waitUntil: 'networkidle', timeout: 30000 });
          status = resp ? resp.status() : 0;
          await page.waitForTimeout(400);
        } catch (e) {
          issues.pageErrors.push({ message: `navigation: ${e.message}`, stack: '' });
        }
        const layout = await checkLayout(page);
        const sum = summarize(issues);
        results.push({
          viewport: vp.name,
          page: p.name,
          url: view,
          httpStatus: status,
          httpErrors: sum.httpErrors,
          http4xx: sum.http4xx,
          failedRequests: sum.failedRequests,
          consoleErrors: sum.consoleErrors,
          consoleWarnings: sum.consoleWarnings,
          pageErrors: sum.pageErrors,
          layout,
          loadMs: Date.now() - started,
        });
      }
    }
    await context.close();
  }

  const fs = require('fs');
  fs.mkdirSync('report', { recursive: true });
  fs.writeFileSync('report/frontend.json', JSON.stringify(results, null, 2));

  const problems = results.filter((r) => r.httpErrors.length || r.failedRequests.length || r.consoleErrors.length || r.pageErrors.length || r.layout.horizontalOverflow || r.httpStatus >= 400);
  console.log(`\n=== FRONTEND REVIEW SUMMARY ===`);
  console.log(`Total page loads checked: ${results.length}`);
  console.log(`Pages with problems: ${problems.length}`);
  for (const r of problems) {
    console.log(`\n[${r.viewport}] ${r.page} ${r.url} -> HTTP ${r.httpStatus}`);
    if (r.httpErrors.length) console.log(`  5xx: ${JSON.stringify(r.httpErrors)}`);
    if (r.http4xx.length) console.log(`  4xx: ${JSON.stringify(r.http4xx)}`);
    if (r.failedRequests.length) console.log(`  failed reqs: ${JSON.stringify(r.failedRequests)}`);
    if (r.consoleErrors.length) console.log(`  console errors: ${r.consoleErrors.map((c) => c.text).join(' | ')}`);
    if (r.pageErrors.length) console.log(`  page errors: ${r.pageErrors.map((e) => e.message).join(' | ')}`);
    if (r.layout.horizontalOverflow) console.log(`  horizontal overflow: scrollW=${r.layout.bodyScrollWidth} vs viewport=${r.layout.viewportWidth}`);
  }
  await browser.close();
})();
