<?php
// Page-specific variables
$pageTitle = 'Home';
$metaDescription = 'Welcome to my personal portfolio. I am a [Your Role] specializing in creating beautiful and functional websites and applications.';

// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';
// Include Sanity client
require_once __DIR__ . '/../config/sanity.php';

// Fetch data for the page from Sanity
$awardsQuery = '*[_type == "award"] | order(year desc)';
$awards = fetchFromSanity($awardsQuery);

$benefitsQuery = '*[_type == "benefit"] | order(sortOrder asc)';
$benefits = fetchFromSanity($benefitsQuery);


// Include header and navigation
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<!-- Main page content starts here -->
<div class="container">
    <h1>Home Page</h1>
    <p>Hero section, benefits, awards, etc. will go here.</p>

    <hr style="margin: 2rem 0;">

    <h2>Awards (Data from Sanity)</h2>
    <pre><?php var_dump($awards); ?></pre>

    <hr style="margin: 2rem 0;">

    <h2>Benefits (Data from Sanity)</h2>
    <pre><?php var_dump($benefits); ?></pre>

</div>
<!-- Main page content ends here -->

<?php
// Include footer
require_once __DIR__ . '/../includes/footer.php';
?>
