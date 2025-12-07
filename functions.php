<?php
// === CONTACT FORM HANDLER ===
add_action('admin_post_nopriv_send_contact_message', 'handle_contact_form');
add_action('admin_post_send_contact_message', 'handle_contact_form');

function handle_contact_form() {
    include get_template_directory() . '/db_connect.php';

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert into database
    $query = "INSERT INTO contact_messages (name, email, message)
              VALUES ('$name', '$email', '$message')";
    mysqli_query($conn, $query);

    // Send email
    require_once ABSPATH . WPINC . '/PHPMailer/PHPMailer.php';
    require_once ABSPATH . WPINC . '/PHPMailer/SMTP.php';
    require_once ABSPATH . WPINC . '/PHPMailer/Exception.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer();
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'AkinaJoseph79@gmail.com';
    $mail->Password   = 'ezisgjcacyaotfol';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('AkinaJoseph79@gmail.com', 'Portfolio Website');
    $mail->addAddress('AkinaJoseph79@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = "New Contact Message";
    $mail->Body = "
        <h3>New Contact Message:</h3>
        <b>Name:</b> $name <br>
        <b>Email:</b> $email <br>
        <b>Message:</b><br>$message
    ";

    $mail->send();

    wp_redirect(home_url('/contact/?sent=1'));
    exit;
}

// === FEEDBACK FORM HANDLER ===
add_action('admin_post_nopriv_send_feedback', 'handle_feedback_form');
add_action('admin_post_send_feedback', 'handle_feedback_form');

function handle_feedback_form() {
    include get_template_directory() . '/db_connect.php';

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    // Insert into database
    $query = "INSERT INTO feedback (name, email, feedback)
              VALUES ('$name', '$email', '$feedback')";
    mysqli_query($conn, $query);

    // Send email
    require_once ABSPATH . WPINC . '/PHPMailer/PHPMailer.php';
    require_once ABSPATH . WPINC . '/PHPMailer/SMTP.php';
    require_once ABSPATH . WPINC . '/PHPMailer/Exception.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer();
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'AkinaJoseph79@gmail.com';
    $mail->Password   = 'ezisgjcacyaotfol';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('AkinaJoseph79@gmail.com', 'Website Feedback');
    $mail->addAddress('AkinaJoseph79@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = "New Feedback Received";
    $mail->Body = "
        <h3>New feedback submitted</h3>
        <b>Name:</b> $name<br>
        <b>Email:</b> $email<br>
        <b>Feedback:</b><br>$feedback
    ";

    $mail->send();

    wp_redirect(home_url('/feedback/?sent=1'));
    exit;
}

// === DISABLED SITE PROTECTION (CAUSING REDIRECT LOOP) ===
// If you want to re-enable login protection later, uncomment below
// and create proper login/signup pages first

/*
// Initialize session
function init_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}
add_action('init', 'init_session');

// Protect all pages except login and sign-up
function protect_site() {
    $public_pages = ['login', 'sign-up'];
    if (is_page($public_pages)) return;

    if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
        if (!is_page('login')) {
            wp_redirect(home_url('/login/'), 302);
            exit;
        }
    }
}
add_action('template_redirect', 'protect_site', 1);

// Handle logout
function process_logout() {
    if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
        $_SESSION = array();
        session_destroy();
        wp_redirect(home_url('/login/'));
        exit;
    }
}
add_action('template_redirect', 'process_logout', 0);
*/
?>




