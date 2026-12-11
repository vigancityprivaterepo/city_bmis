# BMIS design direction

Updated 2026-12-10: **the look of the city's VUCRMS.** BMIS now matches the City of
Vigan's Unified Central Record Management System (AdminLTE 3, emerald), so staff who
use both see one family of systems. It replaces the "official records office" direction
of 2026-10-29 (paper, ink green, Bahnschrift, stamp-style statuses); the stamp-style
statuses are kept.

Dial: ENERGY 1 / RHYTHM 2 / MOTION 2

## Who uses it

Barangay hall staff and officials, at the counter and at the desk, on Windows PCs.
They issue clearances, keep ledgers and print reports for the City Treasury.

## Identity

- The barangay is the author of every screen: its seal and name head the sidebar and
  the sign-in box.
- The City Hall photo sits behind the sign-in page (darkened) and behind the content
  of every page (under a 90% light wash), as in VUCRMS.
- Pages are AdminLTE pages: a plain title with the page's main buttons beside it, then
  white cards with a light shadow.

## Palette

| Role | Color | Reason |
|---|---|---|
| Primary (emerald) | `#047857` (hover `#065f46`, pressed `#064e3b`) | The VUCRMS primary. White text on it passes WCAG AA. Buttons, links, the current menu item. |
| Light emerald | `#34d399`, `#d1fae5` | Focus borders and selected backgrounds. |
| Sidebar | `#343a40`, text `#c2c7d0` | AdminLTE dark sidebar. The current page is an emerald pill; the current submodule a light pill. |
| Page | `#f4f6f9`, cards `#ffffff` | AdminLTE content background (here, the wash over the photo). |
| Borders | `#dee2e6` | Table and card rules. |
| Muted text | `#6c757d` | Secondary text. |

Success, danger, warning and info keep the Bootstrap/AdminLTE colours.

## Typography

- One face everywhere: **Source Sans 3** (the AdminLTE face, as in VUCRMS), shipped in
  `assets/fonts` so the app stays offline-ready.
- Page titles 29px, regular weight; card titles 17-18px. Sizes are in px, not rem,
  because the Bootstrap 3 pages set the root font to 10px.
- Money, OR, CTC and other numbers use tabular figures so columns line up.

## Shape and depth

- Corners: 4px on buttons, inputs and cards.
- Cards carry the AdminLTE shadow (`0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2)`),
  no border. Popups keep a deeper shadow.
- Statuses stay stamp marks (bmis-theme.css).

## Icons

- Sidebar, top bar and sign-in icons are **Font Awesome Free** (solid), shipped in
  `assets/vendor/fontawesome`. `layout/nav.php` keeps its Bootstrap Icons names;
  `bmis_fa()` in `layout/shell.php` maps each to the Font Awesome icon drawn for it.
  Add a mapping there when a module gets a new icon.
- Page content may still use Bootstrap Icons (still loaded).
- Icons stay wayfinding, not decoration: buttons and links say what they do in words.

## Where the styles live

- `assets/css/bmis-shell.css`: the shell (sidebar, top bar, footer, content background).
- `assets/css/bmis-vucrms.css`: loaded last on every page (after the page's own
  stylesheets) and on the sign-in, About and MIS admin pages. It restyles Bootstrap 5
  pages (over `bmis-theme.css`) and the old Bootstrap 3/4 module pages.
- `assets/css/bmis-theme.css`: the earlier theme, still loaded underneath.

## Motion

MOTION 2 (owner asked for smooth animations and transitions, 2026-10-30). Every movement
has a job and nothing loops; all of it is off when the system asks for reduced motion.

- Page entrance: the page header, then its content, rise in briefly (~0.3s) so the eye
  starts at the title of the new page.
- Popups ease up into place; the notification list drops in.
- Saved / error messages slide in so they are noticed.
- Share and budget bars grow from zero, because the proportion is what they show.
- Hover, focus and press: colours fade (~0.15s); buttons sink a pixel when pressed.
- The sidebar opens a module on click (one at a time); its submodules slide open and
  its arrow turns with them. Nothing opens on hover, so the menu never shifts under the
  pointer.
- Issue clearance: Next slides the new step in from the right, Back from the left, and
  the step bar fills along each step as it is reached.

## Exceptions chosen by the owner

- The Dashboard keeps its coloured resident panels and the population pie chart
  (2026-10-29). Leave them as they are when restyling other pages.
