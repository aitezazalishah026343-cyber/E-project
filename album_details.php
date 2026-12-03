<?php
include "config/db.php";

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? $_GET['id'] : 0;
$album = false;

if ($id > 0) {
    $res = mysqli_query(
        $conn,
        "SELECT al.*, a.artist_name
         FROM albums al
         LEFT JOIN artists a ON al.artist_id = a.id
         WHERE al.id = '$id'"
    );
    if ($res && mysqli_num_rows($res) > 0) {
        $album = mysqli_fetch_array($res);
    }
}

$pageTitle = $album ? ($album['album_name'] . " - SOUND") : "Not Found - SOUND";
$basePath = "";
if (!$album) {
    http_response_code(404);
}
include "includes/header.php";

if (!$album) {
?>
    <div class="card p-5 text-center my-4">
        <h3 class="mb-2">Album Not Found</h3>
        <p class="text-muted mb-4">This album could not be found.</p>
        <div><a href="albums.php" class="btn btn-primary">Back to Albums</a></div>
    </div>
<?php
} else {
    $songs = mysqli_query($conn, "SELECT * FROM music WHERE album_id = '$id' ORDER BY title ASC");
    $videos = mysqli_query($conn, "SELECT * FROM videos WHERE album_id = '$id' ORDER BY title ASC");
    $cover = !empty($album['cover_image']) ? $album['cover_image'] : 'assets/images/album-placeholder.svg';
    $songCount = $songs ? mysqli_num_rows($songs) : 0;
?>

<div class="mb-4">
    <a href="albums.php" class="btn btn-outline-light btn-sm">&larr; Back to Albums</a>
</div>

<div class="card p-4 mb-5">
    <div class="row g-4 align-items-center">
        <div class="col-md-3 text-center">
            <img src="<?= e($cover) ?>" class="rounded img-fluid"
                 style="width:200px;height:200px;object-fit:cover" alt="<?= e($album['album_name']) ?>">
        </div>
        <div class="col-md-9">
            <h1 class="fw-bold mb-2"><?= e($album['album_name']) ?></h1>
            <p class="text-muted mb-1">
                Artist:
                <?php if (!empty($album['artist_id']) && !empty($album['artist_name'])) { ?>
                    <a href="artist_details.php?id=<?= $album['artist_id'] ?>" class="link-accent"><?= e($album['artist_name']) ?></a>
                <?php } else { ?>
                    <?= e(isset($album['artist_name']) ? $album['artist_name'] : 'Unknown') ?>
                <?php } ?>
            </p>
            <p class="text-muted mb-0">
                Year: <?= e(!empty($album['release_year']) ? $album['release_year'] : 'N/A') ?> &middot; <?= $songCount ?> tracks
            </p>
        </div>
    </div>
</div>

<h3 class="section-heading mb-3">Tracks</h3>
<?php if ($songCount == 0) { ?>
    <div class="card p-4 text-muted mb-4">No songs in this album yet.</div>
<?php } else { ?>
    <div class="row g-3 mb-5">
        <?php while ($song = mysqli_fetch_array($songs)) { ?>
            <div class="col-md-6">
                <div class="card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">
                            <a href="music_details.php?id=<?= $song['id'] ?>"><?= e($song['title']) ?></a>
                        </h5>
                        <a href="music_details.php?id=<?= $song['id'] ?>" class="btn btn-outline-accent btn-sm">
                            Details
                        </a>
                    </div>
                    <?php if (!empty($song['music_file'])) { ?>
                        <audio controls preload="none" class="w-100">
                            <source src="<?= e($song['music_file']) ?>">
                        </audio>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php if ($videos && mysqli_num_rows($videos) > 0) { ?>
    <h3 class="section-heading mb-3">Album Videos</h3>
    <div class="row g-4">
        <?php while ($video = mysqli_fetch_array($videos)) { ?>
            <?php $thumb = !empty($video['thumbnail']) ? $video['thumbnail'] : 'assets/images/video-placeholder.svg'; ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-item h-100">
                    <img src="<?= e($thumb) ?>" class="card-img-top" alt="<?= e($video['title']) ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= e($video['title']) ?></h5>
                        <a href="video_details.php?id=<?= $video['id'] ?>" class="btn btn-primary btn-sm mt-auto">
                            Watch Video
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php
}
include "includes/footer.php";
?>
