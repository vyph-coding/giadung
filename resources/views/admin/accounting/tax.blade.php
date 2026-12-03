@extends('layouts.admin')

@section('title', 'Quyết Toán Thuế & Doanh Thu - GiaDụngPro')

@section('content')
<div class="space-y-6">

    <!-- Header Navigation Tabs -->
    @include('admin.accounting.partials.header-tabs', [
        'title' => 'Báo Cáo & Quyết Toán Thuế GTGT',
        'subtitle' => 'Tổng hợp doanh thu chịu thuế, thuế giá trị gia tăng (VAT) đầu ra và bảng kê hóa đơn điện tử định kỳ.',
    ])

    <!-- Filters Section -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
        <form action="{{ route('admin.accounting.tax') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
                
                <!-- Period Select -->
                <div>
                    <label for="period" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kỳ quyết toán</label>
                    <select id="period" name="period" onchange="toggleCustomDates(this.value)" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 font-semibold text-slate-700">
                        <option value="this_month" {{ $range['period'] === 'this_month' ? 'selected' : '' }}>Tháng này (Hiện tại)</option>
                        <option value="last_month" {{ $range['period'] === 'last_month' ? 'selected' : '' }}>Tháng trước</option>
                        <option value="q1" {{ $range['period'] === 'q1' ? 'selected' : '' }}>Quý 1 (T1 - T3)</option>
                        <option value="q2" {{ $range['period'] === 'q2' ? 'selected' : '' }}>Quý 2 (T4 - T6)</option>
                        <option value="q3" {{ $range['period'] === 'q3' ? 'selected' : '' }}>Quý 3 (T7 - T9)</option>
                        <option value="q4" {{ $range['period'] === 'q4' ? 'selected' : '' }}>Quý 4 (T10 - T12)</option>
                        <option value="this_year" {{ $range['period'] === 'this_year' ? 'selected' : '' }}>Cả năm</option>
                        <option value="today" {{ $range['period'] === 'today' ? 'selected' : '' }}>Hôm nay</option>
                        <option value="custom" {{ $range['period'] === 'custom' ? 'selected' : '' }}>Tùy chọn ngày...</option>
                    </select>
                </div>

                <!-- Year Select -->
                <div>
                    <label for="year" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Năm</label>
                    <select id="year" name="year" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 font-semibold text-slate-700">
                        @for($y = (int)date('Y'); $y >= (int)date('Y') - 4; $y--)
                            <option value="{{ $y }}" {{ $range['year'] == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <!-- VAT Rate -->
                <div>
                    <label for="vat_rate" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Thuế suất VAT (%)</label>
                    <select id="vat_rate" name="vat_rate" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 font-semibold text-slate-700">
                        <option value="8" {{ (int)$vatRate === 8 ? 'selected' : '' }}>8% (Nghị định giảm thuế GTGT)</option>
                        <option value="10" {{ (int)$vatRate === 10 ? 'selected' : '' }}>10% (Thuế suất chuẩn)</option>
                        <option value="0" {{ (int)$vatRate === 0 ? 'selected' : '' }}>0% (Không chịu thuế)</option>
                    </select>
                </div>

                <!-- Order Status Filter -->
                <div>
                    <label for="order_status" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Trạng thái đơn hàng</label>
                    <select id="order_status" name="order_status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 font-semibold text-slate-700">
                        <option value="completed" {{ $orderStatus === 'completed' ? 'selected' : '' }}>Hoàn thành (Đơn hợp lệ)</option>
                        <option value="all" {{ $orderStatus === 'all' ? 'selected' : '' }}>Tất cả đơn (Trừ đã hủy)</option>
                    </select>
                </div>

                <!-- Payment Method Filter -->
                <div>
                    <label for="payment_method" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Phương thức thanh toán</label>
                    <select id="payment_method" name="payment_method" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 font-semibold text-slate-700">
                        <option value="all" {{ $paymentMethod === 'all' ? 'selected' : '' }}>Tất cả phương thức</option>
                        <option value="payos" {{ $paymentMethod === 'payos' ? 'selected' : '' }}>PayOS VietQR</option>
                        <option value="cod" {{ $paymentMethod === 'cod' ? 'selected' : '' }}>COD (Tiền mặt)</option>
                        <option value="bank_transfer" {{ $paymentMethod === 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản</option>
                        <option value="installment" {{ $paymentMethod === 'installment' ? 'selected' : '' }}>Trả góp 0%</option>
                    </select>
                </div>
            </div>

            <!-- Custom Date Inputs (Show when custom is selected) -->
            <div id="customDateRow" class="{{ $range['period'] === 'custom' ? 'grid' : 'hidden' }} grid-cols-1 sm:grid-cols-2 gap-3.5 pt-2 border-t border-slate-100">
                <div>
                    <label for="start_date" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Từ ngày</label>
                    <input type="date" id="start_date" name="start_date" value="{{ request('start_date', $range['start']->format('Y-m-d')) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500">
                </div>
                <div>
                    <label for="end_date" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Đến ngày</label>
                    <input type="date" id="end_date" name="end_date" value="{{ request('end_date', $range['end']->format('Y-m-d')) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500">
                </div>
            </div>

            <!-- Action buttons -->
            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="text-xs font-semibold text-slate-500">
                    Kỳ đang xem: <strong class="text-orange-600">{{ $range['label'] }}</strong>
                </span>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.accounting.tax') }}" class="px-3.5 py-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition">
                        Đặt lại
                    </a>
                    <button type="submit" class="px-4 py-1.5 bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Lọc dữ liệu
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Overview Dashboard: Tax & Financial Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Gross Revenue -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs relative overflow-hidden">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Doanh thu chịu thuế</span>
                <span class="w-7 h-7 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-xs font-bold">
                    ₫
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                {{ number_format($grossRevenue, 0, ',', '.') }} ₫
            </div>
            <div class="flex items-center gap-2 mt-2 text-xs text-slate-500">
                <span class="font-bold text-emerald-600">{{ $totalOrdersCount }}</span> đơn hàng hoàn thành
            </div>
            <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-orange-500/5 rounded-full pointer-events-none"></div>
        </div>

        <!-- VAT Output -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs relative overflow-hidden">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Thuế VAT đầu ra ({{ $vatRate }}%)</span>
                <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center text-xs font-bold">
                    %
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-rose-600 tracking-tight">
                {{ number_format($vatAmount, 0, ',', '.') }} ₫
            </div>
            <div class="flex items-center gap-2 mt-2 text-xs text-slate-500">
                <span>Thuế GTGT phải nộp theo kỳ</span>
            </div>
            <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-rose-500/5 rounded-full pointer-events-none"></div>
        </div>

        <!-- Net Revenue -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs relative overflow-hidden">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Doanh thu chưa thuế (Net)</span>
                <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-xs font-bold">
                    📈
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-sky-600 tracking-tight">
                {{ number_format($netRevenue, 0, ',', '.') }} ₫
            </div>
            <div class="flex items-center gap-2 mt-2 text-xs text-slate-500">
                <span>Doanh thu thuần sau giảm trừ thuế</span>
            </div>
            <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-sky-500/5 rounded-full pointer-events-none"></div>
        </div>

        <!-- Estimated COGS / Gross Profit -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs relative overflow-hidden">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Giá vốn ước tính (COGS)</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs font-bold">
                    📦
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-700 tracking-tight">
                {{ number_format($estimatedCogs, 0, ',', '.') }} ₫
            </div>
            <div class="flex items-center justify-between mt-2 text-xs text-slate-500">
                <span>Định mức 65%</span>
                <span class="text-emerald-700 font-bold">Lãi gộp: +{{ number_format($estimatedGrossProfit, 0, ',', '.') }} ₫</span>
            </div>
            <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-emerald-500/5 rounded-full pointer-events-none"></div>
        </div>
    </div>

    <!-- Data Table Card & Export Bar -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
        
        <!-- Table Toolbar -->
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gradient-to-r from-orange-50/40 via-white to-slate-50/30">
            <div>
                <h3 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                    <span>Bảng Kê Hóa Đơn & Doanh Thu Quyết Toán</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-orange-100 text-orange-700">
                        {{ $orders->total() }} hóa đơn
                    </span>
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Kỳ: {{ $range['label'] }} • Thuế suất: {{ $vatRate }}% • Hóa đơn điện tử: {{ $electronicInvoicesSentCount }}/{{ $electronicInvoicesCount }} đã gửi
                </p>
            </div>

            <!-- Export Buttons -->
            <div class="flex items-center gap-2">
                <button type="button" onclick="window.print()" class="px-3 py-2 text-xs font-bold text-slate-700 hover:text-slate-900 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition shadow-2xs flex items-center gap-1.5" title="In trực tiếp bảng kê">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>In bảng kê</span>
                </button>

                <!-- Export Excel button: Tương thích 100% WPS Office & Excel không lỗi font -->
                <a href="{{ route('admin.accounting.export.tax', array_merge(request()->query(), ['format' => 'excel'])) }}" data-no-spa="true" download class="px-3.5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition shadow-2xs flex items-center gap-1.5" title="Xuất file Excel chuẩn tiếng Việt cho WPS Office và Microsoft Excel">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Xuất file Excel (.xls)</span>
                </a>

                <!-- Export CSV button -->
                <a href="{{ route('admin.accounting.export.tax', array_merge(request()->query(), ['format' => 'csv'])) }}" data-no-spa="true" download class="px-2.5 py-2 text-xs font-bold text-slate-600 hover:text-slate-900 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition shadow-2xs" title="Tải file CSV">
                    <span>CSV</span>
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="p-3.5 text-center w-12">STT</th>
                        <th class="p-3.5">Mã đơn</th>
                        <th class="p-3.5">Ngày đặt / Hoàn thành</th>
                        <th class="p-3.5">Khách hàng</th>
                        <th class="p-3.5">Phương thức</th>
                        <th class="p-3.5 text-right">Doanh thu chịu thuế</th>
                        <th class="p-3.5 text-right">Thuế VAT ({{ $vatRate }}%)</th>
                        <th class="p-3.5 text-right">Doanh thu chưa thuế</th>
                        <th class="p-3.5 text-center">Hóa đơn điện tử</th>
                        <th class="p-3.5 text-center w-20">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($orders as $idx => $order)
                        @php
                            $gross = (float) $order->total_amount;
                            $vatFactor = 1 + ($vatRate / 100);
                            $net = $vatFactor > 0 ? round($gross / $vatFactor, 2) : $gross;
                            $vat = $gross - $net;
                            $customerCode = $order->user?->customer_code ?? ($order->user_id ? 'KH-' . str_pad($order->user_id, 5, '0', STR_PAD_LEFT) : 'KH-GUEST');
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-3.5 text-center text-slate-400 font-semibold">
                                {{ $orders->firstItem() + $idx }}
                            </td>
                            <td class="p-3.5">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="font-extrabold text-orange-600 hover:text-orange-700 font-mono tracking-tight block">
                                    #{{ $order->order_code }}
                                </a>
                                <span class="text-[10px] text-slate-400 font-medium">
                                    {{ $order->order_status === 'completed' ? 'Hoàn thành' : $order->order_status }}
                                </span>
                            </td>
                            <td class="p-3.5 text-slate-600">
                                <div class="font-semibold">{{ $order->created_at->format('d/m/Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ $order->created_at->format('H:i') }}</div>
                            </td>
                            <td class="p-3.5">
                                <div class="font-bold text-slate-800">{{ $order->receiver_name }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $customerCode }} • {{ $order->receiver_phone }}</div>
                            </td>
                            <td class="p-3.5">
                                @if($order->payment_method === 'payos')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        PayOS QR
                                    </span>
                                @elseif($order->payment_method === 'cod')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        COD Tiền mặt
                                    </span>
                                @elseif($order->payment_method === 'bank_transfer')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                        VietQR
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700">
                                        {{ strtoupper($order->payment_method) }}
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-right font-black text-slate-900">
                                {{ number_format($gross, 0, ',', '.') }} ₫
                            </td>
                            <td class="p-3.5 text-right font-extrabold text-rose-600">
                                {{ number_format($vat, 0, ',', '.') }} ₫
                            </td>
                            <td class="p-3.5 text-right font-semibold text-sky-700">
                                {{ number_format($net, 0, ',', '.') }} ₫
                            </td>
                            <td class="p-3.5 text-center">
                                @if($order->receipt_type === 'electronic')
                                    @if($order->receipt_sent_at)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200" title="Đã gửi lúc {{ $order->receipt_sent_at->format('d/m/Y H:i') }}">
                                            ✓ Đã xuất HĐĐT
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                            Chờ gửi email
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
                                        Biên lai giấy
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="p-1.5 text-slate-400 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition" title="Xem Hóa đơn E-Receipt">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="p-1.5 text-slate-400 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition" title="Xem chi tiết đơn hàng">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="p-8 text-center text-slate-400">
                                <div class="max-w-sm mx-auto space-y-2">
                                    <div class="text-3xl">📭</div>
                                    <p class="font-bold text-slate-600 text-sm">Không có dữ liệu đơn hàng trong kỳ này</p>
                                    <p class="text-xs text-slate-400">Hãy thử đổi khoảng thời gian hoặc điều chỉnh bộ lọc trạng thái để xem dữ liệu.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $orders->links() }}
            </div>
        @endif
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
</script>
@endsection
