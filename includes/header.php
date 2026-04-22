<?php
/**
 * Header Template Include
 * Dynamic header with navigation for all pages
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Malcolm Lismore Photography - Professional photography services specializing in landscapes, wildlife, weddings, and events in Scotland">
    <meta name="keywords" content="photography, Scottish landscapes, wildlife photography, wedding photography, professional photographer">
    <meta name="author" content="Malcolm Lismore">
    
    <title><?php echo isset($page_title) ? $page_title . ' - Malcolm Lismore Photography' : 'Malcolm Lismore Photography'; ?></title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <a href="index.php" class="logo-text">
                    <i class="fas fa-camera"></i> Malcolm Lismore
                </a>
            </div>
            
            <nav class="nav-menu">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="about.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'about.php' ? 'active' : ''; ?>">
                            About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="gallery.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'gallery.php' ? 'active' : ''; ?>">
                            Gallery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="pricing.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'pricing.php' ? 'active' : ''; ?>">
                            Pricing
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="contact.php" class="nav-link contact-btn <?php echo basename($_SERVER['PHP_SELF']) === 'contact.php' ? 'active' : ''; ?>">
                            Contact
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>
