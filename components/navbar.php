<header class="h-16 flex items-center justify-between px-4 md:px-8 bg-white/80 dark:bg-hunter-green-950/80 border-b border-slate-200 dark:border-hunter-green-800 fixed top-0 right-0 left-0 md:left-64 z-30 transition-all backdrop-blur-md shadow-sm">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()" class="p-2 md:hidden text-slate-500 dark:text-celadon-300">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
        <h1 class="text-xl font-bold text-hunter-green-800 dark:text-celadon-400 capitalize">
            <?php echo str_replace('-', ' ', $page); ?>
        </h1>
    </div>

    <div class="flex items-center gap-2 md:gap-4">
        <?php if ($user['role'] === 'CUSTOMER'): ?>
            <button onclick="toggleCart()" class="relative p-2 rounded-full hover:bg-slate-100 dark:hover:bg-hunter-green-800 transition-all active:scale-90 text-slate-600 dark:text-celadon-300">
                <i data-lucide="shopping-cart" class="w-5.5 h-5.5"></i>
                <span id="cart-count-badge" class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-celadon-600 text-[10px] font-bold text-white ring-2 ring-white dark:ring-hunter-green-950 hidden">
                    0
                </span>
            </button>
        <?php endif; ?>

        <button onclick="toggleTheme()" class="p-2 rounded-full hover:bg-slate-100 dark:hover:bg-hunter-green-800 transition-colors text-slate-600 dark:text-celadon-300">
            <i data-lucide="<?php echo $theme === 'light' ? 'moon' : 'sun'; ?>" id="theme-icon" class="w-5 h-5"></i>
        </button>
        
        <div class="hidden sm:flex items-center gap-3 pl-4 border-l border-slate-200 dark:border-hunter-green-800">
            <div class="text-right">
                <p class="text-sm font-medium text-slate-900 dark:text-white"><?php echo $user['name']; ?></p>
                <p class="text-xs text-slate-500 dark:text-celadon-400 uppercase tracking-wider font-bold"><?php echo str_replace('_', ' ', $user['role']); ?></p>
                <div class="flex items-center gap-1 justify-end mt-0.5">
                    <div class="w-1.5 h-1.5 rounded-full bg-celadon-500 animate-pulse"></div>
                    <span class="text-[9px] font-black text-celadon-600 uppercase">Secured</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-full bg-celadon-100 dark:bg-hunter-green-800 flex items-center justify-center text-celadon-600 dark:text-celadon-300 border border-celadon-200 dark:border-hunter-green-700">
                <i data-lucide="user" class="w-6 h-6"></i>
            </div>
        </div>

        <a href="?logout=1" class="p-2 text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-full transition-all active:scale-95" title="Logout">
            <i data-lucide="log-out" class="w-5 h-5"></i>
        </a>
    </div>
</header>
