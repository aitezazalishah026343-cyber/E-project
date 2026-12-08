<?php
include "config/db.php";

$pageTitle = "Albums - SOUND Entertainment";
$basePath = "";
include "includes/header.php";

$sql = "SELECT al.*, a.artist_name,
        (SELECT COUNT(*) FROM music m WHERE m.album_id = al.id) AS total_songs
        FROM albums al
        LEFT JOIN artists a ON al.artist_id = a.id
        ORDER BY al.id DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1">Albums</h1>
        <p class="text-muted mb-0">Browse full albums and tracklists.</p>
    </div>
    <a href="artists.php" class="btn btn-outline-accent">Browse Artists</a>
</div>

<div class="row g-4">
    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
        <?php while ($album = mysqli_fetch_array($result)) { ?>
            <?php
            $cover = "assets/images/album-placeholder.svg";
            if (isset($album['cover_image']) && $album['cover_image'] != '') {
                $cover = $album['cover_image'];
            }
            $releaseYear = "N/A";
            if (isset($album['release_year']) && $album['release_year'] != '') {
                $releaseYear = $album['release_year'];
            }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-item h-100 d-flex flex-column">
                    <a href="album_details.php?id=<?php echo $album['id']; ?>">
                        <img src="<?php echo $cover; ?>" class="card-img-top" alt="<?php echo $album['album_name']; ?>">
                    </a>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-2"><?php echo $album['album_name']; ?></h5>
                        <p class="text-muted small mb-3">
                            Artist:
                            <?php if (isset($album['artist_id']) && $album['artist_id'] != '' && isset($album['artist_name']) && $album['artist_name'] != '') { ?>
                                <a href="artist_details.php?id=<?php echo $album['artist_id']; ?>" class="link-accent">
                                    <?php echo $album['artist_name']; ?>
                                </a>
                            <?php } else { ?>
                                Unknown
                            <?php } ?>
                            <br>
                            Year: <?php echo $releaseYear; ?> &middot; <?php echo $album['total_songs']; ?> tracks
                        </p>

                        <a href="album_details.php?id=<?php echo $album['id']; ?>" class="btn btn-primary mt-auto w-100">
                            Explore Album
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12">
            <div class="card p-5 text-center text-muted">No albums added yet.</div>
        </div>
    <?php } ?>
</div>

<?php include "includes/footer.php"; ?>
