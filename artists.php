<?php
include "config/db.php";
include "includes/header.php";

$sql = "SELECT a.*,
        (SELECT COUNT(*) FROM music m WHERE m.artist_id = a.id) AS total_songs,
        (SELECT COUNT(*) FROM videos v WHERE v.artist_id = a.id) AS total_videos,
        (SELECT COUNT(*) FROM albums al WHERE al.artist_id = a.id) AS total_albums
        FROM artists a
        ORDER BY a.artist_name ASC";

$result = mysqli_query($conn, $sql);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1">Artists</h1>
        <p class="text-muted mb-0">Explore musicians and creators on SOUND.</p>
    </div>
    <a href="albums.php" class="btn btn-outline-accent">Browse Albums</a>
</div>

<div class="row g-4">
    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
        <?php while ($artist = mysqli_fetch_array($result)) { ?>
            <?php
            $img = "assets/images/artist-placeholder.svg";
            if (isset($artist['image']) && $artist['image'] != '') {
                $img = $artist['image'];
            }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-item h-100 d-flex flex-column">
                    <a href="artist_details.php?id=<?php echo $artist['id']; ?>">
                        <img src="<?php echo $img; ?>" class="card-img-top" alt="<?php echo $artist['artist_name']; ?>">
                    </a>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-2"><?php echo $artist['artist_name']; ?></h5>
                        <p class="text-muted small mb-2">
                            <?php echo $artist['total_songs']; ?> Songs &middot;
                            <?php echo $artist['total_videos']; ?> Videos &middot;
                            <?php echo $artist['total_albums']; ?> Albums
                        </p>

                        <?php if (isset($artist['description']) && $artist['description'] != '') { ?>
                            <?php
                            $shortDesc = $artist['description'];
                            if (strlen($shortDesc) > 115) {
                                $shortDesc = substr($shortDesc, 0, 112) . '...';
                            }
                            ?>
                            <p class="text-muted small mb-3"><?php echo $shortDesc; ?></p>
                        <?php } ?>

                        <a href="artist_details.php?id=<?php echo $artist['id']; ?>" class="btn btn-primary mt-auto w-100">
                            Explore Artist
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12">
            <div class="card p-5 text-center text-muted">No artists added yet.</div>
        </div>
    <?php } ?>
</div>

<?php include "includes/footer.php"; ?>
