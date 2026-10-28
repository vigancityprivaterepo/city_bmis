# BMIS UI and Navigation Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the frameset and ~10 per-module menus with one green app shell (sidebar, top bar, breadcrumb) on every page, and fully redesign Resident Profiling and Clearance & Forms, without changing behavior, data or printouts.

**Architecture:** A PHP `auto_prepend_file` (`layout/wrap.php`) buffers every HTML page, and at shutdown moves the page's `<body>` content into the shell rendered by `layout/shell.php`. The shell's sidebar and role visibility come from one definition in `layout/nav.php`. Non-HTML responses, AJAX, iframes, printouts and anonymous users pass through untouched. The shell uses its own `bmis-`-prefixed CSS (no Bootstrap), so legacy Bootstrap 3 pages keep working inside it. Redesigned pages drop Bootstrap 3 and use bundled Bootstrap 5 plus the theme.

**Tech Stack:** PHP 8.5 (plain, no framework), MariaDB, Apache mod_php on XAMPP, Bootstrap 5.3.3, Bootstrap Icons 1.11.3, jQuery (existing local copies), Chart.js (existing local copy), PHP CLI test scripts.

**Spec:** `docs/superpowers/specs/2026-10-28-ui-navigation-redesign-design.md`

## Global Constraints

- Work on branch `modernize`. Mirror changed files to `C:\xampp\htdocs\BMIS-master` before HTTP tests (copy changed files; `.env` there already exists).
- Colors: primary green `#14aa6c`, sidebar `#0e3b2c`, page background `#f3f7f5`, cards `#ffffff` with border `#dbe9e2`, dark green text accent `#0f8a57`.
- Sidebar header text: `BMIS`, with the barangay logo from `ref_logo` where `logo_Name = 'Barangay Logo'`.
- Footer text, exactly: `Copyright © 2026 - All Rights Reserved | Management Information System Vigan`.
- Labels in English.
- No runtime requests to external hosts for CSS, JS or fonts. Every asset lives under the project.
- No database schema changes. No new or removed features. No change to what any form saves.
- Printed outputs unchanged: `Clearance_and_Forms/Clearances/*.php`, `Clearance_and_Forms/logs.php`, and every PDF/XLS response.
- Role visibility exactly as in `modules.php` today (the table in Task 1).
- No frames or iframes for navigation. Each page has a stable URL.
- `php tests/smoke.php` must pass at the end of every task.

## Review Focus

1. **AJAX and JSON endpoints** (`Peace_and_Order/lib/class.controller.php`, `Report/modify_records.php`, `Resident_Profiling/resident-select-*.php`). Callers compare exact strings like `"success"`; a wrapped response breaks blotter filing. Test in Task 3.
2. **Downloads** (PDF, `application/xls` resident export). A shell injected into a binary or Excel file corrupts it. Test in Task 3.
3. **Pages loaded inside an in-page iframe** (`Finance/printButton.php` targets `Fradisplay`). They must not get a second sidebar inside the iframe. Test in Task 3.
4. **Not logged in or session expired.** The shell must not render a sidebar or user name for anonymous requests; the existing `session.php` "YOU MUST BE LOGGED IN" redirect must still fire. Test in Task 3.
5. **Redirect-after-POST pages** (resident add, account edit, procurement insert, clearance routing via `header('Location: …')`). Buffering must not swallow redirects. Covered by the smoke tests that run each task; plus an explicit test in Task 3.

---

## File Structure

| File | Responsibility |
|---|---|
| `layout/nav.php` | Sidebar definition and role → module visibility. Pure functions, no output. |
| `layout/shell.php` | Renders the full shell HTML around given body content. Pure function. |
| `layout/wrap.php` | `auto_prepend_file`: decides whether to wrap a response, captures output, calls the shell. |
| `assets/vendor/` | Bundled Bootstrap 5.3.3, Bootstrap Icons 1.11.3, jQuery, SweetAlert, jquery.mask, Chart.js. |
| `assets/css/bmis-shell.css` | Shell styles, all classes prefixed `bmis-`. |
| `assets/css/bmis-theme.css` | Bootstrap 5 overrides for option C, used by redesigned pages. |
| `.htaccess` | Adds `php_value auto_prepend_file` pointing at `layout/wrap.php`. |
| `tests/lib.php` | Shared test helpers (HTTP client, `check`, DB counts, login). |
| `tests/nav.php` | Unit tests for `layout/nav.php` and `layout/shell.php` (no server needed). |
| `tests/wrap.php` | Unit tests for wrap decisions and HTML transforms (no server needed). |
| `tests/ui.php` | HTTP tests: shell on pages, per-role sidebar, every sidebar link works, pass-through cases. |
| `tests/smoke.php` | Existing; refactored to use `tests/lib.php`. |

