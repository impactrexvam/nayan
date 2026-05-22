<?php include '../includes/header.php'; ?>

<?php
// Mark all alerts as read
if (isset($_GET['mark_read'])) {
    $pdo->query("UPDATE alerts SET is_read = 1");
    header("Location: alerts.php");
    exit();
}

// Fetch alerts
$alerts = $pdo->query("SELECT * FROM alerts ORDER BY created_at DESC")->fetchAll();
?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl cyber-font text-white mb-2">ALERT <span class="neon-text-purple">CENTER</span></h1>
        <p class="text-slate-400 text-sm">Real-time system notifications and threat warnings</p>
    </div>
    <a href="alerts.php?mark_read=1" class="cyber-btn border-slate-600 text-slate-400 hover:text-white hover:border-cyan-400 text-xs">
        MARK ALL AS READ
    </a>
</div>

<div class="glass-panel p-6">
    <div class="space-y-4">
        <?php foreach ($alerts as $alert): ?>
            <?php 
                $bgClass = 'bg-slate-800/50';
                $borderClass = 'border-slate-700';
                $iconColor = 'text-blue-400';
                $glowClass = '';
                
                if($alert['type'] == 'warning') {
                    $borderClass = 'border-orange-500/50';
                    $iconColor = 'text-orange-400';
                } elseif($alert['type'] == 'critical') {
                    $bgClass = 'bg-red-500/10';
                    $borderClass = 'border-red-500';
                    $iconColor = 'text-red-500';
                    $glowClass = 'shadow-[0_0_15px_rgba(239,68,68,0.2)] animate-pulse';
                }
            ?>
            <div class="p-4 border rounded-lg flex items-start gap-4 transition <?= $bgClass ?> <?= $borderClass ?> <?= $glowClass ?>">
                <div class="<?= $iconColor ?> mt-1">
                    <?php if($alert['type'] == 'critical'): ?>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <?php else: ?>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-start">
                        <h4 class="text-white font-semibold cyber-font tracking-wide <?= !$alert['is_read'] ? 'font-black' : '' ?>"><?= htmlspecialchars($alert['message']) ?></h4>
                        <span class="text-xs text-slate-500 cyber-font"><?= date('H:i:s | M d', strtotime($alert['created_at'])) ?></span>
                    </div>
                    <p class="text-sm text-slate-400 mt-1 uppercase tracking-wider text-xs">Type: <?= $alert['type'] ?> | Status: <?= $alert['is_read'] ? 'Acknowledged' : 'Pending' ?></p>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if(empty($alerts)): ?>
            <div class="text-center text-slate-500 py-8 cyber-font uppercase tracking-widest">
                No active alerts in the system.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
