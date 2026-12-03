@extends('layouts.admin')

@section('title', 'Phân Tích Doanh Thu - GiaDụngPro')

@section('content')
<div class="space-y-6">

    <!-- Header Navigation Tabs -->
    @include('admin.accounting.partials.header-tabs', [
        'title' => 'Báo Cáo & Phân Tích Doanh Thu',
        'subtitle' => 'Biểu đồ tăng trưởng, cơ cấu doanh thu theo phương thức thanh toán và sản phẩm đóng góp lớn nhất.',
    ])

    <!-- Filter Card -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
        <form action="{{ route('admin.accounting.revenue') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div>
                    <label for="period" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kỳ báo cáo</label>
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
                    <label for="order_status" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Trạng thái đơn</label>
                    <select id="order_status" name="order_status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 font-semibold text-slate-700">
                        <option value="completed" {{ $orderStatus === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                        <option value="all" {{ $orderStatus === 'all' ? 'selected' : '' }}>Tất cả (Trừ đã hủy)</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full py-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-xs transition">
                        Áp dụng bộ lọc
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

    <!-- Revenue KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Tổng doanh thu kỳ này</div>
            <div class="text-2xl font-black text-slate-900 tracking-tight">
                {{ number_format($grossRevenue, 0, ',', '.') }} ₫
            </div>
            <p class="text-xs text-slate-500 mt-1">Kỳ: {{ $range['label'] }}</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Tổng số đơn hàng</div>
            <div class="text-2xl font-black text-orange-600 tracking-tight">
                {{ number_format($totalOrders, 0, ',', '.') }} đơn
            </div>
            <p class="text-xs text-slate-500 mt-1">Đơn hàng đóng góp doanh thu</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Giá trị trung bình đơn (AOV)</div>
            <div class="text-2xl font-black text-sky-600 tracking-tight">
                {{ number_format($averageOrderValue, 0, ',', '.') }} ₫
            </div>
            <p class="text-xs text-slate-500 mt-1">Doanh thu bình quân mỗi đơn</p>
        </div>
    </div>

    <!-- Charts & Breakdown Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Line Chart -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-800 text-sm">Xu hướng tăng trưởng doanh thu</h3>
                <span class="text-xs font-semibold text-slate-400">{{ $range['label'] }}</span>
            </div>
            <div class="h-64 sm:h-72 w-full">
                <canvas id="revenueTrendChart"></canvas>
            </div>
        </div>

        <!-- Payment Method Breakdown -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-800 text-sm">Cơ cấu phương thức thanh toán</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Tỷ trọng doanh thu theo từng kênh</p>
            </div>
            
            <div class="space-y-3 pt-2">
                @php
                    $methodLabels = [
                        'payos' => ['name' => 'PayOS VietQR', 'color' => 'bg-blue-500'],
                        'bank_transfer' => ['name' => 'Chuyển khoản trực tiếp', 'color' => 'bg-sky-500'],
                        'cod' => ['name' => 'Thu tiền khi nhận (COD)', 'color' => 'bg-amber-500'],
                        'installment' => ['name' => 'Trả góp 0%', 'color' => 'bg-purple-500'],
                    ];
                @endphp
                @forelse($paymentMethodsBreakdown as $mb)
                    @php
                        $cfg = $methodLabels[$mb->payment_method] ?? ['name' => strtoupper($mb->payment_method), 'color' => 'bg-slate-400'];
                        $percent = $grossRevenue > 0 ? round(($mb->total / $grossRevenue) * 100, 1) : 0;
                    @endphp
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs font-semibold">
                            <span class="text-slate-700">{{ $cfg['name'] }} ({{ $mb->count }} đơn)</span>
                            <span class="text-slate-900 font-bold">{{ number_format($mb->total, 0, ',', '.') }} ₫ ({{ $percent }}%)</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="{{ $cfg['color'] }} h-2 rounded-full transition-all" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic text-center py-4">Chưa có dữ liệu thanh toán trong kỳ</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Top Products Revenue Table -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs overflow-hidden">
        <div class="border-b border-slate-100 pb-3 mb-4">
            <h3 class="font-bold text-slate-800 text-sm">Top sản phẩm đóng góp doanh thu cao nhất</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">Các mặt hàng thiết bị gia dụng bán chạy nhất trong kỳ</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="p-3">Sản phẩm</th>
                        <th class="p-3 text-center">Mã hàng</th>
                        <th class="p-3 text-center">Số lượng bán</th>
                        <th class="p-3 text-right">Doanh thu thu về</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($topProducts as $tp)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3 font-bold text-slate-800">{{ $tp->product_name }}</td>
                            <td class="p-3 text-center font-mono text-slate-500">{{ $tp->product_code }}</td>
                            <td class="p-3 text-center font-bold text-slate-700">{{ $tp->total_qty }}</td>
                            <td class="p-3 text-right font-black text-orange-600">{{ number_format($tp->total_revenue, 0, ',', '.') }} ₫</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-slate-400">Không có dữ liệu sản phẩm trong kỳ</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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

    function renderRevenueChart() {
        const canvas = document.getElementById('revenueTrendChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        if (window.currentRevenueTrendChart instanceof Chart) {
            window.currentRevenueTrendChart.destroy();
        }

        window.currentRevenueTrendChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: {!! json_encode($chartValues) !!},
                    borderColor: '#ea580c',
                    backgroundColor: 'rgba(234, 88, 12, 0.08)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#ea580c',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' ₫';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) return (value / 1000000) + 'M';
                                if (value >= 1000) return (value / 1000) + 'k';
                                return value;
                            }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', renderRevenueChart);
    } else {
        renderRevenueChart();
    }
</script>
@endsection
