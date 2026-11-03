# BMIS 
Barangay Management Information System (BMIS) is created to facilitate and attain efficient way for every level of management within the Barangay and support through technology by eliminating the time and labor that the beneficiary may consume and this system would give a good quality of service of the Barangay office tasks.

Please use this for educational purposes only and don't forget to cite.
For more information on these repository you can browse the book on cvsu library call number: [658.4038 C11 2018](http://library.cvsu.edu.ph/cgi-bin/koha/opac-detail.pl?biblionumber=26519&shelfbrowse_itemnumber=22556#holdings)

## Modules
- Account Management   
- Barangay Officials 
- Resident Profiling  
- Finance Management   
- Health and Sanitation  
- Peace and Order  
- Clearances and Forms  
- Communication  
- Special Project 
- Report  

Installation
----------------
You can choose one from multiple ways for installation.

**GitHub Fork/Clone**
- Fork the repository ([here is the guide](https://help.github.com/articles/fork-a-repo/)).
- Clone to your machine
```
git clone https://github.com/rhalp10/BMIS.git
```
 - Download the [repository](https://github.com/rhalp10/BMIS/archive/refs/heads/master.zip) 
 
**Setup (XAMPP)**
1. Copy the project into `htdocs` (for example `C:\xampp\htdocs\BMIS-master`).
2. In `C:\xampp\php\php.ini`, enable the GD extension by removing the `;` from `;extension=gd`, then restart Apache. GD is needed for the Special Projects and blotter PDFs.
3. Create a database named `bmis_db` and import `db/bmis_db.sql`.
4. Apply the migrations in `db/migrations/` in filename order:
   ```
   mysql -u root bmis_db < db/migrations/2026_10_28_01_create_annual_procurement.sql
   mysql -u root bmis_db < db/migrations/2026_10_28_02_widen_accounts_password.sql
   php db/migrations/2026_10_28_03_hash_account_passwords.php
   mysql -u root bmis_db < db/migrations/2026_10_28_04_add_reporting_person_birthday.sql
   mysql -u root bmis_db < db/migrations/2026_10_29_01_add_release_receipts.sql
   mysql -u root bmis_db < db/migrations/2026_10_29_02_create_or_booklet.sql
   mysql -u root bmis_db < db/migrations/2026_10_29_03_booklet_kind.sql
   mysql -u root bmis_db < db/migrations/2026_10_30_01_create_households.sql
   mysql -u root bmis_db < db/migrations/2026_10_30_02_create_resident_sector.sql
   mysql -u root bmis_db < db/migrations/2026_10_30_03_incident_settlement.sql
   mysql -u root bmis_db < db/migrations/2026_10_30_04_create_legislation.sql
   mysql -u root bmis_db < db/migrations/2026_10_30_05_create_disaster_response.sql
   mysql -u root bmis_db < db/migrations/2026_10_30_06_disaster_outsiders_damage.sql
   mysql -u root bmis_db < db/migrations/2026_10_30_07_create_kp_hearings.sql
   mysql -u root bmis_db < db/migrations/2026_10_30_08_create_business_registry.sql
   ```
   The password script is safe to re-run; it skips accounts that are already hashed.
5. Copy `.env.example` to `.env` and set your database host, port, name, user and password. Set `DB_PORT` to the port in your `my.ini` (XAMPP uses 3306 by default; some installs use 3307). All database connections read these settings, so no PHP files need editing.
6. If the project is **not** at `C:\xampp\htdocs\BMIS-master`, change the absolute path to `layout/wrap.php` in three places: the two `php_value auto_prepend_file` lines at the bottom of `.htaccess` (Apache with mod_php, as in XAMPP) and the `auto_prepend_file` line in `.user.ini` (hosts running PHP-FPM/CGI). That file puts every page inside the app layout. **A wrong path is a fatal error on every page, including the login page.** Run `php tests/nav.php` in the deployed folder: its "Deployment" checks fail if a path is wrong.
7. Open `http://localhost/BMIS-master/`.

**How the layout works**

- `layout/nav.php` defines the sidebar (modules, their pages, and which roles see each module). To add or rename a page in the menu, edit `bmis_nav_modules()`; to change who sees a module, edit `bmis_role_module_keys()`.
- `layout/wrap.php` runs before every PHP page and places the page's content inside the shell drawn by `layout/shell.php`. It leaves AJAX responses, PDF/Excel downloads, printed clearances, redirects, pages loaded in an iframe and visitors who are not logged in untouched.
- Theme: `assets/css/bmis-shell.css` (sidebar, top bar) and `assets/css/bmis-theme.css` (Bootstrap 5 colors for redesigned pages). All libraries are bundled under `assets/vendor/` (see `assets/vendor/VERSIONS.md`), so the interface needs no internet.

**Configuration (`.env`)**

| Key | Purpose |
|-----|---------|
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` | Database connection |
| `APP_DEBUG` | `true` shows PHP errors in the browser. Keep `false` otherwise; errors are always written to `logs/php-error.log` |
| `APP_TIMEZONE` | Timezone for dates on forms and reports (default `Asia/Manila`) |
| `SMS_GATEWAY_EMAIL`, `SMS_GATEWAY_PASSWORD` | smsgateway.me account used by the Communication module |

`.env`, the SQL dumps, `logs/` and `mysql_config/` are blocked from web access by `.htaccess` files.

**Tests**

From the project root:
```
php tests/nav.php     # sidebar and role rules, layout rendering (no server needed)
php tests/wrap.php    # which responses get the layout (no server needed)
php tests/ui.php      # layout on real pages, every sidebar link for 7 demo roles, redesigned screens
php tests/smoke.php   # main form of each module, clearances, PDFs
```
`ui.php` and `smoke.php` need Apache and MySQL running. `smoke.php` deletes the rows it creates (all marked `ZZTEST`). Set `TEST_BASE_URL`, `TEST_USER` and `TEST_PASS` in `.env` if your setup differs from `http://localhost/BMIS-master` with `admin`/`admin`.

## Requirements
- PHP 8.1 or newer (tested on PHP 8.5.12), with the `mysqli`, `gd` and `mbstring` extensions
- MariaDB 10.4+ (tested on 10.11) or MySQL 8.0+
- Apache 2.4 with `.htaccess` overrides allowed
- XAMPP on Windows: PHP's `curl` extension does not load under Apache (it works on the command line) because `php_curl.dll` needs DLLs that are missing or older in `apache\bin`. Add these lines to `C:\xampp\apache\conf\extra\httpd-xampp.conf`, after the other `LoadFile` lines, and restart Apache:
  ```
  LoadFile "C:/xampp/php/brotlicommon.dll"
  LoadFile "C:/xampp/php/brotlidec.dll"
  LoadFile "C:/xampp/php/nghttp2.dll"
  ```
  PDFs work without it (`layout/curl_compat.php`), but sending SMS needs curl.

## Demo credentials
Passwords are stored hashed. These logins still work after the hashing migration; change them before real use.

| Username       | Password       |
|----------------|----------------|
| admin          | admin          |
| captain        | captain        |
| infrastructure | infrastructure |
| Finance        | Finance        |
| Sports         | Sports         |
| Education      | education      |
| Treasurer      | Treasurer      |
| Chairman       | Chairman       |
| healthworker   | healthworker   |
| Peace          | Peace          |

----------
# What's Included? 
All front-end libraries are served from `assets/vendor/` (exact versions and sources in `assets/vendor/VERSIONS.md`).

- [Bootstrap 5.3](https://getbootstrap.com) and [Bootstrap Icons](https://icons.getbootstrap.com) [[MIT](https://github.com/twbs/bootstrap/blob/main/LICENSE)] - layout and theme for the app shell and redesigned pages. Older pages still use the Bootstrap 3 copies bundled with them.
- [FPDF](http://www.fpdf.org/) [[MIT](http://www.fpdf.org/en/FAQ.php#q1)] - An open source PHP class which allows to generate PDF files with pure PHP.
- [chart.js](https://www.chartjs.org/) [[MIT](https://github.com/chartjs/Chart.js/blob/master/LICENSE.md)] - Chart.js is a free open-source JavaScript library for data visualization, which supports 8 chart types: bar, line, area, pie, bubble, radar, polar, and scatter.
- [DataTables](https://datatables.net) [[MIT](https://datatables.net/license/mit)] - DataTables is a plug-in for the jQuery Javascript library. It is a highly flexible tool, built upon the foundations of progressive enhancement, that adds all of these advanced features to any HTML table.
- [Jquery](https://jquery.com) [[MIT](https://tldrlegal.com/license/mit-license)] - jQuery is a fast, small, and feature-rich JavaScript library. It makes things like HTML document traversal and manipulation, event handling, animation, and Ajax much simpler with an easy-to-use API that works across a multitude of browsers. With a combination of versatility and extensibility, jQuery has changed the way that millions of people write JavaScript.
- [SMSGateway](https://smsgateway.me) - SMS Gateway API is a service that allows you to send and received messages programmically from your android phone.

# License
Barangay Management Information System (BMIS) licensed as [MIT](https://github.com/rhalp10/BMIS/blob/master/LICENSE)
