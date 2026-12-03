@extends('layouts.client')

@section('title', 'So sánh thông số kỹ thuật sản phẩm - GiaDụngPro')

@section('content')
<div class="bg-slate-50/50 dark:bg-slate-950/60 min-h-screen py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- BREADCRUMB -->
        <nav class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-orange-500 transition-colors flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Trang chủ</span>
            </a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-orange-500 transition-colors">Sản phẩm</a>
            <span>/</span>
            <span class="text-slate-800 dark:text-slate-200 font-bold">So sánh sản phẩm</span>
        </nav>

        @if(session('warning'))
            <div class="mb-6 p-4 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-700/60 text-amber-800 dark:text-amber-300 text-xs font-bold flex items-center gap-3 shadow-xs">
                <svg class="w-5 h-5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <span>{{ session('warning') }}</span>
            </div>
        @endif

        <!-- PAGE HEADER & CONTROLS -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-sm mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-orange-100 dark:bg-orange-500/20 text-orange-600 dark:text-orange-400 mb-3 border border-orange-200 dark:border-orange-500/30">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        <span>Tính năng độc quyền</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        So Sánh Thông Số Kỹ Thuật
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 max-w-2xl">
                        Đặt các mẫu thiết bị gia dụng lên bàn cân để đối chiếu chi tiết về công suất, dung tích, tính năng thông minh và mức giá tối ưu nhất.
                    </p>
                    @if($lockedCategory)
                        <div class="mt-2.5 inline-flex items-center gap-2 px-3.5 py-1.5 bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-700/60 rounded-2xl text-xs font-bold text-amber-800 dark:text-amber-300 shadow-xs">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            <span>Khóa so sánh cùng loại sản phẩm: <strong class="underline decoration-amber-400">{{ $lockedCategory->name }}</strong></span>
                        </div>
                    @endif
                </div>

                <!-- Action Controls -->
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Toggle Highlight Differences Only -->
                    <label class="relative inline-flex items-center gap-2.5 px-4 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200/70 dark:hover:bg-slate-700/70 rounded-2xl cursor-pointer transition-all select-none text-xs font-bold text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-slate-700">
                        <input type="checkbox" id="toggle-diff-only" class="sr-only peer">
                        <div class="w-8 h-4.5 bg-slate-300 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[12px] after:left-[18px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3.5 after:w-3.5 after:transition-all peer-checked:bg-orange-500"></div>
                        <span>Chỉ xem điểm khác biệt</span>
                    </label>

                    <!-- Share Comparison -->
                    <button type="button" onclick="shareComparison()" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200/70 dark:hover:bg-slate-700/70 border border-slate-200/80 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-700 dark:text-slate-300 transition-all shadow-xs">
                        <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                        <span>Chia sẻ</span>
                    </button>

                    <!-- Clear All -->
                    @if($products->isNotEmpty())
                        <button type="button" onclick="clearAllCompare()" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/40 border border-rose-200 dark:border-rose-800/60 rounded-2xl text-xs font-bold text-rose-600 dark:text-rose-400 transition-all shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            <span>Xóa tất cả</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        @if($products->isEmpty())
            <!-- EMPTY STATE -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-12 text-center max-w-2xl mx-auto shadow-sm my-8">
                <div class="w-20 h-20 mx-auto rounded-3xl bg-orange-100 dark:bg-orange-500/20 text-orange-500 flex items-center justify-center text-4xl mb-4 shadow-inner">
                    ⚖️
                </div>
                <h3 class="text-xl font-extrabold text-slate-900 dark:text-white mb-2">Chưa có sản phẩm nào để so sánh</h3>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mb-6 leading-relaxed">
                    Bạn có thể chọn tối đa 4 sản phẩm gia dụng bất kỳ để so sánh thông số kỹ thuật, tính năng và giá bán chi tiết.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <button type="button" onclick="openSearchModal()" class="px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-extrabold rounded-2xl shadow-lg shadow-orange-500/20 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        <span>Thêm sản phẩm so sánh ngay</span>
                    </button>
                    <a href="{{ route('products.index') }}" class="px-6 py-3 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-800 dark:text-slate-200 text-xs sm:text-sm font-extrabold rounded-2xl transition-all">
                        Xem danh mục sản phẩm
                    </a>
                </div>
            </div>
        @else
            <!-- STICKY FLOATING TOP BAR FOR SCROLLING -->
            <div id="compare-sticky-header" class="hidden fixed top-16 left-0 right-0 z-40 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 shadow-md py-3 transition-transform duration-300 -translate-y-full">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-12 gap-4 items-center">
                        <div class="col-span-3 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider hidden sm:block">
                            Đang so sánh ({{ $products->count() }}/4)
                        </div>
                        <div class="col-span-12 sm:col-span-9 grid grid-cols-{{ $products->count() }} gap-3">
                            @foreach($products as $p)
                                <div class="flex items-center gap-2 min-w-0">
                                    <img src="{{ $p->thumbnail_url ?: asset('images/no-image.png') }}" class="w-9 h-9 rounded-lg object-contain bg-slate-50 dark:bg-slate-800 border p-0.5 shrink-0" alt="{{ $p->name }}">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ $p->name }}</p>
                                        <p class="text-xs font-extrabold text-[#0284c7] dark:text-[#38bdf8]">{{ number_format($p->active_price, 0, ',', '.') }} ₫</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- COMPARISON MAIN TABLE WRAPPER -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl shadow-sm overflow-hidden mb-12">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[768px]">
                        <thead>
                            <!-- ROW 1: PRODUCT HERO CARDS & ACTIONS -->
                            <tr class="border-b border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/40">
                                <th class="w-1/5 min-w-[180px] p-6 align-top">
                                    <span class="text-xs font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider block mb-2">
                                        Tiêu chí so sánh
                                    </span>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                                        Danh sách gồm <strong class="text-orange-500 font-bold">{{ $products->count() }} sản phẩm</strong>. Bạn có thể thêm tối đa 4 sản phẩm để đối chiếu.
                                    </div>
                                    @if($products->count() < 4)
                                        <button type="button" onclick="openSearchModal()" class="mt-4 w-full py-2.5 px-3 bg-orange-50 dark:bg-orange-950/40 hover:bg-orange-100 dark:hover:bg-orange-900/40 border border-dashed border-orange-300 dark:border-orange-600 rounded-2xl text-xs font-bold text-orange-600 dark:text-orange-400 transition-all flex items-center justify-center gap-1.5 shadow-2xs">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                            <span>Thêm vào vị trí trống</span>
                                        </button>
                                    @endif
                                </th>

                                @foreach($products as $index => $product)
                                    @php
                                        $avgRating = $product->productReviews->avg('rating') ?: 5.0;
                                        $totalReviews = $product->productReviews->count();
                                        $isCheapest = ($lowestPrice !== null && $product->active_price == $lowestPrice && $products->count() > 1);
                                    @endphp
                                    <th class="w-1/{{ max(4, $products->count() + 1) }} min-w-[220px] p-6 align-top border-l border-slate-200/80 dark:border-slate-800 relative bg-white dark:bg-slate-900 group">
                                        <!-- Top Action Pill: Remove & Swap -->
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <button type="button" onclick="swapProductSlot({{ $product->id }})" title="Đổi sản phẩm khác" class="text-[11px] font-bold text-slate-500 hover:text-orange-500 dark:text-slate-400 flex items-center gap-1 px-2 py-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                                <span>Đổi máy</span>
                                            </button>
                                            <button type="button" onclick="removeFromCompare({{ $product->id }})" title="Xóa khỏi bảng so sánh" class="w-7 h-7 rounded-full bg-slate-100 hover:bg-rose-100 dark:bg-slate-800 dark:hover:bg-rose-900/40 text-slate-400 hover:text-rose-600 flex items-center justify-center transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                        </div>

                                        <!-- Lowest Price Badge -->
                                        @if($isCheapest)
                                            <div class="mb-3">
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 shadow-2xs">
                                                    <span>⭐</span> Giá tốt nhất
                                                </span>
                                            </div>
                                        @endif

                                        <!-- Product Thumbnail -->
                                        <div class="aspect-square w-full rounded-2xl bg-slate-50 dark:bg-slate-800/80 border border-slate-100 dark:border-slate-800 p-3 mb-4 flex items-center justify-center overflow-hidden relative">
                                            <img src="{{ $product->thumbnail_url ?: asset('images/no-image.png') }}" alt="{{ $product->name }}" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                                            @if($product->sale_price !== null && $product->sale_price < $product->price)
                                                <span class="absolute top-2 left-2 bg-orange-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                                                    -{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Brand & Title -->
                                        <div class="mb-3">
                                            <div class="flex items-center gap-2 mb-1.5">
                                                @if($product->brandRelation && $product->brandRelation->logo_url)
                                                    <span class="inline-flex items-center px-1.5 py-0.5 bg-slate-50 dark:bg-slate-800 border rounded shrink-0">
                                                        <img src="{{ $product->brandRelation->logo_url }}" alt="{{ $product->brandRelation->name }}" style="height: 14px; max-height: 14px; max-width: 50px; object-fit: contain;">
                                                    </span>
                                                @endif
                                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                                                    {{ $product->brandRelation ? $product->brandRelation->name : ($product->brand ?? 'GiaDụngPro') }}
                                                </span>
                                            </div>
                                            <a href="{{ route('products.show', $product->slug) }}" class="font-extrabold text-sm text-slate-900 dark:text-white hover:text-orange-500 transition-colors line-clamp-2 leading-snug">
                                                {{ $product->name }}
                                            </a>
                                        </div>

                                        <!-- Price -->
                                        <div class="mb-4">
                                            <div class="text-lg font-extrabold text-[#0284c7] dark:text-[#38bdf8]">
                                                {{ number_format($product->active_price, 0, ',', '.') }} ₫
                                            </div>
                                            @if($product->sale_price !== null && $product->sale_price < $product->price)
                                                <div class="text-xs text-slate-400 line-through">
                                                    {{ number_format($product->price, 0, ',', '.') }} ₫
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Add to Cart -->
                                        <form action="{{ route('cart.add') }}" method="POST" class="ajax-cart-form">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="w-full py-2.5 px-3 bg-orange-500 hover:bg-orange-600 text-white text-xs font-extrabold rounded-xl shadow-md shadow-orange-500/20 transition-all flex items-center justify-center gap-1.5">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                                <span>Chọn mua</span>
                                            </button>
                                        </form>
                                    </th>
                                @endforeach

                                <!-- EMPTY SLOTS PLACEHOLDER (FILL UP TO 4) -->
                                @for($i = $products->count(); $i < 4; $i++)
                                    <th class="w-1/{{ max(4, $products->count() + 1) }} min-w-[220px] p-6 align-middle border-l border-slate-200/80 dark:border-slate-800 bg-slate-50/30 dark:bg-slate-900/20 text-center">
                                        <div class="border-2 border-dashed border-slate-200 dark:border-slate-700/80 rounded-2xl p-6 flex flex-col items-center justify-center h-full min-h-[300px]">
                                            <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center text-xl mb-3">
                                                +
                                            </div>
                                            <p class="text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">Thêm sản phẩm {{ $i + 1 }}</p>
                                            <p class="text-[11px] text-slate-400 dark:text-slate-500 mb-4 text-center">Để đối chiếu thêm thông số cùng phân khúc</p>
                                            <button type="button" onclick="openSearchModal()" class="px-4 py-2 bg-slate-100 hover:bg-orange-50 hover:text-orange-600 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold rounded-xl transition-all shadow-2xs">
                                                Chọn sản phẩm
                                            </button>
                                        </div>
                                    </th>
                                @endfor
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60 text-xs sm:text-sm">
                            
                            <!-- ================= GROUP 1: THÔNG TIN CHUNG & BẢO HÀNH ================= -->
                            <tr class="bg-slate-100/70 dark:bg-slate-800/60">
                                <td colspan="{{ max(4, $products->count() + 1) + 1 }}" class="p-4 font-extrabold text-slate-800 dark:text-slate-100 text-xs uppercase tracking-wider flex items-center gap-2">
                                    <span class="text-orange-500">📌</span> 1. Thông Tin Chung & Nguồn Gốc
                                </td>
                            </tr>

                            <!-- Danh mục -->
                            <tr class="compare-row hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors" data-diff="{{ $products->pluck('category_id')->unique()->count() > 1 ? 'true' : 'false' }}">
                                <td class="p-4 font-bold text-slate-500 dark:text-slate-400">Danh mục sản phẩm</td>
                                @foreach($products as $p)
                                    <td class="p-4 border-l border-slate-100 dark:border-slate-800 font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $p->category ? $p->category->name : 'Gia dụng gia đình' }}
                                    </td>
                                @endforeach
                                @for($i = $products->count(); $i < 4; $i++)
                                    <td class="p-4 border-l border-slate-100 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-center">-</td>
                                @endfor
                            </tr>

                            <!-- Xuất xứ -->
                            <tr class="compare-row hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors" data-diff="{{ $products->pluck('is_domestic')->unique()->count() > 1 ? 'true' : 'false' }}">
                                <td class="p-4 font-bold text-slate-500 dark:text-slate-400">Nguồn gốc xuất xứ</td>
                                @foreach($products as $p)
                                    <td class="p-4 border-l border-slate-100 dark:border-slate-800 font-semibold text-slate-800 dark:text-slate-200">
                                        <span class="inline-flex items-center gap-1.5 {{ $p->is_domestic ? 'text-blue-600 dark:text-blue-400' : 'text-purple-600 dark:purple-400' }}">
                                            <span>{{ $p->is_domestic ? '🇻🇳' : '🌐' }}</span>
                                            {{ $p->is_domestic ? 'Hàng nội địa Việt Nam' : 'Hàng nhập khẩu chính ngạch' }}
                                        </span>
                                    </td>
                                @endforeach
                                @for($i = $products->count(); $i < 4; $i++)
                                    <td class="p-4 border-l border-slate-100 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-center">-</td>
                                @endfor
                            </tr>

                            <!-- Đánh giá khách hàng -->
                            <tr class="compare-row hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors" data-diff="true">
                                <td class="p-4 font-bold text-slate-500 dark:text-slate-400">Đánh giá khách hàng</td>
                                @foreach($products as $p)
                                    @php
                                        $rating = $p->productReviews->avg('rating') ?: 5.0;
                                        $cnt = $p->productReviews->count();
                                    @endphp
                                    <td class="p-4 border-l border-slate-100 dark:border-slate-800 font-semibold text-slate-800 dark:text-slate-200">
                                        <div class="flex items-center gap-1.5 text-amber-500">
                                            <span>★</span>
                                            <span class="font-bold text-slate-900 dark:text-white">{{ number_format($rating, 1) }}</span>
                                            <span class="text-xs text-slate-400 font-normal">({{ $cnt }} đánh giá)</span>
                                        </div>
                                    </td>
                                @endforeach
                                @for($i = $products->count(); $i < 4; $i++)
                                    <td class="p-4 border-l border-slate-100 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-center">-</td>
                                @endfor
                            </tr>

                            <!-- Tình trạng kho -->
                            <tr class="compare-row hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors" data-diff="{{ $products->pluck('stock_quantity')->map(fn($q) => $q > 0)->unique()->count() > 1 ? 'true' : 'false' }}">
                                <td class="p-4 font-bold text-slate-500 dark:text-slate-400">Tình trạng kho hàng</td>
                                @foreach($products as $p)
                                    <td class="p-4 border-l border-slate-100 dark:border-slate-800">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $p->stock_quantity > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                            <span class="w-2 h-2 rounded-full {{ $p->stock_quantity > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                            {{ $p->stock_quantity > 0 ? 'Còn hàng sẵn sàng giao' : 'Tạm thời hết hàng' }}
                                        </span>
                                    </td>
                                @endforeach
                                @for($i = $products->count(); $i < 4; $i++)
                                    <td class="p-4 border-l border-slate-100 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-center">-</td>
                                @endfor
                            </tr>

                            <!-- Bảo hành -->
                            <tr class="compare-row hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors" data-diff="false">
                                <td class="p-4 font-bold text-slate-500 dark:text-slate-400">Chính sách bảo hành</td>
                                @foreach($products as $p)
                                    <td class="p-4 border-l border-slate-100 dark:border-slate-800 text-slate-800 dark:text-slate-200">
                                        @if($p->warranties->isNotEmpty())
                                            <span class="font-bold text-emerald-600 dark:text-emerald-400">
                                                {{ $p->warranties->pluck('name')->join(' | ') }}
                                            </span>
                                        @else
                                            <span class="font-medium text-slate-600 dark:text-slate-300">
                                                Bảo hành chính hãng 12 - 24 tháng (1 Đổi 1 trong 30 ngày)
                                            </span>
                                        @endif
                                    </td>
                                @endforeach
                                @for($i = $products->count(); $i < 4; $i++)
                                    <td class="p-4 border-l border-slate-100 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-center">-</td>
                                @endfor
                            </tr>


                            <!-- ================= GROUP 2: THÔNG SỐ KỸ THUẬT CHI TIẾT ================= -->
                            <tr class="bg-slate-100/70 dark:bg-slate-800/60">
                                <td colspan="{{ max(4, $products->count() + 1) + 1 }}" class="p-4 font-extrabold text-slate-800 dark:text-slate-100 text-xs uppercase tracking-wider flex items-center gap-2">
                                    <span class="text-orange-500">⚡</span> 2. Thông Số Kỹ Thuật Chi Tiết
                                </td>
                            </tr>

                            @if(!empty($allSpecKeys))
                                @foreach($allSpecKeys as $specKey)
                                    @php
                                        // Collect values of this spec key across products
                                        $specValues = $products->map(function ($p) use ($specKey) {
                                            return $p->specifications[$specKey] ?? null;
                                        });
                                        $isDiff = $specValues->unique()->count() > 1;
                                    @endphp
                                    <tr class="compare-row hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors {{ $isDiff ? 'bg-orange-50/20 dark:bg-orange-950/10' : '' }}" data-diff="{{ $isDiff ? 'true' : 'false' }}">
                                        <td class="p-4 font-bold text-slate-600 dark:text-slate-300 flex items-center justify-between">
                                            <span>{{ $specKey }}</span>
                                            @if($isDiff)
                                                <span class="text-[10px] text-orange-500 font-extrabold uppercase px-1.5 py-0.5 bg-orange-100 dark:bg-orange-900/40 rounded">Khác</span>
                                            @endif
                                        </td>
                                        @foreach($products as $p)
                                            @php
                                                $val = $p->specifications[$specKey] ?? null;
                                            @endphp
                                            <td class="p-4 border-l border-slate-100 dark:border-slate-800 font-semibold text-slate-800 dark:text-slate-200">
                                                @if($val)
                                                    {{ $val }}
                                                @else
                                                    <span class="text-slate-400 italic font-normal">Chưa cập nhật</span>
                                                @endif
                                            </td>
                                        @endforeach
                                        @for($i = $products->count(); $i < 4; $i++)
                                            <td class="p-4 border-l border-slate-100 dark:border-slate-800 text-slate-300 dark:text-slate-700 text-center">-</td>
                                        @endfor
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="{{ max(4, $products->count() + 1) + 1 }}" class="p-6 text-center text-slate-400 italic">
                                        Đang cập nhật thêm thông số kỹ thuật mở rộng cho các sản phẩm này.
                                    </td>
                                </tr>
                            @endif

                            <!-- ================= GROUP 3: HÀNH ĐỘNG MUA HÀNG ================= -->
                            <tr class="bg-slate-50 dark:bg-slate-900/40">
                                <td class="p-6 font-bold text-slate-500 dark:text-slate-400">
                                    Thao tác mua sắm
                                </td>
                                @foreach($products as $p)
                                    <td class="p-6 border-l border-slate-100 dark:border-slate-800 align-middle">
                                        <div class="space-y-2">
                                            <form action="{{ route('cart.add') }}" method="POST" class="ajax-cart-form">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $p->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="w-full py-3 bg-[#0284c7] hover:bg-[#0369a1] text-white text-xs font-extrabold rounded-xl shadow-md transition-all flex items-center justify-center gap-1.5">
                                                    <span>Thêm vào giỏ</span>
                                                </button>
                                            </form>
                                            <a href="{{ route('products.show', $p->slug) }}" class="w-full py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 text-xs font-bold rounded-xl transition-all flex items-center justify-center">
                                                Xem chi tiết
                                            </a>
                                        </div>
                                    </td>
                                @endforeach
                                @for($i = $products->count(); $i < 4; $i++)
                                    <td class="p-6 border-l border-slate-100 dark:border-slate-800 text-center">
                                        <button type="button" onclick="openSearchModal()" class="text-xs font-bold text-orange-500 hover:underline">
                                            + Thêm sản phẩm
                                        </button>
                                    </td>
                                @endfor
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- SECTION: GỢI Ý SẢN PHẨM CÙNG PHÂN KHÚC NÊN SO SÁNH -->
        @if($suggestedProducts->isNotEmpty())
            <div class="mt-12 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-orange-500 block mb-1">💡 Gợi ý hữu ích</span>
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white">
                            Sản Phẩm Cùng Phân Khúc Bạn Có Thể Muốn So Sánh
                        </h3>
                    </div>
                    <span class="text-xs text-slate-400">Bấm nút "So sánh" để đưa ngay vào bảng</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($suggestedProducts as $suggested)
                        <div class="bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-4 flex flex-col justify-between hover:shadow-md transition-all group">
                            <div>
                                <div class="aspect-square w-full rounded-xl bg-white dark:bg-slate-900 p-2 mb-3 flex items-center justify-center overflow-hidden">
                                    <img src="{{ $suggested->thumbnail_url ?: asset('images/no-image.png') }}" alt="{{ $suggested->name }}" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-200">
                                </div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                    {{ $suggested->brandRelation ? $suggested->brandRelation->name : ($suggested->brand ?? 'GiaDụngPro') }}
                                </span>
                                <h4 class="font-bold text-xs text-slate-800 dark:text-slate-200 line-clamp-2 mb-2">
                                    {{ $suggested->name }}
                                </h4>
                            </div>

                            <div class="mt-2 pt-2 border-t border-slate-200/60 dark:border-slate-700/60 flex items-center justify-between gap-2">
                                <span class="font-extrabold text-xs text-[#0284c7] dark:text-[#38bdf8]">
                                    {{ number_format($suggested->active_price, 0, ',', '.') }} ₫
                                </span>
                                <button type="button" onclick="addToCompare({{ $suggested->id }}, {{ $suggested->category_id }}, '{{ addslashes($suggested->category ? $suggested->category->name : 'Gia dụng') }}')" class="px-3 py-1.5 bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-xs rounded-xl shadow-xs transition-all flex items-center gap-1">
                                    <span>+ So sánh</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

