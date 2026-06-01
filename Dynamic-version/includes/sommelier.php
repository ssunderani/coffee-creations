<?php
// includes/sommelier.php
// Common AI Sommelier Chat Drawer layout
?>
<!-- AI Sommelier Chat Drawer -->
<div id="sommelier-chat" class="fixed bottom-24 right-8 w-full max-w-sm h-[480px] bg-charcoal-deep border border-warm-gray/20 rounded-xl shadow-2xl z-40 flex flex-col opacity-0 translate-y-12 pointer-events-none transition-all duration-300">
    <div class="p-4 border-b border-warm-gray/10 flex justify-between items-center bg-obsidian-black rounded-t-xl">
        <div class="flex items-center gap-2">
            <div class="bg-primary/20 p-1.5 rounded-full text-primary">
                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">restaurant_menu</span>
            </div>
            <div>
                <h4 class="text-xs font-bold text-white leading-none">Coffee Sommelier</h4>
                <span class="text-[9px] text-emerald-400">AI Concierge Active</span>
            </div>
        </div>
        <button onclick="toggleSommelierChat()" class="text-on-surface-variant hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
    </div>
    <div id="chat-messages" class="flex-1 p-4 overflow-y-auto space-y-4 flex flex-col">
        <!-- Dynamically loaded messages -->
    </div>
    <div class="p-4 border-t border-warm-gray/10 bg-obsidian-black rounded-b-xl">
        <div id="chat-options-panel" class="space-y-2">
            <!-- Reply option chips -->
        </div>
    </div>
</div>
