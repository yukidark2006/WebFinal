<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php bloginfo('name'); ?></title>
  <link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>">
</head>
<body <?php body_class(); ?>>
<header>
  <!-- Hamburger Menu Icon -->
  <div class="hamburger" id="hamburger">
    <span></span>
    <span></span>
    <span></span>
  </div>

  <h1><?php bloginfo('name'); ?></h1>

  <!-- Main Navigation -->
  <nav id="topmenu">
    <a href="<?php echo home_url(); ?>">Home</a>
    <a href="<?php echo home_url('/about-me'); ?>">About Me</a>
    <a href="<?php echo home_url('/my-games'); ?>">My Games</a>
    <a href="<?php echo home_url('/characters'); ?>">Characters</a>
    <a href="<?php echo home_url('/about-games'); ?>">About Games</a>
    <a href="<?php echo home_url('/whats-new'); ?>">What's New</a>
    <a href="<?php echo home_url('/feedback'); ?>">Feedback</a>
    <a href="<?php echo home_url('/contact'); ?>">Contact</a>
  </nav>
</header>

<script>
// Hamburger menu toggle
const hamburger = document.getElementById('hamburger');
const menu = document.getElementById('topmenu');

hamburger.addEventListener('click', function() {
  hamburger.classList.toggle('active');
  menu.classList.toggle('active');
});

// Close menu when clicking a link
menu.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', function() {
    hamburger.classList.remove('active');
    menu.classList.remove('active');
  });
});

// Close menu when clicking outside
document.addEventListener('click', function(event) {
  if (!hamburger.contains(event.target) && !menu.contains(event.target)) {
    hamburger.classList.remove('active');
    menu.classList.remove('active');
  }
});
</script>