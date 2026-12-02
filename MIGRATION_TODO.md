# Tailwind UI Migration — Full Process & TODO

> **Repo:** https://github.com/Bulchaa/stockmngmt.git (`main`)
> **Stack:** CodeIgniter 3 (PHP) + local Tailwind CSS 3.4 build (no CDN)
> **Status legend:** `[ ]` pending · `[x]` done · `[~]` in progress
> **Update this file as you complete items — it is the single source of truth for the migration.**

---

## 0. Where we are today (audit snapshot)

| Layer | Status |
|---|---|
| Tailwind pipeline: `tailwind.config.js`, `package.json`, local build | ✅ done |
| Design tokens: brand palette, `shadow-card`, Inter font, animations | ✅ done |
| App shell: `templates/header.php`, `side_menubar.php`, `header_menu.php`, `footer.php` | ✅ done |
| `login.php`, `dashboard.php` | ✅ done |
| **45 content views under `application/views/**`** | ✅ all converted (Phase 2 complete) |
| Bootstrap 3 CSS + ~15 legacy plugin CSS/JS in `header.php` | ⚠️ still required by legacy views |
| Compat layer in `assets/css/tailwind.src.css` (~1,000 lines) | ⚠️ crutch — must shrink to ~0 at the end |

**Why the compat layer matters:** legacy views still emit `.box`, `.btn`, `.row`, `.col-md-6`,
`.alert`, `.form-group`… The compat layer restyles those with Tailwind so pages look modern *today*.
Every converted view removes one dependency on it. The migration is finished when the compat layer
can be deleted with no visual change.

---

## 1. Ground rules (read before touching anything)

- [ ] **Never hand-edit `assets/css/tailwind.css`** (it is generated + minified).
      Rebuild with `npm run build:css`, or `npm run watch:css` while working.
- [ ] Edit styles only in `assets/css/tailwind.src.css` (tokens → `tailwind.config.js`).
- [ ] **Tailwind cannot see dynamic class strings** built in PHP/JS.
      If a class is composed at runtime (e.g. `class="btn btn-<?= $type ?>"`), add it to
      `safelist` in `tailwind.config.js`.
- [ ] Keep PHP logic, routes, permission checks and AJAX payloads **byte-identical**.
      This migration changes markup only (until Part 3).
- [ ] **Commit after each module**, not at the end:
      `git add -A && git commit -m "Migrate <module> views to Tailwind"`
- [ ] Verify each page at desktop **and** mobile width (sidebar collapses below 1024px).
- [ ] Preserve every `id` (`#manageTable`, `#messages`, `#brandNav`…) — the JS depends on them.

### Useful commands

```bash
npm install              # once
npm run watch:css        # rebuild on change (use while editing views)
npm run build:css        # final production build
git push origin main
```

---

## 2. Class mapping cheat sheet (apply to every view)

| Legacy markup | Tailwind replacement |
|---|---|
| `<div class="content-wrapper">` | keep (component class already defined) |
| `<section class="content-header">` + `<h1>Manage<small>Brands</small></h1>` + breadcrumb | keep, or simplify to `flex items-center justify-between` title + action slot |
| `<section class="content">` | keep (`px-4 sm:px-6 lg:px-8 pb-10`) |
| `<div class="row"><div class="col-md-12">` | `<div class="grid grid-cols-12 gap-5"><div class="col-span-12">` |
| `.col-md-6` | `col-span-12 md:col-span-6` |
| `<div class="box">` | `<div class="mb-5 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">` |
| `.box-header > .box-title` | `flex items-center justify-between border-b border-slate-100 px-5 py-4` + `text-base font-bold text-slate-800` |
| `.box-body` | `p-5` |
| `.btn .btn-primary` | `inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:-translate-y-0.5` |
| `.btn .btn-default` | `rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50` |
| `.btn .btn-danger` | rose-gradient button |
| `.alert .alert-success` | `flex items-start justify-between gap-3 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200` |
| `.alert .alert-error` / `alert-warning` | rose / amber variant of the same |
| `<div class="form-group">` + `<label>` | `mb-4` (or `space-y-4` on container) + `mb-1.5 block text-sm font-semibold text-slate-700` |
| `.form-control` | `block w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm shadow-sm outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10` |
| `.table.table-bordered.table-striped` | `w-full text-sm` + `thead` cells `bg-slate-50 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500` + rows `border-b border-slate-100 hover:bg-slate-50/60` |
| `.help-block` / `.text-danger` | `mt-1 block text-xs text-rose-600` |
| `.close` (× button in alerts/modals) | `text-current/60 hover:text-current focus:outline-none` |
| `<i class="fa fa-*">` | keep Font Awesome (loaded in `header.php`) |
| modal `data-toggle="modal" data-target="#x"` | keep **until Phase 3**, then switch to `data-modal-open="#x"` |

