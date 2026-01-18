function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}

function toggleCart() {
    const drawer = document.getElementById('cart-drawer');
    const overlay = document.getElementById('cart-overlay');
    drawer.classList.toggle('translate-x-full');
    overlay.classList.toggle('hidden');
}

function toggleTheme() {
    const isDark = document.documentElement.classList.toggle('dark');
    const icon = isDark ? 'sun' : 'moon';

    // Update navbar icon
    const navIcon = document.getElementById('theme-icon');
    if (navIcon) {
        navIcon.setAttribute('data-lucide', icon);
    }

    // Update login icon if it exists
    const loginIcon = document.getElementById('theme-icon-login');
    if (loginIcon) {
        loginIcon.setAttribute('data-lucide', icon);
    }

    lucide.createIcons();
    document.cookie = "isdn-theme=" + (isDark ? 'dark' : 'light') + "; path=/";
}

// Cart State (In-memory for current session)
let cartItems = [];
let activeDiscount = 0;

async function applyPromo() {
    const code = document.getElementById('promo-code').value;
    const msgEl = document.getElementById('promo-msg');

    if (!code) return;

    try {
        const response = await fetch('api/validate_promo.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ code: code })
        });
        const res = await response.json();

        msgEl.classList.remove('hidden');
        if (res.success) {
            activeDiscount = res.discount_pct;
            msgEl.textContent = res.message;
            msgEl.className = "text-[10px] font-bold mb-4 text-celadon-600";
            updateCartUI();
        } else {
            activeDiscount = 0;
            msgEl.textContent = res.message;
            msgEl.className = "text-[10px] font-bold mb-4 text-rose-500";
            updateCartUI();
        }
    } catch (e) {
        console.error("Promo error:", e);
    }
}

function addToCart(product, multiplier = 1, unitLabel = "Single Unit") {
    const mult = parseInt(multiplier);
    const cartKey = `${product.id}-${unitLabel}`;

    const existing = cartItems.find(item => item.cartKey === cartKey);
    if (existing) {
        existing.quantity += 1;
    } else {
        cartItems.push({
            ...product,
            cartKey: cartKey,
            multiplier: mult,
            unitLabel: unitLabel,
            quantity: 1
        });
    }
    updateCartUI();
}

function updateQuantity(cartKey, delta) {
    const item = cartItems.find(item => item.cartKey === cartKey);
    if (item) {
        item.quantity += delta;
        if (item.quantity <= 0) {
            cartItems = cartItems.filter(i => i.cartKey !== cartKey);
        }
    }
    updateCartUI();
}

function removeFromCart(cartKey) {
    cartItems = cartItems.filter(item => item.cartKey !== cartKey);
    updateCartUI();
}

function updateCartUI() {
    const itemsContainer = document.getElementById('cart-items');
    const countBadge = document.getElementById('cart-count-badge');
    const totalEl = document.getElementById('cart-total');
    const checkoutBtn = document.getElementById('checkout-btn');

    if (cartItems.length === 0) {
        itemsContainer.innerHTML = '<div class="text-center py-12 opacity-50 dark:text-white"><p>Your cart is empty.</p></div>';
        countBadge.classList.add('hidden');
        totalEl.innerText = 'LKR 0';
        checkoutBtn.disabled = true;
    } else {
        countBadge.classList.remove('hidden');
        // Total base units for processing
        const totalBaseUnits = cartItems.reduce((acc, item) => acc + (item.quantity * item.multiplier), 0);
        countBadge.innerText = totalBaseUnits;

        let subtotal = 0;
        itemsContainer.innerHTML = cartItems.map(item => {
            const linePrice = item.price * item.multiplier;
            subtotal += linePrice * item.quantity;
            return `
                <div class="flex items-center gap-4 bg-slate-50 dark:bg-hunter-green-900/40 p-4 rounded-2xl border border-slate-100 dark:border-hunter-green-800 group/cart-item relative">
                    <div class="w-16 h-16 bg-white dark:bg-hunter-green-800 rounded-xl overflow-hidden border border-slate-100 dark:border-hunter-green-700">
                        <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm dark:text-white truncate pr-6">${item.name}</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">${item.unitLabel}</p>
                        <p class="text-xs text-celadon-600 dark:text-celadon-400 font-black">LKR ${linePrice.toLocaleString()}</p>
                    </div>
                    <div class="flex items-center gap-2 bg-white dark:bg-hunter-green-800 rounded-xl p-1 border border-slate-100 dark:border-hunter-green-700">
                        <button onclick="updateQuantity('${item.cartKey}', -1)" class="w-8 h-8 flex items-center justify-center hover:bg-slate-50 dark:hover:bg-hunter-green-700 rounded-lg text-slate-500 dark:text-celadon-300 transition-colors">
                            <i data-lucide="minus" class="w-4 h-4"></i>
                        </button>
                        <span class="w-6 text-center text-sm font-bold dark:text-white">${item.quantity}</span>
                        <button onclick="updateQuantity('${item.cartKey}', 1)" class="w-8 h-8 flex items-center justify-center hover:bg-slate-50 dark:hover:bg-hunter-green-700 rounded-lg text-slate-500 dark:text-celadon-300 transition-colors">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <button onclick="removeFromCart('${item.cartKey}')" class="absolute -top-2 -right-2 w-7 h-7 bg-white dark:bg-hunter-green-800 rounded-full shadow-md border border-slate-100 dark:border-hunter-green-700 text-rose-500 flex items-center justify-center opacity-0 group-hover/cart-item:opacity-100 transition-all hover:scale-110">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            `;
        }).join('');

        const discountAmount = (subtotal * activeDiscount) / 100;
        const finalTotal = subtotal - discountAmount;
        const totalOrigEl = document.getElementById('cart-total-original');

        if (activeDiscount > 0) {
            totalOrigEl.textContent = `LKR ${subtotal.toLocaleString()}`;
            totalOrigEl.classList.remove('hidden');
            totalEl.innerText = 'LKR ' + finalTotal.toLocaleString();
            totalEl.classList.add('text-celadon-600');
        } else {
            totalOrigEl.classList.add('hidden');
            totalEl.innerText = 'LKR ' + subtotal.toLocaleString();
            totalEl.classList.remove('text-celadon-600');
        }

        checkoutBtn.disabled = false;
        lucide.createIcons();
    }
}

