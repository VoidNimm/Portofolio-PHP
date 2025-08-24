<?php
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$navLinks = [
    'index.php' => 'Home',
    'work.php' => 'Work',
    'about.php' => 'About',
    'contact.php' => 'Contact'
];
?>
<header class="site-header">
    <div class="container">
        <div class="header-inner">
            <div class="brand">
                <a href="<?php echo BASE_URL; ?>">MyName</a> <!-- Placeholder -->
            </div>
            <nav class="main-nav">
                <ul>
                    <?php foreach ($navLinks as $url => $label): ?>
                        <li>
                            <a href="<?php echo BASE_URL . $url; ?>" class="<?php echo ($currentPage == $url) ? 'active' : ''; ?>">
                                <?php echo $label; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="social-links-header">
                <!-- Social links will be populated from CMS later -->
            </div>
        </div>
    </div>
</header>

<main id="main-content">