> **Shortcut:** the component classes already defined in `tailwind.src.css`
> (`.box`, `.btn`, `.form-control`, `.table`, `.alert`, `.modal`…) are already modern Tailwind.
> Converted views may keep those *semantic* classes — what must go is the raw
> AdminLTE/Bootstrap-era markup patterns (`.content-header` breadcrumb blocks, `.row/.col-*`,
> `.small-box`, `glyphicon`, inline JS-generated `.alert` strings) and the dead wrappers.

---

## 3. Phase 1 — Shared partials (the multiplier) ✅ DONE

Created in `application/views/templates/partials/` (all `php -l` clean):

- [x] `page_start.php` — content wrapper + page header (eyebrow, title, `<small>`, description, breadcrumb, action slot) + flash + `#messages` AJAX slot
- [x] `page_end.php` — closes the content wrapper
- [x] `flash.php` — flashdata success/error/warning/info → Tailwind alerts (auto-faded by footer JS)
- [x] `card_head.php` — card title + subtitle + optional count badge + right-side action
- [x] `form_field.php` — label + input/select/textarea + help + error, driven by one `$ff` config array
- [x] `empty_state.php` — icon + title + text + CTA for empty tables
- [x] `pagination.php` — wraps CI3 `create_links()` output
- [x] ~~`buttons.php`~~ → covered by the existing `.btn .btn-primary/.btn-default/.btn-danger` component classes
- [x] Usage documented in each partial's docblock

**Verified:** all 62 views pass `php -l`; pages render 200 with no PHP warnings/notices.

**Partial usage example (target):**

```php
<?php $this->load->view('templates/partials/page_start', [
  'page_title' => 'Manage Brands',
  'breadcrumb' => ['Home' => base_url(), 'Brands' => null],
  'action' => in_array('createBrand', $user_permission)
    ? '<button class="btn btn-primary" data-toggle="modal" data-target="#addBrandModal">Add Brand</button>' : '',
]); ?>

<?php $this->load->view('templates/partials/flash'); ?>

<div class="box">
  <div class="box-header"><h3 class="box-title">Manage Brands</h3></div>
  <div class="box-body">
    <table id="manageTable" class="table">…</table>
  </div>
</div>

<?php $this->load->view('templates/partials/page_end'); ?>
```

---

## 4. Phase 2 — Convert views, module by module (easy → hard)

For every view: markup only, keep all `id`s/PHP/JS intact, rebuild CSS, eyeball desktop + mobile,
then `git commit`.

### 4a. Simple CRUD (one table + modal pattern) ✅ DONE — all converted & verified
- [x] `brands/index.php`  ← **pattern setter** (partial-based head + card + page_end)
- [x] `category/index.php`
- [x] `stores/index.php`
- [x] `banks/index.php`
- [x] `attributes/index.php`
- [x] `attributes/addvalue.php` (+ null-safe guards on `$attribute_data`)
- [x] `sms/index.php`
- [x] **Commit:** `Migrate simple CRUD module views to Tailwind`

**Conversion recipe used (apply to all remaining views):**
1. Replace the `<div class="content-wrapper">…breadcrumb…` block with `$this->load->view('templates/partials/page_start', …)`
2. Delete the inline flashdata blocks (the partial renders them)
3. Delete `.row` / `.col-md-12` wrappers and the `#messages` div (the partial renders them)
4. Move the "Add …" button into `pt_action` (page header, right side)
5. Add `$this->load->view('templates/partials/card_head', …)` inside the `.box`
6. Close with `$this->load->view('templates/partials/page_end');`
7. Leave modals + JS **untouched** (only swap `glyphicon-*` icons for `fa fa-*`)

