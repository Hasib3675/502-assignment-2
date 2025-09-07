<?php

require_once "parts/config.php";

$id = request('id');

function renderMessage($body)
{
    require_once "parts/header.php";
    echo '<div class="container py-5">' . $body . '</div>';
    require_once "parts/footer.php";
    die;
}

if (empty($id) || !is_numeric($id)) {
    renderMessage("<h2 class='text-danger'>Invalid ID provided!</h2>");
}

// Find ID in database
$stmt = $db->prepare("SELECT papers.*, user.Name as author FROM `papers` LEFT JOIN user ON user.ID = papers.User_id WHERE papers.ID = ?");
$stmt->execute([$id]);

$paper = $stmt->fetch();

if (!$paper) {
    renderMessage("<h2 class='text-danger'>Submission paper with given ID not found!</h2>");
}

// Get Fields
$form = [
    'paper_type' => sanitize(request('paper_type')),
    'title' => sanitize(request('title')),
    'abstract' => sanitize(request('abstract')),
];

// Check for Empty Values
foreach ($form as $key => $value) {
    if (empty($value)) {
        renderMessage("<h2 class='text-danger'>Please fill all the fields!</h2>");
    }
}

// Validate that "Page Type" exists at all
$stmt = $db->prepare("SELECT COUNT(*) FROM paper_type where ID = ?");
$stmt->execute([$form['paper_type']]);
$count = $stmt->fetchColumn();

if ($count === 0) {
    renderMessage("<h2 class='text-danger'>Invalid paper type selected!</h2>");
}

// Save Data
$stmt = $db->prepare("UPDATE `papers` SET `Title` = ?, `Abstract` = ?, `Paper_type` =? WHERE `ID` = ?");
$stmt->execute([$form['title'], $form['abstract'], $form['paper_type'], $id]);

$render = <<<HTML
    <h2 class="fw-bold mb-4 text-success">Update Saved!</h2>

    <p>Submission detail have been updated successfully!</p>

    <div class="mt-4">
        <a href="submissions.php" class="btn btn-primary me-2">Go to Submissions List</a>
        <a href="submission-edit.php?id={$id}" class="btn btn-outline-secondary">Edit Again</a>
    </div>
HTML;

renderMessage($render);
