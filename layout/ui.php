<?php
// List page pieces shared by every module (see bmis-theme.css "List pages" and
// assets/js/bmis-list.js): the page's main buttons beside its title, count cards, the
// toolbar (Filter, Export, Search) and the pager. No other dependency, so pages that
// do not load layout/app.php can use them too.
if (!function_exists('ui_e')) {

function ui_e($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}


// The page's main buttons; the shell shows them beside the page title. Buttons and links only.
function ui_actions($html) {
    return '<div class="bmis-page-actions">' . $html . '</div>';
}

// A list's counts, without cards. Each: [label, value, href (optional: a view of the list),
// active (optional), id (optional, on the number)]; icon and tone are accepted and ignored.
// Entries with an href become one "Show" dropdown with their counts; the others (plain
// totals such as a balance) become one line of text beside it.
function ui_stats(array $cards) {
    $views = array_values(array_filter($cards, function ($c) { return !empty($c['href']); }));
    $totals = array_values(array_filter($cards, function ($c) { return empty($c['href']); }));
    $out = '';
    if (count($views) >= 2) {
        $out .= '<label class="form-label small mb-0" for="listView">Show</label>'
            . '<select class="form-select form-select-sm" id="listView" onchange="location.href = this.value">';
        foreach ($views as $c) {
            $out .= '<option value="' . ui_e($c['href']) . '"' . (!empty($c['active']) ? ' selected' : '') . '>'
                . ui_e($c['label']) . ' (' . ui_e($c['value']) . ')</option>';
        }
        $out .= '</select>';
    } else {
        $totals = $cards; // a single view is no choice: show it as a total
    }
    if ($totals) {
        $parts = [];
        foreach ($totals as $c) {
            $parts[] = ui_e($c['label']) . ': <strong' . (!empty($c['id']) ? ' id="' . ui_e($c['id']) . '"' : '') . '>' . ui_e($c['value']) . '</strong>';
        }
        $out .= '<p class="list-totals mb-0">' . implode(' <span aria-hidden="true">·</span> ', $parts) . '</p>';
    }
    return $out === '' ? '' : '<div class="list-views">' . $out . '</div>';
}

// Toolbar above a list: Filter (opens $filterHtml), Export (CSV of the rows shown), Search
// (narrows the rows as you type). $id names the list (its table has data-list="$id").
function ui_toolbar($id, $filterHtml = '', $exportName = '', $placeholder = 'Search', $filterOpen = false) {
    $out = '<div class="list-toolbar">';
    if ($filterHtml !== '') {
        $out .= '<button class="btn btn-sm btn-tool" type="button" data-list-filter="' . ui_e($id) . '" aria-expanded="' . ($filterOpen ? 'true' : 'false') . '" aria-controls="filter-' . ui_e($id) . '"><i class="bi bi-funnel-fill" aria-hidden="true"></i> Filter</button>';
    }
    if ($exportName !== '') {
        $out .= '<button class="btn btn-sm btn-tool" type="button" data-list-export="' . ui_e($id) . '" data-file="' . ui_e($exportName) . '"><i class="bi bi-file-earmark-arrow-down-fill" aria-hidden="true"></i> Export</button>';
    }
    $out .= '<input class="form-control form-control-sm list-search" type="search" data-list-search="' . ui_e($id) . '" placeholder="' . ui_e($placeholder) . '" aria-label="' . ui_e($placeholder) . '">';
    $out .= '</div>';
    if ($filterHtml !== '') {
        $out .= '<div class="list-filter" id="filter-' . ui_e($id) . '"' . ($filterOpen ? '' : ' hidden') . '>' . $filterHtml . '</div>';
    }
    return $out;
}

// Where the pager goes, under the list's table.
function ui_pager($id) {
    return '<div class="list-pager" data-list-pager="' . ui_e($id) . '"></div>';
}

}