### 4b. Users & access control ✅ DONE — all converted & verified
- [x] `users/index.php` (server-rendered table, count badge in card head)
- [x] `users/create.php` (+ explicit form action, styled validation errors, `type="password"`)
- [x] `users/edit.php` (+ explicit form action, styled validation errors, `type="password"`)
- [x] `users/delete.php` (confirmation card with danger/cancel buttons)
- [x] `users/profile.php`
- [x] `users/setting.php` (+ styled validation errors, `type="password"`)
- [x] `groups/index.php`
- [x] `groups/create.php` (+ explicit form action, styled validation errors)
- [x] `groups/edit.php` (+ explicit form action — targets `groups/edit/<id>`; there is **no**
      `Groups::update()` method, so the old empty `action` was relying on the current URL)
- [x] `groups/delete.php` (confirmation card)
- [x] `page_end.php` bug fix: was missing the `</div>` closing `page-body` → **+1 unclosed div on
      every converted page**; now all pages report a balanced `<div>` count (delta 0)
- [x] Bonus: `customers/setting.php` password field switched to `type="password"`
- [x] **Commit:** `Migrate users & groups views to Tailwind`

**Verification:** 30-page crawl (converted + shell + still-legacy) → 28 clean, 0 PHP issues on all
converted pages, div balance 0, validation-error styling confirmed by POSTing empty forms.

**Known pre-existing issues found (NOT caused by the migration) — fix when their phase arrives:**
- [ ] `products/create.php` — one extra `</div>` in legacy markup (delta −1) → fix in **4d**
- [x] `reports/sales.php:191` — `foreach ($total …)` on null when no sales data exist → **fixed in 4f**

### 4c. Customers ✅ DONE — all converted & verified
- [x] `customers/index.php` (server-rendered table, Add Customer gated by `createCustomer`,
      moved into `pt_action`)
- [x] `customers/create.php` (+ explicit form action, styled validation errors)
- [x] `customers/edit.php` (+ explicit form action → `customers/edit/<id>` — the old empty action
      relied on the current URL; styled validation errors; fixed copy-pasted `#mainUserNav` /
      `#manageUserNav` → `#mainCustomerNav` / `#manageCustomerNav`)
- [x] `customers/delete.php` (confirmation card; form action corrected from `users/delete/<id>`
      → `customers/delete/<id>`, cancel → `customers`; fixed copy-pasted user nav IDs)
- [x] `customers/profile.php`
- [x] `customers/setting.php` (+ styled validation errors, `type="password"` already applied in 4b)
- [x] **Bonus — `</form>` bug fix across 4b:** the 4b form-mode splice dropped the closing
      `</form>` tag on `users/{create,edit,setting}` and `groups/{create,edit}` (div-balance
      could not catch it). Re-inserted on all 5; `tail_box.php` now emits `</form>` so future
      form splices are correct. App-wide `<form>`/`</form>` balance verified = 0 delta.
- [x] **Commit:** `Migrate customers views to Tailwind`

**Verification:** 6 customer pages + 2 POST validation checks → all clean, div balance 0,
form balance 0, styled errors confirmed, `customers/edit/1` posts to the correct URL.
Full 30-page regression crawl → 28 clean (2 known pre-existing issues in untouched legacy views).

**Pre-existing issues discovered in 4c (NOT caused by the migration):**
- [ ] **Permission data gap:** `stock.sql` seeds the Administrator group with 56 permissions but
      **zero customer permissions** (`viewCustomer`/`createCustomer`/`updateCustomer`/
      `deleteCustomer` are absent), so `Customers::index()` and `Customers::edit()` redirected
      every user to the dashboard before rendering. The group editor already offers these
      checkboxes. Worked around locally by granting all 4 to group 1 (60 perms now) —
      **add the 4 customer permissions to `stock.sql`** so fresh installs work → Part 3
- [ ] `Customers::create()` checks `createUser` and `Customers::delete()` checks `deleteUser`
      instead of `createCustomer`/`deleteCustomer` (copy-paste from Users controller) → Part 3
- [ ] `Customers::delete()` renders the **`users/delete`** view and calls
      `model_users->delete()` — which deletes from the `users` table, not `customer`.
      `Model_customers::delete()` exists but also deletes from `users` (wrong table).
      `customers/{delete,profile,setting}.php` are therefore dead views (controller renders
      the `users/*` equivalents) — converted anyway so they are ready when the controller is
      fixed → Part 3
