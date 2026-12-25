<?php
require 'lib.php';
$error = '';
if (isset($_POST['login'])) {
    $st = db()->prepare('SELECT password_hash FROM admins WHERE username = ?');
    $st->execute([$_POST['username'] ?? '']);
    if (password_verify($_POST['password'] ?? '', (string)$st->fetchColumn())) {
        session_regenerate_id(true);
        $_SESSION['jobs_admin'] = true;
    } else {
        $error = 'Wrong username or password.';
    }
}
if (isset($_POST['logout'])) unset($_SESSION['jobs_admin']);
$in = !empty($_SESSION['jobs_admin']);
if ($in && isset($_POST['add']) && trim($_POST['title']) !== '' && trim($_POST['location']) !== '' && trim($_POST['description']) !== '') {
    db()->prepare('INSERT INTO jobs (title, location, description) VALUES (?, ?, ?)')
        ->execute([trim($_POST['title']), trim($_POST['location']), trim($_POST['description'])]);
}
if ($in && isset($_POST['delete'])) {
    db()->prepare('DELETE FROM jobs WHERE id = ?')->execute([(int)$_POST['delete']]);
}
page_top('Employer area');
if (!$in) {
    echo '<form method="post" class="card">' . csrf_field() . '<p>' . e($error) . '</p>Username<input name="username" required>Password<input type="password" name="password" required><button name="login">Log in</button></form></main>';
    exit;
}
echo '<form method="post" class="card">' . csrf_field() . '<h3>Post a job</h3>Title<input name="title">Location<input name="location">Description<textarea name="description"></textarea><button name="add">Publish</button></form>';
echo '<h3>Jobs</h3><form method="post">' . csrf_field() . '<table>';
foreach (db()->query('SELECT * FROM jobs ORDER BY id DESC') as $j) {
    echo '<tr><td>' . e($j['title']) . '</td><td>' . e($j['location']) . '</td><td><button name="delete" value="' . (int)$j['id'] . '">Delete</button></td></tr>';
}
echo '</table></form><h3>Applications</h3><table><tr><th>Job</th><th>Name</th><th>Email</th><th>Message</th></tr>';
foreach (db()->query('SELECT a.*, j.title FROM applications a JOIN jobs j ON j.id = a.job_id ORDER BY a.id DESC') as $r) {
    echo '<tr><td>' . e($r['title']) . '</td><td>' . e($r['name']) . '</td><td>' . e($r['email']) . '</td><td>' . e($r['message']) . '</td></tr>';
}
echo '</table><form method="post">' . csrf_field() . '<button name="logout">Log out</button></form></main>';
