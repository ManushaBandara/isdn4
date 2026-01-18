<?php
$role = $user['role'];
$menuItems = [
    'CUSTOMER' => [
        ['id' => 'dashboard', 'label' => 'Home', 'icon' => 'layout-dashboard'],
        ['id' => 'catalog', 'label' => 'Shop Products', 'icon' => 'shopping-cart'],
        ['id' => 'orders', 'label' => 'Order History', 'icon' => 'package'],
        ['id' => 'billing', 'label' => 'Billing & Pay', 'icon' => 'credit-card'],
        ['id' => 'logistics', 'label' => 'Track Shipments', 'icon' => 'truck'],
    ],
    'RDC_STAFF' => [
        ['id' => 'dashboard', 'label' => 'Overview', 'icon' => 'layout-dashboard'],
        ['id' => 'orders', 'label' => 'Fulfillment', 'icon' => 'shopping-cart'],
        ['id' => 'inventory', 'label' => 'Stock Manager', 'icon' => 'refresh-cw'],
        ['id' => 'inventory:transfers', 'label' => 'RDC Transfers', 'icon' => 'refresh-cw'],
    ],
    'LOGISTICS' => [
        ['id' => 'dashboard', 'label' => 'Planning', 'icon' => 'layout-dashboard'],
        ['id' => 'logistics', 'label' => 'Live Tracking', 'icon' => 'truck'],
        ['id' => 'drivers', 'label' => 'Fleet & Drivers', 'icon' => 'users'],
        ['id' => 'orders', 'label' => 'My Deliveries', 'icon' => 'package'],
    ],
    'HEAD_OFFICE' => [
        ['id' => 'dashboard', 'label' => 'HQ Monitor', 'icon' => 'layout-dashboard'],
        ['id' => 'catalog', 'label' => 'Product Catalog', 'icon' => 'shopping-cart'],
        ['id' => 'inventory', 'label' => 'Global Stock', 'icon' => 'refresh-cw'],
        ['id' => 'procurement', 'label' => 'Supply Chain', 'icon' => 'factory'],
        ['id' => 'analytics', 'label' => 'BI Analytics', 'icon' => 'bar-chart-3'],
        ['id' => 'promotions', 'label' => 'Campaigns', 'icon' => 'megaphone'],
        ['id' => 'drivers', 'label' => 'Fleet Registry', 'icon' => 'truck'],
        ['id' => 'users', 'label' => 'User Control', 'icon' => 'users'],
        ['id' => 'settings', 'label' => 'Pricing & Rules', 'icon' => 'settings'],
    ],
];

$currentMenu = isset($menuItems[$role]) ? $menuItems[$role] : [];
?>

<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 md:hidden backdrop-blur-sm hidden" onclick="toggleSidebar()"></div>

<aside id="sidebar" class="fixed md:static inset-y-0 left-0 w-64 bg-white dark:bg-hunter-green-950 text-slate-600 dark:text-white z-50 transition-transform duration-300 ease-in-out -translate-x-full md:translate-x-0 flex flex-col border-r border-slate-200 dark:border-hunter-green-800">
    <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-200 dark:border-hunter-green-800">
        <div class="p-1.5 bg-celadon-500 rounded-lg">
            <i data-lucide="truck" class="text-white w-6 h-6"></i>
        </div>
        <span class="text-xl font-black tracking-tight text-celadon-400">ISDN</span>
    </div>

    <nav class="flex-1 py-6 px-3 space-y-1 overflow-y-auto">
        <?php foreach ($currentMenu as $item): 
            $isActive = ($page === $item['id']) || (strpos($item['id'], $page . '&') === 0);
        ?>
            <a href="?page=<?php echo $item['id']; ?>" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group <?php echo $isActive ? 'bg-celadon-600 text-white shadow-lg shadow-celadon-900/50' : 'text-slate-500 dark:text-hunter-green-300 hover:bg-slate-100 dark:hover:bg-hunter-green-800 hover:text-celadon-600 dark:hover:text-white'; ?>">
                <i data-lucide="<?php echo $item['icon']; ?>" class="w-5 h-5 <?php echo $isActive ? 'text-white' : 'text-slate-400 dark:text-hunter-green-400 group-hover:text-celadon-600 dark:group-hover:text-celadon-400'; ?>"></i>
                <span class="font-medium whitespace-nowrap"><?php echo $item['label']; ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="p-4 border-t border-slate-100 dark:border-hunter-green-800">
        <div class="bg-slate-50 dark:bg-hunter-green-900/50 p-4 rounded-xl border border-slate-100 dark:border-hunter-green-800 transition-colors">
            <p class="text-[10px] text-slate-400 dark:text-hunter-green-400 uppercase font-black tracking-widest mb-1.5">System Status</p>
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-celadon-500 animate-pulse ring-4 ring-celadon-500/10"></div>
                <span class="text-xs font-bold text-slate-600 dark:text-celadon-300">Operational</span>
            </div>
        </div>
    </div>
</aside>
