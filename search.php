<?php
include "config/db.php";

$pageTitle = "Search - SOUND Entertainment";
$basePath = "";
include "includes/header.php";

$keyword = "";
if (isset($_GET['q'])) {
    $keyword = $_GET['q'];
}

$typeFilter = "all";
if (isset($_GET['type'])) {
    if ($_GET['type'] == 'music' || $_GET['type'] == 'video') {
        $typeFilter = $_GET['type'];
    }
}

$artist = 0;
if (isset($_GET['artist']) && is_numeric($_GET['artist'])) {
    $artist = $_GET['artist'];
}

$album = 0;
if (isset($_GET['album']) && is_numeric($_GET['album'])) {
    $album = $_GET['album'];
}

$year = "";
if (isset($_GET['year'])) {
    $year = $_GET['year'];
}

$genre = 0;
if (isset($_GET['genre']) && is_numeric($_GET['genre'])) {
    $genre = $_GET['genre'];
}

$language = 0;
if (isset($_GET['language']) && is_numeric($_GET['language'])) {
    $language = $_GET['language'];
}

$artists = mysqli_query($conn, "SELECT id, artist_name FROM artists ORDER BY artist_name");
$albums = mysqli_query($conn, "SELECT id, album_name FROM albums ORDER BY album_name");
$genres = mysqli_query($conn, "SELECT id, genre_name FROM genres ORDER BY genre_name");
$languages = mysqli_query($conn, "SELECT id, language_name FROM languages ORDER BY language_name");

$safeKeyword = mysqli_real_escape_string($conn, $keyword);
$safeYear = mysqli_real_escape_string($conn, $year);

$musicWhere = "WHERE 1=1";
$videoWhere = "WHERE 1=1";

if ($keyword != '') {
    $musicWhere .= " AND (m.title LIKE '%$safeKeyword%' OR a.artist_name LIKE '%$safeKeyword%' OR al.album_name LIKE '%$safeKeyword%')";
    $videoWhere .= " AND (v.title LIKE '%$safeKeyword%' OR a.artist_name LIKE '%$safeKeyword%' OR al.album_name LIKE '%$safeKeyword%')";
}
if ($artist > 0) {
    $musicWhere .= " AND m.artist_id = '$artist'";
    $videoWhere .= " AND v.artist_id = '$artist'";
}
if ($album > 0) {
    $musicWhere .= " AND m.album_id = '$album'";
    $videoWhere .= " AND v.album_id = '$album'";
}
if ($year != '') {
    $musicWhere .= " AND m.release_year = '$safeYear'";
    $videoWhere .= " AND v.release_year = '$safeYear'";
}
if ($genre > 0) {
    $musicWhere .= " AND m.genre_id = '$genre'";
    $videoWhere .= " AND v.genre_id = '$genre'";
}
if ($language > 0) {
    $musicWhere .= " AND m.language_id = '$language'";
    $videoWhere .= " AND v.language_id = '$language'";
}

$musicQuery = "
SELECT m.id, m.title, m.music_file AS media_file, m.cover_image AS thumb,
       m.artist_id, m.album_id, a.artist_name, al.album_name, m.release_year,
       g.genre_name, l.language_name, 'music' AS type
FROM music m
LEFT JOIN artists a ON m.artist_id = a.id
LEFT JOIN albums al ON m.album_id = al.id
LEFT JOIN genres g ON m.genre_id = g.id
LEFT JOIN languages l ON m.language_id = l.id
$musicWhere
";

$videoQuery = "
SELECT v.id, v.title, v.video_file AS media_file, v.thumbnail AS thumb,
       v.artist_id, v.album_id, a.artist_name, al.album_name, v.release_year,
       g.genre_name, l.language_name, 'video' AS type
FROM videos v
LEFT JOIN artists a ON v.artist_id = a.id
LEFT JOIN albums al ON v.album_id = al.id
LEFT JOIN genres g ON v.genre_id = g.id
LEFT JOIN languages l ON v.language_id = l.id
$videoWhere
";

if ($typeFilter == 'music') {
    $sql = $musicQuery . " ORDER BY title ASC";
} else if ($typeFilter == 'video') {
    $sql = $videoQuery . " ORDER BY title ASC";
} else {
    $sql = "($musicQuery) UNION ALL ($videoQuery) ORDER BY title ASC";
}

$queryError = "";
$results = mysqli_query($conn, $sql);
if (!$results) {
    $queryError = "Search error: " . mysqli_error($conn);
}
?>

<div class="mb-4">
    <h1 class="fw-bold mb-1">Search Music &amp; Videos</h1>
    <p class="text-muted mb-0">Filter by keyword, artist, album, year, genre, or language.</p>
</div>

