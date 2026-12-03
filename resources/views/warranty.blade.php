@extends('layouts.client')

@section('title', 'Chính sách và Quy trình Bảo hành Sản phẩm - GiaDụngPro')

@section('content')
<div class="bg-slate-50/60 dark:bg-slate-950/60 min-h-screen py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- BREADCRUMB -->
        <nav class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-orange-500 transition-colors flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Trang chủ</span>
            </a>
            <span>/</span>
            <span class="text-slate-800 dark:text-slate-200 font-bold">Chính sách & Quy trình bảo hành</span>
        </nav>

        <!-- HERO HEADER BANNER -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-6 sm:p-10 shadow-sm mb-10 relative overflow-hidden">
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-orange-100 dark:bg-orange-500/20 text-orange-600 dark:text-orange-400 mb-3 border border-orange-200 dark:border-orange-500/30">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <span>Cam kết chất lượng 100% chính hãng</span>
                </div>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-3">
                    Chính Sách & Quy Trình Bảo Hành Sản Phẩm
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Tại <strong>GiaDụngPro</strong>, mỗi thiết bị bán ra đều được bảo hộ toàn diện bởi chế độ <strong>Bảo hành điện tử thông minh</strong> và chính sách <strong>1 Đổi 1 trong 30 ngày</strong> đầu tiên. Dưới đây là quy trình xử lý khép kín giúp quý khách luôn an tâm trọn vẹn trong suốt quá trình sử dụng.
                </p>
            </div>

            <!-- Key Feature Badges Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mt-8 pt-6 border-t border-slate-100 dark:border-slate-800">
                <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-100 dark:border-slate-700/60">
                    <span class="text-xl mb-1 block">🛡️</span>
                    <h4 class="font-extrabold text-xs text-slate-800 dark:text-slate-100">Bảo Hành 12 - 24T</h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Tiêu chuẩn từ hãng</p>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-100 dark:border-slate-700/60">
                    <span class="text-xl mb-1 block">🔄</span>
                    <h4 class="font-extrabold text-xs text-slate-800 dark:text-slate-100">1 Đổi 1 Trong 30 Ngày</h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Nếu phát sinh lỗi NSX</p>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-100 dark:border-slate-700/60">
                    <span class="text-xl mb-1 block">📱</span>
                    <h4 class="font-extrabold text-xs text-slate-800 dark:text-slate-100">Bảo Hành Điện Tử</h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Theo SĐT & Serial</p>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-100 dark:border-slate-700/60">
                    <span class="text-xl mb-1 block">🚚</span>
                    <h4 class="font-extrabold text-xs text-slate-800 dark:text-slate-100">Hỗ Trợ Tận Nhà</h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Thu gom toàn quốc</p>
                </div>
            </div>
        </div>


        <!-- ================= SECTION 1: GIADỤNG WARRANTY TRACKER (THANH QUY TRÌNH 4 BƯỚC) ================= -->
        <div class="relative overflow-hidden rounded-3xl p-6 sm:p-10 text-white shadow-xl transition-all mb-12"
             style="background: linear-gradient(135deg, #022b42 0%, #064469 50%, #032b43 100%); border: 1px solid rgba(56, 189, 248, 0.25);">
            
            <!-- Backdrop Glow -->
            <div class="absolute -top-24 -left-24 w-72 h-72 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-72 h-72 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Tracker Header -->
            <div class="text-center relative z-10 mb-8">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-sky-500/20 text-sky-300 rounded-full text-[11px] font-bold tracking-wider uppercase mb-2 border border-sky-400/30">
                    <span>⚡ QUY TRÌNH KHÉP KÍN</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black uppercase tracking-wider text-white drop-shadow font-sans">
                    GIADỤNG WARRANTY TRACKER<span class="text-orange-400 text-sm align-super">®</span>
                </h2>
                <p class="text-xs sm:text-sm text-sky-200/90 font-medium tracking-wide mt-1.5 max-w-xl mx-auto">
                    Tiến trình 4 bước tiếp nhận và xử lý bảo hành máy nhanh chóng, minh bạch cho khách hàng
                </p>
            </div>

            <!-- THE 4-STEP CAPSULE BAR (PHONG CÁCH THANH VẬN ĐƠN GIAO HÀNG) -->
            @php
                $activeStep = 1;
                if ($lookupResult) {
                    $activeStep = $lookupResult->status_badge['step'] ?: 1;
                }
            @endphp
            <div class="relative z-10 my-6">
                <div class="bg-[#011c2c]/90 p-1.5 rounded-2xl sm:rounded-full border border-sky-500/30 shadow-inner flex flex-col sm:flex-row items-stretch overflow-hidden gap-1.5 sm:gap-0">
                    
                    <!-- BƯỚC 1 -->
                    <div class="flex-1 py-3.5 px-2 text-white rounded-xl sm:rounded-2xl flex flex-col items-center justify-center transition-all {{ $activeStep === 1 ? 'bg-gradient-to-r from-red-600 via-rose-600 to-red-600 shadow-[0_10px_25px_-5px_rgba(225,29,72,0.8),0_4px_10px_-2px_rgba(0,0,0,0.6)] sm:transform sm:-skew-x-12 border-t border-rose-300/40' : ($activeStep > 1 ? 'bg-emerald-700/80' : 'bg-[#0284c7]/40 opacity-70') }}">
                        <div class="sm:transform sm:skew-x-12 flex flex-col items-center text-center">
                            <span class="text-base sm:text-xl font-black leading-none drop-shadow-md">
                                BƯỚC 1 {{ $activeStep > 1 ? '✓' : '' }}
                            </span>
                            <span class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-white mt-1 whitespace-nowrap drop-shadow">
                                TIẾP NHẬN YÊU CẦU
                            </span>
                        </div>
                    </div>

                    <!-- BƯỚC 2 -->
                    <div class="flex-1 py-3 sm:py-3.5 px-1 text-white flex flex-col items-center justify-center sm:border-r border-sky-600/50 transition-all rounded-lg sm:rounded-none {{ $activeStep === 2 ? 'bg-gradient-to-r from-red-600 via-rose-600 to-red-600 shadow-[0_10px_25px_-5px_rgba(225,29,72,0.8)] sm:transform sm:-skew-x-12 border-t border-rose-300/40' : ($activeStep > 2 ? 'bg-emerald-700/80' : 'bg-[#0284c7]') }}">
                        <div class="{{ $activeStep === 2 ? 'sm:transform sm:skew-x-12' : '' }} flex flex-col items-center text-center">
                            <span class="text-sm sm:text-base font-black leading-none text-white">BƯỚC 2 {{ $activeStep > 2 ? '✓' : '' }}</span>
                            <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-100 mt-1 whitespace-nowrap">
                                THẨM ĐỊNH & KIỂM TRA
                            </span>
                        </div>
                    </div>

                    <!-- BƯỚC 3 -->
                    <div class="flex-1 py-3 sm:py-3.5 px-1 text-white flex flex-col items-center justify-center sm:border-r border-sky-600/50 transition-all rounded-lg sm:rounded-none {{ $activeStep === 3 ? 'bg-gradient-to-r from-red-600 via-rose-600 to-red-600 shadow-[0_10px_25px_-5px_rgba(225,29,72,0.8)] sm:transform sm:-skew-x-12 border-t border-rose-300/40' : ($activeStep > 3 ? 'bg-emerald-700/80' : 'bg-[#0284c7]') }}">
                        <div class="{{ $activeStep === 3 ? 'sm:transform sm:skew-x-12' : '' }} flex flex-col items-center text-center">
                            <span class="text-sm sm:text-base font-black leading-none text-white">BƯỚC 3 {{ $activeStep > 3 ? '✓' : '' }}</span>
                            <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-100 mt-1 whitespace-nowrap">
                                XỬ LÝ KỸ THUẬT (3-5 NGÀY)
                            </span>
                        </div>
                    </div>

                    <!-- BƯỚC 4 -->
                    <div class="flex-1 py-3 sm:py-3.5 px-1 text-white flex flex-col items-center justify-center transition-all rounded-lg sm:rounded-none {{ $activeStep === 4 ? 'bg-gradient-to-r from-emerald-600 via-green-600 to-emerald-600 shadow-[0_10px_25px_-5px_rgba(16,185,129,0.8)] sm:transform sm:-skew-x-12 border-t border-emerald-300/40' : 'bg-[#0284c7]' }}">
                        <div class="{{ $activeStep === 4 ? 'sm:transform sm:skew-x-12' : '' }} flex flex-col items-center text-center">
                            <span class="text-sm sm:text-base font-black leading-none text-white">BƯỚC 4 {{ $activeStep === 4 ? '✓' : '' }}</span>
                            <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-100 mt-1 whitespace-nowrap">
                                BÀN GIAO MÁY TẬN NƠI
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- DETAILED 4 STEPS BREAKDOWN CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-8 relative z-10 text-left">
                
                <!-- Card 1 -->
                <div class="p-5 rounded-2xl bg-white/10 backdrop-blur-md border {{ $activeStep === 1 ? 'border-rose-400 bg-rose-500/10' : 'border-white/10' }} hover:border-sky-400/50 transition-all space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-2xl">📞</span>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-rose-500/30 text-rose-200 font-bold">15 - 30 Phút</span>
                    </div>
                    <h4 class="font-bold text-sm text-white">Bước 1: Tiếp Nhận Yêu Cầu</h4>
                    <p class="text-xs text-sky-100/80 leading-relaxed">
                        Gửi form trực tuyến bên dưới hoặc gọi <strong>1900 8899</strong>. Cung cấp Số điện thoại mua hàng và hiện tượng lỗi.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="p-5 rounded-2xl bg-white/10 backdrop-blur-md border {{ $activeStep === 2 ? 'border-sky-400 bg-sky-500/15' : 'border-white/10' }} hover:border-sky-400/50 transition-all space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-2xl">📦</span>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-sky-500/30 text-sky-200 font-bold">Lấy tận nhà</span>
                    </div>
                    <h4 class="font-bold text-sm text-white">Bước 2: Gửi Máy Về Trạm</h4>
                    <p class="text-xs text-sky-100/80 leading-relaxed">
                        Bưu tá đối tác đến tận nhà lấy hàng hoặc quý khách gửi qua bưu cục gần nhất về Trung tâm bảo hành GiaDụngPro.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="p-5 rounded-2xl bg-white/10 backdrop-blur-md border {{ $activeStep === 3 ? 'border-purple-400 bg-purple-500/15' : 'border-white/10' }} hover:border-sky-400/50 transition-all space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-2xl">⚙️</span>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-sky-500/30 text-sky-200 font-bold">3 - 5 Ngày</span>
                    </div>
                    <h4 class="font-bold text-sm text-white">Bước 3: Kiểm Định & Xử Lý</h4>
                    <p class="text-xs text-sky-100/80 leading-relaxed">
                        Kỹ thuật viên test lỗi. Nếu trong 30 ngày đầu: Đổi máy mới 100%. Nếu sau 30 ngày: Thay thế linh kiện chính hãng.
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="p-5 rounded-2xl bg-white/10 backdrop-blur-md border {{ $activeStep === 4 ? 'border-emerald-400 bg-emerald-500/15' : 'border-white/10' }} hover:border-sky-400/50 transition-all space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-2xl">🎁</span>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-emerald-500/30 text-emerald-200 font-bold">Freeship</span>
                    </div>
                    <h4 class="font-bold text-sm text-white">Bước 4: Bàn Giao Tận Tay</h4>
                    <p class="text-xs text-sky-100/80 leading-relaxed">
                        Kiểm định QC vận hành êm ái trước khi đóng gói gửi trả tận nhà khách hàng hoàn toàn miễn phí cước gửi lại.
                    </p>
                </div>

            </div>

        </div>


        <!-- ================= TRA CỨU TIẾN ĐỘ BẢO HÀNH TRỰC TUYẾN ================= -->
        <div id="tra-cuu-bao-hanh" class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-sm mb-12">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 pb-6 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 rounded-full text-xs font-extrabold uppercase tracking-wider mb-2 border border-sky-100 dark:border-sky-500/20">
                        🔍 TRA CỨU TIẾN ĐỘ THỜI GIAN THỰC
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 dark:text-white">
                        Kiểm Tra Trạng Thái Hồ Sơ Bảo Hành
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Nhập Mã hồ sơ (VD: <span class="font-mono text-orange-600 font-bold">BH-261011-9A21</span>) hoặc Số điện thoại để xem tiến trình máy
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="#gui-yeu-cau-bao-hanh" class="px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-xs rounded-xl shadow-lg shadow-orange-500/20 transition-all flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Gửi yêu cầu bảo hành mới</span>
                    </a>
                </div>
            </div>

            <!-- Lookup Search Form -->
            <form action="{{ route('warranty') }}#tra-cuu-bao-hanh" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <input type="text" name="lookup_code" value="{{ $lookupCode ?: $lookupPhone }}"
                        placeholder="Nhập Mã bảo hành (BH-XXXX) hoặc Số điện thoại mua hàng..."
                        autocomplete="off"
                        class="w-full pl-10 pr-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 text-slate-900 dark:text-white">
                    <div class="absolute left-3.5 top-3.5 text-slate-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>
                <button type="submit" class="px-6 py-3 bg-slate-900 hover:bg-black text-white dark:bg-white dark:text-slate-900 font-extrabold text-xs sm:text-sm rounded-2xl transition-all flex items-center justify-center gap-2 shadow-sm">
                    <span>Tra cứu tiến độ</span>
                </button>
            </form>

            <!-- Lookup Result Display -->
            @if($lookupResult)
                @php $resBadge = $lookupResult->status_badge; @endphp
                <div class="mt-6 p-6 rounded-2xl border bg-gradient-to-br from-slate-50 to-white dark:from-slate-800/80 dark:to-slate-800/40 border-slate-200 dark:border-slate-700/80 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200/80 dark:border-slate-700">
                        <div>
                            <span class="text-xs text-slate-400">Kết quả tra cứu hồ sơ:</span>
                            <div class="font-mono font-extrabold text-lg sm:text-xl text-orange-600">{{ $lookupResult->warranty_code }}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $resBadge['bg'] }}">
                                <span class="w-2 h-2 rounded-full {{ $resBadge['dot'] }}"></span>
                                <span>{{ $resBadge['text'] }}</span>
                            </span>
                            @if($resBadge['step'] > 0)
                                <span class="text-xs font-extrabold text-slate-500">
                                    (Bước {{ $resBadge['step'] }}/4)
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 block text-[11px]">Khách hàng</span>
                            <strong class="text-slate-800 dark:text-white">{{ $lookupResult->customer_name }}</strong>
                            <div class="font-mono text-slate-500">{{ substr($lookupResult->customer_phone, 0, 3) . '****' . substr($lookupResult->customer_phone, -3) }}</div>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Thiết bị bảo hành</span>
                            <strong class="text-slate-800 dark:text-white">{{ $lookupResult->product_name }}</strong>
                            @if($lookupResult->serial_number)
                                <div class="font-mono text-slate-500 text-[10px]">S/N: {{ $lookupResult->serial_number }}</div>
                            @endif
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Ngày tiếp nhận hồ sơ</span>
                            <strong class="text-slate-800 dark:text-white">{{ $lookupResult->created_at->format('d/m/Y H:i') }}</strong>
                        </div>
                    </div>

                    <div class="p-3.5 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-700/60 text-xs">
                        <span class="font-bold text-slate-700 dark:text-slate-200 block mb-1">Hiện tượng lỗi:</span>
                        <p class="text-slate-600 dark:text-slate-300 leading-relaxed">{{ $lookupResult->issue_description }}</p>
                    </div>

                    @if($lookupResult->resolution || $lookupResult->technician_notes)
                        <div class="p-3.5 bg-sky-50/50 dark:bg-sky-950/30 rounded-xl border border-sky-100 dark:border-sky-800/40 text-xs space-y-1">
                            @if($lookupResult->resolution)
                                <div><strong class="text-sky-900 dark:text-sky-300">Phương án xử lý:</strong> <span class="text-slate-700 dark:text-slate-200">{{ $lookupResult->resolution }}</span></div>
                            @endif
                            @if($lookupResult->technician_notes)
                                <div><strong class="text-sky-900 dark:text-sky-300">Ghi chú kỹ thuật:</strong> <span class="text-slate-700 dark:text-slate-200">{{ $lookupResult->technician_notes }}</span></div>
                            @endif
                        </div>
                    @endif
                </div>
            @elseif(request('lookup_code') || request('lookup_phone'))
                <div class="mt-6 p-4 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-300 rounded-2xl text-xs font-semibold flex items-center gap-2">
                    <span>⚠️ Không tìm thấy hồ sơ bảo hành phù hợp với từ khóa tra cứu. Quý khách vui lòng kiểm tra lại Mã số hoặc Số điện thoại.</span>
                </div>
            @endif
        </div>


        <!-- ================= BIỂU MẪU ĐĂNG KÝ BẢO HÀNH TRỰC TUYẾN ================= -->
        <div id="gui-yeu-cau-bao-hanh" class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-6 sm:p-10 shadow-sm mb-12 relative overflow-hidden">
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-orange-500/5 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-3xl mb-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-orange-100 dark:bg-orange-500/20 text-orange-600 dark:text-orange-400 mb-2 border border-orange-200 dark:border-orange-500/30">
                    📝 TIẾP NHẬN BẢO HÀNH ONLINE
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-2">
                    Biểu Mẫu Nhận Thông Tin Bảo Hành Thiết Bị
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Quý khách vui lòng điền thông tin bên dưới để đăng ký xử lý bảo hành. Sau khi gửi, hệ thống sẽ cấp <strong>Mã hồ sơ bảo hành</strong> và kỹ thuật viên GiaDụngPro sẽ liên hệ điều phối bưu tá thu gom máy tận nhà.
                </p>
            </div>

            <!-- Flash success message if claim just created -->
            @if(session('success'))
                <div class="mb-8 p-5 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 rounded-2xl text-xs sm:text-sm font-semibold space-y-2">
                    <div class="flex items-center gap-2 font-bold text-sm">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    @if(session('warranty_success_code'))
                        <div class="pt-2 border-t border-emerald-200/60 dark:border-emerald-800/60 flex items-center justify-between">
                            <span>Mã hồ sơ bảo hành của quý khách: <strong class="font-mono text-base text-orange-600">{{ session('warranty_success_code') }}</strong></span>
                            <a href="#tra-cuu-bao-hanh" class="text-sky-600 underline font-bold">Xem tiến trình tra cứu</a>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Quick pick from user's purchased orders if logged in -->
            @if(isset($userOrders) && $userOrders->count() > 0)
                <div class="mb-6 p-4 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-100 dark:border-slate-700/60">
                    <div class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 flex items-center gap-1.5">
                        <span>⚡</span> Chọn nhanh sản phẩm từ đơn hàng của bạn:
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($userOrders as $uOrder)
                            @foreach($uOrder->items as $oItem)
                                <button type="button" 
                                    onclick="autoFillProduct('{{ addslashes($oItem->product ? $oItem->product->name : 'Sản phẩm') }}', '{{ $uOrder->order_code }}')"
                                    class="px-3 py-1.5 bg-white dark:bg-slate-700 hover:bg-orange-50 hover:border-orange-300 border border-slate-200 dark:border-slate-600 rounded-xl text-[11px] font-semibold text-slate-700 dark:text-slate-200 transition-all flex items-center gap-1.5 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                                    <span>{{ Str::limit($oItem->product ? $oItem->product->name : 'Thiết bị', 30) }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">({{ $uOrder->order_code }})</span>
                                </button>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- The Claim Form -->
            <form action="{{ route('warranty.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-xs sm:text-sm">
                    <!-- Họ và tên -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Họ và tên quý khách <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="customer_name" required
                            value="{{ old('customer_name', auth()->check() ? auth()->user()->name : '') }}"
                            placeholder="VD: Nguyễn Văn An"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 text-slate-900 dark:text-white">
                        @error('customer_name')
                            <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Số điện thoại -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Số điện thoại liên hệ <span class="text-rose-500">*</span>
                        </label>
                        <input type="tel" name="customer_phone" required
                            value="{{ old('customer_phone', auth()->check() ? auth()->user()->phone : '') }}"
                            placeholder="VD: 0912345678 (Số đặt mua hàng)"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 text-slate-900 dark:text-white font-mono">
                        @error('customer_phone')
                            <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Email nhận kết quả (không bắt buộc)
                        </label>
                        <input type="email" name="customer_email"
                            value="{{ old('customer_email', auth()->check() ? auth()->user()->email : '') }}"
                            placeholder="VD: an.nguyen@gmail.com"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 text-slate-900 dark:text-white font-mono">
                    </div>

                    <!-- Địa chỉ lấy máy -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Địa chỉ bưu tá thu gom tận nhà <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="customer_address" required
                            value="{{ old('customer_address', auth()->check() ? auth()->user()->address : '') }}"
                            placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/TP"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 text-slate-900 dark:text-white">
                        @error('customer_address')
                            <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tên thiết bị / sản phẩm -->
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Tên sản phẩm / Thiết bị cần bảo hành <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="warranty_product_name" name="product_name" required
                            value="{{ old('product_name') }}"
                            placeholder="VD: Máy xay sinh tố Philips HR2223/00 hoặc Nồi cơm điện tử Tefal..."
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 text-slate-900 dark:text-white">
                        @error('product_name')
                            <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Mã đơn hàng -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Mã đơn hàng (nếu có)
                        </label>
                        <input type="text" id="warranty_order_code" name="order_code"
                            value="{{ old('order_code') }}"
                            placeholder="VD: ORD-202610-..."
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 text-slate-900 dark:text-white font-mono">
                    </div>

                    <!-- Số Serial máy -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Số Serial / S/N trên thân máy (nếu thấy)
                        </label>
                        <input type="text" name="serial_number"
                            value="{{ old('serial_number') }}"
                            placeholder="VD: PH-HR2223-XXXX"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 text-slate-900 dark:text-white font-mono">
                    </div>

                    <!-- Ngày mua -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Ngày mua hàng ước tính
                        </label>
                        <input type="date" name="purchase_date"
                            value="{{ old('purchase_date') }}"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 text-slate-900 dark:text-white">
                    </div>
                </div>

                <!-- Mô tả sự cố -->
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5 text-xs sm:text-sm">
                        Mô tả chi tiết hiện tượng lỗi / sự cố của máy <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="issue_description" rows="4" required
                        placeholder="Quý khách vui lòng mô tả càng chi tiết càng tốt: máy không vào điện, phát tiếng kêu lạ, bốc mùi khét, chảy nước, hiển thị mã lỗi (VD: E1, E4)..."
                        class="w-full p-4 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 text-slate-900 dark:text-white text-xs sm:text-sm leading-relaxed">{{ old('issue_description') }}</textarea>
                    @error('issue_description')
                        <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Cam kết & Nút Submit -->
                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="text-xs text-slate-500 dark:text-slate-400">
                        🔒 Thông tin được bảo mật theo chính sách bảo hành điện tử GiaDụngPro.
                    </div>
                    <button type="submit" class="px-8 py-3.5 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-extrabold text-xs sm:text-sm rounded-2xl shadow-xl shadow-orange-500/25 transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>GỬI YÊU CẦU BẢO HÀNH NGAY</span>
                    </button>
                </div>
            </form>
        </div>

        <script>
            function autoFillProduct(productName, orderCode) {
                const prodInput = document.getElementById('warranty_product_name');
                const orderInput = document.getElementById('warranty_order_code');
                if (prodInput) prodInput.value = productName;
                if (orderInput) orderInput.value = orderCode;
                prodInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                prodInput.classList.add('ring-2', 'ring-orange-500');
                setTimeout(() => prodInput.classList.remove('ring-2', 'ring-orange-500'), 1500);
            }
        </script>


        <!-- ================= SECTION 2: ĐIỀU KIỆN ÁP DỤNG & TỪ CHỐI ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            
            <!-- CỘT TRÁI: ĐƯỢC BẢO HÀNH MIỄN PHÍ -->
            <div class="bg-white dark:bg-slate-900 border border-emerald-200/80 dark:border-emerald-800/60 rounded-3xl p-6 sm:p-8 shadow-sm">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl font-bold">
                        ✓
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Điều Kiện Bảo Hành Miễn Phí</h3>
                        <p class="text-xs text-slate-400">Được tiếp nhận xử lý 100% không phát sinh chi phí</p>
                    </div>
                </div>

                <ul class="space-y-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                    <li class="flex items-start gap-3">
                        <span class="text-emerald-500 font-bold shrink-0 mt-0.5">✔</span>
                        <span><strong>Còn hạn bảo hành:</strong> Sản phẩm còn trong thời hạn 12 - 24 tháng tính từ ngày giao hàng thành công trên hệ thống.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-emerald-500 font-bold shrink-0 mt-0.5">✔</span>
                        <span><strong>Xác thực điện tử:</strong> Số điện thoại mua hàng hoặc mã đơn hàng trùng khớp với dữ liệu trên hệ thống bảo hành điện tử.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-emerald-500 font-bold shrink-0 mt-0.5">✔</span>
                        <span><strong>Tem niêm phong nguyên vẹn:</strong> Tem chống hàng giả, tem bảo hành và mã vạch Serial Number trên thân máy không bị rách rời, tẩy xóa hay cạo sửa.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-emerald-500 font-bold shrink-0 mt-0.5">✔</span>
                        <span><strong>Lỗi kỹ thuật nhà sản xuất:</strong> Hư hỏng do linh kiện bên trong (máy không vào điện, không nóng, chập mạch điều khiển, hỏng rơ-le nhiệt, motor ngừng chạy).</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-emerald-500 font-bold shrink-0 mt-0.5">✔</span>
                        <span><strong>Đặc quyền đổi mới:</strong> Đầy đủ hộp và phụ kiện nếu yêu cầu <strong>1 Đổi 1 trong 30 ngày đầu</strong>.</span>
                    </li>
                </ul>
            </div>

            <!-- CỘT PHẢI: TRƯỜNG HỢP TỪ CHỐI BẢO HÀNH -->
            <div class="bg-white dark:bg-slate-900 border border-rose-200/80 dark:border-rose-800/60 rounded-3xl p-6 sm:p-8 shadow-sm">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-10 h-10 rounded-2xl bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center text-xl font-bold">
                        ✕
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Trường Hợp Bị Từ Chối Bảo Hành</h3>
                        <p class="text-xs text-slate-400">Áp dụng sửa chữa dịch vụ có tính phí linh kiện ưu đãi</p>
                    </div>
                </div>

                <ul class="space-y-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                    <li class="flex items-start gap-3">
                        <span class="text-rose-500 font-bold shrink-0 mt-0.5">✖</span>
                        <span><strong>Hết hạn bảo hành:</strong> Thiết bị đã quá thời gian bảo hành quy định trên hệ thống điện tử.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-rose-500 font-bold shrink-0 mt-0.5">✖</span>
                        <span><strong>Tác động ngoại lực:</strong> Sản phẩm bị nứt, vỡ, móp méo, biến dạng do va đập, rơi rớt trong quá trình sử dụng.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-rose-500 font-bold shrink-0 mt-0.5">✖</span>
                        <span><strong>Vào nước & Côn trùng:</strong> Ngấm nước vào bo mạch điều khiển, oxi hóa do môi trường ẩm thấp hoặc bị côn trùng, chuột bọ chui vào cắn đứt dây.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-rose-500 font-bold shrink-0 mt-0.5">✖</span>
                        <span><strong>Cắm sai nguồn điện:</strong> Cắm nhầm điện áp (220V vào máy 110V), chập cháy do nguồn điện gia đình không ổn định hoặc sét đánh.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-rose-500 font-bold shrink-0 mt-0.5">✖</span>
                        <span><strong>Tự ý tháo dỡ:</strong> Sản phẩm đã bị can thiệp, mở ốc vít, sửa chữa tại các cơ sở bên ngoài không thuộc ủy quyền của GiaDụngPro.</span>
                    </li>
                </ul>
            </div>

        </div>


        <!-- ================= SECTION 3: CHÍNH SÁCH CƯỚC VẬN CHUYỂN ================= -->
        <div class="bg-gradient-to-r from-orange-500/10 via-amber-500/10 to-orange-500/10 border border-orange-200 dark:border-orange-500/30 rounded-3xl p-6 sm:p-8 mb-12">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="space-y-2">
                    <span class="px-3 py-1 bg-orange-500 text-white text-xs font-bold rounded-full uppercase tracking-wider inline-block">
                        Chính sách cước phí vận chuyển
                    </span>
                    <h3 class="text-xl font-extrabold text-slate-900 dark:text-white">
                        Hỗ Trợ Tối Đa Chi Phí Vận Chuyển Toàn Quốc
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                        • <strong>Trong 30 ngày đầu:</strong> GiaDụngPro chịu <strong>100% chi phí vận chuyển 2 chiều</strong> (nhận hàng đi và gửi hàng về tận nhà).<br>
                        • <strong>Từ tháng thứ 2 trở đi:</strong> Quý khách chỉ thanh toán cước gửi máy đi, GiaDụngPro <strong>miễn phí hoàn toàn cước gửi trả hàng</strong> sau khi bảo hành xong.
                    </p>
                </div>

                <div class="shrink-0 flex items-center gap-3">
                    <a href="tel:19008899" class="px-5 py-3.5 bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-xs sm:text-sm rounded-2xl shadow-lg shadow-orange-500/20 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span>Hotline 1900 8899</span>
                    </a>
                </div>
            </div>
        </div>


        <!-- ================= SECTION 4: THÔNG TIN TRUNG TÂM BẢO HÀNH ================= -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-6 sm:p-10 shadow-sm">
            <h3 class="text-xl font-extrabold text-slate-900 dark:text-white mb-6 pb-4 border-b border-slate-100 dark:border-slate-800 flex items-center gap-2">
                <span>📍</span> Hệ Thống Trạm Tiếp Nhận Bảo Hành Chính Hãng
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs sm:text-sm">
                <!-- Miền Bắc -->
                <div class="p-5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-100 dark:border-slate-700/60 space-y-3">
                    <div class="flex items-center gap-2 font-extrabold text-sm text-slate-900 dark:text-white">
                        <span class="w-3 h-3 rounded-full bg-orange-500"></span>
                        <span>Trụ Sở Miền Bắc (Hà Nội)</span>
                    </div>
                    <p class="text-slate-600 dark:text-slate-300">
                        <strong>Địa chỉ:</strong> Số 10 Cầu Giấy, Phường Quan Hoa, Quận Cầu Giấy, TP. Hà Nội.
                    </p>
                    <p class="text-slate-600 dark:text-slate-300">
                        <strong>Hotline tiếp nhận:</strong> <span class="font-bold text-orange-600">0987 654 321</span>
                    </p>
                    <p class="text-slate-600 dark:text-slate-300">
                        <strong>Thời gian làm việc:</strong> Thứ 2 - Thứ 7 (08:00 - 17:30)
                    </p>
                </div>

                <!-- Miền Nam -->
                <div class="p-5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-100 dark:border-slate-700/60 space-y-3">
                    <div class="flex items-center gap-2 font-extrabold text-sm text-slate-900 dark:text-white">
                        <span class="w-3 h-3 rounded-full bg-[#0284c7]"></span>
                        <span>Chi Nhánh Miền Nam (TP. Hồ Chí Minh)</span>
                    </div>
                    <p class="text-slate-600 dark:text-slate-300">
                        <strong>Địa chỉ:</strong> Số 20 Trần Hưng Đạo, Phường Phạm Ngũ Lão, Quận 1, TP. Hồ Chí Minh.
                    </p>
                    <p class="text-slate-600 dark:text-slate-300">
                        <strong>Hotline tiếp nhận:</strong> <span class="font-bold text-orange-600">0977 654 322</span>
                    </p>
                    <p class="text-slate-600 dark:text-slate-300">
                        <strong>Thời gian làm việc:</strong> Thứ 2 - Thứ 7 (08:00 - 17:30)
                    </p>
                </div>
            </div>

            <!-- Email & Support info -->
            <div class="mt-6 p-4 bg-slate-100 dark:bg-slate-800 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-600 dark:text-slate-300">
                <div>
                    Email phòng bảo hành: <strong class="text-slate-900 dark:text-white font-mono">baohanh@giadung.com</strong> | Email CSKH: <strong class="text-slate-900 dark:text-white font-mono">cskh@giadung.com</strong>
                </div>
                <div class="font-bold text-orange-600">
                    Hỗ trợ tư vấn online 24/7 qua Chatbot & Livechat
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
