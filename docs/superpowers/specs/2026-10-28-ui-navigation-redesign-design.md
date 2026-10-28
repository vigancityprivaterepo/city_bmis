# BMIS UI and Navigation Redesign

Date: 2026-10-28
Status: Draft for approval

## Intent

BMIS is used by barangay hall staff and officials at their desks, usually while a resident waits at the counter. The current interface is from around 2018 and staff find it hard to get around: they lose their place, cannot find their way back to the page they need, and every module looks and behaves differently.

The goal is a modern-looking system that is easy to navigate, without changing what the system does. Staff should be able to sit down, see one consistent menu, and always know where they are and how to get to the next task.

## What users said

- Users: barangay hall staff and officials.
- Priority: make it look modern, and above all make it easy to navigate. "Hard to navigate" was confirmed to mean the many separate menus, the old frame layout, and related tasks being scattered (see Current problems).
- Visual direction: option C from the mockups, which keeps today's green (`#14aa6c`) and modernizes it: dark green sidebar, light green-grey page background, white content cards, green buttons and highlights.
- Screens used most, so redesigned first: Resident Profiling and Clearance & Forms.
- Internet at the hall is reliable today. Production will later be hosted online, and the hall should then keep working offline and sync when the connection returns. That is a **separate later project** (see Non-goals). The user agreed to do this redesign first.

Mockups the user saw and approved the direction of are in `.superpowers/brainstorm/1864-1793172158/content/` (`visual-style.html` option C, `residents-clearance.html`, `navigation.html`).

## Current problems (from the code)

1. **Frames.** `home.php` uses an HTML `<frameset>`: `modules.php` (role menu) on the left at 20%, the module page on the right, and `footer.php` at the bottom. Browser Back, refresh and bookmarks do not follow what the user is doing.
2. **Two menus at once.** The role menu in the left frame, plus a different top menu inside each module, each with its own color and style:
   - Clearance & Forms: top menu is only Input Logo, Logs, Set-up Barangay Address. There is no link back to issuing a clearance.
   - Finance: "Income, Personal Services, MOOE, NOE" appears twice (recording and set-up) with identical labels, plus Set Clearances and Set Amount.
   - Special Projects: 12 items in one row.
   - Communication: icon-only links.
   - Peace & Order, Barangay Officials, Health: their own separate menus and "Back"/"Home" links.
3. **Many copies of assets.** Several Bootstrap 3 copies, per-module CSS files, and jQuery and SweetAlert loaded from the internet (`code.jquery.com`, `ajax.googleapis.com`, `unpkg.com`).

## Goals

1. **One app shell on every page:** the same dark green sidebar, a top bar with the user's name/role and Logout, a page title, and a breadcrumb trail ("Clearance & Forms › Issue clearance").
2. **One sidebar grouped by module**, replacing the frames and all per-module top menus. Each module expands to show its pages, each with a plain, unique label. Admin/set-up pages sit under a small "Settings" label inside their module.
3. **Role visibility unchanged:** each role sees exactly the modules it sees today (table below).
4. **Browser Back, refresh and bookmarks work** (no frames).
5. **One shared visual style** (option C) applied consistently: colors, typography, buttons, form fields, tables, alerts.
6. **Full redesign of the two most-used areas:**
   - Resident Profiling: resident list, add resident, edit resident, resident profile.
   - Clearance & Forms: issue clearance flow, release logs, and its settings pages.
7. **All other modules** (Finance, Health & Sanitation, Peace & Order, Special Projects, Communication/Announcements, Barangay Officials, Reports, Account) get the new shell, sidebar and shared styling in this project, so every page looks and navigates consistently. Their page layouts beyond that are not redesigned in this project.
8. **No internet needed for the interface:** every CSS/JS/font file is served from the project itself.

## Non-goals

