<?php
include "config/db.php";

$pageTitle = "Music - SOUND Entertainment";
$basePath = "";
include "includes/header.php";

$sql = "SELECT m.*, a.artist_name, al.album_name, g.genre_name
        FROM music m
        LEFT JOIN artists a ON m.artist_id = a.id
        LEFT JOIN albums al ON m.album_id = al.id
        LEFT JOIN genres g ON m.genre_id = g.id
        ORDER BY m.created_at DESC, m.id DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1">Music Library</h1>
        <p class="text-muted mb-0">Stream tracks and read listener reviews.</p>
    </div>
    <a href="search.php?type=music" class="btn btn-outline-accent">Filter Music</a>
</div>

<div class="row g-4">
    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
        <?php while ($song = mysqli_fetch_array($result)) { ?>
            <?php
            $cover = "assets/images/music-placeholder.svg";
            if (isset($song['cover_image']) && $song['cover_image'] != '') {
                $cover = $song['cover_image'];
            }
            $releaseYear = "N/A";
            if (isset($song['release_year']) && $song['release_year'] != '') {
                $releaseYear = $song['release_year'];
            }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-item h-100 d-flex flex-column">
                    <a href="music_details.php?id=<?php echo $song['id']; ?>">
                        <img src="<?php echo $cover; ?>" class="card-img-top" alt="<?php echo $song['title']; ?>">
                    </a>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h5 class="card-title mb-0">
                                <a href="music_details.php?id=<?php echo $song['id']; ?>"><?php echo $song['title']; ?></a>
                            </h5>
                            <?php if (isset($song['is_new']) && $song['is_new'] == 1) { ?>
                                <span class="tag-new">NEW</span>
                            <?php } ?>
                        </div>

                        <p class="text-muted small mb-3">
                            Artist:
                            <?php if (isset($song['artist_id']) && $song['artist_id'] != '' && isset($song['artist_name']) && $song['artist_name'] != '') { ?>
                                <a href="artist_details.php?id=<?php echo $song['artist_id']; ?>" class="link-accent">
                                    <?php echo $song['artist_name']; ?>
                                </a>
                            <?php } else { ?>
                                Unknown
                            <?php } ?>
                            <br>
                            Album:
                            <?php if (isset($song['album_id']) && $song['album_id'] != '' && isset($song['album_name']) && $song['album_name'] != '') { ?>
                                <a href="album_details.php?id=<?php echo $song['album_id']; ?>" class="link-accent">
                                    <?php echo $song['album_name']; ?>
                                </a>
                            <?php } else { ?>
                                Single
                            <?php } ?>
                            <br>
                            Year: <?php echo $releaseYear; ?>
                            <?php if (isset($song['genre_name']) && $song['genre_name'] != '') { ?>
                                &middot; <?php echo $song['genre_name']; ?>
                            <?php } ?>
                        </p>

                        <?php if (isset($song['music_file']) && $song['music_file'] != '') { ?>
                            <audio controls preload="none" class="w-100 mt-auto">
                                <source src="<?php echo $song['music_file']; ?>">
                            </audio>
                        <?php } ?>

                        <a href="music_details.php?id=<?php echo $song['id']; ?>" class="btn btn-primary w-100 mt-3">
                            Details &amp; Reviews
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12">
            <div class="card p-5 text-center text-muted">No music tracks available yet.</div>
        </div>
    <?php } ?>
</div>

<?php include "includes/footer.php"; ?>
