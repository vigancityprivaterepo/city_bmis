<?php
// Unit tests for layout/wrap.php decisions and legacy-page transforms.
// No web server needed: php tests/wrap.php

require __DIR__ . '/lib.php';
require_once BMIS_ROOT . '/layout/wrap.php';

$html = '<html><head><title>T</title></head><body><p>x</p></body></html>';
$ok = [
	'path' => 'Finance/Collection.php', 'method' => 'GET', 'headers' => [], 'content_type' => 'text/html; charset=UTF-8',
	'session' => ['id' => 1, 'position' => 'Barangay Secretary'], 'html' => $html, 'location' => false,
];

echo "Wrap decisions\n";
check('logged-in HTML page is wrapped', bmis_should_wrap($ok) === true);
check('unset content type counts as HTML', bmis_should_wrap(['content_type' => ''] + $ok) === true);
check('not logged in: not wrapped', bmis_should_wrap(['session' => []] + $ok) === false);
check('PDF: not wrapped', bmis_should_wrap(['content_type' => 'application/pdf'] + $ok) === false);
check('Excel export: not wrapped', bmis_should_wrap(['content_type' => 'application/xls'] + $ok) === false);
check('JSON: not wrapped', bmis_should_wrap(['content_type' => 'application/json'] + $ok) === false);
check('AJAX: not wrapped', bmis_should_wrap(['headers' => ['x-requested-with' => 'XMLHttpRequest']] + $ok) === false);
check('iframe: not wrapped', bmis_should_wrap(['headers' => ['sec-fetch-dest' => 'iframe']] + $ok) === false);
check('frame: not wrapped', bmis_should_wrap(['headers' => ['sec-fetch-dest' => 'frame']] + $ok) === false);
check('no <body>: not wrapped', bmis_should_wrap(['html' => '"success"'] + $ok) === false);
check('<BODY> uppercase still counts', bmis_should_wrap(['html' => '<HTML><BODY>x</BODY></HTML>'] + $ok) === true);
check('redirect: not wrapped', bmis_should_wrap(['location' => true] + $ok) === false);
foreach (['index.php', 'home.php', 'modules.php', 'footer.php', 'header.php', 'accountLogout.php',
	'Clearance_and_Forms/Clearances/BarangayClearance.php', 'Clearance_and_Forms/logs.php',
	'Peace_and_Order/lib/class.controller.php', 'tests/smoke.php', 'db/migrations/x.php'] as $p) {
	check("excluded path $p", bmis_should_wrap(['path' => $p] + $ok) === false);
}
check('module index.php is not the login page', bmis_should_wrap(['path' => 'Finance/index.php'] + $ok) === true);

echo "Legacy transform\n";
$legacy = '<!DOCTYPE html><html><head><title>T</title><script src="https://code.jquery.com/jquery-1.12.4.js"></script>'
	. '<link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">'
	. '<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>'
	. '<link rel="stylesheet" href="css/own.css"></head>'
	. '<body><a href="x.php" target="FraDisplay">X</a><a href="y.php" target="Fradisplay">Y</a></body></html>';
$t = bmis_transform_legacy($legacy, 'Finance/Collection.php');
check('title extracted', $t['title'] === 'T', $t['title']);
check('jQuery CDN rewritten to bundled copy', strpos($t['head'], '../assets/vendor/jquery/jquery-1.12.4.min.js') !== false && strpos($t['head'], 'code.jquery.com') === false, $t['head']);
check('Google Fonts link removed', strpos($t['head'], 'fonts.googleapis') === false);
check('maxcdn IE shim removed', strpos($t['head'], 'maxcdn') === false);
check('own stylesheet kept', strpos($t['head'], 'href="css/own.css"') !== false);
check('title not duplicated in head', stripos($t['head'], '<title') === false);
check('target=FraDisplay removed', strpos($t['body'], 'FraDisplay') === false);
check('target=Fradisplay (in-page iframe) kept', strpos($t['body'], 'target="Fradisplay"') !== false);

$t = bmis_transform_legacy('<html><head></head><body><p>a</p></body></html>', 'Clearance_and_Forms/Creator/CreateWorkingPermit.php');
check('relative asset prefix follows folder depth', bmis_transform_legacy('<html><head><script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script></head><body></body></html>', 'Clearance_and_Forms/Creator/X.php')['head'] === '<script src="../../assets/vendor/sweetalert/sweetalert.min.js"></script>');

$cdnHead = '<html><head>'
	. '<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">'
	. '<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>'
	. '<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>'
	. '<script src="//code.jquery.com/jquery-3.3.1.min.js"></script>'
	. '</head><body></body></html>';
$t = bmis_transform_legacy($cdnHead, 'Peace_and_Order/incident.php');
check('every known CDN URL rewritten', !preg_match('#(src|href)="(https?:)?//#', $t['head']), $t['head']);
$missing = [];
foreach (bmis_cdn_map() as $cdn => $local) {
	if (!is_file(BMIS_ROOT . '/' . $local)) {
		$missing[] = $local;
	}
}
check('every bundled file in the CDN map exists', !$missing, implode(', ', $missing));

$t = bmis_transform_legacy('<script>alert("before")</script><html><head></head><body onload="init()"><p>a</p></body></html><script>alert("Saved")</script>', 'Finance/Collection.php');
check('output before <html> kept', strpos($t['body'], 'alert("before")') !== false);
check('output after </html> kept', strpos($t['body'], 'alert("Saved")') !== false);
check('body onload still runs', strpos($t['body'], 'init()') !== false);

$t = bmis_transform_legacy('<html><head><title>x</title></head><div id="between">table here</div><body><p>a</p></body></html>', 'Barangay_Officials/chart.php');
check('content between </head> and <body> kept', strpos($t['body'], '<div id="between">table here</div>') !== false, $t['body']);
$t = bmis_transform_legacy('<html><head><title>x</title></head><div id="nobody">only content</div></html>', 'Barangay_Officials/chart.php');
check('page with no <body> tag keeps its content', strpos($t['body'], 'only content') !== false, $t['body']);

echo "Stray tags cannot break the shell\n";
$t = bmis_transform_legacy('<html><head></head><body><header></li></ul></div></nav></header><section class="content"><div class="row"><p>x</p></div></section></body></html>', 'Peace_and_Order/incident.php');
$count = function ($re) use ($t) { return preg_match_all($re, $t['body']); };
check('orphan </div> removed', $count('#<div\b#i') === $count('#</div>#i'), $t['body']);
check('orphan </nav> removed', $count('#</nav>#i') === 0, $t['body']);
check('real content kept', strpos($t['body'], '<section class="content"><div class="row"><p>x</p></div></section>') !== false, $t['body']);
$t = bmis_transform_legacy('<html><head></head><body><div class="a"><div class="b">open</body></html>', 'Finance/Collection.php');
check('unclosed <div>s closed at the end', $count('#<div\b#i') === $count('#</div>#i'), $t['body']);
$t = bmis_transform_legacy('<html><head></head><body><script>var s = "</div>";</script><div>ok</div></body></html>', 'Finance/Collection.php');
check('tags inside <script> are left alone', strpos($t['body'], 'var s = "</div>";') !== false, $t['body']);

exit(test_summary());
