<?php
$page_title  = 'Discography';
$root        = '';
$active_page = 'discography';
$body_class  = '';
include("includes/header.php");
include("includes/conn.php");

// Gallery
$gallery_photos = mysqli_query($conn, "SELECT * FROM $tbl_photos WHERE category='Discography' ORDER BY photo_id DESC LIMIT 9");
$gallery_rows = [];
while ($g = mysqli_fetch_assoc($gallery_photos)) {
    $gallery_rows[] = $g;
}

// Legacy
$legacy_items = mysqli_query($conn, "SELECT * FROM $tbl_legacy ORDER BY sort_order ASC");
$legacy_rows = [];
while ($l = mysqli_fetch_assoc($legacy_items)) {
    $legacy_rows[] = $l;
}

// Albums + Search
$search = '';
$where  = '';
if (!empty($_GET['q'])) {
    $search = mysqli_real_escape_string($conn, trim($_GET['q']));
    $where  = "WHERE title LIKE '%$search%' OR album_type LIKE '%$search%'";
}
$albums = mysqli_query($conn, "SELECT * FROM $tbl_albums $where ORDER BY release_date DESC");
$all_albums = [];
while ($a = mysqli_fetch_assoc($albums)) {
    $songs = mysqli_query($conn, "SELECT * FROM $tbl_songs WHERE album_id={$a['album_id']} ORDER BY track_number");
    $a['songs'] = [];
    while ($s = mysqli_fetch_assoc($songs)) {
        $a['songs'][] = $s;
    }
    $all_albums[] = $a;
}
?>

<!-- Gallery Photos -->
<section class="discog_gallery">
  <div class="container">

    <?php if (!empty($gallery_rows)): ?>

      <!-- 1 -->
      <div class="gallery_first">
        <?php foreach (array_slice($gallery_rows, 0, 3) as $g): ?>
          <div class="image_swap_container">
              <img src="<?php echo htmlspecialchars($g['image_path']); ?>"
                  alt="<?php echo htmlspecialchars($g['caption'] ?: ''); ?>">
          </div>
        <?php endforeach; ?>
      </div>

      <!-- 2 -->
      <?php if (count($gallery_rows) > 3): ?>
      <div class="gallery_second">
        <?php foreach (array_slice($gallery_rows, 3, 4) as $g): ?>
          <div class="image_swap_container">
              <img src="<?php echo htmlspecialchars($g['image_path']); ?>"
                  alt="<?php echo htmlspecialchars($g['caption'] ?: ''); ?>">
          </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <!-- 3 -->
      <?php if (count($gallery_rows) > 7): ?>
      <div class="gallery_third">
        <?php foreach (array_slice($gallery_rows, 7, 2) as $g): ?>
          <div class="image_swap_container">
              <img src="<?php echo htmlspecialchars($g['image_path']); ?>"
                  alt="<?php echo htmlspecialchars($g['caption'] ?: ''); ?>">
          </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

    <?php else: ?>
      <div style="text-align:center;padding:5rem;color:var(--clr-grey);font-size:1.6rem;">
        No gallery photos yet. Add some in the admin panel under Photos → Discography.
      </div>
    <?php endif; ?>

  </div>
</section>

