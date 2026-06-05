<?php
// Page Setup
$page_title  = 'Album Details';
$root        = '../';
$active_page = 'discography';
$body_class  = 'other-page album-details-page';
$hide_scroll = true;
include "../includes/header.php";
include "../includes/conn.php";

$album_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// If no valid ID, send back to discography
if (!$album_id) {
    header("Location: ../index.php");
    exit();
}

$album_res = mysqli_query($conn, "SELECT * FROM $tbl_albums WHERE album_id=$album_id LIMIT 1");
$album     = mysqli_fetch_assoc($album_res);

// If album doesn't exist, redirect
if (!$album) {
    header("Location: ../index.php");
    exit();
}

$songs_res = mysqli_query($conn, "SELECT * FROM $tbl_songs WHERE album_id=$album_id ORDER BY track_number ASC");
$songs     = [];
while ($s = mysqli_fetch_assoc($songs_res)) {
    $songs[] = $s;
}

$total_seconds = 0;
foreach ($songs as $s) {
    if (!empty($s['duration'])) {
        $parts = explode(':', $s['duration']);
        if (count($parts) === 2) {
            $total_seconds += (int)$parts[0] * 60 + (int)$parts[1];
        }
    }
}
$duration_display = '';
if ($total_seconds > 0) {
    $h = floor($total_seconds / 3600);
    $m = floor(($total_seconds % 3600) / 60);
    $sec = $total_seconds % 60;
    if ($h > 0) {
        $duration_display = $h . 'h ' . $m . 'm';
    } else {
        $duration_display = $m . ' min ' . str_pad($sec, 2, '0', STR_PAD_LEFT) . ' sec';
    }
}

$release_year = $album['release_date'] ? date('Y', strtotime($album['release_date'])) : '—';
?>

<!-- Header -->
<section class="album_details_header">
    <div class="container">

        <a href="../index.php" class="back_button">
            <i class="fa-solid fa-arrow-left"></i> BACK TO DISCOGRAPHY
        </a>

        <div class="album_details_content">

            <div class="album_details_image">
                <?php if ($album['cover_image']): ?>
                    <img src="<?php echo $root . htmlspecialchars($album['cover_image']); ?>"
                         alt="<?php echo htmlspecialchars($album['title']); ?>">
                <?php else: ?>
                    <div style="width:100%;aspect-ratio:1;background:#1a1a1a;border-radius:1rem;
                                display:flex;align-items:center;justify-content:center;
                                font-size:8rem;color:rgba(255,105,180,0.2);">
                        <i class="fa-solid fa-record-vinyl"></i>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Album Info -->
            <div class="album_details_info">

                <h1><?php echo htmlspecialchars($album['title']); ?></h1>

                <?php if (!empty($album['description'])): ?>
                    <p class="album_description"><?php echo htmlspecialchars($album['description']); ?></p>
                <?php endif; ?>

                <!-- Meta Grid -->
                <div class="album_meta">

                    <div class="album_meta_item">
                        <span class="album_meta_label">Type</span>
                        <span class="album_meta_value">
                            <?php echo htmlspecialchars($album['album_type'] ?: '—'); ?>
                        </span>
                    </div>

                    <div class="album_meta_item">
                        <span class="album_meta_label">Released</span>
                        <span class="album_meta_value"><?php echo $release_year; ?></span>
                    </div>

                    <div class="album_meta_item">
                        <span class="album_meta_label">Tracks</span>
                        <span class="album_meta_value"><?php echo count($songs) ?: '—'; ?></span>
                    </div>

                    <div class="album_meta_item">
                        <span class="album_meta_label">Duration</span>
                        <span class="album_meta_value"><?php echo $duration_display ?: '—'; ?></span>
                    </div>

                    <?php if (!empty($album['label'])): ?>
                    <div class="album_meta_item">
                        <span class="album_meta_label">Label</span>
                        <span class="album_meta_value"><?php echo htmlspecialchars($album['label']); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($album['producers'])): ?>
                    <div class="album_meta_item">
                        <span class="album_meta_label">Producers</span>
                        <span class="album_meta_value"><?php echo htmlspecialchars($album['producers']); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($album['genre'])): ?>
                    <div class="album_meta_item album_meta_full">
                        <span class="album_meta_label">Genre</span>
                        <span class="album_meta_value"><?php echo htmlspecialchars($album['genre']); ?></span>
                    </div>
                    <?php endif; ?>

                </div>

                <!-- Listen Now -->
                <?php if (!empty($album['youtube_url']) || !empty($album['spotify_url'])): ?>
                <div class="album_platforms">
                    <h3>LISTEN NOW</h3>
                    <div class="platform_links">

                        <?php if (!empty($album['spotify_url'])): ?>
                        <a href="<?php echo htmlspecialchars($album['spotify_url']); ?>"
                           target="_blank" class="platform_badge">
                            <i class="fa-brands fa-spotify"></i>
                            <span>Spotify</span>
                        </a>
                        <?php endif; ?>

                        <?php if (!empty($album['youtube_url'])): ?>
                        <a href="<?php echo htmlspecialchars($album['youtube_url']); ?>"
                           target="_blank" class="platform_badge">
                            <i class="fa-brands fa-youtube"></i>
                            <span>YouTube</span>
                        </a>
                        <?php endif; ?>

                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<!-- Tracklist -->
<?php if (!empty($songs)): ?>
<section class="album_tracklist_section">
    <div class="container">

        <div class="tracklist_header">
            <h3>TRACKLIST</h3>
        </div>

        <div id="tracklistContainer" class="simple_tracklist">
            <?php foreach ($songs as $track): ?>
            <div class="track_row">
                <span class="track_num">
                    <?php echo str_pad((int)$track['track_number'], 2, '0', STR_PAD_LEFT); ?>
                </span>
                <span class="track_name"><?php echo htmlspecialchars($track['title']); ?></span>
                <?php if (!empty($track['duration'])): ?>
                    <span class="track_duration"><?php echo htmlspecialchars($track['duration']); ?></span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>

<!-- Music Video -->
<?php if (!empty($album['youtube_url'])): ?>
<section class="album_videos_section">
    <div class="container">

        <div class="videos_header">
            <h3>Youtube Playlist</h3>
        </div>

        <div class="video_link_wrapper">
            <a href="<?php echo htmlspecialchars($album['youtube_url']); ?>"
               target="_blank"
               class="video_link_btn">
                <i class="fa-brands fa-youtube"></i>
                <span>Listen on YouTube</span>
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>

    </div>
</section>
<?php endif; ?>

<?php include "../includes/footer.php"; ?>