- [ ] `Customers::profile()` / `Customers::setting()` render `users/profile` / `users/setting`
      (same copy-paste pattern) → Part 3
- [ ] `customers/index.php` delete link → `customers/delete/<id>` requires `deleteCustomer`, but
      the controller requires `deleteUser` → mismatch → Part 3

### 4d. Products (image upload, attributes, selects) ✅ DONE — all converted & verified
- [x] `products/index.php` (AJAX DataTable `#manageTable`, remove modal + `removeFunc()` JS kept
      byte-identical, Add Product gated by `createProduct` in `pt_action`)
- [x] `products/create.php` (+ explicit form action → `products/create` — the old action was
      `<?php base_url('users/create') ?>` with **no `echo`**, i.e. copy-pasted from Users and
      silently empty; styled validation errors)
- [x] `products/edit.php` (+ explicit form action → `products/update/<id>` — old action was
      `<?php base_url('product/update') ?>`, also missing `echo` **and** the wrong path and no
      id; it only worked because an empty action posts to the current URL. Styled validation
      errors; fixed copy-pasted Back link `users/` → `products/`)
- [x] **Bug fix — extra `</div>` in `create.php`** (the known pre-existing delta −1):
      `<div class="form-group"></div>` closed immediately, orphaning the following `</div>`.
      Now delta 0.
- [x] **Bug fix — 500 on missing product:** `Products::update()` rendered the edit view with
      `null` `$product_data` when the id did not exist → `in_array(null)` fatal. Added a null
      guard that redirects to the product list with an error flash.
- [x] `glyphicon-*` → `fa fa-*` in the fileinput/JS strings (`tag`, `folder-open`, `remove`,
      `ok-sign`, `exclamation-sign`)
- [x] **Commit:** `Migrate products views to Tailwind`

**Verification:** 3 product pages + AJAX endpoint (`fetchProductData` → valid JSON) + 3 POST
validation checks → all clean; real product `update/5` renders with correct action and div/form
balance 0; nonexistent id now redirects instead of crashing.
Full 30-page regression crawl → **29 clean** (only `reports/sales` remains — known 4f item).

**Pre-existing issues discovered in 4d (NOT caused by the migration):**
- [ ] `products/index.php` image column renders a broken URL — the DB `image` column literally
      contains `<p>You did not select a file to upload.</p>` (a CI upload error string was saved
      as the filename by `upload_image()`), so `<img src="…/<p>You did not…</p>">` is emitted →
      **data + upload-path fix in Part 3**
- [ ] `products/{create,edit}.php` use `$_FILES['product_image']['size']` without
      `isset()` — PHP notice when no file is chosen → guard in **Part 3**

### 4e. Orders (largest / most complex) ✅ DONE — all 11 converted & verified
- [x] **Structure note:** all four `*_1` files are **LIVE**, not dead — `Orders::in()` renders
      `index_1`, `create1()` → `create_1`, `update1()` → `edit_1`, `payment1()` → `payment_1`,
      and the side menu links `orders/create1` ("Add Organization Order") and `orders/in`
      ("Organization Orders"). All 11 views were converted.
- [x] `orders/index.php` + `orders/index_1.php` (part mode; AJAX DataTable `#manageTable`,
      remove modal + `removeFunc()` kept byte-identical; Add buttons moved into `pt_action`)
- [x] `orders/create.php` / `create_1.php` (form mode; fileinput + row/total JS untouched)
- [x] `orders/edit.php` / `edit_1.php` (form mode)
- [x] `orders/payment.php` / `payment_1.php` (form mode)
- [x] `orders/process_edit.php` (form mode)
- [x] `orders/process.php` / `processByDate.php` (**custom splice** — the date-filter box in the
      card header is preserved verbatim between `page_start` and the table card; flash +
      `#messages` now come from `page_start`)
- [x] **Bug fix — broken form actions** (all had `<?php base_url(...) ?>` with **no `echo`**,
      i.e. silently empty; worked only because an empty action posts to the current URL):
      `create` → `orders/create`, `create_1` → `orders/create1`,
      `edit` → `orders/update/<id>` (was `orders/create`!), `edit_1` → `orders/update1/<id>`
      (was `orders/create`!), `payment` → `orders/payment/<id>`, `payment_1` → `orders/payment1/<id>`,
      `process_edit` → `orders/process_update/<id>` — all with explicit ids
