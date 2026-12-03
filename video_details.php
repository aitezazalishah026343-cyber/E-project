<?php
session_start();
include "config/db.php";
include "includes/helpers.php";

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? $_GET['id'] : 0;
$video = false;

if ($id > 0) {
    $res = mysqli_query(
        $conn,
        "SELECT v.*, a.artist_name, al.album_name, g.genre_name, l.language_name
         FROM videos v
         LEFT JOIN artists a ON v.artist_id = a.id
         LEFT JOIN albums al ON v.album_id = al.id
         LEFT JOIN genres g ON v.genre_id = g.id
         LEFT JOIN languages l ON v.language_id = l.id
         WHERE v.id = '$id'"
    );
    if ($res && mysqli_num_rows($res) > 0) {
        $video = mysqli_fetch_array($res);
    }
}

$feedback = "";
$feedbackType = "info";

if ($video && isset($_SESSION['role']) && $_SESSION['role'] == 'user') {
    $userId = $_SESSION['user_id'];

    if (isset($_POST['rate_btn'])) {
        $ratingVal = isset($_POST['rating']) ? $_POST['rating'] : 0;
        if (is_numeric($ratingVal) && $ratingVal >= 1 && $ratingVal <= 5) {
            $saveRating = mysqli_query(
                $conn,
                "INSERT INTO video_ratings (user_id, video_id, rating)
                 VALUES ('$userId', '$id', '$ratingVal')
                 ON DUPLICATE KEY UPDATE rating = VALUES(rating)"
            );
            if ($saveRating) {
                $feedback = "Rating saved!";
                $feedbackType = "success";
            } else {
                $feedback = "Could not save rating.";
                $feedbackType = "danger";
            }
        } else {
            $feedback = "Pick a rating from 1 to 5.";
            $feedbackType = "danger";
        }
    } else if (isset($_POST['review_btn'])) {
        $rawReview = isset($_POST['review']) ? $_POST['review'] : '';
        $reviewText = mysqli_real_escape_string($conn, $rawReview);
        if ($rawReview != '' && strlen($rawReview) <= 2000) {
            $saveReview = mysqli_query(
                $conn,
                "INSERT INTO video_reviews (user_id, video_id, review)
                 VALUES ('$userId', '$id', '$reviewText')
                 ON DUPLICATE KEY UPDATE review = VALUES(review)"
            );
            if ($saveReview) {
                $feedback = "Review saved!";
                $feedbackType = "success";
            } else {
                $feedback = "Could not save review.";
                $feedbackType = "danger";
            }
        } else {
            $feedback = "Review must be between 1 and 2000 characters.";
            $feedbackType = "danger";
        }
    }
}

$pageTitle = $video ? ($video['title'] . " - SOUND") : "Not Found - SOUND";
$basePath = "";
if (!$video) {
    http_response_code(404);
}
include "includes/header.php";

if (!$video) {
?>
    <div class="card p-5 text-center my-4">
        <h3 class="mb-2">Video Not Found</h3>
        <p class="text-muted mb-4">This video may have been removed.</p>
        <div><a href="videos.php" class="btn btn-primary">Back to Videos</a></div>
    </div>
<?php
} else {
    $ratingRes = mysqli_query($conn, "SELECT AVG(rating) AS avg_rating, COUNT(*) AS total FROM video_ratings WHERE video_id = '$id'");
    $rating = $ratingRes ? mysqli_fetch_array($ratingRes) : array('avg_rating' => 0, 'total' => 0);

    $reviews = mysqli_query(
        $conn,
        "SELECT r.review, r.created_at, u.first_name, u.last_name
         FROM video_reviews r
         JOIN users u ON r.user_id = u.id
         WHERE r.video_id = '$id'
         ORDER BY r.id DESC
         LIMIT 20"
    );

    $userRating = 0;
    $userReview = "";
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'user') {
        $uid = $_SESSION['user_id'];
        $ur = mysqli_query($conn, "SELECT rating FROM video_ratings WHERE user_id = '$uid' AND video_id = '$id'");
        if ($ur && mysqli_num_rows($ur) > 0) {
            $row = mysqli_fetch_array($ur);
            $userRating = $row['rating'];
        }

        $uv = mysqli_query($conn, "SELECT review FROM video_reviews WHERE user_id = '$uid' AND video_id = '$id'");
        if ($uv && mysqli_num_rows($uv) > 0) {
            $row = mysqli_fetch_array($uv);
            $userReview = $row['review'];
        }
    }

    $poster = !empty($video['thumbnail']) ? $video['thumbnail'] : 'assets/images/video-placeholder.svg';
    $avgVal = isset($rating['avg_rating']) ? $rating['avg_rating'] : 0;
    $totalRatings = isset($rating['total']) ? $rating['total'] : 0;
?>

<div class="mb-4 d-flex gap-2">
    <a href="videos.php" class="btn btn-outline-light btn-sm">&larr; Back to Videos</a>
    <a href="search.php?type=video" class="btn btn-outline-accent btn-sm">Search Videos</a>
