<?php
// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';
// Include Sanity client
require_once __DIR__ . '/../config/sanity.php';

// Get project slug from URL and sanitize it.
$projectSlug = isset($_GET['slug']) ? filter_var($_GET['slug'], FILTER_SANITIZE_STRING) : null;
$project = null;

if ($projectSlug) {
    // Fetch the specific project from Sanity using the slug
    // The query uses $slug to filter the results
    $projectQuery = '*[_type == "project" && slug.current == $slug][0]';
    // Sanity's PHP client doesn't support query params directly in this simple setup,
    // so we'll inject the variable into the string. In a real app, use a more robust client
    // or ensure the variable is extremely well-sanitized.
    $projectQuery = str_replace('$slug', '"' . $projectSlug . '"', $projectQuery);
    $project = fetchFromSanity($projectQuery);
}

// Page-specific variables (dynamically set from fetched data)
$pageTitle = $project ? $project['title'] : 'Project Not Found';
$metaDescription = $project ? $project['summary'] : 'The requested project could not be found.';


// Include header and navigation
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<!-- Main page content starts here -->
<div class="container">

    <?php if ($project): ?>
        <h1>Project: <?php echo htmlspecialchars($project['title']); ?></h1>
        <p>The detailed case study for the project will go here.</p>

        <hr style="margin: 2rem 0;">

        <h2>Project Data (from Sanity)</h2>
        <pre><?php var_dump($project); ?></pre>
    <?php else: ?>
        <h1>Project Not Found</h1>
        <p>Sorry, the project you are looking for does not exist. <a href="work.php">Go back to all projects</a>.</p>
    <?php endif; ?>

</div>
<!-- Main page content ends here -->

<?php
// Include footer
require_once __DIR__ . '/../includes/footer.php';
?>
