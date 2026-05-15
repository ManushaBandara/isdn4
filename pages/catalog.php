<?php 
// No longer purely relying on mock_data.php for products
// require_once 'mock_data.php'; 

$cat_result = $conn->query("SELECT * FROM categories");
$db_categories = [];
while($row = $cat_result->fetch_assoc()) $db_categories[] = $row['name'];

$prod_query = "
    SELECT p.*, COALESCE(c.name, 'Uncategorized') as category_name, SUM(i.stock_on_hand) as total_stock 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    LEFT JOIN inventory i ON p.product_id = i.product_id
    GROUP BY p.product_id
";
$prod_result = $conn->query($prod_query);
$db_products = [];
while($row = $prod_result->fetch_assoc()) {
    $db_products[] = [
        'id' => $row['product_id'],
        'name' => $row['name'],
        'category' => $row['category_name'],
        'price' => (float)$row['price'],
        'stock' => (int)$row['total_stock'],
        'image' => $row['image_url'],
        'description' => $row['description'] ?? '' // Fetch description
    ];
}
?>

<div class="space-y-6">
    <!-- Featured Promotions -->
    <div class="bg-gradient-to-r from-hunter-green-900 to-hunter-green-800 rounded-3xl p-8 text-white relative overflow-hidden mb-8">
        <div class="absolute right-0 top-0 w-1/3 h-full opacity-20 pointer-events-none">
             <i data-lucide="zap" style="width: 200px; height: 200px;" class="text-white transform rotate-12"></i>
        </div>
        <div class="relative z-10">
            <span class="bg-amber-500 text-white px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest mb-4 inline-block">Flash Sale!</span>
            <h2 class="text-4xl font-black mb-2">Island-wide Discounts</h2>
            <p class="text-celadon-100 text-lg mb-6">Up to 25% off on bulk orders of Home Cleaning & Beverages.</p>
            <div class="flex gap-4">
                <button class="bg-white text-hunter-green-950 px-6 py-3 rounded-2xl font-bold shadow-lg hover:bg-celadon-50 transition-all">Claim Offer</button>
                <div class="flex items-center gap-2 text-sm text-celadon-200">
                    <i data-lucide="clock" class="w-4 h-4"></i> Ends in 12h 45m
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-96">
            <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5"></i>
            <input 
                type="text" 
                id="catalogSearchInput"
                onkeyup="filterList('catalogSearchInput', 'productCard')"
                placeholder="Search products..." 
                class="w-full pl-12 pr-4 py-4 bg-white dark:bg-hunter-green-950 border border-slate-200 dark:border-hunter-green-800 rounded-2xl focus:ring-2 focus:ring-celadon-500 outline-none transition-all dark:text-white"
            >
        </div>

        <div class="flex gap-2 overflow-x-auto w-full pb-2 md:pb-0 scrollbar-hide">
            <button onclick="filterByCategory('All', this)" class="px-5 py-3 rounded-xl font-bold text-sm whitespace-nowrap transition-all bg-celadon-600 text-white shadow-lg cat-btn">All</button>
            <?php foreach ($db_categories as $cat): ?>
                <button onclick="filterByCategory('<?php echo $cat; ?>', this)" class="px-5 py-3 rounded-xl font-bold text-sm whitespace-nowrap transition-all bg-white dark:bg-hunter-green-900/50 text-slate-600 dark:text-celadon-400 hover:bg-celadon-50 cat-btn"><?php echo $cat; ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php foreach ($db_products as $product): ?>
            <div class="bg-white dark:bg-hunter-green-950 border border-slate-200 dark:border-hunter-green-800 rounded-3xl overflow-hidden group shadow-sm hover:shadow-xl transition-all flex flex-col productCard" 
                 data-search="<?php echo strtolower($product['name'] . ' ' . $product['category']); ?>"
                 data-category="<?php echo $product['category']; ?>">
                <div class="relative h-56 overflow-hidden">
                    <img 
                        src="<?php echo $product['image']; ?>" 
                        alt="<?php echo $product['name']; ?>" 
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" 
                    >
                    <div class="absolute top-4 right-4 flex flex-col items-end gap-2">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest <?php echo $product['stock'] > 100 ? 'bg-celadon-500 text-white' : ($product['stock'] > 0 ? 'bg-amber-500 text-white' : 'bg-rose-500 text-white'); ?>">
                            <?php echo $product['stock'] > 100 ? 'In Stock' : ($product['stock'] > 0 ? "Low Stock: {$product['stock']}" : 'Out of Stock'); ?>
                        </span>
                        <?php if ($user && $user['role'] === 'HEAD_OFFICE'): ?>
                            <button 
                                onclick='openEditModal(<?php echo json_encode($product); ?>)'
                                class="bg-white/90 backdrop-blur text-hunter-green-900 p-2 rounded-full hover:bg-celadon-500 hover:text-white transition-all shadow-md"
                                title="Edit Product Details"
                            >
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="p-6 flex flex-col flex-1">
                    <p class="text-[10px] uppercase font-black tracking-widest text-slate-400 dark:text-celadon-600 mb-1"><?php echo $product['category']; ?></p>
                    <h4 class="font-bold text-hunter-green-950 dark:text-white mb-2 line-clamp-1"><?php echo $product['name']; ?></h4>
                    <?php if(!empty($product['description'])): ?>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-4 line-clamp-2" title="<?php echo htmlspecialchars($product['description']); ?>"><?php echo htmlspecialchars($product['description']); ?></p>
                    <?php endif; ?>
                    
                    <div class="mb-4 mt-auto">
                        <label class="text-[9px] font-black uppercase text-slate-400 mb-1 block">Purchase Unit</label>
                        <select id="lot-<?php echo $product['id']; ?>" class="w-full bg-slate-50 dark:bg-hunter-green-900/50 p-2.5 rounded-xl border-none outline-none text-xs font-bold dark:text-celadon-400">
                            <option value="1" data-label="Single Unit">Single Unit</option>
                            <option value="12" data-label="Retail Lot (12)">Retail Lot (12)</option>
                            <option value="50" data-label="Bulk Pack (50)">Bulk Pack (50)</option>
                            <option value="144" data-label="Full Carton (144)">Full Carton (144)</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-slate-400 dark:text-celadon-600 font-medium">Unit Price</p>
                            <p class="text-xl font-black text-hunter-green-900 dark:text-celadon-400">LKR <?php echo number_format($product['price']); ?></p>
                        </div>
                        <?php if ($product['stock'] > 0): ?>
                            <button 
                                onclick='const sel = document.getElementById("lot-<?php echo $product["id"]; ?>"); addToCart(<?php echo json_encode($product); ?>, sel.value, sel.options[sel.selectedIndex].getAttribute("data-label"))'
                                class="p-4 bg-celadon-100 dark:bg-celadon-900 text-celadon-700 dark:text-celadon-200 rounded-2xl hover:bg-celadon-600 hover:text-white transition-all shadow-md active:scale-90"
                                title="Add to Cart"
                            >
                                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                            </button>
                        <?php else: ?>
                            <button disabled class="p-4 bg-slate-100 dark:bg-hunter-green-900 text-slate-400 dark:text-hunter-green-700 rounded-2xl cursor-not-allowed">
                                <i data-lucide="minus-circle" class="w-5 h-5"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Edit Product Modal -->
