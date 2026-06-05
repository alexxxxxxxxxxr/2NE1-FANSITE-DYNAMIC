<?php
$page_title  = 'Members';
$root        = '../';
$active_page = 'members';
$body_class  = 'other-page';
$hide_scroll = true;
include "../includes/header.php";
include "../includes/conn.php";

// Fetch all members
$members = mysqli_query($conn, "SELECT * FROM $tbl_members ORDER BY member_id");
$members_list = [];
while ($m = mysqli_fetch_assoc($members)) {
    $mid = $m['member_id'];

    $stats_res = mysqli_query($conn, "SELECT * FROM $tbl_member_stats WHERE member_id=$mid ORDER BY sort_order");
    $m['stats'] = [];
    while ($s = mysqli_fetch_assoc($stats_res)) $m['stats'][] = $s;

    $trivia_res = mysqli_query($conn, "SELECT * FROM $tbl_member_trivia WHERE member_id=$mid ORDER BY sort_order");
    $m['trivia'] = [];
    while ($t = mysqli_fetch_assoc($trivia_res)) $m['trivia'][] = $t;

    $socials_res = mysqli_query($conn, "SELECT * FROM $tbl_member_socials WHERE member_id=$mid ORDER BY sort_order");
    $m['socials'] = [];
    while ($so = mysqli_fetch_assoc($socials_res)) $m['socials'][] = $so;

    $members_list[] = $m;
}

$timeline_res = mysqli_query($conn, "SELECT * FROM $tbl_timeline ORDER BY sort_order");
$timeline = [];
while ($tl = mysqli_fetch_assoc($timeline_res)) $timeline[] = $tl;
?>

<!-- Photocards + Bio if hover -->
<section class="members_section">
    <div class="container">
        <div class="members_head">
            <h3>MEMBERS</h3>
            <p>In a world of perfection, they chose to be raw, powerful, and unapologetically bold.
            2NE1 stood at the intersection of hip-hop and pop, carving out a space
            for a new era of female icons to thrive. Explore the lives and careers of the
            four pioneers who turned the stage into their kingdom.</p>
        </div>

        <div class="members_grid">
        <?php foreach ($members_list as $m): ?>
            <div class="member_card_wrapper">
                <div class="member_card">
                    <div class="card_front">
                        <?php if ($m['profile_image']): ?>
                            <img src="<?php echo $root . htmlspecialchars($m['profile_image']); ?>"
                                 alt="<?php echo htmlspecialchars($m['stage_name']); ?>">
                        <?php else: ?>
                            <div style="width:100%;height:100%;background:#1a1a1a;display:flex;align-items:center;justify-content:center;font-size:6rem;color:rgba(255,105,180,0.3);">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        <?php endif; ?>
                        <div class="member_name_tag"><?php echo htmlspecialchars($m['stage_name']); ?></div>
                    </div>
                    <div class="card_back">
                        <h3><?php echo htmlspecialchars($m['stage_name']); ?></h3>
                        <p class="real_name"><?php echo htmlspecialchars($m['full_name']); ?></p>
                        <div class="member_stats">
                            <?php if ($m['birthdate']): ?>
                                <p><strong>Birthday:</strong> <?php echo date('M d, Y', strtotime($m['birthdate'])); ?></p>
                            <?php endif; ?>
                            <?php if ($m['position']): ?>
                                <p><strong>Position:</strong> <?php echo htmlspecialchars($m['position']); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if ($m['bio']): ?>
                            <p class="bio"><?php echo htmlspecialchars(substr($m['bio'], 0, 200)); echo strlen($m['bio']) > 200 ? '…' : ''; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Timeline -->
<?php if (!empty($timeline)): ?>
<section class="members_history">
    <div class="container">
        <div class="history_header">
            <h2>THE STORY OF 2NE1</h2>
            <p class="history_tagline">"From Trainees to Trailblazers: The Journey That Changed K-pop Forever"</p>
        </div>
        <div class="history_timeline">
            <?php foreach ($timeline as $i => $tl): ?>
            <div class="timeline_item active">
                <div class="timeline_marker">
                    <div class="timeline_dot"></div>
                    <?php if ($i < count($timeline) - 1): ?>
                        <div class="timeline_line"></div>
                    <?php endif; ?>
                </div>
                <div class="timeline_content">
                    <div class="timeline_year"><?php echo htmlspecialchars($tl['year_label']); ?></div>
                    <h3><?php echo htmlspecialchars($tl['title']); ?></h3>
                    <?php echo $tl['content']; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Name Strip Navigator -->
