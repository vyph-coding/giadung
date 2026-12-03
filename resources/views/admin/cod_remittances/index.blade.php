@extends('layouts.admin')

@section('title', 'Bảng kê nộp tiền COD - GiaDụngPro')

@section('content')
    <div id="admin-panel-wrapper" class="mt-6 bg-white border border-slate-200 rounded-3xl shadow-xs text-left transition-all duration-300 relative">
        <!-- Header -->
        <div class="border-b border-slate-100 p-6 rounded-t-3xl">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="font-bold text-slate-800 text-lg">Bảng kê nộp tiền COD</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Theo dõi lịch sử chốt ca, nộp tiền mặt COD của nhân viên giao hàng về quỹ Shop</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all">
                        ← Danh sách đơn giao
                    </a>
                    @if(auth()->user()->isShipper())
                        <a href="{{ route('admin.cod-remittances.create') }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-xs transition-all flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tạo bảng kê nộp tiền mới
                        </a>
                    @endif
                </div>
            </div>

            <!-- KPI Cards Summary -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                <!-- Tiền mặt COD đang giữ -->
                <div class="p-4 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200/60">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-amber-800 uppercase tracking-wider">
                            {{ auth()->user()->isShipper() ? 'Tiền mặt bạn đang giữ' : 'Tổng COD shipper đang giữ' }}
                        </span>
                        <span class="p-2 rounded-xl bg-amber-500/10 text-amber-600 text-xs">💵</span>
                    </div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-xl font-extrabold text-amber-900">{{ number_format($pendingCashTotal, 0, ',', '.') }} ₫</span>
                        <span class="text-[11px] text-amber-700 font-medium">({{ $pendingOrdersCount }} đơn chưa nộp)</span>
                    </div>
                    @if(auth()->user()->isShipper())
                        <div class="mt-3 pt-3 border-t border-amber-200/50 flex justify-between items-center text-[11px]">
                            <span class="text-amber-700">Hạn mức COD tối đa:</span>
                            <span class="font-bold text-slate-800">{{ number_format(auth()->user()->effective_cod_limit, 0, ',', '.') }} ₫</span>
                        </div>
                    @endif
                </div>

                <!-- Phiếu nộp chờ duyệt -->
                <div class="p-4 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200/60">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-blue-800 uppercase tracking-wider">Phiếu chờ kế toán duyệt</span>
                        <span class="p-2 rounded-xl bg-blue-500/10 text-blue-600 text-xs">⏳</span>
                    </div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-xl font-extrabold text-blue-900">
                            {{ $remittances->where('status', 'pending')->count() }}
                        </span>
                        <span class="text-[11px] text-blue-700 font-medium">Bảng kê</span>
                    </div>
                    <div class="mt-3 pt-3 border-t border-blue-200/50 text-[11px] text-blue-600">
                        Kế toán sẽ kiểm tra sao kê ngân hàng và khớp lệnh
                    </div>
                </div>

                <!-- Hướng dẫn / Thao tác nhanh -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-700 uppercase tracking-wider">
                            <span>🛡️</span>
                            <span>Quy tắc nộp COD & Chốt ca</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                            Khi hoàn thành ca giao hoặc khi tiền COD chạm ngưỡng hạn mức, shipper cần lập bảng kê nộp tiền về shop để giải phóng hạn mức và nhận tiếp đơn mới.
                        </p>
                    </div>
                    @if(auth()->user()->isShipper() && $pendingOrdersCount > 0)
                        <a href="{{ route('admin.cod-remittances.create') }}" class="mt-2 inline-flex items-center justify-center gap-1 py-1.5 px-3 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition">
                            Nộp ngay {{ number_format($pendingCashTotal, 0, ',', '.') }} ₫ →
                        </a>
                    @endif
                </div>
            </div>

            <!-- Filters Bar -->
            <form action="{{ route('admin.cod-remittances.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-slate-50 p-3 rounded-xl border border-slate-100 mt-6">
                <!-- Status Filter -->
                <div>
                    <select name="status" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-orange-500">
                        <option value="">Tất cả trạng thái phiếu</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ kế toán duyệt</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Đã khớp & Duyệt</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Bị từ chối</option>
                    </select>
                </div>

                <!-- Shipper Filter (nếu là Admin) -->
                @if(auth()->user()->isAdmin())
                    <div>
                        <select name="shipper_id" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-orange-500">
                            <option value="">Tất cả nhân viên giao hàng</option>
                            @foreach($shippers as $shp)
                                <option value="{{ $shp->id }}" {{ request('shipper_id') == $shp->id ? 'selected' : '' }}>
                                    {{ $shp->name }} ({{ $shp->username }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div></div>
                @endif

                <!-- Action buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="flex-grow py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg transition shadow-xs">
                        Lọc bảng kê
                    </button>
                    <a href="{{ route('admin.cod-remittances.index') }}" class="py-2 px-4 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-lg transition text-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Remittances Table -->
        <div class="p-6 space-y-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs text-slate-700">
                    <thead class="bg-slate-50/95 shadow-2xs">
                        <tr class="border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase">
                            <th class="p-4 whitespace-nowrap">Mã phiếu</th>
                            <th class="p-4 whitespace-nowrap">Thời gian lập</th>
                            @if(auth()->user()->isAdmin())
                                <th class="p-4 whitespace-nowrap">Shipper</th>
                            @endif
                            <th class="p-4 text-center whitespace-nowrap">Số đơn nộp</th>
                            <th class="p-4 text-right whitespace-nowrap">Tổng tiền nộp</th>
                            <th class="p-4 text-center whitespace-nowrap">Hình thức nộp</th>
                            <th class="p-4 text-center whitespace-nowrap">Chứng từ</th>
                            <th class="p-4 text-center whitespace-nowrap">Trạng thái</th>
                            <th class="p-4 text-center whitespace-nowrap">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($remittances as $rem)
                            <tr class="hover:bg-slate-50/50 transition">
                                <!-- Mã phiếu -->
                                <td class="p-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    {{ $rem->remittance_code }}
                                </td>
                                <!-- Thời gian -->
                                <td class="p-4 text-slate-400 whitespace-nowrap">
                                    {{ $rem->created_at->format('H:i d/m/Y') }}
                                </td>
                                <!-- Shipper -->
                                @if(auth()->user()->isAdmin())
                                    <td class="p-4">
                                        <div class="font-bold text-slate-800">{{ $rem->shipper->name ?? 'N/A' }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $rem->shipper->phone ?? '-' }}</div>
                                    </td>
                                @endif
                                <!-- Số đơn -->
                                <td class="p-4 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $rem->orders_count }} đơn hàng
                                    </span>
                                </td>
                                <!-- Tổng tiền -->
                                <td class="p-4 text-right font-extrabold text-orange-600 whitespace-nowrap text-sm">
                                    {{ number_format($rem->total_amount, 0, ',', '.') }} ₫
                                </td>
                                <!-- Hình thức -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    @if($rem->payment_method === 'bank_transfer')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                            🏦 Chuyển khoản Shop
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            💵 Tiền mặt tại quầy
                                        </span>
                                    @endif
                                </td>
                                <!-- Bằng chứng -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    @if($rem->proof_image)
                                        <a href="{{ asset('storage/' . $rem->proof_image) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-600 hover:text-blue-800 underline">
                                            <span>📷 Xem bill</span>
                                        </a>
                                    @else
                                        <span class="text-slate-300 italic text-[11px]">Không có</span>
                                    @endif
                                </td>
                                <!-- Trạng thái -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    @if($rem->status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            ✓ Đã khớp lệnh
                                        </span>
                                    @elseif($rem->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200" title="{{ $rem->admin_note }}">
                                            ✕ Bị từ chối
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 animate-pulse">
                                            ⏳ Chờ kế toán duyệt
                                        </span>
                                    @endif
                                </td>
                                <!-- Thao tác -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    <a href="{{ route('admin.cod-remittances.show', $rem->id) }}" class="px-3 py-1 bg-slate-100 hover:bg-orange-50 text-slate-700 hover:text-orange-500 font-bold rounded-lg transition">
                                        Chi tiết
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 9 : 8 }}" class="p-8 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <p class="font-semibold text-slate-600">Chưa có bảng kê nộp COD nào.</p>
                                        @if(auth()->user()->isShipper())
                                            <a href="{{ route('admin.cod-remittances.create') }}" class="mt-1 px-4 py-1.5 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-xl text-xs transition">
                                                Tạo bảng kê nộp COD đầu tiên
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Phân trang -->
            <div>
                {{ $remittances->links() }}
            </div>
        </div>
    </div>
@endsection