<!-- Edit Product Modal -->
<div id="editProductModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-hunter-green-950 w-full max-w-md rounded-3xl border border-slate-200 dark:border-hunter-green-800 shadow-2xl overflow-hidden p-8 animate-in zoom-in duration-300 transform transition-all">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-bold dark:text-white">Edit Product</h3>
                <p class="text-xs text-slate-400">Fill in the product details below</p>
            </div>
            <button onclick="document.getElementById('editProductModal').classList.add('hidden')" class="text-slate-400 hover:text-rose-500 transition-all"><i data-lucide="x" class="w-6 h-6"></i></button>
        </div>
        
        <form id="editProductForm" class="space-y-4 max-h-[70vh] overflow-y-auto pr-2 custom-scrollbar">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="product_id" id="edit_prod_id">
            
            <!-- Product Image Section -->
            <div>
                <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1 block">Product Image</label>
                <div class="space-y-3">
                    <!-- Current Image Preview -->
                    <div id="image_preview_container" class="relative group w-32 h-32 mx-auto border-2 border-dashed border-slate-200 rounded-xl overflow-hidden hidden">
                        <img id="edit_prod_image_preview" src="" class="w-full h-full object-cover">
                        <button type="button" onclick="clearImage()" class="absolute top-1 right-1 bg-rose-500 text-white p-1 rounded-full opacity-80 hover:opacity-100">
                            <i data-lucide="x" class="w-3 h-3"></i>
                        </button>
                    </div>
                    
                    <!-- Upload/URL Input needed to function without actual DragAndDrop library for now -->
                    <div class="border-2 border-dashed border-slate-200 dark:border-hunter-green-800 rounded-xl p-6 text-center hover:bg-slate-50 dark:hover:bg-hunter-green-900/50 transition-colors cursor-pointer relative">
                        <input type="file" name="image_file" accept="image/png, image/jpeg" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewImage(this)">
                        <div class="pointer-events-none">
                            <i data-lucide="upload-cloud" class="w-8 h-8 text-celadon-500 mx-auto mb-2"></i>
                            <p class="text-xs text-slate-400 font-medium">Click to upload or drag and drop</p>
                            <p class="text-[10px] text-slate-300">PNG, JPG up to 5MB</p>
                        </div>
                    </div>
                    <input type="text" name="image_url" id="edit_prod_image_url" placeholder="Or enter Image URL..." class="w-full text-xs bg-slate-50 dark:bg-hunter-green-900/50 p-2 rounded-lg border-none outline-none dark:text-slate-400">
                </div>
            </div>

            <!-- Product Name -->
            <div>
                <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1 block">Product Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="edit_prod_name" required class="w-full bg-slate-50 dark:bg-hunter-green-900/50 p-3 rounded-xl outline-none border border-transparent focus:border-celadon-500 dark:text-white font-medium transition-all">
            </div>

            <!-- SKU -->
            <div>
                <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1 block">SKU <span class="text-rose-500">*</span></label>
                <input type="text" name="sku" id="edit_prod_sku" placeholder="SKU 43234" class="w-full bg-slate-50 dark:bg-hunter-green-900/50 p-3 rounded-xl outline-none border border-transparent focus:border-celadon-500 dark:text-white font-medium transition-all">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Category -->
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1 block">Category <span class="text-rose-500">*</span></label>
                    <select name="category" id="edit_prod_category" class="w-full bg-slate-50 dark:bg-hunter-green-900/50 p-3 rounded-xl outline-none border-none dark:text-white font-medium text-sm">
                        <option value="Packaged Foods">Packaged Foods</option>
                        <option value="Beverages">Beverages</option>
                        <option value="Home Cleaning">Home Cleaning</option>
                        <option value="Personal Care">Personal Care</option>
                    </select>
                </div>

                <!-- Brand -->
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1 block">Brand</label>
                    <select name="brand" id="edit_prod_brand" class="w-full bg-slate-50 dark:bg-hunter-green-900/50 p-3 rounded-xl outline-none border-none dark:text-white font-medium text-sm">
                        <option value="">Select Brand</option>
                        <option value="Coca-Cola">Coca-Cola</option>
                        <option value="Munchee">Munchee</option>
                        <option value="Sunlight">Sunlight</option>
                        <option value="Keells">Keells</option>
                        <option value="Signal">Signal</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Unit Price -->
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1 block">Unit Price (Rs) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" id="edit_prod_price" step="0.01" required class="w-full bg-slate-50 dark:bg-hunter-green-900/50 p-3 rounded-xl outline-none border-none dark:text-white font-bold">
                </div>

                <!-- Carton Qty -->
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1 block">Carton Qty</label>
                    <input type="number" name="carton_qty" id="edit_prod_carton" placeholder="12" class="w-full bg-slate-50 dark:bg-hunter-green-900/50 p-3 rounded-xl outline-none border-none dark:text-white">
                </div>
            </div>

            <!-- Footer Buttons -->
            <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100 dark:border-hunter-green-800">
                <button type="button" onclick="document.getElementById('editProductModal').classList.add('hidden')" class="flex-1 py-3 bg-white border border-slate-200 text-slate-500 rounded-xl font-bold hover:bg-slate-50 transition-all">Cancel</button>
                <button type="submit" class="flex-1 py-3 bg-celadon-500 text-white rounded-xl font-bold hover:bg-celadon-600 transition-all shadow-lg shadow-celadon-500/20 flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Update Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(product) {
    document.getElementById('edit_prod_id').value = product.product_id || product.id; // Handle both key names if inconsistent
    document.getElementById('edit_prod_name').value = product.name;
    document.getElementById('edit_prod_sku').value = product.sku || ('SKU-' + (product.product_id || product.id));
    document.getElementById('edit_prod_price').value = product.price;
    document.getElementById('edit_prod_brand').value = product.brand || '';
    document.getElementById('edit_prod_carton').value = product.carton_qty || 12;
    document.getElementById('edit_prod_image_url').value = product.image_url || product.image;
    
    // Select Category
    const catSelect = document.getElementById('edit_prod_category');
    // Basic fuzzy match for category text if valid options aren't dynamic yet
    for(let i=0; i<catSelect.options.length; i++) {
        if(catSelect.options[i].value === product.category) {   
            catSelect.selectedIndex = i;
        }
    }

    // Image Preview
    const imgUrl = product.image_url || product.image;
    if (imgUrl) {
        document.getElementById('edit_prod_image_preview').src = imgUrl;
        document.getElementById('image_preview_container').classList.remove('hidden');
    } else {
        document.getElementById('image_preview_container').classList.add('hidden');
    }
    
    document.getElementById('editProductModal').classList.remove('hidden');
    lucide.createIcons();
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('edit_prod_image_preview').src = e.target.result;
            document.getElementById('image_preview_container').classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function clearImage() {
    document.getElementById('edit_prod_image_preview').src = '';
    document.getElementById('image_preview_container').classList.add('hidden');
    document.querySelector('input[name="image_file"]').value = '';
    document.getElementById('edit_prod_image_url').value = '';
}

document.getElementById('editProductForm').onsubmit = async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    // Note: FormData handles file uploads automatically
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Updating...';
    submitBtn.disabled = true;

    try {
        const response = await fetch('api/manage_products.php', {
            method: 'POST',
            body: formData // Send as FormData, not JSON, to handle files
        });
        const result = await response.json();
        if (result.success) {
            window.location.reload();
        } else {
            alert(result.message || 'Update failed');
        }
    } catch (err) {
        alert("Update failed. Check consle.");
        console.error(err);
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        lucide.createIcons();
    }
};
</script>
