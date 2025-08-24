<?php
// Page-specific variables
$pageTitle = 'My Work';
$metaDescription = 'A selection of my recent projects. Explore case studies to see my process and results.';

// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';
// Include Sanity client
require_once __DIR__ . '/../config/sanity.php';

// Fetch all projects from Sanity
// We only select the fields needed for the grid view for efficiency
$projectsQuery = '*[_type == "project"]{title, "slug": slug.current, summary, heroImage, stack} | order(_createdAt desc)';
$projects = fetchFromSanity($projectsQuery);

// Include header and navigation
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<!-- Main page content starts here -->
<div class="container">
    <h1>Work Page</h1>
    <p>The grid of all projects will go here.</p>

    <hr style="margin: 2rem 0;">

    <h2>Projects (Data from Sanity)</h2>
    <pre><?php var_dump($projects); ?></pre>
</div>
<!-- Main page content ends here -->

<?php
// Include footer
require_once __DIR__ . '/../includes/footer.php';
?>
