<?php
session_start();

if (isset($_SESSION['id'])) {
	header('location:home.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in · BMIS</title>
<link rel="shortcut icon" href="Icon/indang logo.png">
<link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/css/bmis-theme.css?v=<?php echo filemtime(__DIR__ . "/assets/css/bmis-theme.css"); ?>">
<style>
	.login-page { min-height: 100vh; display: flex; }
	.login-brand {
		flex: 1 1 45%;
		background: #0e3b2c;
		color: #e6f4ed;
		display: flex;
		flex-direction: column;
		justify-content: center;
		padding: 3rem;
	}
	.login-brand h1 { font-size: 3rem; font-weight: 800; letter-spacing: .06em; color: #fff; margin: 0; }
	.login-brand p { color: #bfe3d3; max-width: 26rem; margin-top: .75rem; }
	.login-form { flex: 1 1 55%; display: flex; align-items: center; justify-content: center; padding: 2rem; }
	.login-card { width: 100%; max-width: 380px; }
	.login-logo { width: 88px; height: 88px; border-radius: 50%; object-fit: cover; background: #fff; border: 3px solid #14aa6c; }
	@media (max-width: 800px) {
		.login-page { flex-direction: column; }
		.login-brand { padding: 2rem; flex-basis: auto; }
		.login-brand h1 { font-size: 2rem; }
	}
</style>
</head>
<body>
<div class="login-page">
	<section class="login-brand">
		<h1>BMIS</h1>
		<p>Barangay Management Information System</p>
	</section>
	<main class="login-form">
		<div class="login-card">
			<div class="text-center mb-4">
				<img class="login-logo mb-3" src="Picture/banaba.png" alt="Barangay logo">
				<h2 class="h4 fw-bold mb-1">Sign in</h2>
				<p class="text-secondary mb-0">Use your BMIS account.</p>
			</div>
			<form method="POST" class="card card-body shadow-sm">
				<div class="mb-3">
					<label class="form-label" for="username">Username</label>
					<input class="form-control" type="text" id="username" name="username" required autofocus autocomplete="username">
				</div>
				<div class="mb-3">
					<label class="form-label" for="password">Password</label>
					<div class="input-group">
						<input class="form-control" type="password" id="password" name="password" required autocomplete="current-password">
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

<?php
include('db.php');

if (isset($_POST['submit'])) {
	$username = trim($_POST['username'] ?? '');
	$password = $_POST['password'] ?? '';

	$stmt = mysqli_prepare($db, "SELECT * FROM accounts WHERE Username = ?");
	mysqli_stmt_bind_param($stmt, 's', $username);
	mysqli_stmt_execute($stmt);
	$qry = mysqli_stmt_get_result($stmt);
	$count = mysqli_num_rows($qry);

	if ($count > 0) {
		$accnt = mysqli_fetch_array($qry);

		if(password_verify($password, $accnt['Password'])){
				if (password_needs_rehash($accnt['Password'], PASSWORD_DEFAULT)) {
					$rehash = mysqli_prepare($db, "UPDATE accounts SET Password = ? WHERE ID = ?");
					$newHash = password_hash($password, PASSWORD_DEFAULT);
					mysqli_stmt_bind_param($rehash, 'si', $newHash, $accnt['ID']);
					mysqli_stmt_execute($rehash);
				}
				session_regenerate_id(true);
				$_SESSION['id'] = $accnt['ID'];
		$pos = $accnt['position_id'];
				$position=$accnt['Position'];
				$committee=$accnt['Committee'];
				$fullname = $accnt['Fullname'];
				$_SESSION['LOGIN_STATUS'] = true;
				$_SESSION['position'] = $position;
				$_SESSION['USER'] = $username;
				$_SESSION['committee'] = $committee;
				$_SESSION['emailaddress'] = $accnt['Emailaddress'];
				$_SESSION['device_Id'] = $accnt['device_Id'];
				$_SESSION['positionID'] = $pos;
				$_SESSION['fullname'] = $fullname;
				$_SESSION['position_id'] = $accnt['position_id'];
				echo "<script>alert('Welcome.');</script>";
				echo '<script>window.location = "home.php";</script>';


		}
		else {
		echo "<script>alert('Incorrect Password.');</script>";
		}

	}
	else {
	echo "<script>alert('Invalid username.');</script>";
	}

} 
?>

</body>
</html>
