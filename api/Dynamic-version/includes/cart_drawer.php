<?php
// includes/cart_drawer.php
// Common Shopping Bag and Checkout Drawer overlays
?>
<!-- Shopping Bag Drawer Panel -->
<div id="cart-drawer" class="fixed inset-y-0 right-0 w-full max-w-md bg-charcoal-deep border-l border-warm-gray/20 z-50 transform translate-x-full transition-transform duration-500 shadow-2xl flex flex-col">
    <div class="p-6 border-b border-warm-gray/10 flex justify-between items-center bg-obsidian-black">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-primary text-[24px]">shopping_bag</span>
            <h3 class="font-headline-md text-white text-[20px]">Your Bag</h3>
            <span id="cart-drawer-count" class="text-xs text-primary bg-primary/10 px-2 py-0.5 rounded-full">0 items</span>
        </div>
        <button onclick="toggleCartDrawer()" class="p-2 text-on-surface-variant hover:text-white transition-colors duration-300">
            <span class="material-symbols-outlined text-[24px]">close</span>
        </button>
    </div>
    
    <!-- Cart Items Container (Scrollable) -->
    <div id="cart-items" class="flex-1 p-6 overflow-y-auto space-y-6">
        <!-- Empty Cart view -->
        <div id="cart-empty" class="h-full flex flex-col items-center justify-center text-center opacity-60 py-16">
            <span class="material-symbols-outlined text-[48px] text-warm-gray mb-4">coffee</span>
            <p class="font-headline-md text-[18px] text-white mb-2">Your Bag is Empty</p>
            <p class="font-body-md text-xs text-on-surface-variant">Select standard or single-origin roasts in our boutique catalog to begin.</p>
        </div>
    </div>

    <!-- Checkout Summary (Calculated live) -->
    <div id="cart-summary" class="p-6 border-t border-warm-gray/10 bg-obsidian-black space-y-4 hidden">
        <!-- Promo Code Input -->
        <div class="flex gap-2">
            <input type="text" id="promo-input" placeholder="PROMO CODE (e.g. COFFEE10)" class="flex-1 bg-charcoal-deep border border-warm-gray/30 rounded px-4 py-2 text-sm text-white placeholder-on-surface-variant/40 focus:border-copper-accent focus:ring-0 outline-none uppercase" />
            <button onclick="applyPromoCode()" class="bg-primary hover:bg-copper-accent text-on-primary hover:text-white px-4 py-2 font-button text-xs transition-all duration-300 rounded">APPLY</button>
        </div>
        <div id="promo-feedback" class="text-xs font-semibold hidden"></div>

        <div class="space-y-2 border-b border-warm-gray/10 pb-4">
            <div class="flex justify-between text-sm">
                <span class="text-on-surface-variant">Subtotal</span>
                <span id="cart-subtotal" class="text-white font-medium">$0</span>
            </div>
            <div id="discount-row" class="flex justify-between text-sm text-emerald-400 hidden">
                <span>Discount (10%)</span>
                <span id="cart-discount">-$0</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-on-surface-variant">Delivery</span>
                <span id="cart-shipping" class="text-white font-medium">$0</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-on-surface-variant">Estimated GST (5%)</span>
                <span id="cart-tax" class="text-white font-medium">$0</span>
            </div>
        </div>
        <div class="flex justify-between items-center py-2">
            <span class="font-headline-md text-primary text-[18px]">Total</span>
            <span id="cart-total" class="font-display-lg text-[22px] text-white">$0</span>
        </div>
        <button onclick="openCheckoutDrawer()" class="w-full bg-primary hover:bg-copper-accent text-on-primary hover:text-white py-4 font-button text-sm tracking-wider transition-all duration-300 rounded shadow-lg flex items-center justify-center gap-2">
            PROCEED TO CHECKOUT <span class="material-symbols-outlined text-[18px]">chevron_right</span>
        </button>
    </div>
</div>

