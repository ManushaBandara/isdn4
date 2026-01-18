<div id="cart-overlay" class="fixed inset-0 bg-black/50 z-40 backdrop-blur-sm hidden" onclick="toggleCart()"></div>

<div id="cart-drawer" class="fixed inset-y-0 right-0 w-full max-w-md bg-white dark:bg-hunter-green-950 shadow-2xl z-50 transform translate-x-full transition-transform duration-300 flex flex-col">
    <div class="p-6 border-b border-slate-100 dark:border-hunter-green-900 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <i data-lucide="shopping-cart" class="text-celadon-600 w-6 h-6"></i>
            <h2 class="text-xl font-black dark:text-white">Your Cart</h2>
        </div>
        <button onclick="toggleCart()" class="p-2 hover:bg-slate-100 dark:hover:bg-hunter-green-800 rounded-full transition-colors dark:text-white">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>
    </div>

    <div id="cart-items" class="flex-1 overflow-y-auto p-6 space-y-4">
        <!-- Cart items will be rendered here by JS -->
        <div class="text-center py-12 opacity-50 dark:text-white">
            <p>Your cart is empty.</p>
        </div>
    </div>

    <div id="cart-footer" class="p-6 border-t border-slate-100 dark:border-hunter-green-900 bg-slate-50/50 dark:bg-hunter-green-900/20">
        <!-- Promo Code Input -->
        <div class="mb-4 flex gap-2">
            <input type="text" id="promo-code" placeholder="Promo Code" class="flex-1 px-4 py-2 bg-white dark:bg-hunter-green-800 rounded-xl outline-none border border-slate-200 dark:border-hunter-green-700 text-sm dark:text-white uppercase font-bold">
            <button onclick="applyPromo()" class="px-4 py-2 bg-slate-200 dark:bg-hunter-green-700 text-slate-700 dark:text-white rounded-xl text-xs font-bold hover:bg-celadon-600 hover:text-white transition-all">Apply</button>
        </div>
        <div id="promo-msg" class="text-[10px] font-bold mb-4 hidden"></div>

        <div class="flex justify-between items-center mb-6">
            <span class="text-slate-500 dark:text-celadon-400 font-bold">Total Amount</span>
            <div>
                <span id="cart-total-original" class="text-sm text-slate-400 line-through hidden mr-2"></span>
                <span id="cart-total" class="text-2xl font-black text-hunter-green-950 dark:text-white">LKR 0</span>
            </div>
        </div>
        <button id="checkout-btn" disabled onclick="checkout()" class="w-full bg-celadon-600 text-white py-4 rounded-2xl font-black shadow-lg shadow-celadon-900/30 active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
            Complete Order
        </button>
    </div>
</div>
