<?php

require "parts/config.php";

$author = request('author');
$email = request('email');
$affiliate = request('affiliate');

$_SESSION['form'] = [
    'author' => $author,
    'email' => $email,
    'affiliate' => $affiliate,
];

if (empty($author) || empty($email) || empty($affiliate)) {
    echo json_encode(['error' => 'Please fill all the fields']);
    die;
}

// Check if we have author already in system
$query = "SELECT ID FROM user WHERE (Name = ? AND `Email address` = ?) AND Role = ?";
$stmt = $db->prepare($query);
$stmt->execute([$author, $email, 4]);
$author_id = $stmt->fetchColumn();

if (!$author_id) {
    echo json_encode(['author_found' => false, 'paper_submitted' => false]);
    die;
}

// We have author found. Check if they have `paper submitted`.
$query = "SELECT ID FROM papers WHERE User_id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$author_id]);
$paper_id = $stmt->fetchColumn();

if (!$paper_id) {
    echo json_encode(['author_found' => true, 'paper_submitted' => false, 'author_id' => $author_id]);
    die;
}

echo json_encode([
    'author_found' => true,
    'paper_submitted' => true,
    'author_id' => $author_id,
    'paper_id' => $paper_id
]);
