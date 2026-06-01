<?php
// admin.php
// Premium administrative dashboard for Coffee Creations
session_start();
require_once 'includes/db.php';

$passcode = "OBSIDIAN2026";
$authenticated = false;
$error = null;

if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    $authenticated = true;
}

// Handle administrative actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Admin Passcode Authentication Gate
    if (isset($_POST['action']) && $_POST['action'] === 'login') {
        $enteredCode = $_POST['passcode'] ?? '';
        if ($enteredCode === $passcode) {
            $_SESSION['admin_logged'] = true;
            $authenticated = true;
        } else {
            $error = "INVALID ADMINISTRATIVE SIGNATURE";
        }
    }
    
    // Log out Admin Session
    if (isset($_POST['action']) && $_POST['action'] === 'logout') {
        unset($_SESSION['admin_logged']);
        $authenticated = false;
        header("Location: admin.php");
        exit;
    }

    // Secure status transitions (SQLite update)
    if ($authenticated && isset($_POST['action']) && $_POST['action'] === 'update_status') {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $newStatus = trim($_POST['status'] ?? '');
        if ($orderId > 0 && in_array($newStatus, ['Pending', 'Roasting', 'Dispatched', 'Completed'])) {
            try {
                $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
                $stmt->execute([$newStatus, $orderId]);
                
                // If it is an AJAX query, return success payload
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true]);
                    exit;
                }
                header("Location: admin.php");
                exit;
            } catch (PDOException $e) {
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
                    exit;
                }
                $error = "Database failure: " . $e->getMessage();
            }
        }
    }

    // Dismiss enquiry messages (SQLite write)
    if ($authenticated && isset($_POST['action']) && $_POST['action'] === 'delete_message') {
        $msgId = (int)($_POST['message_id'] ?? 0);
        if ($msgId > 0) {
            try {
                $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
                $stmt->execute([$msgId]);
                
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true]);
                    exit;
                }
                header("Location: admin.php");
                exit;
            } catch (PDOException $e) {
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
                    exit;
                }
                $error = "Database failure: " . $e->getMessage();
            }
        }
    }
}

// Fetch aggregate statistics if authenticated
$stats = [
    'revenue' => 0,
    'orders_count' => 0,
    'pending_count' => 0,
    'messages_count' => 0
];
$orders = [];
$messages = [];

if ($authenticated) {
    try {
        $stats['revenue'] = (int)$pdo->query("SELECT SUM(total) FROM orders")->fetchColumn() ?: 0;
        $stats['orders_count'] = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $stats['pending_count'] = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('Pending', 'Roasting')")->fetchColumn();
        $stats['messages_count'] = (int)$pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
        
        $orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
        $messages = $pdo->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll();
    } catch (PDOException $e) {
        $error = "Data fetch failure: " . $e->getMessage();
    }
}

