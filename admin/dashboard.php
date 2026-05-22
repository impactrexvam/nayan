<?php include '../includes/header.php'; ?>

<?php
// Fetch stats
$stats = [];

// Total Open Incidents
$stmt = $pdo->query("SELECT COUNT(*) FROM incidents WHERE status = 'open' OR status = 'investigating'");
$stats['open_incidents'] = $stmt->fetchColumn();

// Critical Threats
$stmt = $pdo->query("SELECT COUNT(*) FROM threats WHERE severity = 'critical'");
$stats['critical_threats'] = $stmt->fetchColumn();

// Unread Alerts
$stmt = $pdo->query("SELECT COUNT(*) FROM alerts WHERE is_read = 0");
$stats['unread_alerts'] = $stmt->fetchColumn();

// Recent Incidents
$recent_incidents = $pdo->query("SELECT title, threat_level, status, created_at FROM incidents ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<!-- Dashboard Content -->
<div class="mb-8">
    <h1 class="text-3xl cyber-font text-white mb-2">COMMAND <span class="neon-text-blue">CENTER</span></h1>
    <p class="text-slate-400 text-sm">Real-time Nepal Police Cyber Threat Intelligence</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="glass-panel p-6 border-l-4 border-l-cyan-500 relative overflow-hidden group">
        <div class="absolute right-0 top-0 w-16 h-16 bg-cyan-500/10 rounded-bl-full z-0 group-hover:scale-150 transition duration-500"></div>
        <p class="text-slate-400 text-xs font-bold tracking-wider uppercase mb-1 relative z-10">Active Cases</p>
        <h2 class="text-4xl cyber-font text-white relative z-10"><?= $stats['open_incidents'] ?></h2>
    </div>
    
    <div class="glass-panel p-6 border-l-4 border-l-red-500 relative overflow-hidden group">
        <div class="absolute right-0 top-0 w-16 h-16 bg-red-500/10 rounded-bl-full z-0 group-hover:scale-150 transition duration-500"></div>
        <p class="text-slate-400 text-xs font-bold tracking-wider uppercase mb-1 relative z-10">Critical Threats</p>
        <h2 class="text-4xl cyber-font text-red-400 relative z-10"><?= $stats['critical_threats'] ?></h2>
    </div>
    
    <div class="glass-panel p-6 border-l-4 border-l-purple-500 relative overflow-hidden group">
        <div class="absolute right-0 top-0 w-16 h-16 bg-purple-500/10 rounded-bl-full z-0 group-hover:scale-150 transition duration-500"></div>
        <p class="text-slate-400 text-xs font-bold tracking-wider uppercase mb-1 relative z-10">System Alerts</p>
        <h2 class="text-4xl cyber-font text-purple-400 relative z-10"><?= $stats['unread_alerts'] ?></h2>
    </div>
    
    <div class="glass-panel p-6 border-l-4 border-l-green-500 relative overflow-hidden group">
        <div class="absolute right-0 top-0 w-16 h-16 bg-green-500/10 rounded-bl-full z-0 group-hover:scale-150 transition duration-500"></div>
        <p class="text-slate-400 text-xs font-bold tracking-wider uppercase mb-1 relative z-10">AI Confidence</p>
        <h2 class="text-4xl cyber-font text-green-400 relative z-10">94%</h2>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <div class="glass-panel p-6">
        <h3 class="cyber-font text-cyan-400 mb-6 text-sm tracking-wider uppercase flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-cyan-500 animate-pulse"></div>
            Threat Frequency (7 Days)
        </h3>
        <div class="h-[250px] relative">
            <canvas id="threatChart"></canvas>
        </div>
    </div>
    
    <div class="glass-panel p-6">
        <h3 class="cyber-font text-purple-400 mb-6 text-sm tracking-wider uppercase flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-purple-500 animate-pulse"></div>
            Attack Vectors
        </h3>
        <div class="h-[250px] relative">
            <canvas id="vectorChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="glass-panel p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="cyber-font text-white text-sm tracking-wider uppercase">Recent Incidents</h3>
        <a href="incidents.php" class="text-xs text-cyan-400 hover:text-white transition">VIEW ALL</a>
    </div>
    <div class="overflow-x-auto">
        <table class="cyber-table">
            <thead>
                <tr>
                    <th>Incident</th>
                    <th>Threat Level</th>
                    <th>Status</th>
                    <th>Time Detected</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_incidents as $inc): ?>
                <tr>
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
                    <td class="text-sm text-slate-400"><?= date('M d, Y H:i', strtotime($inc['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($recent_incidents)): ?>
                <tr><td colspan="4" class="text-center text-slate-500 py-4">No incidents found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js Initialization -->
<script>
    // Global Chart Settings
    Chart.defaults.color = '#94a3b8';
    Chart.defaults.font.family = "'Inter', sans-serif";

    // Threat Frequency Line Chart
    const ctxThreat = document.getElementById('threatChart').getContext('2d');
    new Chart(ctxThreat, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'DDoS Attacks',
                data: [12, 19, 15, 25, 22, 30, 28],
                borderColor: '#00f0ff',
                backgroundColor: 'rgba(0, 240, 255, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }, {
                label: 'Phishing',
                data: [5, 8, 12, 7, 15, 10, 18],
                borderColor: '#bc13fe',
                backgroundColor: 'rgba(188, 19, 254, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: { grid: { color: 'rgba(30, 41, 59, 0.5)' } },
                x: { grid: { color: 'rgba(30, 41, 59, 0.5)' } }
            }
        }
    });

    // Attack Vector Doughnut Chart
    const ctxVector = document.getElementById('vectorChart').getContext('2d');
    new Chart(ctxVector, {
        type: 'doughnut',
        data: {
            labels: ['Social Engineering', 'Malware', 'Ransomware', 'Insider Threat'],
            datasets: [{
                data: [45, 25, 20, 10],
                backgroundColor: ['#00f0ff', '#bc13fe', '#ef4444', '#eab308'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { position: 'right' }
            }
        }
    });
</script>

<?php include '../includes/footer.php'; ?>
