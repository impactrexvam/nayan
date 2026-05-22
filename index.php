<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NAYAN AI - Cyber Intelligence Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/style.css">
    <!-- GSAP & ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <style>
        .hero-bg {
            background: radial-gradient(circle at center, rgba(0, 240, 255, 0.1) 0%, transparent 60%);
        }
        .nav-glass {
            background: rgba(5, 11, 20, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 240, 255, 0.1);
        }
    </style>
</head>
<body class="relative text-slate-300">

    <div class="cyber-grid"></div>

    <!-- Navigation -->
    <nav class="fixed w-full z-50 nav-glass px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2 cursor-pointer">
                <div class="w-8 h-8 rounded bg-cyan-500 shadow-[0_0_15px_#00f0ff] animate-pulse"></div>
                <span class="text-2xl font-bold cyber-font tracking-wider text-white">NAYAN<span class="text-purple-500">AI</span></span>
            </div>
            <div class="hidden md:flex gap-8 text-sm font-semibold tracking-wide">
                <a href="#about" class="hover:text-cyan-400 transition">ABOUT</a>
                <a href="#features" class="hover:text-cyan-400 transition">FEATURES</a>
                <a href="#workflow" class="hover:text-cyan-400 transition">WORKFLOW</a>
            </div>
            <div>
                <a href="login.php" class="cyber-btn text-sm py-2 px-4">SECURE LOGIN</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center justify-center relative pt-20 overflow-hidden hero-bg">
        <div class="max-w-5xl mx-auto text-center z-10 px-4">
            <h1 class="text-5xl md:text-7xl font-black cyber-font mb-6 leading-tight hero-title opacity-0 translate-y-10">
                <span class="neon-text-blue block">INTELLIGENT</span>
                DIGITAL EYE FOR
                <span class="text-purple-400 block neon-text-purple">NEPAL POLICE</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-400 mb-10 max-w-3xl mx-auto hero-desc opacity-0 translate-y-10">
                Advanced AI-Powered Cybercrime Intelligence & Threat Detection Platform designed exclusively for national security and modern cyber investigations.
            </p>
            <div class="flex justify-center gap-4 hero-buttons opacity-0 translate-y-10">
                <a href="#features" class="cyber-btn bg-cyan-500/10 hover:bg-cyan-500 hover:text-black">DISCOVER SYSTEM</a>
                <a href="login.php" class="cyber-btn border-purple-500 text-purple-400 hover:bg-purple-500 hover:text-white hover:shadow-[0_0_20px_#bc13fe]">ENTER TERMINAL</a>
            </div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-1/4 left-10 w-32 h-32 border border-cyan-500/20 rounded-full animate-[spin_10s_linear_infinite]"></div>
        <div class="absolute bottom-1/4 right-10 w-48 h-48 border border-purple-500/20 rounded-full animate-[spin_15s_linear_infinite_reverse]"></div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 relative">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <h2 class="text-3xl md:text-4xl cyber-font neon-text-blue mb-6">WHAT IS NAYAN AI?</h2>
                <p class="text-slate-400 mb-4 leading-relaxed">
                    NAYAN AI is a futuristic cyber intelligence platform built to monitor, analyze, and neutralize cyber threats in real-time. Designed for the Nepal Police, it serves as the ultimate SOC (Security Operations Center) dashboard.
                </p>
                <p class="text-slate-400 leading-relaxed">
                    By leveraging artificial intelligence and advanced graph networks, NAYAN AI detects scam patterns, maps criminal syndicates, and generates automated intelligence reports instantly.
                </p>
            </div>
            <div class="glass-panel p-8" data-aos="fade-left">
                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center p-4 border border-slate-700 rounded-lg hover:border-cyan-500 transition">
                        <h3 class="text-4xl cyber-font text-cyan-400 mb-2">24/7</h3>
                        <p class="text-xs uppercase tracking-widest text-slate-500">Threat Monitoring</p>
                    </div>
                    <div class="text-center p-4 border border-slate-700 rounded-lg hover:border-purple-500 transition">
                        <h3 class="text-4xl cyber-font text-purple-400 mb-2">99%</h3>
                        <p class="text-xs uppercase tracking-widest text-slate-500">Phishing Detection</p>
                    </div>
                    <div class="text-center p-4 border border-slate-700 rounded-lg hover:border-cyan-500 transition">
                        <h3 class="text-4xl cyber-font text-cyan-400 mb-2">0ms</h3>
                        <p class="text-xs uppercase tracking-widest text-slate-500">Alert Latency</p>
                    </div>
                    <div class="text-center p-4 border border-slate-700 rounded-lg hover:border-purple-500 transition">
                        <h3 class="text-4xl cyber-font text-purple-400 mb-2">AI</h3>
                        <p class="text-xs uppercase tracking-widest text-slate-500">Automated Insights</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Capabilities & Features -->
    <section id="features" class="py-24 bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-5xl cyber-font neon-text-purple mb-4">SYSTEM CAPABILITIES</h2>
                <p class="text-slate-400">Military-grade modules for comprehensive cyber investigation.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="glass-panel p-8 hover:-translate-y-2 transition duration-300" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-12 h-12 rounded bg-cyan-500/20 flex items-center justify-center text-cyan-400 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">AI Assistant</h3>
                    <p class="text-sm text-slate-400">Automated threat classification and intelligence report generation using simulated OpenAI models.</p>
                </div>
                
                <!-- Card 2 -->
                <div class="glass-panel p-8 hover:-translate-y-2 transition duration-300" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 rounded bg-purple-500/20 flex items-center justify-center text-purple-400 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">Network Mapping</h3>
                    <p class="text-sm text-slate-400">Visualize complex connections between suspects, IPs, and compromised devices using interactive graphs.</p>
                </div>

                <!-- Card 3 -->
                <div class="glass-panel p-8 hover:-translate-y-2 transition duration-300" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-12 h-12 rounded bg-cyan-500/20 flex items-center justify-center text-cyan-400 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">Heatmap Analytics</h3>
                    <p class="text-sm text-slate-400">Province-wise geographical visualization of cybercrime density across Nepal for strategic deployment.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-800 py-12 relative">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded bg-cyan-500"></div>
                <span class="text-xl font-bold cyber-font text-white">NAYAN<span class="text-purple-500">AI</span></span>
            </div>
            <p class="text-slate-500 text-sm">Built for Nepal Police Hackathon 2083. Confidential System.</p>
        </div>
    </footer>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // GSAP Hero Animation
        gsap.to(".hero-title", {y: 0, opacity: 1, duration: 1, ease: "power3.out", delay: 0.2});
        gsap.to(".hero-desc", {y: 0, opacity: 1, duration: 1, ease: "power3.out", delay: 0.4});
        gsap.to(".hero-buttons", {y: 0, opacity: 1, duration: 1, ease: "power3.out", delay: 0.6});
    </script>
</body>
</html>
