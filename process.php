<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function clean($v) { return trim((string)($v ?? '')); }

// Allowed values (server-side whitelist)
$workshops = [
    'Web Development with PHP'      => ['Sat 10:00 AM - 1:00 PM', 'Sat 2:00 PM - 5:00 PM'],
    'AI & Machine Learning Basics'  => ['Sat 10:00 AM - 1:00 PM', 'Sun 10:00 AM - 1:00 PM'],
    'Cloud Computing 101'           => ['Sun 10:00 AM - 1:00 PM', 'Sun 2:00 PM - 5:00 PM'],
    'Cybersecurity Essentials'      => ['Sat 2:00 PM - 5:00 PM', 'Sun 2:00 PM - 5:00 PM'],
];
$branches  = ['CSE', 'AIML', 'ECE', 'ISE', 'Other'];
$years     = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
$levels    = ['Beginner', 'Intermediate', 'Advanced'];
$topics    = ['Projects', 'Internships', 'Hackathons', 'Placements', 'Open Source'];

$data = [
    'name'         => clean($_POST['name'] ?? ''),
    'usn'          => strtoupper(clean($_POST['usn'] ?? '')),
    'email'        => clean($_POST['email'] ?? ''),
    'mobile'       => clean($_POST['mobile'] ?? ''),
    'branch'       => clean($_POST['branch'] ?? ''),
    'year'         => clean($_POST['year'] ?? ''),
    'workshop'     => clean($_POST['workshop'] ?? ''),
    'slot'         => clean($_POST['slot'] ?? ''),
    'level'        => clean($_POST['level'] ?? ''),
    'interests'    => is_array($_POST['interests'] ?? null) ? array_map('clean', $_POST['interests']) : [],
    'laptop'       => ($_POST['laptop'] ?? '') === 'Yes' ? 'Yes' : '',
    'expectations' => clean($_POST['expectations'] ?? ''),
];

$errors = [];

if (!preg_match('/^[A-Za-z][A-Za-z .\']{2,59}$/', $data['name'])) {
    $errors['name'] = 'Enter a valid name (letters only, 3-60 characters).';
}
if (!preg_match('/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/', $data['usn'])) {
    $errors['usn'] = 'USN format should look like 2KA22CS001.';
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Enter a valid email address.';
}
if (!preg_match('/^[6-9][0-9]{9}$/', $data['mobile'])) {
    $errors['mobile'] = 'Enter a valid 10-digit mobile number.';
}
if (!in_array($data['branch'], $branches, true)) {
    $errors['branch'] = 'Please select your branch.';
}
if (!in_array($data['year'], $years, true)) {
    $errors['year'] = 'Please select your year.';
}
if (!isset($workshops[$data['workshop']])) {
    $errors['workshop'] = 'Please select a workshop.';
} elseif (!in_array($data['slot'], $workshops[$data['workshop']], true)) {
    $errors['slot'] = 'Please select a valid slot for this workshop.';
}
if (!in_array($data['level'], $levels, true)) {
    $errors['level'] = 'Please choose your experience level.';
}
$data['interests'] = array_values(array_intersect($data['interests'], $topics));
if (count($data['interests']) === 0) {
    $errors['interests'] = 'Select at least one topic.';
}
if (strlen($data['expectations']) > 200) {
    $errors['expectations'] = 'Keep this under 200 characters.';
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $data;
    header('Location: index.php');
    exit();
}

// Generate a registration ID
$regId = 'TS27-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
$time  = date('d M Y, h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmed</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(function () {
            try { if (localStorage.getItem('theme') === 'dark') { $('body').addClass('dark'); } } catch (e) {}
        });
    </script>
</head>
<body>

<header class="hero">
    <h1>&#9889; TechSpark Workshop Series 2027</h1>
    <p>You're in! Your seat is reserved.</p>
</header>

<main class="container">
    <div class="success-icon">&#10004;</div>
    <h2>Registration Confirmed</h2>

    <div class="ticket">
        <div class="ticket-head">
            <span>ENTRY PASS</span>
            <strong><?= e($regId) ?></strong>
        </div>
        <div class="ticket-body">
            <p><b>Name</b><span><?= e($data['name']) ?></span></p>
            <p><b>USN</b><span><?= e($data['usn']) ?></span></p>
            <p><b>Email</b><span><?= e($data['email']) ?></span></p>
            <p><b>Mobile</b><span><?= e($data['mobile']) ?></span></p>
            <p><b>Branch / Year</b><span><?= e($data['branch']) ?> &middot; <?= e($data['year']) ?></span></p>
            <p><b>Workshop</b><span><?= e($data['workshop']) ?></span></p>
            <p><b>Slot</b><span><?= e($data['slot']) ?></span></p>
            <p><b>Level</b><span><?= e($data['level']) ?></span></p>
            <p><b>Interests</b><span><?= e(implode(', ', $data['interests'])) ?></span></p>
            <p><b>Own laptop</b><span><?= $data['laptop'] === 'Yes' ? 'Yes' : 'No' ?></span></p>
            <?php if ($data['expectations'] !== ''): ?>
                <p><b>Expectations</b><span><?= e($data['expectations']) ?></span></p>
            <?php endif; ?>
            <p><b>Registered on</b><span><?= e($time) ?></span></p>
        </div>
    </div>

    <div class="buttons no-print">
        <button type="button" onclick="window.print()">Print Pass</button>
        <button type="button" class="reset" onclick="window.location.href='index.php'">New Registration</button>
    </div>
</main>

</body>
</html>
