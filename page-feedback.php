<?php
/*
Template Name: Feedback
*/
?>

<?php get_header(); ?>

<main class="feedback-main">
  <div class="feedback-container">
    <h2>Share Your Feedback</h2>
    <p>I'd love to hear your thoughts, ideas, or suggestions! Your feedback helps make my games become even better.</p>

    <?php if ( isset($_GET['sent']) && $_GET['sent'] == 1 ): ?>
      <p class="feedback-success">✓ Feedback sent successfully!</p>
    <?php endif; ?>

    <form class="feedback-form" method="POST" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
      <input type="hidden" name="action" value="send_feedback">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="feedback" placeholder="Your Feedback" required rows="5"></textarea>
      <button type="submit">Send Feedback</button>
    </form>
  </div>
</main>

<?php get_footer(); ?>