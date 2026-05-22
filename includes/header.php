<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NAYAN AI - Intelligence Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../css/style.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Cytoscape.js for Network Mapping -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cytoscape/3.26.0/cytoscape.min.js"></script>
    <!-- GSAP for animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body class="dashboard-container relative">
    
    <div class="cyber-grid"></div>
    
    <?php include 'sidebar.php'; ?>
    
    <main class="main-content ml-[280px] w-[calc(100%-280px)]">
        
        <!-- Top Nav -->
        <header class="flex justify-between items-center mb-8 glass-panel p-4 rounded-xl sticky top-4 z-40">
            <div class="w-1/3 relative">
                <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" placeholder="Search targets, IPs, or incidents..." class="cyber-input pl-10 text-sm">
            </div>
            
            <div class="flex items-center gap-6">
                <div class="relative cursor-pointer">
                    <svg class="w-6 h-6 text-slate-400 hover:text-cyan-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full animate-ping"></span>
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
                </div>
                <div class="flex items-center gap-3 border-l border-slate-700 pl-6">
                    <div class="w-10 h-10 rounded-full bg-slate-800 border border-cyan-500/30 flex items-center justify-center text-cyan-400 font-bold">
                        <?= substr($_SESSION['username'], 0, 1) ?>
                    </div>
                    <div class="text-sm">
                        <p class="font-bold text-white"><?= htmlspecialchars($_SESSION['username']) ?></p>
                        <p class="text-xs text-slate-400 cyber-font"><?= strtoupper(htmlspecialchars($_SESSION['role'])) ?></p>
                    </div>
                </div>
            </div>
        </header>
