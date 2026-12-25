<?php
require 'lib.php';
$q = trim((string)($_GET['q'] ?? ''));
$st = db()->prepare('SELECT * FROM jobs WHERE title LIKE ? OR location LIKE ? ORDER BY id DESC');
$like = '%' . addcslashes($q, '%_\\') . '%';
$st->execute([$like, $like]);
page_top('Open jobs');
echo '<form class="card"><input name="q" value="' . e($q) . '" placeholder="Search by title or location"><button>Search</button></form><br><div class="grid">';
$found = false;
foreach ($st as $j) {
    $found = true;
    echo '<div class="card"><h3>' . e($j['title']) . '</h3><p>' . e($j['location']) . '</p><a href="job.php?id=' . (int)$j['id'] . '">View and apply</a></div>';
}
echo '</div>' . ($found ? '' : '<p>No jobs found.</p>') . '</main>';
