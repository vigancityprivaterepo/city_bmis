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
<link rel="stylesheet" href="assets/vendor/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="assets/vendor/fontawesome/css/solid.min.css">
<link rel="stylesheet" href="assets/css/bmis-vucrms.css?v=<?php echo filemtime(__DIR__ . "/assets/css/bmis-vucrms.css"); ?>">
</head>
<body class="login-page">
<div class="login-box">
	<div class="login-logo">
<?php if ($seal !== '') { ?>
		<img class="login-seal-img" src="<?php echo $seal; ?>" alt="Seal of Barangay <?php echo $h($office['brgy_Name']); ?>">
<?php } ?>
	</div>
	<div class="card card-outline card-primary">
		<div class="card-header">
<?php if ($office['brgy_Name'] !== '') { ?>
			<h1 class="h1"><b>Barangay</b> <?php echo $h($office['brgy_Name']); ?></h1>
			<p class="login-place"><?php echo $h($place); ?></p>
<?php } else { ?>
			<h1 class="h1"><b>BMIS</b></h1>
<?php } ?>
			<p class="login-place">Barangay Management Information System</p>
		</div>
		<div class="card-body">
			<p class="login-box-msg">Sign in to start your session</p>
			<form method="POST">
<?php if ($error !== '') { ?>
				<div class="alert alert-danger py-2" role="alert"><?php echo $h($error); ?></div>
<?php } ?>
				<label class="visually-hidden" for="username">Username</label>
				<div class="input-group mb-3">
					<input class="form-control" type="text" id="username" name="username" placeholder="Username" value="<?php echo $h($username); ?>" required <?php echo $error !== '' ? '' : 'autofocus'; ?> autocomplete="username">
					<span class="input-group-text"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
				</div>
				<label class="visually-hidden" for="password">Password</label>
				<div class="input-group mb-3">
					<input class="form-control" type="password" id="password" name="password" placeholder="Password" required <?php echo $error !== '' ? 'autofocus' : ''; ?> autocomplete="current-password">
					<button class="input-group-text login-reveal" type="button" id="togglePassword" aria-label="Show password" aria-pressed="false"><i class="fa-solid fa-eye" aria-hidden="true"></i></button>
				</div>
				<button class="btn btn-primary w-100" type="submit" name="submit" value="Enter">Sign in</button>
			</form>
		</div>
	</div>
	<p class="login-foot"><span class="republic">Republic of the Philippines</span><a href="about.php">About BMIS</a></p>
</div>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
	var field = document.getElementById('password');
	var show = field.type === 'password';
	field.type = show ? 'text' : 'password';
	this.setAttribute('aria-pressed', show ? 'true' : 'false');
	this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
	this.firstElementChild.className = show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
});
</script>


</body>
</html>
