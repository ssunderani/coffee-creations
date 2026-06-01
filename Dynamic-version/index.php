<?php
// index.php
// Main landing page for Coffee Creations dynamic store
require_once 'includes/db.php';
$currentPage = 'home';
$pageTitle = "COFFEE CREATIONS | Coffee Creations Roasters";
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<?php include 'includes/head.php'; ?>
<body class="bg-obsidian-black text-on-surface font-body-md selection:bg-copper-accent selection:text-obsidian-black overflow-x-hidden relative">

    <!-- Falling Coffee Beans & Leaves background canvas -->
    <canvas id="bg-canvas" class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 opacity-[0.18]"></canvas>

    <?php include 'includes/navbar.php'; ?>

    <main class="pt-0 relative z-10">
        <!-- Hero Section: French Vanilla -->
        <section class="relative min-h-screen flex items-center overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img class="w-full h-full object-cover" alt="Coffee mug flatlay background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBnPIlclPuyzCQ0bs3hoz5yQmApl6O6LvmCbfmKz6uc8ng7-Gzw26HZ87FS4PGT9-JJdmiDqKjep0Y2a35aFgWiKgfmPgdxmQSZoVlx48u4lMfBnZ1Phlh9JvGp9SP2sI8u1-84nwf0ukoOL0MLqVA-XLFOPxFtvGKkJIxKQ9X4EiBWBmRh0QOWUVoTyzXDVHfnTeHGeDghhmbZ-t90_E_oukd1LHmvHqDj1NMhl0YUfioa6a9kHdiwarBF22tVe4WGUam6bsVt9GCI"/>
                <div class="absolute inset-0 hero-gradient"></div>
            </div>
            <div class="relative z-10 max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop w-full grid grid-cols-1 lg:grid-cols-12 gap-12 items-center pt-20">
                <div class="lg:col-span-7 max-w-2xl text-left">
                    <span class="font-label-caps text-label-caps text-primary tracking-widest block mb-4">PREMIUM ROAST</span>
                    <h1 class="font-display-lg text-display-lg text-white mb-6 leading-tight">French<br/>Vanilla</h1>
                    <p class="font-headline-md text-headline-md text-primary italic mb-8">Smooth, sweet, elegant.</p>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-8">
                        <div class="text-on-surface-variant max-w-sm">
                            <p class="font-body-md text-body-md leading-relaxed">Velvety French roast kissed with natural Madagascar vanilla for a luxurious morning ritual.</p>
                        </div>
                        <div class="flex flex-col items-start">
                            <span class="text-headline-md font-bold text-white mb-4">$999 <span class="text-body-md font-normal text-on-surface-variant">per 250g bag</span></span>
                            <button onclick="openProductModal('vanilla-french')" class="bg-primary text-on-primary px-8 py-4 font-button text-button hover:bg-copper-accent hover:text-white transition-all duration-300 flex items-center gap-2 rounded shadow-lg">
                                SHOP FRENCH VANILLA <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Premium Glassmorphic Cup Overlay Graphic (Right Side Desktop) -->
                <div class="lg:col-span-5 hidden lg:flex flex-col items-center justify-center relative w-[420px] h-[420px] bg-charcoal-deep/30 backdrop-blur-md border border-warm-gray/10 rounded-full p-8 shadow-2xl group/cup cursor-pointer mx-auto">
                    <!-- Glowing circular rings -->
                    <div class="absolute inset-0 border border-copper-accent/25 rounded-full animate-[ping_8s_infinite] opacity-30"></div>
                    <div class="absolute -inset-4 border border-warm-gray/5 rounded-full"></div>
                    
                    <!-- Ceramic Mug Graphic and Steaming Canvas Overlay -->
                    <div class="relative w-64 h-64 flex items-center justify-center">
                        <canvas id="steam-canvas" class="absolute bottom-24 left-1/2 -translate-x-1/2 w-64 h-80 z-20 pointer-events-none"></canvas>
                        
                        <svg class="w-48 h-48 drop-shadow-[0_20px_35px_rgba(0,0,0,0.85)] z-10 transition-transform duration-500 group-hover/cup:scale-105" viewBox="0 0 100 100" fill="none">
                            <path d="M25 35 C25 65, 30 75, 50 75 C70 75, 75 65, 75 35 Z" fill="#1C1B1B" stroke="#B87333" stroke-width="1.2" opacity="0.9" />
                            <ellipse cx="50" cy="35" rx="25" ry="6" fill="#2C1810" stroke="#e3c19f" stroke-width="1.2" />
                            <ellipse cx="50" cy="35" rx="23" ry="4.8" fill="url(#crema-gradient)" />
                            <path d="M74 42 C85 42, 85 58, 74 58" stroke="#B87333" stroke-width="2.5" stroke-linecap="round" fill="none" />
                            
                            <defs>
                                <radialGradient id="crema-gradient" cx="50%" cy="50%" r="50%">
                                    <stop offset="0%" stop-color="#e3c19f" />
                                    <stop offset="35%" stop-color="#B87333" />
                                    <stop offset="100%" stop-color="#2C1810" />
                                </radialGradient>
                            </defs>
                        </svg>
                        
                        <!-- Base Slate Coaster -->
                        <div class="absolute bottom-6 w-56 h-3 bg-obsidian-black border border-warm-gray/25 rounded-full shadow-lg z-0"></div>
                    </div>
                    <span class="absolute bottom-8 font-label-caps text-[10px] text-primary/70 tracking-widest opacity-80 group-hover/cup:opacity-100 transition-opacity duration-300">HOVER CUP TO STIR STEAM</span>
                </div>
            </div>
            
            <!-- Scroll Indicator -->
            <div class="absolute bottom-12 left-1/2 -translate-x-1/2 flex flex-col items-center gap-4 text-on-surface-variant/50">
                <span class="font-label-caps text-[10px] tracking-widest">SCROLL TO EXPLORE</span>
                <div class="w-[1px] h-12 bg-gradient-to-b from-primary to-transparent"></div>
            </div>
        </section>

        <!-- The Ritual Section -->
        <section id="ritual-section" class="py-32 bg-charcoal-deep overflow-hidden">
            <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
                <div class="relative group">
                    <div class="absolute -inset-4 border border-warm-gray/20 rounded-lg group-hover:border-copper-accent/30 transition-colors duration-500"></div>
                    <img class="relative z-10 w-full aspect-[4/5] object-cover grayscale-[0.2] hover:grayscale-0 transition-all duration-700 rounded shadow-2xl" alt="Barista performing drip pour coffee brewing" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDOn7Myd67TaJY2KHyyIGmoClKCa01OTRapxATUh7WG54pSkw4TL7PyJ-dSWosD7ucVztTszfpXfzYJosX-g9ow1cUEK-o0LDnjvZO_9fle4GzBusgx5GxQ8K7FTHzU5r4dVNJfQPS2Hp1qtBW-1QwuPcEF3q9XHOeONqHKYgTPcPnr4z6mrC-Gdp2Ps-G4YoZLBvLgnOO7eWJ5y3mlN11BEvSPxYdHndXWrD-dMd6uAhW6D8QKJ6QzeYnjr_paAspp-zIXpeQgruBW"/>
                </div>
                <div>
                    <span class="font-label-caps text-label-caps text-copper-accent mb-4 block">THE RITUAL</span>
                    <h2 class="font-headline-lg text-headline-lg text-white mb-8">Perfect Pour, Every Time</h2>
                    <p class="font-body-lg text-body-lg text-on-surface-variant mb-12 leading-relaxed">
                        Coffee isn't just a beverage; it's a moment of pause in a chaotic world. Watch as we master the art of the pour, delivering liquid gold straight to your cup.
                    </p>
                    <button onclick="location.href='shop.php'" class="border border-warm-gray px-8 py-4 font-button text-button hover:border-copper-accent hover:text-copper-accent transition-all duration-300 rounded">
                        EXPERIENCE IT
                    </button>
                </div>
            </div>
        </section>

        <!-- Testimonials Bento Grid -->
        <section class="py-32 bg-obsidian-black relative">
            <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop relative z-10">
                <h2 class="font-display-lg text-headline-lg text-center mb-24 text-white">What Our Customers Say</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    <!-- Testimonial 1 -->
                    <div class="tilt-card bg-charcoal-deep p-8 border border-warm-gray/10 flex flex-col justify-between hover:border-primary/30 transition-all duration-300 rounded shadow-xl">
                        <div>
                            <div class="flex items-center gap-2 mb-6">
                                <span class="text-copper-accent">★★★★★</span>
                                <span class="font-label-caps text-[10px] text-primary/60 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified</span> VERIFIED CUSTOMER
                                </span>
                            </div>
                            <p class="font-body-md text-on-surface-variant italic mb-8">"Well rounded coffee - always tastes good. Extremely fast dispatch and beautiful minimalist packaging. The French Vanilla blend is stellar."</p>
                        </div>
                        <div class="flex justify-between items-end mt-4">
                            <span class="font-headline-md text-primary text-[16px]">Shaunak Mazumder</span>
                            <span class="text-label-caps text-[10px] opacity-40">3 days ago</span>
                        </div>
                    </div>
                    <!-- Testimonial 2 -->
                    <div class="tilt-card bg-charcoal-deep p-8 border border-warm-gray/10 flex flex-col justify-between hover:border-primary/30 transition-all duration-300 rounded shadow-xl">
                        <div>
                            <div class="flex items-center gap-2 mb-6">
                                <span class="text-copper-accent">★★★★★</span>
                                <span class="font-label-caps text-[10px] text-primary/60 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified</span> VERIFIED CUSTOMER
                                </span>
                            </div>
                            <p class="font-body-md text-on-surface-variant italic mb-8">"Wonderfully fresh coffee beans with amazing flavour! The aroma alone fills the room the moment you open the bag."</p>
                        </div>
                        <div class="flex justify-between items-end mt-4">
                            <span class="font-headline-md text-primary text-[16px]">Anonymous Connoisseur</span>
                            <span class="text-label-caps text-[10px] opacity-40">1 week ago</span>
                        </div>
                    </div>
                    <!-- Testimonial 3 -->
                    <div class="tilt-card bg-charcoal-deep p-8 border border-warm-gray/10 flex flex-col justify-between hover:border-primary/30 transition-all duration-300 rounded shadow-xl">
                        <div>
                            <div class="flex items-center gap-2 mb-6">
                                <span class="text-copper-accent">★★★★★</span>
                                <span class="font-label-caps text-[10px] text-primary/60 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified</span> VERIFIED CUSTOMER
                                </span>
                            </div>
                            <p class="font-body-md text-on-surface-variant italic mb-8">"I've stopped going out to get a coffee because none compares to the amazing coffee I can make at home with the beautiful beans from Coffee Creations."</p>
                        </div>
                        <div class="flex justify-between items-end mt-4">
                            <span class="font-headline-md text-primary text-[16px]">Birgitte Woehlk</span>
                            <span class="text-label-caps text-[10px] opacity-40">1 week ago</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Collection Grid -->
        <section id="collection-section" class="py-32 bg-primary/5 relative">
            <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop text-center mb-16 relative z-10">
                <span class="font-label-caps text-label-caps text-copper-accent mb-4 block">OUR COLLECTION</span>
                <h2 class="font-headline-lg text-display-lg text-white mb-6">Discover Our Coffees</h2>
                <p class="font-body-lg text-on-surface-variant max-w-xl mx-auto mb-10">From bold espressos to smooth vanilla blends, find your perfect cup.</p>
                
                <!-- Dynamic Collection Category Filter Chips -->
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <button onclick="location.href='shop.php'" class="px-6 py-2 rounded-full font-label-caps text-label-caps border border-copper-accent bg-copper-accent text-white transition-all duration-300">EXPLORE FULL BOUTIQUE CATALOG</button>
                </div>
            </div>
            
            <div id="product-grid" class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 md:grid-cols-3 gap-12 relative z-10">
                <?php
                // Fetch dynamic bestsellers from database
                try {
                    $bestsellers = $pdo->query("SELECT * FROM products WHERE id IN ('dark-espresso', 'hazelnut-brew', 'vanilla-french') ORDER BY CASE id WHEN 'dark-espresso' THEN 1 WHEN 'hazelnut-brew' THEN 2 WHEN 'vanilla-french' THEN 3 END")->fetchAll();
                    foreach ($bestsellers as $prod) {
                        $badge = '';
                        if ($prod['id'] === 'dark-espresso') {
                            $badge = '<div class="absolute top-4 left-4 bg-copper-accent text-white font-label-caps text-[10px] px-3 py-1 shadow">BESTSELLER</div>';
                        } else if ($prod['id'] === 'hazelnut-brew') {
                            $badge = '<div class="absolute top-4 left-4 bg-primary text-obsidian-black font-label-caps text-[10px] px-3 py-1 shadow">NEW</div>';
                        }
                        $notes = json_decode($prod['notes'], true);
                        $grinds = json_decode($prod['grinds'], true);
                        $firstGrind = $grinds[0];
                        ?>
                        <div class="product-item group relative bg-charcoal-deep/45 p-4 rounded-xl border border-warm-gray/10 hover:border-copper-accent/20 transition-all duration-500">
                            <div class="overflow-hidden bg-charcoal-deep mb-6 rounded relative aspect-[4/5]">
                                <img class="w-full h-full object-cover opacity-85 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700" alt="<?php echo htmlspecialchars($prod['title']); ?>" src="<?php echo htmlspecialchars($prod['image']); ?>"/>
                                <?php echo $badge; ?>
                            </div>
                            <div class="flex justify-between items-start mb-2 px-2">
                                <h3 class="font-headline-md text-white"><?php echo htmlspecialchars($prod['title']); ?></h3>
                                <span class="font-label-caps text-[10px] text-primary bg-primary/10 px-2 py-0.5 rounded uppercase"><?php echo htmlspecialchars($prod['roast']); ?></span>
                            </div>
                            <p class="text-primary font-bold mb-6 px-2">$<?php echo htmlspecialchars($prod['price']); ?></p>
                            <div class="flex gap-2">
                                <button onclick="openProductModal('<?php echo $prod['id']; ?>')" class="flex-1 border border-warm-gray/30 py-3 font-button text-button hover:border-primary hover:text-white transition-all duration-300 rounded">VIEW DETAILS</button>
                                <button onclick="addImmediateToCart('<?php echo $prod['id']; ?>', '<?php echo htmlspecialchars($firstGrind); ?>')" class="bg-primary text-on-primary p-3 hover:bg-copper-accent hover:text-white transition-all duration-300 rounded" title="Quick Add to Bag">
                                    <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                                </button>
                            </div>
                        </div>
                        <?php
                    }
                } catch (PDOException $e) {
                    echo "<p class='text-rose-400'>Error loading bestsellers.</p>";
                }
                ?>
            </div>
        </section>

        <!-- The Process Deep Dive -->
        <section id="process-section" class="relative">
            <!-- Roasted -->
            <div class="h-[716px] relative overflow-hidden group">
                <img class="w-full h-full object-cover grayscale-[0.4] group-hover:scale-105 transition-transform duration-[2s]" alt="Coffee roaster interior with glowing orange beans" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCc0rLQzV1kGRj-z3e564vuddc1OQG4fv2k0Rr5EGzBaBSto1l2MLOyXQHAwHMCzu2PyfB7DGmMrQh7WbnNgiq06rZfRsya_BG3cLr50grJRFqxJwkDg49YSoLS38wZM0hK7iQaiEgmmRq3BIU7Bl4lPshM0uws2q_sa5DhziixBp_gi0zHWvd5Jzai2ZIXb34MyMGzDkuqLRlZM8qi48V7kdGSPk4oGbxa-RX7HrA69050YmQ_48xj0pcF4wueYGqJdXKbChLPDFYn"/>
                <div class="absolute inset-0 bg-obsidian-black/60 group-hover:bg-obsidian-black/40 transition-all duration-500 flex items-center justify-center text-center">
                    <div class="max-w-3xl px-margin-mobile">
                        <span class="font-label-caps text-label-caps text-primary tracking-[0.4em] mb-4 block">THE PROCESS</span>
                        <h2 class="font-display-lg text-headline-lg text-white mb-6">Masterfully Roasted</h2>
                        <p class="font-body-lg text-on-surface/80 max-w-2xl mx-auto leading-relaxed">We coax out the hidden flavors of every bean. The heat is our brush, the bean our canvas. Witness the transformation from raw potential to aromatic perfection.</p>
                    </div>
                </div>
            </div>
            <!-- Grind -->
            <div class="h-[716px] relative overflow-hidden group border-y border-warm-gray/20">
                <img class="w-full h-full object-cover grayscale-[0.6] group-hover:scale-105 transition-transform duration-[2s]" alt="Macro coffee particles grinding texture" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDEpsY3WLB3TCpx6_X6epExJVjnYUiSa2f4kG5mg_8WGJ-Oc94X5GjIMQ4jMTEdIc47kLuftH-N6M2jUdhk6WABmOgbc58UVIOQ5eSNqRbQb8AhQdL-MISXGIDSYMtfBfhOxKk7_GkahmBPMvRleeO3ew8qrtP8C7UQq26cTl8ktkwgvWPiwHcrX4YXszyo-ErNTQpseDKeObbjJGPAX6dqUceHilO1rywBJeB33pLnxZg0cSqWn2NZVJo7mBYU5FBfZ0Hvev1i3804"/>
                <div class="absolute inset-0 bg-obsidian-black/70 group-hover:bg-obsidian-black/50 transition-all duration-500 flex items-center justify-center text-center">
                    <div class="max-w-3xl px-margin-mobile">
                        <span class="font-label-caps text-label-caps text-primary tracking-[0.4em] mb-4 block">PRECISION</span>
                        <h2 class="font-display-lg text-headline-lg text-white mb-6">The Perfect Grind</h2>
                        <p class="font-body-lg text-on-surface/80 max-w-2xl mx-auto leading-relaxed">Consistency is key. Our beans are ground moments before packaging to lock in the volatile oils that create that signature aroma.</p>
                    </div>
                </div>
            </div>
            <!-- Extraction -->
            <div class="h-[716px] relative overflow-hidden group">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-[2s]" alt="Crema dripping from bottomless portafilter" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCP1gs2HUZrckJz58VznQLH0PQ4TWzot4LH2Zqe4YEzAXZiTgYJtkbvABsrYd8IDC2XG4jX6hdncRYJm0piUgUUdbrRxQ1KDyX1mXm8qEbI6uuHyVwJdcJgF5guXgnW74HNzw9ZNVuBLD6aPAcLn3-VA8NOMzeI0kazX8cMCfEikXetAUb8O-H6N3TnkvHFRwR7CvvCjIk-1agObBSQ5BvtOLQdWn7u8qyhS1GqvwQl55EUXt58JqtU2jaPtW9iewLVGR8uiAP6kfdR"/>
                <div class="absolute inset-0 bg-obsidian-black/60 group-hover:bg-obsidian-black/40 transition-all duration-500 flex items-center justify-center text-center">
                    <div class="max-w-3xl px-margin-mobile">
                        <span class="font-label-caps text-label-caps text-primary tracking-[0.4em] mb-4 block">LIQUID GOLD</span>
                        <h2 class="font-display-lg text-headline-lg text-white mb-6">The Extraction</h2>
                        <p class="font-body-lg text-on-surface/80 max-w-2xl mx-auto leading-relaxed">Water meets coffee in a delicate dance of temperature and time, yielding a cup that is rich, balanced, and utterly transcendent.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>



    <!-- Steaming Coffee Cup Particle System Script (Hero Visual only) -->
    <script>
        function initSteamCanvas() {
            const canvas = document.getElementById('steam-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            
            canvas.width = 256;
            canvas.height = 320;
            
            const particles = [];
            const maxParticles = 45;
            
            class SteamParticle {
                constructor() {
                    this.reset();
                    // spread out randomly initially to avoid unified startup line
                    this.y = Math.random() * canvas.height;
                }
                
                reset() {
                    this.x = canvas.width / 2 + (Math.random() - 0.5) * 20;
                    this.y = canvas.height * 0.72; // mouth of the cup
                    this.vx = (Math.random() - 0.5) * 0.45;
                    this.vy = -0.5 - Math.random() * 0.75;
                    this.alpha = 0.05 + Math.random() * 0.15;
                    this.size = 6 + Math.random() * 8;
                    this.growth = 0.05 + Math.random() * 0.08;
                    this.life = 0;
                    this.maxLife = 120 + Math.random() * 80;
                }
                
                update() {
                    this.x += this.vx;
                    this.y += this.vy;
                    this.size += this.growth;
                    this.life++;
                    
                    // Sway steam slowly
                    this.vx += Math.sin(this.y * 0.05) * 0.01;
                    
                    // Fade out near end of life
                    if (this.life > this.maxLife * 0.6) {
                        this.alpha -= 0.005;
                    }
                    if (this.y < 0 || this.alpha <= 0 || this.life >= this.maxLife) {
                        this.reset();
                    }
                }
                
                draw() {
                    ctx.save();
                    ctx.beginPath();
                    // Create beautiful soft steam blur gradient
                    const grad = ctx.createRadialGradient(this.x, this.y, 0, this.x, this.y, this.size);
                    grad.addColorStop(0, `rgba(227, 193, 159, ${this.alpha})`);
                    grad.addColorStop(1, 'rgba(10, 10, 10, 0)');
                    ctx.fillStyle = grad;
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                }
            }
            
            for (let i = 0; i < maxParticles; i++) {
                particles.push(new SteamParticle());
            }
            
            function animateSteam() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                particles.forEach(p => {
                    p.update();
                    p.draw();
                });
                requestAnimationFrame(animateSteam);
            }
            animateSteam();
        }
        window.addEventListener('load', initSteamCanvas);

        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>

    <?php include 'includes/cart_drawer.php'; ?>
    <?php include 'includes/sommelier.php'; ?>
    <?php include 'includes/footer.php'; ?>
</body>
</html>
