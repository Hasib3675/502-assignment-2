$(function () {
    $(".delete").on("click", function (e) {
        e.preventDefault();

        if (confirm("Are you sure you want to delete this submission?")) {
            $.ajax({
                url: "submission-delete.php?id=" + $(this).data("id"),
                success: function (response) {
                    response = typeof response === "string" ? JSON.parse(response) : response;

                    if (response.success) {
                        alert("Submission deleted successfully!");
                        window.location.href = "submissions.php?deleted=" + $(this).data("id");
                        return;
                    }

                    alert("Failed to delete. Please refresh the page.");
                },
            });
        }
    });

    $(".review").on("click", function (e) {
        e.preventDefault();

        const id = $(this).data('id');


        openReviewModal();

        $.ajax({
            url: 'submission-reviews.php?id=' + id,
            success: function (response) {
                $('#review-response').html(response);
            },
            error: function (response) {
                alert('Failed to load reviews for this submission!');
            },
        });
    });

    function openReviewModal() {
        $('#review-response').html('Loading');

        const reviewModal = new bootstrap.Modal('#reviewModal');
        reviewModal.show();
    }
});
