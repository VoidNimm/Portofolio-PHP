<?php
// Page-specific variables
$pageTitle = 'Contact Me';
$metaDescription = 'Get in touch with me for project inquiries or collaborations.';

// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';
// Include mail configuration
require_once __DIR__ . '/../config/mail.php';
// Include DB configuration
require_once __DIR__ . '/../config/db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$errors = [];
$successMessage = '';
$formData = [
    'name' => '',
    'email' => '',
    'message' => ''
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve form data
    $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING));
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING));
    $honeypot = trim($_POST['website_url']); // Honeypot field

    $formData = compact('name', 'email', 'message');

    // Honeypot check
    if (!empty($honeypot)) {
        // It's a bot, pretend success but do nothing.
        $successMessage = "Thank you for your message. I'll be in touch shortly!";
    } else {
        // Server-side validation
        if (empty($name)) {
            $errors[] = 'Name is required.';
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email is required.';
        }
        if (empty($message)) {
            $errors[] = 'Message cannot be empty.';
        }

        if (empty($errors)) {
            // All good, proceed to save to DB and send email
            try {
                // 1. Save to database
                $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $message);
                $stmt->execute();
                $stmt->close();
                $conn->close();

                // 2. Send email with PHPMailer
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = SMTP_HOST;
                $mail->SMTPAuth = true;
                $mail->Username = SMTP_USERNAME;
                $mail->Password = SMTP_PASSWORD;
                $mail->SMTPSecure = SMTP_SECURE;
                $mail->Port = SMTP_PORT;

                $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
                $mail->addAddress(MAIL_TO_ADDRESS);
                $mail->addReplyTo($email, $name);

                $mail->isHTML(true);
                $mail->Subject = 'New Contact Form Submission from ' . htmlspecialchars($name);
                $mail->Body    = "You have received a new message from your portfolio contact form.<br><br>" .
                                 "<b>Name:</b> " . htmlspecialchars($name) . "<br>" .
                                 "<b>Email:</b> " . htmlspecialchars($email) . "<br>" .
                                 "<b>Message:</b><br>" . nl2br(htmlspecialchars($message));
                $mail->AltBody = "Name: " . htmlspecialchars($name) . "\n" .
                                 "Email: " . htmlspecialchars($email) . "\n" .
                                 "Message: " . htmlspecialchars($message);

                $mail->send();
                $successMessage = "Thank you for your message! I'll be in touch shortly.";
                // Clear form data on success
                $formData = array_fill_keys(array_keys($formData), '');

            } catch (Exception $e) {
                $errors[] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                // In production, you would log this error instead of showing it to the user.
                // error_log("Mailer Error: " . $e->getMessage());
            } catch (mysqli_sql_exception $e) {
                $errors[] = "There was an error saving your message. Please try again later.";
                // error_log("Database Error: " . $e->getMessage());
            }
        }
    }
}

// Include header and navigation
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<!-- Main page content starts here -->
<div class="container">
    <h1>Contact Page</h1>
    <p>Have a project in mind or just want to say hello? Drop me a line.</p>

    <!-- Display Messages -->
    <?php if (!empty($errors)): ?>
        <div class="form-errors">
            <strong>Please correct the following errors:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($successMessage): ?>
        <div class="form-success">
            <?php echo $successMessage; ?>
        </div>
    <?php endif; ?>

    <!-- Contact Form -->
    <form action="contact.php" method="POST" id="contact-form" novalidate>
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($formData['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($formData['email']); ?>" required>
        </div>
        <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required><?php echo htmlspecialchars($formData['message']); ?></textarea>
        </div>
        <!-- Honeypot: hidden field for bots -->
        <div class="form-group" style="position: absolute; left: -5000px;" aria-hidden="true">
            <label for="website_url">Website</label>
            <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
        </div>
        <div class="form-group">
            <button type="submit">Send Message</button>
        </div>
    </form>
</div>
<!-- Main page content ends here -->

<?php
// Include footer
require_once __DIR__ . '/../includes/footer.php';
?>