$pageTitle = "COFFEE CREATIONS | Secure Admin HQ";
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<?php include 'includes/head.php'; ?>
<body class="bg-obsidian-black text-on-surface font-body-md selection:bg-copper-accent selection:text-obsidian-black overflow-x-hidden relative">

    <!-- Falling Background Canvas -->
    <canvas id="bg-canvas" class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 opacity-[0.15]"></canvas>

    <?php if (!$authenticated): ?>
        <!-- PASSCODE AUTHENTICATION GATE -->
        <main class="min-h-screen flex items-center justify-center relative z-10 px-margin-mobile">
            <div class="w-full max-w-md bg-charcoal-deep/40 backdrop-blur-xl border border-warm-gray/15 p-8 sm:p-10 rounded-2xl shadow-2xl space-y-8 transition-all hover:border-primary/20">
                <div class="text-center space-y-3">
                    <span class="material-symbols-outlined text-[48px] text-primary animate-pulse">lock</span>
                    <h1 class="font-display-lg text-headline-lg text-white">Administrative Access</h1>
                    <p class="text-xs text-on-surface-variant/80 tracking-wide uppercase">OBSIDIAN SECURITY GATEWAY</p>
                </div>
                
                <?php if ($error): ?>
                    <div class="bg-rose-950/20 border border-rose-800/40 text-rose-300 text-xs px-4 py-3 rounded text-center font-semibold">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="admin.php" class="space-y-6">
                    <input type="hidden" name="action" value="login" />
                    <div>
                        <label class="block text-[10px] font-label-caps text-primary tracking-widest uppercase mb-2">ACCESS PASSCODE</label>
                        <input type="password" name="passcode" required autofocus placeholder="••••••••••••" class="w-full bg-obsidian-black border border-warm-gray/30 rounded px-4 py-3.5 text-center text-lg text-white placeholder-on-surface-variant/20 tracking-[0.3em] focus:border-copper-accent focus:ring-0 outline-none transition-colors" />
                    </div>
                    <button type="submit" class="w-full bg-primary hover:bg-copper-accent text-on-primary hover:text-white py-4 font-button text-xs tracking-widest transition-all duration-300 rounded shadow-lg">
                        UNLOCK PANEL
                    </button>
                </form>
                <div class="text-center">
                    <a href="index.php" class="text-xs text-on-surface-variant hover:text-white transition-colors duration-300 font-label-caps tracking-wider flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Return to Store
                    </a>
                </div>
            </div>
        </main>
    <?php else: ?>
        <!-- MAIN DASHBOARD PANEL -->
        <header class="bg-obsidian-black/80 backdrop-blur-md border-b border-warm-gray/10 sticky top-0 z-40">
            <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[28px]">shield_person</span>
                    <div>
                        <h1 class="font-display-lg text-headline-md text-white tracking-tight leading-none">Administrative Center</h1>
                        <p class="text-[9px] text-primary font-label-caps tracking-widest uppercase mt-1">Live SQLite Session</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <a href="index.php" class="text-xs text-on-surface-variant hover:text-white transition-colors duration-300 font-label-caps tracking-wider flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">storefront</span> Storefront
                    </a>
                    <form method="POST" action="admin.php">
                        <input type="hidden" name="action" value="logout" />
                        <button type="submit" class="border border-warm-gray/20 text-on-surface-variant hover:text-rose-400 hover:border-rose-800/40 px-4 py-2 rounded text-xs font-semibold font-button transition-all">
                            LOGOUT
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12 relative z-10 space-y-12 pb-32">
            
            <!-- Bento Stats Summary Grid -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat 1: Total Revenue -->
                <div class="tilt-card bg-charcoal-deep/45 backdrop-blur-md p-6 border border-warm-gray/10 rounded-xl flex items-center justify-between shadow-lg">
                    <div class="space-y-1">
                        <span class="text-[10px] font-label-caps text-on-surface-variant tracking-wider uppercase block">Total Store Revenue</span>
                        <h3 class="font-display-lg text-[28px] text-white font-bold leading-none">$<?php echo htmlspecialchars($stats['revenue']); ?></h3>
                    </div>
                    <div class="p-3 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-full shrink-0">
                        <span class="material-symbols-outlined text-[24px]">payments</span>
                    </div>
                </div>

                <!-- Stat 2: Total Orders -->
                <div class="tilt-card bg-charcoal-deep/45 backdrop-blur-md p-6 border border-warm-gray/10 rounded-xl flex items-center justify-between shadow-lg">
                    <div class="space-y-1">
                        <span class="text-[10px] font-label-caps text-on-surface-variant tracking-wider uppercase block">Total Placed Orders</span>
                        <h3 class="font-display-lg text-[28px] text-white font-bold leading-none"><?php echo htmlspecialchars($stats['orders_count']); ?></h3>
                    </div>
                    <div class="p-3 bg-primary/10 border border-primary/20 text-primary rounded-full shrink-0">
                        <span class="material-symbols-outlined text-[24px]">shopping_bag</span>
                    </div>
                </div>

                <!-- Stat 3: Active Roasts -->
                <div class="tilt-card bg-charcoal-deep/45 backdrop-blur-md p-6 border border-warm-gray/10 rounded-xl flex items-center justify-between shadow-lg">
                    <div class="space-y-1">
                        <span class="text-[10px] font-label-caps text-on-surface-variant tracking-wider uppercase block">Active Roasting Batches</span>
                        <h3 class="font-display-lg text-[28px] text-white font-bold leading-none"><?php echo htmlspecialchars($stats['pending_count']); ?></h3>
                    </div>
                    <div class="p-3 bg-copper-accent/10 border border-copper-accent/20 text-copper-accent rounded-full shrink-0">
                        <span class="material-symbols-outlined text-[24px]">coffee_maker</span>
                    </div>
                </div>

                <!-- Stat 4: Customer Queries -->
                <div class="tilt-card bg-charcoal-deep/45 backdrop-blur-md p-6 border border-warm-gray/10 rounded-xl flex items-center justify-between shadow-lg">
                    <div class="space-y-1">
                        <span class="text-[10px] font-label-caps text-on-surface-variant tracking-wider uppercase block">Customer Inquiries</span>
                        <h3 class="font-display-lg text-[28px] text-white font-bold leading-none"><?php echo htmlspecialchars($stats['messages_count']); ?></h3>
                    </div>
                    <div class="p-3 bg-blue-500/10 border border-blue-500/20 text-blue-400 rounded-full shrink-0">
                        <span class="material-symbols-outlined text-[24px]">question_answer</span>
                    </div>
                </div>
            </section>

            <!-- Grid: Order Manager & Messages Log -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Order Fulfillment Console -->
                <section class="lg:col-span-8 bg-charcoal-deep/20 backdrop-blur-md border border-warm-gray/10 p-6 sm:p-8 rounded-2xl shadow-xl space-y-6">
                    <div class="flex justify-between items-center border-b border-warm-gray/10 pb-4">
                        <div class="space-y-1">
                            <h2 class="font-headline-md text-[20px] text-white">Placed Orders Console</h2>
                            <p class="text-xs text-on-surface-variant">Click on any order to audit delivery addresses & purchase breakdowns.</p>
                        </div>
                        <span class="text-xs text-primary bg-primary/10 px-3 py-1 rounded font-mono font-bold"><?php echo count($orders); ?> orders</span>
                    </div>

                    <?php if (empty($orders)): ?>
                        <div class="text-center py-20 opacity-60">
                            <span class="material-symbols-outlined text-[48px] text-warm-gray mb-4">coffee</span>
                            <p class="font-headline-md text-[18px] text-white mb-2">No Placed Orders Found</p>
                            <p class="text-xs text-on-surface-variant">Perform a simulated checkout in our store catalog to generate live data.</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="border-b border-warm-gray/10 text-primary font-label-caps tracking-widest text-[10px] uppercase">
                                        <th class="pb-3 pr-2">REF ID</th>
                                        <th class="pb-3 pr-2">CUSTOMER</th>
                                        <th class="pb-3 pr-2">DATE & TIME</th>
                                        <th class="pb-3 pr-2 text-right">TOTAL</th>
                                        <th class="pb-3 pr-2 text-center">STATUS</th>
                                        <th class="pb-3 text-right">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-warm-gray/5">
                                    <?php foreach ($orders as $order): ?>
                                        <tr class="group hover:bg-charcoal-deep/30 transition-colors">
                                            <!-- Ref ID with click toggle trigger -->
                                            <td class="py-4 font-mono font-bold text-white pr-2">
                                                <button onclick="toggleDetails(<?php echo $order['id']; ?>)" class="hover:text-primary transition-colors focus:outline-none flex items-center gap-1 font-mono uppercase text-left">
                                                    <span class="material-symbols-outlined text-[16px] text-primary" id="icon-<?php echo $order['id']; ?>">expand_more</span>
                                                    <?php echo htmlspecialchars($order['ref_id']); ?>
                                                </button>
                                            </td>
                                            <td class="py-4 pr-2">
                                                <div class="font-semibold text-white"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                                                <div class="text-[10px] text-on-surface-variant/80"><?php echo htmlspecialchars($order['email']); ?></div>
                                            </td>
                                            <td class="py-4 pr-2 text-on-surface-variant">
                                                <?php echo htmlspecialchars(date('M d, Y H:i', strtotime($order['created_at']))); ?>
                                            </td>
                                            <td class="py-4 pr-2 text-right text-primary font-bold">
                                                $<?php echo htmlspecialchars($order['total']); ?>
                                            </td>
                                            <td class="py-4 pr-2 text-center">
                                                <?php
                                                // Dynamic colors based on shipping/roasting status
                                                $statusClass = 'text-amber-400 bg-amber-400/10 border-amber-400/25';
                                                if ($order['status'] === 'Roasting') {
                                                    $statusClass = 'text-primary bg-primary/10 border-primary/25';
                                                } else if ($order['status'] === 'Dispatched') {
                                                    $statusClass = 'text-blue-400 bg-blue-400/10 border-blue-400/25';
                                                } else if ($order['status'] === 'Completed') {
                                                    $statusClass = 'text-emerald-400 bg-emerald-400/10 border-emerald-400/25';
                                                }
                                                ?>
                                                <span class="inline-block px-2.5 py-1 rounded-full text-[9px] font-label-caps border uppercase <?php echo $statusClass; ?>" id="badge-<?php echo $order['id']; ?>">
                                                    <?php echo htmlspecialchars($order['status']); ?>
                                                </span>
                                            </td>
                                            <td class="py-4 text-right">
                                                <!-- Dropdown to instantly update Order Status via AJAX -->
                                                <select onchange="updateStatus(<?php echo $order['id']; ?>, this.value)" class="bg-obsidian-black border border-warm-gray/30 text-[10px] text-white rounded px-2 py-1 outline-none focus:border-copper-accent cursor-pointer">
                                                    <option value="Pending" <?php echo $order['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="Roasting" <?php echo $order['status'] === 'Roasting' ? 'selected' : ''; ?>>Roasting</option>
                                                    <option value="Dispatched" <?php echo $order['status'] === 'Dispatched' ? 'selected' : ''; ?>>Dispatched</option>
                                                    <option value="Completed" <?php echo $order['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                                </select>
                                            </td>
                                        </tr>
                                        
                                        <!-- Collapsible Purchase Items & Delivery Details Panel -->
                                        <tr id="details-<?php echo $order['id']; ?>" class="hidden bg-obsidian-black/40">
                                            <td colspan="6" class="p-6">
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-xs text-on-surface-variant">
                                                    <!-- Delivery Details -->
                                                    <div class="space-y-3">
                                                        <h4 class="font-label-caps text-[10px] text-primary tracking-widest uppercase border-b border-warm-gray/10 pb-1">Logistics / Delivery Details</h4>
                                                        <p><strong class="text-white">Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                                                        <p><strong class="text-white">PIN Code / ZIP:</strong> <?php echo htmlspecialchars($order['zip']); ?></p>
                                                        <p><strong class="text-white">Shipping Address:</strong><br/><span class="leading-relaxed block mt-1"><?php echo nl2br(htmlspecialchars($order['address'])); ?></span></p>
                                                    </div>
                                                    
                                                    <!-- Ordered Coffee Items -->
                                                    <div class="space-y-3">
                                                        <h4 class="font-label-caps text-[10px] text-primary tracking-widest uppercase border-b border-warm-gray/10 pb-1">Ordered Recipes</h4>
                                                        <div class="space-y-2">
                                                            <?php
                                                            $itemsStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                                                            $itemsStmt->execute([$order['id']]);
                                                            $items = $itemsStmt->fetchAll();
                                                            foreach ($items as $item):
                                                            ?>
                                                                <div class="flex justify-between items-center bg-obsidian-black/55 p-2 border border-warm-gray/5 rounded">
                                                                    <div>
                                                                        <span class="font-semibold text-white"><?php echo htmlspecialchars($item['title']); ?></span>
                                                                        <span class="text-[9px] text-primary uppercase block"><?php echo htmlspecialchars($item['grind']); ?></span>
                                                                    </div>
                                                                    <div class="text-right">
                                                                        <span class="text-white"><?php echo htmlspecialchars($item['quantity']); ?> bag(s)</span>
                                                                        <span class="text-on-surface-variant block text-[9px]">$<?php echo htmlspecialchars($item['price']); ?> each</span>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        </div>
                                                        <div class="flex justify-between items-center border-t border-warm-gray/10 pt-2 text-[10px]">
                                                            <span>Subtotal: $<?php echo $order['subtotal']; ?> | Ship: <?php echo $order['shipping'] === 0 ? 'FREE' : '$'.$order['shipping']; ?> | Tax: $<?php echo $order['tax']; ?></span>
                                                            <strong class="text-white text-xs">Total: $<?php echo $order['total']; ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- Customer Query Center -->
                <section class="lg:col-span-4 bg-charcoal-deep/20 backdrop-blur-md border border-warm-gray/10 p-6 rounded-2xl shadow-xl space-y-6">
                    <div class="border-b border-warm-gray/10 pb-4">
                        <h2 class="font-headline-md text-[20px] text-white">Customer Inquiries</h2>
                        <p class="text-xs text-on-surface-variant">Review feedback, message subjects, and email records.</p>
                    </div>

                    <?php if (empty($messages)): ?>
                        <div class="text-center py-16 opacity-60">
                            <span class="material-symbols-outlined text-[48px] text-warm-gray mb-3">question_answer</span>
                            <p class="font-headline-md text-[16px] text-white mb-1">No Inquiries Registered</p>
                            <p class="text-xs text-on-surface-variant">Inquiries will display here once sent via contact portal.</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4 max-h-[600px] overflow-y-auto pr-1">
                            <?php foreach ($messages as $msg): ?>
                                <div class="bg-charcoal-deep/40 p-4 border border-warm-gray/10 rounded-lg space-y-3 relative group" id="msg-card-<?php echo $msg['id']; ?>">
                                    <!-- Delete Message form -->
                                    <button onclick="deleteMessage(<?php echo $msg['id']; ?>)" class="absolute top-4 right-4 text-on-surface-variant hover:text-rose-400 transition-colors focus:outline-none" title="Dismiss Enquiry">
                                        <span class="material-symbols-outlined text-[18px]">close</span>
                                    </button>
                                    
                                    <div class="space-y-1">
                                        <h4 class="font-semibold text-white pr-6 text-sm truncate"><?php echo htmlspecialchars($msg['subject']); ?></h4>
                                        <div class="text-[10px] text-primary font-label-caps"><?php echo htmlspecialchars($msg['name']); ?> (<a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="underline hover:text-white transition-all"><?php echo htmlspecialchars($msg['email']); ?></a>)</div>
                                    </div>
                                    <p class="text-xs text-on-surface-variant leading-relaxed bg-obsidian-black/45 p-3 rounded border border-warm-gray/5 whitespace-pre-line">
                                        <?php echo htmlspecialchars($msg['message']); ?>
                                    </p>
                                    <div class="text-right text-[9px] text-on-surface-variant/50">
                                        <?php echo htmlspecialchars(date('M d, Y H:i', strtotime($msg['created_at']))); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </main>

        <!-- Dynamic administrative action logic -->
        <script>
            // Toggle order details visibility
            function toggleDetails(orderId) {
                const tr = document.getElementById(`details-${orderId}`);
                const icon = document.getElementById(`icon-${orderId}`);
                
                if (tr.classList.contains('hidden')) {
                    tr.classList.remove('hidden');
                    icon.textContent = 'expand_less';
                } else {
                    tr.classList.add('hidden');
                    icon.textContent = 'expand_more';
                }
            }

            // Asynchronously update Order Status via AJAX
            function updateStatus(orderId, newStatus) {
                const badge = document.getElementById(`badge-${orderId}`);
                const fd = new FormData();
                fd.append('action', 'update_status');
                fd.append('order_id', orderId);
                fd.append('status', newStatus);

                fetch('admin.php', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Dynamically update UI badge with visual feedback
                        badge.textContent = newStatus;
                        badge.className = "inline-block px-2.5 py-1 rounded-full text-[9px] font-label-caps border uppercase transition-all duration-500 ";
                        
                        let c = "text-amber-400 bg-amber-400/10 border-amber-400/25";
                        if (newStatus === 'Roasting') c = "text-primary bg-primary/10 border-primary/25";
                        else if (newStatus === 'Dispatched') c = "text-blue-400 bg-blue-400/10 border-blue-400/25";
                        else if (newStatus === 'Completed') c = "text-emerald-400 bg-emerald-400/10 border-emerald-400/25";
                        
                        badge.className += c;
                    } else {
                        alert("Failed to update order status: " + (data.error || "Unknown error."));
                    }
                })
                .catch(err => {
                    console.error("AJAX status breakdown:", err);
                    alert("Database write error. Check SQLite write permissions.");
                });
            }

            // Asynchronously delete inquiries via AJAX
            function deleteMessage(msgId) {
                if (!confirm("Are you sure you want to dismiss this customer inquiry?")) return;
                
                const card = document.getElementById(`msg-card-${msgId}`);
                const fd = new FormData();
                fd.append('action', 'delete_message');
                fd.append('message_id', msgId);

                fetch('admin.php', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Smoothly animate dismissal and delete from UI
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            card.remove();
                            // Refresh if empty
                            location.reload();
                        }, 400);
                    } else {
                        alert("Dismiss inquiry error: " + (data.error || "Unknown error."));
                    }
                })
                .catch(err => {
                    console.error("AJAX dismissal error:", err);
                    alert("Database write error. Check SQLite write permissions.");
                });
            }
        </script>

        <?php include 'includes/cart_drawer.php'; ?>
        <?php include 'includes/sommelier.php'; ?>
        <?php include 'includes/footer.php'; ?>
    <?php endif; ?>
</body>
</html>
