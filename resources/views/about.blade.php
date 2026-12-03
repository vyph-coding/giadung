@extends('layouts.client')

@section('title', 'Về chúng tôi - GiaDụngPro VIP')

@section('content')
    <!-- Modern Dynamic Hero Banner: Thiết kế hiện đại sang trọng với Aurora Blobs và Canvas tương tác -->
    <style>
        /* Base hero background with subtle luxury gradient smoothly blending into page */
        .about-hero-modern {
            background: linear-gradient(180deg, rgba(224, 242, 254, 0.75) 0%, rgba(240, 249, 255, 0.6) 50%, rgba(248, 250, 252, 0) 100%);
            position: relative;
        }
        .dark .about-hero-modern {
            background: linear-gradient(180deg, rgba(3, 7, 18, 0.85) 0%, rgba(8, 18, 37, 0.7) 50%, rgba(2, 6, 23, 0) 100%);
        }

        /* Subtle cyber dot grid */
        .about-hero-grid {
            background-image: radial-gradient(rgba(2, 132, 199, 0.16) 1.2px, transparent 1.2px);
            background-size: 26px 26px;
            mask-image: radial-gradient(ellipse 70% 65% at 50% 50%, #000 50%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 70% 65% at 50% 50%, #000 50%, transparent 100%);
        }
        .dark .about-hero-grid {
            background-image: radial-gradient(rgba(56, 189, 248, 0.22) 1.2px, transparent 1.2px);
        }

        /* Fluid organic aurora blobs */
        @keyframes auroraFloat1 {
            0% { transform: translate(0px, 0px) scale(1) rotate(0deg); }
            33% { transform: translate(60px, -30px) scale(1.15) rotate(45deg); }
            66% { transform: translate(-40px, 40px) scale(0.92) rotate(-30deg); }
            100% { transform: translate(0px, 0px) scale(1) rotate(0deg); }
        }
        @keyframes auroraFloat2 {
            0% { transform: translate(0px, 0px) scale(1.1) rotate(0deg); }
            33% { transform: translate(-70px, 40px) scale(0.95) rotate(-60deg); }
            66% { transform: translate(50px, -50px) scale(1.2) rotate(30deg); }
            100% { transform: translate(0px, 0px) scale(1.1) rotate(0deg); }
        }
        @keyframes auroraFloat3 {
            0% { transform: translate(0px, 0px) scale(0.95); opacity: 0.4; }
            50% { transform: translate(40px, 30px) scale(1.18); opacity: 0.65; }
            100% { transform: translate(0px, 0px) scale(0.95); opacity: 0.4; }
        }
        @keyframes gentleGlowPulse {
            0%, 100% { opacity: 0.55; transform: scale(1); }
            50% { opacity: 0.85; transform: scale(1.08); }
        }

        .blob-aurora-1 {
            animation: auroraFloat1 18s ease-in-out infinite;
            will-change: transform;
        }
        .blob-aurora-2 {
            animation: auroraFloat2 22s ease-in-out infinite;
            will-change: transform;
        }
        .blob-aurora-3 {
            animation: auroraFloat3 16s ease-in-out infinite;
            will-change: transform, opacity;
        }
        .blob-aurora-pulse {
            animation: gentleGlowPulse 8s ease-in-out infinite;
            will-change: transform, opacity;
        }
        footer {
            position: relative;
            z-index: 20;
        }

        /* Ambient Organic Float Animations: Hiệu ứng các khối thẻ lơ lửng chậm rãi và êm ái */
        @keyframes ambientCardFloatA {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }
        @keyframes ambientCardFloatB {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes ambientCardFloatC {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        @keyframes ambientCardFloatD {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        .float-slow-1 {
            animation: ambientCardFloatA 6.5s ease-in-out infinite;
            will-change: transform;
        }
        .float-slow-2 {
            animation: ambientCardFloatB 7.5s ease-in-out 1.2s infinite;
            will-change: transform;
        }
        .float-slow-3 {
            animation: ambientCardFloatC 6.8s ease-in-out 2.5s infinite;
            will-change: transform;
        }
        .float-slow-4 {
            animation: ambientCardFloatD 8.2s ease-in-out 0.8s infinite;
            will-change: transform;
        }

        /* Tự động tạm dừng chuyển động lơ lửng khi rê chuột vào để người dùng đọc thông tin dễ dàng */
        .float-slow-1:hover,
        .float-slow-2:hover,
        .float-slow-3:hover,
        .float-slow-4:hover {
            animation-play-state: paused;
        }

        @media (prefers-reduced-motion: reduce) {
            .float-slow-1,
            .float-slow-2,
            .float-slow-3,
            .float-slow-4 {
                animation: none !important;
            }
        }
    </style>

    <!-- Global Interactive Constellation Canvas cho toàn bộ trang Về Chúng Tôi -->
    <canvas id="about-global-canvas" class="fixed inset-0 w-full h-full pointer-events-none z-10"></canvas>

    <section id="about-hero-section" class="about-hero-modern relative text-slate-900 dark:text-white overflow-hidden py-20 sm:py-24 px-4 sm:px-6 lg:px-8 text-center transition-colors duration-500">

        <!-- 2. Cyber Blueprint Dot Grid Overlay -->
        <div class="about-hero-grid absolute inset-0 pointer-events-none z-[5] opacity-80"></div>

        <!-- 3. Ambient Fluid Aurora Glow Blobs (GPU Accelerated) -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
            <!-- Top Left Cyan / Ice Glow -->
            <div class="blob-aurora-1 absolute -top-24 -left-20 w-[420px] h-[420px] rounded-full blur-[80px] bg-gradient-to-tr from-sky-400/35 via-cyan-300/40 to-blue-500/20 dark:from-sky-500/30 dark:via-cyan-400/25 dark:to-blue-600/20"></div>
            
            <!-- Top Right Deep Sapphire & Candy Blue Glow -->
            <div class="blob-aurora-2 absolute -top-20 -right-20 w-[480px] h-[480px] rounded-full blur-[90px] bg-gradient-to-br from-[#B2D5E5]/70 via-sky-400/35 to-indigo-400/25 dark:from-sky-600/30 dark:via-indigo-500/25 dark:to-cyan-400/20"></div>
            
            <!-- Center Warm Amber / Sunset Sparkle Accent -->
            <div class="blob-aurora-3 absolute top-1/3 left-1/2 -translate-x-1/2 w-[380px] h-[320px] rounded-full blur-[85px] bg-gradient-to-r from-amber-300/25 via-orange-400/15 to-transparent dark:from-sky-400/15 dark:via-amber-500/10 dark:to-transparent"></div>
            
            <!-- Bottom Soft Fill Glow -->
            <div class="blob-aurora-pulse absolute -bottom-24 left-1/4 w-[500px] h-[300px] rounded-full blur-[100px] bg-gradient-to-t from-sky-300/30 via-cyan-200/20 to-transparent dark:from-cyan-950/40 dark:via-sky-900/25 dark:to-transparent"></div>
        </div>

        <!-- 4. Foreground Content Container -->
        <div class="relative max-w-4xl mx-auto space-y-6 z-20">
            <!-- Badge thương hiệu cao cấp dạng kính thủy tinh có hiệu ứng pulse -->
            <div class="inline-flex items-center gap-2.5 px-4 sm:px-5 py-1.5 bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border border-sky-300/50 dark:border-sky-500/30 rounded-full text-xs font-black uppercase tracking-wider shadow-sm hover:shadow-md hover:scale-[1.03] transition-all duration-300 cursor-default">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-sky-500"></span>
                </span>
                <span class="tracking-wider text-slate-800 dark:text-slate-100 font-extrabold text-[11px] sm:text-xs">
                    Thương Hiệu Gia Dụng Hàng Đầu Việt Nam
                </span>
                <span class="text-amber-500 text-xs">✦</span>
            </div>
            
            <!-- Tiêu đề lớn sang trọng với màu đặc sắc nét, không mờ nhạt chữ nào -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black uppercase tracking-tight leading-tight">
                <span class="text-slate-900 dark:text-white">Về Chúng Tôi — </span>
                <span class="text-[#0284c7] dark:text-sky-400 font-black">GiaDụngPro</span>
            </h1>

            <!-- Dải vạch nhấn gradient viên thuốc cao cấp -->
            <div class="flex items-center justify-center gap-2 my-4">
                <div class="w-10 h-0.5 bg-gradient-to-r from-transparent to-sky-400/60 rounded-full"></div>
                <div class="w-20 h-1.5 bg-gradient-to-r from-sky-500 via-cyan-400 to-blue-600 rounded-full shadow-md shadow-sky-500/30"></div>
                <div class="w-10 h-0.5 bg-gradient-to-l from-transparent to-blue-500/60 rounded-full"></div>
            </div>
            
            <!-- Mô tả đậm rõ, tinh tế -->
            <p class="text-slate-700 dark:text-slate-200 text-base sm:text-lg max-w-2xl mx-auto font-medium leading-relaxed">
                Kiến tạo tổ ấm hiện đại, tiện nghi và sang trọng với những giải pháp đồ gia dụng thông minh chính hãng hàng đầu.
            </p>

            <!-- 4 Thẻ chip chỉ số uy tín chuẩn màu Candy Blue (#B2D5E5) -->
            <div class="pt-3 flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 text-xs sm:text-sm font-bold text-slate-900">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#B2D5E5] border border-white/80 shadow-sm hover:shadow-md hover:scale-105 transition-all duration-300">
                    <span class="text-[#0284c7]">✦</span> <span>100% Chính Hãng CO/CQ</span>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#B2D5E5] border border-white/80 shadow-sm hover:shadow-md hover:scale-105 transition-all duration-300">
                    <span>⚡</span> <span>Giao Nhanh Hỏa Tốc 2H</span>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#B2D5E5] border border-white/80 shadow-sm hover:shadow-md hover:scale-105 transition-all duration-300">
                    <span>🛡️</span> <span>Bảo Hành Tận Tâm 24/7</span>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#B2D5E5] border border-white/80 shadow-sm hover:shadow-md hover:scale-105 transition-all duration-300">
                    <span>💎</span> <span>500.000+ Khách Hàng Tin Dùng</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Canvas Animation Script: Interactive Constellation Network across Entire Page -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('about-global-canvas');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            let width = 0;
            let height = 0;
            let animationFrameId = null;
            let isTabVisible = !document.hidden;

            // Mouse coordinates relative to viewport
            let mouse = { x: null, y: null, maxDistance: 160 };

            function resize() {
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = window.innerWidth;
                height = window.innerHeight;
                canvas.width = width * dpr;
                canvas.height = height * dpr;
                canvas.style.width = width + 'px';
                canvas.style.height = height + 'px';
                ctx.scale(dpr, dpr);
            }

            // Adaptive particle count for silky-smooth 60fps across mobile and desktop
            const count = Math.min(Math.max(Math.floor(window.innerWidth / 22), 35), 75);
            const particles = [];

            class Particle {
                constructor() {
                    this.reset(true);
                }

                reset(initial = false) {
                    this.x = initial ? Math.random() * (width || window.innerWidth) : (Math.random() > 0.5 ? 0 : (width || window.innerWidth));
                    this.y = Math.random() * (height || window.innerHeight);
                    this.vx = (Math.random() - 0.5) * 0.55;
                    this.vy = (Math.random() - 0.5) * 0.45;
                    this.radius = Math.random() * 2 + 1.2;
                    this.baseAlpha = Math.random() * 0.45 + 0.25;
                    this.alpha = this.baseAlpha;
                    this.pulseSpeed = Math.random() * 0.02 + 0.01;
                    this.pulsePhase = Math.random() * Math.PI * 2;
                }

                update() {
                    this.x += this.vx;
                    this.y += this.vy;

                    // Pulse brightness
                    this.pulsePhase += this.pulseSpeed;
                    this.alpha = this.baseAlpha + Math.sin(this.pulsePhase) * 0.15;

                    // Mouse gentle repulsion/attraction interaction
                    if (mouse.x !== null && mouse.y !== null) {
                        const dx = mouse.x - this.x;
                        const dy = mouse.y - this.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < mouse.maxDistance) {
                            const force = (1 - dist / mouse.maxDistance) * 0.035;
                            this.vx -= dx * force;
                            this.vy -= dy * force;
                        }
                    }

                    // Damping to keep movement gentle & organic
                    this.vx *= 0.99;
                    this.vy *= 0.99;

                    // Bounce softly at borders
                    if (this.x < 0) { this.x = 0; this.vx = -this.vx; }
                    if (this.x > width) { this.x = width; this.vx = -this.vx; }
                    if (this.y < 0) { this.y = 0; this.vy = -this.vy; }
                    if (this.y > height) { this.y = height; this.vy = -this.vy; }
                }

                draw() {
                    const isDark = document.documentElement.classList.contains('dark');
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                    ctx.fillStyle = isDark
                        ? `rgba(56, 189, 248, ${this.alpha})`
                        : `rgba(2, 132, 199, ${this.alpha * 0.9})`;
                    ctx.shadowBlur = 6;
                    ctx.shadowColor = isDark ? 'rgba(56, 189, 248, 0.4)' : 'rgba(2, 132, 199, 0.3)';
                    ctx.fill();
                    ctx.shadowBlur = 0;
                }
            }

            resize();
            for (let i = 0; i < count; i++) {
                particles.push(new Particle());
            }

            window.addEventListener('resize', () => {
                resize();
            });

            // Global mouse tracking across the entire page
            window.addEventListener('mousemove', (e) => {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
            });

            window.addEventListener('mouseleave', () => {
                mouse.x = null;
                mouse.y = null;
            });

            // Halt animation when tab is inactive to preserve battery & CPU
            document.addEventListener('visibilitychange', () => {
                isTabVisible = !document.hidden;
                if (isTabVisible && !animationFrameId) {
                    loop();
                } else if (!isTabVisible && animationFrameId) {
                    cancelAnimationFrame(animationFrameId);
                    animationFrameId = null;
                }
            });

            function loop() {
                if (!isTabVisible) {
                    animationFrameId = null;
                    return;
                }

                ctx.clearRect(0, 0, width, height);

                const isDark = document.documentElement.classList.contains('dark');
                const maxLineDist = 125;

                // Draw connecting constellation lines
                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx * dx + dy * dy);

                        if (dist < maxLineDist) {
                            const lineAlpha = (1 - dist / maxLineDist) * (isDark ? 0.28 : 0.2);
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.strokeStyle = isDark
                                ? `rgba(56, 189, 248, ${lineAlpha})`
                                : `rgba(2, 132, 199, ${lineAlpha})`;
                            ctx.lineWidth = 0.9;
                            ctx.stroke();
                        }
                    }

                    // Draw connection to mouse if nearby
                    if (mouse.x !== null && mouse.y !== null) {
                        const dx = particles[i].x - mouse.x;
                        const dy = particles[i].y - mouse.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < mouse.maxDistance) {
                            const mouseLineAlpha = (1 - dist / mouse.maxDistance) * (isDark ? 0.45 : 0.35);
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(mouse.x, mouse.y);
                            ctx.strokeStyle = isDark
                                ? `rgba(125, 211, 252, ${mouseLineAlpha})`
                                : `rgba(2, 132, 199, ${mouseLineAlpha})`;
                            ctx.lineWidth = 1.2;
                            ctx.stroke();
                        }
                    }
                }

                // Update & draw particles
                for (const p of particles) {
                    p.update();
                    p.draw();
                }

                animationFrameId = requestAnimationFrame(loop);
            }

            loop();
        });
    </script>

    <!-- Main Content Container -->
    <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-20">
        
        <!-- 4 Trụ Cột Cam Kết VIP (Pillars Grid) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="float-slow-1 bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-candy-blue/40 rounded-3xl p-6 shadow-xl dark:shadow-[0_10px_30px_rgba(178,213,229,0.15)] hover:shadow-2xl transition-shadow duration-300 backdrop-blur-xl">
                <div class="w-12 h-12 rounded-2xl bg-white/95 dark:bg-candy-blue/15 text-[#0284C7] dark:text-candy-blue flex items-center justify-center font-bold text-xl mb-4 border border-white dark:border-candy-blue/30 shadow-md">
                    🛡️
                </div>
                <h3 class="text-base font-black text-slate-900 dark:text-candy-blue uppercase tracking-wider mb-2">100% Chính Hãng</h3>
                <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed font-semibold">
                    Cam kết sản phẩm nhập khẩu chính ngạch đầy đủ chứng nhận CO/CQ và hóa đơn VAT.
                </p>
            </div>

            <div class="float-slow-2 bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-candy-blue/40 rounded-3xl p-6 shadow-xl dark:shadow-[0_10px_30px_rgba(178,213,229,0.15)] hover:shadow-2xl transition-shadow duration-300 backdrop-blur-xl">
                <div class="w-12 h-12 rounded-2xl bg-white/95 dark:bg-candy-blue/15 text-[#0284C7] dark:text-candy-blue flex items-center justify-center font-bold text-xl mb-4 border border-white dark:border-candy-blue/30 shadow-md">
                    ⚡
                </div>
                <h3 class="text-base font-black text-slate-900 dark:text-candy-blue uppercase tracking-wider mb-2">Bảo Hành Trọn Đời</h3>
                <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed font-semibold">
                    Chế độ hậu mãi tận tâm, hỗ trợ kỹ thuật 24/7 và đổi mới trong 30 ngày nếu phát sinh lỗi.
                </p>
            </div>

            <div class="float-slow-3 bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-candy-blue/40 rounded-3xl p-6 shadow-xl dark:shadow-[0_10px_30px_rgba(178,213,229,0.15)] hover:shadow-2xl transition-shadow duration-300 backdrop-blur-xl">
                <div class="w-12 h-12 rounded-2xl bg-white/95 dark:bg-candy-blue/15 text-[#0284C7] dark:text-candy-blue flex items-center justify-center font-bold text-xl mb-4 border border-white dark:border-candy-blue/30 shadow-md">
                    💎
                </div>
                <h3 class="text-base font-black text-slate-900 dark:text-candy-blue uppercase tracking-wider mb-2">Đẳng Cấp 5 Sao</h3>
                <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed font-semibold">
                    Mỗi sản phẩm đều được chọn lọc khắt khe nhằm mang lại trải nghiệm sống đẳng cấp nhất.
                </p>
            </div>

            <div class="float-slow-4 bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-candy-blue/40 rounded-3xl p-6 shadow-xl dark:shadow-[0_10px_35px_rgba(178,213,229,0.15)] hover:shadow-2xl transition-shadow duration-300 backdrop-blur-xl">
                <div class="w-12 h-12 rounded-2xl bg-white/95 dark:bg-candy-blue/15 text-[#0284C7] dark:text-candy-blue flex items-center justify-center font-bold text-xl mb-4 border border-white dark:border-candy-blue/30 shadow-md">
                    🚀
                </div>
                <h3 class="text-base font-black text-slate-900 dark:text-candy-blue uppercase tracking-wider mb-2">Giao Hàng 2H</h3>
                <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed font-semibold">
                    Hệ thống vận chuyển hỏa tốc nội thành, đóng gói chống sốc an toàn tuyệt đối.
                </p>
            </div>
        </div>

        <!-- Section 1: Giới Thiệu & Tầm Nhìn Chiến Lược -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-stretch">
            <div class="float-slow-1 lg:col-span-7 bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-candy-blue/40 rounded-3xl p-8 sm:p-10 shadow-xl hover:shadow-2xl transition-shadow duration-300 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <span class="px-3.5 py-1 bg-white/80 dark:bg-orange-500/10 text-orange-600 dark:text-orange-400 rounded-full text-xs font-extrabold uppercase tracking-wider inline-block border border-white/80 shadow-sm">
                        HÀNH TRÌNH PHÁT TRIỂN
                    </span>
                    <h2 class="text-3xl font-black text-slate-900 dark:text-candy-blue uppercase tracking-tight">
                        Giới Thiệu Cửa Hàng
                    </h2>
                    <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed font-semibold">
                        {{ $aboutData['intro'] ?? 'GiaDụngPro tự hào là nhà bán lẻ các thiết bị nhà bếp, nồi cơm, máy xay chính hãng cao cấp hàng đầu Việt Nam.' }}
                    </p>
                    <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed font-semibold">
                        {{ $aboutData['vision'] ?? 'Trở thành điểm đến tin cậy nhất cho các thiết bị thông minh tiện ích nâng tầm cuộc sống.' }}
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-700/15 dark:border-slate-800">
                    <div>
                        <span class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider block">Năm Thành Lập</span>
                        <span class="text-2xl font-black text-slate-900 dark:text-candy-blue">2018</span>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider block">Khách Hàng Phục Vụ</span>
                        <span class="text-2xl font-black text-slate-900 dark:text-candy-blue">100.000+</span>
                    </div>
                </div>
            </div>

            <!-- Tầm Nhìn Quote Box VIP (Tự động thích ứng màu chữ & nền hoàn hảo ở cả Chế độ Sáng và Tối) -->
            <div class="float-slow-3 lg:col-span-5 bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-candy-blue/40 rounded-3xl p-8 sm:p-10 shadow-xl hover:shadow-2xl transition-shadow duration-300 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-48 h-48 bg-white/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="space-y-4 relative z-10">
                    <span class="px-3.5 py-1 bg-white/80 dark:bg-candy-blue/15 text-[#0284C7] dark:text-candy-blue border border-white/90 rounded-full text-xs font-extrabold uppercase tracking-widest inline-block shadow-sm">
                        ✦ TRIẾT LÝ VẬN HÀNH ✦
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-candy-blue leading-tight">
                        Vạn Sự Tiện Nghi — Nâng Tầm Cuộc Sống
                    </h3>
                    <p class="text-slate-700 dark:text-slate-300 text-sm italic leading-relaxed pt-2 font-medium">
                        "Chúng tôi cam kết chỉ phân phối sản phẩm chính hãng 100%, bảo hành lâu dài và chăm sóc khách hàng trọn đời. Mỗi sản phẩm được bán ra là một lời hứa về chất lượng và sự tận tâm."
                    </p>
                </div>
                <div class="pt-8 relative z-10 flex items-center gap-3 border-t border-slate-700/15 dark:border-slate-800 mt-6">
                    <div class="w-10 h-10 rounded-full bg-white text-[#0284C7] dark:bg-candy-blue/15 dark:text-candy-blue flex items-center justify-center font-bold text-sm border border-white shadow-sm">
                        GD
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-900 dark:text-white uppercase block">Ban Giám Đốc GiaDụngPro</span>
                        <span class="text-[11px] text-slate-600 dark:text-slate-400 block font-medium">Cam kết chất lượng trọn đời</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Lịch Sử Thành Lập & Timeline Cột Mốc -->
        <div class="float-slow-2 bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-candy-blue/40 rounded-3xl p-8 sm:p-12 shadow-xl hover:shadow-2xl transition-shadow duration-300 space-y-8">
            <div class="max-w-2xl space-y-3">
                <span class="px-3.5 py-1 bg-white/80 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 rounded-full text-xs font-extrabold uppercase tracking-wider inline-block border border-white/80 shadow-sm">
                    CỘT MỐC ĐÁNG NHỚ
                </span>
                <h2 class="text-3xl font-black text-slate-900 dark:text-candy-blue uppercase tracking-tight">
                    Lịch Sử Thành Lập & Định Hướng Phát Triển
                </h2>
                <p class="text-slate-700 dark:text-slate-300 text-sm font-semibold leading-relaxed">
                    {{ $aboutData['history'] ?? 'Được thành lập từ năm 2018, chúng tôi đã phục vụ hơn 100,000 gia đình Việt với hơn 500 mẫu mã thiết bị gia dụng hiện đại.' }}
                </p>
            </div>

            <!-- Timeline Grid 4 Cột mốc -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 pt-4">
                <div class="p-5 rounded-2xl bg-white/85 dark:bg-slate-800/60 border border-white/90 dark:border-slate-700/60 space-y-2 shadow-sm">
                    <span class="text-xs font-black text-orange-600 block">2018 — KHỞI ĐẦU</span>
                    <h4 class="font-extrabold text-sm text-slate-900 dark:text-white">Khai Trương Showroom Đầu Tiên</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400">Thành lập cửa hàng chính hãng đầu tiên tại Cầu Giấy, Hà Nội.</p>
                </div>

                <div class="p-5 rounded-2xl bg-white/85 dark:bg-slate-800/60 border border-white/90 dark:border-slate-700/60 space-y-2 shadow-sm">
                    <span class="text-xs font-black text-cyan-700 block">2021 — MỞ RỘNG</span>
                    <h4 class="font-extrabold text-sm text-slate-900 dark:text-white">Cột Mốc 50.000 Khách Hàng</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400">Mở rộng chi nhánh TP.HCM và triển khai hệ thống tư vấn mua sắm online.</p>
                </div>

                <div class="p-5 rounded-2xl bg-white/85 dark:bg-slate-800/60 border border-white/90 dark:border-slate-700/60 space-y-2 shadow-sm">
                    <span class="text-xs font-black text-emerald-600 block">2024 — VINH DANH</span>
                    <h4 class="font-extrabold text-sm text-slate-900 dark:text-white">Top 10 Thương Hiệu Uy Tín</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400">Nhận giải thưởng Cúp Thương Hiệu Việt Nam Tin Dùng 2024.</p>
                </div>

                <div class="p-5 rounded-2xl bg-white/85 dark:bg-slate-800/60 border border-white/90 dark:border-slate-700/60 space-y-2 shadow-sm">
                    <span class="text-xs font-black text-sky-700 block">2026 — BỨC PHÁ</span>
                    <h4 class="font-extrabold text-sm text-slate-900 dark:text-white">Hệ Sinh Thái Đồ Gia Dụng Số 1</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400">Tích hợp vòng quay may mắn, hệ thống tích điểm và bảo hành điện tử 4.0.</p>
                </div>
            </div>
        </div>

        <!-- Section 3: Địa Chỉ Showroom & Thành Tựu Giải Thưởng -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Địa chỉ cửa hàng -->
            <div class="float-slow-4 bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-candy-blue/40 rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-shadow duration-300 space-y-6">
                <div class="flex items-center gap-3">
                    <div class="p-3 rounded-2xl bg-white/90 dark:bg-orange-500/10 text-orange-600 dark:text-orange-500 shadow-sm border border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-black text-xl text-slate-900 dark:text-candy-blue uppercase tracking-tight">Hệ Thống Showroom</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 font-medium">Đón tiếp quý khách tất cả các ngày trong tuần (8:00 - 21:30)</p>
                    </div>
                </div>

                <ul class="space-y-4">
                    @foreach($aboutData['addresses'] as $address)
                        <li class="flex items-start gap-3 p-4 rounded-2xl bg-white/85 dark:bg-slate-800/60 border border-white/90 dark:border-slate-700/60 shadow-sm">
                            <span class="text-xl shrink-0 mt-0.5">📍</span>
                            <div>
                                <span class="font-bold text-sm text-slate-900 dark:text-white block">{{ $address }}</span>
                                <span class="text-xs text-slate-600 dark:text-slate-400 mt-1 block">Hotline tư vấn: 1900 6868 (Miễn phí cuộc gọi)</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Thành tựu giải thưởng -->
            <div class="float-slow-2 bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-candy-blue/40 rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-shadow duration-300 space-y-6">
                <div class="flex items-center gap-3">
                    <div class="p-3 rounded-2xl bg-white/90 dark:bg-amber-500/10 text-amber-600 dark:text-amber-500 shadow-sm border border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-black text-xl text-slate-900 dark:text-candy-blue uppercase tracking-tight">Thành Tựu & Giải Thưởng</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 font-medium">Chứng nhận chất lượng uy tín qua các năm</p>
                    </div>
                </div>

                <ul class="space-y-4">
                    @foreach($aboutData['achievements'] as $ach)
                        <li class="flex items-start gap-3 p-4 rounded-2xl bg-white/85 dark:bg-slate-800/60 border border-white/90 dark:border-slate-700/60 shadow-sm">
                            <span class="text-xl shrink-0 mt-0.5">🏆</span>
                            <div>
                                <span class="font-bold text-sm text-slate-900 dark:text-white block">{{ $ach }}</span>
                                <span class="text-xs text-slate-600 dark:text-slate-400 mt-1 block">Được bình chọn bởi Hiệp hội Tiêu dùng & Ban ngành Việt Nam</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Section 4: Đối Tác Thương Hiệu Đồng Hành -->
        <div class="float-slow-1 bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-candy-blue/40 rounded-3xl p-8 sm:p-12 shadow-xl hover:shadow-2xl transition-shadow duration-300 space-y-8">
            <div class="text-center max-w-xl mx-auto space-y-2">
                <span class="px-3.5 py-1.5 bg-white/80 dark:bg-candy-blue/15 text-[#0284C7] dark:text-candy-blue border border-white/90 rounded-full text-xs font-extrabold uppercase tracking-widest inline-block shadow-sm">
                    ✦ ĐỐI TÁC CHIẾN LƯỢC ✦
                </span>
                <h2 class="text-3xl font-black text-slate-900 dark:text-candy-blue uppercase tracking-tight">
                    Thương Hiệu Đồng Hành
                </h2>
                <p class="text-slate-700 dark:text-slate-400 text-xs sm:text-sm font-semibold">Hợp tác trực tiếp với các tập đoàn gia dụng hàng đầu thế giới</p>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-6">
                @forelse($partners as $partner)
                    <div class="group bg-white/85 dark:bg-slate-800/60 border border-white/90 dark:border-slate-700/60 p-6 rounded-2xl text-center hover:bg-white hover:border-[#0284c7] hover:scale-[1.03] transition-all duration-300 flex flex-col justify-center items-center shadow-sm">
                        <div class="w-14 h-14 rounded-2xl bg-white dark:bg-white border border-slate-100 dark:border-slate-200 flex items-center justify-center overflow-hidden mb-3 shadow-sm group-hover:scale-110 transition-transform duration-300 p-2">
                            @if($partner->logo)
                                <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="w-full h-full object-contain">
                            @else
                                <span class="text-[#0284C7] dark:text-candy-blue font-black text-lg">{{ substr($partner->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <span class="font-extrabold text-slate-900 dark:text-white text-sm block">{{ $partner->name }}</span>
                        <span class="text-[10px] text-slate-600 dark:text-slate-400 font-semibold mt-1 block uppercase tracking-wider">
                            {{ $partner->type === 'current' ? 'Hợp tác chiến lược' : 'Đối tác phân phối' }}
                        </span>
                    </div>
                @empty
                    <!-- Standard Baseline Top Brands fallback -->
                    @php
                        $defaultBrands = [
                            ['name' => 'Philips', 'type' => 'Hà Lan'],
                            ['name' => 'Tefal', 'type' => 'Pháp'],
                            ['name' => 'Panasonic', 'type' => 'Nhật Bản'],
                            ['name' => 'Sunhouse', 'type' => 'Việt Nam'],
                            ['name' => 'Toshiba', 'type' => 'Nhật Bản'],
                        ];
                    @endphp
                    @foreach($defaultBrands as $b)
                        <div class="group bg-white/85 dark:bg-slate-800/60 border border-white/90 dark:border-slate-700/60 p-6 rounded-2xl text-center hover:bg-white hover:border-[#0284c7] hover:scale-[1.03] transition-all duration-300 flex flex-col justify-center items-center shadow-sm">
                            <div class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-700 flex items-center justify-center overflow-hidden mb-3 shadow-sm group-hover:scale-110 transition-transform duration-300">
                                <span class="text-[#0284C7] dark:text-candy-blue font-black text-xl">{{ substr($b['name'], 0, 1) }}</span>
                            </div>
                            <span class="font-extrabold text-slate-900 dark:text-white text-sm block">{{ $b['name'] }}</span>
                            <span class="text-[10px] text-slate-600 dark:text-slate-400 font-semibold mt-1 block uppercase tracking-wider">Thương hiệu {{ $b['type'] }}</span>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>

    </div>
@endsection

