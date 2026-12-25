<?php
require 'lib.php';
$st = db()->prepare('SELECT * FROM jobs WHERE id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$job = $st->fetch();
if (!$job) {
    http_response_code(404);
    exit('Job not found.');
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $text = trim($_POST['message'] ?? '');
    if ($name === '' || !$email || $text === '') {
        $message = 'Please fill in all fields with a valid email.';
    } else {
        db()->prepare('INSERT INTO applications (job_id, name, email, message) VALUES (?, ?, ?, ?)')->execute([$job['id'], $name, $email, $text]);
        $message = 'Your application has been saved.';
    }
}
page_top($job['title']);
echo '<p><b>' . e($job['location']) . '</b></p><p>' . nl2br(e($job['description'])) . '</p>';
echo '<form method="post" class="card">' . csrf_field() . '<p>' . e($message) . '</p>Name<input name="name" required>Email<input type="email" name="email" required>Message<textarea name="message" rows="4" required></textarea><button>Apply</button></form></main>';