---

### Task 1: Navigation model and shared test helpers

**Files:**
- Create: `layout/nav.php`, `tests/lib.php`, `tests/nav.php`
- Modify: `tests/smoke.php` (use `tests/lib.php`, no behavior change)

**Interfaces:**
- Produces:
  - `bmis_nav_modules(): array` returns an ordered list of modules, each `['key' => string, 'label' => string, 'icon' => string (bootstrap-icons name), 'href' => string (path from project root, no leading slash), 'items' => list of ['label' => string, 'href' => string, 'group' => ?string]]`. `group` is `null` or a sub-heading such as `'Settings'`, `'Fund operations'`, `'Budget set-up'`.
  - `bmis_role_module_keys(string $position, string $committee): array` returns the module keys visible to that role, in sidebar order.
  - `bmis_nav_for_session(array $session): array` returns `bmis_nav_modules()` filtered by `$session['position']` and `$session['committee']`.
  - `bmis_nav_find(string $path): ?array` returns `['module' => array, 'item' => ?array]` for the module/item whose `href` equals `$path` (case-insensitive, `\` treated as `/`), or the module whose folder prefixes `$path`, else `null`.
  - `tests/lib.php`: `http(string $method, string $url, ?array $data = null, ?string $jar = null, array $headers = []): array` (keys `body`, `code`, `redirect`, `content_type`), `check(string $name, bool $ok, string $detail = ''): void`, `count_rows(string $sql): int`, `login(string $user, string $pass): string` (returns cookie jar path), `test_summary(): int` (prints totals, returns exit code).

Module keys and order: `dashboard`, `account`, `residents`, `clearance`, `peace`, `finance`, `health`, `projects`, `announcements`, `officials`, `reports`.

Role table (copied from `modules.php`; `committee` must match exactly):

| position | committee | keys |
|---|---|---|
| Barangay Secretary | any | dashboard, account, residents, clearance, peace, finance, health, projects, announcements, officials, reports |
| Barangay Captain | any | same as Secretary without reports |
| Barangay Councilor | Peace and Order | dashboard, account, residents, clearance, peace, finance, projects, announcements, officials |
| Barangay Councilor | Health,Education & Sport | dashboard, account, residents, clearance, finance, health, projects, announcements, officials |
| Barangay Councilor | Agriculture, Ways and Means, Budget & Appropriation, Infrastructure, Clean and Green | dashboard, account, residents, clearance, finance, projects, announcements, officials |
| Barangay Councilor | any other value | none (today's `modules.php` shows only Logout) |
| Barangay Health Worker | any | dashboard, account, residents, health, announcements, officials |
| Barangay Treasurer | any | dashboard, account, finance, projects, announcements, officials, reports |
| SK Chairman | any | account, projects, announcements, officials |
| anything else | | none |

Module `href`s (the page the module name links to): dashboard `Resident_Profiling/Dash/pages/index.php`, account `account.php`, residents `Resident_Profiling/resident.php`, clearance `Clearance_and_Forms/index.php`, peace `Peace_and_Order/incident.php`, finance `Finance/index.php`, health `Health_and_Sanitation/index.php`, projects `Special_Projects/index.php`, announcements `Communication/index.php`, officials `Barangay_Officials/index.php`, reports `Report/viewreport.php`.

Items: use the "Proposed sidebar" in the spec. Before writing each item, open the target file and confirm it is a page (not a handler) and that the label describes it. Item labels must be unique within a module.

- [ ] **Step 1: Extract helpers into `tests/lib.php` and switch `tests/smoke.php` to `require __DIR__ . '/lib.php';`**
- [ ] **Step 2: Run `php tests/smoke.php`** from `C:\xampp\htdocs\BMIS-master`. Expected: same PASS lines as before, `0 failed`.
- [ ] **Step 3: Write `tests/nav.php`** with these checks:
  - `bmis_role_module_keys('Barangay Secretary', 'None')` equals the Secretary row, in order.
  - Each row of the role table above, using committees `Peace and Order`, `Health,Education & Sport`, `Infrastructure`, and the demo account committees `Finance`, `Sports` (expect `[]`).
  - `bmis_role_module_keys('SK Chairman', 'None')` does not contain `dashboard`.
  - Every module `href` and every item `href` exists as a file under the project root.
  - No two items in one module share a label.
  - `bmis_nav_find('Clearance_and_Forms/filter.php')['item']['label']` is the release-logs item; `bmis_nav_find('Clearance_and_Forms\\Creator\\CreateWorkingPermit.php')['module']['key'] === 'clearance'` with `item === null`.
- [ ] **Step 4: Run `php tests/nav.php`.** Expected: FAIL, `layout/nav.php` missing.
- [ ] **Step 5: Implement `layout/nav.php`** with the interfaces above.
- [ ] **Step 6: Run `php tests/nav.php`.** Expected: all PASS.
- [ ] **Step 7: Commit** `layout/nav.php tests/lib.php tests/nav.php tests/smoke.php` with message `Add sidebar definition and role visibility for new UI shell`.

---

### Task 2: Bundled assets, theme and shell renderer

**Files:**
- Create: `assets/vendor/bootstrap/` (5.3.3 `css/bootstrap.min.css`, `js/bootstrap.bundle.min.js`), `assets/vendor/bootstrap-icons/` (1.11.3 `bootstrap-icons.min.css` + `fonts/`), `assets/vendor/jquery/jquery-1.10.2.min.js`, `jquery-1.11.2.min.js`, `jquery-1.12.4.min.js`, `assets/vendor/sweetalert/sweetalert.min.js` (2.1.2), `assets/vendor/jquery-mask/jquery.mask.min.js` (1.13.4), `assets/vendor/chartjs/Chart.min.js` (copy of `Peace_and_Order/assets/plugin/chartjs/Chart.min.js`), `assets/vendor/VERSIONS.md` (name, version, source URL, license for each)
- Create: `assets/css/bmis-shell.css`, `assets/css/bmis-theme.css`, `layout/shell.php`
- Modify: `tests/nav.php`

Download sources: `https://cdn.jsdelivr.net/npm/<package>@<version>/...` (jsdelivr is reachable from this machine). Do not include Google Fonts. Use the system font stack `"Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif`.

**Interfaces:**
- Consumes: `bmis_nav_for_session()`, `bmis_nav_find()` from Task 1.
- Produces: `bmis_render_shell(array $page): string` where `$page` has keys `title` (string), `body` (string, HTML), `head` (string, extra `<head>` HTML from the legacy page), `path` (string, current path from project root), `session` (array), `base` (string, URL path to project root ending in `/`, e.g. `/BMIS-master/`), `logo_src` (?string, data URI). Returns a complete HTML document.

Shell markup contract (later tasks and tests rely on these):
- `<aside id="bmis-sidebar">` containing: brand (`BMIS` + logo), one `<a class="bmis-nav-module">` per visible module, items under the active module (and under any module the user expands) as `<a class="bmis-nav-item">`, group labels as `<div class="bmis-nav-group">`. The current item or module link has `aria-current="page"` and class `is-active`.
- `<header id="bmis-topbar">` with the user's fullname (`$session['fullname']`) and position, and a Logout link to `accountLogout.php`.
- `<nav id="bmis-breadcrumb">`: module label › item label (item omitted if `null`).
- `<main id="bmis-content">` containing `<h1 class="bmis-page-title">` then the legacy body.
- `<footer id="bmis-footer">` with the exact footer text.
- All links built as `$page['base'] . href`.
- Sidebar expand/collapse works without JavaScript frameworks: `<details>`/`<summary>` per module is acceptable.
- Shell CSS must not style bare elements (`body`, `table`, `a`, `h1`, etc.) except inside `#bmis-sidebar`, `#bmis-topbar`, `#bmis-breadcrumb`, `#bmis-footer`, and `body.bmis-shell` for layout only.

- [ ] **Step 1: Add shell tests to `tests/nav.php`:**
  - Rendering for a Secretary session at path `Clearance_and_Forms/filter.php` contains `id="bmis-sidebar"`, `>BMIS<`, the release-logs label with `aria-current="page"`, the breadcrumb `Clearance &amp; Forms`, and the exact footer text.
  - Rendering for a Treasurer session contains no link to `Resident_Profiling/resident.php`.
  - Rendering for an SK Chairman session contains no link to `Resident_Profiling/Dash/pages/index.php`.
  - The rendered HTML contains the passed `body` and `head` strings unchanged.
  - The rendered HTML matches no `(src|href)="https?://` and no `//fonts.`.
- [ ] **Step 2: Run `php tests/nav.php`.** Expected: FAIL, `bmis_render_shell` undefined.
- [ ] **Step 3: Download the assets listed above, write `VERSIONS.md`, write both CSS files and implement `layout/shell.php`.**
- [ ] **Step 4: Run `php tests/nav.php`.** Expected: all PASS.
- [ ] **Step 5: Commit** `assets layout/shell.php tests/nav.php` with message `Add bundled assets, green theme and app shell renderer`.

---

### Task 3: Wrap every page in the shell

**Files:**
- Create: `layout/wrap.php`, `tests/wrap.php`, `tests/ui.php`
- Modify: `.htaccess` (add `php_value auto_prepend_file` inside the existing `mod_php` blocks; the path must be absolute and is written by the implementer for this install, with a comment telling deployers to change it, and the same note added to `README.md` setup)

**Interfaces:**
- Consumes: `bmis_render_shell()` (Task 2), `bmis_nav_find()` (Task 1).
- Produces:
  - `bmis_should_wrap(array $req): bool`. `$req` keys: `path` (from project root), `method`, `headers` (lowercase names), `content_type` (response, may be `''`), `session` (array), `html` (response body).
  - `bmis_transform_legacy(string $html, string $path): array` returns `['title' => string, 'head' => string, 'body' => string]`. It takes `<title>`, the inner `<head>` minus `<title>`, and the inner `<body>`; removes `target="FraDisplay"`, `target="FraLink"` and `target="_Parent"` attributes (exact, case-sensitive; leave `Fradisplay`); and rewrites known CDN URLs to the bundled copies.
  - CDN map: `code.jquery.com/jquery-1.10.2.min.js`, `code.jquery.com/jquery-1.12.4.js`, `ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js`, `unpkg.com/sweetalert/dist/sweetalert.min.js`, `cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.13.4/jquery.mask.min.js` map to their `assets/vendor/` files. `<link>` tags to `fonts.googleapis.com` and `<script>` tags to `oss.maxcdn.com` (html5shiv/respond, IE8 shims) are removed.
  - `layout/wrap.php` at include time: `ob_start()`; registers a shutdown function that reads the buffer, builds `$req` (response content type from `headers_list()`), and if `bmis_should_wrap()` is true, echoes `bmis_render_shell()` of the transformed page, else echoes the buffer unchanged. It must define functions only once and do nothing in CLI.

`bmis_should_wrap` returns false when any of these holds, else true:
- `$req['session']` has no `id` (not logged in).
- Response content type is set and is not `text/html`.
- Request header `x-requested-with` is `XMLHttpRequest`, or `sec-fetch-dest` is `iframe` or `frame`.
- Body has no `<body` tag (case-insensitive).
- Path is `index.php` (login), `home.php`, `modules.php`, `footer.php`, `header.php`, `accountLogout.php`, matches `Clearance_and_Forms/Clearances/*`, equals `Clearance_and_Forms/logs.php`, or matches `*/lib/*`, `tests/*`, `db/*`.
- A response `Location` header has been sent.

- [ ] **Step 1: Write `tests/wrap.php`** covering each false rule above with a minimal `$req`, plus: a logged-in `text/html` request to `Finance/Collection.php` with a body returns true; `bmis_transform_legacy` on `'<html><head><title>T</title><script src="https://code.jquery.com/jquery-1.12.4.js"></script></head><body><a href="x.php" target="FraDisplay">X</a></body></html>'` returns title `T`, a head containing `assets/vendor/jquery/jquery-1.12.4.min.js` and no `code.jquery.com`, and a body with no `target=`.
- [ ] **Step 2: Run `php tests/wrap.php`.** Expected: FAIL, functions undefined.
- [ ] **Step 3: Implement `layout/wrap.php` and add the `.htaccess` line. Mirror to htdocs.**
- [ ] **Step 4: Run `php tests/wrap.php`.** Expected: all PASS.
- [ ] **Step 5: Write `tests/ui.php`** (HTTP, uses `tests/lib.php`, logs in as `admin`/`admin`):
  - `Finance/Collection.php`, `Health_and_Sanitation/view.php`, `Peace_and_Order/incident.php` each return 200 with `id="bmis-sidebar"` exactly once.
  - Blotter AJAX: POST to `Peace_and_Order/lib/class.controller.php` with `function=getViolation` returns a body without `bmis-sidebar`.
  - `Resident_Profiling/resident-export.php` POST `resident=1` returns content type containing `xls` and no `bmis-sidebar`.
  - `Report/printFundOperation.php?year=<this year>&month=1` body starts with `%PDF`.
  - GET `Finance/Collection.php` with header `Sec-Fetch-Dest: iframe` has no `bmis-sidebar`.
  - Anonymous GET (fresh cookie jar) to `Clearance_and_Forms/index.php` has no `bmis-sidebar` and contains `YOU MUST BE LOGGED IN`.
  - `Clearance_and_Forms/Clearances/BarangayClearance.php?res_ID=1&or=T&crc=T` has no `bmis-sidebar`; delete the `form_release` row it creates (same way `tests/smoke.php` does).
  - POST to `Clearance_and_Forms/index.php` with `forms=Barangay Clearance&a1=<clear resident>&or=T&crc=T&labuleh=1` still returns a `Location` redirect to `Clearances/BarangayClearance.php`.
  - No wrapped page in this file contains `(src|href)="https?://(?!localhost)` for script or stylesheet tags.
- [ ] **Step 6: Run `php tests/ui.php` and `php tests/smoke.php`.** Expected: all PASS, 0 failed.
- [ ] **Step 7: Commit** with message `Wrap pages in the new shell via auto_prepend; pass through AJAX, downloads, printouts`.

---

### Task 4: Retire frames, restyle login, set landing page

**Files:**
- Modify: `home.php`, `modules.php`, `index.php` (login markup and CSS only; keep the PHP login handler exactly as is), `accountLogout.php` (only if it targets frames)
- Modify: `tests/ui.php`

**Interfaces:**
- Consumes: `bmis_role_module_keys()` (Task 1).
- Produces: `bmis_landing_href(array $session): string`, added to `layout/nav.php`: the dashboard `href` if `dashboard` is visible, else the announcements `href` if visible, else the first visible module's `href`, else `account.php`.

`home.php` keeps its existing login check, then sends `Location: <landing>`. `modules.php` redirects to `home.php` (it is no longer a frame). The login page uses `bmis-theme.css` and Bootstrap 5, shows `BMIS` and the barangay logo, keeps the same form field names (`username`, `password`, `submit`) and the show-password toggle.

- [ ] **Step 1: Add tests to `tests/ui.php`:** after logging in as `admin`, GET `home.php` redirects to `Resident_Profiling/Dash/pages/index.php`; as `Chairman`/`Chairman`, `home.php` redirects to `Communication/index.php`; as `Sports`/`Sports` (no visible modules), `home.php` redirects to `account.php`; the response of `home.php` contains no `<frameset`; the login page contains `name="username"`, `name="password"`, `name="submit"` and no `https://` asset URLs.
- [ ] **Step 2: Run `php tests/ui.php`.** Expected: the new checks FAIL.
- [ ] **Step 3: Implement.**
- [ ] **Step 4: Run `php tests/ui.php` and `php tests/smoke.php`.** Expected: all PASS.
- [ ] **Step 5: Commit** with message `Replace frameset with shell landing page and restyle login`.

---

### Task 5: Remove per-module menus; every sidebar link works for every role

**Files:**
- Modify: each module's shared header/menu include or the top of its pages, as found (examples from recon: `Clearance_and_Forms/index.php` top `<nav>`, `Finance` dropdown menus, `Special_Projects` navbar, `Health_and_Sanitation` navbar, `Communication` icon bar, `Peace_and_Order/inc/header.php`, `Barangay_Officials/nav.php`)
- Modify: `Resident_Profiling/Dash/pages/index.php` (replace Google Charts with bundled Chart.js, same queries and same chart types)
- Modify: `tests/ui.php`

Rule: delete only the old menu markup (the bar of links between pages). Any link in it that is not in the sidebar must be added to the sidebar in `layout/nav.php` first, so no page becomes unreachable. Keep in-page action buttons (Add, Edit, Delete, Print, Search).

- [ ] **Step 1: Add tests to `tests/ui.php`:** for each demo account (`admin`, `captain`, `infrastructure`, `Peace`, `Treasurer`, `Chairman`, `healthworker`; password equals username), log in, read every `bmis-nav-module` and `bmis-nav-item` `href` from the landing page, GET each, and assert 200, exactly one `id="bmis-sidebar"`, and no new `PHP Fatal error` in `logs/php-error.log`. Assert the set of module labels for each account equals `bmis_role_module_keys()` for its position/committee. Assert the Dashboard page contains no `gstatic.com` and no `loader.js`.
- [ ] **Step 2: Run `php tests/ui.php`.** Expected: FAIL (Dashboard still loads Google Charts).
- [ ] **Step 3: For each module, remove the old menu and add any missing sidebar items. Replace the Dashboard's Google Charts with Chart.js.** After each module, mirror to htdocs and reload one page to confirm.
- [ ] **Step 4: Run `php tests/ui.php`, `php tests/nav.php`, `php tests/smoke.php`.** Expected: all PASS.
- [ ] **Step 5: Commit** with message `Remove per-module menus; sidebar is the only navigation`.

---

### Task 6: Redesign the resident list

**Files:**
- Modify: `Resident_Profiling/resident.php` (markup, styles and client-side filtering only; PHP insert handler at the top stays byte-for-byte except moving it if required)
- Modify: `Clearance_and_Forms/index.php` (accept `?res_ID=<int>` to preselect the resident in the existing selector and run the same blotter check as the `verify_Res` POST path)
- Modify: `tests/ui.php`

Page layout (approved mockup `residents-clearance.html` section 1): title "Residents" with "+ Add resident" (opens the add form from Task 7) and "Export" (keeps the current export buttons' functions, grouped in a dropdown), one search box, quick-filter chips for the groups the current export page already supports (All, Male, Female, Infant, Minor, Teen, Adult, Senior, Employed, Unemployed, Deceased), and a table with Name, Sex, Age, Purok, Civil status, and actions View (`profile-final.php?id=`), Edit (`Edit.php?id=`), Issue clearance (`../Clearance_and_Forms/index.php?res_ID=`). Use Bootstrap 5 + `bmis-theme.css`; remove this page's Bootstrap 3 links. Keep DataTables if the page uses it, loaded from local files.

- [ ] **Step 1: Add tests:** the resident list page contains no `bootstrap.min.css` from a Bootstrap 3 path, contains a search input and the chip labels above, and the row for the smoke test's resident links to `Clearance_and_Forms/index.php?res_ID=<id>`; GET `Clearance_and_Forms/index.php?res_ID=<clear resident>` contains `Resident is clear!`.
- [ ] **Step 2: Run `php tests/ui.php`.** Expected: new checks FAIL.
- [ ] **Step 3: Implement.**
- [ ] **Step 4: Run `php tests/ui.php` and `php tests/smoke.php`.** Expected: all PASS (smoke "add resident without photo" proves the insert path is intact).
- [ ] **Step 5: Commit** with message `Redesign resident list with search, filters and Issue clearance action`.

---

### Task 7: Redesign add, edit and profile pages

**Files:**
- Modify: `Resident_Profiling/resident.php` (add form), `Resident_Profiling/Edit.php`, `Resident_Profiling/profile-final.php`, `Resident_Profiling/profile.php`
- Modify: `tests/ui.php`

Form layout (approved mockup section 2): sections Personal, Address, then collapsed "Contact & work (optional)" and "Photo (optional)". Same `name` attributes, same required fields with `*`, same select options from the database. Age shown next to Birthdate, computed in the browser from the date input. Every `name` attribute present in the form before this task must still be present after it.

- [ ] **Step 1: Add a test** that loads the add form and `Edit.php?id=<smoke resident>` and compares the set of `name="…"` attributes with a list captured from the pre-change pages (capture the list in this step by fetching the pages before editing them, and hard-code it in the test).
- [ ] **Step 2: Run `php tests/ui.php`.** Expected: PASS (it captures current behavior).
- [ ] **Step 3: Implement the redesign.**
- [ ] **Step 4: Run `php tests/ui.php` and `php tests/smoke.php`.** Expected: all PASS.
- [ ] **Step 5: Manually** add a resident with a photo and edit one without choosing a photo in the browser; confirm both save and the existing photo stays.
- [ ] **Step 6: Commit** with message `Redesign resident add, edit and profile pages`.

---

### Task 8: Redesign Clearance & Forms

**Files:**
- Modify: `Clearance_and_Forms/index.php`, `Clearance_and_Forms/filter.php`, `Clearance_and_Forms/setter.php`, `Clearance_and_Forms/inputLogo.php`, `Clearance_and_Forms/Creator/*.php` (form pages only)
- Do not modify: `Clearance_and_Forms/Clearances/*.php`, `Clearance_and_Forms/logs.php`
- Modify: `tests/ui.php`

Issue-clearance layout (approved mockup section 3): step bar 1 Resident, 2 Blotter check, 3 Form & payment, 4 Print, reflecting the current state of the page. The blotter result shows the existing messages (`Resident is clear!`, `Denied!! Unsettled Case detected!`, `Can't Issue Clearance!! Please Check the Blotter Records`) in a green or red box. Forms are radio cards with `name="forms"` and the same values as today, showing purpose and price from `finance_clearance_set` when present. OR (`name="or"`) and CTC (`name="crc"`) stay required. The submit keeps `name="labuleh"`. Logs page (`filter.php`): same FROM/TO search and PRINT buttons with the same names, results in a styled table.

- [ ] **Step 1: Add tests:** the issue page contains a radio input `name="forms"` with value `Barangay Clearance`, inputs `name="or"` and `name="crc"`, and a submit `name="labuleh"`; the step bar shows 4 steps; the smoke tests' clearance redirect and logs checks still pass.
- [ ] **Step 2: Run `php tests/ui.php`.** Expected: new checks FAIL.
- [ ] **Step 3: Implement.**
- [ ] **Step 4: Run `php tests/ui.php` and `php tests/smoke.php`.** Expected: all PASS.
- [ ] **Step 5: Manually** issue one clearance end to end in the browser and print it; confirm the printed page looks as before.
- [ ] **Step 6: Commit** with message `Redesign Clearance & Forms issue flow and logs`.

---

### Task 9: Final verification and docs

**Files:**
- Modify: `README.md` (setup note for `auto_prepend_file` path, new test commands, bundled asset list replacing the old "What's Included" CDN items)

- [ ] **Step 1: Run** `php tests/nav.php`, `php tests/wrap.php`, `php tests/ui.php`, `php tests/smoke.php`. Expected: all PASS.
- [ ] **Step 2: Run the read-only crawl** (all pages as admin) and confirm no `PHP Fatal error` in `logs/php-error.log`.
- [ ] **Step 3: Search the repo** for `<frameset`, `target="FraDisplay"` and `target="FraLink"` outside `.git`. Expected: none.
- [ ] **Step 4: Update README and commit** with message `Document new UI shell setup and tests`.
- [ ] **Step 5: Ask the user** to click through the sidebar as Secretary and to issue one clearance and add one resident.
