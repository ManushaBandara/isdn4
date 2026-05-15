<?php 
$del_res = $conn->query("
    SELECT d.*, r.name as rdc_name, u.name as customer_name
    FROM deliveries d
    JOIN orders o ON d.order_id = o.order_id
    JOIN rdcs r ON o.rdc_id = r.rdc_id
    JOIN users u ON o.customer_id = u.user_id
    WHERE d.status != 'Delivered'
");
$db_deliveries = [];
while($row = $del_res->fetch_assoc()) $db_deliveries[] = $row;

// Fetch Available Drivers
$drivers_res = $conn->query("SELECT * FROM drivers WHERE status = 'Available'");
$available_drivers = [];
while($row = $drivers_res->fetch_assoc()) $available_drivers[] = $row;
?>

<div class="h-[calc(100vh-140px)] flex flex-col md:flex-row gap-6">
    <!-- List / Sidebar -->
    <div class="w-full md:w-80 space-y-4 overflow-y-auto pr-2">
        <h2 class="text-xl font-black dark:text-white">Active Deliveries</h2>
        <?php foreach ($db_deliveries as $item): ?>
            <div class="p-5 bg-white dark:bg-hunter-green-950 border border-slate-200 dark:border-hunter-green-800 rounded-3xl hover:border-celadon-500 transition-all cursor-pointer group shadow-sm">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-hunter-green-50 dark:bg-hunter-green-900 rounded-xl">
                            <i data-lucide="truck" class="text-hunter-green-600 dark:text-celadon-400 w-4.5 h-4.5"></i>
                        </div>
                        <div>
                            <p class="font-black dark:text-white">#ISDN-<?php echo $item['order_id']; ?></p>
                            <p class="text-xs text-slate-400 font-medium"><?php echo $item['driver_name']; ?></p>
                        </div>
                    </div>
                    <span class="text-[10px] font-black uppercase px-2 py-1 rounded-full <?php echo $item['status'] === 'Moving' ? 'bg-celadon-100 text-celadon-700' : 'bg-rose-100 text-rose-700'; ?>"><?php echo $item['status']; ?></span>
                </div>
                
                <div class="flex items-center justify-between mb-4">
                    <p class="text-sm text-slate-500 dark:text-celadon-300 flex items-center gap-1">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i> <?php echo $item['rdc_name']; ?> Node
                    </p>
                    <div class="flex items-center gap-2">
                         <span class="text-[10px] font-black uppercase text-slate-400">Driver:</span>
                         <p class="text-[10px] font-bold dark:text-celadon-400"><?php echo $item['driver_name'] ?: 'Unassigned'; ?></p>
                    </div>
                </div>

                <?php if (!$item['driver_id']): ?>
                <div class="mb-4">
                    <select onchange="assignDriver(this.value, <?php echo $item['order_id']; ?>)" class="w-full bg-slate-50 dark:bg-hunter-green-900/50 p-2 rounded-xl text-[10px] font-bold dark:border-hunter-green-800 outline-none dark:text-white">
                        <option value="">Assign Available Driver...</option>
                        <?php foreach($available_drivers as $d): ?>
                            <option value="<?php echo $d['driver_id']; ?>"><?php echo $d['name']; ?> (<?php echo $d['vehicle_no']; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div class="space-y-1">
                    <div class="flex justify-between text-[10px] font-black uppercase text-slate-400">
                        <span>Progress</span>
                        <span><?php echo $item['progress_pct']; ?>%</span>
                    </div>
                    <div class="h-1.5 bg-slate-100 dark:bg-hunter-green-900 rounded-full overflow-hidden">
                        <div class="h-full bg-celadon-500 transition-all duration-1000" style="width: <?php echo $item['progress_pct']; ?>%;"></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Map Simulation -->
    <div class="flex-1 bg-slate-200 dark:bg-hunter-green-900/50 rounded-3xl relative overflow-hidden border border-slate-300 dark:border-hunter-green-800">
        <!-- Map Background Image -->
        <div class="absolute inset-0 pointer-events-none" style="background-image: url('https://media.wired.com/photos/59269cd37034dc5f91bec0f1/3:2/w_2560%2Cc_limit/GoogleMapTA.jpg'); background-size: cover; background-position: center; opacity: 0.7;"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-slate-900/20 pointer-events-none"></div>
        
        <!-- Dynamic Map Markers -->
        <?php foreach ($db_deliveries as $item): 
            $top = 100 - (($item['current_lat'] - 5.9) * 20); 
            $left = ($item['current_lng'] - 79.5) * 25;
        ?>
            <div class="absolute animate-bounce" style="top: <?php echo max(10, min(90, $top)); ?>%; left: <?php echo max(10, min(90, $left)); ?>%;">
                <div class="relative group/marker">
                    <div class="w-10 h-10 <?php echo $item['status'] === 'Moving' ? 'bg-celadon-600 shadow-celadon-900/40' : 'bg-amber-500 shadow-amber-900/40'; ?> rounded-full flex items-center justify-center text-white shadow-xl border-2 border-white transition-transform hover:scale-125 cursor-pointer">
                        <i data-lucide="truck" class="w-5 h-5"></i>
                    </div>
                    <div class="absolute -bottom-10 left-1/2 -translate-x-1/2 whitespace-nowrap bg-white dark:bg-hunter-green-950 px-3 py-1 rounded-lg border border-slate-200 dark:border-hunter-green-800 text-xs font-bold dark:text-white shadow-lg pointer-events-none opacity-0 group-hover/marker:opacity-100 transition-opacity">
                        INV-<?php echo $item['order_id']; ?> (<?php echo explode(' ', $item['driver_name'])[0]; ?>)
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Legend/Info Panel -->
        <div class="absolute bottom-6 left-6 p-6 bg-white dark:bg-hunter-green-950 rounded-2xl border border-slate-200 dark:border-hunter-green-800 shadow-2xl max-w-xs md:max-w-md backdrop-blur-md">
            <div class="flex items-center gap-2 mb-2">
                <span class="p-1.5 bg-celadon-100 dark:bg-celadon-900/30 text-celadon-600 rounded-lg">
                    <i data-lucide="zap" class="w-4 h-4"></i>
                </span>
                <h4 class="font-black dark:text-white">Route Optimized</h4>
            </div>
            <p class="text-xs text-slate-500 dark:text-celadon-400 mb-4">AI-driven scheduling has reduced travel time by 15% across all 5 RDCs. 42 delivery routes active.</p>
            
            <div class="space-y-3 mb-4">
                <div class="flex justify-between items-center text-[10px] font-black uppercase text-slate-400">
                    <span>Active GPS Nodes</span>
                    <span class="text-celadon-500">32 Online</span>
                </div>
                <div class="h-1 bg-slate-100 dark:bg-hunter-green-900 rounded-full overflow-hidden">
                    <div class="h-full bg-celadon-500" style="width: 71%;"></div>
                </div>
            </div>

            <div class="flex gap-4">
                 <div class="flex items-center gap-1.5 text-[10px] font-bold dark:text-celadon-200">
                    <div class="w-2.5 h-2.5 rounded-full bg-celadon-500 animate-pulse"></div>
                    Moving
                 </div>
                 <div class="flex items-center gap-1.5 text-[10px] font-bold dark:text-celadon-200">
                    <div class="w-2.5 h-2.5 rounded-full bg-amber-500"></div>
                    Stalled
                 </div>
                 <div class="flex items-center gap-1.5 text-[10px] font-bold dark:text-celadon-200">
                    <div class="w-2.5 h-2.5 rounded-full bg-rose-500"></div>
                    Maintenance
                 </div>
            </div>
        </div>

        <!-- Floating Notifications Toggle -->
        <div class="absolute top-6 right-6">
            <button class="bg-white dark:bg-hunter-green-950 px-4 py-3 rounded-2xl border border-slate-200 dark:border-hunter-green-800 shadow-xl flex items-center gap-3 hover:bg-slate-50 transition-all group">
                <div class="w-8 h-4 bg-celadon-500 rounded-full relative transition-all">
                    <div class="absolute right-1 top-1 w-2 h-2 bg-white rounded-full"></div>
                </div>
                <span class="text-xs font-bold dark:text-white group-hover:text-celadon-600">Auto-Notifications</span>
            </button>
        </div>

        <!-- Floating Search in Map -->
        <div class="absolute top-6 left-6 right-6 flex items-center justify-center">
            <div class="w-full max-w-md bg-white dark:bg-hunter-green-950 rounded-2xl p-2 flex gap-2 shadow-2xl border border-slate-200 dark:border-hunter-green-800">
                <input type="text" id="track-input" placeholder="Enter Order # (e.g. 1001)" class="flex-1 bg-transparent px-4 py-2 outline-none dark:text-white font-medium">
                <button onclick="trackOrder()" class="bg-celadon-600 text-white px-6 py-2 rounded-xl font-bold active:scale-95 transition-all">Track</button>
            </div>
        </div>
    </div>
</div>

<script>
function trackOrder() {
    const input = document.getElementById('track-input').value.trim();
    const cleanId = input.replace('#ISDN-', '').replace('INV-', '');
    
    // Find markers and delivery cards
    const cards = document.querySelectorAll('.group\\/marker');
    let found = false;

    cards.forEach(card => {
        if (card.innerText.includes(cleanId)) {
            card.classList.add('ring-4', 'ring-celadon-500', 'ring-offset-4', 'dark:ring-offset-hunter-green-950');
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            found = true;
            setTimeout(() => card.classList.remove('ring-4', 'ring-celadon-500', 'ring-offset-4'), 5000);
        }
    });

    if (!found) alert("No active delivery found for order ID: " + input);
}

async function assignDriver(driverId, orderId) {
    if (!driverId) return;
    
    try {
        const response = await fetch('api/manage_drivers.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'assign', driver_id: driverId, order_id: orderId })
        });
        const result = await response.json();
        if (result.success) {
            window.location.reload();
        } else {
            alert(result.message);
        }
    } catch (err) {
        alert("Assignment failed.");
    }
}
</script>
