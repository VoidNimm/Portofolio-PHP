<?php
// Define a base URL to make asset paths easier
// This assumes the site is running at the root of the domain.
// Adjust if running in a subdirectory.
define('BASE_URL', '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Page Title -->
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | My Portfolio' : 'My Portfolio'; ?></title>

    <!-- SEO Meta Tags (placeholders, to be made dynamic later) -->
    <meta name="description" content="<?php echo isset($metaDescription) ? htmlspecialchars($metaDescription) : 'A personal portfolio website.'; ?>">

    <!-- OpenGraph Meta Tags (placeholders) -->
    <meta property="og:title" content="<?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'My Portfolio'; ?>">
    <meta property="og:description" content="<?php echo isset($metaDescription) ? htmlspecialchars($metaDescription) : 'A personal portfolio website.'; ?>">
    <meta property="og:image" content="<?php echo BASE_URL; ?>assets/images/og-image.jpg">
    <meta property="og:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:type" content="website">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200..800&display=swap" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">

    <!-- Favicon (placeholder) -->
    <link rel="icon" href="<?php echo BASE_URL; ?>assets/images/favicon.ico" sizes="any">
    <link rel="icon" href="<?php echo BASE_URL; ?>assets/images/favicon.svg" type="image/svg+xml">

</head>
<body>

    <!-- Skip to content link for accessibility -->
    <a href="#main-content" class="skip-to-content">Skip to main content</a>
