<?php
$page_title  = 'Contact';
$root        = '../';
$active_page = 'contact';
include("../includes/header.php");
include("../includes/conn.php");

$sent   = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '')                                   $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors[] = 'A valid email is required.';
    if (strlen($message) < 10)                          $errors[] = 'Message must be at least 10 characters.';

    if (empty($errors)) {
        $name_safe    = mysqli_real_escape_string($conn, $name);
        $email_safe   = mysqli_real_escape_string($conn, $email);
        $message_safe = mysqli_real_escape_string($conn, $message);

        $insert = mysqli_query($conn,
            "INSERT INTO $tbl_messages (name, email, message, created_at)
             VALUES ('$name_safe', '$email_safe', '$message_safe', NOW())"
        );

        if ($insert) {
            $sent = true;
            // Clear post data on success
            $_POST = [];
        } else {
            $errors[] = 'Something went wrong. Please try again.';
        }
    }
}
?>

<section class="contacts_banner">
  <div class="container">
    <h3>GET IN TOUCH</h3>
    <p>This is a fan-made site dedicated to 2NE1. We are not affiliated with YG Entertainment or any official management. For official news, follow the links below.</p>
  </div>
</section>

<section class="contacts_platforms">
  <div class="container">
    <div class="platform_section">
      <h3>OFFICIAL LINKS</h3>
      <div class="platformline1">
        <a href="https://www.youtube.com/@2NE1" target="_blank" rel="noopener" class="platform_link">
          <i class="fa-brands fa-youtube"></i><span>YouTube</span>
        </a>
        <a href="https://www.instagram.com/2ne1official/" target="_blank" rel="noopener" class="platform_link">
          <i class="fa-brands fa-instagram"></i><span>Instagram</span>
        </a>
        <a href="https://twitter.com/2NE1" target="_blank" rel="noopener" class="platform_link">
          <i class="fa-brands fa-x-twitter"></i><span>Twitter / X</span>
        </a>
        <a href="https://open.spotify.com/artist/2NE1" target="_blank" rel="noopener" class="platform_link">
          <i class="fa-brands fa-spotify"></i><span>Spotify</span>
        </a>
      </div>
    </div>
  </div>
</section>

<section class="contacts_feedback">
  <div class="container">
    <div class="feedback_header">
      <h3>SEND A MESSAGE</h3>
      <p>Leave us a note! This form is for fan feedback only.</p>
    </div>

    <div class="feedback_content">

      <?php if ($sent): ?>
        <div style="background:rgba(255,105,180,0.1);border:2px solid var(--clr-hot-pink);border-radius:1rem;padding:2.5rem;text-align:center;color:var(--clr-hot-pink);font-family:var(--font-heading);font-size:1.6rem;letter-spacing:0.05em;">
          <i class="fa-solid fa-circle-check" style="margin-right:1rem;"></i> Message sent! Thanks for reaching out, Blackjack.
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div style="background:rgba(244,67,54,0.1);border:2px solid #f44336;border-radius:1rem;padding:2.5rem;">
          <ul style="list-style:none;padding:0;margin:0;">
            <?php foreach ($errors as $err): ?>
              <li style="font-size:1.4rem;color:#f44336;margin-bottom:0.8rem;">
                <i class="fa-solid fa-triangle-exclamation" style="margin-right:0.8rem;"></i>
                <?php echo htmlspecialchars($err); ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if (!$sent): ?>
      <form method="POST" action="" style="display:flex;flex-direction:column;gap:2rem;">
        <div>
          <label style="display:block;font-family:var(--font-heading);font-size:1.3rem;color:var(--clr-hot-pink);letter-spacing:0.1em;margin-bottom:1rem;">YOUR NAME</label>
          <input type="text" name="name" placeholder="Blackjack"
                 value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                 style="width:100%;padding:1.5rem;background:#111;border:1px solid rgba(255,105,180,0.3);border-radius:0.5rem;color:whitesmoke;font-family:var(--font-body);font-size:1.5rem;outline:none;transition:border-color 0.3s ease;"
                 onfocus="this.style.borderColor='var(--clr-hot-pink)'"
                 onblur="this.style.borderColor='rgba(255,105,180,0.3)'">
        </div>
        <div>
          <label style="display:block;font-family:var(--font-heading);font-size:1.3rem;color:var(--clr-hot-pink);letter-spacing:0.1em;margin-bottom:1rem;">YOUR EMAIL</label>
          <input type="email" name="email" placeholder="you@example.com"
                 value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                 style="width:100%;padding:1.5rem;background:#111;border:1px solid rgba(255,105,180,0.3);border-radius:0.5rem;color:whitesmoke;font-family:var(--font-body);font-size:1.5rem;outline:none;transition:border-color 0.3s ease;"
                 onfocus="this.style.borderColor='var(--clr-hot-pink)'"
                 onblur="this.style.borderColor='rgba(255,105,180,0.3)'">
        </div>
        <div>
          <label style="display:block;font-family:var(--font-heading);font-size:1.3rem;color:var(--clr-hot-pink);letter-spacing:0.1em;margin-bottom:1rem;">MESSAGE</label>
          <textarea name="message" placeholder="We miss 2NE1 so much..." rows="6"
                    style="width:100%;padding:1.5rem;background:#111;border:1px solid rgba(255,105,180,0.3);border-radius:0.5rem;color:whitesmoke;font-family:var(--font-body);font-size:1.5rem;outline:none;resize:vertical;transition:border-color 0.3s ease;"
                    onfocus="this.style.borderColor='var(--clr-hot-pink)'"
                    onblur="this.style.borderColor='rgba(255,105,180,0.3)'"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
        </div>
        <div>
          <button type="submit" class="feedback_button">
            <i class="fa-solid fa-paper-plane"></i> SEND MESSAGE
          </button>
        </div>
      </form>
      <?php endif; ?>

    </div>
  </div>
</section>

<div style="padding:8rem 2rem;background:black;">
  <div style="max-width:70rem;margin:0 auto;background:linear-gradient(135deg,#1a1a1a,#0d0d0d);border:1px solid rgba(255,105,180,0.2);border-radius:1rem;padding:4rem;">
    <div style="font-family:var(--font-heading);font-size:1.1rem;color:var(--clr-hot-pink);letter-spacing:0.2em;text-transform:uppercase;margin-bottom:1.5rem;">About This Site</div>
    <p style="font-size:1.5rem;color:var(--clr-grey);line-height:2;">
      Built with love by a Blackjack. 2NE1 <strong style="color:var(--clr-hot-pink);font-family:var(--font-heading);">(투애니원)</strong> was a South Korean girl group formed by YG Entertainment in 2009. The group consisted of CL, Sandara Park, Park Bom, and Minzy. This site is a tribute to their incredible legacy in K-pop.
    </p>
  </div>
</div>

<?php include("../includes/footer.php"); ?>