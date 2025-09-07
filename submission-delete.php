<?php

require_once "parts/config.php";

$id = request('id');

if (empty($id)) {
    echo json_encode(['success' => false, 'error' => 'Invalid ID provided']);
    die;
}

$stmt = $db->prepare("DELETE FROM `papers` WHERE `ID` = ?");
$stmt->execute([$id]);

echo json_encode(['success' => true]);
