<?php

require_once "parts/config.php";

header('Content-type: application/json');

$form = [
    'author' => sanitize(request('author')),
    'email'  => sanitize(request('email')),
    'affiliate' => sanitize(request('affiliate')),
    'paper_type' => sanitize(request('paper_type')),
    'title' => sanitize(request('title')),
    'abstract' => sanitize(request('abstract')),
];

// Check for Empty Values
foreach ($form as $key => $value) {
    if (empty($value)) {
        echo json_encode(['error' => 'Please fill all the fields!']);
        die;
    }
}

// Validate that "Page Type" exists at all
$stmt = $db->prepare("SELECT COUNT(*) FROM paper_type where ID = ?");
$stmt->execute([$form['paper_type']]);
$count = $stmt->fetchColumn();

if ($count === 0) {
    echo json_encode(['error' => 'Invalid paper type selected.']);
    die;
}

// Check for Author, If exists, return ID, else create and return ID.
$stmt = $db->query("SELECT * FROM user WHERE `Name` = ? AND `Email address` = ? AND `Role` = ?");
$stmt->execute([$form['author'], $form['email'], 4]);   // 4 is role ID for "Author"

$author = $stmt->fetch();

// If author not found, create new one and get the ID
if (!$author) {
    $stmt = $db->prepare("INSERT INTO user (`Name`, `Email address`, `Affiliation`, `Role`) VALUES(?, ?, ?, ?)");
    $stmt->execute([$form['author'], $form['email'], $form['affiliate'], 4]);   // 4 is role ID for "Author"

    $author_id = $db->lastInsertId();
} else {
    // If we had found author, we just get their ID field.
    $author_id = $author['ID'];
}


// Create New Submission
$query = "INSERT INTO papers (`User_id`, `Paper_type`, `Accepted`, `Title`, `Abstract`) VALUES(?, ?, ?, ?, ?)";
$stmt = $db->prepare($query);
$stmt->execute([$author_id, $form['paper_type'], 'False', $form['title'], $form['abstract']]);

// return success
echo json_encode(['success' => true]);
