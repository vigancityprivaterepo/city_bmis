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

// Count cards. Each: [label, value, icon (bootstrap-icons name), tone (green|teal|amber|red|violet|ink),
// href (optional: the card filters the list), active (optional), id (optional, on the number)].
function ui_stats(array $cards) {
    $out = '<div class="stat-row">';
    foreach ($cards as $c) {
        $tag = !empty($c['href']) ? 'a' : 'div';
        $out .= '<' . $tag . ' class="stat-card tone-' . ui_e($c['tone'] ?? 'green') . (!empty($c['active']) ? ' active' : '') . '"'
            . ($tag === 'a' ? ' href="' . ui_e($c['href']) . '"' . (!empty($c['active']) ? ' aria-current="page"' : '') : '') . '>'
            . '<span class="stat-icon" aria-hidden="true"><i class="bi bi-' . ui_e($c['icon']) . '"></i></span>'
            . '<span><span class="stat-label d-block">' . ui_e($c['label']) . '</span><span class="stat-value d-block"' . (!empty($c['id']) ? ' id="' . ui_e($c['id']) . '"' : '') . '>' . ui_e($c['value']) . '</span></span>'
            . '</' . $tag . '>';
    }
    return $out . '</div>';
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
