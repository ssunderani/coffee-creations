<?php
// includes/navbar.php
// Common Navbar and Mobile Drawer component
if (!isset($currentPage)) {
    $currentPage = '';
}
?>
<!-- TopNavBar Component -->
<nav class="fixed top-0 w-full z-50 bg-obsidian-black/85 backdrop-blur-md border-b border-warm-gray/10">
    <div class="flex justify-between items-center max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-unit">
        <div class="font-display-lg text-headline-md tracking-tighter text-primary cursor-pointer select-none" onclick="location.href='index.php'">COFFEE CREATIONS</div>
        <div class="hidden md:flex gap-8">
            <a class="<?php echo $currentPage == 'home' ? 'text-primary border-b border-copper-accent pb-1' : 'text-on-surface-variant hover:text-on-surface'; ?> transition-colors duration-300 font-label-caps text-label-caps" href="index.php">Home</a>
            <a class="<?php echo $currentPage == 'shop' ? 'text-primary border-b border-copper-accent pb-1' : 'text-on-surface-variant hover:text-on-surface'; ?> transition-colors duration-300 font-label-caps text-label-caps" href="shop.php">Shop</a>
            <a class="text-on-surface-variant hover:text-on-surface transition-colors duration-300 font-label-caps text-label-caps" href="index.php#ritual-section">Ritual</a>
            <a class="text-on-surface-variant hover:text-on-surface transition-colors duration-300 font-label-caps text-label-caps" href="index.php#process-section">Process</a>
            <a class="<?php echo $currentPage == 'contact' ? 'text-primary border-b border-copper-accent pb-1' : 'text-on-surface-variant hover:text-on-surface'; ?> transition-colors duration-300 font-label-caps text-label-caps" href="contact.php">Contact</a>
        </div>
        <div class="flex items-center gap-2">
            <button class="p-2 hover:text-copper-accent transition-all duration-300 relative" onclick="toggleCartDrawer()">
                <span class="material-symbols-outlined text-[24px]">shopping_bag</span>
                <span id="cart-badge" class="absolute -top-1 -right-1 bg-copper-accent text-white font-label-caps text-[9px] w-5 h-5 rounded-full flex items-center justify-center hidden">0</span>
            </button>
            <button class="p-2 hover:text-copper-accent transition-all duration-300 md:hidden" onclick="toggleMobileMenu()">
                <span class="material-symbols-outlined text-[24px]">menu</span>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Menu Drawer Panel -->
<div id="mobile-menu" class="fixed inset-y-0 left-0 w-full max-w-[280px] bg-charcoal-deep border-r border-warm-gray/20 z-50 transform -translate-x-full transition-transform duration-500 shadow-2xl flex flex-col justify-between md:hidden">
    <div>
        <div class="p-6 border-b border-warm-gray/10 flex justify-between items-center bg-obsidian-black">
            <div class="font-display-lg text-[22px] tracking-tighter text-primary">CREATIONS</div>
            <button onclick="toggleMobileMenu()" class="p-2 text-on-surface-variant hover:text-white transition-colors duration-300">
                <span class="material-symbols-outlined text-[24px]">close</span>
            </button>
        </div>
        <div class="flex flex-col p-6 gap-6">
            <a href="index.php" class="<?php echo $currentPage == 'home' ? 'text-primary border-b border-copper-accent/30 pb-2' : 'text-on-surface-variant hover:text-on-surface border-b border-warm-gray/10 pb-2'; ?> font-label-caps text-sm block cursor-pointer transition-colors duration-300">Home</a>
            <a href="shop.php" class="<?php echo $currentPage == 'shop' ? 'text-primary border-b border-copper-accent/30 pb-2' : 'text-on-surface-variant hover:text-on-surface border-b border-warm-gray/10 pb-2'; ?> font-label-caps text-sm block cursor-pointer transition-colors duration-300">Shop</a>
            <a href="index.php#ritual-section" class="text-on-surface-variant hover:text-on-surface transition-colors duration-300 font-label-caps text-sm border-b border-warm-gray/10 pb-2 block cursor-pointer">Ritual</a>
            <a href="index.php#process-section" class="text-on-surface-variant hover:text-on-surface transition-colors duration-300 font-label-caps text-sm border-b border-warm-gray/10 pb-2 block cursor-pointer">Process</a>
            <a href="contact.php" class="<?php echo $currentPage == 'contact' ? 'text-primary border-b border-copper-accent/30 pb-2' : 'text-on-surface-variant hover:text-on-surface border-b border-warm-gray/10 pb-2'; ?> font-label-caps text-sm block cursor-pointer transition-colors duration-300">Contact</a>
        </div>
    </div>
    <div class="p-6 bg-obsidian-black border-t border-warm-gray/10 flex flex-col gap-3">
        <button onclick="toggleMobileMenu(); toggleSommelierChat();" class="w-full border border-primary hover:bg-primary hover:text-on-primary text-primary py-3 rounded text-xs font-semibold font-button transition-all flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[16px]">restaurant_menu</span>
            SOMMELIER CONSULT
        </button>
    </div>
</div>