- [x] **Bug fix — `orders/process2` 404:** the process page's "Filter By Date" form posted to
      `orders/process2`, which does not exist. Action now → `orders/process`.
      (Filter is still **cosmetic** — see pre-existing list below.)
- [x] **Bug fix — 500/warnings on missing order:** `update`, `update1`, `payment`, `payment1`,
      `process_update` rendered with `null` order data for nonexistent/mismatched ids
      (23 PHP warnings). Added null guards (flash + redirect) like the Products fix.
      `orders/update/999` now redirects instead of rendering a broken page.
- [x] **Bug fix — customer lookup on `process_edit`:** `getCustomerData($order_data['order']
      ['customer_name'])` — regular orders store the customer **name** (free-text input) but the
      model looks up by **id**, so it returned null → 3 inline warnings + empty fields. Added a
      fallback to the order's own `customer_name`/`customer_phone`. Same guard applied to
      `edit_1`/`payment_1` (org orders store an id, but the same crash happens if the customer
      row was deleted).
- [x] **Bug fix — copy-paste nav/links/titles:** `payment.php` highlighted `#manageOOrdersNav`
      (org list) → `#manageOrdersNav`; `index_1` "Add Order" button linked to the regular
      `orders/create` → `orders/create1`; `payment_1` card title "Edit Order" → "Add Payments";
      `create_1` card title → "Add Organization Order"
- [x] All 7 form views: styled `validation_errors()`; `glyphicon-*` → `fa fa-*` (14 occurrences
      across 7 files: `ok-sign`, `exclamation-sign`, `tag`)
- [x] **Commit:** `Migrate orders views to Tailwind`

**Verification:** 10 reachable order pages (real ids: regular `20`, org `21`) + 3 AJAX endpoints
(`fetchOrdersData`, `fetchOrdersData1`, `fetchOrdersProcess` → all valid JSON) + 4 POST
validation checks (styled errors + correct action) + missing-id redirect → **all 20 checks
passed**; every file `php -l` clean with div/form/section delta 0.
Full regression crawl → **41 of 42 clean** (only `reports/sales` remains — known 4f item).

**Pre-existing issues discovered in 4e (NOT caused by the migration):**
- [ ] **Date filter is cosmetic:** `orders/process` now accepts the POST (no more 404) and the
      selected dates stick in the inputs, but the table loads via AJAX `fetchOrdersProcess`
      which **ignores dates**; `Model_orders::getOrdersProcessByDate()` exists but is never
      called by any controller → **wire the filter in Part 3**
- [ ] `orders/processByDate.php` is a **dead view** (no controller method renders it; only
      `process()` renders `orders/process`) and it references a nonexistent AJAX endpoint
      `orders/fetchOrdersProcessbyDate` → **dead-file decision in Part 3** (convert-and-wire,
      or delete)
- [x] `sales.php:185` uses the same `getCustomerData(customer_name)` lookup pattern → **fixed in 4f**
- [ ] `Model_customers::delete()` still deletes from the `users` table (see 4c) — affects the
      customer lookup above → **Part 3**
- [ ] `Orders::process_update()` success/error redirects to `orders/process/<id>`, but
      `process()` takes no argument (extra segment is ignored) — harmless redirect to the list →
      cosmetic cleanup in **Part 3**

### 4f. Reports & configuration ✅ DONE — all converted & verified
- [x] `reports/index.php` (year-filter card + chart card + data table card; ChartJS block untouched)
- [x] `reports/sales.php` (**custom splice** — date filter card, summary card with the 3 `info-box`
      KPIs, dynamic "From … to …" results card; flash + `#messages` now come from `page_start`;
      stray `</tr>` after the loop fixed so each row is properly closed)
- [x] `configuration/index.php` (tab shell kept — Bootstrap tabs + all JS byte-identical)
- [x] `configuration/partials/company.php` (2-col → `grid md:grid-cols-2`, SMS row → 3-col grid,
      `#cfg_test_sms_fields` → `grid md:grid-cols-12` with col spans; unique `cfg_*` ids + label `for`)
