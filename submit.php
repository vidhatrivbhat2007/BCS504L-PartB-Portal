<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function clean_input(string $value): string {
    $collapsed = preg_replace('/\s+/', ' ', $value);
    return trim($collapsed ?? '');
}

$fullName = clean_input($_POST['full_name'] ?? '');
$usn      = strtoupper(clean_input($_POST['usn'] ?? ''));
$email    = clean_input($_POST['email'] ?? '');
$phone    = preg_replace('/\D/', '', $_POST['phone'] ?? '');
$semester = clean_input($_POST['semester'] ?? '');
$track    = clean_input($_POST['track'] ?? '');
$notes    = clean_input($_POST['notes'] ?? '');

$errors = [];

if ($fullName === '' || strlen($fullName) < 2) {
    $errors[] = 'Please enter a valid full name.';
}
if ($usn === '' || !preg_match('/^[A-Z0-9]{6,15}$/', $usn)) {
    $errors[] = 'Please enter a valid USN (6-15 alphanumeric characters).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (!preg_match('/^\d{10}$/', $phone)) {
    $errors[] = 'Please enter a valid 10-digit phone number.';
}
if ($semester === '') {
    $errors[] = 'Please select your semester.';
}
if ($track === '') {
    $errors[] = 'Please select a session track.';
}

date_default_timezone_set('Asia/Kolkata');
$submittedAt = date('d M Y, h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Summary — BCSL504 Assignment 2</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <a class="brand" href="index.php">BCSL504 • Registration</a>
    </div>
  </header>

  <main class="container">
    <section class="hero">
      <span class="eyebrow">Assignment 2 • Response</span>
      <h1><?= empty($errors) ? 'Registration Confirmed' : 'Please Fix Form Errors' ?></h1>
      <p class="subtitle">Processed securely on the server using PHP POST handling.</p>
    </section>

    <div class="card">
      <?php if (!empty($errors)): ?>
        <div class="alert-error">
          <strong>Submission rejected:</strong>
          <ul>
            <?php foreach ($errors as $err): ?>
              <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="actions">
          <a class="btn btn-primary" href="index.php">Back to Form</a>
        </div>
      <?php else: ?>
        <span class="badge-ok">Verified Submission</span>
        <table class="summary-table">
          <tr>
            <th>Full Name</th>
            <td><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <th>USN</th>
            <td><?= htmlspecialchars($usn, ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <th>Email</th>
            <td><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <th>Phone</th>
            <td><?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <th>Semester</th>
            <td><?= htmlspecialchars($semester, ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <th>Session Track</th>
            <td><?= htmlspecialchars($track, ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <th>Remarks</th>
            <td><?= $notes !== '' ? nl2br(htmlspecialchars($notes, ENT_QUOTES, 'UTF-8')) : '—' ?></td>
          </tr>
          <tr>
            <th>Submitted At</th>
            <td><?= htmlspecialchars($submittedAt, ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
        </table>

        <div class="actions">
          <button type="button" class="btn btn-primary" onclick="window.print()">Print / Save PDF</button>
          <a class="btn" href="index.php">Register Another</a>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container">Vidhathri V Bhat • 4PM24CS178 • BCSL504 Assignment 2</div>
  </footer>
</body>
</html>