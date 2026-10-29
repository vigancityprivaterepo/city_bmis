# BMIS design direction

Chosen by the product owner on 2026-10-29: **Official records office.** The interface
should feel like the barangay's own records office and printed forms, calm and
trustworthy, not like a generic web dashboard.

Dial: ENERGY 1 / RHYTHM 2 / MOTION 1

## Who uses it

Barangay hall staff and officials, at the counter and at the desk, on Windows PCs.
They issue clearances, keep ledgers and print reports for the City Treasury.

## Identity

- The barangay is the author of every screen: its seal and name head the app,
  the way they head every printed clearance.
- Screens read like documents: a titled page, ruled tables, totals under a double
  rule, statuses marked like rubber stamps.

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

- Headings (page titles, card titles, popup titles): **Georgia**, falling back to
  Times New Roman. Reason: the printouts (clearances, reports) are set in a Times-style
  serif, so the screen and the paper match; Georgia ships with Windows, no download.
- Everything else: **Segoe UI** (system). Reason: the hall PCs run Windows; it is the
  most legible UI face there and needs no download.
- Money, OR, CTC and other numbers use tabular figures so columns line up like a ledger.
- No monospace and no wide-tracked uppercase labels. Stamp marks are the one place
  for capitals (rubber stamps are set in caps), with modest tracking.

## Motif (repeated on every page)

- Page header: barangay line, serif title, and a **double rule** beneath it, like
  the header of a printed form.
- Tables are ledgers: an ink-green rule under the column heads, thin ruling between
  rows, totals under a double rule.
- Statuses are **stamps**: outlined, square-cornered, in caps.

## Shape and depth

- Corners: 4px on buttons, inputs, sheets; square on stamps. Documents are square.
- No shadows on sheets; they sit flat on the paper with a thin border. Popups keep
  a shadow because they really are above the page.
- No gradients, glow, blur or decorative patterns.

## Motion

Hover and focus states only, plus the sidebar's hover preview of submodules (it
answers the pointer, it never loops). Respect reduced-motion settings.

## Exceptions chosen by the owner

- The Dashboard keeps its coloured resident panels and the population pie chart
  (2026-10-29). Leave them as they are when restyling other pages.
