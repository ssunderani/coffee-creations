<?php
// contact.php
// Coffee Creations dynamic contact page powered by SQLite database
require_once 'includes/db.php';
$currentPage = 'contact';
$pageTitle = "COFFEE CREATIONS | Contact Us";
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<?php include 'includes/head.php'; ?>
<body class="bg-obsidian-black text-on-surface font-body-md selection:bg-copper-accent selection:text-obsidian-black overflow-x-hidden relative">

    <!-- Falling Coffee Beans & Leaves background canvas -->
    <canvas id="bg-canvas" class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 opacity-[0.18]"></canvas>

    <?php include 'includes/navbar.php'; ?>

    <main class="pt-24 min-h-screen relative z-10 max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop pb-32">
        <!-- Contact Header Section -->
        <section class="py-12 text-center">
            <span class="font-label-caps text-label-caps text-copper-accent mb-4 block tracking-widest">GET IN TOUCH</span>
            <h1 class="font-display-lg text-display-lg text-white mb-6">Contact Coffee Creations</h1>
            <p class="font-body-lg text-on-surface-variant leading-relaxed max-w-2xl mx-auto">
                Have questions about our blends, grind sizes, or wholesale orders? Drop us a line, and our coffee sommeliers will assist you shortly.
            </p>
        </section>

        <!-- Grid Layout for Info & Form -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-8 items-start">
            <!-- Left Info Panel -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Card 1: Main Office -->
                <div class="tilt-card bg-charcoal-deep/50 backdrop-blur-md p-8 rounded-xl border border-warm-gray/10 shadow-xl space-y-4">
                    <div class="flex items-center gap-3 text-primary">
                        <span class="material-symbols-outlined text-[28px]">location_on</span>
                        <h3 class="font-headline-md text-lg text-white font-semibold">Our Roastery & Café</h3>
                    </div>
                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        123 Obsidian Lane,<br/>
                        Highlands Division, Chikmagalur,<br/>
                        Karnataka, 577101, India
                    </p>
                </div>

                <!-- Card 2: Contact Details -->
                <div class="tilt-card bg-charcoal-deep/50 backdrop-blur-md p-8 rounded-xl border border-warm-gray/10 shadow-xl space-y-4">
                    <div class="flex items-center gap-3 text-primary">
                        <span class="material-symbols-outlined text-[28px]">contact_support</span>
                        <h3 class="font-headline-md text-lg text-white font-semibold">Direct Communication</h3>
                    </div>
                    <div class="space-y-2 text-sm text-on-surface-variant">
                        <p class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-copper-accent">mail</span>
                            <a href="mailto:hello@coffeecreationsofficial.com" class="hover:text-primary transition-colors">hello@coffeecreationsofficial.com</a>
                        </p>
                        <p class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-copper-accent">phone</span>
                            <a href="tel:+919876543210" class="hover:text-primary transition-colors">+91 98765 43210</a>
                        </p>
                    </div>
                </div>

                <!-- Card 3: Hours -->
                <div class="tilt-card bg-charcoal-deep/50 backdrop-blur-md p-8 rounded-xl border border-warm-gray/10 shadow-xl space-y-4">
                    <div class="flex items-center gap-3 text-primary">
                        <span class="material-symbols-outlined text-[28px]">schedule</span>
                        <h3 class="font-headline-md text-lg text-white font-semibold">Hours of Operation</h3>
                    </div>
                    <div class="space-y-1 text-sm text-on-surface-variant">
                        <div class="flex justify-between">
                            <span>Monday – Friday</span>
                            <span class="text-white font-semibold">8:00 AM – 8:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Saturday – Sunday</span>
                            <span class="text-white font-semibold">9:00 AM – 6:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Contact Form Panel -->
            <div class="lg:col-span-7 bg-charcoal-deep/30 backdrop-blur-md border border-warm-gray/15 p-8 sm:p-10 rounded-2xl shadow-2xl relative">
                <form id="contact-form" onsubmit="submitContactForm(event)" class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[11px] font-label-caps text-primary tracking-widest uppercase mb-2">Full Name</label>
                            <input type="text" id="contact-name" required placeholder="Enter your name" class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-3 text-sm text-white placeholder-on-surface-variant/30 focus:border-copper-accent focus:ring-0 outline-none transition-colors" />
                        </div>
                        <div>
                            <label class="block text-[11px] font-label-caps text-primary tracking-widest uppercase mb-2">Email Address</label>
                            <input type="email" id="contact-email" required placeholder="Enter your email" class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-3 text-sm text-white placeholder-on-surface-variant/30 focus:border-copper-accent focus:ring-0 outline-none transition-colors" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-label-caps text-primary tracking-widest uppercase mb-2">Subject</label>
                        <input type="text" id="contact-subject" required placeholder="Reason for contacting" class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-3 text-sm text-white placeholder-on-surface-variant/30 focus:border-copper-accent focus:ring-0 outline-none transition-colors" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-label-caps text-primary tracking-widest uppercase mb-2">Your Message</label>
                        <textarea id="contact-message" required rows="5" placeholder="Share your details or comments..." class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-3 text-sm text-white placeholder-on-surface-variant/30 focus:border-copper-accent focus:ring-0 outline-none transition-colors resize-none"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-primary hover:bg-copper-accent text-on-primary hover:text-white py-4 font-button text-sm tracking-wider transition-all duration-300 rounded shadow-lg flex items-center justify-center gap-2">
                        SEND MESSAGE <span class="material-symbols-outlined text-[18px]">send</span>
                    </button>
                </form>

                <!-- Toast Success Overlay Inside Form -->
                <div id="contact-success" class="absolute inset-0 bg-charcoal-deep/95 backdrop-blur-md rounded-2xl flex flex-col items-center justify-center text-center p-8 transition-opacity duration-500 opacity-0 pointer-events-none">
                    <div class="w-16 h-16 rounded-full bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-400 mb-6 animate-bounce">
                        <span class="material-symbols-outlined text-[36px]">check_circle</span>
                    </div>
                    <h3 class="font-headline-md text-[22px] text-white mb-2">Message Dispatched</h3>
                    <p class="font-body-md text-sm text-on-surface-variant max-w-sm">
                        Thank you for reaching out to Coffee Creations. A roastery specialist will reply shortly!
                    </p>
                    <button onclick="dismissContactSuccess()" class="mt-8 border border-warm-gray/30 hover:border-primary text-on-surface-variant hover:text-white px-6 py-2.5 rounded font-button text-xs transition-colors">
                        Send Another Message
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- JS for Contact Form Submission via AJAX -->
    <script>
        function submitContactForm(e) {
            e.preventDefault();
            
            const name = document.getElementById('contact-name').value;
            const email = document.getElementById('contact-email').value;
            const subject = document.getElementById('contact-subject').value;
            const message = document.getElementById('contact-message').value;

            // Submit to contact API
            fetch('api/contact.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, email, subject, message })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const successOverlay = document.getElementById('contact-success');
                    successOverlay.classList.remove('opacity-0', 'pointer-events-none');
                    successOverlay.classList.add('opacity-100');
                } else {
                    alert("Submission error: " + (data.error || "Please check details."));
                }
            })
            .catch(err => {
                console.error("Submission failure:", err);
                alert("Database connection breakdown. Message was not saved.");
            });
        }

        function dismissContactSuccess() {
            document.getElementById('contact-form').reset();
            const successOverlay = document.getElementById('contact-success');
            successOverlay.classList.add('opacity-0', 'pointer-events-none');
            successOverlay.classList.remove('opacity-100');
        }
    </script>

    <?php include 'includes/cart_drawer.php'; ?>
    <?php include 'includes/sommelier.php'; ?>
    <?php include 'includes/footer.php'; ?>
</body>
</html>
