<?php
/*
Template Name: Games Page
*/
?>
<?php get_header(); ?>

<main class="games-main">
  <h2 class="page-title">My Games</h2>
  <p class="page-subtitle">Explore the games I've created and what inspired them!</p>
  <a class= "download">
 
  <section class="games-container">
    <div class="game">
      <img src="http://localhost/wordpress/wp-content/uploads/2025/12/games.png" alt="Echoes of the Forest Screenshot" style="pointer-events: none; cursor: default;">
      <h3>Echoes of the Forest</h3>
      <p>
        This game is about a player who wakes up in the forest, lost and alone with only two weapons to start with.
        As you traverse the depths of the forest, you encounter terrifying monsters and discover powerful new weapons along the way.
        Can you survive and find your way out of the woods?
      </p>

      <a href="<?php echo home_url ('/download'); ?>"> Download Now</a> 
    </div>
  </section>
</main>


<?php get_footer(); ?>

