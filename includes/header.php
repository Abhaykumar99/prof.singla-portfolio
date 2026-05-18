<?php
// Base URL for linking assets
$base_url = '/drmlsingla_redesign'; 

// Fetch site title
$stmtHeader = $pdo->query("SELECT setting_value FROM site_settings WHERE setting_key = 'site_title'");
$headerSiteTitle = $stmtHeader->fetchColumn();
if (!$headerSiteTitle) {
    $headerSiteTitle = 'Prof. M.L. Singla - Professional Consulting & Academic Excellence';
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($headerSiteTitle) ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            50:  '#EEF2F8',
                            100: '#CDD9EF',
                            200: '#9BB3DF',
                            300: '#698DCF',
                            400: '#3767BF',
                            500: '#1E3A5F',
                            600: '#182F4C',
                            700: '#122439',
                            800: '#0C1926',
                            900: '#060D13',
                        },
                        gold: {
                            400: '#D7A72F',
                            500: '#C8A45D',
                            600: '#A0834A',
                        },
                        background: '#060D13',
                        surface: '#0C1926',
                        card: '#122439',
                        foreground: '#ffffff',
                        muted: '#9BB3DF'
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans:  ['Inter', 'sans-serif'],
                        accent: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body class="bg-background text-foreground font-sans antialiased overflow-x-hidden selection:bg-gold-500 selection:text-white">

<!-- Navbar -->
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 py-4 bg-navy-900/90 backdrop-blur-md border-b border-white/5" id="mainNavbar">
    <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
        <a class="font-serif text-xl font-bold tracking-wider" href="<?= $base_url ?>/index.php">
            Prof. M.L. <span class="text-gold-500">Singla</span>
        </a>
        <button class="lg:hidden text-white focus:outline-none" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
            <i class="fas fa-bars text-2xl"></i>
        </button>
        <div class="hidden lg:flex items-center space-x-6 xl:space-x-8">
            <a class="text-xs xl:text-sm uppercase tracking-widest hover:text-gold-500 transition-colors" href="<?= $base_url ?>/about.php">Profile</a>
            <a class="text-xs xl:text-sm uppercase tracking-widest hover:text-gold-500 transition-colors" href="<?= $base_url ?>/research.php">Research & Publications</a>
            <a class="text-xs xl:text-sm uppercase tracking-widest hover:text-gold-500 transition-colors" href="<?= $base_url ?>/exposure.php">Admin & Industry Exposure</a>
            <a class="text-xs xl:text-sm uppercase tracking-widest hover:text-gold-500 transition-colors" href="<?= $base_url ?>/services.php">Professional Offerings</a>
            <a class="text-xs xl:text-sm uppercase tracking-widest hover:text-gold-500 transition-colors" href="<?= $base_url ?>/gallery.php">Photo Gallery</a>
            <a class="text-xs xl:text-sm uppercase tracking-widest hover:text-gold-500 transition-colors" href="<?= $base_url ?>/contact.php">Contact Me</a>
        </div>
    </div>
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden lg:hidden bg-navy-800 border-t border-white/5 absolute w-full left-0 top-full flex flex-col items-center py-4 space-y-4">
        <a class="text-sm uppercase tracking-widest hover:text-gold-500" href="<?= $base_url ?>/index.php">Home</a>
        <a class="text-sm uppercase tracking-widest hover:text-gold-500" href="<?= $base_url ?>/about.php">Profile</a>
        <a class="text-sm uppercase tracking-widest hover:text-gold-500" href="<?= $base_url ?>/research.php">Research & Publications</a>
        <a class="text-sm uppercase tracking-widest hover:text-gold-500" href="<?= $base_url ?>/exposure.php">Admin & Industry Exposure</a>
        <a class="text-sm uppercase tracking-widest hover:text-gold-500" href="<?= $base_url ?>/services.php">Professional Offerings</a>
        <a class="text-sm uppercase tracking-widest hover:text-gold-500" href="<?= $base_url ?>/gallery.php">Photo Gallery</a>
        <a class="text-sm uppercase tracking-widest hover:text-gold-500" href="<?= $base_url ?>/contact.php">Contact Me</a>
    </div>
</nav>