<section class="members_name">
    <div class="container" style="display: flex; justify-content: center; align-items: center; gap: 1.5rem; flex-wrap: wrap;">
        <a href="#bio-dara" style="color: inherit; text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='var(--clr-hot-pink)'" onmouseout="this.style.color='inherit'"><span>DARA</span></a>
        <span style="user-select: none;">•</span>
        <a href="#bio-cl" style="color: inherit; text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='var(--clr-hot-pink)'" onmouseout="this.style.color='inherit'"><span>CL</span></a>
        <span style="user-select: none;">•</span>
        <span style="user-select: none; color: var(--clr-hot-pink); font-weight: bold;">2NE1</span>
        <span style="user-select: none;">•</span>
        <a href="#bio-bom" style="color: inherit; text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='var(--clr-hot-pink)'" onmouseout="this.style.color='inherit'"><span>BOM</span></a>
        <span style="user-select: none;">•</span>
        <a href="#bio-minzy" style="color: inherit; text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='var(--clr-hot-pink)'" onmouseout="this.style.color='inherit'"><span>MINZY</span></a>
    </div>
</section>

<!-- Individual Bios -->
<?php foreach ($members_list as $m): ?>

<section class="members_bio" id="bio-<?php echo strtolower(htmlspecialchars($m['stage_name'])); ?>">
    <div class="container">

        <div class="bio_head">
            <div class="bio_head_name">
                <h1><?php echo strtoupper(htmlspecialchars($m['stage_name'])); ?></h1>
            </div>
            <?php if (!empty($m['socials'])): ?>
            <div class="bio_head_socials">
                <?php foreach ($m['socials'] as $s): ?>
                    <p><strong><?php echo htmlspecialchars($s['platform']); ?>:</strong>
                    <?php echo htmlspecialchars($s['handle']); ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <?php
        $half         = ceil(count($m['stats']) / 2);
        $stats_first  = array_slice($m['stats'], 0, $half);
        $stats_second = array_slice($m['stats'], $half);

        $photos_res = mysqli_query($conn,
            "SELECT image_path FROM $tbl_photos
             WHERE member_id = {$m['member_id']} AND category = 'Members'
             ORDER BY photo_id ASC LIMIT 5");
        $bio_photos = [];
        while ($ph = mysqli_fetch_assoc($photos_res)) $bio_photos[] = $ph['image_path'];

        while (count($bio_photos) < 5) $bio_photos[] = $m['profile_image'];
        ?>

        <div>
            <div class="bio_line1_images">
                <img src="<?php echo $root . htmlspecialchars($bio_photos[0]); ?>" alt="">
                <img src="<?php echo $root . htmlspecialchars($bio_photos[1]); ?>" alt="">
            </div>
            <?php if (!empty($stats_first)): ?>
            <div class="bio_line2_text">
                <?php foreach ($stats_first as $s): ?>
                    <p><strong><?php echo htmlspecialchars($s['label']); ?>:</strong>
                    <?php echo htmlspecialchars($s['value']); ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div>
            <?php if (!empty($stats_second)): ?>
            <div class="bio_line2_text">
                <?php foreach ($stats_second as $s): ?>
                    <p><strong><?php echo htmlspecialchars($s['label']); ?>:</strong>
                    <?php echo htmlspecialchars($s['value']); ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <div class="bio_line2_images">
                <img src="<?php echo $root . htmlspecialchars($bio_photos[2]); ?>" alt="">
                <img src="<?php echo $root . htmlspecialchars($bio_photos[3]); ?>" alt="">
                <img src="<?php echo $root . htmlspecialchars($bio_photos[4]); ?>" alt="">
            </div>
        </div>

    </div>
</section>

<!-- Trivia -->                                                             
<?php if (!empty($m['trivia'])): ?>
<section class="members_bio trivia_section">
    <div class="container">
        <div class="bio_line3_trivia">
            <div class="trivia_header">
                <h3>Trivia Facts!</h3>
            </div>
            <div class="trivia_content">
                <?php foreach ($m['trivia'] as $t): ?>
                    <p><span>|</span> <?php echo htmlspecialchars($t['fact']); ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php endforeach; ?>

<?php include "../includes/footer.php"; ?>