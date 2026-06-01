<!-- includes/product_modal.php -->
<!-- Product Quick-View Modal -->
<div id="product-modal" class="fixed inset-0 bg-obsidian-black/90 backdrop-blur-md z-[100] flex items-center justify-center opacity-0 pointer-events-none transition-all duration-500 p-4">
    <div class="bg-charcoal-deep max-w-4xl w-full rounded-2xl border border-warm-gray/15 overflow-hidden shadow-2xl relative grid grid-cols-1 md:grid-cols-12 max-h-[90vh] overflow-y-auto">
        <!-- Close Modal -->
        <button onclick="closeProductModal()" class="absolute top-4 right-4 z-20 bg-obsidian-black/60 hover:bg-obsidian-black text-white p-2 rounded-full border border-warm-gray/10 transition-colors duration-300">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>

        <!-- Left: Zoomable Product Image -->
        <div class="md:col-span-6 relative bg-obsidian-black overflow-hidden group/zoom min-h-[300px]">
            <img id="modal-image" class="w-full h-full object-cover opacity-90 group-hover/zoom:scale-110 transition-transform duration-700 absolute inset-0" alt="Quick view Product detail shot"/>
            <div class="absolute inset-0 bg-gradient-to-t from-charcoal-deep to-transparent opacity-60 pointer-events-none"></div>
        </div>

        <!-- Right: Product Specific Details -->
        <div class="md:col-span-6 p-8 flex flex-col justify-between">
            <div>
                <!-- Headline Info -->
                <div class="flex justify-between items-start mb-2">
                    <h3 id="modal-title" class="font-display-lg text-headline-lg text-white">Product Title</h3>
                    <span id="modal-roast-badge" class="font-label-caps text-[10px] text-primary bg-primary/10 px-3 py-1 rounded-full uppercase">Roast</span>
                </div>
                <p id="modal-price" class="text-primary font-bold text-lg mb-6">$0</p>
                <p id="modal-desc" class="font-body-md text-sm text-on-surface-variant leading-relaxed mb-6">Product details description body copy.</p>
                
                <!-- Interactive Grind Chip Picker -->
                <div class="mb-6">
                    <label class="block text-xs font-label-caps text-on-surface-variant mb-3 tracking-widest">GRIND SELECTION</label>
                    <div class="grid grid-cols-2 gap-2" id="grind-container">
                        <!-- Injected dynamically by JS -->
                    </div>
                </div>

                <!-- Visual attributes progress graphs -->
                <div class="space-y-4 mb-8">
                    <div>
                        <div class="flex justify-between text-xs text-on-surface-variant mb-1 font-label-caps">
                            <span>Aroma Profile</span>
                            <span id="profile-aroma-val" class="text-white font-semibold">0%</span>
                        </div>
                        <div class="h-1.5 w-full bg-obsidian-black rounded-full overflow-hidden">
                            <div id="profile-aroma-bar" class="h-full bg-primary rounded-full w-0 transition-all duration-1000 ease-out"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs text-on-surface-variant mb-1 font-label-caps">
                            <span>Acidity Brightness</span>
                            <span id="profile-acid-val" class="text-white font-semibold">0%</span>
                        </div>
                        <div class="h-1.5 w-full bg-obsidian-black rounded-full overflow-hidden">
                            <div id="profile-acid-bar" class="h-full bg-copper-accent rounded-full w-0 transition-all duration-1000 ease-out"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs text-on-surface-variant mb-1 font-label-caps">
                            <span>Body Depth</span>
                            <span id="profile-body-val" class="text-white font-semibold">0%</span>
                        </div>
                        <div class="h-1.5 w-full bg-obsidian-black rounded-full overflow-hidden">
                            <div id="profile-body-bar" class="h-full bg-white rounded-full w-0 transition-all duration-1000 ease-out"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quantity Control & Purchase -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border border-warm-gray/25 p-3 rounded bg-obsidian-black/45">
                    <span class="text-xs font-label-caps text-on-surface-variant">BATCH QUANTITY</span>
                    <div class="flex items-center gap-4">
                        <button onclick="decrementModalQty()" class="text-on-surface-variant hover:text-white font-bold p-1">-</button>
                        <span id="modal-qty" class="text-white font-semibold text-sm">1</span>
                        <button onclick="incrementModalQty()" class="text-on-surface-variant hover:text-white font-bold p-1">+</button>
                    </div>
                </div>
                <button id="modal-add-btn" class="w-full bg-primary hover:bg-copper-accent text-on-primary hover:text-white py-4 rounded font-button text-sm tracking-widest transition-all duration-300 shadow-lg flex items-center justify-center gap-2">
                    ADD TO BAG ($0)
                </button>
            </div>
        </div>
    </div>
</div>
