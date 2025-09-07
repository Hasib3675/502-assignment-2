<?php

require_once "parts/config.php";

$id = request('id');

if (empty($id)) {
    echo json_encode(['success' => false, 'error' => 'Invalid ID provided']);
    die;
}

$stmt = $db->prepare("
    SELECT papers.ID, papers.Title as title, papers.Abstract as abstract, paper_type.Name as paper_type
    FROM `papers`
    LEFT JOIN `paper_type` ON `paper_type`.`ID` = `papers`.`Paper_type`
    WHERE papers.ID = ?
");

$stmt->execute([$id]);

$paper = $stmt->fetch();

if (!$paper) {
    echo json_encode(['success' => false, 'error' => 'Paper with given ID not found!']);
    die;
}

// Return Paper Details when successful
echo json_encode(['success' => true, 'paper' => $paper]);
