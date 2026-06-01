<?php
// shop.php
// Coffee Creations boutique catalog page powered by SQLite database
require_once 'includes/db.php';
$currentPage = 'shop';
$pageTitle = "COFFEE CREATIONS | Flavored Coffee Collection";
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<?php include 'includes/head.php'; ?>
<body class="bg-obsidian-black text-on-surface font-body-md selection:bg-copper-accent selection:text-obsidian-black overflow-x-hidden relative">

    <!-- Falling Coffee Beans & Leaves background canvas -->
    <canvas id="bg-canvas" class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 opacity-[0.18]"></canvas>

    <?php include 'includes/navbar.php'; ?>

    <main class="pt-24 min-h-screen relative z-10">
        <!-- Shop Header Section -->
        <section class="py-20 text-center relative overflow-hidden">
            <div class="max-w-3xl mx-auto px-margin-mobile">
                <span class="font-label-caps text-label-caps text-copper-accent mb-4 block tracking-widest">FLAVORED COLLECTION</span>
                <h1 class="font-display-lg text-display-lg text-white mb-6">Coffee Creations Boutique</h1>
                <p class="font-body-lg text-on-surface-variant leading-relaxed max-w-2xl mx-auto mb-10">
                    Sourced from premium, sustainably harvested single-origins and infused with organic dessert notes. Indulge in our 13 hand-crafted recipes designed for absolute sensory perfection.
                </p>
                
                <!-- Category filtering tags -->
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <button onclick="filterShop('all')" id="shop-all" class="px-5 py-2 rounded-full font-label-caps text-[10px] border border-copper-accent bg-copper-accent text-white transition-all">ALL FLAVORS</button>
                    <button onclick="filterShop('sweet')" id="shop-sweet" class="px-5 py-2 rounded-full font-label-caps text-[10px] border border-warm-gray/25 hover:border-primary text-on-surface-variant hover:text-white transition-all">SWEET & VELVETY</button>
                    <button onclick="filterShop('nutty')" id="shop-nutty" class="px-5 py-2 rounded-full font-label-caps text-[10px] border border-warm-gray/25 hover:border-primary text-on-surface-variant hover:text-white transition-all">NUTTY BLENDS</button>
                    <button onclick="filterShop('chocolatey')" id="shop-chocolatey" class="px-5 py-2 rounded-full font-label-caps text-[10px] border border-warm-gray/25 hover:border-primary text-on-surface-variant hover:text-white transition-all">CHOCOLATEY RITUALS</button>
                </div>
            </div>
        </section>

        <!-- Product Grid -->
        <section class="pb-32">
            <div id="shop-grid" class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php
                try {
                    // Fetch flavored products from SQLite database (excludng bestsellers)
                    $products = $pdo->query("SELECT * FROM products WHERE category != 'bestseller'")->fetchAll();
                    foreach ($products as $prod) {
                        $grinds = json_decode($prod['grinds'], true);
                        $firstGrind = $grinds[0];
                        
                        // Define glassmorphic category badges
                        $badgeColor = 'bg-copper-accent';
                        if ($prod['category'] === 'sweet') {
                            $badgeColor = 'bg-primary text-obsidian-black';
                        } else if ($prod['category'] === 'chocolatey') {
                            $badgeColor = 'bg-amber-900 text-white';
                        }
                        ?>
                        <div class="shop-item group relative bg-charcoal-deep/45 p-4 rounded-xl border border-warm-gray/10 hover:border-copper-accent/20 transition-all duration-500 tilt-card" data-category="<?php echo htmlspecialchars($prod['category']); ?>">
                            <div class="overflow-hidden bg-charcoal-deep mb-6 rounded relative aspect-[4/5]">
                                <img class="w-full h-full object-cover opacity-85 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700" alt="<?php echo htmlspecialchars($prod['title']); ?>" src="<?php echo htmlspecialchars($prod['image']); ?>"/>
                                <div class="absolute top-4 left-4 <?php echo $badgeColor; ?> font-label-caps text-[9px] px-3 py-1 shadow uppercase"><?php echo htmlspecialchars($prod['category']); ?></div>
                            </div>
                            <div class="flex justify-between items-start mb-2 px-2">
                                <h3 class="font-headline-md text-white text-[16px] truncate max-w-[70%]" title="<?php echo htmlspecialchars($prod['title']); ?>"><?php echo htmlspecialchars($prod['title']); ?></h3>
                                <span class="font-label-caps text-[9px] text-primary bg-primary/10 px-2 py-0.5 rounded uppercase"><?php echo htmlspecialchars($prod['roast']); ?></span>
                            </div>
                            <p class="text-primary font-bold mb-6 px-2">$<?php echo htmlspecialchars($prod['price']); ?></p>
                            <div class="flex gap-2">
                                <button onclick="openProductModal('<?php echo $prod['id']; ?>')" class="flex-1 border border-warm-gray/30 py-3 font-button text-[12px] hover:border-primary hover:text-white transition-all duration-300 rounded">VIEW DETAILS</button>
                                <button onclick="addImmediateToCart('<?php echo $prod['id']; ?>', '<?php echo htmlspecialchars($firstGrind); ?>')" class="bg-primary text-on-primary p-3 hover:bg-copper-accent hover:text-white transition-all duration-300 rounded" title="Quick Add to Bag">
                                    <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                                </button>
                            </div>
                        </div>
                        <?php
                    }
                } catch (PDOException $e) {
                    echo "<p class='text-rose-400 col-span-3 text-center'>Error loading dynamic catalog products from database.</p>";
                }
                ?>
            </div>
        </section>
    </main>

    <!-- JS for category filtering -->
    <script>
        function filterShop(category) {
            const items = document.querySelectorAll('.shop-item');
            const chips = ['all', 'sweet', 'nutty', 'chocolatey'];
            
            chips.forEach(c => {
                const btn = document.getElementById(`shop-${c}`);
                if (c === category) {
                    btn.classList.add('bg-copper-accent', 'border-copper-accent', 'text-white');
                    btn.classList.remove('border-warm-gray/25', 'text-on-surface-variant');
                } else {
                    btn.classList.remove('bg-copper-accent', 'border-copper-accent', 'text-white');
                    btn.classList.add('border-warm-gray/25', 'text-on-surface-variant');
                }
            });

            items.forEach(item => {
                const type = item.getAttribute('data-category');
                if (category === 'all' || type === category) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 50);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.9)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        }
    </script>

    <?php include 'includes/cart_drawer.php'; ?>
    <?php include 'includes/sommelier.php'; ?>
    <?php include 'includes/footer.php'; ?>
</body>
</html>
