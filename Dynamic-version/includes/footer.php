<?php
// includes/footer.php
// Common Footer, overlays, floating sommelier button, and unified core client-side JS scripts.
// Assumes $pdo is available from includes/db.php at the top of the file.

$prodQuery = $pdo->query("SELECT * FROM products");
$jsProducts = [];
while ($p = $prodQuery->fetch()) {
    $p['notes'] = json_decode($p['notes'], true);
    $p['grinds'] = json_decode($p['grinds'], true);
    $p['price'] = (int)$p['price'];
    $jsProducts[$p['id']] = $p;
}
?>
<!-- Footer Component -->
<footer class="bg-obsidian-black w-full py-16 border-t border-warm-gray/10 relative z-10">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-24">
            <div>
                <h4 class="font-headline-md text-headline-md text-primary mb-8">Services</h4>
                <ul class="space-y-4">
                    <li><a class="text-on-surface-variant hover:text-copper-accent transition-colors duration-300 font-label-caps text-label-caps" href="#">Wholesale</a></li>
                    <li><a class="text-on-surface-variant hover:text-copper-accent transition-colors duration-300 font-label-caps text-label-caps" href="#">Door Coffee Bar</a></li>
                    <li><a class="text-on-surface-variant hover:text-copper-accent transition-colors duration-300 font-label-caps text-label-caps" href="#">Subscriptions</a></li>
                    <li><a class="text-on-surface-variant hover:text-copper-accent transition-colors duration-300 font-label-caps text-label-caps" href="#">Gifts</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-headline-md text-headline-md text-primary mb-8">Get In Touch</h4>
                <ul class="space-y-4">
                    <li><a class="text-on-surface-variant hover:text-copper-accent transition-colors duration-300 font-label-caps text-label-caps" href="contact.php">Contact</a></li>
                    <li><a class="text-on-surface-variant hover:text-copper-accent transition-colors duration-300 font-label-caps text-label-caps" href="#">Opportunities</a></li>
                    <li><a class="text-on-surface-variant hover:text-copper-accent transition-colors duration-300 font-label-caps text-label-caps" href="#">Where to Drink</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-headline-md text-headline-md text-primary mb-8">Connect</h4>
                <ul class="space-y-4">
                    <li><a class="text-on-surface-variant hover:text-copper-accent transition-colors duration-300 font-label-caps text-label-caps" href="#">Instagram</a></li>
                    <li><a class="text-on-surface-variant hover:text-copper-accent transition-colors duration-300 font-label-caps text-label-caps" href="#">Facebook</a></li>
                    <li><a class="text-on-surface-variant hover:text-copper-accent transition-colors duration-300 font-label-caps text-label-caps" href="#">WhatsApp</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-headline-md text-headline-md text-primary mb-8">Pay Safely</h4>
                <div class="flex flex-wrap gap-4 opacity-60">
                    <span class="font-label-caps text-label-caps border border-warm-gray px-3 py-1">VISA</span>
                    <span class="font-label-caps text-label-caps border border-warm-gray px-3 py-1">MC</span>
                    <span class="font-label-caps text-label-caps border border-warm-gray px-3 py-1">AMEX</span>
                    <span class="font-label-caps text-label-caps border border-warm-gray px-3 py-1">PAYPAL</span>
                </div>
            </div>
        </div>
        <!-- Giant Brand Logo -->
        <div class="flex flex-col items-center justify-center border-t border-warm-gray/10 pt-16">
            <div class="font-display-lg text-[12vw] leading-none text-on-surface/5 tracking-tighter select-none mb-12">COFFEE CREATIONS</div>
            <p class="font-label-caps text-[10px] text-on-surface-variant opacity-60 tracking-[0.5em]">© 2026 COFFEE CREATIONS ROASTERS. ALL RIGHTS RESERVED.</p>
        </div>
    </div>
</footer>

<!-- Contextual Chat Floating Button -->
<button onclick="toggleSommelierChat()" class="fixed bottom-8 right-8 bg-white text-obsidian-black px-6 py-3 rounded-full flex items-center gap-3 shadow-2xl hover:scale-105 transition-transform duration-300 z-40 border border-warm-gray/25">
    <span class="material-symbols-outlined text-[20px]">chat</span>
    <span class="font-button text-button">Coffee Sommelier</span>
</button>