<!-- Legacy -->
<section class="discog_legacy">
  <div class="container">

    <div class="legacy_head"><h3>LEGACY</h3></div>

    <div class="legacy_subhead">
      <p>2NE1 debuted in 2009 under YG Entertainment with "Fire," instantly redefining what a K-pop
      girl group could be through their fearless sound, unconventional image, and unapologetic confidence.
      Their music and style challenged long-standing norms, opening doors for stronger, more diverse female
      representation in K-pop. Even after their disbandment in 2016, the group's influence remained deeply
      embedded in the industry. In 2022, the group reunited for a surprise performance at Coachella,
      marking a historic comeback that reaffirmed their lasting influence and global legacy.</p>
    </div>

    <div class="legacy_content">
      <?php if (!empty($legacy_rows)):
        $content_classes = ['content1','content2','content3','content4'];
        $i = 0;
        foreach ($legacy_rows as $l):
          $cls = $content_classes[$i % 4];
      ?>
        <div class="<?php echo $cls; ?>">
          <?php if ($l['image_path']): ?>
            <img src="<?php echo htmlspecialchars($l['image_path']); ?>" alt="<?php echo htmlspecialchars($l['title']); ?>">
          <?php endif; ?>
          <div class="content_text">
            <h3><?php echo htmlspecialchars($l['title']); ?></h3>
            <p><?php echo htmlspecialchars($l['description']); ?></p>
          </div>
        </div>
      <?php $i++; endforeach;
      else: ?>
        <div style="text-align:center;padding:3rem;color:var(--clr-grey);font-size:1.6rem;">
          No legacy items yet. Add some in the admin panel under Legacy.
        </div>
      <?php endif; ?>
    </div>

  </div>
</section>

