# BMIS design direction

Chosen by the product owner on 2026-10-29: **Official records office.** The interface
should feel like the barangay's own records office and printed forms, calm and
trustworthy, not like a generic web dashboard.

Dial: ENERGY 1 / RHYTHM 2 / MOTION 2

## Who uses it

Barangay hall staff and officials, at the counter and at the desk, on Windows PCs.
They issue clearances, keep ledgers and print reports for the City Treasury.

## Identity

- The barangay is the author of every screen: its seal and name head the app,
  the way they head every printed clearance.
- Screens read like documents: a titled page, ruled tables, totals under a double
  rule (the accounting convention, the one place a double rule is used), statuses
  marked like rubber stamps.

## Palette (2 core + neutrals)

| Role | Color | Reason |
|---|---|---|
| Ink green | `#0e3b2c` | The existing sidebar green, used as the "ink" for rules, table heads and headings. |
| Action green | `#0f7a4c` (hover `#0b6a43`) | The approved BMIS green, deepened so white text on it passes WCAG AA (5.4:1; the old `#14aa6c` was 3.0:1). Actions only: buttons, links, the current menu item. |
| Signal green | `#14aa6c` | The original BMIS green, kept for marks without text: focus rings, selected borders, progress bars. |
| Paper | `#f7f6f1` page, `#ffffff` sheets | Bond-paper tone behind white "sheets" (cards), so content reads as documents on a desk. |
| Rules | `#d9d6cb` | Thin ruling lines, like a ledger. |
| Muted text | `#4f6359` | Secondary text that still passes WCAG AA on paper and white. |

Status colors (released, denied, warning) are functional, not decorative, and appear
only as stamp marks.

## Typography

Updated 2026-10-30: the owner found Segoe UI + Georgia too generic. Both faces below ship
with Windows 10/11, so nothing is downloaded and the app stays offline-ready.

- Interface, labels, buttons, tables and every number: **Bahnschrift** (Windows' DIN
  typeface, the face of signage and plates). Reason: civic and precise; its figures make
  OR/CTC numbers and peso amounts easy to read and compare. Falls back to Segoe UI.
- Page, section and popup titles: the same **Bahnschrift**, semibold to bold and at its
  narrower (semi-condensed) width. Reason: one face reads as one system; weight and width
  give titles their rank. (Sitka Heading was dropped on 2026-10-30: the owner found the
  serif titles generic.)
- Money, OR, CTC and other numbers use tabular figures so columns line up like a ledger.
- No monospace and no wide-tracked uppercase labels. Stamp marks are the one place
  for capitals (rubber stamps are set in caps), with modest tracking.

## Motif (repeated on every page)

- Page header: a bold, narrow title with the page's main buttons beside it. The barangay is named once, in the sidebar (the line above each title was dropped on 2026-10-30 as redundant). (The double rule that
  ran under every title was dropped on 2026-10-30: the owner found it generic.)
- Tables are ledgers: an ink-green rule under the column heads, thin ruling between
  rows, totals under a double rule.
- Statuses are **stamps**: outlined, square-cornered, in caps.

## Shape and depth

- Corners: 4px on buttons, inputs, sheets; square on stamps. Documents are square.
- No shadows on sheets; they sit flat on the paper with a thin border. Popups keep
  a shadow because they really are above the page.
- No gradients, glow, blur or decorative patterns.

## Icons

Icons are wayfinding, never decoration (owner, 2026-11-25: the old icon tiles looked
machine-made).

- The sidebar keeps one outline icon per module, in the colour of its label, a step
  quieter; they help find a module at a glance.
- An icon alone is the label only where a word does not fit: the row menu (⋯), close (×),
  the notification bell, the menu toggle. Those carry an aria-label.
- Buttons and links say what they do in words, with no icon in front ("Add official",
  "Print", "Delete").
- No icon tile before row titles. Facts an icon used to hint at are written out (the
  Collection / Disbursement badge, "Incident" / "Complaint"). A person without a photo
  gets their initial in a light circle.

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