- Offline mode with sync to an online server. Separate later project, done after this one. This redesign must not make it harder; see Constraints.
- Production hosting/deployment.
- Changing what any module does: no new features, no removed features, no new fields, no workflow changes. The clearance approval hierarchy discussed earlier is not part of this project.
- Changing the database schema.
- Changing printed outputs: clearances, permits and PDF reports keep their current printed layout.
- Tightening permissions. Today modules only check that a user is logged in; role differences exist only in the menu. This project keeps that as is (see Notes for later).
- Mobile phone layouts. Staff use desktop computers. The layout should not break on a small laptop or tablet, but phone design is not a goal.

## Anti-goals (would make this a failure even if it works)

- Any form that saves differently than before, loses a field, or stops working. All current behavior and the smoke tests in `tests/smoke.php` must still pass.
- Staff unable to find a page they used before. Every page reachable today must be reachable from the new sidebar (or from within its module, for detail pages such as "edit this record").
- A half-converted system where some pages still use the old frames or old top menus with no way back to the sidebar.
- Printed clearances or reports looking different.
- Pulling anything from the internet at runtime.

## Constraints

- Plain PHP + MySQL/MariaDB on XAMPP, PHP 8.5, as it stands on the `modernize` branch. No framework rewrite.
- Keep the existing pages and their PHP logic. The redesign wraps and restyles pages; it does not rewrite their form handling.
- Existing JavaScript in pages (jQuery-based AJAX in Peace & Order, DataTables lists, SweetAlert alerts) must keep working. jQuery stays available.
- Assets bundled locally in the repo.
- Must stay compatible with a later offline/PWA project: no frames or iframes for navigation, stable URLs per page, assets served from the app's own origin.

## Decisions made with the user

| Decision | Choice |
|---|---|
| Visual direction | Option C: today's green `#14aa6c`, modernized (dark green sidebar `#0e3b2c`, light background, white cards) |
| First screens to redesign | Resident Profiling and Clearance & Forms |
| Navigation | One sidebar grouped by module, plain labels, Settings grouped under each module, breadcrumbs, no frames |
| Offline + sync | Separate project, after this one |
| Name in the sidebar header | "BMIS", with the barangay logo from `ref_logo` |

## Calls made by Claude (user can override)

- **CSS framework:** move the shell and redesigned pages to Bootstrap 5, bundled locally, with one shared stylesheet holding the option C theme. Pages not yet redesigned keep loading their current Bootstrap 3 CSS inside the content area if needed for their layout, but must sit inside the new shell. (Builder may choose a different way to avoid Bootstrap 3/5 conflicts; the rule is that the shell looks the same on every page.)
- **Shared layout includes:** one PHP header/sidebar include and one footer include used by every page, with the sidebar items defined in one place, so adding or renaming a page means editing one file.
- **Landing page after login:** today `home.php` opens `Communication/dashboard.php` in the content frame. In the new shell, roles that have the Dashboard land on it (`Resident_Profiling/Dash/index.php`); SK Chairman, who has no Dashboard, lands on Announcements.
- **Footer:** keeps the current text, "Copyright © 2026 - All Rights Reserved | Management Information System Vigan", in the shell footer.
- **Resident list:** one search box plus quick filters (All, Senior, Minor, Employed, Deceased, and the other groups the current export buttons offer). Each row offers View, Edit and Issue clearance, with Issue clearance starting the clearance flow with that resident already selected.
- **Add/Edit resident:** same fields as today, grouped into sections: Personal, Address, Contact & work (collapsed, optional), Photo (collapsed, optional). Age is shown from the birthdate. Required fields keep their asterisks.
- **Issue clearance:** today's steps shown as a step bar (1 Resident, 2 Blotter check, 3 Form & payment, 4 Print). The blotter result is a clear green "Resident is clear" or red "Unsettled case" box. Forms are shown as selectable cards with their purpose and price from Finance settings. OR and CTC numbers stay required inputs.
- **Language:** labels stay in English as today. The mockup greeting in Filipino was illustrative only.

## Proposed sidebar

Labels are proposals built from the existing pages; the builder should confirm each maps to a real page and adjust wording if a page does something different.

