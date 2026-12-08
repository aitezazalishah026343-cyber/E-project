<?php
include "config/db.php";

$id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
}

$artist = false;
if ($id > 0) {
    $res = mysqli_query($conn, "SELECT * FROM artists WHERE id = '$id'");
    if ($res && mysqli_num_rows($res) > 0) {
        $artist = mysqli_fetch_array($res);
    }
}

$pageTitle = "Not Found - SOUND";
if ($artist) {
    $pageTitle = $artist['artist_name'] . " - SOUND";
}
$basePath = "";
include "includes/header.php";

if (!$artist) {
?>
    <div class="card p-5 text-center my-4">
        <h3 class="mb-2">Artist Not Found</h3>
        <p class="text-muted mb-4">This artist profile could not be found.</p>
        <div><a href="artists.php" class="btn btn-primary">Back to Artists</a></div>
    </div>
<?php
} else {
    $songs = mysqli_query($conn, "SELECT * FROM music WHERE artist_id = '$id' ORDER BY created_at DESC");
    $albums = mysqli_query($conn, "SELECT * FROM albums WHERE artist_id = '$id' ORDER BY release_year DESC, id DESC");
    $videos = mysqli_query($conn, "SELECT * FROM videos WHERE artist_id = '$id' ORDER BY created_at DESC");

    $songCount = 0;
    if ($songs) {
        $songCount = mysqli_num_rows($songs);
    }
    $albumCount = 0;
    if ($albums) {
        $albumCount = mysqli_num_rows($albums);
    }
    $videoCount = 0;
    if ($videos) {
        $videoCount = mysqli_num_rows($videos);
    }

    $img = "assets/images/artist-placeholder.svg";
    if (isset($artist['image']) && $artist['image'] != '') {
        $img = $artist['image'];
    }
?>

<div class="mb-4">
    <a href="artists.php" class="btn btn-outline-light btn-sm">&larr; Back to Artists</a>
</div>

<div class="card p-4 mb-5">
    <div class="row g-4 align-items-center">
        <div class="col-md-3 text-center">
            <img src="<?php echo $img; ?>" class="rounded img-fluid"
                 style="width:200px;height:200px;object-fit:cover" alt="<?php echo $artist['artist_name']; ?>">
        </div>
        <div class="col-md-9">
            <h1 class="fw-bold mb-2"><?php echo $artist['artist_name']; ?></h1>
            <p class="text-muted small mb-3">
                <?php echo $songCount; ?> Songs &middot;
                <?php echo $videoCount; ?> Videos &middot;
                <?php echo $albumCount; ?> Albums
            </p>
            <p class="mb-0">
                <?php
                if (isset($artist['description']) && $artist['description'] != '') {
                    echo nl2br($artist['description']);
                } else {
                    echo 'No biography available yet.';
                }
                ?>
            </p>
        </div>
    </div>
</div>

<?php if ($albumCount > 0) { ?>
    <h3 class="section-heading mb-3">Albums</h3>
    <div class="row g-4 mb-5">
        <?php while ($album = mysqli_fetch_array($albums)) { ?>
            <?php
            $cover = "assets/images/album-placeholder.svg";
            if (isset($album['cover_image']) && $album['cover_image'] != '') {
                $cover = $album['cover_image'];
            }
            $albumYear = "N/A";
            if (isset($album['release_year']) && $album['release_year'] != '') {
                $albumYear = $album['release_year'];
            }
            ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card card-item h-100">
                    <img src="<?php echo $cover; ?>" class="card-img-top" alt="<?php echo $album['album_name']; ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo $album['album_name']; ?></h5>
                        <p class="text-muted small mb-3">Year: <?php echo $albumYear; ?></p>
                        <a href="album_details.php?id=<?php echo $album['id']; ?>" class="btn btn-primary btn-sm mt-auto">
                            View Album
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<h3 class="section-heading mb-3">Music</h3>
<?php if ($songCount == 0) { ?>
    <div class="card p-4 text-muted mb-5">No music available for this artist yet.</div>
<?php } else { ?>
    <div class="row g-3 mb-5">
        <?php while ($song = mysqli_fetch_array($songs)) { ?>
            <div class="col-md-6">
                <div class="card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">
                            <a href="music_details.php?id=<?php echo $song['id']; ?>"><?php echo $song['title']; ?></a>
                        </h5>
                        <a href="music_details.php?id=<?php echo $song['id']; ?>" class="btn btn-outline-accent btn-sm">
                            Details
                        </a>
                    </div>
                    <?php if (isset($song['music_file']) && $song['music_file'] != '') { ?>
                        <audio controls preload="none" class="w-100">
                            <source src="<?php echo $song['music_file']; ?>">
                        </audio>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php if ($videoCount > 0) { ?>
    <h3 class="section-heading mb-3">Videos</h3>
    <div class="row g-4">
        <?php while ($video = mysqli_fetch_array($videos)) { ?>
            <?php
            $thumb = "assets/images/video-placeholder.svg";
            if (isset($video['thumbnail']) && $video['thumbnail'] != '') {
                $thumb = $video['thumbnail'];
            }
            $vidYear = "N/A";
            if (isset($video['release_year']) && $video['release_year'] != '') {
                $vidYear = $video['release_year'];
            }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-item h-100">
                    <img src="<?php echo $thumb; ?>" class="card-img-top" alt="<?php echo $video['title']; ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo $video['title']; ?></h5>
                        <p class="text-muted small mb-3">Year: <?php echo $vidYear; ?></p>
                        <a href="video_details.php?id=<?php echo $video['id']; ?>" class="btn btn-primary btn-sm mt-auto">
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
