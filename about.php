<?php
include "config/db.php";

$settings = array();
$settingsRes = mysqli_query($conn, "SELECT setting_name, setting_value FROM site_settings");
if ($settingsRes) {
    while ($settingsRow = mysqli_fetch_array($settingsRes)) {
        $settings[$settingsRow['setting_name']] = $settingsRow['setting_value'];
    }
}

$siteName = "SOUND Entertainment";
if (isset($settings['site_name']) && $settings['site_name'] != "") {
    $siteName = $settings['site_name'];
}

$description = "Your destination for music and videos.";
if (isset($settings['site_description']) && $settings['site_description'] != "") {
    $description = $settings['site_description'];
}

$whoWeAre = "SOUND Entertainment brings songs, music videos, artists, and albums together in a straightforward platform built for everyday listeners.";
if (isset($settings['about_who_we_are']) && $settings['about_who_we_are'] != "") {
    $whoWeAre = $settings['about_who_we_are'];
}

$ourGoal = "Make it easy to browse music and videos by artist, album, release year, genre, and language, and let listeners share honest ratings and reviews.";
if (isset($settings['about_our_goal']) && $settings['about_our_goal'] != "") {
    $ourGoal = $settings['about_our_goal'];
}

include "includes/header.php";
?>

<div class="hero-banner">
    <h1 class="mb-3">About <?php echo $siteName; ?></h1>
    <p class="mb-4"><?php echo $description; ?></p>
    <div class="d-flex flex-wrap gap-2">
        <a href="music.php" class="btn btn-primary px-4">Explore Music</a>
        <a href="videos.php" class="btn btn-outline-light px-4">Watch Videos</a>
        <a href="contact.php" class="btn btn-outline-accent px-4">Contact Us</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h4 class="mb-2">Who We Are</h4>
            <p class="text-muted mb-0"><?php echo $whoWeAre; ?></p>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h4 class="mb-2">Our Goal</h4>
            <p class="text-muted mb-0"><?php echo $ourGoal; ?></p>
        </div>
    </div>

    <div class="col-12">
        <div class="card p-4">
            <h4 class="mb-3">Platform Features</h4>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="music.php" class="review-box d-block h-100">
                        <h6 class="text-white mb-1">Music &amp; Video Streaming</h6>
                        <p class="text-muted small mb-0">Play MP3 tracks and watch videos right in your browser.</p>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="search.php" class="review-box d-block h-100">
                        <h6 class="text-white mb-1">Filtered Search</h6>
                        <p class="text-muted small mb-0">Search across artists, albums, genres, languages, and years.</p>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="register.php" class="review-box d-block h-100">
                        <h6 class="text-white mb-1">Ratings &amp; Reviews</h6>
                        <p class="text-muted small mb-0">Sign up to rate releases and post your own reviews.</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
