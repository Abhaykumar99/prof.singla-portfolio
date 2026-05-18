<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Prof. M.L. Singla</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            800: '#0C1926',
                            900: '#060D13',
                        },
                        gold: {
                            500: '#C8A45D',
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
                    }
                }
            }
        }
    </script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Admin Styles -->
    <style>
        body { background-color: #060D13; color: #ffffff; }
        .sidebar { min-height: calc(100vh - 64px); }
        .admin-content { min-height: calc(100vh - 64px); }
    </style>
</head>
<body class="font-sans antialiased overflow-x-hidden">

<!-- Top Navbar -->
<nav class="bg-navy-800 border-b border-white/10 h-16 flex items-center px-6 sticky top-0 z-50">
    <div class="flex-1 flex items-center">
        <a class="font-serif text-xl font-bold tracking-wider" href="dashboard.php">
            Prof. M.L. <span class="text-gold-500">Singla</span> <span class="text-xs uppercase tracking-widest text-muted ml-2 border-l border-white/20 pl-2">Admin</span>
        </a>
    </div>
    <div class="flex items-center space-x-4">
        <a href="../index.php" target="_blank" class="text-sm text-muted hover:text-gold-500 transition-colors"><i class="fas fa-external-link-alt mr-1"></i> View Site</a>
        <div class="h-6 w-px bg-white/20"></div>
        <a href="logout.php" class="text-sm text-red-400 hover:text-red-300 transition-colors"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
    </div>
</nav>

<div class="flex w-full">