<!-- Albums -->
<section class="discog_album">
  <div class="container">

    <div class="album_head"><h3>DISCOGRAPHY</h3></div>

    <!-- Search for title/type-->
    <form method="GET" style="display:flex;justify-content:center;margin-bottom:5rem;">
      <div style="position:relative;width:40rem;">
        <i class="fa-solid fa-magnifying-glass"
           style="position:absolute;left:1.5rem;top:50%;transform:translateY(-50%);color:var(--clr-hot-pink);font-size:1.4rem;"></i>
        <input type="text" name="q" placeholder="Search albums (e.g title or type)..."
               value="<?php echo htmlspecialchars($search); ?>"
               style="width:100%;padding:1.2rem 1.5rem 1.2rem 4rem;background:#111;border:1px solid rgba(255,105,180,0.3);border-radius:0.5rem;color:whitesmoke;font-family:var(--font-body);font-size:1.4rem;outline:none;transition:border-color 0.3s;"
               onfocus="this.style.borderColor='var(--clr-hot-pink)'"
               onblur="this.style.borderColor='rgba(255,105,180,0.3)'">
      </div>
    </form>

    <?php if (empty($all_albums)): ?>
      <div style="text-align:center;padding:5rem;color:var(--clr-grey);font-size:1.6rem;">
        No albums found.
      </div>
    <?php endif; ?>

    <!-- Album pages (4 per page) -->
    <?php
    $per_page    = 4;
    $total       = count($all_albums);
    $total_pages = max(1, ceil($total / $per_page));
    for ($p = 0; $p < $total_pages; $p++):
      $page_albums = array_slice($all_albums, $p * $per_page, $per_page);
    ?>
      <div class="album_page <?php echo $p === 0 ? 'active' : ''; ?>">
        <?php foreach ($page_albums as $a): ?>

          <div class="album1"
            onclick="window.location.href='display_page/album_details.php?id=<?php echo $a['album_id']; ?>'"
            style="cursor:pointer;">

            <?php if ($a['cover_image']): ?>
              <img src="<?php echo htmlspecialchars($a['cover_image']); ?>"
                   alt="<?php echo htmlspecialchars($a['title']); ?>">
            <?php else: ?>
              <div style="width:18rem;height:12rem;background:#1a1a1a;border-radius:1rem 0 0 1rem;
                          flex-shrink:0;display:flex;align-items:center;justify-content:center;
                          color:rgba(255,105,180,0.3);font-size:3rem;">
                <i class="fa-solid fa-record-vinyl"></i>
              </div>
            <?php endif; ?>


            <div class="album_text">

              <!-- Type + Title -->
              <div>
                <div style="font-size:1.1rem;color:var(--clr-hot-pink);font-family:var(--font-heading);
                            letter-spacing:0.1em;margin-bottom:0.5rem;">
                  <?php echo htmlspecialchars($a['album_type']); ?>
                </div>
                <div style="font-size:1.8rem;color:whitesmoke;font-family:var(--font-heading);">
                  <?php echo htmlspecialchars($a['title']); ?>
                </div>
              </div>

              <!-- Year -->
              <div style="font-size:1.4rem;color:#555;">
                <?php echo $a['release_date'] ? date('Y', strtotime($a['release_date'])) : '—'; ?>
              </div>

              <!-- Track list (first 4 para hindi crowded) -->
              <div style="font-size:1.3rem;color:#666;line-height:1.6;text-align:left;">
                <?php if (!empty($a['songs'])): ?>
                  <?php foreach (array_slice($a['songs'], 0, 4) as $s): ?>
                    <div style="display:flex;justify-content:space-between;gap:1rem;
                                padding:0.2rem 0;border-bottom:1px solid rgba(0,0,0,0.08);">
                      <span>
                        <?php echo $s['track_number'] ? $s['track_number'] . '. ' : ''; ?>
                        <?php echo htmlspecialchars($s['title']); ?>
                      </span>
                      <span style="color:#999;flex-shrink:0;">
                        <?php echo htmlspecialchars($s['duration'] ?: ''); ?>
                      </span>
                    </div>
                  <?php endforeach; ?>
                  <?php if (count($a['songs']) > 4): ?>
                    <div style="color:#999;margin-top:0.4rem;">
                      +<?php echo count($a['songs']) - 4; ?> more
                    </div>
                  <?php endif; ?>
                <?php else: ?>
                  <span style="color:#999;">No tracks listed</span>
                <?php endif; ?>
              </div>

              <!-- Watch MV button -->
              <div>
                <?php if ($a['youtube_url']): ?>
                  <a href="<?php echo htmlspecialchars($a['youtube_url']); ?>"
                     target="_blank"
                     onclick="event.stopPropagation();"
                     style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.5rem 1.5rem;
                            border:1px solid var(--clr-hot-pink);color:var(--clr-hot-pink);
                            border-radius:0.4rem;font-family:var(--font-heading);font-size:1.2rem;
                            text-decoration:none;transition:all 0.3s ease;"
                     onmouseover="this.style.background='var(--clr-hot-pink)';this.style.color='black';"
                     onmouseout="this.style.background='transparent';this.style.color='var(--clr-hot-pink)';">
                    <i class="fa-brands fa-youtube"></i> Watch MV
                  </a>
                <?php endif; ?>
              </div>

            </div>
          </div>

        <?php endforeach; ?>
      </div>
    <?php endfor; ?>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="pagination_controls">
      <button class="nav_btn" id="prevBtn" onclick="changePage(-1)" disabled>
        <i class="fa-solid fa-chevron-left"></i>
      </button>
      <span id="pageNumber">Page 1 of <?php echo $total_pages; ?></span>
      <button class="nav_btn" id="nextBtn" onclick="changePage(1)"
              <?php echo $total_pages <= 1 ? 'disabled' : ''; ?>>
        <i class="fa-solid fa-chevron-right"></i>
      </button>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php include("includes/footer.php"); ?>

<script>
let currentPage = 0;
const pages     = document.querySelectorAll('.album_page');
const total     = <?php echo $total_pages; ?>;

function changePage(dir) {
    pages[currentPage].classList.remove('active');
    currentPage += dir;
    pages[currentPage].classList.add('active');
    document.getElementById('pageNumber').textContent = 'Page ' + (currentPage + 1) + ' of ' + total;
    document.getElementById('prevBtn').disabled = currentPage === 0;
    document.getElementById('nextBtn').disabled = currentPage === total - 1;
    window.scrollTo({
        top: document.querySelector('.discog_album').offsetTop - 20,
        behavior: 'smooth'
    });
}

// Scroll to albums pag nag search ka (para hindi bumalik sa top)
window.addEventListener('load', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('q') !== null) {
        document.querySelector('.discog_album').scrollIntoView({ behavior: 'smooth' });
    }
});
</script>