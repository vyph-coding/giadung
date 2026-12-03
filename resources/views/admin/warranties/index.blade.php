@extends('layouts.admin')

@section('title', 'Quản lý bảo hành - GiaDụngPro')

@section('content')
    <div id="admin-panel-wrapper" class="mt-6 bg-white border border-slate-200 rounded-3xl shadow-xs text-left transition-all duration-300 relative">
        
        <!-- Header & Top Stats -->
        <div id="admin-sticky-bar" class="sticky top-0 z-20 bg-white border-b border-slate-100 p-6 rounded-t-3xl transition-all duration-300">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="p-2 bg-orange-100 text-orange-600 rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </span>
                        <div>
                            <h2 class="font-bold text-slate-800 text-lg">Quản lý bảo hành sản phẩm</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Tiếp nhận, thẩm định và cập nhật quy trình 4 bước bảo hành thiết bị</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('warranty') }}" target="_blank" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all flex items-center gap-1.5 shadow-2xs">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        <span>Trang tra cứu bảo hành</span>
                    </a>
                </div>
            </div>

            <!-- Quick Stat Pill Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mt-6">
                <a href="{{ route('admin.warranties.index') }}" class="p-3 rounded-2xl border transition-all {{ !request('status') ? 'bg-orange-50 border-orange-200 text-orange-900 shadow-xs' : 'bg-slate-50 hover:bg-slate-100 border-slate-100 text-slate-700' }}">
                    <div class="text-[11px] font-medium text-slate-500">Tất cả hồ sơ</div>
                    <div class="text-lg font-black text-slate-900 mt-0.5">{{ number_format($stats['total']) }}</div>
                </a>
                <a href="{{ route('admin.warranties.index', ['status' => 'pending']) }}" class="p-3 rounded-2xl border transition-all {{ request('status') === 'pending' ? 'bg-amber-100/70 border-amber-300 text-amber-900 shadow-xs' : 'bg-amber-50/50 hover:bg-amber-50 border-amber-100 text-amber-800' }}">
                    <div class="text-[11px] font-medium text-amber-600 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        <span>1. Chờ tiếp nhận</span>
                    </div>
                    <div class="text-lg font-black text-amber-900 mt-0.5">{{ number_format($stats['pending']) }}</div>
                </a>
                <a href="{{ route('admin.warranties.index', ['status' => 'received']) }}" class="p-3 rounded-2xl border transition-all {{ request('status') === 'received' ? 'bg-blue-100/70 border-blue-300 text-blue-900 shadow-xs' : 'bg-blue-50/50 hover:bg-blue-50 border-blue-100 text-blue-800' }}">
                    <div class="text-[11px] font-medium text-blue-600 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        <span>2. Đã nhận máy</span>
                    </div>
                    <div class="text-lg font-black text-blue-900 mt-0.5">{{ number_format($stats['received']) }}</div>
                </a>
                <a href="{{ route('admin.warranties.index', ['status' => 'processing']) }}" class="p-3 rounded-2xl border transition-all {{ request('status') === 'processing' ? 'bg-purple-100/70 border-purple-300 text-purple-900 shadow-xs' : 'bg-purple-50/50 hover:bg-purple-50 border-purple-100 text-purple-800' }}">
                    <div class="text-[11px] font-medium text-purple-600 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                        <span>3. Đang xử lý kỹ thuật</span>
                    </div>
                    <div class="text-lg font-black text-purple-900 mt-0.5">{{ number_format($stats['processing']) }}</div>
                </a>
                <a href="{{ route('admin.warranties.index', ['status' => 'completed']) }}" class="p-3 rounded-2xl border transition-all {{ request('status') === 'completed' ? 'bg-emerald-100/70 border-emerald-300 text-emerald-900 shadow-xs' : 'bg-emerald-50/50 hover:bg-emerald-50 border-emerald-100 text-emerald-800' }}">
                    <div class="text-[11px] font-medium text-emerald-600 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>4. Đã hoàn tất & trả</span>
                    </div>
                    <div class="text-lg font-black text-emerald-900 mt-0.5">{{ number_format($stats['completed']) }}</div>
                </a>
                <a href="{{ route('admin.warranties.index', ['status' => 'rejected']) }}" class="p-3 rounded-2xl border transition-all {{ request('status') === 'rejected' ? 'bg-rose-100/70 border-rose-300 text-rose-900 shadow-xs' : 'bg-rose-50/50 hover:bg-rose-50 border-rose-100 text-rose-800' }}">
                    <div class="text-[11px] font-medium text-rose-600 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                        <span>Từ chối bảo hành</span>
                    </div>
                    <div class="text-lg font-black text-rose-900 mt-0.5">{{ number_format($stats['rejected']) }}</div>
                </a>
            </div>

            <!-- Filters bar -->
            <form action="{{ route('admin.warranties.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100 mt-5">
                <!-- Search -->
                <div class="relative sm:col-span-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm mã BH, tên khách, số điện thoại, mã đơn, tên sản phẩm..."
                        autocomplete="off"
                        class="w-full pl-9 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all">
                    <div class="absolute left-3 top-3 text-slate-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    @if(request('q'))
                        <a href="{{ route('admin.warranties.index', array_filter(request()->except('q'))) }}" class="absolute right-3 top-3 text-slate-400 hover:text-slate-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </div>

                <!-- Status Filter -->
                <div class="flex items-center gap-2">
                    <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 font-medium">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Bước 1: Chờ tiếp nhận</option>
                        <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Bước 2: Đã tiếp nhận máy</option>
                        <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Bước 3: Đang kiểm tra / Sửa chữa</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Bước 4: Đã hoàn tất & Trả máy</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Từ chối bảo hành</option>
                    </select>

                    @if(request('status') || request('q'))
                        <a href="{{ route('admin.warranties.index') }}" class="px-3 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition-all whitespace-nowrap">
                            Đặt lại
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Flash messages -->
        @if(session('success'))
            <div class="mx-6 mt-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mx-6 mt-4 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-bold flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Table Listing -->
        <div class="p-6">
            <div class="overflow-x-auto rounded-2xl border border-slate-100">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider text-[11px] border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-3.5">Mã hồ sơ BH</th>
                            <th class="px-4 py-3.5">Khách hàng</th>
                            <th class="px-4 py-3.5">Thiết bị / Sản phẩm</th>
                            <th class="px-4 py-3.5">Mô tả hiện tượng lỗi</th>
                            <th class="px-4 py-3.5 text-center">Tiến trình (4 Bước)</th>
                            <th class="px-4 py-3.5">Ngày gửi</th>
                            <th class="px-4 py-3.5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-sans">
                        @forelse($warranties as $item)
                            @php
                                $badge = $item->status_badge;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <!-- Mã bảo hành -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <a href="{{ route('admin.warranties.show', $item->id) }}" class="font-mono font-extrabold text-orange-600 hover:text-orange-700 hover:underline">
                                        {{ $item->warranty_code }}
                                    </a>
                                    @if($item->order_code)
                                        <div class="text-[10px] text-slate-400 font-mono mt-0.5">
                                            Đơn: <span class="text-slate-600 font-medium">{{ $item->order_code }}</span>
                                        </div>
                                    @endif
                                </td>

                                <!-- Khách hàng -->
                                <td class="px-4 py-4">
                                    <div class="font-bold text-slate-900">{{ $item->customer_name }}</div>
                                    <div class="text-slate-500 font-mono text-[11px] mt-0.5">{{ $item->customer_phone }}</div>
                                    @if($item->customer_address)
                                        <div class="text-[11px] text-slate-400 truncate max-w-xs mt-0.5" title="{{ $item->customer_address }}">
                                            📍 {{ $item->customer_address }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Sản phẩm & Serial -->
                                <td class="px-4 py-4 max-w-xs">
                                    <div class="font-semibold text-slate-800 line-clamp-1" title="{{ $item->product_name }}">
                                        {{ $item->product_name }}
                                    </div>
                                    @if($item->serial_number)
                                        <div class="text-[10px] text-slate-500 font-mono mt-0.5">
                                            S/N: <span class="bg-slate-100 px-1 py-0.5 rounded text-slate-700 font-bold">{{ $item->serial_number }}</span>
                                        </div>
                                    @endif
                                </td>

                                <!-- Hiện tượng lỗi -->
                                <td class="px-4 py-4 max-w-xs">
                                    <div class="text-slate-600 line-clamp-2 leading-relaxed" title="{{ $item->issue_description }}">
                                        {{ $item->issue_description }}
                                    </div>
                                    @if($item->resolution)
                                        <div class="text-[10px] text-emerald-600 font-medium mt-1 truncate">
                                            ✓ Hướng giải quyết: {{ $item->resolution }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Trạng thái & Bước tiến trình -->
                                <td class="px-4 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border {{ $badge['bg'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                        <span>{{ $badge['text'] }}</span>
                                    </span>
                                    @if($badge['step'] > 0)
                                        <div class="text-[10px] font-black text-slate-400 mt-1 uppercase tracking-wider">
                                            Bước {{ $badge['step'] }}/4
                                        </div>
                                    @endif
                                </td>

                                <!-- Ngày gửi -->
                                <td class="px-4 py-4 whitespace-nowrap text-slate-500 text-[11px]">
                                    <div>{{ $item->created_at->format('d/m/Y') }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $item->created_at->format('H:i') }}</div>
                                </td>

                                <!-- Thao tác -->
                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.warranties.show', $item->id) }}" class="p-2 bg-slate-100 hover:bg-orange-50 text-slate-700 hover:text-orange-600 rounded-xl transition-all" title="Xem chi tiết & Xử lý">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>
                                        <a href="{{ route('admin.warranties.print', $item->id) }}" target="_blank" class="p-2 bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-600 rounded-xl transition-all" title="In phiếu biên nhận">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="p-4 bg-slate-100 rounded-full mb-3 text-slate-400">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <div class="font-bold text-slate-700 text-sm">Không có hồ sơ bảo hành nào</div>
                                        <p class="text-xs text-slate-400 mt-1">Không tìm thấy yêu cầu bảo hành nào khớp với bộ lọc hiện tại.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($warranties->hasPages())
                <div class="mt-6">
                    {{ $warranties->links() }}
                </div>
            @endif
        </div>

    </div>
@endsection