- [x] `configuration/partials/banks.php` (Add button moved into `card_head` action; `#cfg_bank_messages`
      + all 3 modals untouched)
- [x] `configuration/partials/printer.php` / `paper.php` (row/col → grid, label `for` attributes)
- [x] `company/index.php` (+ explicit form action → `company` — old action was
      `<?php base_url('company/update') ?>` with **no `echo`** *and* a nonexistent `update()` method;
      it only worked because an empty action posts to the current URL. Styled `validation_errors()`;
      duplicate `address`/`phone`/`country` ids on the social inputs → `website`/`facebook`/`telegram`;
      nested `.row`/`.col-md-*` → Tailwind grid)
- [x] **Bug fix — `reports/sales.php` date filter404:** the form posted to `report/sales` (no such
      controller; route is `reports/sales`) → every "Filter By Date" click was a 404. Action now →
      `reports/sales`, and the filter genuinely works (verified by POST).
- [x] **Bug fix — `foreach ($total …)` on null** (the known 4b item) + the `getCustomerData` /
      `getOrdersData` null lookups (the known 4e item): all three KPI sums and both customer-name
      lookups are now guarded, and `$customer` / `$paid_types` / `$paid_status` are initialised so
      unmatched codes no longer emit undefined-variable warnings.
- [x] **Commit:** `Migrate reports & configuration views to Tailwind`

**Verification:** 22-page crawl (converted + shell + still-legacy) → all clean except `sms`
(wrong URL — the real route is `orders/sms_log`, which renders 200 / div delta 0); 0 PHP
warnings on every converted page; div + form balance 0 everywhere; `reports/sales` POST filter
renders the date-range title; `reports` year POST OK; `company` form action now posts to
`company`; `npm run build:css` clean.

**Pre-existing issues discovered in 4f (NOT caused by the migration):**
- [x] ~~`reports/sales.php` `foreach ($total …)` on null~~ → **fixed above**
- [x] ~~`reports/sales.php` customer lookup on null~~ → **fixed above**
- [x] ~~**Leftover from 4a:** `glyphicon glyphicon-*` strings in the inline AJAX alert JS of
      `category`, `stores`, `banks`, `attributes/{index,addvalue}` (30 occurrences) and 5
      `<i class="glyphicon …">` icons in `templates/side_menubar.php`~~ → **swapped to `fa fa-*`
      (`check-circle` / `exclamation-triangle`, sidebar: `tags`, `plus-circle`, `envelope`,
      `bar-chart`, `sign-out`); `header.php` comment updated. `Select-String glyphicon` over
      `application/views` now returns 0, and the rendered HTML of 10 pages contains no
      `glyphicon`.**

### 4g. Finish & shell leftovers ✅ DONE — all converted & verified
- [x] `dashboard.php` — hand-rolled header replaced with `page_start`/`page_end` (eyebrow, title,
      description with the logged-in username, action buttons moved into `pt_action`); the 3 legacy
      `ion ion-*` icons → `fa fa-*` (`cube`, `users`, `home`), so Ionicons is now unused app-wide
- [x] `errors/html/error_404.php`, `error_general.php`, `error_db.php` — full-page redesign in the
      Tailwind design language (gradient backdrop, rounded card, indigo bar, dashboard/home + back
      buttons, monospace log hint). Self-contained inline CSS so they render even when assets or the
      DB are down. **Bug fix:** `base_url()` is *not* available when the router raises a 404 (helpers
      are autoloaded only once a controller runs) → the template now uses `function_exists('base_url')`
      with a front-controller-derived fallback URL + label (`Back to home`), otherwise every 404
      turned into a 500 `Call to undefined function base_url()`.
- [x] `errors/html/error_php.php`, `error_exception.php` — restyled fragments (rose warning card,
      inline styles only; they are `include`d mid-response and must stay fragments). All PHP logic,
      variables and backtrace filtering byte-identical.
- [x] `welcome_message.php` — **deleted** (CI default, referenced nowhere; `default_controller` is `site`)
- [x] **Commit:** `Migrate error pages and dashboard cleanup`

**Verification:** full crawl (21 pages + 2 POSTs) → all clean, div/form balance 0, 0 PHP warnings;
dashboard renders the shared header with the username and no `ion` icons; `/this/route/does/not/exist`
→ HTTP **404** (not 500) with the new design, balanced markup and a working home link; `php -l` clean
on every touched file.

