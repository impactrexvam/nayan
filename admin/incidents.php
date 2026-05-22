<?php include '../includes/header.php'; ?>

<?php
// Handle new incident submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $level = $_POST['threat_level'];
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("INSERT INTO incidents (title, description, threat_level, status, reported_by) VALUES (?, ?, ?, 'open', ?)");
    $stmt->execute([$title, $description, $level, $user_id]);
    
    echo "<script>gsap.to(window, {duration: 0.1, onComplete: () => { window.location.href='incidents.php?success=1'; }});</script>";
}

// Fetch all incidents
$incidents = $pdo->query("SELECT i.*, u.username FROM incidents i LEFT JOIN users u ON i.reported_by = u.id ORDER BY i.created_at DESC")->fetchAll();
?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl cyber-font text-white mb-2">INCIDENT <span class="neon-text-blue">LOGS</span></h1>
        <p class="text-slate-400 text-sm">Manage and track cybercrime reports</p>
    </div>
    <button onclick="document.getElementById('newIncidentModal').classList.remove('hidden')" class="cyber-btn bg-cyan-500/10 hover:bg-cyan-500 hover:text-black">
        + FILE NEW REPORT
    </button>
</div>

<!-- Incidents List -->
<div class="glass-panel p-6">
    <div class="overflow-x-auto">
        <table class="cyber-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Threat Level</th>
                    <th>Status</th>
                    <th>Reported By</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($incidents as $inc): ?>
                <tr>
                    <td class="text-slate-400 font-mono">#<?= str_pad($inc['id'], 4, '0', STR_PAD_LEFT) ?></td>
                    <td class="font-medium text-slate-200"><?= htmlspecialchars($inc['title']) ?></td>
                    <td>
                        <?php
                            $levelColor = 'text-blue-400';
                            if($inc['threat_level'] == 'high') $levelColor = 'text-orange-400';
                            if($inc['threat_level'] == 'critical') $levelColor = 'text-red-400';
                        ?>
                        <span class="<?= $levelColor ?> uppercase text-xs font-bold flex items-center gap-2">
                            <span class="status-dot status-<?= $inc['threat_level'] ?>"></span>
                            <?= $inc['threat_level'] ?>
                        </span>
                    </td>
                    <td>
                        <span class="bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded uppercase tracking-wide border border-slate-700">
                            <?= $inc['status'] ?>
                        </span>
                    </td>
                    <td class="text-sm text-slate-400"><?= htmlspecialchars($inc['username']) ?></td>
                    <td class="text-sm text-slate-400"><?= date('M d, Y', strtotime($inc['created_at'])) ?></td>
                    <td>
                        <button class="text-cyan-400 hover:text-cyan-300 text-sm cyber-font uppercase tracking-wider">Review</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- New Incident Modal -->
<div id="newIncidentModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 hidden flex items-center justify-center">
    <div class="glass-panel p-8 w-full max-w-2xl border-cyan-500/50">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl cyber-font text-white">FILE INCIDENT REPORT</h2>
            <button onclick="document.getElementById('newIncidentModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form method="POST" action="incidents.php" class="space-y-4">
            <input type="hidden" name="action" value="create">
            
            <div>
                <label class="block text-cyan-400 text-xs font-bold mb-2 uppercase tracking-wider cyber-font">Incident Title</label>
                <input type="text" name="title" class="cyber-input" required>
            </div>
            
            <div>
                <label class="block text-cyan-400 text-xs font-bold mb-2 uppercase tracking-wider cyber-font">Detailed Description</label>
                <textarea name="description" class="cyber-input h-32" required></textarea>
            </div>
            
            <div>
                <label class="block text-cyan-400 text-xs font-bold mb-2 uppercase tracking-wider cyber-font">Threat Level Assessment</label>
                <select name="threat_level" class="cyber-input">
                    <option value="low">Low - Routine observation</option>
                    <option value="medium">Medium - Suspicious activity</option>
                    <option value="high">High - Active attack detected</option>
                    <option value="critical">Critical - System compromise/Data breach</option>
                </select>
            </div>
            
            <div class="pt-4 flex justify-end gap-4">
                <button type="button" onclick="document.getElementById('newIncidentModal').classList.add('hidden')" class="px-4 py-2 text-slate-400 hover:text-white">CANCEL</button>
                <button type="submit" class="cyber-btn bg-cyan-500/20">SUBMIT TO SYSTEM</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
