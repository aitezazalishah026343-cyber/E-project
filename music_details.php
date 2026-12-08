<?php
session_start();
include "config/db.php";
include "includes/helpers.php";

$id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
}

$music = false;
if ($id > 0) {
    $res = mysqli_query(
        $conn,
        "SELECT m.*, a.artist_name, al.album_name, g.genre_name, l.language_name
         FROM music m
         LEFT JOIN artists a ON m.artist_id = a.id
         LEFT JOIN albums al ON m.album_id = al.id
         LEFT JOIN genres g ON m.genre_id = g.id
         LEFT JOIN languages l ON m.language_id = l.id
         WHERE m.id = '$id'"
    );
    if ($res && mysqli_num_rows($res) > 0) {
        $music = mysqli_fetch_array($res);
    }
}

$feedback = "";
$feedbackType = "info";

if ($music && isset($_SESSION['role']) && $_SESSION['role'] == 'user') {
    $userId = $_SESSION['user_id'];

    if (isset($_POST['rate_btn'])) {
        $ratingVal = 0;
        if (isset($_POST['rating'])) {
            $ratingVal = $_POST['rating'];
        }
        if (is_numeric($ratingVal) && $ratingVal >= 1 && $ratingVal <= 5) {
            $chkRating = mysqli_query($conn, "SELECT id FROM music_ratings WHERE user_id = '$userId' AND music_id = '$id'");
            if ($chkRating && mysqli_num_rows($chkRating) > 0) {
                $saveRating = mysqli_query($conn, "UPDATE music_ratings SET rating = '$ratingVal' WHERE user_id = '$userId' AND music_id = '$id'");
            } else {
                $saveRating = mysqli_query($conn, "INSERT INTO music_ratings (user_id, music_id, rating) VALUES ('$userId', '$id', '$ratingVal')");
            }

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
        $rawReview = "";
        if (isset($_POST['review'])) {
            $rawReview = $_POST['review'];
        }
        $reviewText = mysqli_real_escape_string($conn, $rawReview);
        if ($rawReview != '' && strlen($rawReview) <= 2000) {
            $chkReview = mysqli_query($conn, "SELECT id FROM music_reviews WHERE user_id = '$userId' AND music_id = '$id'");
            if ($chkReview && mysqli_num_rows($chkReview) > 0) {
                $saveReview = mysqli_query($conn, "UPDATE music_reviews SET review = '$reviewText' WHERE user_id = '$userId' AND music_id = '$id'");
            } else {
                $saveReview = mysqli_query($conn, "INSERT INTO music_reviews (user_id, music_id, review) VALUES ('$userId', '$id', '$reviewText')");
            }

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

$pageTitle = "Not Found - SOUND";
if ($music) {
    $pageTitle = $music['title'] . " - SOUND";
}
$basePath = "";
include "includes/header.php";

if (!$music) {
?>
    <div class="card p-5 text-center my-4">
        <h3 class="mb-2">Track Not Found</h3>
        <p class="text-muted mb-4">This track may have been removed.</p>
        <div><a href="music.php" class="btn btn-primary">Back to Music</a></div>
    </div>
<?php
} else {
    $ratingRes = mysqli_query($conn, "SELECT AVG(rating) AS avg_rating, COUNT(*) AS total FROM music_ratings WHERE music_id = '$id'");
    $avgVal = 0;
    $totalRatings = 0;
    if ($ratingRes && mysqli_num_rows($ratingRes) > 0) {
        $ratingRow = mysqli_fetch_array($ratingRes);
        if (isset($ratingRow['avg_rating']) && $ratingRow['avg_rating'] != "") {
            $avgVal = $ratingRow['avg_rating'];
        }
        if (isset($ratingRow['total'])) {
            $totalRatings = $ratingRow['total'];
        }
    }

    $reviews = mysqli_query(
        $conn,
        "SELECT r.review, r.created_at, u.first_name, u.last_name
         FROM music_reviews r
         JOIN users u ON r.user_id = u.id
         WHERE r.music_id = '$id'
         ORDER BY r.id DESC
         LIMIT 20"
    );

    $userRating = 0;
    $userReview = "";
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'user') {
        $uid = $_SESSION['user_id'];
        $ur = mysqli_query($conn, "SELECT rating FROM music_ratings WHERE user_id = '$uid' AND music_id = '$id'");
        if ($ur && mysqli_num_rows($ur) > 0) {
            $row = mysqli_fetch_array($ur);
            $userRating = $row['rating'];
        }

        $uv = mysqli_query($conn, "SELECT review FROM music_reviews WHERE user_id = '$uid' AND music_id = '$id'");
        if ($uv && mysqli_num_rows($uv) > 0) {
            $row = mysqli_fetch_array($uv);
            $userReview = $row['review'];
        }
    }

    $cover = "assets/images/music-placeholder.svg";
    if (isset($music['cover_image']) && $music['cover_image'] != '') {
        $cover = $music['cover_image'];
    }
?>

<div class="mb-4 d-flex gap-2">
    <a href="music.php" class="btn btn-outline-light btn-sm">&larr; Back to Music</a>
    <a href="search.php" class="btn btn-outline-accent btn-sm">Search</a>
</div>

<?php if ($feedback != '') { ?>
    <div class="alert alert-<?php echo $feedbackType; ?>"><?php echo $feedback; ?></div>
<?php } ?>

<div class="card p-4 mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-4">
            <img src="<?php echo $cover; ?>" class="img-fluid rounded w-100"
                 style="max-height:290px;object-fit:cover" alt="<?php echo $music['title']; ?>">
        </div>
        <div class="col-md-8">
            <div class="d-flex align-items-center gap-2 mb-2">
                <h1 class="fw-bold mb-0"><?php echo $music['title']; ?></h1>
                <?php if (isset($music['is_new']) && $music['is_new'] == 1) { ?>
                    <span class="tag-new">NEW</span>
                <?php } ?>
            </div>

            <p class="text-muted mb-3">
                Artist:
                <?php if (isset($music['artist_id']) && $music['artist_id'] != '' && isset($music['artist_name']) && $music['artist_name'] != '') { ?>
                    <a href="artist_details.php?id=<?php echo $music['artist_id']; ?>" class="link-accent"><?php echo $music['artist_name']; ?></a>
                <?php } else { ?>
                    Unknown
                <?php } ?>
                &middot;
                Album:
                <?php if (isset($music['album_id']) && $music['album_id'] != '' && isset($music['album_name']) && $music['album_name'] != '') { ?>
                    <a href="album_details.php?id=<?php echo $music['album_id']; ?>" class="link-accent"><?php echo $music['album_name']; ?></a>
                <?php } else { ?>
                    Single
                <?php } ?>
            </p>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php if (isset($music['release_year']) && $music['release_year'] != '') { ?>
                    <span class="badge bg-dark border border-secondary">Year: <?php echo $music['release_year']; ?></span>
                <?php } ?>
                <?php if (isset($music['genre_name']) && $music['genre_name'] != '') { ?>
                    <span class="badge bg-dark border border-secondary"><?php echo $music['genre_name']; ?></span>
                <?php } ?>
                <?php if (isset($music['language_name']) && $music['language_name'] != '') { ?>
                    <span class="badge bg-dark border border-secondary"><?php echo $music['language_name']; ?></span>
                <?php } ?>
                <span class="badge bg-warning text-dark">
                    &#9733; <?php echo round($avgVal, 1); ?> / 5 (<?php echo $totalRatings; ?>)
                </span>
            </div>

            <?php if (isset($music['description']) && $music['description'] != '') { ?>
                <p class="mb-3"><?php echo nl2br($music['description']); ?></p>
            <?php } ?>

            <?php if (isset($music['music_file']) && $music['music_file'] != '') { ?>
                <audio controls class="w-100">
                    <source src="<?php echo $music['music_file']; ?>">
                </audio>
            <?php } ?>
        </div>
    </div>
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
                            <option value="5" <?php if ($userRating == 5) { echo 'selected'; } ?>>5 - Excellent</option>
                            <option value="4" <?php if ($userRating == 4) { echo 'selected'; } ?>>4 - Very Good</option>
                            <option value="3" <?php if ($userRating == 3) { echo 'selected'; } ?>>3 - Good</option>
                            <option value="2" <?php if ($userRating == 2) { echo 'selected'; } ?>>2 - Fair</option>
                            <option value="1" <?php if ($userRating == 1) { echo 'selected'; } ?>>1 - Poor</option>
                        </select>
                        <button type="submit" name="rate_btn" class="btn btn-primary text-nowrap">Save</button>
                    </div>
                </form>

                <form method="POST">
                    <label class="form-label">Your Review</label>
                    <textarea name="review" class="form-control mb-3" rows="4" maxlength="2000"
                              placeholder="Write what you think..." required><?php echo $userReview; ?></textarea>
                    <button type="submit" name="review_btn" class="btn btn-warning w-100">
                        <?php
                        if ($userReview != '') {
                            echo 'Update Review';
                        } else {
                            echo 'Post Review';
                        }
                        ?>
                    </button>
                </form>
            <?php } else if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
                <p class="text-muted mb-0">Signed in as admin. Use a listener account to submit ratings or reviews.</p>
            <?php } else { ?>
                <p class="text-muted">Login to rate or review this track.</p>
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
                                <strong class="link-accent"><?php echo $review['first_name'] . ' ' . $review['last_name']; ?></strong>
                                <?php if (isset($review['created_at']) && $review['created_at'] != '') { ?>
                                    <small class="text-muted"><?php echo $review['created_at']; ?></small>
                                <?php } ?>
                            </div>
                            <p class="mb-0 small"><?php echo nl2br($review['review']); ?></p>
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
