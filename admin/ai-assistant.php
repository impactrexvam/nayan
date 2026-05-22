<?php include '../includes/header.php'; ?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl cyber-font text-white mb-2">AI <span class="neon-text-blue">INVESTIGATOR</span></h1>
        <p class="text-slate-400 text-sm">Automated threat classification and intelligence summaries</p>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-8">
    
    <!-- AI Chat/Log Panel -->
    <div class="lg:col-span-2 glass-panel p-6 flex flex-col h-[600px]">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-700">
            <div class="w-3 h-3 bg-green-500 rounded-full shadow-[0_0_10px_#22c55e] animate-pulse"></div>
            <h3 class="cyber-font text-white uppercase tracking-widest text-sm">NAYAN AI CORE - ONLINE</h3>
        </div>
        
        <div id="aiChatBox" class="flex-1 overflow-y-auto pr-4 space-y-6">
            <!-- Initial AI Message -->
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded bg-cyan-500/20 border border-cyan-500 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div class="bg-slate-800/50 border border-slate-700 p-4 rounded-r-xl rounded-bl-xl">
                    <p class="text-slate-300 text-sm leading-relaxed typing-effect">System initialized. I am NAYAN AI. I have analyzed 4,032 network logs in the past hour. 3 critical anomalies detected originating from unknown IPs. How would you like to proceed with the investigation?</p>
                </div>
            </div>
        </div>

        <div class="mt-4 relative">
            <input type="text" id="aiInput" class="cyber-input pr-24" placeholder="Request threat analysis, summaries, or suspect profiles...">
            <button id="aiSubmitBtn" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-cyan-400 hover:text-white cyber-font text-sm font-bold tracking-wider px-2">ANALYZE</button>
        </div>
    </div>

    <!-- Quick Analysis Options -->
    <div class="space-y-6">
        <div class="glass-panel p-6">
            <h3 class="cyber-font text-purple-400 mb-4 text-sm tracking-wider uppercase">Auto-Generate Reports</h3>
            <div class="space-y-3">
                <button onclick="simulateAI('Generate a comprehensive summary of the recent phishing campaign targeting local banks.')" class="w-full text-left p-3 border border-slate-700 rounded bg-slate-800/50 hover:border-cyan-500 hover:bg-cyan-500/10 transition group">
                    <p class="text-sm text-slate-300 group-hover:text-white">Phishing Campaign Analysis</p>
                </button>
                <button onclick="simulateAI('Trace the origin IP 192.168.1.55 and find all connected suspect profiles.')" class="w-full text-left p-3 border border-slate-700 rounded bg-slate-800/50 hover:border-cyan-500 hover:bg-cyan-500/10 transition group">
                    <p class="text-sm text-slate-300 group-hover:text-white">IP Traceroute & Linkage</p>
                </button>
                <button onclick="simulateAI('Provide a risk assessment for the MAC address MAC-A1B2.')" class="w-full text-left p-3 border border-slate-700 rounded bg-slate-800/50 hover:border-cyan-500 hover:bg-cyan-500/10 transition group">
                    <p class="text-sm text-slate-300 group-hover:text-white">Device Risk Assessment</p>
                </button>
            </div>
        </div>

        <div class="glass-panel p-6 border-t-4 border-t-cyan-500">
            <h3 class="cyber-font text-white mb-2 text-sm tracking-wider uppercase">Processing Power</h3>
            <div class="flex justify-between text-xs text-slate-400 mb-1">
                <span>CPU Load</span>
                <span class="text-cyan-400">84%</span>
            </div>
            <div class="w-full bg-slate-800 rounded-full h-1.5 mb-4">
                <div class="bg-cyan-500 h-1.5 rounded-full w-[84%]"></div>
            </div>
            
            <div class="flex justify-between text-xs text-slate-400 mb-1">
                <span>Neural Net Capacity</span>
                <span class="text-purple-400">92%</span>
            </div>
            <div class="w-full bg-slate-800 rounded-full h-1.5 mb-4">
                <div class="bg-purple-500 h-1.5 rounded-full w-[92%]"></div>
            </div>
            
            <div class="text-xs text-slate-500 mt-4 cyber-font text-center tracking-widest">
                DATA ENCRYPTED & SECURED
            </div>
        </div>
    </div>
</div>

<script>
    const chatBox = document.getElementById('aiChatBox');
    const input = document.getElementById('aiInput');
    const submitBtn = document.getElementById('aiSubmitBtn');

    function simulateAI(promptText) {
        if (!promptText.trim()) return;
        
        // Add User Message
        const userHtml = `
            <div class="flex gap-4 justify-end">
                <div class="bg-cyan-500/10 border border-cyan-500/30 p-4 rounded-l-xl rounded-br-xl max-w-[80%]">
                    <p class="text-cyan-100 text-sm">${promptText}</p>
                </div>
                <div class="w-10 h-10 rounded bg-slate-800 border border-slate-600 flex items-center justify-center shrink-0">
                    <span class="text-slate-400 cyber-font text-xs">YOU</span>
                </div>
            </div>
        `;
        chatBox.insertAdjacentHTML('beforeend', userHtml);
        input.value = '';
        chatBox.scrollTop = chatBox.scrollHeight;

        // Show Loading
        const loadId = 'load-' + Date.now();
        const loadHtml = `
            <div id="${loadId}" class="flex gap-4">
                <div class="w-10 h-10 rounded bg-cyan-500/20 border border-cyan-500 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-cyan-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
                <div class="bg-slate-800/50 border border-slate-700 p-4 rounded-r-xl rounded-bl-xl text-slate-400 text-sm cyber-font">
                    ANALYZING THREAT VECTORS...
                </div>
            </div>
        `;
        chatBox.insertAdjacentHTML('beforeend', loadHtml);
        chatBox.scrollTop = chatBox.scrollHeight;

        // Simulate Response Delay
        setTimeout(() => {
            document.getElementById(loadId).remove();
            
            let responseText = "Analysis complete. Based on the patterns matched in the database, the behavior correlates strongly with known cyber syndicates. Recommend immediate isolation of affected nodes.";
            if (promptText.toLowerCase().includes("phishing")) {
                responseText = "Phishing Campaign Summary: Detected 400+ identical emails masking as 'Nepal Bank Alert'. Origin traces back to a proxy server in Eastern Europe. Payload includes a keylogger disguised as a PDF invoice. Risk level: CRITICAL.";
            } else if (promptText.toLowerCase().includes("192.168.1.55")) {
                responseText = "IP Linkage Report: IP 192.168.1.55 is heavily active. It has established connections with Suspect Profile @hacker_ktm and Device MAC-A1B2. Both are flagged in recent ransomware incidents.";
            }

            const aiHtml = `
                <div class="flex gap-4">
                    <div class="w-10 h-10 rounded bg-cyan-500/20 border border-cyan-500 flex items-center justify-center shrink-0 shadow-[0_0_10px_rgba(0,240,255,0.3)]">
                        <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div class="bg-slate-800/50 border border-slate-700 p-4 rounded-r-xl rounded-bl-xl">
                        <p class="text-slate-300 text-sm leading-relaxed">${responseText}</p>
                    </div>
                </div>
            `;
            chatBox.insertAdjacentHTML('beforeend', aiHtml);
            chatBox.scrollTop = chatBox.scrollHeight;
        }, 2000);
    }

    submitBtn.addEventListener('click', () => simulateAI(input.value));
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') simulateAI(input.value);
    });
</script>

<?php include '../includes/footer.php'; ?>
