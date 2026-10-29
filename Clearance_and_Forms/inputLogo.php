<?php
// Logos: the barangay seal and the city/municipal logo printed on clearances, reports
// and the sign-in page. Accepts JPG/JPEG and PNG; large images are scaled down to fit
// 600 x 600 so they fit the database's 1 MB write limit. The one place logos are
// changed (Report/changelogo.php and Special_Projects/inputLogo.php redirect here).
require_once __DIR__ . '/../layout/app.php';

// Clearance & Forms or Reports users may change logos (both modules print them).
$keys = bmis_role_module_keys($_SESSION['position'] ?? '', $_SESSION['committee'] ?? '');
if (empty($_SESSION['id']) || !array_intersect(['clearance', 'reports'], $keys)) {
    header('Location: ../index.php');
    exit;
}

const LOGO_NAMES = ['Barangay Logo' => 'Barangay seal', 'Municipal Logo' => 'City / municipal logo'];
const LOGO_MAX_SIDE = 600;
const LOGO_MAX_BYTES = 900 * 1024;

// Scale an image down to fit LOGO_MAX_SIDE, keeping its format (and PNG transparency).
// Returns the original bytes when it is already small enough.
function logo_fit($bytes, $mime) {
    $info = getimagesizefromstring($bytes);
    [$w, $h] = $info;
    if ($w <= LOGO_MAX_SIDE && $h <= LOGO_MAX_SIDE && strlen($bytes) <= LOGO_MAX_BYTES) {
        return $bytes;
    }
    if (!function_exists('imagecreatefromstring')) {
        return null;
    }
    $src = @imagecreatefromstring($bytes);
    if (!$src) {
        return null;
    }
    $scale = min(1, LOGO_MAX_SIDE / max($w, $h));
    $nw = max(1, (int) round($w * $scale));
    $nh = max(1, (int) round($h * $scale));
    $dst = imagecreatetruecolor($nw, $nh);
    if ($mime === 'image/png') {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
    }
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    ob_start();
    $mime === 'image/png' ? imagepng($dst, null, 9) : imagejpeg($dst, null, 85);
    $out = ob_get_clean();
    return $out;
}

$self = 'inputLogo.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $name = $_POST['logo_type'] ?? '';
    if (!isset(LOGO_NAMES[$name])) {
        app_redirect($self, false, 'Choose which logo to change.');
    }
    $file = $_FILES['logo'] ?? null;
    $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
        app_redirect($self, false, 'That file is too large to upload. Choose an image under 40 MB.');
    }
    $bytes = bmis_upload_contents('logo');
    if ($bytes === '') {
        app_redirect($self, false, 'Choose an image file first.');
    }
    $mime = bmis_logo_mime($bytes);
    if ($mime === null) {
        app_redirect($self, false, 'That file is not a JPG or PNG image. Save the logo as .jpg, .jpeg or .png and try again.');
    }
    $bytes = logo_fit($bytes, $mime);
    if ($bytes === null || strlen($bytes) > LOGO_MAX_BYTES) {
        app_redirect($self, false, 'The image could not be made small enough to save. Try a smaller image.');
    }
    $st = $db->prepare('UPDATE ref_logo SET logo_img = ? WHERE logo_Name = ?');
    $null = null;
    $st->bind_param('bs', $null, $name);
    $st->send_long_data(0, $bytes);
    if (!$st->execute() || $st->affected_rows < 0) {
        app_redirect($self, false, 'Saving the logo failed. Please try again.');
    }
    app_redirect($self, true, LOGO_NAMES[$name] . ' updated (' . ($mime === 'image/png' ? 'PNG' : 'JPEG') . '). Clearances and reports use it from now on.');
}

$flash = app_take_flash();
$current = [];
foreach (all_rows($db, "SELECT logo_Name, logo_img FROM ref_logo WHERE logo_Name IN ('Barangay Logo', 'Municipal Logo')") as $r) {
    $current[$r['logo_Name']] = $r['logo_img'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Logos'); ?>
    <style>
        .logo-frame { width: 140px; height: 140px; border: 1px solid var(--bmis-rule); border-radius: .25rem; background: #fff; display: flex; align-items: center; justify-content: center; }
        .logo-frame img { max-width: 128px; max-height: 128px; }
    </style>
</head>
<body>
    <?php echo app_alert($flash); ?>

    <div class="row g-3">
<?php foreach (LOGO_NAMES as $key => $label) { $img = $current[$key] ?? null; $mime = $img ? bmis_logo_mime($img) : null; ?>
        <div class="col-lg-6">
            <form class="card h-100" method="post" action="<?php echo e($self); ?>" enctype="multipart/form-data" id="form-<?php echo $key === 'Barangay Logo' ? 'barangay' : 'municipal'; ?>">
                <div class="card-header"><?php echo e($label); ?></div>
                <div class="card-body d-flex flex-wrap gap-3 align-items-start">
                    <div class="text-center">
                        <div class="logo-frame mb-1">
<?php if ($img) { ?>
                            <img class="js-preview" src="<?php echo bmis_image_data_uri($img); ?>" alt="Current <?php echo e(strtolower($label)); ?>">
<?php } else { ?>
                            <span class="text-secondary small js-preview-empty">No logo yet</span>
                            <img class="js-preview d-none" alt="">
<?php } ?>
                        </div>
                        <div class="small text-secondary js-caption"><?php echo $img ? 'Current · ' . ($mime === 'image/png' ? 'PNG' : ($mime === 'image/jpeg' ? 'JPEG' : 'other format')) : ''; ?></div>
                    </div>
                    <div class="flex-grow-1" style="min-width: 220px">
                        <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                        <input type="hidden" name="logo_type" value="<?php echo e($key); ?>">
                        <label class="form-label" for="logo-<?php echo md5($key); ?>">New image</label>
                        <input class="form-control js-file" type="file" id="logo-<?php echo md5($key); ?>" name="logo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                        <div class="form-text">JPG, JPEG or PNG. A square image with a plain or transparent background prints best; large images are scaled down automatically.</div>
                        <button class="btn btn-primary mt-3" type="submit"><i class="bi bi-upload" aria-hidden="true"></i> Save <?php echo e(strtolower($label)); ?></button>
                    </div>
                </div>
            </form>
        </div>
<?php } ?>
    </div>

<script>
// Show the chosen image in the frame before saving, and refuse other file types early.
document.querySelectorAll('.js-file').forEach(function (input) {
    input.addEventListener('change', function () {
        var form = input.closest('form');
        var file = input.files[0];
        var caption = form.querySelector('.js-caption');
        input.setCustomValidity('');
        if (!file) return;
        if (!/^image\/(jpeg|png)$/.test(file.type) && !/\.(jpe?g|png)$/i.test(file.name)) {
            input.setCustomValidity('Choose a JPG, JPEG or PNG image.');
            input.reportValidity();
            return;
        }
        var img = form.querySelector('.js-preview');
        var empty = form.querySelector('.js-preview-empty');
        img.src = URL.createObjectURL(file);
        img.alt = 'Preview of the new logo';
        img.classList.remove('d-none');
        if (empty) empty.remove();
        caption.textContent = 'Preview · not saved yet';
    });
});
</script>
</body>
</html>
