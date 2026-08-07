# UX Consistency Audit

Date: 2026-07-30

## Summary

The app is a Laravel Blade ERP, not a React/shadcn UI. The consistency pass keeps existing controllers, routes, validation, permissions, and business logic intact while adding a shared CRUD interaction layer.

Implemented global standards:

- Create, Edit, View, Details links from simple CRUD list/table pages open in a reusable modal.
- Delete forms on list pages use a reusable confirmation dialog instead of browser `confirm()`.
- Delete requests are submitted with `fetch()` and refresh the current list region without a full page reload.
- Modal close behavior is consistent: X button, backdrop click, Escape key, background scroll lock.
- Focus returns to the triggering element after modal/dialog close.
- Modal loading state and toast notifications are standardized.
- Data table rows, action columns, action buttons, spacing, hover states, and destructive actions are normalized with shared CSS.

## Simple CRUD Covered By Modal Layer

These modules have create/edit/view/details links that are now handled by the global modal interceptor when opened from a list/table:

- `users`
- `login-types`
- `customers`
- `suppliers`
- `items`
- `item-categories`
- `fixed-assets`
- `employees`
- `positions`
- `departments`
- `cost-centers`
- `expense-items`
- `payment-items`
- `customer-tax-types`
- `supplier-tax-types`
- `docs-setup`
- `rates`
- `transportation-vehicles`
- `gl-expense-categories`
- `course-categories`
- `accounting-course-categories`
- `bank-accounts`
- `bank-recon`

Direct URLs remain valid for bookmarking, browser refreshes, and fallback access.

## Intentionally Kept As Full Pages

These modules should remain full pages for now because they are transactional workspaces, reports, or multi-step workflows:

- `reports`: report filters, exports, printable layouts, and bookmarked report states.
- `posting`: accounting operation workflow with explicit posting/reposting actions.
- `beginning-inventory`: bulk selection and batch update/delete workflow.
- `journal-h`: journal detail lines and posting state make edit pages workspace-like.
- `purchase-orders`: header plus item lines, item deletion, details view, and purchasing workflow.
- `purchase-requisitions`: header plus item-line management.
- `stock-requisitions`: header plus item-line management.
- `stock-issuances`: creation redirects to edit so users can add items; this is multi-step.
- `cvouchers`: status updates and item-line actions.
- `payments`: payment detail workflow remains full-page; row delete now uses the shared confirmation dialog.
- `ar-receipts`: receipt details are transactional and may be printed/referenced.
- `statements`: statement details and edit flow are document-like.
- `supplier-invoices`: invoice workflow.
- `acknowledgement-receipts`: receipt/document workflow.
- `books`, `courses`, `training-materials`: include show/download/file-oriented behavior; eligible for a later targeted conversion, but not a safe blanket conversion.

## Remaining Pages That Could Become Modals Later

These are candidates after their forms/details are reviewed module-by-module:

- `books/create`, `books/edit`, `books/show`
- `courses/create`, `courses/edit`, `courses/show`
- `training-materials/create`, `training-materials/edit`, `training-materials/show`
- `acknowledgement-receipts/create`, `acknowledgement-receipts/edit`, `acknowledgement-receipts/show`
- `ar-receipts/create`, `ar-receipts/edit`, `ar-receipts/details`
- `payments/create`, `payments/edit`, `payments/show`

They remain full pages because they are more likely to need larger layouts, print/file actions, or future wizard behavior.

## Duplicate CRUD Implementations Found

- Many index pages have hand-authored action cells with inconsistent link/button classes.
- Delete confirmation appeared in several forms via inline `onsubmit="return confirm(...)"`.
- Some delete actions used `onclick="return confirm(...)"` on the button instead of form-level confirmation.
- `payments/index.blade.php` had a bespoke delete modal implementation; it was replaced with the shared delete dialog pattern.
- Form pages use inconsistent containers: `space-y-6`, `bg-white rounded-lg shadow p-6`, `rounded-xl border border-slate-800 bg-slate-950/60 p-5`, and `max-w-2xl`.
- Several resource modules duplicate create/edit/show Blade files instead of extracting `_form.blade.php`; some modules already have `_form.blade.php`, but the pattern is not universal.

## UI Inconsistencies Found

- Button styles vary between indigo, blue, sky, green, slate, and text-only links.
- Action buttons vary between plain links, rounded pills, and underlined text.
- Table headers vary between dark slate, gray, and sky treatments.
- Some action columns are right-aligned; some use left-aligned action headers.
- Some pages use `px-4 py-3`, others `px-5 py-3`, `px-6 py-4`, or unstyled table spacing.
- Some modules use dark form panels while the app shell has moved to a light ERP style.
- Modal-size behavior was previously absent because create/edit/show pages were standalone pages.
- Native browser confirmations were visually inconsistent and blocked custom focus handling.

## Improvements Applied

- Added shared `CreateModal`, `EditModal`, and `ViewModal` classes.
- Added a reusable delete confirmation dialog.
- Added modal loading overlay.
- Added success/error toast styling.
- Added focus restoration after modal/dialog close.
- Added Escape handling for CRUD and delete dialogs.
- Added background scroll lock.
- Added partial list refresh after modal save/delete.
- Added global table/action normalization CSS.
- Added embedded modal layout mode with hidden app header/footer via `?modal=1`.

## Technical Debt Remaining

- The app still has many duplicated Blade form structures. Best next step is extracting reusable `_form.blade.php` partials for every resource.
- Controllers still redirect after create/update/delete. The modal layer adapts to those redirects, but JSON responses would be cleaner long term.
- Sorting is not consistently implemented across modules, so the refresh layer preserves the current URL and scroll position but cannot preserve nonexistent client-side sort state.
- Inline `onclick` delete confirmations remain in markup in some files; the capture-phase global delete handler bypasses them on list pages, but removing them from Blade would be cleaner.
- Complex transactional edit pages still contain line-item delete buttons and workflow-specific actions that should be reviewed before AJAX conversion.
- This project currently lacks built Vite assets and `node_modules`; public CSS/JS files are loaded directly so the UX works immediately.
