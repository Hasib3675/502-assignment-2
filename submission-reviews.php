<?php

require_once "parts/config.php";

$id = request('id');

if (empty($id) || !is_numeric($id)) {
    echo '<h2 class="text-danger fw-bold">Invalid ID provided!</h2>';
    die;
}

$stmt = $db->prepare("
    SELECT review.Result as score, user.Name as reviewer FROM `review`
    LEFT JOIN user ON user.ID = review.User_id
    WHERE review.Paper_id = ?
");
$stmt->execute([$id]);

$data = $stmt->fetchAll();

if (count($data) === 0) {
    echo '<h3 class="text-warning fw-bold">No reviews for this submission!</h3>';
    die;
}

foreach ($data as $row) {
    echo "<p>{$row['reviewer']} - Score: {$row['score']}</p>";
}