<!-- Checkout Drawer overlay -->
<div id="checkout-drawer" class="fixed inset-y-0 right-0 w-full max-w-md bg-charcoal-deep border-l border-warm-gray/20 z-50 transform translate-x-full transition-transform duration-500 shadow-2xl flex flex-col">
    <div class="p-6 border-b border-warm-gray/10 flex justify-between items-center bg-obsidian-black">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-copper-accent text-[24px]">credit_card</span>
            <h3 class="font-headline-md text-white text-[20px]">Boutique Checkout</h3>
        </div>
        <button onclick="closeCheckoutDrawer()" class="p-2 text-on-surface-variant hover:text-white transition-colors duration-300">
            <span class="material-symbols-outlined text-[24px]">close</span>
        </button>
    </div>

    <!-- Checkout Form scrolling container -->
    <form id="checkout-form" onsubmit="handlePlaceOrder(event)" class="flex-1 p-6 overflow-y-auto space-y-6">
        <h4 class="font-label-caps text-xs text-primary tracking-widest border-b border-warm-gray/10 pb-2">DELIVERY DETAILS</h4>
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-label-caps text-on-surface-variant mb-1">Full Name</label>
                <input type="text" required class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-2.5 text-sm text-white focus:border-copper-accent focus:ring-0 outline-none" placeholder="Shaunak Mazumder"/>
            </div>
            <div>
                <label class="block text-xs font-label-caps text-on-surface-variant mb-1">Email Address</label>
                <input type="email" required class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-2.5 text-sm text-white focus:border-copper-accent focus:ring-0 outline-none" placeholder="shaunak@example.com"/>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-label-caps text-on-surface-variant mb-1">Phone Number</label>
                    <input type="tel" required class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-2.5 text-sm text-white focus:border-copper-accent focus:ring-0 outline-none" placeholder="+91 98765 43210"/>
                </div>
                <div>
                    <label class="block text-xs font-label-caps text-on-surface-variant mb-1">ZIP / Postal Code</label>
                    <input type="text" required class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-2.5 text-sm text-white focus:border-copper-accent focus:ring-0 outline-none" placeholder="577101"/>
                </div>
            </div>
            <div>
                <label class="block text-xs font-label-caps text-on-surface-variant mb-1">Shipping Address</label>
                <textarea required rows="2" class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-2.5 text-sm text-white focus:border-copper-accent focus:ring-0 outline-none" placeholder="4th Floor, Crescent Tower, Indiranagar, Bangalore"></textarea>
            </div>
        </div>

        <h4 class="font-label-caps text-xs text-primary tracking-widest border-b border-warm-gray/10 pb-2 mt-8">SECURE PAYMENT</h4>
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-label-caps text-on-surface-variant mb-1">Card Number</label>
                <input type="text" required maxlength="19" oninput="formatCardNumber(this)" class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-2.5 text-sm text-white focus:border-copper-accent focus:ring-0 outline-none" placeholder="4111 2222 3333 4444"/>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-label-caps text-on-surface-variant mb-1">Expiry Date</label>
                    <input type="text" required maxlength="5" oninput="formatExpiry(this)" class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-2.5 text-sm text-white focus:border-copper-accent focus:ring-0 outline-none" placeholder="MM/YY"/>
                </div>
                <div>
                    <label class="block text-xs font-label-caps text-on-surface-variant mb-1">Security Code (CVV)</label>
                    <input type="password" required maxlength="3" oninput="formatCVV(this)" class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-2.5 text-sm text-white focus:border-copper-accent focus:ring-0 outline-none" placeholder="•••"/>
                </div>
            </div>
        </div>

        <div class="bg-obsidian-black border border-warm-gray/15 p-4 rounded mt-6 space-y-2">
            <div class="flex justify-between text-xs text-on-surface-variant">
                <span>Selected Roast Items</span>
                <span id="checkout-subtotal">$0</span>
            </div>
            <div class="flex justify-between text-sm font-semibold text-white">
                <span>Order Total (incl. GST)</span>
                <span id="checkout-total">$0</span>
            </div>
        </div>

        <button type="submit" class="w-full bg-copper-accent hover:bg-white hover:text-obsidian-black text-white py-4 font-button text-sm tracking-wider transition-all duration-300 rounded shadow-lg mt-6 flex items-center justify-center gap-2">
            SUBMIT TRANSACT <span class="material-symbols-outlined text-[18px]">lock</span>
        </button>
    </form>

    <!-- Payment processing visual overlay -->
    <div id="payment-overlay" class="absolute inset-0 bg-obsidian-black/95 z-50 flex flex-col items-center justify-center text-center p-6 hidden">
        <div class="w-16 h-16 border-4 border-primary/20 border-t-copper-accent rounded-full animate-spin mb-6"></div>
        <h4 class="font-headline-md text-white text-[20px] mb-2">Verifying Secure Channel</h4>
        <p class="text-xs text-on-surface-variant max-w-xs leading-relaxed">Connecting with gateway provider and auditing signature. Do not refresh or exit browser window.</p>
    </div>

    <!-- Receipt overlay -->
    <div id="receipt-overlay" class="absolute inset-0 bg-charcoal-deep z-50 overflow-y-auto p-8 flex flex-col justify-between hidden">
        <div class="space-y-8 mt-12 text-center">
            <span class="material-symbols-outlined text-emerald-400 text-[64px] animate-pulse">verified_user</span>
            <div>
                <h3 class="font-headline-md text-[24px] text-white mb-2">Order Confirmed</h3>
                <p class="text-xs text-on-surface-variant">Thank you, your coffee roasting ritual has begun.</p>
            </div>
            <div class="border-y border-warm-gray/15 py-6 text-left space-y-3">
                <div class="flex justify-between text-xs">
                    <span class="text-on-surface-variant">Invoice Reference</span>
                    <span class="text-white font-mono uppercase" id="receipt-id">#CC-5093-X</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-on-surface-variant">Scheduled Roasting</span>
                    <span class="text-primary font-semibold">Immediate Batch (Next 4 Hours)</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-on-surface-variant">Estimated Dispatch</span>
                    <span class="text-white">Tomorrow Morning (Express Courier)</span>
                </div>
                <div class="flex justify-between text-xs border-t border-warm-gray/10 pt-3">
                    <span class="text-white font-medium">Charged Amount</span>
                    <span class="text-primary font-bold text-[14px]" id="receipt-total">$0</span>
                </div>
            </div>
            <p class="text-[11px] text-on-surface-variant leading-relaxed">A detailed invoice receipt has been compiled and dispatched to your email address. You will receive real-time courier alerts.</p>
        </div>
        
        <button onclick="finishCheckout()" class="w-full bg-primary hover:bg-copper-accent text-on-primary hover:text-white py-4 font-button text-sm tracking-widest transition-all duration-300 rounded shadow-lg mt-8">
            RETURN TO CATALOG
        </button>
    </div>
</div>
