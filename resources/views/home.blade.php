@extends('layouts.client')

@section('title', 'GiaDụngPro - Trang Chủ Thiết Bị Gia Dụng')

@section('content')
    <!-- Style đảm bảo nền trang trong suốt để video dải sáng xanh hiển thị liền mạch phía sau -->
    <style>
        body, main {
            background-color: transparent !important;
        }

        /* Khoảng cách thoáng đãng để Header sticky không che mất tiêu đề section khi cuộn */
        #stats-section, 
        section {
            scroll-margin-top: 5rem;
        }
    </style>

    <!-- =================================================================== -->
    <!-- BACKGROUND VIDEO CHUYỂN ĐỘNG THEO CUỘN CHUỘT (SCROLL-DRIVEN AMBIENT)-->
    <!-- File: Blue_light_trails_flowing_downward_20260929185609.mp4        -->
    <!-- =================================================================== -->
    <div id="homepage-scroll-video-wrap" class="fixed inset-0 w-full h-full pointer-events-none overflow-hidden select-none z-0 transition-opacity duration-700 ease-out" style="opacity: 0;">
        <video id="homepage-scroll-video"
               src="{{ asset('videos/blue-light-trails.mp4') }}"
               muted
               loop
               playsinline
               webkit-playsinline
               preload="auto"
               class="w-full h-full object-cover object-center will-change-transform"
               style="filter: contrast(1.25) saturate(2.0) brightness(0.98);">
        </video>
    </div>

    <!-- WRAPPER NỘI DUNG TRANG CHỦ (relative z-10 để luôn nổi trên video background) -->
    <div class="relative z-10">

    <!-- =================================================================== -->
    <!-- HERO BANNER [V2 MỚI]: PARALLAX 3D + ĐẨY TÁCH KHÔNG GIAN + BỎ GIÁ    -->
    <!-- =================================================================== -->
    <div id="hero-parallax-stage" class="relative w-full h-[580px] sm:h-[620px] lg:h-[640px] rounded-none overflow-hidden select-none" onmousemove="handleParallax(event)">
        
        <!-- 1. Bức ảnh nền bếp chuyển động Parallax theo chuột (nguyên bản, không có lớp phủ màu) -->
        <div id="p2-bg" class="absolute inset-0 w-full h-full transform scale-105 transition-transform duration-200 ease-out">
            <img src="{{ asset('images/kitchen-banner.png') }}" alt="Không gian bếp hiện đại" class="w-full h-full object-cover object-[center_40%] block select-none pointer-events-none">
        </div>

        <!-- 2. KHỐI NỘI DUNG LIỀN MẠCH: LƯỚI 12 CỘT CÂN ĐỐI, LẤP ĐẦY KHOẢNG GIỮA -->
        <div class="absolute inset-0 flex items-center z-20 pointer-events-none pt-10 sm:pt-12 pb-4">
            <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                
                <!-- Cột trái: 5 cột (Nội dung chữ và nút CTA) -->
                <div id="p2-text" class="lg:col-span-5 space-y-3.5 text-left pointer-events-auto transition-transform duration-300">
                    

                    <h1 id="banner-title" class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl font-extrabold tracking-tight leading-tight">
                        <span class="text-white block drop-shadow-[0_2px_4px_rgba(0,0,0,0.6)]">Nâng Tầm Không Gian</span>
                        <span class="text-[#B2D5E5] block drop-shadow-[0_2px_4px_rgba(0,0,0,0.6)]">Căn Bếp Hiện Đại</span>
                    </h1>
                    
                    <p id="banner-desc" class="text-xs sm:text-sm text-white/90 leading-relaxed font-normal max-w-md drop-shadow-[0_1px_3px_rgba(0,0,0,0.7)]">
                        Khám phá bộ sưu tập đồ gia dụng cao cấp chính hãng. Thiết kế sang trọng, tích hợp công nghệ thông minh hỗ trợ nấu nướng nhanh chóng và tiện lợi.
                    </p>

                    <!-- Nút CTA -->
                    <div id="banner-cta" class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('products.index') }}" class="px-5 py-2.5 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-lg hover:shadow-orange-500/25 transition-all duration-300 hover:-translate-y-0.5 flex items-center gap-2">
                            <span>Khám Phá Ngay</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="{{ route('games.index') }}" class="px-4 py-2.5 bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white/30 text-white text-xs sm:text-sm font-bold drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)] rounded-xl transition-all duration-300 hover:-translate-y-0.5">
                            Điểm Danh Nhận Quà
                        </a>
                    </div>

                </div>

                <!-- Cột phải: 7 cột (HIỆU ỨNG FOCUS: PHÓNG TO THẺ ĐƯỢC CHỌN & ĐẨY 2 THẺ KIA RA NHẸ) -->
                <div class="lg:col-span-7 flex justify-center lg:justify-center pointer-events-none" id="p2-floating-grid">
                    
                    <div class="grid grid-cols-2 gap-4 sm:gap-6 pointer-events-auto w-full max-w-md" id="products-interactive-container">
                        
                        <!-- Vật thể nổi 1: Nồi chiên hấp Tefal -->
                        <a href="{{ route('products.show', 'noi-chien-khong-dau-tefal-ultimate-fw5018') }}" id="item-tefal" class="product-push-card relative cursor-pointer text-center"
                             onmouseenter="hoverProduct('tefal')" onmouseleave="hoverProduct(null)"
                             title="Nồi chiên không dầu kết hợp hấp Tefal FW5018">
                            <div class="animate-float-slow">
                                <!-- Giữ nguyên bóng đổ mặc định, đã xóa phần bóng màu khi hover -->
                                <img src="{{ asset('storage/products/thumbnails/tefal_fw5018.png') }}" alt="Nồi chiên hấp Tefal FW5018" class="w-36 sm:w-44 lg:w-48 h-auto object-contain mx-auto rounded-2xl drop-shadow-[0_15px_25px_rgba(0,0,0,0.8)] transition-all">
                                <!-- Bóng đổ 3D dưới đáy giữ nguyên mặc định -->
                                <div class="w-24 sm:w-28 lg:w-32 h-3 bg-black/50 rounded-full blur-md mx-auto mt-2 transform scale-75 transition-all"></div>
                            </div>
                        </a>

                        <!-- Vật thể nổi 2: Máy xay Philips -->
                        <a href="{{ route('products.show', 'may-xay-sinh-to-philips-hr2221') }}" id="item-philips" class="product-push-card relative cursor-pointer text-center pt-2 sm:pt-4"
                             onmouseenter="hoverProduct('philips')" onmouseleave="hoverProduct(null)"
                             title="Máy xay sinh tố Philips HR2221">
                            <div class="animate-float-delayed">
                                <!-- Giữ nguyên bóng đổ mặc định, đã xóa phần bóng màu khi hover -->
                                <img src="{{ asset('storage/products/thumbnails/philips_hr2221.png') }}" alt="Máy xay sinh tố Philips HR2221" class="w-30 sm:w-36 lg:w-40 h-auto object-contain mx-auto rounded-2xl drop-shadow-[0_15px_25px_rgba(0,0,0,0.8)] transition-all">
                                <!-- Bóng đổ 3D dưới đáy giữ nguyên mặc định -->
                                <div class="w-20 sm:w-24 lg:w-28 h-2.5 bg-black/50 rounded-full blur-md mx-auto mt-2 transform scale-75 transition-all"></div>
                            </div>
                        </a>

                        <!-- Vật thể nổi 3: Nồi lẩu đa năng Sunhouse -->
                        <a href="{{ route('products.show', 'noi-lau-dien-sunhouse-shd4527') }}" id="item-sunhouse" class="product-push-card relative cursor-pointer text-center col-span-2 flex flex-col items-center mt-1 sm:mt-2"
                             onmouseenter="hoverProduct('sunhouse')" onmouseleave="hoverProduct(null)"
                             title="Nồi lẩu đa năng Sunhouse SHD4527">
                            <div class="animate-float-fast">
                                <!-- Giữ nguyên bóng đổ mặc định, đã xóa phần bóng màu khi hover -->
                                <img src="{{ asset('storage/products/thumbnails/sunhouse_shd4527.png') }}" alt="Nồi lẩu đa năng Sunhouse SHD4527" class="w-44 sm:w-52 lg:w-56 h-auto object-contain mx-auto rounded-2xl drop-shadow-[0_15px_25px_rgba(0,0,0,0.8)] transition-all">
                                <!-- Bóng đổ 3D dưới đáy giữ nguyên mặc định -->
                                <div class="w-28 sm:w-36 lg:w-40 h-3 bg-black/50 rounded-full blur-md mx-auto mt-2 transform scale-75 transition-all"></div>
                            </div>
                        </a>

                    </div>

                </div>

            </div>
        </div>

    </div>

    <!-- =================================================================== -->
    <!-- KHỐI THÀNH TỰU (ACHIEVEMENTS / STATS) - NẰM TỰ NHIÊN DƯỚI BANNER      -->
    <!-- =================================================================== -->
    <section id="stats-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 sm:-mt-8 relative z-20 transition-all">
        <!-- Lưới 3 thẻ thành tựu hiện đại -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 reveal-group" id="stats-grid">
            
            <!-- Thẻ Thành Tựu 1: Sản phẩm -->
            <div class="stat-card reveal-item bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-cyan-400/30 rounded-3xl p-5 sm:p-6 shadow-xl dark:shadow-[0_10px_35px_rgba(178,213,229,0.25)] backdrop-blur-xl transition-all duration-300 hover:-translate-y-1.5 flex items-center gap-4.5 group">
                <div class="p-3.5 bg-white/95 dark:bg-cyan-500/20 text-slate-800 dark:text-cyan-300 rounded-2xl shadow-md border border-white dark:border-cyan-400/40 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <svg class="w-7 h-7 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <div class="text-left">
                    <p class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider">Tổng Sản Phẩm</p>
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-0.5">{{ number_format($publicStats['products_count'] ?? 0) }}+</p>
                    <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-0.5">100% Chính hãng nhập khẩu</p>
                </div>
            </div>

            <!-- Thẻ Thành Tựu 2: Đối tác thương hiệu -->
            <div class="stat-card reveal-item bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-cyan-400/30 rounded-3xl p-5 sm:p-6 shadow-xl dark:shadow-[0_10px_35px_rgba(178,213,229,0.25)] backdrop-blur-xl transition-all duration-300 hover:-translate-y-1.5 flex items-center gap-4.5 group">
                <div class="p-3.5 bg-white/95 dark:bg-cyan-500/20 text-slate-800 dark:text-cyan-300 rounded-2xl shadow-md border border-white dark:border-cyan-400/40 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <svg class="w-7 h-7 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div class="text-left">
                    <p class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider">Hãng Hợp Tác</p>
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-0.5">{{ number_format($publicStats['brands_count'] ?? 0) }}+ Hãng Lớn</p>
                    <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-0.5">Philips, Tefal, Sunhouse, v.v.</p>
                </div>
            </div>

            <!-- Thẻ Thành Tựu 3: Sự hài lòng khách hàng -->
            <div class="stat-card reveal-item bg-gradient-to-r from-[#B2D5E5] via-[#cce7f5] to-[#B2D5E5] dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 border-2 border-white/90 dark:border-cyan-400/30 rounded-3xl p-5 sm:p-6 shadow-xl dark:shadow-[0_10px_35px_rgba(178,213,229,0.25)] backdrop-blur-xl transition-all duration-300 hover:-translate-y-1.5 flex items-center gap-4.5 group">
                <div class="p-3.5 bg-white/95 dark:bg-cyan-500/20 text-slate-800 dark:text-cyan-300 rounded-2xl shadow-md border border-white dark:border-cyan-400/40 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <svg class="w-7 h-7 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="text-left">
                    <p class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider">Đơn Hàng Phục Vụ</p>
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-0.5">{{ number_format($publicStats['orders_served'] ?? 0) }}+</p>
                    <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-0.5">Hơn 50,000+ gia đình tin dùng</p>
                </div>
            </div>

        </div>
    </section>

    <!-- Brands Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-xl mx-auto mb-10 reveal-single">
            <span class="px-3.5 py-1.5 bg-orange-500/10 text-orange-500 dark:bg-cyan-500/15 dark:text-cyan-300 border border-orange-500/20 dark:border-cyan-500/30 rounded-full text-[11px] font-bold uppercase tracking-widest inline-block mb-3">
                ✦ THƯƠNG HIỆU HÀNG ĐẦU ✦
            </span>
            <h2 class="text-3xl sm:text-4xl font-black uppercase tracking-tight text-slate-900 dark:bg-gradient-to-r dark:from-white dark:via-cyan-100 dark:to-candy-blue dark:bg-clip-text dark:text-transparent">
                Hãng Sản Phẩm
            </h2>
            <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-2">Lựa chọn các thương hiệu uy tín chất lượng hàng đầu</p>
        </div>

        <div class="reveal-single">
            <x-brand-coverflow-gallery :brands="$brands" />
        </div>
    </section>

    <!-- Search-based Recommendations for Returning / Active Searchers -->
    @if(isset($searchRecommendation) && $searchRecommendation['has_history'] && $searchRecommendation['products']->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="reveal-single bg-gradient-to-r from-orange-500/10 via-amber-500/5 to-transparent dark:from-orange-950/20 dark:via-slate-850 dark:to-slate-900 border border-orange-200/70 dark:border-orange-500/20 rounded-3xl p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-3 py-1 bg-orange-500 text-white rounded-full text-xs font-extrabold uppercase tracking-wider shadow-sm flex items-center gap-1.5">
                            <span>✨</span> Gợi ý riêng cho bạn
                        </span>
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                            Dựa trên tìm kiếm gần đây:
                            @foreach(array_slice($searchRecommendation['keywords'], 0, 3) as $kw)
                                <span class="text-orange-600 dark:text-orange-400 font-bold">"{{ $kw }}"</span>{{ !$loop->last ? ',' : '' }}
                            @endforeach
                        </span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">Có Thể Bạn Đang Tìm Kiếm</h2>
                </div>
                <a href="{{ route('products.index') }}" class="text-xs font-bold text-orange-600 dark:text-orange-400 hover:text-orange-700 dark:hover:text-orange-300 flex items-center gap-1 group">
                    <span>Xem tất cả sản phẩm</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 reveal-group">
                @foreach($searchRecommendation['products'] as $prod)
                    <div class="reveal-item h-full flex flex-col">
                        @include('partials.product-card', ['product' => $prod])
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Đường phân cách sang trọng: thanh ngang ngắn màu xanh đậm bên trái -->
    <x-section-divider />

    <!-- Popular Products Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 transition-all">
        <div class="reveal-single bg-gradient-to-r from-orange-500/10 via-amber-500/5 to-transparent dark:from-orange-950/20 dark:via-slate-850 dark:to-slate-900 border border-orange-200/70 dark:border-orange-500/20 rounded-3xl p-6 sm:p-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <span class="text-orange-600 dark:text-orange-400 font-bold tracking-widest text-xs uppercase bg-orange-100 dark:bg-orange-950/40 px-2.5 py-1 rounded-md">Yêu Thích Nhất</span>
                    <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-2">Sản Phẩm Được Ưa Chuộng Nhất</h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-1">Đánh giá cao dựa trên số bán, lượt xem và bình chọn khách hàng</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 reveal-group">
                @forelse($popularProducts as $product)
                    <div class="reveal-item h-full flex flex-col">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @empty
                    <div class="col-span-full py-8 text-center text-slate-400">Chưa có sản phẩm.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Đường phân cách sang trọng: thanh ngang ngắn màu xanh đậm bên trái -->
    <x-section-divider />

    <!-- Brand Sales Rankings & Ratings distributions -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 grid grid-cols-1 lg:grid-cols-2 gap-12 reveal-group">
        
        <!-- Brand Sales Rankings -->
        <div class="reveal-item bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-md">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Bảng Xếp Hạng Hãng</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Xếp hạng hãng theo sản phẩm bán ra từ đơn hàng hoàn thành</p>
                </div>
                <!-- Time Range Filter Form -->
                <form action="{{ url()->current() }}" method="GET" class="flex gap-1.5">
                    <select name="brand_range" onchange="this.form.submit()" class="bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-xl px-2.5 py-1 text-xs text-slate-700 dark:text-slate-200 focus:outline-none">
                        <option value="all" {{ request('brand_range') == 'all' ? 'selected' : '' }}>Toàn bộ</option>
                        <option value="week" {{ request('brand_range') == 'week' ? 'selected' : '' }}>Tuần qua</option>
                        <option value="month" {{ request('brand_range') == 'month' ? 'selected' : '' }}>Tháng qua</option>
                        <option value="year" {{ request('brand_range') == 'year' ? 'selected' : '' }}>Năm qua</option>
                    </select>
                </form>
            </div>

            <div class="space-y-4">
                @forelse($brandRankings as $index => $brandRank)
                    @php
                        $brandUrl = !empty($brandRank->slug) ? route('products.index', ['brand' => $brandRank->slug]) : null;
                        $brandLogoSrc = $brandRank->logo_url ?? (
                            !empty($brandRank->logo) 
                                ? (str_starts_with($brandRank->logo, 'http://') || str_starts_with($brandRank->logo, 'https://') ? $brandRank->logo : asset('storage/' . $brandRank->logo))
                                : null
                        );
                    @endphp
                    <div class="flex items-center justify-between p-3.5 bg-slate-50 dark:bg-slate-900/40 hover:bg-orange-50/20 dark:hover:bg-slate-700/30 rounded-2xl transition-all group">
                        <div class="flex items-center gap-3">
                            <span class="w-6 text-center font-bold text-sm text-slate-400 {{ $index == 0 ? 'text-amber-500 text-lg' : ($index == 1 ? 'text-slate-500' : ($index == 2 ? 'text-orange-500' : '')) }}">
                                {{ $index + 1 }}
                            </span>
                            @if($brandUrl)
                                <a href="{{ $brandUrl }}" title="Xem sản phẩm {{ $brandRank->name }}" class="w-10 h-10 rounded-xl bg-white dark:bg-white flex items-center justify-center shadow-sm border border-slate-100 dark:border-slate-200 overflow-hidden p-1 flex-shrink-0 group-hover:border-orange-300 transition-all">
                            @else
                                <div class="w-10 h-10 rounded-xl bg-white dark:bg-white flex items-center justify-center shadow-sm border border-slate-100 dark:border-slate-200 overflow-hidden p-1 flex-shrink-0">
                            @endif
                                @if($brandLogoSrc)
                                    <img src="{{ $brandLogoSrc }}" 
                                         alt="{{ $brandRank->name }}" 
                                         class="w-full h-full object-contain"
                                         onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline';">
                                    <span class="text-orange-500 font-extrabold text-sm" style="display: none;">{{ substr($brandRank->name, 0, 1) }}</span>
                                @else
                                    <span class="text-orange-500 font-extrabold text-sm">{{ substr($brandRank->name, 0, 1) }}</span>
                                @endif
                            @if($brandUrl)
                                </a>
                            @else
                                </div>
                            @endif
                            <div class="text-left">
                                @if($brandUrl)
                                    <a href="{{ $brandUrl }}" class="font-bold text-slate-800 dark:text-slate-200 text-sm block group-hover:text-orange-500 transition-colors">
                                        {{ $brandRank->name }}
                                    </a>
                                @else
                                    <span class="font-bold text-slate-800 dark:text-slate-200 text-sm block">{{ $brandRank->name }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold text-orange-500 bg-orange-50 dark:bg-orange-950/40 px-2.5 py-1 rounded-full">{{ number_format($brandRank->sold_count ?? 0) }} đã bán</span>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 text-xs">Chưa có dữ liệu bán hàng cho khoảng thời gian này.</div>
                @endforelse
            </div>
        </div>

        <!-- Global Ratings Statistics -->
        <div class="reveal-item bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-md flex flex-col justify-between">
            <div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Thống Kê Đánh Giá</h3>
                
                <div class="flex items-center gap-6 mb-6">
                    <div class="text-center">
                        <span class="text-5xl font-extrabold text-orange-500">{{ number_format($avgRating ?? 0, 1) }}</span>
                        <div class="flex justify-center text-amber-400 mt-1">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= round($avgRating ?? 0) ? 'fill-current' : 'text-slate-300 dark:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.252.586 1.813l-3.97 2.87a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.971-2.87a1 1 0 00-1.175 0l-3.97 2.87c-.784.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.364-1.118l-3.97-2.87c-.77-.56-.375-1.813.587-1.813h4.906a1 1 0 00.95-.69l1.519-4.674z"></path></svg>
                            @endfor
                        </div>
                        <span class="text-xs text-slate-400 mt-1.5 block">({{ $totalReviews }} lượt đánh giá)</span>
                    </div>

                    <!-- Progress bars -->
                    <div class="flex-grow space-y-2">
                        @foreach($ratingDistribution as $star => $count)
                            @php
                                $percent = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                            @endphp
                            <div class="flex items-center text-xs gap-3">
                                <span class="w-3 text-right font-semibold">{{ $star }}⭐</span>
                                <div class="flex-grow bg-slate-100 dark:bg-slate-700 h-2.5 rounded-full overflow-hidden">
                                    <div class="bg-orange-500 h-full rounded-full transition-all" style="width: {{ $percent }}%"></div>
                                </div>
                                <span class="w-8 text-right text-slate-400">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Featured reviews carousel/list -->
            <div class="border-t border-slate-100 dark:border-slate-700 pt-6">
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-3">Đánh giá nổi bật</span>
                <div class="space-y-4">
                    @forelse($featuredReviews as $review)
                        <div class="p-3 bg-slate-50 dark:bg-slate-900/40 rounded-2xl">
                            <div class="flex justify-between items-center mb-1">
                                <span class="font-bold text-xs">{{ $review->user ? $review->user->name : 'Ẩn danh' }}</span>
                                <span class="text-amber-400 text-[10px]">
                                    @for($i = 1; $i <= 5; $i++)
                                        {{ $i <= $review->rating ? '★' : '☆' }}
                                    @endfor
                                </span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 text-[11px] line-clamp-2 text-left italic">"{{ $review->comment }}"</p>
                            <span class="text-[9px] text-slate-400 text-left block mt-1">Sản phẩm: {{ $review->product ? $review->product->name : '' }}</span>
                        </div>
                    @empty
                        <div class="text-center text-slate-400 text-xs py-4">Chưa có đánh giá nổi bật.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Đường phân cách sang trọng: thanh ngang ngắn màu xanh đậm bên trái -->
    <x-section-divider />

    <!-- Categories Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="reveal-single bg-gradient-to-r from-orange-500/10 via-amber-500/5 to-transparent dark:from-orange-950/20 dark:via-slate-850 dark:to-slate-900 border border-orange-200/70 dark:border-orange-500/20 rounded-3xl p-6 sm:p-8">
            <div class="text-center max-w-xl mx-auto mb-8">
                <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white">Danh Mục Sản Phẩm</h2>
                <p class="text-slate-500 mt-2">Tìm kiếm nhanh chóng thiết bị phù hợp theo từng nhu cầu</p>
            </div>

        @php
            $groupMappings = [
                // Thiết bị nhà bếp
                'noi-com-dien' => 'kitchen',
                'noi-chien-noi-nuong' => 'kitchen',
                'may-ep-trai-cay' => 'kitchen',
                'bep-tu-hong-ngoai' => 'kitchen',
                'may-xay-sinh-to' => 'kitchen',
                'lo-vi-song' => 'kitchen',
                'may-lam-sua-hat' => 'kitchen',
                'noi-chao' => 'kitchen',
                'lo-nuong' => 'kitchen',
                'may-xay-thit' => 'kitchen',
                'may-vat-cam' => 'kitchen',
                'noi-nau-cham' => 'kitchen',
                'noi-ap-suat-hap' => 'kitchen',
                'binh-thuy-dien' => 'kitchen',
                'may-pha-ca-phe' => 'kitchen',
                'may-danh-trung' => 'kitchen',
                'do-dung-nha-bep' => 'kitchen',
                'may-lam-toi-den' => 'kitchen',
                'may-say-trai-cay' => 'kitchen',
                'noi-lau-dien' => 'kitchen',

                // Hệ thống lọc & Nước
                'may-loc-nuoc' => 'water',
                'may-loc-khong-khi' => 'water',
                'may-nuoc-nong' => 'water',
                'may-nong-lanh' => 'water',
                'binh-loc-nuoc' => 'water',
                'binh-ly-giu-nhiet' => 'water',
                'may-bom-nuoc' => 'water',

                // Làm mát & Điện gia dụng
                'quat' => 'cooling',
                'may-lam-mat-quat-dieu-hoa' => 'cooling',
                'am-ca-binh-dun' => 'cooling',
                'bep-ga-duong-am' => 'cooling',
                'may-hut-mui-hut-khoi' => 'cooling',
                'den-nang-luong-mat-troi' => 'cooling',
                'ban-ui' => 'cooling',
                'do-dung-gia-dinh' => 'cooling',
                'thiet-bi-chieu-sang' => 'cooling',
                'o-cam-dien' => 'cooling',
                'can-suc-khoe' => 'cooling',
                'on-ap' => 'cooling',
                'khoa-dien-tu' => 'cooling',
                'dung-cu-gia-dinh' => 'cooling',
                'thiet-bi-suoi-am' => 'cooling',
                'am-sieu-toc' => 'cooling',

                // Dọn dẹp & Chăm sóc sức khỏe
                'may-hut-bui-robot-hut-bui' => 'cleaning',
                'may-rua-chen-say-chen' => 'cleaning',
                'may-do-huyet-ap' => 'cleaning',
                'say-toc' => 'cleaning',
                'may-cao-rau' => 'cleaning',
                'ghe-massage' => 'cleaning',
                'may-xit-rua' => 'cleaning',
                'thiet-bi-ve-sinh' => 'cleaning',
            ];

            $getGroup = function($category) use ($groupMappings) {
                if (isset($groupMappings[$category->slug])) {
                    return $groupMappings[$category->slug];
                }
                $name = mb_strtolower($category->name, 'UTF-8');
                if (str_contains($name, 'lọc') || str_contains($name, 'nước') || str_contains($name, 'bình') || str_contains($name, 'ly')) {
                    return 'water';
                }
                if (str_contains($name, 'nồi') || str_contains($name, 'chảo') || str_contains($name, 'bếp') || str_contains($name, 'nướng') || str_contains($name, 'lò') || str_contains($name, 'xay') || str_contains($name, 'ép') || str_contains($name, 'pha') || str_contains($name, 'đánh trứng') || str_contains($name, 'sữa') || str_contains($name, 'tỏi') || str_contains($name, 'cam') || str_contains($name, 'bếp')) {
                    return 'kitchen';
                }
                if (str_contains($name, 'quạt') || str_contains($name, 'làm mát') || str_contains($name, 'ổ cắm') || str_contains($name, 'đèn') || str_contains($name, 'chiếu sáng') || str_contains($name, 'bàn ủi') || str_contains($name, 'khóa') || str_contains($name, 'ổn áp') || str_contains($name, 'sưởi')) {
                    return 'cooling';
                }
                if (str_contains($name, 'hút bụi') || str_contains($name, 'rửa chén') || str_contains($name, 'vệ sinh') || str_contains($name, 'massage') || str_contains($name, 'sấy tóc') || str_contains($name, 'huyết áp') || str_contains($name, 'cạo râu') || str_contains($name, 'xịt rửa')) {
                    return 'cleaning';
                }
                return 'kitchen';
            };

        @endphp

        <!-- Navigation Tabs -->
        <div class="flex justify-center border-b border-slate-200 dark:border-slate-800 mb-8 overflow-x-auto whitespace-nowrap scrollbar-none gap-2 sm:gap-6 reveal-single">
            <button class="category-tab-btn px-4 py-2 text-sm sm:text-base font-bold text-slate-800 dark:text-slate-200 border-b-2 border-orange-500 pb-3" data-group="kitchen">Thiết Bị Bếp</button>
            <button class="category-tab-btn px-4 py-2 text-sm sm:text-base font-medium text-slate-500 dark:text-slate-400 border-b-2 border-transparent pb-3 hover:text-slate-800 dark:hover:text-slate-200" data-group="water">Lọc Nước & Khí</button>
            <button class="category-tab-btn px-4 py-2 text-sm sm:text-base font-medium text-slate-500 dark:text-slate-400 border-b-2 border-transparent pb-3 hover:text-slate-800 dark:hover:text-slate-200" data-group="cooling">Làm Mát & Gia Dụng</button>
            <button class="category-tab-btn px-4 py-2 text-sm sm:text-base font-medium text-slate-500 dark:text-slate-400 border-b-2 border-transparent pb-3 hover:text-slate-800 dark:hover:text-slate-200" data-group="cleaning">Dọn Dẹp & Sức Khỏe</button>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-6 reveal-group" id="categories-grid">
            @foreach($categories as $index => $category)
                @php
                    $group = $getGroup($category);
                @endphp
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                   class="category-card reveal-item group relative h-36 rounded-3xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl flex flex-col justify-between bg-[#B2D5E5] dark:bg-[#B2D5E5] border border-white/80 dark:border-white/50 shadow-md select-none"
                   data-group="{{ $group }}">
                    
                    <!-- Category Title -->
                    <h3 class="font-black text-slate-900 text-sm sm:text-base leading-tight tracking-tight text-left z-10 max-w-[70%] group-hover:text-black transition-colors">
                        {{ $category->name }}
                    </h3>

                    <!-- Category Icon Badge -->
                    <div class="absolute bottom-3.5 right-3.5 w-14 h-14 rounded-2xl bg-white/85 dark:bg-white/90 shadow-sm border border-white flex items-center justify-center text-slate-800 group-hover:scale-110 group-hover:rotate-3 group-hover:bg-white group-hover:text-[#0284c7] group-hover:shadow-md transition-all duration-300 pointer-events-none">
                        <x-category-icon :slug="$category->slug" :name="$category->name" class="w-7 h-7" />
                    </div>
                </a>
            @endforeach
        </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const tabBtns = document.querySelectorAll('.category-tab-btn');
                const cards = document.querySelectorAll('.category-card');

                function filterCategories(group) {
                    cards.forEach(card => {
                        if (card.getAttribute('data-group') === group) {
                            card.style.display = 'flex';
                            setTimeout(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'scale(1)';
                                card.style.pointerEvents = 'auto';
                            }, 50);
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'scale(0.95)';
                            card.style.pointerEvents = 'none';
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 300);
                        }
                    });
                }

                tabBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        tabBtns.forEach(b => {
                            b.classList.remove('active', 'font-bold', 'text-slate-800', 'dark:text-slate-200', 'border-orange-500');
                            b.classList.add('font-medium', 'text-slate-500', 'dark:text-slate-400', 'border-transparent');
                        });
                        this.classList.add('active', 'font-bold', 'text-slate-800', 'dark:text-slate-200', 'border-orange-500');
                        this.classList.remove('font-medium', 'text-slate-500', 'dark:text-slate-400', 'border-transparent');

                        const selectedGroup = this.getAttribute('data-group');
                        filterCategories(selectedGroup);
                    });
                });

                // Initialize display with active group (kitchen)
                filterCategories('kitchen');
            });
        </script>
        
        <style>
            .category-card {
                transition: opacity 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            }
        </style>
    </section>

    <!-- Đường phân cách sang trọng: thanh ngang ngắn màu xanh đậm bên trái -->
    <x-section-divider />

    <!-- New Products Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="reveal-single bg-gradient-to-r from-orange-500/10 via-amber-500/5 to-transparent dark:from-orange-950/20 dark:via-slate-850 dark:to-slate-900 border border-orange-200/70 dark:border-orange-500/20 rounded-3xl p-6 sm:p-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white">Sản Phẩm Mới Nhất</h2>
                    <p class="text-slate-500 mt-1">Cập nhật xu hướng thiết bị gia dụng mới nhất</p>
                </div>
                <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="text-orange-500 hover:text-orange-600 font-semibold text-sm flex items-center gap-1">
                    Xem tất cả
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 reveal-group">
                @foreach($newProducts as $product)
                    <div class="reveal-item h-full flex flex-col">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Đường phân cách sang trọng: thanh ngang ngắn màu xanh đậm bên trái -->
    <x-section-divider />

    <!-- Sale Products Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 transition-all">
        <div class="reveal-single bg-gradient-to-r from-orange-500/10 via-amber-500/5 to-transparent dark:from-orange-950/20 dark:via-slate-850 dark:to-slate-900 border border-orange-200/70 dark:border-orange-500/20 rounded-3xl p-6 sm:p-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <span class="text-orange-600 dark:text-orange-400 font-bold tracking-widest text-xs uppercase bg-orange-100 dark:bg-orange-950/40 px-2.5 py-1 rounded-md">Khuyến Mãi Khủng</span>
                    <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-2">Sản Phẩm Đang Giảm Giá</h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-1">Nhanh tay sở hữu sản phẩm tốt với mức giá rẻ bất ngờ</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 reveal-group">
                @foreach($saleProducts as $product)
                    <div class="reveal-item h-full flex flex-col">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Đường phân cách sang trọng: thanh ngang ngắn màu xanh đậm bên trái -->
    <x-section-divider />

    <!-- =================================================================== -->
    <!-- PHIẾU TƯ VẤN & LIÊN HỆ (CONTACT US / GET IN TOUCH) - CHUẨN MÀU WEB  -->
    <!-- =================================================================== -->
    <section id="consultation-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative overflow-hidden">
        <div class="reveal-single bg-gradient-to-r from-orange-500/10 via-amber-500/5 to-transparent dark:from-orange-950/20 dark:via-slate-850 dark:to-slate-900 border border-orange-200/70 dark:border-orange-500/20 rounded-3xl p-6 sm:p-10">
            <!-- Header Section: Tone màu xanh thương hiệu & cam GiaDụng -->
            <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-100 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800/60 uppercase tracking-wider mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                    Get In Touch &bull; Hỗ Trợ 24/7
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Liên Hệ & Đăng Ký <span class="text-sky-600 dark:text-sky-400">Tư Vấn</span>
                </h2>
                <div class="w-14 h-1.5 bg-gradient-to-r from-sky-500 via-sky-400 to-orange-500 rounded-full mx-auto my-3.5"></div>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 leading-relaxed font-normal max-w-xl mx-auto">
                    Bạn đang tìm kiếm thiết bị gia dụng phù hợp hay cần tư vấn báo giá? Đội ngũ chuyên viên GiaDụngPro luôn sẵn sàng lắng nghe và hỗ trợ bạn chu đáo.
                </p>
            </div>

            <!-- Two-column Layout: Sử dụng Flexbox chống co rút 100% trên mọi kích thước màn hình -->
            <div class="flex flex-col lg:flex-row gap-8 items-stretch w-full max-w-6xl mx-auto">
                <!-- Cột trái: Thẻ Deep Navy GiaDụng (38% width trên máy tính, 100% trên điện thoại) -->
                <div class="w-full lg:w-[38%] shrink-0 bg-gradient-to-br from-[#0b192c] via-[#0f2744] to-[#071728] text-white rounded-3xl p-7 sm:p-9 shadow-2xl flex flex-col justify-between border border-sky-900/40 relative overflow-hidden">
                    <!-- Ánh sáng hào quang thương hiệu xanh & cam mờ -->
                    <div class="absolute -top-16 -right-16 w-48 h-48 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-16 -left-16 w-44 h-44 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="space-y-6 relative z-10">
                        <div>
                            <span class="text-[11px] font-bold text-sky-400 uppercase tracking-widest block">GiaDụngPro Care</span>
                            <h3 class="text-2xl sm:text-3xl font-black tracking-tight text-white mt-1">Let's Talk</h3>
                            <p class="text-xs text-slate-300/90 mt-2 leading-relaxed">
                                Đội ngũ chuyên viên sẽ phản hồi nhanh chóng trong vòng 2 giờ làm việc.
                            </p>
                        </div>

                        <div class="space-y-4 pt-2">
                            <!-- ADDRESS -->
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-2xl bg-sky-500/15 text-sky-400 flex items-center justify-center shrink-0 mt-0.5 border border-sky-400/25">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-sky-300 block">ĐỊA CHỈ TRỤ SỞ</span>
                                    <p class="text-xs text-slate-200 font-medium leading-relaxed mt-0.5">
                                        Tòa nhà GiaDụngPro, 123 Cầu Giấy, Quan Hoa, Cầu Giấy, Hà Nội
                                    </p>
                                </div>
                            </div>

                            <!-- PHONE -->
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-2xl bg-sky-500/15 text-sky-400 flex items-center justify-center shrink-0 mt-0.5 border border-sky-400/25">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 4V3z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-sky-300 block">HOTLINE TƯ VẤN</span>
                                    <a href="tel:19008868" class="text-xs text-white font-bold hover:text-sky-300 transition-colors block mt-0.5">
                                        1900 8868 &bull; 0988 123 456
                                    </a>
                                </div>
                            </div>

                            <!-- EMAIL -->
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-2xl bg-sky-500/15 text-sky-400 flex items-center justify-center shrink-0 mt-0.5 border border-sky-400/25">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-sky-300 block">EMAIL HỖ TRỢ</span>
                                    <a href="mailto:hotro@giadungpro.vn" class="text-xs text-slate-200 font-medium hover:text-sky-300 transition-colors block mt-0.5">
                                        hotro@giadungpro.vn
                                    </a>
                                </div>
                            </div>

                            <!-- WORKING HOURS -->
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-2xl bg-sky-500/15 text-sky-400 flex items-center justify-center shrink-0 mt-0.5 border border-sky-400/25">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-sky-300 block">GIỜ LÀM VIỆC</span>
                                    <p class="text-xs text-slate-200 font-medium leading-relaxed mt-0.5">
                                        Thứ 2 - Chủ Nhật: 08:30 - 21:30
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Icons -->
                    <div class="pt-6 border-t border-slate-700/80 flex items-center gap-2.5 relative z-10 mt-6">
                        <span class="w-8 h-8 rounded-xl bg-white/10 hover:bg-sky-500 text-slate-300 hover:text-white flex items-center justify-center transition-all text-xs cursor-pointer font-bold" title="Facebook">f</span>
                        <span class="w-8 h-8 rounded-xl bg-white/10 hover:bg-sky-500 text-slate-300 hover:text-white flex items-center justify-center transition-all text-xs cursor-pointer" title="Instagram">📸</span>
                        <span class="w-8 h-8 rounded-xl bg-white/10 hover:bg-sky-500 text-slate-300 hover:text-white flex items-center justify-center transition-all text-xs cursor-pointer" title="Twitter / X">𝕏</span>
                        <span class="w-8 h-8 rounded-xl bg-white/10 hover:bg-sky-500 text-slate-300 hover:text-white flex items-center justify-center transition-all text-xs cursor-pointer" title="YouTube">▶</span>
                    </div>
                </div>

                <!-- Cột phải: Thẻ trắng Form đăng ký tư vấn (62% width trên máy tính, 100% trên điện thoại) -->
                <div class="w-full lg:w-[62%] grow bg-white dark:bg-slate-800 rounded-3xl p-7 sm:p-9 shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-200/90 dark:border-slate-700/80 flex flex-col justify-center">
                    <!-- Flash message fallback -->
                    @if(session('consultation_success'))
                        <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 text-emerald-800 dark:text-emerald-300 text-xs font-semibold mb-6 flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">✓</span>
                            <span>{{ session('consultation_success') }}</span>
                        </div>
                    @endif

                    <!-- AJAX Toast Alert -->
                    <div id="consultation-ajax-alert" class="hidden p-4 rounded-2xl mb-6 text-xs font-semibold flex items-center gap-3"></div>

                    <form id="consultation-form" action="{{ route('consultation.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Your Name -->
                            <div>
                                <label for="c_name" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
                                    Họ và tên của bạn <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" id="c_name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required placeholder="VD: Nguyễn Văn A"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-500/25 focus:border-sky-500 focus:bg-white transition-all">
                            </div>

                            <!-- Email Address -->
                            <div>
                                <label for="c_email" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
                                    Địa chỉ Email <span class="text-rose-500">*</span>
                                </label>
                                <input type="email" id="c_email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required placeholder="email@example.com"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-500/25 focus:border-sky-500 focus:bg-white transition-all">
                            </div>

                            <!-- Phone Number -->
                            <div>
                                <label for="c_phone" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
                                    Số điện thoại <span class="text-rose-500">*</span>
                                </label>
                                <input type="tel" id="c_phone" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required placeholder="0988 123 456"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-500/25 focus:border-sky-500 focus:bg-white transition-all">
                            </div>

                            <!-- Subject -->
                            <div>
                                <label for="c_subject" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
                                    Nhu cầu cần tư vấn <span class="text-rose-500">*</span>
                                </label>
                                <select id="c_subject" name="subject" required
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-500/25 focus:border-sky-500 focus:bg-white transition-all cursor-pointer">
                                    <option value="Tư vấn chọn mua thiết bị gia dụng">Tư vấn chọn mua thiết bị gia dụng</option>
                                    <option value="Báo giá số lượng lớn / Đại lý">Báo giá số lượng lớn & Đại lý</option>
                                    <option value="Hỗ trợ kỹ thuật & hướng dẫn sử dụng">Hỗ trợ kỹ thuật & Hướng dẫn sử dụng</option>
                                    <option value="Chính sách bảo hành & bảo trì">Chính sách bảo hành & Đổi trả</option>
                                    <option value="Ý kiến phản hồi & Góp ý">Ý kiến phản hồi & Góp ý</option>
                                </select>
                            </div>
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="c_message" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
                                Nội dung chi tiết <span class="text-rose-500">*</span>
                            </label>
                            <textarea id="c_message" name="message" rows="4" required placeholder="Nhập nội dung bạn cần hỗ trợ... (Ví dụ: Tôi muốn tư vấn thiết bị nhà bếp thông minh phù hợp cho gia đình 4 người...)"
                                class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-500/25 focus:border-sky-500 focus:bg-white transition-all resize-y"></textarea>
                        </div>

                        <!-- Send Message Button: Màu xanh chủ đạo thương hiệu GiaDụng kết hợp bo tròn viên thuốc -->
                        <div class="pt-2">
                            <button type="submit" id="consultation-submit-btn" class="px-8 py-3.5 bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-700 hover:to-blue-700 text-white font-bold text-xs sm:text-sm rounded-full shadow-lg shadow-sky-600/30 hover:shadow-sky-600/45 transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2.5">
                                <svg class="w-4 h-4 transform rotate-45 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                <span>Gửi Yêu Cầu Tư Vấn</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    </div> <!-- end relative z-10 homepage content wrapper -->

    <script>
        // Xử lý gửi phiếu tư vấn qua AJAX mượt mà
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('consultation-form');
            const alertBox = document.getElementById('consultation-ajax-alert');
            const submitBtn = document.getElementById('consultation-submit-btn');

            if (form && alertBox && submitBtn) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const originalBtnHtml = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Đang gửi...</span>
                    `;

                    const formData = new FormData(form);

                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json().then(data => ({ status: response.status, body: data })))
                    .then(result => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnHtml;

                        if (result.status === 200 && result.body.success) {
                            alertBox.className = "p-4 rounded-2xl mb-6 text-xs font-semibold flex items-center gap-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 text-emerald-800 dark:text-emerald-300";
                            alertBox.innerHTML = `
                                <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">✓</span>
                                <span>${result.body.message}</span>
                            `;
                            alertBox.classList.remove('hidden');

                            // Giữ lại tên/email/phone nếu là user, reset message
                            document.getElementById('c_message').value = '';
                        } else {
                            const errMessage = result.body.message || 'Có lỗi xảy ra, vui lòng thử lại sau.';
                            alertBox.className = "p-4 rounded-2xl mb-6 text-xs font-semibold flex items-center gap-3 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 text-rose-800 dark:text-rose-300";
                            alertBox.innerHTML = `
                                <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center font-bold">✕</span>
                                <span>${errMessage}</span>
                            `;
                            alertBox.classList.remove('hidden');
                        }
                    })
                    .catch(err => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnHtml;
                        alertBox.className = "p-4 rounded-2xl mb-6 text-xs font-semibold flex items-center gap-3 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 text-rose-800 dark:text-rose-300";
                        alertBox.innerHTML = `
                            <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center font-bold">✕</span>
                            <span>Không thể kết nối đến máy chủ. Vui lòng thử lại.</span>
                        `;
                        alertBox.classList.remove('hidden');
                    });
                });
            }
        });
    </script>

    <!-- Hero Parallax 3D & Focus Push Interaction Script -->
    <script>
        // 1. Quản lý tương tác đẩy 2 thẻ còn lại khi lia chuột vào 1 thẻ
        function hoverProduct(activeId) {
            const tefal = document.getElementById('item-tefal');
            const philips = document.getElementById('item-philips');
            const sunhouse = document.getElementById('item-sunhouse');
            if (!tefal || !philips || !sunhouse) return;

            if (activeId === 'tefal') {
                // Tefal được chọn: Phóng to nhẹ và đưa lên trên cùng
                tefal.style.transform = 'scale(1.18) translate(-6px, -4px)';
                tefal.style.zIndex = '35';
                tefal.style.opacity = '1';
                
                // Philips và Sunhouse bị đẩy nhẹ ra xa và làm dịu nhẹ
                philips.style.transform = 'scale(0.92) translate(18px, -2px)';
                philips.style.zIndex = '10';
                philips.style.opacity = '0.75';
                
                sunhouse.style.transform = 'scale(0.92) translate(0px, 18px)';
                sunhouse.style.zIndex = '10';
                sunhouse.style.opacity = '0.75';
            } else if (activeId === 'philips') {
                // Philips được chọn: Phóng to nhẹ và đưa lên trên cùng
                philips.style.transform = 'scale(1.18) translate(6px, -4px)';
                philips.style.zIndex = '35';
                philips.style.opacity = '1';
                
                // Tefal và Sunhouse bị đẩy nhẹ ra xa
                tefal.style.transform = 'scale(0.92) translate(-18px, -2px)';
                tefal.style.zIndex = '10';
                tefal.style.opacity = '0.75';
                
                sunhouse.style.transform = 'scale(0.92) translate(0px, 18px)';
                sunhouse.style.zIndex = '10';
                sunhouse.style.opacity = '0.75';
            } else if (activeId === 'sunhouse') {
                // Sunhouse được chọn: Phóng to nhẹ và đưa lên trên cùng
                sunhouse.style.transform = 'scale(1.16) translate(0px, 6px)';
                sunhouse.style.zIndex = '35';
                sunhouse.style.opacity = '1';
                
                // Tefal và Philips bị đẩy nhẹ lên trên và sang hai bên
                tefal.style.transform = 'scale(0.92) translate(-14px, -16px)';
                tefal.style.zIndex = '10';
                tefal.style.opacity = '0.75';
                
                philips.style.transform = 'scale(0.92) translate(14px, -16px)';
                philips.style.zIndex = '10';
                philips.style.opacity = '0.75';
            } else {
                // Rê chuột ra ngoài: Phục hồi lại vị trí và tỷ lệ mặc định êm ái
                tefal.style.transform = 'scale(1) translate(0px, 0px)';
                tefal.style.zIndex = '20';
                tefal.style.opacity = '1';
                
                philips.style.transform = 'scale(1) translate(0px, 0px)';
                philips.style.zIndex = '20';
                philips.style.opacity = '1';
                
                sunhouse.style.transform = 'scale(1) translate(0px, 0px)';
                sunhouse.style.zIndex = '20';
                sunhouse.style.opacity = '1';
            }
        }

        // 2. Parallax 3D tracking cho nền và cụm sản phẩm
        function handleParallax(e) {
            const container = document.getElementById('hero-parallax-stage');
            if (!container) return;
            const rect = container.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;

            const bg = document.getElementById('p2-bg');
            const text = document.getElementById('p2-text');
            const grid = document.getElementById('p2-floating-grid');

            if (bg) bg.style.transform = `scale(1.05) translate(${-x * 16}px, ${-y * 12}px)`;
            if (text) text.style.transform = `translate(${x * 12}px, ${y * 8}px)`;
            if (grid) grid.style.transform = `translate(${x * 18}px, ${y * 12}px)`;
        }
    </script>

    <!-- =================================================================== -->
    <!-- CHUYÊN GIA UX/UI: HIỆU ỨNG CUỘN TRANG TRANG TRỌNG & MƯỢT MÀ         -->
    <!-- (LUXURY SCROLL REVEAL & STAGGERED CASCADING EFFECT)                 -->
    <!-- =================================================================== -->
    <style>
        /* 1. Trạng thái ban đầu: Ẩn nhẹ, hạ thấp và thu nhỏ vi mô */
        .reveal-item,
        .reveal-single {
            opacity: 0;
            transform: translateY(28px) scale(0.985);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
            backface-visibility: hidden;
            -webkit-font-smoothing: subpixel-antialiased;
        }

        /* 2. Trạng thái xuất hiện: Nâng tầm vị trí và độ mờ 100% cực êm */
        .reveal-item.is-revealed,
        .reveal-single.is-revealed {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* 3. Hiệu ứng Footer: Nội dung footer xuất hiện trước */
        #footer-main-content {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        #footer-main-content.is-revealed {
            opacity: 1;
            transform: translateY(0);
        }

        /* 4. Thanh cam kết nổi: Xuất hiện mượt mà từ TRÁI SANG PHẢI */
        #footer-commitment-bar {
            opacity: 0;
            transform: translateX(-80px) scale(0.98);
            transition: opacity 0.95s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.95s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        #footer-commitment-bar.is-revealed {
            opacity: 1;
            transform: translateX(0) scale(1);
        }

        /* 4 mục con bên trong thanh cam kết lướt so le từ trái sang phải */
        .commitment-item {
            opacity: 0;
            transform: translateX(-24px);
            transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .commitment-item.is-revealed {
            opacity: 1;
            transform: translateX(0);
        }

        /* 5. Tôn trọng chế độ accessibility (giảm chuyển động của hệ điều hành) */
        @media (prefers-reduced-motion: reduce) {
            .reveal-item,
            .reveal-single,
            #footer-main-content,
            #footer-commitment-bar,
            .commitment-item {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const revealGroups = document.querySelectorAll('.reveal-group');
            const singleReveals = document.querySelectorAll('.reveal-single');

            // Fallback nếu trình duyệt cũ không hỗ trợ IntersectionObserver
            if (!('IntersectionObserver' in window)) {
                document.querySelectorAll('.reveal-item, .reveal-single').forEach(el => {
                    el.classList.add('is-revealed');
                });
                const fMain = document.getElementById('footer-main-content');
                const cBar = document.getElementById('footer-commitment-bar');
                if (fMain) fMain.classList.add('is-revealed');
                if (cBar) cBar.classList.add('is-revealed');
                return;
            }

            // Kích hoạt khi phần tử chớm vào tầm nhìn (không cần tải lại trang, cuộn qua lại đều chạy)
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -40px 0px',
                threshold: 0.08
            };

            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    const target = entry.target;

                    if (entry.isIntersecting) {
                        // KHI CUỘN VÀO TẦM MẮT: Xuất hiện mượt mà
                        if (target.classList.contains('reveal-group')) {
                            const items = target.querySelectorAll('.reveal-item');
                            items.forEach((item, index) => {
                                const delay = (index % 4) * 85; // Hiệu ứng trễ so le sang trọng
                                setTimeout(() => {
                                    item.classList.add('is-revealed');
                                }, delay);
                            });
                        } else if (target.classList.contains('reveal-single')) {
                            target.classList.add('is-revealed');
                        }
                    } else {
                        // KHI CUỘN RA NGOÀI TẦM MẮT: Reset lại trạng thái để lần cuộn tới tiếp theo lại lướt lên tiếp!
                        if (target.classList.contains('reveal-group')) {
                            const items = target.querySelectorAll('.reveal-item');
                            items.forEach(item => {
                                item.classList.remove('is-revealed');
                            });
                        } else if (target.classList.contains('reveal-single')) {
                            target.classList.remove('is-revealed');
                        }
                    }
                });
            }, observerOptions);

            revealGroups.forEach(group => revealObserver.observe(group));
            singleReveals.forEach(single => revealObserver.observe(single));

            // ===================================================================
            // KỊCH BẢN FOOTER LẶP LẠI KHI CUỘN CHUỘT:
            // 1. NỘI DUNG FOOTER HIỆN TRƯỚC
            // 2. THANH CAM KẾT VIP LƯỚT TỪ TRÁI SANG PHẢI
            // ===================================================================
            const footerEl = document.querySelector('footer');
            const footerMain = document.getElementById('footer-main-content');
            const commitmentBar = document.getElementById('footer-commitment-bar');

            if (footerEl && commitmentBar && footerMain) {
                const commitmentItems = commitmentBar.querySelectorAll('.grid > div');
                commitmentItems.forEach(item => item.classList.add('commitment-item'));

                let footerTimer1 = null;
                let footerTimer2 = [];

                const footerObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            // Cuộn tới Footer: Nội dung chính hiện trước
                            footerMain.classList.add('is-revealed');

                            // Sau 280ms: Thanh cam kết lướt từ trái sang phải
                            footerTimer1 = setTimeout(() => {
                                commitmentBar.classList.add('is-revealed');

                                // 4 mục cam kết nối tiếp nhau xuất hiện từ trái sang phải
                                commitmentItems.forEach((cItem, cIdx) => {
                                    const t = setTimeout(() => {
                                        cItem.classList.add('is-revealed');
                                    }, 100 + cIdx * 90);
                                    footerTimer2.push(t);
                                });
                            }, 280);
                        } else {
                            // Cuộn ngược lên rời khỏi Footer: Reset lại để lần sau cuộn xuống lại bay tiếp
                            clearTimeout(footerTimer1);
                            footerTimer2.forEach(t => clearTimeout(t));
                            footerTimer2 = [];

                            footerMain.classList.remove('is-revealed');
                            commitmentBar.classList.remove('is-revealed');
                            commitmentItems.forEach(cItem => cItem.classList.remove('is-revealed'));
                        }
                    });
                }, {
                    root: null,
                    rootMargin: '0px 0px -40px 0px',
                    threshold: 0.05
                });

                footerObserver.observe(footerEl);
            }
        });
    </script>

    <!-- =================================================================== -->
    <!-- CHUYÊN GIA HIỆU ỨNG: VIDEO NỀN PHÁT LẶP TỰ ĐỘNG KHI CUỘN QUA BANNER -->
    <!-- Phương án 1: Siêu mượt 60FPS tuyệt đối, phát liên tục không giật lag -->
    <!-- =================================================================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('homepage-scroll-video');
            const videoWrap = document.getElementById('homepage-scroll-video-wrap');
            if (!video || !videoWrap) return;

            video.muted = true;
            video.defaultMuted = true;
            video.playsInline = true;
            video.loop = true;

            let isPlaying = false;

            function playVideoSafely() {
                if (isPlaying) return;
                const p = video.play();
                if (p !== undefined) {
                    p.then(() => {
                        isPlaying = true;
                    }).catch(() => {
                        isPlaying = false;
                    });
                } else {
                    isPlaying = true;
                }
            }

            function pauseVideoSafely() {
                if (!isPlaying && video.paused) return;
                video.pause();
                isPlaying = false;
            }

            function checkScrollPosition() {
                const scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
                const banner = document.getElementById('hero-parallax-stage');
                const bannerHeight = banner ? banner.offsetHeight : 620;
                const startThreshold = bannerHeight * 0.75;

                if (scrollY <= startThreshold) {
                    // Người dùng đang ở trong phạm vi Hero Banner:
                    // Ẩn video để giữ 100% không gian bếp gốc của banner
                    const fadeRatio = Math.max(0, (scrollY - (startThreshold - 140)) / 140);
                    videoWrap.style.opacity = fadeRatio.toFixed(3);

                    if (scrollY <= startThreshold - 140) {
                        pauseVideoSafely();
                    }
                } else {
                    // Đã cuộn qua khỏi banner:
                    // Hiện dải sáng xanh sắc nét và tự động phát lặp mượt mà 60fps
                    videoWrap.style.opacity = '1';
                    playVideoSafely();
                }
            }

            window.addEventListener('scroll', checkScrollPosition, { passive: true });
            window.addEventListener('resize', checkScrollPosition, { passive: true });

            // Khởi chạy kiểm tra ngay khi tải trang
            checkScrollPosition();
            setTimeout(checkScrollPosition, 200);
            setTimeout(checkScrollPosition, 600);
        });
    </script>
@endsection