### Phase 2 exit criteria ✅ DONE
- [x] **Grep returns zero legacy patterns across `application/views`** (exit sweep run 2026-12-02):
      ```powershell
      Get-ChildItem application\views -Recurse -Filter *.php |
        Where-Object { $_.FullName -notmatch '\\templates\\partials\\' } |
        Select-String -Pattern 'content-header|<ol class="breadcrumb"|col-md-\d|glyphicon|small-box'
      # → no matches
      ```
      Two deliberate refinements vs. the original command: `templates/partials/*` is excluded
      (the shared shell is the *one* place `.content-header` / `<ol class="breadcrumb">` are
      defined on purpose), and bare `breadcrumb` was narrowed to `<ol class="breadcrumb"` because
      every view legitimately passes the `'pt_breadcrumb' => array(...)` variable to `page_start`.
      The original command also used `Select-String -Recurse`, which does not exist — it always
      failed instead of scanning.

      **Exit sweep performed:** `col-md-*` removed from all 9 remaining spots —
      `orders/{process,processByDate}.php` date-filter rows → `grid md:grid-cols-12` cards (also
      fixed the misspelled `fa-calender` icon that rendered nothing), and the 7 order forms'
      `col-md-4/5/6 … pull pull-left/right/center` → `float-left/float-right/mx-auto w-full md:w-1/3|5/12|1/2`
      (byte-identical computed layout — the compat layer mapped those classes to exactly these
      utilities). Plus the earlier `glyphicon` sweep (§4f).
- [x] `npm run build:css` succeeds with no warnings about unused content
      (only the pre-existing `caniuse-lite is outdated` browserslist notice)

**Verification after the sweep:** 13 order/shell pages + `orders/process` date-filter POST → all
HTTP 200, div/form balance 0, 0 PHP warnings, no `col-md-` in the rendered HTML.

---

## 5. Phase 3 — Detach from Bootstrap 3 / plugin skinning

- [ ] **Modals:** replace `data-toggle="modal" data-target` / Bootstrap `.modal()` calls with a
      vanilla handler in `assets/js/app-ui.js` (`data-modal-open` / `data-modal-close`, ESC + backdrop close).
      Views to update: every CRUD modal across all modules.
- [ ] **Alerts:** stop generating `.alert…` HTML strings in inline JS → use a Tailwind toast helper
      (e.g. `showToast(type, message)` in `app-ui.js`); add a `#toastHost` container in `header.php`.
- [ ] **DataTables:** drop `dataTables.bootstrap.min.css` + `responsive.bootstrap4.min.css`,
      add a Tailwind skin block in `tailwind.src.css` (header, hover, pagination, search input, info text).
- [ ] **Select2:** keep JS, restyle container/ dropdown to match the Tailwind inputs.
- [ ] **Datepicker / daterangepicker:** keep JS, override calendar styles to Tailwind tokens.
- [ ] **iCheck checkboxes:** replace with native `accent-indigo-600` checkboxes (verify radio groups).
- [ ] **Wysihtml5 / fileinput:** confirm still used; restyle or remove if unused.
- [ ] **Grid:** after all views stop using `.row/.col-*`, delete the grid compat block.
- [ ] **Commit:** `Detach UI from Bootstrap 3 runtime`

---

## 6. Phase 4 — Cleanup & final QA

- [ ] Remove unused `<link>` / `<script>` tags from `templates/header.php`
      (AdminLTE remnants, Morris, jVectorMap, Knob, Sparkline — only if the dashboard no longer uses them)
- [ ] Remove `bower_components/bootstrap/dist/css/bootstrap.min.css` **only after** zero views/plugins need it
      (keep Bootstrap JS only if modal/tab behaviour is still delegated to it — ideally not)
- [ ] **Delete the compat layer** from `tailwind.src.css` section by section; after each deletion,
      re-check a sample of every page type. Nothing should change visually.
- [ ] Remove `safelist` entries that are no longer needed (keep DataTables/plugin ones that are)
- [ ] Prune unused files: `welcome_message.php`, stale `_1` views, `documentation.zip`, `vvvvvvvvv.zip`,
      `ERP_qubeteck.zip`, `__MACOSX/` (add to `.gitignore` rather than deleting if you want backups)
