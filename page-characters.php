<?php
/*
Template Name: Characters
*/
?>
<?php get_header(); ?>

<main align="center">
  <h2>Characters</h2>
  <p>Meet the heroes and villains of my games!</p>

  <div class="char-grid">
    <div class="char-card">
      <img src="<?php echo get_template_directory_uri(); ?>/images/char1.png" alt="Character 1">
      <h3>Raven</h3>
      <p>Special Move: Shadow Strike</p>
    </div>
    <div class="char-card">
      <img src="<?php echo get_template_directory_uri(); ?>/images/char2.png" alt="Character 2">
      <h3>Blaze</h3>
      <p>Special Move: Flame Burst</p>
    </div>
  </div>
</main>

<?php get_footer(); ?>
