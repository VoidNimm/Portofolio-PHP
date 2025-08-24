<?php
// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';
// Include Sanity client
require_once __DIR__ . '/../config/sanity.php';

// Fetch the 'about' singleton document from Sanity
$aboutQuery = '*[_type == "about"][0]';
$about = fetchFromSanity($aboutQuery);

// Page-specific variables
$pageTitle = 'About Me';
$metaDescription = 'Learn more about my skills, experience, and background.';

// Include header and navigation
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<!-- Main page content starts here -->
<div class="container">
    <h1>About Page</h1>
    <p>Photo, bio, skill badges, and CV download link will go here.</p>

    <hr style="margin: 2rem 0;">

    <h2>About Page Data (from Sanity)</h2>
    <pre><?php var_dump($about); ?></pre>
</div>
<!-- Main page content ends here -->

<?php
// Include footer
require_once __DIR__ . '/../includes/footer.php';
?>
