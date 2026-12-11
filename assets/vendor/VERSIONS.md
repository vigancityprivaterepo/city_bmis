# Bundled third-party assets

Served locally so the interface works without internet. Downloaded 2026-10-28; security update 2026-11-03.

| Library | Version | Files | Source | License |
|---|---|---|---|---|
| Bootstrap | 5.3.8 | `bootstrap/css/bootstrap.min.css`, `bootstrap/js/bootstrap.bundle.min.js` | https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/ | MIT |
| Bootstrap Icons | 1.11.3 | `bootstrap-icons/bootstrap-icons.min.css`, `bootstrap-icons/fonts/*` | https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/ | MIT |
| jQuery + jQuery Migrate | 3.7.1 + 3.5.2 | every `jquery/jquery-*.js` file (see below) | https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/, https://cdn.jsdelivr.net/npm/jquery-migrate@3.5.2/dist/ | MIT |
| SweetAlert | 2.1.2 | `sweetalert/sweetalert.min.js` | https://cdn.jsdelivr.net/npm/sweetalert@2.1.2/dist/ | MIT |
| jQuery Mask Plugin | 1.13.4 | `jquery-mask/jquery.mask.min.js` | https://cdn.jsdelivr.net/npm/jquery-mask-plugin@1.13.4/dist/ | MIT |
| Chart.js | 1.1.1 | `chartjs/Chart.min.js` | copied from `Peace_and_Order/assets/plugin/chartjs/` | MIT |
| Chart.js | 2.5.0 | `chartjs/2.5.0/Chart.min.js` | https://cdn.jsdelivr.net/npm/chart.js@2.5.0/dist/ | MIT |
| Bootstrap 3 | 3.4.1 | `bootstrap3/<old version>/css`, `fonts`, `js` | https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/ | MIT |
| DataTables | 1.10.3 | `datatables/1.10.3/jquery.dataTables.min.js` | https://cdn.datatables.net/1.10.3/ | MIT |
| DataTables | 1.10.16 (+ Bootstrap 4 styling) | `datatables/1.10.16/*` | jsdelivr `datatables.net@1.10.16`, `datatables.net-bs4@1.10.16` | MIT |
| DataTables Buttons | 1.5.1 | `datatables/buttons-1.5.1/buttons.dataTables.min.css` | jsdelivr `datatables.net-buttons-dt@1.5.1` | MIT |
| bootstrap-datetimepicker | 4.17.37 | `bootstrap-datetimepicker/4.17.37/bootstrap-datetimepicker.min.js` | https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/ | MIT |
| bootstrap-datepicker | 1.5.0 | `bootstrap-datepicker/1.5.0/css`, `js` | https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.5.0/ | Apache-2.0 |
| Font Awesome Free | 6.7.2 | `fontawesome/css/fontawesome.min.css`, `solid.min.css`, `webfonts/fa-solid-900.*`, `LICENSE.txt` | npm `@fortawesome/fontawesome-free@6.7.2` | Icons CC BY 4.0, fonts SIL OFL 1.1, code MIT |
| Source Sans 3 (variable) | 2026-10 copy | `../fonts/SourceSans3-Variable.woff2` | copied from VUCRMS `frontend/public/fonts` (Adobe) | SIL OFL 1.1 |

The old pages referenced these jQuery/SweetAlert/jquery.mask versions from public CDNs; `layout/wrap.php` rewrites those URLs to the copies above.

**Old file names, new versions.** Every jQuery file in the project (here and in the module folders, e.g. `jquery-1.11.1.min.js`, `Communication/js/jquery2.js`) now holds jQuery 3.7.1 followed by jQuery Migrate 3.5.2, which restores the APIs that old pages still call. Every Bootstrap 3 JavaScript file holds 3.4.1, and the Bootstrap 4 files in `Peace_and_Order/assets` hold 4.6.2. The names were kept so no page had to change; the first line of each jQuery file says what it contains. A few Bootstrap 3 CSS files that had been edited locally were left as they were (the Bootstrap 3 security fixes are all in the JavaScript).
