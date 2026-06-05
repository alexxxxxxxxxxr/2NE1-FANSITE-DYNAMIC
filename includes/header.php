<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2NE1 | <?php echo isset($page_title) ? $page_title : 'Fan Site'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/style.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/public.css">
</head>
<body class="<?php echo isset($body_class) ? $body_class : 'other-page'; ?>">
    
<header class="header">
    <div class="container">
        <div class="banner_head">
            <h1>2NE1</h1>
            <ul class="banner_subhead">
                <li><p>Dara</p></li>
                <li><p>CL</p></li>
                <li><p>Bom</p></li>
                <li><p>Minzy</p></li>
            </ul>

            <?php if (!isset($hide_scroll)): ?>
            <div class="scroll_indicator">
                <div class="scroll_mouse">
                    <div class="scroll_wheel"></div>
                </div>
                <p>SCROLL DOWN</p>
            </div>
            <?php endif; ?>
        </div>

        <div class="header_nav">
            <nav>
                <ul class="header_nav_content">
                    <li><a href="<?php echo $root; ?>index.php"            class="<?php echo $active_page === 'discography' ? 'active_nav' : ''; ?>">DISCOGRAPHY</a></li>
                    <li><a href="<?php echo $root; ?>display_page/members_pub.php" class="<?php echo $active_page === 'members'     ? 'active_nav' : ''; ?>">MEMBERS</a></li>
                    <li><a href="<?php echo $root; ?>display_page/events_pub.php"  class="<?php echo $active_page === 'events'      ? 'active_nav' : ''; ?>">EVENTS</a></li>
                    <li><a href="<?php echo $root; ?>display_page/contact.php"     class="<?php echo $active_page === 'contact'     ? 'active_nav' : ''; ?>">CONTACTS</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>