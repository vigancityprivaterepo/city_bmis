<?php
session_start();

if (isset($_SESSION['id'])) {
	header('location:home.php');
	exit;
}

// The sign-in page is the barangay's letterhead: its seal, name and place come from
// Clearance & Forms > Barangay address and Logos.
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/layout/letterhead.php';
$letterhead = bmis_letterhead($db);
$office = ['brgy_Name' => $letterhead['name']];
$place = $letterhead['place'];
$seal = $letterhead['seal'];
$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

// Sign-in runs before any output so success can redirect straight to home.php
// and a failure shows inline in the form instead of a browser alert.
$error = '';
$username = '';
if (isset($_POST['submit'])) {
	$username = trim($_POST['username'] ?? '');
	$password = $_POST['password'] ?? '';

	$stmt = mysqli_prepare($db, "SELECT * FROM accounts WHERE Username = ?");
	mysqli_stmt_bind_param($stmt, 's', $username);
	mysqli_stmt_execute($stmt);
	$accnt = mysqli_fetch_array(mysqli_stmt_get_result($stmt));

	if ($accnt && password_verify($password, $accnt['Password'])) {
		if (password_needs_rehash($accnt['Password'], PASSWORD_DEFAULT)) {
			$rehash = mysqli_prepare($db, "UPDATE accounts SET Password = ? WHERE ID = ?");
			$newHash = password_hash($password, PASSWORD_DEFAULT);
			mysqli_stmt_bind_param($rehash, 'si', $newHash, $accnt['ID']);
			mysqli_stmt_execute($rehash);
		}
		session_regenerate_id(true);
		$_SESSION['id'] = $accnt['ID'];
		$_SESSION['tenant'] = defined('BMIS_TENANT') ? BMIS_TENANT : ''; // the barangay this login belongs to
		$_SESSION['LOGIN_STATUS'] = true;
		$_SESSION['position'] = $accnt['Position'];
		$_SESSION['USER'] = $username;
		$_SESSION['committee'] = $accnt['Committee'];
		$_SESSION['emailaddress'] = $accnt['Emailaddress'];
		$_SESSION['device_Id'] = $accnt['device_Id'];
		$_SESSION['positionID'] = $accnt['position_id'];
		$_SESSION['fullname'] = $accnt['Fullname'];
		$_SESSION['position_id'] = $accnt['position_id'];
		header('Location: home.php');
		exit;
	}
	// One message for both cases so the form does not reveal which usernames exist.
	$error = 'Wrong username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in · BMIS</title>
<?php if ($seal !== '') { ?><link rel="icon" href="<?php echo $seal; ?>"><?php } ?>
<link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/css/bmis-theme.css?v=<?php echo filemtime(__DIR__ . "/assets/css/bmis-theme.css"); ?>">
</head>
<body>
<div class="login-page">
	<section class="login-brand">
		<p class="republic">Republic of the Philippines</p>
<?php if ($office['brgy_Name'] !== '') { ?>
		<h1>Barangay <?php echo $h($office['brgy_Name']); ?></h1>
		<p class="place"><?php echo $h($place); ?></p>
<?php } else { ?>
		<h1>BMIS</h1>
<?php } ?>
		<hr class="rule">
		<p class="system">Barangay Management Information System</p>
	</section>
	<main class="login-form">
		<div class="login-card">
			<div class="text-center mb-4">
<?php if ($seal !== '') { ?>
				<img class="login-logo mb-3" src="<?php echo $seal; ?>" alt="Seal of Barangay <?php echo $h($office['brgy_Name']); ?>">
<?php } ?>
				<h2 class="h4 fw-bold mb-1">Sign in</h2>
			</div>
			<form method="POST" class="card card-body">
<?php if ($error !== '') { ?>
				<div class="alert alert-danger py-2" role="alert"><?php echo $h($error); ?></div>
<?php } ?>
				<div class="mb-3">
					<label class="form-label" for="username">Username</label>
					<input class="form-control" type="text" id="username" name="username" value="<?php echo $h($username); ?>" required <?php echo $error !== '' ? '' : 'autofocus'; ?> autocomplete="username">
				</div>
				<div class="mb-3">
					<label class="form-label" for="password">Password</label>
					<div class="input-group">
						<input class="form-control" type="password" id="password" name="password" required <?php echo $error !== '' ? 'autofocus' : ''; ?> autocomplete="current-password">
						<button class="btn btn-outline-primary" type="button" id="togglePassword" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
					</div>
				</div>
				<button class="btn btn-primary w-100" type="submit" name="submit" value="Enter">Sign in</button>
			</form>
			<p class="text-center small mt-3 mb-0"><a href="about.php">About BMIS</a></p>
		</div>
	</main>
</div>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
	var field = document.getElementById('password');
	var show = field.type === 'password';
	field.type = show ? 'text' : 'password';
	this.setAttribute('aria-pressed', show ? 'true' : 'false');
	this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
	this.firstElementChild.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
});
</script>


</body>
</html>
