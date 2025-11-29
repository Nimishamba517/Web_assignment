<?php
function clean($k) {
  return isset($_POST[$k]) ? htmlspecialchars(trim($_POST[$k])) : '';
}

$required = ['name','email','phone','address_current','college','course','agree'];
$errors = [];

foreach ($required as $r) {
  if (empty($_POST[$r])) $errors[] = "Required field missing: $r";
}

// sanitize fields
$name = clean('name');
$dob = clean('dob');
$email = filter_var(clean('email'), FILTER_VALIDATE_EMAIL) ? clean('email') : '';
$phone = clean('phone');
$nationality = clean('nationality');
$address_current = clean('address_current');
$city = clean('city');
$state = clean('state');
$pincode = clean('pincode');
$college = clean('college');
$course = clean('course');
$branch = clean('branch');
$year = clean('year');
$languages = isset($_POST['languages']) ? array_map('htmlspecialchars', $_POST['languages']) : [];
$gender = isset($_POST['gender']) ? htmlspecialchars($_POST['gender']) : '';

// validation
if (!$email) $errors[] = "Invalid email.";
if (!preg_match('/^\d{10}$/', preg_replace('/\D/','',$phone))) $errors[] = "Phone should have 10 digits.";

// photo upload
$uploadedFilename = '';
if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
  $file = $_FILES['photo'];
  if ($file['error'] === UPLOAD_ERR_OK) {
    $maxBytes = 2 * 1024 * 1024;
    if ($file['size'] > $maxBytes) {
      $errors[] = "Photo exceeds 2MB.";
    } else {
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mime = finfo_file($finfo, $file['tmp_name']);
      finfo_close($finfo);
      $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
      if (!in_array($mime, $allowed)) {
        $errors[] = "Unsupported photo type. Use JPG/PNG/GIF/WebP.";
      } else {
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $safe = preg_replace('/[^A-Za-z0-9_\-]/','_',strtolower($name));
        $uploadedFilename = $safe . '_' . time() . '.' . $ext;
        $destination = $uploadDir . '/' . $uploadedFilename;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
          $errors[] = "Could not save uploaded photo.";
        }
      }
    }
  } else {
    $errors[] = "Photo upload error code: " . $file['error'];
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Submission Result</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <main class="container">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-error">
        <strong>There were problems with your submission:</strong>
        <ul>
          <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Please go back and correct the highlighted fields.</p>
      </div>
    <?php else: ?>
      <div class="alert alert-success">
        <strong>Application submitted successfully.</strong>
        <p>Below are the details you provided. Keep this page for your records.</p>
      </div>

      <div class="detail-card">
        <div class="detail-row"><strong>Name</strong><p><?= $name ?></p></div>
        <div class="detail-row"><strong>DOB</strong><p><?= $dob ?></p></div>
        <div class="detail-row"><strong>Email</strong><p><?= $email ?></p></div>
        <div class="detail-row"><strong>Phone</strong><p><?= $phone ?></p></div>
        <div class="detail-row"><strong>Nationality</strong><p><?= $nationality ?></p></div>
        <div class="detail-row"><strong>Current Address</strong><p><?= nl2br($address_current) ?></p></div>
        <div class="detail-row"><strong>City / State / Pincode</strong><p><?= $city ?> / <?= $state ?> / <?= $pincode ?></p></div>
        <div class="detail-row"><strong>College</strong><p><?= $college ?></p></div>
        <div class="detail-row"><strong>Course</strong><p><?= $course ?> <?= $branch ? ' - ' . $branch : '' ?></p></div>
        <div class="detail-row"><strong>Year</strong><p><?= $year ?></p></div>
        <div class="detail-row"><strong>Gender</strong><p><?= $gender ?></p></div>
        <div class="detail-row"><strong>Languages</strong><p><?= !empty($languages) ? implode(', ', $languages) : 'None' ?></p></div>
        <?php if ($uploadedFilename): ?>
          <div class="detail-row"><strong>Uploaded Photo</strong>
            <p><a href="uploads/<?= rawurlencode($uploadedFilename) ?>" target="_blank" rel="noopener">View photo</a></p>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
