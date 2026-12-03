@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng - GiaDụngPro')

@section('content')
    <div id="admin-panel-wrapper" class="mt-6 bg-white border border-slate-200 rounded-3xl shadow-xs text-left transition-all duration-300 relative">
        <!-- Sticky Header & Filter Bar (Chuyển đổi từ cố định sang chuyển động theo cuộn chuột) -->
        <div id="admin-sticky-bar" class="sticky top-0 z-20 bg-white border-b border-slate-100 p-6 rounded-t-3xl transition-all duration-300">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="font-bold text-slate-800 text-lg">Danh sách đơn hàng</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Theo dõi trạng thái giao hàng, thanh toán và xử lý đơn</p>
                </div>
                <!-- Scroll to top button (Tự động hiển thị khi navbar chuyển động) -->
                <button type="button" id="sticky-scroll-top-btn" class="opacity-0 pointer-events-none scale-90 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all flex items-center gap-1.5 shadow-2xs self-end sm:self-auto" title="Cuộn lên đầu trang">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                    <span class="hidden md:inline">Lên đầu</span>
                </button>
            </div>

            @php
                $currentUser = auth()->user();
                $isShipper = $currentUser && $currentUser->isShipper();
                if ($isShipper) {
                    $cashHolding = $currentUser->current_cash_on_hand;
                    $codLimit = $currentUser->effective_cod_limit;
                    $remaining = $currentUser->cod_remaining_limit;
                    $pct = $codLimit > 0 ? min(100, round(($cashHolding / $codLimit) * 100)) : 0;
                    $isBlocked = $currentUser->isCodLimitExceeded();
                }
            @endphp

            @if($isShipper)
                <!-- LỚP 2: DASHBOARD KIỂM SOÁT HẠN MỨC COD CHO SHIPPER -->
                <div class="mt-4 p-5 rounded-2xl border {{ $isBlocked ? 'bg-red-50/80 border-red-300' : ($pct >= 70 ? 'bg-amber-50/70 border-amber-300' : 'bg-slate-50 border-slate-200') }} transition-all">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-extrabold uppercase tracking-wider {{ $isBlocked ? 'text-red-700' : 'text-slate-800' }}">
                                    🛡️ Hạn mức thu tiền mặt COD trong ca
                                </span>
                                @if($isBlocked)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-red-600 text-white animate-pulse">
                                        ĐÃ CHẠM HẠN MỨC (KHÓA NHẬN ĐƠN)
                                    </span>
                                @elseif($pct >= 70)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white">
                                        Sắp chạm ngưỡng ({{ $pct }}%)
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-600 text-white">
                                        An toàn ({{ $pct }}%)
                                    </span>
                                @endif
                            </div>
                            <p class="text-[11px] {{ $isBlocked ? 'text-red-600 font-semibold' : 'text-slate-500' }}">
                                {{ $isBlocked ? 'Bạn đang giữ vượt mức tiền mặt cho phép. Vui lòng lập bảng kê nộp COD về shop để mở lại quyền nhận đơn!' : 'Kiểm soát số tiền mặt COD bạn đang giữ để tránh rủi ro thất thoát trong ca giao hàng.' }}
                            </p>
                        </div>

                        <!-- Thao tác nộp COD -->
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <a href="{{ route('admin.cod-remittances.create') }}" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5">
                                <span>💵</span>
                                <span>Nộp tiền COD / Chốt ca</span>
                            </a>
                            <a href="{{ route('admin.cod-remittances.index') }}" class="px-3 py-2 bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs rounded-xl border border-slate-200 transition">
                                Lịch sử nộp
                            </a>
                        </div>
                    </div>

                    <!-- Chỉ số hạn mức & Thanh tiến trình % -->
                    <div class="mt-4 pt-3 border-t {{ $isBlocked ? 'border-red-200' : 'border-slate-200' }}">
                        <div class="grid grid-cols-3 gap-3 text-center sm:text-left mb-2">
                            <div>
                                <span class="text-[10px] text-slate-400 block font-semibold">Tiền mặt đang giữ:</span>
                                <span class="text-sm sm:text-base font-extrabold {{ $isBlocked ? 'text-red-600' : 'text-orange-600' }}">
                                    {{ number_format($cashHolding, 0, ',', '.') }} ₫
                                </span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block font-semibold">Hạn mức được cấp:</span>
                                <span class="text-sm sm:text-base font-extrabold text-slate-800">
                                    {{ number_format($codLimit, 0, ',', '.') }} ₫
                                </span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block font-semibold">Hạn mức còn lại:</span>
                                <span class="text-sm sm:text-base font-extrabold {{ $remaining <= 0 ? 'text-red-500' : 'text-emerald-600' }}">
                                    {{ number_format($remaining, 0, ',', '.') }} ₫
                                </span>
                            </div>
                        </div>

                        <!-- Thanh đo % hạn mức -->
                        <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 {{ $isBlocked ? 'bg-red-500' : ($pct >= 70 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Tabs lọc đơn cho Shipper -->
                <div class="flex items-center gap-2 mt-4 border-b border-slate-100 pb-2 overflow-x-auto">
                    <a href="{{ route('admin.orders.index', array_merge(request()->query(), ['tab' => 'all'])) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ ($tab ?? 'all') === 'all' ? 'bg-orange-500 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        📦 Tất cả đơn hàng
                    </a>
                    <a href="{{ route('admin.orders.index', array_merge(request()->query(), ['tab' => 'my_orders'])) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ ($tab ?? '') === 'my_orders' ? 'bg-orange-500 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        🚚 Đơn của tôi
                    </a>
                    <a href="{{ route('admin.orders.index', array_merge(request()->query(), ['tab' => 'available'])) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ ($tab ?? '') === 'available' ? 'bg-orange-500 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        ⚡ Đơn chờ nhận giao
                    </a>
                </div>
            @endif

            <!-- Filters bar -->
            <form action="{{ route('admin.orders.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100 mt-4">
                <input type="hidden" name="tab" value="{{ $tab ?? 'all' }}">
                <!-- Search -->
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm mã đơn, tên, số điện thoại..."
                        autocomplete="off"
                        class="w-full pl-9 pr-9 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 transition-all">
                    <div class="absolute left-3 top-2.5 text-slate-400 pointer-events-none">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <div class="admin-search-right-controls absolute right-2.5 top-2.5 flex items-center gap-1.5 z-10">
                        <svg class="admin-search-spinner w-3.5 h-3.5 text-orange-500 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <button type="button" class="admin-search-clear text-slate-400 hover:text-slate-600 focus:outline-none {{ request('q') ? '' : 'hidden' }}" title="Xóa tìm kiếm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <select name="status" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-orange-500">
                        <option value="">Tất cả trạng thái đơn</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                        <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Đang chuẩn bị hàng</option>
                        <option value="shipping" {{ request('status') === 'shipping' ? 'selected' : '' }}>Đang giao hàng</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                </div>

                <!-- Action buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="flex-grow py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg transition-all shadow-xs">
                        Lọc đơn hàng
                    </button>
                    <a href="{{ route('admin.orders.index') }}" class="py-2 px-4 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-lg transition-all text-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Orders Table & Pagination Container -->
        <div id="adminTableContainer" class="p-6 space-y-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs text-slate-700">
                    <thead class="bg-slate-50/95 backdrop-blur-xs shadow-2xs">
                        <tr class="border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase">
                            <th class="p-4 whitespace-nowrap">Mã đơn hàng</th>
                            <th class="p-4 whitespace-nowrap">Ngày đặt</th>
                            <th class="p-4 whitespace-nowrap">Khách hàng</th>
                            <th class="p-4 whitespace-nowrap">Người nhận</th>
                            <th class="p-4 text-right whitespace-nowrap">Tổng thanh toán</th>
                            <th class="p-4 text-center whitespace-nowrap w-24">Thanh toán</th>
                            <th class="p-4 text-center whitespace-nowrap w-24">Trạng thái đơn</th>
                            <th class="p-4 text-center whitespace-nowrap w-20">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($orders as $order)
                            <tr class="hover:bg-slate-50/50">
                                <!-- Code -->
                                <td class="p-4 font-bold text-slate-900 whitespace-nowrap">
                                    <div>{{ $order->order_code }}</div>
                                    @if($order->shipper)
                                        <div class="text-[10px] text-sky-700 font-bold flex items-center gap-1 mt-0.5" title="Shipper phụ trách: {{ $order->shipper->name }}">
                                            <span>🚚</span>
                                            <span>{{ $order->shipper->name }}</span>
                                        </div>
                                    @endif
                                </td>
                                <!-- Date -->
                                <td class="p-4 text-slate-400 whitespace-nowrap">{{ $order->created_at->format('H:i d/m/Y') }}</td>
                                <!-- Customer -->
                                <td class="p-4">
                                    <div class="font-bold text-slate-800 truncate max-w-[150px]" title="{{ $order->user->name ?? 'Khách vãng lai' }}">{{ $order->user->name ?? 'Khách vãng lai' }}</div>
                                    <div class="text-[10px] text-slate-400 font-semibold truncate max-w-[150px]">{{ $order->user->email ?? '-' }}</div>
                                </td>
                                <!-- Receiver -->
                                <td class="p-4">
                                    <div class="font-medium text-slate-800 truncate max-w-[140px]" title="{{ $order->receiver_name }}">{{ $order->receiver_name }}</div>
                                    <div class="text-[10px] text-slate-400 font-semibold">{{ $order->receiver_phone }}</div>
                                </td>
                                <!-- Total -->
                                <td class="p-4 text-right font-extrabold text-slate-900 whitespace-nowrap">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                                <!-- Payment Status -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    <div class="inline-flex flex-col items-center gap-1">
                                        @if($order->payment_status === 'paid')
                                            <div class="relative group/tip inline-flex items-center justify-center">
                                                <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help" title="Đã thanh toán">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                </span>
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                    <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">Đã thanh toán</span>
                                                    <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                                </div>
                                            </div>
                                        @elseif($order->payment_status === 'failed')
                                            <div class="relative group/tip inline-flex items-center justify-center">
                                                <span class="w-7 h-7 rounded-full bg-rose-100 text-rose-700 border border-rose-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help" title="Thanh toán thất bại">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                </span>
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                    <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">Thất bại</span>
                                                    <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                                </div>
                                            </div>
                                        @elseif($order->payment_status === 'refunded')
                                            <div class="relative group/tip inline-flex items-center justify-center">
                                                <span class="w-7 h-7 rounded-full bg-purple-100 text-purple-700 border border-purple-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help" title="Đã hoàn tiền">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                                                </span>
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                    <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">Đã hoàn tiền</span>
                                                    <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="relative group/tip inline-flex items-center justify-center">
                                                <span class="w-7 h-7 rounded-full bg-amber-100 text-amber-700 border border-amber-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help" title="Chưa thanh toán">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                </span>
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                    <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">Chưa thanh toán</span>
                                                    <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                                </div>
                                            </div>
                                        @endif
                                        <span class="text-[9px] font-mono px-1.5 py-0.2 rounded bg-slate-100 text-slate-500 font-bold border border-slate-200">
                                            {{ $order->payment_method === 'payos' ? 'PayOS' : ($order->payment_method === 'cod' ? 'COD' : ($order->payment_method === 'bank_transfer' ? 'VietQR' : strtoupper($order->payment_method))) }}
                                        </span>
                                    </div>
                                </td>
                                <!-- Order Status -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    @if($order->order_status === 'completed')
                                        <div class="relative group/tip inline-flex items-center justify-center">
                                            <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help" title="Hoàn thành">
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l5-5z" clip-rule="evenodd"></path></svg>
                                            </span>
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">Hoàn thành</span>
                                                <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                            </div>
                                        </div>
                                    @elseif($order->order_status === 'cancelled')
                                        <div class="relative group/tip inline-flex items-center justify-center">
                                            <span class="w-7 h-7 rounded-full bg-rose-100 text-rose-700 border border-rose-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help" title="Đã hủy">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </span>
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">Đã hủy</span>
                                                <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                            </div>
                                        </div>
                                    @elseif($order->order_status === 'pending')
                                        <div class="relative group/tip inline-flex items-center justify-center">
                                            <span class="w-7 h-7 rounded-full bg-amber-100 text-amber-700 border border-amber-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help animate-pulse" title="Chờ xác nhận">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </span>
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">Chờ xác nhận</span>
                                                <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                            </div>
                                        </div>
                                    @elseif($order->order_status === 'confirmed')
                                        <div class="relative group/tip inline-flex items-center justify-center">
                                            <span class="w-7 h-7 rounded-full bg-sky-100 text-sky-700 border border-sky-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help" title="Đã xác nhận">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </span>
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">Đã xác nhận</span>
                                                <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                            </div>
                                        </div>
                                    @elseif($order->order_status === 'processing')
                                        <div class="relative group/tip inline-flex items-center justify-center">
                                            <span class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 border border-indigo-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help" title="Đang chuẩn bị hàng">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                            </span>
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">Đang chuẩn bị</span>
                                                <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                            </div>
                                        </div>
                                    @elseif($order->order_status === 'shipping')
                                        <div class="relative group/tip inline-flex items-center justify-center">
                                            <span class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 border border-blue-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help" title="Đang giao hàng">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                                            </span>
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">Đang giao hàng</span>
                                                <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="relative group/tip inline-flex items-center justify-center">
                                            <span class="w-7 h-7 rounded-full bg-slate-100 text-slate-700 border border-slate-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform cursor-help" title="{{ $order->order_status }}">
                                                <span class="text-[10px] font-bold uppercase">{{ substr($order->order_status, 0, 1) }}</span>
                                            </span>
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/tip:flex flex-col items-center pointer-events-none z-30">
                                                <span class="px-2 py-0.5 text-[10px] font-bold text-white whitespace-nowrap bg-slate-900 rounded-md shadow-md">{{ $order->order_status }}</span>
                                                <div class="w-1.5 h-1.5 -mt-0.5 rotate-45 bg-slate-900"></div>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                                <!-- Action Link & Quick Delivery Action -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        @if($currentUser && $currentUser->isShipper())
                                            @if(in_array($order->order_status, ['confirmed', 'processing']) && empty($order->shipper_id))
                                                <form action="{{ route('admin.orders.assign-to-me', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Bạn muốn nhận giao đơn hàng {{ $order->order_code }}?')">
                                                    @csrf
                                                    <button type="submit" class="px-2.5 py-1 bg-sky-600 hover:bg-sky-700 text-white font-bold text-[11px] rounded-lg shadow-2xs transition {{ $isBlocked ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $isBlocked ? 'disabled title="Đã chạm hạn mức COD"' : '' }}>
                                                        ⚡ Nhận đơn
                                                    </button>
                                                </form>
                                            @elseif($order->order_status === 'shipping' && ($order->shipper_id === $currentUser->id || empty($order->shipper_id)))
                                                <button type="button" onclick="openDeliveryModal({{ $order->id }}, '{{ $order->order_code }}', {{ (int)$order->total_amount }}, '{{ $order->payment_method }}', '{{ $order->payment_status }}')" class="px-2.5 py-1 bg-orange-500 hover:bg-orange-600 text-white font-bold text-[11px] rounded-lg shadow-2xs transition flex items-center gap-1">
                                                    <span>🚚</span>
                                                    <span>Thu COD</span>
                                                </button>
                                            @endif
                                        @endif

                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="px-2.5 py-1 bg-slate-100 hover:bg-orange-50 text-slate-700 hover:text-orange-500 font-bold text-[11px] rounded-lg transition-all">
                                            Chi tiết
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                        <p class="font-semibold text-slate-600">Không tìm thấy đơn hàng nào phù hợp.</p>
                                        <p class="text-xs text-slate-400">Thử tìm với từ khóa khác hoặc bấm Reset để xem tất cả đơn.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div>
                {{ $orders->links() }}
            </div>
        </div>
    </div>

    <!-- MODAL GIAO HÀNG & THU COD (LỚP 1: VIETQR PAYOS HOẶC TIỀN MẶT) -->
    <div id="deliveryModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl space-y-5 animate-in fade-in zoom-in duration-200">
            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600 block">Xác nhận giao hàng tại điểm</span>
                    <h3 class="font-bold text-slate-900 text-base" id="modalOrderTitle">Đơn hàng</h3>
                </div>
                <button type="button" onclick="closeDeliveryModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold">
                    ✕
                </button>
            </div>

            <!-- Tổng tiền thu -->
            <div class="p-4 bg-orange-50/70 border border-orange-200 rounded-2xl flex items-center justify-between">
                <div>
                    <span class="text-xs text-orange-800 font-semibold block">Số tiền cần thu COD:</span>
                    <span class="text-2xl font-black text-orange-600" id="modalOrderAmount">0 ₫</span>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-xl bg-orange-100 text-orange-800 font-bold">
                    Thanh toán COD
                </span>
            </div>

            <!-- Tabs chọn hình thức thu -->
            <div class="grid grid-cols-2 gap-2 bg-slate-100 p-1 rounded-2xl">
                <button type="button" id="tabPayOSBtn" onclick="switchDeliveryTab('payos')" class="py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 bg-white text-slate-900 shadow-2xs">
                    <span>📱</span>
                    <span>Khách quét VietQR PayOS</span>
                </button>
                <button type="button" id="tabCashBtn" onclick="switchDeliveryTab('cash')" class="py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900">
                    <span>💵</span>
                    <span>Thu tiền mặt COD</span>
                </button>
            </div>

            <!-- Tab Content 1: Khách quét VietQR PayOS (Tiền về thẳng Shop) -->
            <div id="contentPayOS" class="space-y-4">
                <div class="p-4 bg-sky-50/80 border border-sky-100 rounded-2xl text-center space-y-2">
                    <p class="text-xs text-sky-900 font-medium">
                        Khách dùng ứng dụng ngân hàng quét mã dưới đây để chuyển thẳng về tài khoản Shop:
                    </p>
                    <div id="qrLoading" class="py-8 flex flex-col items-center justify-center gap-2">
                        <div class="w-8 h-8 border-3 border-orange-500 border-t-transparent rounded-full animate-spin"></div>
                        <span class="text-xs text-slate-400">Đang sinh mã VietQR PayOS...</span>
                    </div>
                    <div id="qrContainer" class="hidden flex flex-col items-center justify-center">
                        <img id="qrImage" src="" alt="Mã VietQR PayOS" class="w-56 h-auto rounded-xl shadow-xs border border-white">
                        <span class="text-[11px] text-slate-500 font-mono mt-2" id="qrDescText">Nội dung CK tự động</span>
                    </div>
                </div>

                <form id="payosConfirmForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="payment_type" value="payos">
                    <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                        <span>✓ Khách đã quét VietQR thành công</span>
                    </button>
                </form>
                <p class="text-[10px] text-slate-400 text-center italic">
                    * Tiền vào thẳng tài khoản ngân hàng Shop, KHÔNG tính vào nợ giữ tiền của Shipper.
                </p>
            </div>

            <!-- Tab Content 2: Thu tiền mặt COD -->
            <div id="contentCash" class="hidden space-y-4">
                <div class="p-4 bg-amber-50/80 border border-amber-200 rounded-2xl space-y-2">
                    <div class="flex items-start gap-2">
                        <span class="text-lg">⚠️</span>
                        <div class="text-xs text-amber-900 leading-relaxed">
                            <strong>Lưu ý về hạn mức:</strong><br>
                            Số tiền mặt này sẽ được cộng vào <strong>Công nợ giữ tiền trong ca</strong> của bạn. Cuối ca bạn cần tạo bảng kê nộp lại về shop để giải phóng hạn mức.
                        </div>
                    </div>
                </div>

                <form id="cashConfirmForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="payment_type" value="cash">
                    <button type="submit" class="w-full py-3 bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                        <span>💵 Xác nhận: Đã thu đủ tiền mặt COD</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentOrderId = null;

        function openDeliveryModal(orderId, orderCode, totalAmount, paymentMethod, paymentStatus) {
            currentOrderId = orderId;
            document.getElementById('modalOrderTitle').textContent = 'Đơn hàng ' + orderCode;
            document.getElementById('modalOrderAmount').textContent = new Intl.NumberFormat('vi-VN').format(totalAmount) + ' ₫';
            
            const payosForm = document.getElementById('payosConfirmForm');
            const cashForm = document.getElementById('cashConfirmForm');
            const url = "{{ url('admin/orders') }}/" + orderId + "/confirm-delivery";
            payosForm.action = url;
            cashForm.action = url;

            switchDeliveryTab('payos');
            document.getElementById('deliveryModal').classList.remove('hidden');

            // Load QR Code via AJAX
            document.getElementById('qrLoading').classList.remove('hidden');
            document.getElementById('qrContainer').classList.add('hidden');

            fetch("{{ url('admin/orders') }}/" + orderId + "/delivery-qr")
                .then(res => res.json())
                .then(data => {
                    document.getElementById('qrLoading').classList.add('hidden');
                    if (data.success && data.qr_url) {
                        document.getElementById('qrImage').src = data.qr_url;
                        document.getElementById('qrDescText').textContent = 'Cú pháp: DH ' + data.order_code;
                        document.getElementById('qrContainer').classList.remove('hidden');
                    }
                })
                .catch(err => {
                    document.getElementById('qrLoading').classList.add('hidden');
                    console.error(err);
                });
        }

        function closeDeliveryModal() {
            document.getElementById('deliveryModal').classList.add('hidden');
        }

        function switchDeliveryTab(tab) {
            const tabPayOSBtn = document.getElementById('tabPayOSBtn');
            const tabCashBtn = document.getElementById('tabCashBtn');
            const contentPayOS = document.getElementById('contentPayOS');
            const contentCash = document.getElementById('contentCash');

            if (tab === 'payos') {
                tabPayOSBtn.className = "py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 bg-white text-slate-900 shadow-2xs";
                tabCashBtn.className = "py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900";
                contentPayOS.classList.remove('hidden');
                contentCash.classList.add('hidden');
            } else {
                tabCashBtn.className = "py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 bg-white text-slate-900 shadow-2xs";
                tabPayOSBtn.className = "py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900";
                contentCash.classList.remove('hidden');
                contentPayOS.classList.add('hidden');
            }
        }
    </script>
@endsection
