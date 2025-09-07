<?php
require_once "parts/header.php";

// Fetch Table Rows from Database
$query = <<<SQL
SELECT
    `papers`.`ID` as `id`, `user`.`name` as `author`, `user`.`Email address` as `email`, `paper_type`.`name` as `type`,
    `papers`.`title` as `title`, `papers`.`abstract` as `abstract`, `locations`.`Name` as `location`
    FROM papers
    LEFT JOIN `user` on `user`.`ID` = `papers`.`User_id`
    LEFT JOIN `paper_type` on `papers`.`Paper_type` = `paper_type`.`ID`
    LEFT JOIN `locations` on `locations`.`ID` = `paper_type`.`Location_id`
SQL;

$stmt = $db->prepare($query);
$stmt->execute();

$items = $stmt->fetchAll();

function getScore($id)
{
    global $db;

    $stmt = $db->prepare("SELECT AVG(Result) FROM `review` WHERE `Paper_id` = ?");
    $stmt->execute([$id]);

    return $stmt->fetchColumn();
}
?>

<div class="container py-5">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h2 class="fw-bold">Submissions List</h2>

        <a href="submission-create.php" class="btn btn-secondary">Submit a new paper</a>
    </div>


    <!-- Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Author</th>
                <th>Type</th>
                <th>Title</th>
                <th>Abstract</th>
                <th>Location</th>
                <th>Scores</th>
                <th style="width: 250px">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item) : ?>
                <tr>
                    <td>
                        <?php echo $item['id']; ?>
                    </td>
                    <td>
                        <?php echo $item['author']; ?>
                    </td>
                    <td>
                        <?php echo $item['type']; ?>
                    </td>
                    <td>
                        <?php echo $item['title']; ?>
                    </td>
                    <td>
                        <?php echo $item['abstract']; ?>
                    </td>
                    <td>
                        <?php echo $item['location']; ?>
                    </td>
                    <td>
                        <?php echo getScore($item['id']); ?>
                    </td>
                    <td>
                        <button type="button" data-id="<?php echo $item['id']; ?>" class="review btn btn-sm btn-primary me-2">
                            Reviewer
                        </button>
                        <a href="submission-edit.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-warning me-2">
                            Edit
                        </a>
                        <button type="button" data-id="<?php echo $item['id']; ?>" class="delete btn btn-sm btn-danger">
                            Delete
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<!-- Modal for Reviews -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="reviewModalLabel">Reviews for Submission</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="review-response">
                Loading...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php

$custom_js = "js/submission-index.js";
require_once "parts/footer.php";

?>