<?php

require_once "parts/header.php";

$id = request('id');

if (empty($id) || !is_numeric($id)) {
    echo "<div class='container py-5'><h2 class='text-danger'>Invalid ID provided!</h2></div>";
    require_once "parts/footer.php";
    die;
}

// Find ID in database
$stmt = $db->prepare("SELECT papers.*, user.Name as author FROM `papers` LEFT JOIN user ON user.ID = papers.User_id WHERE papers.ID = ?");
$stmt->execute([$id]);

$paper = $stmt->fetch();

if (!$paper) {
    echo "<div class='container py-5'><h2 class='text-danger'>Submission paper with given ID not found!</h2></div>";
    require_once "parts/footer.php";
    die;
}

// Fetch All Paper Types
$stmt = $db->query("SELECT * FROM paper_type");
$stmt->execute();

$paper_types = $stmt->fetchAll();
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4">Update Paper Details</h2>

    <form action="submission-update.php?id=<?php echo $id; ?>" method="post">
        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input type="text" disabled id="author" class="form-control" value="<?php echo $paper['author']; ?>">
        </div>

        <div class="mb-3">
            <label for="paper_type" class="form-label">Type of Paper</label>
            <select name="paper_type" id="paper_type" class="form-select">
                <option value="">Select the type of paper</option>
                <?php foreach ($paper_types as $type) : ?>
                    <option value="<?php echo $type['ID']; ?>" <?php echo $type['ID'] == $paper['Paper_type'] ? 'selected' : ''; ?>>
                        <?php echo $type['Name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="form-error text-danger" style="display: none" id="error-paper_type"></p>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="<?php echo $paper['Title']; ?>">
        </div>

        <div class="mb-3">
            <label for="abstract" class="form-label">Abstract</label>
            <input type="text" name="abstract" id="abstract" class="form-control" value="<?php echo $paper['Abstract']; ?>">
        </div>

        <div class="mt-3">
            <a href="submissions.php" class="btn btn-secondary me-2">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>

<?php require_once "parts/footer.php"; ?>