<?php include '../includes/header.php'; ?>

<?php
// Fetch Nodes and Edges for Cytoscape
$nodes = $pdo->query("SELECT * FROM network_nodes")->fetchAll();
$edges = $pdo->query("SELECT * FROM network_edges")->fetchAll();

$cy_elements = [];

// Format Nodes
foreach ($nodes as $node) {
    $color = '#3b82f6'; // default blue
    if ($node['type'] == 'suspect') $color = '#ef4444'; // red
    if ($node['type'] == 'account') $color = '#bc13fe'; // purple
    if ($node['type'] == 'device') $color = '#eab308'; // yellow
    
    $cy_elements[] = [
        'data' => [
            'id' => $node['id'],
            'label' => $node['label'],
            'type' => $node['type'],
            'score' => $node['risk_score']
        ],
        'style' => [
            'background-color' => $color
        ]
    ];
}

// Format Edges
foreach ($edges as $edge) {
    $cy_elements[] = [
        'data' => [
            'id' => 'e' . $edge['id'],
            'source' => $edge['source'],
            'target' => $edge['target'],
            'label' => $edge['relationship']
        ]
    ];
}
$cy_json = json_encode($cy_elements);
?>

<div class="mb-8">
    <h1 class="text-3xl cyber-font text-white mb-2">NETWORK <span class="neon-text-purple">INTELLIGENCE</span></h1>
    <p class="text-slate-400 text-sm">Visualize connections between suspects, IPs, and compromised devices</p>
</div>

<div class="grid lg:grid-cols-4 gap-6 h-[70vh]">
    <!-- Filters / Info Panel -->
    <div class="lg:col-span-1 glass-panel p-6 flex flex-col">
        <h3 class="cyber-font text-cyan-400 mb-6 text-sm tracking-wider uppercase border-b border-slate-700 pb-2">Legend & Controls</h3>
        
        <div class="space-y-4 mb-8">
            <div class="flex items-center gap-3">
                <div class="w-4 h-4 rounded-full bg-[#ef4444] shadow-[0_0_8px_#ef4444]"></div>
                <span class="text-slate-300 text-sm">Suspect Identity</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-4 h-4 rounded-full bg-[#bc13fe] shadow-[0_0_8px_#bc13fe]"></div>
                <span class="text-slate-300 text-sm">Social/Bank Account</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-4 h-4 rounded-full bg-[#3b82f6] shadow-[0_0_8px_#3b82f6]"></div>
                <span class="text-slate-300 text-sm">IP Address</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-4 h-4 rounded-full bg-[#eab308] shadow-[0_0_8px_#eab308]"></div>
                <span class="text-slate-300 text-sm">Hardware Device</span>
            </div>
        </div>

        <div id="nodeInfoPanel" class="flex-1 bg-slate-800/50 border border-slate-700 rounded-lg p-4 hidden">
            <h4 class="cyber-font text-white text-sm mb-2" id="nodeLabel">--</h4>
            <div class="text-xs text-slate-400 space-y-2">
                <p>Type: <span id="nodeType" class="text-cyan-400 uppercase">--</span></p>
                <p>Risk Score: <span id="nodeScore" class="text-red-400 font-bold">--</span>/100</p>
                <p>Connections: <span id="nodeConnections" class="text-white">--</span></p>
            </div>
            <button class="mt-4 w-full cyber-btn text-xs py-1">DEEP SCAN</button>
        </div>
        <div id="nodeInfoEmpty" class="flex-1 border border-dashed border-slate-700 rounded-lg p-4 flex items-center justify-center text-slate-500 text-xs cyber-font text-center">
            SELECT A NODE ON THE MAP TO VIEW DETAILS
        </div>
    </div>

    <!-- Cytoscape Container -->
    <div class="lg:col-span-3 glass-panel p-2 relative overflow-hidden">
        <div id="cy" class="w-full h-full bg-[#050b14] rounded-lg relative z-10"></div>
        <!-- Scanning animation overlay -->
        <div class="absolute top-0 left-0 w-full h-[2px] bg-cyan-500/50 shadow-[0_0_20px_#00f0ff] z-20 animate-[scan_4s_linear_infinite]"></div>
    </div>
</div>

<style>
    @keyframes scan {
        0% { top: 0; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { top: 100%; opacity: 0; }
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const elements = <?= $cy_json ?>;
        
        const cy = cytoscape({
            container: document.getElementById('cy'),
            elements: elements,
            style: [
                {
                    selector: 'node',
                    style: {
                        'label': 'data(label)',
                        'color': '#e2e8f0',
                        'font-size': '10px',
                        'font-family': 'Orbitron',
                        'text-valign': 'bottom',
                        'text-halign': 'center',
                        'text-margin-y': '5px',
                        'text-outline-width': 2,
                        'text-outline-color': '#050b14',
                        'width': 'mapData(score, 0, 100, 20, 50)',
                        'height': 'mapData(score, 0, 100, 20, 50)',
                        'border-width': 2,
                        'border-color': '#fff'
                    }
                },
                {
                    selector: 'edge',
                    style: {
                        'width': 2,
                        'line-color': 'rgba(0, 240, 255, 0.3)',
                        'target-arrow-color': 'rgba(0, 240, 255, 0.5)',
                        'target-arrow-shape': 'triangle',
                        'curve-style': 'bezier',
                        'label': 'data(label)',
                        'font-size': '8px',
                        'color': '#94a3b8',
                        'text-rotation': 'autorotate',
                        'text-margin-y': '-10px'
                    }
                },
                {
                    selector: ':selected',
                    style: {
                        'border-width': 4,
                        'border-color': '#00f0ff',
                        'line-color': '#00f0ff',
                        'target-arrow-color': '#00f0ff',
                        'shadow-blur': 20,
                        'shadow-color': '#00f0ff',
                        'shadow-opacity': 0.8
                    }
                }
            ],
            layout: {
                name: 'cose',
                padding: 50,
                nodeRepulsion: 400000,
                idealEdgeLength: 100
            }
        });

        // Handle Node Click
        cy.on('tap', 'node', function(evt){
            const node = evt.target;
            const data = node.data();
            
            document.getElementById('nodeInfoEmpty').classList.add('hidden');
            document.getElementById('nodeInfoPanel').classList.remove('hidden');
            
            document.getElementById('nodeLabel').innerText = data.label;
            document.getElementById('nodeType').innerText = data.type;
            document.getElementById('nodeScore').innerText = data.score;
            document.getElementById('nodeConnections').innerText = node.degree();
        });

        cy.on('tap', function(evt){
            if(evt.target === cy){
                document.getElementById('nodeInfoEmpty').classList.remove('hidden');
                document.getElementById('nodeInfoPanel').classList.add('hidden');
            }
        });
    });
</script>

<?php include '../includes/footer.php'; ?>