- [ ] Final `npm run build:css` (minified) — confirm `assets/css/tailwind.css` size is reasonable
- [ ] Full visual QA pass: login → dashboard → each module → print receipt → logout
- [ ] Mobile QA (375px / 768px) and tablet QA (1024px)
- [ ] Accessibility pass: focus rings, contrast, labels, `aria-*` on modals, keyboard nav
- [ ] Lighthouse / page-weight check: page should be much lighter than the AdminLTE baseline
- [ ] Update `README.md` with the new UI/build instructions
- [ ] **Commit + push:** `Finish Tailwind migration, remove Bootstrap compat layer`

---

## 7. Part 3 — Functionality upgrade (simplified + complete)

Run alongside/after the UI work. Each item = its own commit.

### Simplify (remove / merge)
- [ ] Merge duplicate order flow: `orders/create_1`, `index_1`, `edit_1`, `payment_1` + controller
      twins (`create1`, `update1`, `payment1`, `fetchOrdersData1`) → single flow with an
      "Organization order" toggle; delete dead files afterwards
- [ ] One confirmation-modal pattern instead of `alert()` / `confirm()` popups
- [ ] Unify flash messages everywhere → auto-dismiss toasts
- [ ] Standardize page header + action-button placement across all modules
- [ ] Consolidate duplicated AJAX success/error JS into one shared helper
      (`assets/js/form-handler.js`) instead of 40 copies of the same block

### Necessary additions
- [ ] **Server-side pagination + search** on list pages (stop loading whole tables into DataTables)
      — use the `pagination.php` partial + `Model_*::fetch_with_limit()`
- [ ] **Consistent validation:** CI `form_validation` errors rendered inline under each field
      (all CRUD create/edit forms)
- [ ] **Security audit:** verify *every* AJAX endpoint checks session + permission
      (`fetch*Data`, `create`, `update`, `remove`, `verify_telebirr`, `send_test_sms`)
      — add `if (!$this->session->userdata('user_id')) die(json_encode([...]))` guards where missing
- [ ] **CSRF protection** enabled for state-changing POSTs (`$config['csrf_protection']`)
- [ ] **Empty states** for every table (icon + message + CTA)
- [ ] **Loading skeletons** while DataTables fetches
- [ ] **Dashboard KPIs:** today's orders · pending processing · monthly revenue · low-stock products
- [ ] **Mobile responsiveness** of the whole shell (top bar + slide-in sidebar + touch targets)
- [ ] **404 / 500 pages** in the new style
- [ ] **Upload security:** restrict MIME types + max size for product images; block PHP payloads
- [ ] **i18n wiring** for Amharic / Tigrinya / Afaan Oromo / Somali / Harari labels already present in the nav
- [ ] **Audit log** (who created/updated/deleted what) — optional but recommended for an ERP
- [ ] **Backup/export:** CSV export buttons on key list pages (DataTables Buttons is already bundled)

---

## 8. Definition of done

- [ ] 0 legacy AdminLTE/Bootstrap markup patterns in `application/views`
- [ ] `tailwind.src.css` contains **no** Bootstrap/AdminLTE compat layer
- [ ] `bootstrap.min.css` (skin) no longer loaded; only what plugins genuinely need remains
- [ ] `npm run build:css` is the single styling build step
- [ ] All modules pass desktop + mobile visual QA
- [ ] All Part 3 "necessary additions" shipped
- [ ] `README.md` documents the architecture + build commands
- [ ] Everything pushed to `https://github.com/Bulchaa/stockmngmt.git`

---

## 9. Reference — view inventory (62 files)

**Done (7):** `templates/header.php` · `templates/header_menu.php` · `templates/side_menubar.php` ·
`templates/footer.php` · `login.php` · `dashboard.php` *(mixed → needs cleanup)* · `templates/header.php` shell

**Remaining (45 content views):** all converted — Phase 2 §4a–4g complete, exit criteria met.

**Out of scope:** `application/views/errors/cli/*` (CLI only), `welcome_message.php` (CI default).

---

*Last updated: 2026-12-02 — Phase 2 complete (§4a–4g + exit criteria). Next: Phase 3 (detach from Bootstrap 3).* 