<form method="GET" action="search.php" class="card p-4 mb-5">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Keyword</label>
            <input type="text" name="q" class="form-control" placeholder="Song, video, artist..."
                   value="<?php echo $keyword; ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
                <option value="all" <?php if ($typeFilter == 'all') { echo 'selected'; } ?>>All</option>
                <option value="music" <?php if ($typeFilter == 'music') { echo 'selected'; } ?>>Music</option>
                <option value="video" <?php if ($typeFilter == 'video') { echo 'selected'; } ?>>Videos</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Artist</label>
            <select name="artist" class="form-select">
                <option value="0">All Artists</option>
                <?php if ($artists) { ?>
                    <?php while ($a = mysqli_fetch_array($artists)) { ?>
                        <option value="<?php echo $a['id']; ?>" <?php if ($artist == $a['id']) { echo 'selected'; } ?>>
                            <?php echo $a['artist_name']; ?>
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Album</label>
            <select name="album" class="form-select">
                <option value="0">All Albums</option>
                <?php if ($albums) { ?>
                    <?php while ($a = mysqli_fetch_array($albums)) { ?>
                        <option value="<?php echo $a['id']; ?>" <?php if ($album == $a['id']) { echo 'selected'; } ?>>
                            <?php echo $a['album_name']; ?>
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Year</label>
            <input type="number" name="year" class="form-control" min="1900" max="2155"
                   placeholder="e.g. 2026" value="<?php echo $year; ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">Genre</label>
            <select name="genre" class="form-select">
                <option value="0">All Genres</option>
                <?php if ($genres) { ?>
                    <?php while ($g = mysqli_fetch_array($genres)) { ?>
                        <option value="<?php echo $g['id']; ?>" <?php if ($genre == $g['id']) { echo 'selected'; } ?>>
                            <?php echo $g['genre_name']; ?>
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Language</label>
            <select name="language" class="form-select">
                <option value="0">All Languages</option>
                <?php if ($languages) { ?>
                    <?php while ($l = mysqli_fetch_array($languages)) { ?>
                        <option value="<?php echo $l['id']; ?>" <?php if ($language == $l['id']) { echo 'selected'; } ?>>
                            <?php echo $l['language_name']; ?>
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>
        </div>

        <div class="col-12 d-flex flex-wrap gap-2 mt-2">
            <button type="submit" class="btn btn-primary px-4">Search</button>
            <a href="search.php" class="btn btn-outline-light px-4">Reset</a>
        </div>
    </div>
</form>

<?php if ($queryError != '') { ?>
    <div class="alert alert-danger"><?php echo $queryError; ?></div>
<?php } ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Results</h3>
    <?php if ($results) { ?>
        <span class="text-muted small"><?php echo mysqli_num_rows($results); ?> found</span>
    <?php } ?>
</div>

<div class="row g-4">
    <?php if ($results && mysqli_num_rows($results) > 0) { ?>
        <?php while ($item = mysqli_fetch_array($results)) { ?>
            <?php
            $isMusic = ($item['type'] == 'music');
            if ($isMusic) {
                $detailUrl = 'music_details.php?id=' . $item['id'];
                $img = 'assets/images/music-placeholder.svg';
            } else {
                $detailUrl = 'video_details.php?id=' . $item['id'];
                $img = 'assets/images/video-placeholder.svg';
            }
            if (isset($item['thumb']) && $item['thumb'] != '') {
                $img = $item['thumb'];
            }
            $genreName = "N/A";
            if (isset($item['genre_name']) && $item['genre_name'] != '') {
                $genreName = $item['genre_name'];
            }
            $langName = "N/A";
            if (isset($item['language_name']) && $item['language_name'] != '') {
                $langName = $item['language_name'];
            }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-item h-100 d-flex flex-column">
                    <a href="<?php echo $detailUrl; ?>">
                        <img src="<?php echo $img; ?>" class="card-img-top" alt="<?php echo $item['title']; ?>">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge <?php if ($isMusic) { echo 'badge-accent'; } else { echo 'bg-warning text-dark'; } ?>">
                                <?php echo ucfirst($item['type']); ?>
                            </span>
                            <?php if (isset($item['release_year']) && $item['release_year'] != '') { ?>
                                <span class="text-muted small"><?php echo $item['release_year']; ?></span>
                            <?php } ?>
                        </div>

                        <h5 class="card-title">
                            <a href="<?php echo $detailUrl; ?>"><?php echo $item['title']; ?></a>
                        </h5>

                        <p class="text-muted small mb-3">
                            Artist:
                            <?php if (isset($item['artist_id']) && $item['artist_id'] != '' && isset($item['artist_name']) && $item['artist_name'] != '') { ?>
                                <a href="artist_details.php?id=<?php echo $item['artist_id']; ?>" class="link-accent">
                                    <?php echo $item['artist_name']; ?>
                                </a>
                            <?php } else { ?>
                                Unknown
                            <?php } ?>
                            <br>
                            Album:
                            <?php if (isset($item['album_id']) && $item['album_id'] != '' && isset($item['album_name']) && $item['album_name'] != '') { ?>
                                <a href="album_details.php?id=<?php echo $item['album_id']; ?>" class="link-accent">
                                    <?php echo $item['album_name']; ?>
                                </a>
                            <?php } else { ?>
                                Single
                            <?php } ?>
                            <br>
                            <?php echo $genreName; ?> &middot; <?php echo $langName; ?>
                        </p>

                        <?php if (isset($item['media_file']) && $item['media_file'] != '') { ?>
                            <?php if ($isMusic) { ?>
                                <audio controls preload="none" class="w-100 mt-auto">
                                    <source src="<?php echo $item['media_file']; ?>">
                                </audio>
                            <?php } else { ?>
                                <video controls preload="none" class="w-100 mt-auto">
                                    <source src="<?php echo $item['media_file']; ?>">
                                </video>
                            <?php } ?>
                        <?php } ?>

                        <a href="<?php echo $detailUrl; ?>" class="btn btn-primary w-100 mt-3">View Details</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12">
            <div class="card p-5 text-center text-muted">
                No matching music or videos found.
            </div>
        </div>
    <?php } ?>
</div>

<?php include "includes/footer.php"; ?>