- **Dashboard**
- **Residents:** Residents list (`Resident_Profiling/resident.php` list), Add resident, (detail pages: profile, edit)
- **Clearance & Forms:** Issue clearance (`Clearance_and_Forms/index.php`), Release logs (`filter.php` / `logs.php`); Settings: Barangay address (`setter.php`), Logos (`inputLogo.php`)
- **Peace & Order:** Incidents (`incident.php`), File blotter (`fileblotter.php`), New incident report (`add_blotter.php`)
- **Finance:** Collections, Disbursements; Fund operations: Income, Personal Services, MOOE, NOE (recording pages); Budget set-up: Income, Personal Services, MOOE, NOE (the `*Set.php` pages); Settings: Clearance types (`ClearanceType.php`), Clearance prices (`ClearanceSetPrice.php`); Print (`printButton.php`)
- **Health & Sanitation:** Drug inventory, Drug distribution, Vaccination, Newborn, Pregnant, Death
- **Special Projects:** All projects, Annual barangay funds (with the fund-type views: Barangay, BDRRMC, BCPC, SCPD, SK), Youth plan / Youth funds, Add annual fund, Add youth program, Procurement plan
- **Announcements (Communication):** Announcements, Add announcement, SMS log, Categories
- **Barangay Officials:** Officials, Add official
- **Reports:** existing report list (`Report/viewreport.php`) and its report pages
- **Account:** My account / manage accounts (`account.php`)

## Role visibility (unchanged from `modules.php`)

| Role | Modules |
|---|---|
| Barangay Secretary | Dashboard, Account, Clearance & Forms, Health, Peace & Order, Finance, Residents, Announcements, Special Projects, Officials, Reports |
| Barangay Captain | Same as Secretary except Reports |
| Councilor, Peace and Order | Dashboard, Account, Clearance & Forms, Peace & Order, Finance, Residents, Announcements, Special Projects, Officials |
| Councilor, Health, Education & Sport | Dashboard, Account, Clearance & Forms, Health, Finance, Residents, Announcements, Special Projects, Officials |
| Councilors: Agriculture, Ways and Means, Budget & Appropriation, Infrastructure, Clean and Green | Dashboard, Account, Clearance & Forms, Finance, Residents, Announcements, Special Projects, Officials |
| Barangay Health Worker | Dashboard, Account, Health, Residents, Announcements, Officials |
| Barangay Treasurer | Dashboard, Account, Finance, Announcements, Special Projects, Officials, Reports |
| SK Chairman | Account, Announcements, Officials, Special Projects |

The builder should read `modules.php` directly for any role not listed (there is a generic "Barangay Councilor" block at the end) and carry it over exactly.

## Order of work

1. Shared shell: layout includes, sidebar definition, theme stylesheet, local assets. Remove frames (`home.php` loads the dashboard in the shell). Login page restyled to match.
2. Put every existing page inside the shell and remove the per-module top menus, so navigation is consistent everywhere.
3. Redesign Resident Profiling pages.
4. Redesign Clearance & Forms pages.
5. Walk every sidebar item and every role; run `tests/smoke.php`.

Each step should leave the system fully usable.

## Done means

- Every page reachable today is reachable from the sidebar or from its parent page, for each role that could reach it before.
- No frames anywhere; Back, refresh and bookmarks work.
- No runtime requests to external hosts for CSS/JS/fonts.
- Resident Profiling and Clearance & Forms match the approved mockups' structure.
- `php tests/smoke.php` passes, and printed clearances/PDFs are unchanged.
- The user has clicked through the new Residents and Clearance screens and the sidebar for at least the Secretary role.

## Left to the builder

- Exact component markup, spacing and icon set (keep it light and bundled locally).
- How to keep old Bootstrap 3 page content from clashing with the new shell during step 2.
- Final wording of sidebar labels after checking what each page does.
- Whether module "home" pages that only held a menu are kept as overview pages or dropped in favor of the sidebar, as long as no function is lost.

## Notes for later projects

- Offline mode with sync for production (agreed next project).
- Permissions: enforce role access on the server side, not only by hiding menu items.
- Clearance approval hierarchy (Secretary → Treasurer → Captain), proposed earlier, not yet decided.
