<aside class="sidebar">

    <div class="sidebar-logo">
        <span class="wordmark">2NE1</span>
        <span class="sub">Admin Panel</span>
    </div>

    <nav class="sidebar-nav">

        <div class="sidebar-section-label">Manage</div>

        <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-gauge"></i> Dashboard
        </a>

        <a href="members.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'members.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-star"></i> Members
        </a>

        <a href="albums.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'albums.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-record-vinyl"></i> Albums
        </a>

        <a href="songs.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'songs.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-music"></i> Songs
        </a>

        <a href="events.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'events.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-calendar-days"></i> Events
        </a>

        <a href="legacy.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'legacy.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-ranking-star"></i> Legacy
        </a>

        <a href="photos.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'photos.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-images"></i> Photos
        </a>

        <div class="sidebar-section-label">Members Detail</div>

        <a href="member_stats.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'member_stats.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-list"></i> Member Stats
        </a>

        <a href="member_trivia.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'member_trivia.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-lightbulb"></i> Trivia
        </a>

        <a href="member_socials.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'member_socials.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-share-nodes"></i> Socials
        </a>

        <a href="timeline.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'timeline.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-clock-rotate-left"></i> Timeline
        </a>

        <div class="sidebar-section-label">Feedback</div>

        <a href="messages.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'messages.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-inbox"></i> <span>Fan Messages</span>
        </a>

        <div class="sidebar-section-label">Authentication</div>

        <a href="invite_codes.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'invite_codes.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-key"></i> <span>Invite Codes</span>
        </a>


        <div class="sidebar-divider"></div>

        <div class="sidebar-section-label">Site</div>

        <a href="../index.php" target="_blank">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View Site
        </a>

    </nav>

    <div class="sidebar-logout">
        <a href="../logs/logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>

    <script>
        window.addEventListener('pageshow', function(e) {
            if (e.persisted) {
                window.location.reload();
            }
        });
    </script>

</aside>