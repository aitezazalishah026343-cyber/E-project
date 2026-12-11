<?php
include "config/db.php";

$settings = array();
$settingsRes = mysqli_query($conn, "SELECT setting_name, setting_value FROM site_settings");
if ($settingsRes) {
    while ($settingsRow = mysqli_fetch_array($settingsRes)) {
        $settings[$settingsRow['setting_name']] = $settingsRow['setting_value'];
    }
}

$heroTitle = "Music & Videos,\nAll in One Place.";
if (isset($settings['hero_title']) && $settings['hero_title'] != "") {
    $heroTitle = $settings['hero_title'];
}
$siteDescription = "Listen to new releases, watch music videos, and explore artists and albums.";
if (isset($settings['site_description']) && $settings['site_description'] != "") {
    $siteDescription = $settings['site_description'];
}

include "includes/header.php";

if (isset($_GET['registered'])) {
    echo '<div class="alert alert-success alert-dismissible fade show">Welcome! Your account is ready.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

$music = mysqli_query(
    $conn,
    "SELECT m.*, a.artist_name
     FROM music m
     LEFT JOIN artists a ON m.artist_id = a.id
     ORDER BY m.created_at DESC, m.id DESC
     LIMIT 8"
);

$videos = mysqli_query(
    $conn,
    "SELECT v.*, a.artist_name
     FROM videos v
     LEFT JOIN artists a ON v.artist_id = a.id
     ORDER BY v.created_at DESC, v.id DESC
     LIMIT 8"
);

$artists = mysqli_query(
    $conn,
    "SELECT a.*,
            (SELECT COUNT(*) FROM music m WHERE m.artist_id = a.id) AS total_songs
     FROM artists a
     ORDER BY a.id DESC
     LIMIT 4"
);
?>

<section class="hero-banner">
    <h1 class="mb-3"><?php echo nl2br($heroTitle); ?></h1>
    <p class="mb-4"><?php echo $siteDescription; ?></p>

    <form action="search.php" method="GET" class="row g-2 mb-4" style="max-width: 520px;">
        <div class="col-sm-8">
            <input type="text" name="q" class="form-control" placeholder="Search tracks, videos, artists...">
        </div>
        <div class="col-sm-4">
            <button type="submit" class="btn btn-primary w-100 h-100">Search</button>
        </div>
    </form>

    <div class="d-flex flex-wrap gap-2">
        <a href="music.php" class="btn btn-primary px-4">Browse Music</a>
        <a href="videos.php" class="btn btn-outline-light px-4">Watch Videos</a>
        <a href="artists.php" class="btn btn-outline-accent px-4">Artists</a>
        <a href="albums.php" class="btn btn-outline-light px-4">Albums</a>
    </div>
</section>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="section-heading">Latest Music</h2>
    <a href="music.php" class="link-accent small fw-semibold">View all &rarr;</a>
</div>

<div class="row g-4 mb-5">
    <?php if ($music && mysqli_num_rows($music) > 0) { ?>
        <?php while ($row = mysqli_fetch_array($music)) { ?>
            <?php
            $cover = "assets/images/music-placeholder.svg";
            if (isset($row['cover_image']) && $row['cover_image'] != '') {
                $cover = $row['cover_image'];
            }
            ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-item h-100 d-flex flex-column">
                    <a href="music_details.php?id=<?php echo $row['id']; ?>">
                        <img src="<?php echo $cover; ?>" class="card-img-top" alt="<?php echo $row['title']; ?>">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <h5 class="card-title mb-0">
                                <a href="music_details.php?id=<?php echo $row['id']; ?>"><?php echo $row['title']; ?></a>
                            </h5>
                            <?php if (isset($row['is_new']) && $row['is_new'] == 1) { ?>
                                <span class="tag-new">NEW</span>
                            <?php } ?>
                        </div>

                        <p class="text-muted small mb-3">
                            <?php if (isset($row['artist_id']) && $row['artist_id'] != '' && isset($row['artist_name']) && $row['artist_name'] != '') { ?>
                                <a href="artist_details.php?id=<?php echo $row['artist_id']; ?>" class="link-accent">
                                    <?php echo $row['artist_name']; ?>
                                </a>
                            <?php } else { ?>
                                Unknown Artist
                            <?php } ?>
                            <?php if (isset($row['release_year']) && $row['release_year'] != '') { ?>
                                &middot; <?php echo $row['release_year']; ?>
                            <?php } ?>
                        </p>

                        <?php if (isset($row['music_file']) && $row['music_file'] != '') { ?>
                            <audio controls preload="none" class="w-100 mt-auto">
                                <source src="<?php echo $row['music_file']; ?>">
                            </audio>
                        <?php } ?>

                        <a href="music_details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm mt-3">
                            Listen &amp; Review
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12">
            <div class="card p-4 text-center text-muted">No music tracks uploaded yet.</div>
        </div>
    <?php } ?>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="section-heading">Latest Videos</h2>
    <a href="videos.php" class="link-accent small fw-semibold">View all &rarr;</a>
</div>

<div class="row g-4 mb-5">
    <?php if ($videos && mysqli_num_rows($videos) > 0) { ?>
        <?php while ($row = mysqli_fetch_array($videos)) { ?>
            <?php
            $thumb = "assets/images/video-placeholder.svg";
            if (isset($row['thumbnail']) && $row['thumbnail'] != '') {
                $thumb = $row['thumbnail'];
            }
            ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-item h-100 d-flex flex-column">
                    <a href="video_details.php?id=<?php echo $row['id']; ?>">
                        <img src="<?php echo $thumb; ?>" class="card-img-top" alt="<?php echo $row['title']; ?>">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <h5 class="card-title mb-0">
                                <a href="video_details.php?id=<?php echo $row['id']; ?>"><?php echo $row['title']; ?></a>
                            </h5>
                            <?php if (isset($row['is_new']) && $row['is_new'] == 1) { ?>
                                <span class="tag-new">NEW</span>
                            <?php } ?>
                        </div>

                        <p class="text-muted small mb-3">
                            <?php if (isset($row['artist_id']) && $row['artist_id'] != '' && isset($row['artist_name']) && $row['artist_name'] != '') { ?>
                                <a href="artist_details.php?id=<?php echo $row['artist_id']; ?>" class="link-accent">
                                    <?php echo $row['artist_name']; ?>
                                </a>
                            <?php } else { ?>
                                Unknown Artist
                            <?php } ?>
                            <?php if (isset($row['release_year']) && $row['release_year'] != '') { ?>
                                &middot; <?php echo $row['release_year']; ?>
                            <?php } ?>
                        </p>

                        <a href="video_details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm mt-auto">
                            Watch Video
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12">
            <div class="card p-4 text-center text-muted">No videos uploaded yet.</div>
        </div>
    <?php } ?>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="section-heading">Artists</h2>
    <a href="artists.php" class="link-accent small fw-semibold">All artists &rarr;</a>
</div>

<div class="row g-4">
    <?php if ($artists && mysqli_num_rows($artists) > 0) { ?>
        <?php while ($artist = mysqli_fetch_array($artists)) { ?>
            <?php
            $img = "assets/images/artist-placeholder.svg";
            if (isset($artist['image']) && $artist['image'] != '') {
                $img = $artist['image'];
            }
            ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-item h-100 d-flex flex-column">
                    <a href="artist_details.php?id=<?php echo $artist['id']; ?>">
                        <img src="<?php echo $img; ?>" class="card-img-top" alt="<?php echo $artist['artist_name']; ?>">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-1"><?php echo $artist['artist_name']; ?></h5>
                        <p class="text-muted small mb-3"><?php echo $artist['total_songs']; ?> tracks</p>
                        <a href="artist_details.php?id=<?php echo $artist['id']; ?>" class="btn btn-outline-light btn-sm mt-auto">
                            View Artist
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12">
            <div class="card p-4 text-center text-muted">No artists added yet.</div>
        </div>
    <?php } ?>
</div>

<?php include "includes/footer.php"; ?>
