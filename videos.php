<?php
include "config/db.php";

$pageTitle = "Videos - SOUND Entertainment";
$basePath = "";
include "includes/header.php";

$sql = "SELECT v.*, a.artist_name, g.genre_name
        FROM videos v
        LEFT JOIN artists a ON v.artist_id = a.id
        LEFT JOIN genres g ON v.genre_id = g.id
        ORDER BY v.created_at DESC, v.id DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1">Video Library</h1>
        <p class="text-muted mb-0">Watch music videos and rate your favourites.</p>
    </div>
    <a href="search.php?type=video" class="btn btn-outline-accent">Filter Videos</a>
</div>

<div class="row g-4">
    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
        <?php while ($video = mysqli_fetch_array($result)) { ?>
            <?php
            $thumb = "assets/images/video-placeholder.svg";
            if (isset($video['thumbnail']) && $video['thumbnail'] != '') {
                $thumb = $video['thumbnail'];
            }
            $releaseYear = "N/A";
            if (isset($video['release_year']) && $video['release_year'] != '') {
                $releaseYear = $video['release_year'];
            }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-item h-100 d-flex flex-column">
                    <a href="video_details.php?id=<?php echo $video['id']; ?>">
                        <img src="<?php echo $thumb; ?>" class="card-img-top" alt="<?php echo $video['title']; ?>">
                    </a>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h5 class="card-title mb-0">
                                <a href="video_details.php?id=<?php echo $video['id']; ?>"><?php echo $video['title']; ?></a>
                            </h5>
                            <?php if (isset($video['is_new']) && $video['is_new'] == 1) { ?>
                                <span class="tag-new">NEW</span>
                            <?php } ?>
                        </div>

                        <p class="text-muted small mb-3">
                            Artist:
                            <?php if (isset($video['artist_id']) && $video['artist_id'] != '' && isset($video['artist_name']) && $video['artist_name'] != '') { ?>
                                <a href="artist_details.php?id=<?php echo $video['artist_id']; ?>" class="link-accent">
                                    <?php echo $video['artist_name']; ?>
                                </a>
                            <?php } else { ?>
                                Unknown
                            <?php } ?>
                            <br>
                            Year: <?php echo $releaseYear; ?>
                            <?php if (isset($video['genre_name']) && $video['genre_name'] != '') { ?>
                                &middot; <?php echo $video['genre_name']; ?>
                            <?php } ?>
                        </p>

                        <?php if (isset($video['video_file']) && $video['video_file'] != '') { ?>
                            <video controls preload="none" class="w-100 mt-auto">
                                <source src="<?php echo $video['video_file']; ?>">
                            </video>
                        <?php } ?>

                        <a href="video_details.php?id=<?php echo $video['id']; ?>" class="btn btn-primary w-100 mt-3">
                            Details &amp; Reviews
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12">
            <div class="card p-5 text-center text-muted">No videos available yet.</div>
        </div>
    <?php } ?>
</div>

<?php include "includes/footer.php"; ?>
