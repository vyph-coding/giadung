@extends('layouts.admin')

@section('title', 'Quản lý ưu đãi & Mã giảm giá - GiaDụngPro')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards Overview -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Tổng mã -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tổng mã ưu đãi</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($totalVouchers) }}</h3>
            </div>
        </div>

        <!-- 2. Đang kích hoạt -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Đang áp dụng</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($activeVouchers) }}</h3>
            </div>
        </div>

        <!-- 3. Lượt đã sử dụng -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Lượt dùng thành công</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($totalUses) }}</h3>
            </div>
        </div>

        <!-- 4. Mã khách hàng mới -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Ưu đãi thành viên mới</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($memberVouchers) }}</h3>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div id="admin-panel-wrapper" class="bg-white border border-slate-200 rounded-3xl shadow-xs text-left transition-all duration-300 relative">
        <!-- Sticky Header & Search Bar -->
        <div id="admin-sticky-bar" class="sticky top-0 z-20 bg-white border-b border-slate-100 p-6 rounded-t-3xl transition-all duration-300">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                <div>
                    <h2 class="font-bold text-slate-800 text-lg">Danh sách mã ưu đãi & Voucher</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Quản lý các mã giảm giá áp dụng khi khách hàng đặt hàng trực tuyến</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 w-full lg:w-auto">
                    <!-- Search & Filters Form -->
                    <form action="{{ route('admin.vouchers.index') }}" method="GET" class="flex flex-wrap items-center gap-2 flex-grow lg:flex-grow-0">
                        <!-- Search Box -->
                        <div class="relative flex-grow sm:flex-grow-0">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm mã code, tên chương trình..."
                                class="w-full sm:w-60 pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 focus:bg-white transition-all">
                            <div class="absolute left-3 top-2.5 text-slate-400 pointer-events-none">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            @if(request('q'))
                                <a href="{{ route('admin.vouchers.index') }}" class="absolute right-2.5 top-2.5 text-slate-400 hover:text-slate-600">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </a>
                            @endif
                        </div>

                        <!-- Type Filter -->
                        <select name="type" onchange="this.form.submit()" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-orange-500">
                            <option value="">Tất cả loại ưu đãi</option>
                            <option value="fixed" {{ request('type') === 'fixed' ? 'selected' : '' }}>Giảm tiền (₫)</option>
                            <option value="percent" {{ request('type') === 'percent' ? 'selected' : '' }}>Giảm phần trăm (%)</option>
                            <option value="free_shipping" {{ request('type') === 'free_shipping' ? 'selected' : '' }}>Freeship</option>
                        </select>

                        <!-- Status Filter -->
                        <select name="status" onchange="this.form.submit()" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-orange-500">
                            <option value="">Tất cả trạng thái</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Đang áp dụng</option>
                            <option value="upcoming" {{ request('status') === 'upcoming' ? 'selected' : '' }}>Sắp diễn ra</option>
                            <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Đã hết hạn</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Đang tạm dừng</option>
                        </select>
                    </form>

                    <!-- Add New Voucher Button -->
                    <a href="{{ route('admin.vouchers.create') }}" class="px-3.5 py-2 bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs rounded-xl shadow-xs transition-all flex items-center gap-1.5 whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Tạo mã mới</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="p-6 space-y-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs text-slate-700">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase">
                            <th class="p-4 w-12 text-center whitespace-nowrap">ID</th>
                            <th class="p-4 whitespace-nowrap">Mã Voucher & Tên</th>
                            <th class="p-4 whitespace-nowrap">Mức giảm giá</th>
                            <th class="p-4 whitespace-nowrap">Điều kiện áp dụng</th>
                            <th class="p-4 whitespace-nowrap">Đã dùng / Giới hạn</th>
                            <th class="p-4 whitespace-nowrap">Thời gian hiệu lực</th>
                            <th class="p-4 text-center whitespace-nowrap w-24">Trạng thái</th>
                            <th class="p-4 text-center whitespace-nowrap w-36">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($vouchers as $voucher)
                            @php
                                $isExpired = $voucher->isExpired();
                                $isUpcoming = $voucher->isUpcoming();
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <!-- ID -->
                                <td class="p-4 text-center font-mono font-bold text-slate-400 whitespace-nowrap">
                                    #{{ $voucher->id }}
                                </td>

                                <!-- Code & Name -->
                                <td class="p-4">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-orange-50 border border-orange-200/90 text-orange-700 font-mono font-black text-xs tracking-wider">
                                            {{ $voucher->code }}
                                        </span>
                                        <button type="button" onclick="navigator.clipboard.writeText('{{ $voucher->code }}'); alert('Đã sao chép mã {{ $voucher->code }}');" class="text-slate-400 hover:text-slate-600" title="Sao chép mã">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                        </button>
                                    </div>
                                    <div class="font-bold text-slate-900 mt-1 max-w-[200px] truncate" title="{{ $voucher->name }}">{{ $voucher->name }}</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5 flex items-center gap-1">
                                        <span class="px-1.5 py-0.2 rounded bg-slate-100 text-slate-600 font-semibold">{{ $voucher->acquisition_type_label }}</span>
                                    </div>
                                </td>

                                <!-- Discount Value & Type -->
                                <td class="p-4 whitespace-nowrap">
                                    @if($voucher->type === 'percent')
                                        <div class="font-black text-rose-600 text-sm">Giảm {{ number_format($voucher->value, 0) }}%</div>
                                        @if($voucher->max_discount_amount > 0)
                                            <div class="text-[10px] text-slate-400">Tối đa {{ number_format($voucher->max_discount_amount, 0, ',', '.') }} ₫</div>
                                        @endif
                                    @elseif($voucher->type === 'free_shipping')
                                        <div class="font-black text-sky-600 text-sm flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                            <span>Freeship 100%</span>
                                        </div>
                                        @if($voucher->max_discount_amount > 0)
                                            <div class="text-[10px] text-slate-400">Tối đa {{ number_format($voucher->max_discount_amount, 0, ',', '.') }} ₫ phí ship</div>
                                        @endif
                                    @else
                                        <div class="font-black text-emerald-600 text-sm">Giảm {{ number_format($voucher->value, 0, ',', '.') }} ₫</div>
                                    @endif
                                </td>

                                <!-- Conditions -->
                                <td class="p-4 whitespace-nowrap">
                                    <div class="text-slate-700 font-semibold">
                                        Đơn tối thiểu: 
                                        @if($voucher->min_order_value > 0)
                                            <span class="font-bold text-slate-900">{{ number_format($voucher->min_order_value, 0, ',', '.') }} ₫</span>
                                        @else
                                            <span class="text-emerald-600 font-bold">Không giới hạn</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Usage / Limit -->
                                <td class="p-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span class="font-black text-slate-800">{{ number_format($voucher->uses) }}</span>
                                        <span class="text-slate-400">/</span>
                                        <span class="text-slate-500 font-semibold">{{ $voucher->max_uses > 0 ? number_format($voucher->max_uses) : '∞' }}</span>
                                    </div>
                                    @if($voucher->user_vouchers_count > 0)
                                        <div class="text-[10px] text-purple-600 font-semibold mt-0.5">
                                            Đã tặng riêng: {{ $voucher->user_vouchers_count }} khách
                                        </div>
                                    @endif
                                </td>

                                <!-- Valid Time Range -->
                                <td class="p-4 whitespace-nowrap">
                                    <div class="text-slate-700 font-semibold text-[11px]">
                                        {{ $voucher->start_date ? $voucher->start_date->format('d/m/Y') : '-' }} 
                                        <span class="text-slate-400">đến</span> 
                                        {{ $voucher->end_date ? $voucher->end_date->format('d/m/Y') : '-' }}
                                    </div>
                                    <div class="mt-1">
                                        @if($isExpired)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
                                                Đã hết hạn
                                            </span>
                                        @elseif($isUpcoming)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                                Sắp diễn ra
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Còn hiệu lực
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Active Status Toggle -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    <form action="{{ route('admin.vouchers.toggle-status', $voucher->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="relative group/tip inline-flex items-center justify-center" title="Bấm để đổi trạng thái">
                                            @if($voucher->status === 'active')
                                                <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200/90 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                </span>
                                            @else
                                                <span class="w-7 h-7 rounded-full bg-slate-100 text-slate-500 border border-slate-300 flex items-center justify-center shadow-2xs hover:scale-110 transition-transform">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </span>
                                            @endif
                                        </button>
                                    </form>
                                </td>

                                <!-- Actions -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <!-- Give Voucher to Customer Button -->
                                        <button type="button" onclick="openGiveModal({{ $voucher->id }}, '{{ $voucher->code }}')" class="p-1.5 text-purple-600 hover:bg-purple-50 rounded-lg transition-colors" title="Tặng mã này cho khách hàng">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                                        </button>

                                        <!-- Edit -->
                                        <a href="{{ route('admin.vouchers.edit', $voucher->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Chỉnh sửa mã">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('admin.vouchers.destroy', $voucher->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa mã ưu đãi {{ $voucher->code }}?');" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Xóa mã">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                        <p class="font-bold text-slate-600 text-sm">Chưa có mã ưu đãi nào phù hợp</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Hãy thử thay đổi điều kiện lọc hoặc bấm "Tạo mã mới"</p>
                                        <a href="{{ route('admin.vouchers.create') }}" class="mt-4 px-4 py-2 bg-orange-600 text-white rounded-xl text-xs font-bold hover:bg-orange-700 transition-all">
                                            + Tạo mã ưu đãi mới ngay
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($vouchers->hasPages())
                <div class="pt-4 border-t border-slate-100">
                    {{ $vouchers->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Give Voucher To Customers -->
<div id="giveVoucherModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
        <button type="button" onclick="closeGiveModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <div class="mb-5">
            <div class="w-10 h-10 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
            </div>
            <h3 class="text-base font-black text-slate-800">Tặng mã ưu đãi: <span id="modalVoucherCode" class="text-orange-600 font-mono"></span></h3>
            <p class="text-xs text-slate-400 mt-0.5">Mã sẽ được đưa vào ví voucher của khách hàng và có thông báo chuông.</p>
        </div>

        <form id="giveVoucherForm" method="POST" action="">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Đối tượng nhận mã</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-2 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors">
                            <input type="radio" name="target_type" value="all" onchange="toggleCustomerSelect(false)" class="text-orange-600 focus:ring-orange-500" checked>
                            <span class="text-xs font-bold text-slate-800">Tất cả khách hàng</span>
                        </label>
                        <label class="flex items-center gap-2 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors">
                            <input type="radio" name="target_type" value="selected" onchange="toggleCustomerSelect(true)" class="text-orange-600 focus:ring-orange-500">
                            <span class="text-xs font-bold text-slate-800">Chọn từng khách</span>
                        </label>
                    </div>
                </div>

                <div id="customerSelectContainer" class="hidden">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Danh sách khách hàng</label>
                    <div class="max-h-48 overflow-y-auto border border-slate-200 rounded-xl p-3 space-y-2 bg-slate-50 text-xs">
                        @foreach($customers as $customer)
                            <label class="flex items-center gap-2 hover:bg-white p-1 rounded transition-colors cursor-pointer">
                                <input type="checkbox" name="customer_ids[]" value="{{ $customer->id }}" class="rounded text-orange-600 focus:ring-orange-500">
                                <div>
                                    <span class="font-bold text-slate-800">{{ $customer->name }}</span>
                                    <span class="text-[10px] text-slate-400">({{ $customer->email }})</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeGiveModal()" class="px-4 py-2 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                    Hủy bỏ
                </button>
                <button type="submit" class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    <span>Xác nhận gửi tặng</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openGiveModal(voucherId, voucherCode) {
        document.getElementById('modalVoucherCode').innerText = voucherCode;
        const form = document.getElementById('giveVoucherForm');
        form.action = "{{ url(config('app.admin_path', 'admin') . '/vouchers') }}/" + voucherId + "/give";
        document.getElementById('giveVoucherModal').classList.remove('hidden');
    }

    function closeGiveModal() {
        document.getElementById('giveVoucherModal').classList.add('hidden');
    }

    function toggleCustomerSelect(show) {
        const container = document.getElementById('customerSelectContainer');
        if (show) {
            container.classList.remove('hidden');
        } else {
            container.classList.add('hidden');
        }
    }
</script>
@endsection
