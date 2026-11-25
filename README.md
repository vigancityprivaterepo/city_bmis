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
3. Create an empty database named `bmis_db`. Step 4 loads `db/bmis_db.sql` into it: a clean start for a barangay of the City of Vigan, Ilocos Sur (address Mindoro, City of Vigan; Vigan's 39 barangays with their PSGC codes; the City of Vigan seal as both logos). It has the tables and reference lists only, no residents or transactions, and one login: `admin` / `admin`. Change that password and set the barangay's own address and seal (Clearance & Forms > Barangay address and Logos) right after installing.
4. Apply the migrations: `php db/migrate.php` (from the project root, after step 5). It applies every file in `db/migrations/` that has not run yet, in filename order, and records each one in the `schema_migrations` table, so it is safe to run after every update. A database whose migrations were applied by hand before this runner existed needs `php db/migrate.php --baseline` once; `--status` lists applied and pending migrations.
5. Copy `.env.example` to `.env` and set your database host, port, name, user and password. Set `DB_PORT` to the port in your `my.ini` (XAMPP uses 3306 by default; some installs use 3307). All database connections read these settings, so no PHP files need editing.
6. If the project is **not** at `C:\xampp\htdocs\BMIS-master`, change the absolute path to `layout/wrap.php` in three places: the two `php_value auto_prepend_file` lines at the bottom of `.htaccess` (Apache with mod_php, as in XAMPP) and the `auto_prepend_file` line in `.user.ini` (hosts running PHP-FPM/CGI). That file puts every page inside the app layout. **A wrong path is a fatal error on every page, including the login page.** Run `php tests/nav.php` in the deployed folder: its "Deployment" checks fail if a path is wrong.
7. Open `http://localhost/BMIS-master/`.

**Setup (Docker)**

One web container (PHP 8.5 + Apache) and one MariaDB 11.4 container, configured like the XAMPP setup (case-insensitive table names, no strict SQL mode, Asia/Manila time).

1. `cp docker/.env.example docker/.env` and set `DB_ROOT_PASS` and `DB_PASS`. `docker/.env` is git-ignored and never copied into the image; the project's own `.env` is for XAMPP and is not used.
2. `docker compose -f docker/compose.yml up -d --build`
3. Open `http://localhost:8080` (change `BMIS_HTTP_PORT` in `docker/.env` if 8080 is taken).

On every start the web container waits for the database and runs `php db/migrate.php`. An empty database gets `db/bmis_db.sql` (the clean Vigan start, login `admin` / `admin`) plus all migrations; with `BMIS_DEMO_DATA=1` in `docker/.env` it also gets the demo records below, for testing; after an update only the new migrations run. Data lives in Docker volumes: `db-data` (the database), `uploads` (announcement pictures) and `logs`. The database port is not published.

- Back up: the Barangay Secretary uses Account > Backup in the app (one `.sql.gz` of that barangay's database). Server-wide: `docker compose -f docker/compose.yml exec db sh -c 'mariadb-dump -uroot -p"$MARIADB_ROOT_PASSWORD" --databases bmis_db' > backup.sql`. Announcement pictures live in the `uploads` volume, not the database.
- Update: `git pull`, then `docker compose -f docker/compose.yml up -d --build`
- Run the tests inside the container: `docker cp tests bmis-web-1:/var/www/html/tests`, then `docker compose -f docker/compose.yml exec -e TEST_BASE_URL=http://localhost web php tests/smoke.php` (the image does not ship the tests).

**One database per barangay**

Every barangay has its own address and its own database; logins and records never cross between them.

- Address: `http://localhost/BMIS-master/<code>/`, for example `/BMIS-master/mindoro/` (on Docker `http://localhost:8080/mindoro/`). The login page shows that barangay's name and seal, accounts are checked against that barangay's database only, and every page keeps the barangay in its links. A session from one barangay is refused at another barangay's address; an unknown or disabled code answers 404. The address without a code still uses `DB_NAME`, as before.
- The list of barangays is in the central database `bmis_central` (`DB_CENTRAL` in `.env`). Manage it from the project root:
  ```
  php db/barangay.php init                                  # once: create the central list
  php db/barangay.php add mindoro "Mindoro" --db=bmis_db    # use an existing database
  php db/barangay.php add tamag "Tamag"                     # new, empty database bmis_tamag; prints the first login
  php db/barangay.php list
  php db/barangay.php disable tamag                         # blocks the address, keeps the data
  php db/barangay.php migrate-all                           # after an update: new migrations for every barangay
  ```
  A new barangay starts from the clean Vigan database with its own name and one login, `admin` with a random password shown once. Its Secretary then creates the other accounts in Accounts.
- The address without a barangay (`http://localhost/BMIS-master/`) is the **MIS admin side** at `/admin/`: MIS staff sign in with an account from the central database, see every barangay with its residents and accounts, add a barangay (its database is created and its first login shown once), disable or enable one, and open its address. Create MIS accounts with `php db/barangay.php mis-user <username> "<Full name>"` (the password is shown once). Barangay pages never open without a barangay in the address, and the admin side never opens under one. Until `init` has been run, BMIS still works as a single barangay at the plain address.
- Docker runs `init` and `migrate-all` on every start; add barangays with `docker compose -f docker/compose.yml exec web php db/barangay.php add <code> "<Name>"`.
- `php tests/tenant.php` checks the separation (it creates and removes a barangay "zztest").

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
A real install has only `admin` / `admin`. The logins below exist only in the optional demo records (`db/demo_data.sql`: 13 residents, officials, releases, budgets and reports), which the automated tests use. Load them into a new, empty database with `php db/migrate.php --with-demo` (Docker: `BMIS_DEMO_DATA=1`); never on a database with real records. Passwords are stored hashed.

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
