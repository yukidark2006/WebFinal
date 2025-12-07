<?php
/*
Template Name: Contact
*/
include('db_connect.php');


// Show if connection works
if ($conn) {
  echo "<p style='color:yellow; text-align:center;'> Connected to database successfully.</p>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  echo "<pre style='color:white; text-align:center;'>POST DATA:\n";
  print_r($_POST);
  echo "</pre>";
}


if (isset($_POST['send_message'])) {
  echo "<p style='color:yellow; text-align:center;'> Form detected. Processing...</p>";

  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $message = mysqli_real_escape_string($conn, $_POST['message']);

  $query = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";

  if (mysqli_query($conn, $query)) {
    echo "<p align='center' style='color:lightgreen;'> Message sent successfully!</p>";
  } else {
    echo "<p align='center' style='color:red;'> Error: " . mysqli_error($conn) . "</p>";
  }
  
}
?>

<?php get_header(); ?>

<main align="center">

<?php if ( isset($_GET['sent']) && $_GET['sent'] == 1 ) :
?> <script>alert (" Message sent successfully!! "); </script>
<?php endif; ?>


<?php get_header(); ?>

<main class="contact-main">
  <div class="contact-container">
    <h2>Contact Me</h2>
    <p>Feel free to reach out with questions, suggestions, or collaborations!</p>

    <?php if ( isset($_GET['sent']) && $_GET['sent'] == 1 ): ?>
      <p class="contact-success"> Message sent successfully!</p>
    <?php endif; ?>

    <form class="contact-form" method="POST" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
      <input type="hidden" name="action" value="send_contact_message">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" placeholder="Your Message" required rows="5"></textarea>
      <button type="submit">Send</button>
    </form>
  </div>
</main>

<?php get_footer(); ?>

