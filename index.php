<?php
session_start();
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function old($k, $old) { return e($old[$k] ?? ''); }
function sel($k, $val, $old) { return (($old[$k] ?? '') === $val) ? 'selected' : ''; }
function chk($k, $val, $old) {
    $cur = $old[$k] ?? [];
    if (!is_array($cur)) { $cur = [$cur]; }
    return in_array($val, $cur, true) ? 'checked' : '';
}
function err($k, $errors) {
    return isset($errors[$k]) ? '<span class="error-msg">' . e($errors[$k]) . '</span>' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechSpark Workshop Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>

<header class="hero">
    <h1>&#9889; TechSpark Workshop Series 2027</h1>
    <p>Hands-on. Beginner-friendly. Limited seats &mdash; reserve yours today.</p>
    <button type="button" id="themeToggle" class="theme-btn" aria-label="Toggle dark mode">&#127769; Dark mode</button>
</header>

<main class="container">
    <h2>Workshop Registration</h2>

    <?php if ($errors): ?>
        <div class="alert">Please fix the highlighted fields and submit again.</div>
    <?php endif; ?>

    <form action="process.php" method="POST" id="regForm" novalidate>

        <fieldset>
            <legend>1. Personal details</legend>

            <div class="field">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" value="<?= old('name', $old) ?>" required>
                <?= err('name', $errors) ?>
            </div>

            <div class="field">
                <label for="usn">USN</label>
                <input type="text" name="usn" id="usn" placeholder="e.g. 2KA22CS001"
                       maxlength="10" value="<?= old('usn', $old) ?>" required>
                <?= err('usn', $errors) ?>
            </div>

            <div class="row">
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?= old('email', $old) ?>" required>
                    <?= err('email', $errors) ?>
                </div>
                <div class="field">
                    <label for="mobile">Mobile Number</label>
                    <input type="tel" name="mobile" id="mobile" maxlength="10"
                           value="<?= old('mobile', $old) ?>" required>
                    <?= err('mobile', $errors) ?>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend>2. Academic details</legend>

            <div class="row">
                <div class="field">
                    <label for="branch">Branch</label>
                    <select name="branch" id="branch" required>
                        <option value="">Select Branch</option>
                        <?php foreach (['CSE', 'AIML', 'ECE', 'ISE', 'Other'] as $b): ?>
                            <option value="<?= $b ?>" <?= sel('branch', $b, $old) ?>><?= $b ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= err('branch', $errors) ?>
                </div>
                <div class="field">
                    <label for="year">Year of Study</label>
                    <select name="year" id="year" required>
                        <option value="">Select Year</option>
                        <?php foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $y): ?>
                            <option value="<?= $y ?>" <?= sel('year', $y, $old) ?>><?= $y ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= err('year', $errors) ?>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend>3. Choose your workshop</legend>

            <div class="field">
                <label for="workshop">Workshop</label>
                <select name="workshop" id="workshop" required>
                    <option value="">Select Workshop</option>
                    <?php foreach (['Web Development with PHP', 'AI & Machine Learning Basics', 'Cloud Computing 101', 'Cybersecurity Essentials'] as $w): ?>
                        <option value="<?= e($w) ?>" <?= sel('workshop', $w, $old) ?>><?= e($w) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= err('workshop', $errors) ?>
            </div>

            <div class="field">
                <label for="slot">Session Slot</label>
                <select name="slot" id="slot" required data-selected="<?= old('slot', $old) ?>">
                    <option value="">Select a workshop first</option>
                </select>
                <?= err('slot', $errors) ?>
            </div>

            <div class="field">
                <label>Experience Level</label>
                <div class="options">
                    <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $lvl): ?>
                        <label class="opt"><input type="radio" name="level" value="<?= $lvl ?>" <?= chk('level', $lvl, $old) ?>> <?= $lvl ?></label>
                    <?php endforeach; ?>
                </div>
                <?= err('level', $errors) ?>
            </div>

            <div class="field">
                <label>Topics you're interested in <small>(pick at least one)</small></label>
                <div class="options">
                    <?php foreach (['Projects', 'Internships', 'Hackathons', 'Placements', 'Open Source'] as $t): ?>
                        <label class="opt"><input type="checkbox" name="interests[]" value="<?= $t ?>" <?= chk('interests', $t, $old) ?>> <?= $t ?></label>
                    <?php endforeach; ?>
                </div>
                <?= err('interests', $errors) ?>
            </div>

            <div class="field">
                <label class="opt"><input type="checkbox" name="laptop" value="Yes" <?= chk('laptop', 'Yes', $old) ?>> I will bring my own laptop</label>
            </div>

            <div class="field">
                <label for="expectations">What do you expect from this workshop? <small>(optional)</small></label>
                <textarea name="expectations" id="expectations" maxlength="200" rows="3"><?= old('expectations', $old) ?></textarea>
                <small class="counter"><span id="charCount">0</span>/200</small>
                <?= err('expectations', $errors) ?>
            </div>
        </fieldset>

        <div class="buttons">
            <button type="submit">Reserve My Seat</button>
            <button type="reset" class="reset">Reset</button>
        </div>
    </form>
</main>

<footer>&copy; 2027 TechSpark &middot; Student Workshop Series</footer>

</body>
</html>
