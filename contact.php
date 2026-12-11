<?php
include "config/db.php";

$settings = array();
$settingsRes = mysqli_query($conn, "SELECT setting_name, setting_value FROM site_settings");
if ($settingsRes) {
    while ($settingsRow = mysqli_fetch_array($settingsRes)) {
        $settings[$settingsRow['setting_name']] = $settingsRow['setting_value'];
    }
}

$contactEmail = "admin@sound.com";
if (isset($settings['contact_email']) && $settings['contact_email'] != "") {
    $contactEmail = $settings['contact_email'];
}
$contactSubtitle = "Questions, artist submissions, or feedback? Send us a note below.";
if (isset($settings['contact_subtitle']) && $settings['contact_subtitle'] != "") {
    $contactSubtitle = $settings['contact_subtitle'];
}
$supportHours = "Monday - Saturday, 9:00 AM - 6:00 PM";
if (isset($settings['support_hours']) && $settings['support_hours'] != "") {
    $supportHours = $settings['support_hours'];
}

include "includes/header.php";

$message = "";
$messageType = "info";
$name = "";
$email = "";
$subject = "";
$messageText = "";

if (isset($_SESSION['fName'], $_SESSION['lName']) && !isset($_POST['submit'])) {
    $name = $_SESSION['fName'] . ' ' . $_SESSION['lName'];
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];
    }
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $messageText = $_POST['message'];

    if ($name == '' || $email == '' || !strpos($email, '@') || $subject == '' || $messageText == '') {
        $message = "Please fill in all fields with a valid email address.";
        $messageType = "danger";
    } else {
        $safeName = mysqli_real_escape_string($conn, $name);
        $safeEmail = mysqli_real_escape_string($conn, $email);
        $safeSubject = mysqli_real_escape_string($conn, $subject);
        $safeMessage = mysqli_real_escape_string($conn, $messageText);

        $insertQuery = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$safeName', '$safeEmail', '$safeSubject', '$safeMessage')";
        $res = mysqli_query($conn, $insertQuery);

        if ($res) {
            $message = "Thanks! Your message has been sent.";
            $messageType = "success";
            $name = "";
            $email = "";
            $subject = "";
            $messageText = "";
        } else {
            $message = "Could not send your message. Please try again.";
            $messageType = "danger";
        }
    }
}
?>

<div class="hero-banner py-4 px-4">
    <h1 class="mb-2">Contact Us</h1>
    <p class="mb-0"><?php echo $contactSubtitle; ?></p>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card p-4 h-100">
            <h4 class="mb-3">Reach Us</h4>
            <p class="text-muted small">
                You can email us directly or use the form here. Messages go straight to our admin inbox.
            </p>

            <div class="mb-3">
                <div class="text-muted small">Email</div>
                <a href="mailto:<?php echo $contactEmail; ?>" class="link-accent fw-semibold"><?php echo $contactEmail; ?></a>
            </div>

            <div class="mb-4">
                <div class="text-muted small">Support Hours</div>
                <div><?php echo $supportHours; ?></div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-auto">
                <a href="music.php" class="btn btn-sm btn-outline-light">Music</a>
                <a href="videos.php" class="btn btn-sm btn-outline-light">Videos</a>
                <a href="search.php" class="btn btn-sm btn-outline-accent">Search</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-4">
            <h4 class="mb-3">Send a Message</h4>

            <?php if ($message != '') { ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php } ?>

            <form method="POST" action="contact.php">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="contactName" class="form-label">Name *</label>
                        <input type="text" id="contactName" name="name" class="form-control"
                               maxlength="100" required placeholder="Your name" value="<?php echo $name; ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="contactEmail" class="form-label">Email *</label>
                        <input type="email" id="contactEmail" name="email" class="form-control"
                               maxlength="150" required placeholder="you@example.com" value="<?php echo $email; ?>">
                    </div>

                    <div class="col-12">
                        <label for="contactSubject" class="form-label">Subject *</label>
                        <input type="text" id="contactSubject" name="subject" class="form-control"
                               maxlength="200" required placeholder="What is this regarding?" value="<?php echo $subject; ?>">
                    </div>

                    <div class="col-12">
                        <label for="contactMessage" class="form-label">Message *</label>
                        <textarea id="contactMessage" name="message" class="form-control"
                                  rows="5" required placeholder="Write your message..."><?php echo $messageText; ?></textarea>
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2 mt-2">
                        <button type="submit" name="submit" class="btn btn-primary px-4">Send Message</button>
                        <a href="index.php" class="btn btn-outline-light px-4">Back to Home</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