<!-- ================= SEARCH MODAL TO ADD / SWAP PRODUCT ================= -->
<div id="compare-search-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm hidden animate-fadeIn">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-2xl max-w-2xl w-full max-h-[85vh] flex flex-col overflow-hidden">
        
        <!-- Modal Header -->
        <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                    <span>🔍</span> Chọn Sản Phẩm Để So Sánh
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Tìm kiếm nhanh theo tên sản phẩm, mã SKU hoặc lọc theo danh mục</p>
            </div>
            <button type="button" onclick="closeSearchModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 flex items-center justify-center transition-colors">
                ✕
            </button>
        </div>

        <!-- Search Bar & Category Filter -->
        <div class="p-6 pb-3 space-y-3 bg-slate-50/50 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-800">
            <div class="relative">
                <input type="text" id="compare-modal-search-input" placeholder="Nhập tên sản phẩm cần tìm (ví dụ: Nồi chiên, Philips, Xiaomi...)" class="w-full pl-10 pr-4 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-semibold focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 text-slate-800 dark:text-slate-100">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <!-- Categories Select (Locked if already comparing) -->
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-400 shrink-0">Danh mục:</span>
                @if($lockedCategory)
                    <input type="hidden" id="compare-modal-category-select" value="{{ $lockedCategory->id }}">
                    <span class="px-3 py-1.5 bg-amber-50 dark:bg-amber-900/30 border border-amber-300 dark:border-amber-700 rounded-xl text-xs font-bold text-amber-700 dark:text-amber-300 flex items-center gap-1.5 shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Khóa cùng loại: {{ $lockedCategory->name }}
                    </span>
                @else
                    <select id="compare-modal-category-select" class="px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold focus:outline-none text-slate-700 dark:text-slate-200">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
        </div>

        <!-- Search Results List -->
        <div id="compare-modal-results" class="p-6 overflow-y-auto space-y-3 flex-1 min-h-[250px]">
            <div class="text-center py-10 text-slate-400 text-xs">
                Đang tải danh sách sản phẩm...
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    // State management
    const currentProductIds = @json($products->pluck('id')->values()->all());
    const lockedCategoryId = @json($lockedCategory ? $lockedCategory->id : null);
    const lockedCategoryName = @json($lockedCategory ? $lockedCategory->name : null);
    let pendingSlotSwapId = null;

    // Toggle Highlight Differences Only
    document.getElementById('toggle-diff-only')?.addEventListener('change', function(e) {
        const showDiffOnly = e.target.checked;
        const rows = document.querySelectorAll('.compare-row');
        rows.forEach(row => {
            const isDiff = row.getAttribute('data-diff') === 'true';
            if (showDiffOnly && !isDiff) {
                row.classList.add('hidden');
            } else {
                row.classList.remove('hidden');
            }
        });
    });

    // Sticky Header Scroll Transition
    window.addEventListener('scroll', () => {
        const stickyHeader = document.getElementById('compare-sticky-header');
        if (!stickyHeader) return;
        if (window.scrollY > 350) {
            stickyHeader.classList.remove('hidden', '-translate-y-full');
            stickyHeader.classList.add('translate-y-0');
        } else {
            stickyHeader.classList.add('-translate-y-full');
            setTimeout(() => {
                if (window.scrollY <= 350) stickyHeader.classList.add('hidden');
            }, 300);
        }
    });

    // Share link to clipboard
    function shareComparison() {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            if (typeof showClientToast === 'function') {
                showClientToast('Đã sao chép liên kết so sánh vào bộ nhớ tạm!', 'success');
            } else {
                alert('Đã sao chép liên kết so sánh vào bộ nhớ tạm!');
            }
        });
    }

    // Add to compare and reload/navigate
    function addToCompare(productId, categoryId, categoryName) {
        if (lockedCategoryId && categoryId && String(lockedCategoryId) !== String(categoryId)) {
            const warnMsg = `🔒 Chỉ có thể so sánh các sản phẩm cùng loại (${lockedCategoryName})!`;
            if (typeof showClientToast === 'function') {
                showClientToast(warnMsg, 'warning');
            } else {
                alert(warnMsg);
            }
            return;
        }

        let compareList = JSON.parse(localStorage.getItem('giadung_compare_items') || '[]');
        if (!compareList.includes(productId)) {
            if (compareList.length >= 4) {
                compareList.shift(); // remove oldest to make room
            }
            compareList.push(productId);
            localStorage.setItem('giadung_compare_items', JSON.stringify(compareList));
            
            const catId = categoryId || lockedCategoryId;
            const catName = categoryName || lockedCategoryName;
            if (catId) {
                localStorage.setItem('giadung_compare_category', JSON.stringify({ id: catId, name: catName || 'Gia dụng' }));
            }

            window.dispatchEvent(new CustomEvent('giadung:compare-updated', { detail: { items: compareList } }));
        }

        // Navigate with new URL params
        window.location.href = `{{ route('compare.index') }}?ids=${compareList.join(',')}`;
    }

    // Remove from compare
    function removeFromCompare(productId) {
        let compareList = JSON.parse(localStorage.getItem('giadung_compare_items') || '[]');
        compareList = compareList.filter(id => id !== productId);
        localStorage.setItem('giadung_compare_items', JSON.stringify(compareList));
        if (compareList.length === 0) {
            localStorage.removeItem('giadung_compare_category');
        }
        window.dispatchEvent(new CustomEvent('giadung:compare-updated', { detail: { items: compareList } }));

        if (compareList.length > 0) {
            window.location.href = `{{ route('compare.index') }}?ids=${compareList.join(',')}`;
        } else {
            window.location.href = `{{ route('compare.index') }}`;
        }
    }

    // Clear all
    function clearAllCompare() {
        localStorage.removeItem('giadung_compare_items');
        localStorage.removeItem('giadung_compare_category');
        window.dispatchEvent(new CustomEvent('giadung:compare-updated', { detail: { items: [] } }));
        window.location.href = `{{ route('compare.index') }}`;
    }

    // Swap Slot Logic
    function swapProductSlot(productId) {
        pendingSlotSwapId = productId;
        openSearchModal();
    }

    // Modal Control & Live Search
    const searchModal = document.getElementById('compare-search-modal');
    const searchInput = document.getElementById('compare-modal-search-input');
    const categorySelect = document.getElementById('compare-modal-category-select');
    const resultsContainer = document.getElementById('compare-modal-results');
    let searchDebounce = null;

    function openSearchModal() {
        searchModal.classList.remove('hidden');
        searchInput.focus();
        fetchSearchResults();
    }

    function closeSearchModal() {
        searchModal.classList.add('hidden');
        pendingSlotSwapId = null;
    }

    searchModal?.addEventListener('click', (e) => {
        if (e.target === searchModal) closeSearchModal();
    });

    searchInput?.addEventListener('input', () => {
        clearTimeout(searchDebounce);
        searchDebounce = setTimeout(fetchSearchResults, 300);
    });

    categorySelect?.addEventListener('change', fetchSearchResults);

    function fetchSearchResults() {
        const q = searchInput.value.trim();
        const catId = lockedCategoryId || (categorySelect ? categorySelect.value : '');
        const exclude = currentProductIds.filter(id => id !== pendingSlotSwapId).join(',');

        resultsContainer.innerHTML = `
            <div class="text-center py-10">
                <div class="inline-block w-8 h-8 border-3 border-orange-500 border-t-transparent rounded-full animate-spin"></div>
                <p class="text-xs text-slate-400 mt-2">Đang tải sản phẩm...</p>
            </div>
        `;

        fetch(`{{ route('api.compare.search') }}?q=${encodeURIComponent(q)}&category_id=${catId}&exclude=${exclude}`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.products.length > 0) {
                    resultsContainer.innerHTML = data.products.map(p => `
                        <div class="flex items-center justify-between gap-4 p-3 bg-slate-50 dark:bg-slate-800/60 hover:bg-orange-50 dark:hover:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 transition-all">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="${p.thumbnail}" alt="${p.name}" class="w-12 h-12 rounded-xl object-contain bg-white dark:bg-slate-900 border p-1 shrink-0">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">${p.brand} • ${p.category}</span>
                                    <h4 class="font-bold text-xs text-slate-800 dark:text-slate-100 truncate">${p.name}</h4>
                                    <div class="flex items-baseline gap-2 mt-0.5">
                                        <span class="text-xs font-extrabold text-[#0284c7] dark:text-[#38bdf8]">${p.sale_price || p.price}</span>
                                        ${p.sale_price ? `<span class="text-[10px] text-slate-400 line-through">${p.price}</span>` : ''}
                                    </div>
                                </div>
                            </div>
                            <button type="button" onclick="selectProductFromModal(${p.id}, ${p.category_id}, '${(p.category || '').replace(/'/g, "\\'")}')" class="px-3.5 py-2 bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-xs rounded-xl shadow-xs shrink-0 transition-all">
                                ${pendingSlotSwapId ? 'Thay thế' : 'So sánh'}
                            </button>
                        </div>
                    `).join('');
                } else {
                    resultsContainer.innerHTML = `
                        <div class="text-center py-10 text-slate-400 text-xs">
                            Không tìm thấy sản phẩm ${lockedCategoryName ? 'thuộc danh mục ' + lockedCategoryName : ''} phù hợp.
                        </div>
                    `;
                }
            })
            .catch(() => {
                resultsContainer.innerHTML = `
                    <div class="text-center py-10 text-red-400 text-xs">
                        Đã có lỗi xảy ra khi tải dữ liệu. Vui lòng thử lại.
                    </div>
                `;
            });
    }

    function selectProductFromModal(newProductId, catId, catName) {
        if (lockedCategoryId && catId && String(lockedCategoryId) !== String(catId)) {
            const warnMsg = `🔒 Chỉ có thể so sánh các sản phẩm cùng loại (${lockedCategoryName})!`;
            if (typeof showClientToast === 'function') {
                showClientToast(warnMsg, 'warning');
            } else {
                alert(warnMsg);
            }
            return;
        }

        let compareList = JSON.parse(localStorage.getItem('giadung_compare_items') || '[]');

        if (pendingSlotSwapId) {
            compareList = compareList.map(id => id === pendingSlotSwapId ? newProductId : id);
        } else {
            if (!compareList.includes(newProductId)) {
                if (compareList.length >= 4) compareList.shift();
                compareList.push(newProductId);
            }
        }

        localStorage.setItem('giadung_compare_items', JSON.stringify(compareList));
        const finalCatId = catId || lockedCategoryId;
        const finalCatName = catName || lockedCategoryName;
        if (finalCatId) {
            localStorage.setItem('giadung_compare_category', JSON.stringify({ id: finalCatId, name: finalCatName || 'Gia dụng' }));
        }
        window.dispatchEvent(new CustomEvent('giadung:compare-updated', { detail: { items: compareList } }));
        window.location.href = `{{ route('compare.index') }}?ids=${compareList.join(',')}`;
    }

    // Synchronize localStorage with current URL on mount
    document.addEventListener('DOMContentLoaded', () => {
        if (currentProductIds.length > 0) {
            localStorage.setItem('giadung_compare_items', JSON.stringify(currentProductIds));
            if (lockedCategoryId) {
                localStorage.setItem('giadung_compare_category', JSON.stringify({ id: lockedCategoryId, name: lockedCategoryName }));
            }
            window.dispatchEvent(new CustomEvent('giadung:compare-updated', { detail: { items: currentProductIds } }));
        } else {
            localStorage.removeItem('giadung_compare_items');
            localStorage.removeItem('giadung_compare_category');
            window.dispatchEvent(new CustomEvent('giadung:compare-updated', { detail: { items: [] } }));
        }
    });
</script>
@endpush