</div>

<?php if ($feedback != '') { ?>
    <div class="alert alert-<?= e($feedbackType) ?>"><?= e($feedback) ?></div>
<?php } ?>

<div class="card p-4 mb-4">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <h1 class="fw-bold mb-0"><?= e($video['title']) ?></h1>
        <?php if (!empty($video['is_new'])) { ?>
            <span class="tag-new">NEW</span>
        <?php } ?>
    </div>

    <p class="text-muted mb-3">
        Artist:
        <?php if (!empty($video['artist_id']) && !empty($video['artist_name'])) { ?>
            <a href="artist_details.php?id=<?= $video['artist_id'] ?>" class="link-accent"><?= e($video['artist_name']) ?></a>
        <?php } else { ?>
            <?= e(isset($video['artist_name']) ? $video['artist_name'] : 'Unknown') ?>
        <?php } ?>
        &middot;
        Album:
        <?php if (!empty($video['album_id']) && !empty($video['album_name'])) { ?>
            <a href="album_details.php?id=<?= $video['album_id'] ?>" class="link-accent"><?= e($video['album_name']) ?></a>
        <?php } else { ?>
            <?= e(isset($video['album_name']) ? $video['album_name'] : 'Single') ?>
        <?php } ?>
    </p>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <?php if (!empty($video['release_year'])) { ?>
            <span class="badge bg-dark border border-secondary">Year: <?= e($video['release_year']) ?></span>
        <?php } ?>
        <?php if (!empty($video['genre_name'])) { ?>
            <span class="badge bg-dark border border-secondary"><?= e($video['genre_name']) ?></span>
        <?php } ?>
        <?php if (!empty($video['language_name'])) { ?>
            <span class="badge bg-dark border border-secondary"><?= e($video['language_name']) ?></span>
        <?php } ?>
        <span class="badge bg-warning text-dark">
            &#9733; <?= number_format((float)$avgVal, 1) ?> / 5 (<?= $totalRatings ?>)
        </span>
    </div>

    <?php if (!empty($video['video_file'])) { ?>
        <video controls class="w-100 mb-3" style="max-height:480px;background:#000" poster="<?= e($poster) ?>">
            <source src="<?= e($video['video_file']) ?>">
        </video>
    <?php } ?>

    <?php if (!empty($video['description'])) { ?>
        <p class="mb-0"><?= nl2br(e($video['description'])) ?></p>
    <?php } ?>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4 h-100">
            <h4 class="mb-3">Rate &amp; Review</h4>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user') { ?>
                <form method="POST" class="mb-4">
                    <label class="form-label">Your Rating</label>
                    <div class="d-flex gap-2">
                        <select name="rating" class="form-select" required>
                            <option value="5" <?= $userRating == 5 ? 'selected' : '' ?>>5 - Excellent</option>
                            <option value="4" <?= $userRating == 4 ? 'selected' : '' ?>>4 - Very Good</option>
                            <option value="3" <?= $userRating == 3 ? 'selected' : '' ?>>3 - Good</option>
                            <option value="2" <?= $userRating == 2 ? 'selected' : '' ?>>2 - Fair</option>
                            <option value="1" <?= $userRating == 1 ? 'selected' : '' ?>>1 - Poor</option>
                        </select>
                        <button type="submit" name="rate_btn" class="btn btn-primary text-nowrap">Save</button>
                    </div>
                </form>

                <form method="POST">
                    <label class="form-label">Your Review</label>
                    <textarea name="review" class="form-control mb-3" rows="4" maxlength="2000"
                              placeholder="Write what you think..." required><?= e($userReview) ?></textarea>
                    <button type="submit" name="review_btn" class="btn btn-warning w-100">
                        <?= $userReview != '' ? 'Update Review' : 'Post Review' ?>
                    </button>
                </form>
            <?php } else if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
                <p class="text-muted mb-0">Signed in as admin. Use a listener account to submit ratings or reviews.</p>
            <?php } else { ?>
                <p class="text-muted">Login to rate or review this video.</p>
                <div class="d-flex gap-2">
                    <a href="login.php" class="btn btn-primary">Login</a>
                    <a href="register.php" class="btn btn-outline-light">Register</a>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4 h-100">
            <h4 class="mb-3">Reviews</h4>
            <?php if ($reviews && mysqli_num_rows($reviews) > 0) { ?>
                <div class="d-flex flex-column gap-3">
                    <?php while ($review = mysqli_fetch_array($reviews)) { ?>
                        <div class="review-box">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="link-accent"><?= e($review['first_name'] . ' ' . $review['last_name']) ?></strong>
                                <?php if (!empty($review['created_at'])) { ?>
                                    <small class="text-muted"><?= e($review['created_at']) ?></small>
                                <?php } ?>
                            </div>
                            <p class="mb-0 small"><?= nl2br(e($review['review'])) ?></p>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <p class="text-muted mb-0">No reviews yet.</p>
            <?php } ?>
        </div>
    </div>
</div>

<?php
}
include "includes/footer.php";
?>
