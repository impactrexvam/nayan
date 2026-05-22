<!-- Sidebar -->
<aside class="sidebar h-screen fixed left-0 top-0 overflow-y-auto">
    <div class="flex items-center gap-2 mb-10 pl-2">
        <div class="w-8 h-8 rounded bg-cyan-500 shadow-[0_0_15px_#00f0ff] animate-pulse"></div>
        <span class="text-2xl font-bold cyber-font text-white tracking-wider">NAYAN<span class="text-purple-500">AI</span></span>
    </div>

    <div class="mb-8 pl-2">
        <p class="text-xs text-slate-500 cyber-font mb-1 uppercase">Logged in as</p>
        <p class="text-cyan-400 font-semibold cyber-font tracking-wide">AGENT: <?= htmlspecialchars($_SESSION['username']) ?></p>
        <p class="text-xs text-slate-400">ID: <?= htmlspecialchars($_SESSION['badge_number']) ?></p>
    </div>

    <nav class="flex-1 space-y-2">
        <p class="text-xs text-slate-500 font-bold uppercase tracking-widest pl-2 mb-4 mt-6">Core Operations</p>
        
        <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-cyan-500/10 hover:text-cyan-400 transition group">
            <svg class="w-5 h-5 text-slate-500 group-hover:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="cyber-font text-sm tracking-wide">Command Center</span>
        </a>

        <a href="incidents.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-cyan-500/10 hover:text-cyan-400 transition group">
            <svg class="w-5 h-5 text-slate-500 group-hover:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span class="cyber-font text-sm tracking-wide">Incident Logs</span>
        </a>

        <a href="alerts.php" class="flex items-center justify-between px-4 py-3 rounded-lg text-slate-300 hover:bg-cyan-500/10 hover:text-cyan-400 transition group">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-slate-500 group-hover:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                <span class="cyber-font text-sm tracking-wide">Alert Center</span>
            </div>
            <span class="bg-red-500/20 text-red-400 text-xs py-1 px-2 rounded cyber-font">3</span>
        </a>

        <p class="text-xs text-slate-500 font-bold uppercase tracking-widest pl-2 mb-4 mt-8">Intelligence Analysis</p>

        <a href="ai-assistant.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-purple-500/10 hover:text-purple-400 transition group">
            <svg class="w-5 h-5 text-slate-500 group-hover:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            <span class="cyber-font text-sm tracking-wide">AI Assistant</span>
        </a>

        <a href="network.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-purple-500/10 hover:text-purple-400 transition group">
            <svg class="w-5 h-5 text-slate-500 group-hover:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
            <span class="cyber-font text-sm tracking-wide">Network Intel</span>
        </a>

        <a href="heatmap.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-purple-500/10 hover:text-purple-400 transition group">
            <svg class="w-5 h-5 text-slate-500 group-hover:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
            <span class="cyber-font text-sm tracking-wide">Heatmap</span>
        </a>
    </nav>

    <div class="mt-auto pt-8">
        <a href="../logout.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:bg-red-500/10 hover:text-red-400 transition group">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            <span class="cyber-font text-sm tracking-wide">Disconnect</span>
        </a>
    </div>
</aside>
