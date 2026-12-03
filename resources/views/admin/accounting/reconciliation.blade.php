@extends('layouts.admin')

@section('title', 'Đối Soát Dòng Tiền - GiaDụngPro')

@section('content')
<div class="space-y-6">

    <!-- Header Navigation Tabs -->
    @include('admin.accounting.partials.header-tabs', [
        'title' => 'Đối Soát Dòng Tiền Vận Chuyển & Thanh Toán',
        'subtitle' => 'Đối soát dòng tiền thu hộ (COD) từ đối tác giao hàng và dòng tiền cổng thanh toán trực tuyến PayOS.',
    ])

    <!-- Filter Card -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
        <form action="{{ route('admin.accounting.reconciliation') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div>
                    <label for="period" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kỳ đối soát</label>
                    <select id="period" name="period" onchange="toggleCustomDates(this.value)" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 font-semibold text-slate-700">
                        <option value="this_month" {{ $range['period'] === 'this_month' ? 'selected' : '' }}>Tháng này</option>
                        <option value="last_month" {{ $range['period'] === 'last_month' ? 'selected' : '' }}>Tháng trước</option>
                        <option value="q1" {{ $range['period'] === 'q1' ? 'selected' : '' }}>Quý 1</option>
                        <option value="q2" {{ $range['period'] === 'q2' ? 'selected' : '' }}>Quý 2</option>
                        <option value="q3" {{ $range['period'] === 'q3' ? 'selected' : '' }}>Quý 3</option>
                        <option value="q4" {{ $range['period'] === 'q4' ? 'selected' : '' }}>Quý 4</option>
                        <option value="this_year" {{ $range['period'] === 'this_year' ? 'selected' : '' }}>Cả năm</option>
                        <option value="today" {{ $range['period'] === 'today' ? 'selected' : '' }}>Hôm nay</option>
                        <option value="custom" {{ $range['period'] === 'custom' ? 'selected' : '' }}>Tùy chọn ngày...</option>
                    </select>
                </div>

                <div>
                    <label for="year" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Năm</label>
                    <select id="year" name="year" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 font-semibold text-slate-700">
                        @for($y = (int)date('Y'); $y >= (int)date('Y') - 4; $y--)
                            <option value="{{ $y }}" {{ $range['year'] == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label for="tab" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kênh đối soát</label>
                    <select id="tab" name="tab" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 font-semibold text-slate-700">
                        <option value="all" {{ $tab === 'all' ? 'selected' : '' }}>Tất cả các kênh</option>
                        <option value="cod" {{ $tab === 'cod' ? 'selected' : '' }}>Chỉ đơn COD (Thu hộ)</option>
                        <option value="payos" {{ $tab === 'payos' ? 'selected' : '' }}>Chỉ cổng PayOS & VietQR</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full py-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-xs transition">
                        Lọc đối soát
                    </button>
                </div>
            </div>

            <div id="customDateRow" class="{{ $range['period'] === 'custom' ? 'grid' : 'hidden' }} grid-cols-1 sm:grid-cols-2 gap-3.5 pt-2 border-t border-slate-100">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Từ ngày</label>
                    <input type="date" name="start_date" value="{{ request('start_date', $range['start']->format('Y-m-d')) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Đến ngày</label>
                    <input type="date" name="end_date" value="{{ request('end_date', $range['end']->format('Y-m-d')) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>
            </div>
        </form>
    </div>

    <!-- Reconciliation KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- COD Completed (To be settled) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">COD Đã giao hoàn thành</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs font-bold">
                    ✓
                </span>
            </div>
            <div class="text-xl font-black text-emerald-600 tracking-tight">
                {{ number_format($codCompletedTotal, 0, ',', '.') }} ₫
            </div>
            <p class="text-xs text-slate-500 mt-1">
                <strong>{{ $codCompletedCount }}</strong> đơn giao thành công
            </p>
        </div>

        <!-- COD Shipping (Pending) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">COD Đang giao (Lưu thông)</span>
                <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center text-xs font-bold">
                    ⏳
                </span>
            </div>
            <div class="text-xl font-black text-amber-600 tracking-tight">
                {{ number_format($codShippingTotal, 0, ',', '.') }} ₫
            </div>
            <p class="text-xs text-slate-500 mt-1">
                <strong>{{ $codShippingCount }}</strong> đơn đang lưu thông trên đường
            </p>
        </div>

        <!-- COD Shipper holding cash (Lớp 2 & 3) -->
        <div class="bg-white border border-orange-200 rounded-2xl p-5 shadow-xs bg-gradient-to-br from-orange-50/40 to-amber-50/20">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold text-orange-700 uppercase tracking-wider">COD Shipper Đang Giữ</span>
                <span class="w-7 h-7 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-xs font-bold">
                    💵
                </span>
            </div>
            <div class="text-xl font-black text-orange-600 tracking-tight">
                {{ number_format($totalShipperHoldingCash, 0, ',', '.') }} ₫
            </div>
            <p class="text-xs text-orange-700 mt-1 font-medium">
                <strong>{{ $pendingRemittancesCount }}</strong> phiếu nộp đang chờ kế toán duyệt
            </p>
        </div>

        <!-- PayOS Auto Cleared -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Cổng PayOS (Tiền về shop)</span>
                <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold">
                    ⚡
                </span>
            </div>
            <div class="text-xl font-black text-blue-600 tracking-tight">
                {{ number_format($payosTotal, 0, ',', '.') }} ₫
            </div>
            <p class="text-xs text-slate-500 mt-1">
                <strong>{{ $payosCount }}</strong> đơn thanh toán trực tuyến tiền về shop
            </p>
        </div>
    </div>

    <!-- LỚP 3: QUẢN LÝ BẢNG KÊ NỘP TIỀN COD SHIPPER (ĐỐI SOÁT & CHỐT CA) -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gradient-to-r from-amber-50/40 via-white to-orange-50/20">
            <div>
                <h3 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                    <span>🛡️ Bảng Kê Nộp Tiền COD Shipper (Chốt Ca Đối Soát)</span>
                    @if($pendingRemittancesCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-red-600 text-white animate-pulse">
                            {{ $pendingRemittancesCount }} phiếu chờ duyệt
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                            Đã đối soát hết
                        </span>
                    @endif
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Kiểm tra sao kê tài khoản ngân hàng hoặc tiền mặt tại quầy để khớp lệnh và giải phóng hạn mức công nợ cho shipper
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.cod-remittances.index') }}" class="px-3.5 py-1.5 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                    Xem tất cả bảng kê →
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="p-3.5">Mã phiếu</th>
                        <th class="p-3.5">Thời gian lập</th>
                        <th class="p-3.5">Nhân viên Shipper</th>
                        <th class="p-3.5 text-center">Số đơn</th>
                        <th class="p-3.5 text-right">Tổng tiền nộp</th>
                        <th class="p-3.5 text-center">Hình thức</th>
                        <th class="p-3.5 text-center">Chứng từ bill</th>
                        <th class="p-3.5 text-center">Trạng thái</th>
                        <th class="p-3.5 text-center">Kế toán xử lý</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($remittances as $rem)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="p-3.5 font-bold font-mono text-slate-900">
                                <a href="{{ route('admin.cod-remittances.show', $rem->id) }}" class="text-orange-600 hover:underline">
                                    {{ $rem->remittance_code }}
                                </a>
                            </td>
                            <td class="p-3.5 text-slate-500">
                                <div>{{ $rem->created_at->format('d/m/Y') }}</div>
                                <div class="text-[10px]">{{ $rem->created_at->format('H:i') }}</div>
                            </td>
                            <td class="p-3.5">
                                <div class="font-bold text-slate-900">{{ $rem->shipper->name ?? 'N/A' }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $rem->shipper->phone ?? '-' }}</div>
                            </td>
                            <td class="p-3.5 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $rem->orders_count }} đơn
                                </span>
                            </td>
                            <td class="p-3.5 text-right font-black text-orange-600">
                                {{ number_format($rem->total_amount, 0, ',', '.') }} ₫
                            </td>
                            <td class="p-3.5 text-center">
                                @if($rem->payment_method === 'bank_transfer')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                        🏦 Chuyển khoản
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        💵 Tiền mặt
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                @if($rem->proof_image)
                                    <a href="{{ asset('storage/' . $rem->proof_image) }}" target="_blank" class="text-[11px] font-bold text-blue-600 hover:underline flex items-center justify-center gap-1">
                                        <span>📷 Xem ảnh</span>
                                    </a>
                                @else
                                    <span class="text-slate-300 italic text-[11px]">-</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                @if($rem->status === 'approved')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        ✓ Đã khớp lệnh
                                    </span>
                                @elseif($rem->status === 'rejected')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200" title="{{ $rem->admin_note }}">
                                        ✕ Từ chối
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 animate-pulse">
                                        ⏳ Chờ duyệt
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                @if($rem->status === 'pending')
                                    <div class="flex items-center justify-center gap-1.5">
                                        <form action="{{ route('admin.accounting.remittances.approve', $rem->id) }}" method="POST" onsubmit="return confirm('Khớp lệnh duyệt nộp COD ' + '{{ number_format($rem->total_amount, 0, ',', '.') }}đ' + ' cho shipper {{ $rem->shipper->name ?? '' }}?')">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] rounded-lg shadow-2xs transition">
                                                Duyệt
                                            </button>
                                        </form>
                                        <button type="button" onclick="openReconRejectModal({{ $rem->id }}, '{{ $rem->remittance_code }}')" class="px-2 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-[11px] rounded-lg border border-rose-200 transition">
                                            Từ chối
                                        </button>
                                    </div>
                                @else
                                    <span class="text-[11px] text-slate-400">
                                        {{ $rem->approver ? $rem->approver->name : '-' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-6 text-center text-slate-400">Chưa có bảng kê nộp COD nào của shipper</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gradient-to-r from-orange-50/30 via-white to-slate-50/20">
            <div>
                <h3 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                    <span>Danh Sách Đối Soát Vận Đơn & Dòng Tiền</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                        {{ $orders->total() }} bản ghi
                    </span>
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Kỳ đối soát: {{ $range['label'] }}</p>
            </div>

            <!-- Export Buttons -->
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.accounting.export.reconciliation', array_merge(request()->query(), ['format' => 'excel'])) }}" data-no-spa="true" download class="px-3.5 py-2 text-xs font-bold text-white bg-slate-900 hover:bg-slate-800 rounded-xl transition shadow-2xs flex items-center gap-1.5" title="Xuất file Excel chuẩn tiếng Việt cho WPS Office và Microsoft Excel">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Xuất file Excel (.xls)</span>
                </a>
                <a href="{{ route('admin.accounting.export.reconciliation', array_merge(request()->query(), ['format' => 'csv'])) }}" data-no-spa="true" download class="px-2.5 py-2 text-xs font-bold text-slate-700 hover:text-slate-900 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition shadow-2xs" title="Tải file CSV">
                    <span>CSV</span>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="p-3.5">Mã đơn</th>
                        <th class="p-3.5">Thời gian</th>
                        <th class="p-3.5">Người nhận & SĐT</th>
                        <th class="p-3.5">Hình thức</th>
                        <th class="p-3.5">Trạng thái vận đơn</th>
                        <th class="p-3.5">Trạng thái thu tiền</th>
                        <th class="p-3.5 text-right">Số tiền đối soát</th>
                        <th class="p-3.5">Mã GD đối soát</th>
                        <th class="p-3.5 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3.5 font-bold font-mono text-orange-600">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:underline">#{{ $order->order_code }}</a>
                            </td>
                            <td class="p-3.5 text-slate-500">
                                <div>{{ $order->created_at->format('d/m/Y') }}</div>
                                <div class="text-[10px]">{{ $order->created_at->format('H:i') }}</div>
                            </td>
                            <td class="p-3.5 font-medium">
                                <div class="text-slate-900 font-bold">{{ $order->receiver_name }}</div>
                                <div class="text-slate-400 font-mono text-[10px]">{{ $order->receiver_phone }}</div>
                            </td>
                            <td class="p-3.5">
                                @if($order->payment_method === 'cod')
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">COD</span>
                                @elseif($order->payment_method === 'payos')
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">PayOS</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">{{ strtoupper($order->payment_method) }}</span>
                                @endif
                            </td>
                            <td class="p-3.5">
                                @if($order->order_status === 'completed')
                                    <span class="text-emerald-700 font-bold">✓ Giao thành công</span>
                                @elseif($order->order_status === 'shipping')
                                    <span class="text-blue-600 font-semibold">Đang giao hàng</span>
                                @elseif($order->order_status === 'cancelled')
                                    <span class="text-rose-600 font-semibold">Đã hủy</span>
                                @else
                                    <span class="text-slate-600">{{ $order->order_status }}</span>
                                @endif
                            </td>
                            <td class="p-3.5">
                                @if($order->payment_status === 'paid')
                                    <span class="inline-flex items-center gap-1 text-emerald-700 font-bold text-[11px]">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        Đã thu tiền
                                    </span>
                                @else
                                    <span class="text-amber-600 font-semibold text-[11px]">Chưa thu tiền</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-right font-black text-slate-900">
                                {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                            </td>
                            <td class="p-3.5 font-mono text-[11px] text-slate-600">
                                {{ $order->payment?->transaction_reference ?: ($order->payos_order_code ? 'PayOS #' . $order->payos_order_code : '-') }}
                            </td>
                            <td class="p-3.5 text-center">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                    Chi tiết →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-8 text-center text-slate-400">Không có dữ liệu đối soát trong kỳ</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal Từ chối Bảng kê COD dành cho Kế toán -->
<div id="reconRejectModal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl space-y-4">
        <h3 class="font-bold text-slate-900 text-sm">Từ chối bảng kê nộp COD <span id="rejectRemCode" class="text-rose-600 font-mono"></span></h3>
        <form id="reconRejectForm" method="POST" action="" class="space-y-4">
            @csrf
            <div>
                <label for="reject_reason" class="block text-xs font-bold text-slate-700 mb-1.5">Lý do từ chối <span class="text-red-500">*</span></label>
                <textarea name="reason" id="reject_reason" rows="3" required placeholder="Nhập lý do (ví dụ: Chưa nhận được tiền trên sao kê, sai số tiền...)" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-red-500"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('reconRejectModal').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl">
                    Hủy
                </button>
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs">
                    Xác nhận từ chối
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleCustomDates(value) {
        const row = document.getElementById('customDateRow');
        if (value === 'custom') {
            row.classList.remove('hidden');
            row.classList.add('grid');
        } else {
            row.classList.add('hidden');
            row.classList.remove('grid');
        }
    }

    function openReconRejectModal(id, code) {
        document.getElementById('rejectRemCode').textContent = code;
        document.getElementById('reconRejectForm').action = "{{ url('admin/accounting/remittances') }}/" + id + "/reject";
        document.getElementById('reconRejectModal').classList.remove('hidden');
    }
</script>
@endsection
