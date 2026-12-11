<?php
// About BMIS: what the system is and what it keeps, under the barangay's own letterhead
// (the same as the sign-in page). Public: opened from the sign-in page without logging in.
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/layout/letterhead.php';
$letterhead = bmis_letterhead($db);
$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$barangay = $letterhead['name'] !== '' ? 'Barangay ' . $letterhead['name'] : 'the barangay';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>About · BMIS</title>
<?php if ($letterhead['seal'] !== '') { ?><link rel="icon" href="<?php echo $letterhead['seal']; ?>"><?php } ?>
<link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/css/bmis-theme.css?v=<?php echo filemtime(__DIR__ . '/assets/css/bmis-theme.css'); ?>">
<link rel="stylesheet" href="assets/css/bmis-vucrms.css?v=<?php echo filemtime(__DIR__ . '/assets/css/bmis-vucrms.css'); ?>">
</head>
<body class="login-page">
<div class="login-box about-box">
	<div class="login-logo">
<?php if ($letterhead['seal'] !== '') { ?>
		<img class="login-seal-img" src="<?php echo $letterhead['seal']; ?>" alt="Seal of <?php echo $h($barangay); ?>">
<?php } ?>
	</div>
	<div class="card card-outline card-primary">
		<div class="card-header">
<?php if ($letterhead['name'] !== '') { ?>
			<p class="h1"><b>Barangay</b> <?php echo $h($letterhead['name']); ?></p>
			<p class="login-place"><?php echo $h($letterhead['place']); ?></p>
<?php } else { ?>
			<p class="h1"><b>BMIS</b></p>
<?php } ?>
		</div>
		<div class="card-body about-card">
			<h1 class="h3 fw-bold">About BMIS</h1>
			<p class="lead mb-0">The Barangay Management Information System keeps the records of <?php echo $h($barangay); ?> in one place, so the hall can serve residents faster and report to the city on time.</p>

			<h2>What it keeps</h2>
			<ul class="about-modules">
				<li><b>Residents and households</b>: profiles, sectors such as senior citizens, solo parents and persons with disability</li>
				<li><b>Clearances and permits</b>: issued with their OR numbers, plus community tax certificates (cedula)</li>
				<li><b>Peace and order</b>: blotter cases and Katarungang Pambarangay hearings</li>
				<li><b>Finance</b>: collections, disbursements and the annual budget</li>
				<li><b>Health and sanitation</b>: medicines, vaccinations, births and deaths</li>
				<li><b>Projects and procurement</b></li>
				<li><b>Ordinances and resolutions</b>, with the sessions that passed them</li>
				<li><b>Disaster response</b>: evacuation centers, evacuees and relief</li>
				<li><b>Business registry</b> and barangay business permits</li>
				<li><b>Barangay officials</b> and <b>announcements</b></li>
				<li><b>Reports</b> for the city and the national government</li>
			</ul>

			<h2>Your information</h2>
			<p>Resident records are personal information protected by the Data Privacy Act of 2012 (Republic Act No. 10173). Only barangay officials and staff with an account can open them, and each account sees only the parts of the system its position needs.</p>

			<p class="mt-4 mb-0"><a class="btn btn-primary" href="index.php">Sign in</a></p>
		</div>
	</div>
	<p class="login-foot"><span class="republic">Republic of the Philippines</span>Barangay Management Information System</p>
</div>
</body>
</html>
