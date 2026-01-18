<!DOCTYPE html>
<html lang="en" class="<?php echo $theme === 'dark' ? 'dark' : ''; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN - IslandLink Sales Distribution Network</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        celadon: {
                            50: '#eef6ef', 100: '#deeddf', 200: '#bddbc0', 300: '#9cc9a0',
                            400: '#7ab881', 500: '#59a661', 600: '#47854e', 700: '#36633a',
                            800: '#244227', 900: '#122113', 950: '#0c170e',
                        },
                        'muted-teal': {
                            50: '#eff5f0', 100: '#e0ebe2', 200: '#c0d8c4', 300: '#a1c4a7',
                            400: '#82b089', 500: '#629d6c', 600: '#4f7d56', 700: '#3b5e41',
                            800: '#273f2b', 900: '#141f16', 950: '#0e160f',
                        },
                        'hunter-green': {
                            50: '#f0f5f0', 100: '#e1eae2', 200: '#c3d5c4', 300: '#a5c0a7',
                            400: '#87ab89', 500: '#69966c', 600: '#547856', 700: '#3f5a41',
                            800: '#2a3c2b', 900: '#151e16', 950: '#0f150f',
                        },
                        'carbon-black': {
                            50: '#eff6f0', 100: '#dfece1', 200: '#bfd9c3', 300: '#9fc6a5',
                            400: '#7eb487', 500: '#5ea169', 600: '#4b8154', 700: '#39603f',
                            800: '#26402a', 900: '#132015', 950: '#0d160f',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { margin: 0; padding: 0; overflow-x: hidden; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
    </style>
</head>
<body class="bg-slate-50 dark:bg-carbon-black-950 text-slate-900 transition-colors duration-200">
    <div class="min-h-screen flex">
        <?php include 'components/sidebar.php'; ?>

        <div class="flex-1 flex flex-col min-w-0">
            <?php include 'components/navbar.php'; ?>

            <main class="flex-1 overflow-y-auto p-4 md:p-8 pt-20 md:pt-24">
                <?php 
                    $page_parts = explode(':', $page);
                    $page_name = $page_parts[0];
                    if (isset($page_parts[1])) {
                        $_GET['tab'] = $page_parts[1]; // Overwrite tab if provided via ID
                    }
                    
                    $page_path = "pages/{$page_name}.php";
                    if (file_exists($page_path)) {
                        include $page_path;
                    } else {
                        echo '<div class="p-8 text-center text-rose-500 font-bold">Error: Page "' . htmlspecialchars($page) . '" not found.</div>';
                    }
                ?>
            </main>
        </div>
    </div>

    <!-- Cart Drawer (Global) -->
    <?php include 'components/cart_drawer.php'; ?>

    <!-- Confirmation Modal -->
    <div id="confirm-modal" class="fixed inset-0 z-[60] flex items-center justify-center hidden p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeConfirmModal()"></div>
        <div class="bg-white dark:bg-hunter-green-950 w-full max-w-md rounded-[40px] p-8 shadow-2xl relative z-70 border border-slate-100 dark:border-hunter-green-800 scale-90 opacity-0 transition-all duration-300 transform" id="confirm-modal-box">
            <div class="text-center">
                <div class="w-20 h-20 bg-celadon-100 dark:bg-celadon-900/30 text-celadon-600 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="check-circle" class="w-10 h-10"></i>
                </div>
                <h3 class="text-2xl font-black mb-2 dark:text-white">Order Confirmed!</h3>
                <p class="text-slate-500 dark:text-celadon-400 mb-8" id="confirm-msg">Your order #ISDN-<?php echo rand(1000, 9999); ?> has been successfully placed.</p>
                
                <div class="bg-slate-50 dark:bg-white/5 p-6 rounded-3xl mb-8 text-left border border-slate-100 dark:border-hunter-green-800">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xs font-black uppercase text-slate-400">Estimated Delivery</span>
                        <span class="text-sm font-bold text-celadon-600 dark:text-celadon-400" id="confirm-eta">24 - 48 Hours</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm dark:text-white font-medium">
                        <i data-lucide="map-pin" class="w-4 h-4 text-slate-400"></i>
                        <span>Nearest RDC: <span class="font-bold">Central Province</span></span>
                    </div>
                </div>

                <button onclick="closeConfirmModal()" class="w-full bg-celadon-600 text-white py-4 rounded-2xl font-black shadow-lg shadow-celadon-900/20 active:scale-95 transition-all">Fantastic!</button>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>