async function checkout() {
    // Map cart items to base unit quantities for API compatibility
    const apiItems = cartItems.map(item => ({
        ...item,
        quantity: item.quantity * item.multiplier, // Deducting base units from inventory
        displayLabel: `${item.name} (${item.unitLabel})` // For logging/tracking
    }));

    const subtotal = cartItems.reduce((acc, item) => acc + (item.price * item.multiplier * item.quantity), 0);
    const finalTotal = subtotal * (1 - activeDiscount / 100);

    const checkoutBtn = document.getElementById('checkout-btn');
    const originalText = checkoutBtn.innerText;
    checkoutBtn.disabled = true;
    checkoutBtn.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin mx-auto"></i>';
    lucide.createIcons();

    try {
        const response = await fetch('api/place_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                items: apiItems,
                total: finalTotal,
                discount_pct: activeDiscount
            })
        });
        const result = await response.json();

        if (result.success) {
            // Show confirmation modal
            const modal = document.getElementById('confirm-modal');
            const box = document.getElementById('confirm-modal-box');
            const msgEl = document.getElementById('confirm-msg');

            if (msgEl) msgEl.innerText = `Your order #ISDN-${result.order_id} has been successfully placed.`;

            // Clear and close cart
            cartItems = [];
            activeDiscount = 0;
            document.getElementById('promo-code').value = '';
            document.getElementById('promo-msg').classList.add('hidden');
            updateCartUI();
            toggleCart();

            // Show modal with animation
            modal.classList.remove('hidden');
            setTimeout(() => {
                box.classList.remove('scale-90', 'opacity-0');
                box.classList.add('scale-100', 'opacity-100');
            }, 10);
        } else {
            alert("Order failed: " + result.message);
        }
    } catch (error) {
        console.error("Checkout error:", error);
        alert("An error occurred during checkout.");
    } finally {
        checkoutBtn.disabled = false;
        checkoutBtn.innerText = originalText;
        lucide.createIcons();
    }
}

function closeConfirmModal() {
    const box = document.getElementById('confirm-modal-box');
    const modal = document.getElementById('confirm-modal');

    box.classList.add('scale-90', 'opacity-0');
    box.classList.remove('scale-100', 'opacity-100');

    setTimeout(() => {
        modal.classList.add('hidden');
        window.location.href = "?page=billing";
    }, 300);
}

// Payment Gateway Simulation
async function settleAccount() {
    const btn = event.currentTarget;
    const originalText = btn.innerHTML;

    if (!confirm("Are you sure you want to settle all outstanding invoices?")) return;

    btn.disabled = true;
    btn.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin mx-auto"></i>';
    lucide.createIcons();

    try {
        const response = await fetch('api/settle_account.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        });
        const result = await response.json();

        if (result.success) {
            btn.classList.add('hidden');
            const status = document.getElementById('payment-status');
            if (status) status.classList.remove('hidden');
            setTimeout(() => window.location.reload(), 2000);
        } else {
            alert("Settlement failed: " + result.message);
            btn.disabled = false;
            btn.innerHTML = originalText;
            lucide.createIcons();
        }
    } catch (e) {
        console.error("Settlement error:", e);
        alert("Payment gateway connection failed.");
        btn.disabled = false;
        btn.innerHTML = originalText;
        lucide.createIcons();
    }
}

function viewInvoice(id) {
    alert("Generating digital invoice for " + id + "...");
}

// Global UI Helpers for Search and Filtering
function filterList(inputId, className) {
    const query = document.getElementById(inputId).value.toLowerCase();
    const items = document.getElementsByClassName(className);

    Array.from(items).forEach(item => {
        const text = (item.getAttribute('data-search') || "").toLowerCase();
        if (text.includes(query)) {
            item.classList.remove('hidden');
        } else {
            item.classList.add('hidden');
        }
    });
}

function filterByCategory(category, btn) {
    const cards = document.getElementsByClassName('productCard');

    // Update active button state
    document.querySelectorAll('.cat-btn').forEach(b => {
        b.className = "px-5 py-3 rounded-xl font-bold text-sm whitespace-nowrap transition-all bg-white dark:bg-hunter-green-900/50 text-slate-600 dark:text-celadon-400 hover:bg-celadon-50 cat-btn";
    });
    btn.className = "px-5 py-3 rounded-xl font-bold text-sm whitespace-nowrap transition-all bg-celadon-600 text-white shadow-lg cat-btn";

    // Filter cards
    Array.from(cards).forEach(card => {
        if (category === 'All' || card.getAttribute('data-category') === category) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}