<!-- Body Overlay (for drawers) -->
<div id="body-overlay" class="fixed inset-0 bg-black/60 z-40 opacity-0 pointer-events-none transition-opacity duration-300" onclick="closeAllDrawers()"></div>

<!-- Product Quick-View Modal -->
<?php include __DIR__ . '/product_modal.php'; ?>

<script>
    // ================= DYNAMIC PRODUCTS BRIDGED FROM SQLITE =================
    const PRODUCTS = <?php echo json_encode($jsProducts); ?>;

    // ================= GLOBAL APP STATE =================
    let cart = [];
    let appliedPromo = null;
    let activeProductModalId = null;
    let selectedGrindType = '';
    let currentModalQty = 1;

    // ================= PRODUCT QUICK-VIEW MODAL CONTROL =================
    function openProductModal(id) {
        const prod = PRODUCTS[id];
        if (!prod) return;
        
        activeProductModalId = id;
        selectedGrindType = prod.grinds[0];
        currentModalQty = 1;

        // DOM Updates
        document.getElementById('modal-image').src = prod.image;
        document.getElementById('modal-title').textContent = prod.title;
        document.getElementById('modal-price').textContent = `$${prod.price}`;
        document.getElementById('modal-desc').textContent = prod.desc;
        document.getElementById('modal-qty').textContent = currentModalQty;
        
        const badge = document.getElementById('modal-roast-badge');
        badge.textContent = prod.roast;

        // Fill grind chip inputs
        const grindContainer = document.getElementById('grind-container');
        grindContainer.innerHTML = '';
        prod.grinds.forEach(grind => {
            const isSelected = grind === selectedGrindType;
            const button = document.createElement('button');
            button.type = 'button';
            button.className = `p-3 rounded border text-xs font-semibold text-center transition-all duration-300 ${isSelected ? 'border-primary bg-primary/10 text-white' : 'border-warm-gray/20 text-on-surface-variant hover:border-white'}`;
            button.textContent = grind;
            button.onclick = () => selectGrindChip(grind, button);
            grindContainer.appendChild(button);
        });

        // Dynamic progress bars trigger
        document.getElementById('profile-aroma-val').textContent = `${prod.aroma}%`;
        document.getElementById('profile-acid-val').textContent = `${prod.acid}%`;
        document.getElementById('profile-body-val').textContent = `${prod.body}%`;
        
        // Trigger animation frame delay
        setTimeout(() => {
            document.getElementById('profile-aroma-bar').style.width = `${prod.aroma}%`;
            document.getElementById('profile-acid-bar').style.width = `${prod.acid}%`;
            document.getElementById('profile-body-bar').style.width = `${prod.body}%`;
        }, 100);

        // Bind purchase add to cart button
        const addBtn = document.getElementById('modal-add-btn');
        addBtn.textContent = `ADD TO BAG ($${prod.price})`;
        addBtn.onclick = () => {
            addToCart(id, currentModalQty, selectedGrindType);
            closeProductModal();
        };

        // Animate overlay open
        const modal = document.getElementById('product-modal');
        modal.classList.remove('pointer-events-none', 'opacity-0');
        document.body.style.overflow = 'hidden'; // freeze scrolling
    }

    function closeProductModal() {
        const modal = document.getElementById('product-modal');
        modal.classList.add('pointer-events-none', 'opacity-0');
        document.body.style.overflow = ''; // restore scrolling
        
        // Reset modal progress bars instantly to allow visual re-trigger later
        document.getElementById('profile-aroma-bar').style.width = '0%';
        document.getElementById('profile-acid-bar').style.width = '0%';
        document.getElementById('profile-body-bar').style.width = '0%';
        activeProductModalId = null;
    }

    function selectGrindChip(grind, element) {
        selectedGrindType = grind;
        const buttons = document.querySelectorAll('#grind-container > button');
        buttons.forEach(btn => {
            btn.className = "p-3 rounded border text-xs font-semibold text-center transition-all duration-300 border-warm-gray/20 text-on-surface-variant hover:border-white";
        });
        element.className = "p-3 rounded border text-xs font-semibold text-center transition-all duration-300 border-primary bg-primary/10 text-white";
    }

    function incrementModalQty() {
        currentModalQty++;
        document.getElementById('modal-qty').textContent = currentModalQty;
        const prod = PRODUCTS[activeProductModalId];
        document.getElementById('modal-add-btn').textContent = `ADD TO BAG ($${prod.price * currentModalQty})`;
    }

    function decrementModalQty() {
        if (currentModalQty <= 1) return;
        currentModalQty--;
        document.getElementById('modal-qty').textContent = currentModalQty;
        const prod = PRODUCTS[activeProductModalId];
        document.getElementById('modal-add-btn').textContent = `ADD TO BAG ($${prod.price * currentModalQty})`;
    }

    // ================= SYSTEM INITIALIZATION =================
    window.addEventListener('DOMContentLoaded', () => {
        cart = JSON.parse(localStorage.getItem('coffee_cart')) || [];
        initBackgroundCanvas();
        init3dTilt();
        initSommelier();
        renderCart();
    });

    // ================= DRAWERS TOGGLE WORKFLOW =================
    function toggleMobileMenu() {
        const el = document.getElementById('mobile-menu');
        const overlay = document.getElementById('body-overlay');
        const active = el.classList.contains('translate-x-0');
        closeAllDrawers();
        if (!active) {
            el.classList.remove('-translate-x-full');
            el.classList.add('translate-x-0');
            overlay.classList.remove('pointer-events-none', 'opacity-0');
        }
    }

    function toggleCartDrawer() {
        const el = document.getElementById('cart-drawer');
        const overlay = document.getElementById('body-overlay');
        const active = el.classList.contains('translate-x-0');
        closeAllDrawers();
        if (!active) {
            el.classList.remove('translate-x-full');
            el.classList.add('translate-x-0');
            overlay.classList.remove('pointer-events-none', 'opacity-0');
        }
    }

    function closeAllDrawers() {
        document.getElementById('mobile-menu').classList.add('-translate-x-full');
        document.getElementById('mobile-menu').classList.remove('translate-x-0');
        document.getElementById('cart-drawer').classList.add('translate-x-full');
        document.getElementById('cart-drawer').classList.remove('translate-x-0');
        document.getElementById('checkout-drawer').classList.add('translate-x-full');
        document.getElementById('checkout-drawer').classList.remove('translate-x-0');
        document.getElementById('body-overlay').classList.add('pointer-events-none', 'opacity-0');
    }

    // ================= CART ENGINE & PERSISTENCE =================
    function addImmediateToCart(productId, grind) {
        addToCart(productId, 1, grind);
        toggleCartDrawer();
    }

    function addToCart(id, qty, grind) {
        const product = PRODUCTS[id];
        if (!product) return;

        const existingIndex = cart.findIndex(item => item.id === id && item.grind === grind);
        if (existingIndex > -1) {
            cart[existingIndex].quantity += qty;
        } else {
            cart.push({
                id: id,
                title: product.title,
                price: product.price,
                image: product.image,
                grind: grind,
                quantity: qty
            });
        }
        renderCart();
    }

    function updateCartQty(id, grind, delta) {
        const itemIndex = cart.findIndex(item => item.id === id && item.grind === grind);
        if (itemIndex > -1) {
            cart[itemIndex].quantity += delta;
            if (cart[itemIndex].quantity <= 0) {
                cart.splice(itemIndex, 1);
            }
            renderCart();
        }
    }

    function removeCartItem(id, grind) {
        const itemIndex = cart.findIndex(item => item.id === id && item.grind === grind);
        if (itemIndex > -1) {
            cart.splice(itemIndex, 1);
            renderCart();
        }
    }

    function applyPromoCode() {
        const input = document.getElementById('promo-input');
        const code = input.value.trim().toUpperCase();
        const feedback = document.getElementById('promo-feedback');

        if (code === 'COFFEE10') {
            appliedPromo = 'COFFEE10';
            feedback.textContent = 'PROMO CODE APPLIED: 10% DISCOUNT GRANTED';
            feedback.className = "text-xs font-semibold text-emerald-400 mt-2 block";
            renderCart();
        } else {
            feedback.textContent = 'INVALID PROMO CODE REFERENCE';
            feedback.className = "text-xs font-semibold text-rose-400 mt-2 block";
        }
    }

    function renderCart() {
        localStorage.setItem('coffee_cart', JSON.stringify(cart));
        const container = document.getElementById('cart-items');
        const badge = document.getElementById('cart-badge');
        const drawerCount = document.getElementById('cart-drawer-count');
        const emptyState = document.getElementById('cart-empty');
        const summary = document.getElementById('cart-summary');

        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);

        if (totalItems > 0) {
            badge.textContent = totalItems;
            badge.classList.remove('hidden');
            drawerCount.textContent = `${totalItems} ${totalItems === 1 ? 'item' : 'items'}`;
            emptyState.classList.add('hidden');
            summary.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
            drawerCount.textContent = `0 items`;
            emptyState.classList.remove('hidden');
            summary.classList.add('hidden');
            container.innerHTML = '';
            container.appendChild(emptyState);
            return;
        }

        container.innerHTML = '';
        cart.forEach(item => {
            const row = document.createElement('div');
            row.className = "flex gap-4 items-center bg-obsidian-black/50 p-4 border border-warm-gray/10 rounded-lg";
            row.innerHTML = `
                <img src="${item.image}" class="w-16 h-16 object-cover rounded" alt="Bag thumbnail"/>
                <div class="flex-1 min-w-0">
                    <h4 class="font-headline-md text-sm text-white truncate">${item.title}</h4>
                    <p class="text-[10px] text-primary font-label-caps uppercase tracking-wider mt-0.5">${item.grind}</p>
                    <span class="text-xs text-on-surface-variant/80 block mt-2">$${item.price} each</span>
                </div>
                <div class="flex flex-col items-end gap-3">
                    <button onclick="removeCartItem('${item.id}', '${item.grind}')" class="text-on-surface-variant hover:text-rose-400 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                    <div class="flex items-center border border-warm-gray/20 rounded">
                        <button onclick="updateCartQty('${item.id}', '${item.grind}', -1)" class="px-2 py-0.5 text-xs text-on-surface-variant hover:text-white">-</button>
                        <span class="px-2 text-xs font-semibold text-white">${item.quantity}</span>
                        <button onclick="updateCartQty('${item.id}', '${item.grind}', 1)" class="px-2 py-0.5 text-xs text-on-surface-variant hover:text-white">+</button>
                    </div>
                </div>
            `;
            container.appendChild(row);
        });

        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        let discount = 0;
        if (appliedPromo === 'COFFEE10') {
            discount = Math.floor(subtotal * 0.10);
            document.getElementById('discount-row').classList.remove('hidden');
            document.getElementById('cart-discount').textContent = `-$${discount}`;
        } else {
            document.getElementById('discount-row').classList.add('hidden');
        }

        const shipping = subtotal > 1500 ? 0 : 100;
        const tax = Math.floor((subtotal - discount) * 0.05);
        const total = (subtotal - discount) + shipping + tax;

        document.getElementById('cart-subtotal').textContent = `$${subtotal}`;
        document.getElementById('cart-shipping').textContent = shipping === 0 ? 'FREE' : `$${shipping}`;
        document.getElementById('cart-tax').textContent = `$${tax}`;
        document.getElementById('cart-total').textContent = `$${total}`;
    }

    // ================= CHECKOUT Drawer Workflow =================
    function openCheckoutDrawer() {
        const subtotalStr = document.getElementById('cart-subtotal').textContent;
        const totalStr = document.getElementById('cart-total').textContent;

        document.getElementById('checkout-subtotal').textContent = subtotalStr;
        document.getElementById('checkout-total').textContent = totalStr;

        closeAllDrawers();
        
        const chk = document.getElementById('checkout-drawer');
        chk.classList.remove('translate-x-full');
        chk.classList.add('translate-x-0');
        document.getElementById('body-overlay').classList.remove('pointer-events-none', 'opacity-0');
    }

    function closeCheckoutDrawer() {
        document.getElementById('checkout-drawer').classList.add('translate-x-full');
        document.getElementById('checkout-drawer').classList.remove('translate-x-0');
        document.getElementById('body-overlay').classList.add('pointer-events-none', 'opacity-0');
    }

    function formatCardNumber(input) {
        let v = input.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
        let matches = v.match(/\d{4,16}/g);
        let match = matches && matches[0] || '';
        let parts = [];
        for (let i=0, len=match.length; i<len; i+=4) {
            parts.push(match.substring(i, i+4));
        }
        input.value = parts.length > 0 ? parts.join(' ') : v;
    }

    function formatExpiry(input) {
        let v = input.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
        input.value = v.length >= 2 ? v.substring(0, 2) + '/' + v.substring(2, 4) : v;
    }

    function formatCVV(input) {
        input.value = input.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
    }

    // Process secure payment transaction & save to SQLite DB via AJAX fetch
    function handlePlaceOrder(e) {
        e.preventDefault();
        const payOverlay = document.getElementById('payment-overlay');
        payOverlay.classList.remove('hidden');

        // Compile order data
        const checkoutForm = document.getElementById('checkout-form');
        const elements = checkoutForm.elements;
        const orderData = {
            customer_name: elements[0].value,
            email: elements[1].value,
            phone: elements[2].value,
            zip: elements[3].value,
            address: elements[4].value,
            items: cart,
            promo: appliedPromo
        };

        // Submit to PHP dynamic API endpoint
        fetch('api/checkout.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(orderData)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                setTimeout(() => {
                    document.getElementById('receipt-id').textContent = `#${data.ref_id}`;
                    document.getElementById('receipt-total').textContent = `$${data.total}`;
                    payOverlay.classList.add('hidden');
                    document.getElementById('receipt-overlay').classList.remove('hidden');
                    triggerConfetti();
                }, 2000);
            } else {
                alert("Payment gateway rejection: " + (data.error || "Please check card entries."));
                payOverlay.classList.add('hidden');
            }
        })
        .catch(err => {
            console.error("Order execution failure:", err);
            alert("Backend database communication breakdown. Please check server connections.");
            payOverlay.classList.add('hidden');
        });
    }

    function triggerConfetti() {
        const canvas = document.getElementById('bg-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const colors = ['#e3c19f', '#B87333', '#ffffff'];
        const confetti = [];

        for (let i = 0; i < 60; i++) {
            confetti.push({
                x: canvas.width / 2 + (Math.random() - 0.5) * 100,
                y: canvas.height * 0.4,
                vx: (Math.random() - 0.5) * 8,
                vy: -4 - Math.random() * 8,
                color: colors[Math.floor(Math.random()*colors.length)],
                size: 3 + Math.random() * 4,
                life: 0,
                maxLife: 100 + Math.random() * 50
            });
        }

        function runConfetti() {
            let active = false;
            confetti.forEach(c => {
                if (c.life < c.maxLife) {
                    active = true;
                    c.life++;
                    c.vy += 0.25;
                    c.x += c.vx;
                    c.y += c.vy;

                    ctx.save();
                    ctx.beginPath();
                    ctx.fillStyle = c.color;
                    ctx.globalAlpha = (1 - (c.life / c.maxLife));
                    ctx.arc(c.x, c.y, c.size, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                }
            });
            if (active) requestAnimationFrame(runConfetti);
        }
        runConfetti();
    }

    function finishCheckout() {
        cart = [];
        appliedPromo = null;
        document.getElementById('promo-input').value = '';
        document.getElementById('promo-feedback').classList.add('hidden');

        renderCart();
        closeCheckoutDrawer();
        
        document.getElementById('receipt-overlay').classList.add('hidden');
        document.getElementById('checkout-form').reset();
    }

    // ================= DYNAMIC SOMMELIER CHAT =================
    const SOMMELIER_STEPS = {
        start: {
            text: "Welcome to Coffee Creations, seeker of the perfect cup. I am your Sommelier. Allow me to design your morning ritual. Tell me, what note characterizes your ideal brew?",
            options: [
                { text: "Bold, dark, and chocolatey", next: "profile-bold" },
                { text: "Velvety vanilla sweetness", next: "profile-sweet" },
                { text: "Bright, rich, and nutty", next: "profile-nutty" }
            ]
        },
        "profile-bold": {
            text: "A grand choice. You value strength and heavy creaminess. Our artisanal **Mocha** is roasted deep in the Nilgiris to coaxe notes of dark fudge and cocoa nibs. What is your preferred brewing medium?",
            options: [
                { text: "Fine Espresso", action: "cart-add", prodId: "mocha", grind: "Fine Espresso" },
                { text: "Whole Bean", action: "cart-add", prodId: "mocha", grind: "Whole Bean" },
                { text: "Go back to taste profile selection", next: "start" }
            ]
        },
        "profile-sweet": {
            text: "Ah, a sweet luxury. Our holiday and dessert blends, like **Pecan Pie** and **Cinnabun**, are delicately infused with molasses, vanilla icing, and butterscotch. Select your favorite cinnabun recipe prep:",
            options: [
                { text: "Medium Pour Over", action: "cart-add", prodId: "cinnabun", grind: "Medium Pour Over" },
                { text: "Whole Bean", action: "cart-add", prodId: "cinnabun", grind: "Whole Bean" },
                { text: "Go back to taste profile selection", next: "start" }
            ]
        },
        "profile-nutty": {
            text: "An organic medium roast perfection. **Cinnamon Hazelnut** features Araku Valley organic beans paired with notes of toasted hazelnut and warm cinnamon bark. Select your grind profile:",
            options: [
                { text: "Medium Pour Over", action: "cart-add", prodId: "cinnamon-hazelnut", grind: "Medium Pour Over" },
                { text: "Whole Bean", action: "cart-add", prodId: "cinnamon-hazelnut", grind: "Whole Bean" },
                { text: "Go back to taste profile selection", next: "start" }
            ]
        }
    };

    function initSommelier() {
        renderSommelierStep('start');
    }

    function toggleSommelierChat() {
        const chat = document.getElementById('sommelier-chat');
        const active = chat.classList.contains('opacity-100');
        if (active) {
            chat.classList.add('opacity-0', 'translate-y-12', 'pointer-events-none');
            chat.classList.remove('opacity-100', 'translate-y-0');
        } else {
            chat.classList.remove('opacity-0', 'translate-y-12', 'pointer-events-none');
            chat.classList.add('opacity-100', 'translate-y-0');
        }
    }

    function renderSommelierStep(stepId) {
        const step = SOMMELIER_STEPS[stepId];
        if (!step) return;

        addSommelierMessage(step.text);
        
        const optPanel = document.getElementById('chat-options-panel');
        optPanel.innerHTML = '';

        step.options.forEach(opt => {
            const btn = document.createElement('button');
            btn.className = "w-full border border-warm-gray/25 hover:border-primary text-left px-4 py-2.5 rounded text-xs text-on-surface-variant hover:text-white transition-all bg-obsidian-black/50 active:bg-primary/10";
            btn.textContent = opt.text;
            btn.onclick = () => {
                addUserMessage(opt.text);
                if (opt.action === 'cart-add') {
                    addToCart(opt.prodId, 1, opt.grind);
                    addSommelierMessage(`Excellent. I have configured your bag with 1 bag of ${PRODUCTS[opt.prodId].title} (${opt.grind}). It is waiting for your checkout!`);
                    optPanel.innerHTML = '';
                    const bagBtn = document.createElement('button');
                    bagBtn.className = "w-full bg-primary hover:bg-copper-accent text-on-primary hover:text-white text-center py-3 rounded text-xs font-semibold font-button transition-all";
                    bagBtn.textContent = "OPEN SHOPPING BAG";
                    bagBtn.onclick = () => {
                        toggleSommelierChat();
                        toggleCartDrawer();
                    };
                    optPanel.appendChild(bagBtn);

                    const startBtn = document.createElement('button');
                    startBtn.className = "w-full border border-warm-gray/20 text-center py-2.5 rounded text-xs text-on-surface-variant hover:text-white mt-2 transition-all";
                    startBtn.textContent = "CONSULT SOMMELIER AGAIN";
                    startBtn.onclick = () => renderSommelierStep('start');
                    optPanel.appendChild(startBtn);
                } else {
                    setTimeout(() => {
                        renderSommelierStep(opt.next);
                    }, 500);
                }
            };
            optPanel.appendChild(btn);
        });
    }

    function addSommelierMessage(text) {
        const chatMessages = document.getElementById('chat-messages');
        const wrapper = document.createElement('div');
        wrapper.className = "flex gap-3 items-start";
        wrapper.innerHTML = `
            <div class="bg-primary/10 border border-primary/20 p-2 rounded-full text-primary shrink-0">
                <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">restaurant_menu</span>
            </div>
            <div class="bg-charcoal-deep border border-warm-gray/10 p-3 rounded-lg text-xs leading-relaxed text-on-surface-variant max-w-[80%]">
                ${text}
            </div>
        `;
        chatMessages.appendChild(wrapper);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function addUserMessage(text) {
        const chatMessages = document.getElementById('chat-messages');
        const wrapper = document.createElement('div');
        wrapper.className = "flex gap-3 items-start justify-end";
        wrapper.innerHTML = `
            <div class="bg-primary text-on-primary p-3 rounded-lg text-xs leading-relaxed max-w-[80%]">
                ${text}
            </div>
        `;
        chatMessages.appendChild(wrapper);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // ================= BACKGROUND PARTICLES SIMULATION =================
    function initBackgroundCanvas() {
        const canvas = document.getElementById('bg-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        let width = window.innerWidth;
        let height = window.innerHeight;
        canvas.width = width;
        canvas.height = height;

        window.addEventListener('resize', () => {
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = width;
            canvas.height = height;
        });

        const particles = [];
        const maxParticles = 24;
        let lastScrollY = window.scrollY;
        let mouse = { x: 0, y: 0, active: false };

        window.addEventListener('mousemove', (e) => {
            mouse.x = e.clientX;
            mouse.y = e.clientY;
            mouse.active = true;
        });
        window.addEventListener('mouseleave', () => {
            mouse.active = false;
        });

        class BackgroundParticle {
            constructor() {
                this.reset(true);
            }

            reset(initial = false) {
                this.x = Math.random() * width;
                this.y = initial ? Math.random() * height : -20;
                this.size = 5 + Math.random() * 9;
                this.speed = 0.3 + Math.random() * 0.5;
                this.rotation = Math.random() * Math.PI * 2;
                this.rotSpeed = (Math.random() - 0.5) * 0.01;
                this.swaySpeed = 0.005 + Math.random() * 0.005;
                this.swayAmp = 0.2 + Math.random() * 0.4;
                this.type = Math.random() > 0.45 ? 'bean' : 'leaf';
                this.color = Math.random() > 0.5 ? '#B87333' : '#e3c19f';
            }

            update() {
                this.y += this.speed;
                this.rotation += this.rotSpeed;
                this.x += Math.sin(this.y * this.swaySpeed) * this.swayAmp;

                const currentScroll = window.scrollY;
                const deltaScroll = currentScroll - lastScrollY;
                this.y -= deltaScroll * 0.25;

                if (mouse.active) {
                    const dx = mouse.x - this.x;
                    const dy = mouse.y - this.y;
                    const dist = Math.sqrt(dx*dx + dy*dy);
                    if (dist < 120) {
                        const strength = (120 - dist) / 120;
                        this.x -= (dx / dist) * strength * 1.5;
                    }
                }

                if (this.y > height + 20) {
                    this.reset();
                } else if (this.y < -30) {
                    this.y = height + 10;
                }
                if (this.x > width + 20) this.x = -10;
                else if (this.x < -20) this.x = width + 10;
            }

            draw() {
                ctx.save();
                ctx.translate(this.x, this.y);
                ctx.rotate(this.rotation);
                ctx.strokeStyle = this.color;
                ctx.lineWidth = 0.8;
                ctx.globalAlpha = 0.2;

                if (this.type === 'bean') {
                    ctx.beginPath();
                    ctx.ellipse(0, 0, this.size, this.size * 0.65, 0, 0, Math.PI * 2);
                    ctx.stroke();
                    ctx.beginPath();
                    ctx.moveTo(-this.size, 0);
                    ctx.quadraticCurveTo(0, this.size * 0.15, this.size, 0);
                    ctx.stroke();
                } else {
                    ctx.beginPath();
                    ctx.moveTo(-this.size, 0);
                    ctx.quadraticCurveTo(0, -this.size * 0.5, this.size, 0);
                    ctx.quadraticCurveTo(0, this.size * 0.5, -this.size, 0);
                    ctx.stroke();
                    ctx.beginPath();
                    ctx.moveTo(-this.size, 0);
                    ctx.lineTo(this.size * 0.5, 0);
                    ctx.stroke();
                }
                ctx.restore();
            }
        }

        for (let i = 0; i < maxParticles; i++) {
            particles.push(new BackgroundParticle());
        }

        function animateBg() {
            ctx.clearRect(0, 0, width, height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            lastScrollY = window.scrollY;
            requestAnimationFrame(animateBg);
        }
        animateBg();
    }

    // ================= 3D CARD HOVER TILT EFFECT =================
    function init3dTilt() {
        const cards = document.querySelectorAll('.tilt-card');
        cards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / centerY) * -12;
                const rotateY = ((x - centerX) / centerX) * 12;
                
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.03, 1.03, 1.03)`;
                card.style.borderColor = 'rgba(184, 115, 51, 0.4)';
            });
            
            card.style.transformStyle = 'preserve-3d';
            card.addEventListener('mouseleave', () => {
                card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)`;
                card.style.borderColor = 'rgba(61, 58, 56, 0.1)';
            });
        });
    }
</script>
