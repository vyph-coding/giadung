@php
    $logoPath = public_path('images/logo.png');
    $logoExists = file_exists($logoPath);
    $paidAt = optional($order->payment?->paid_at ?? $order->updated_at)->format('d/m/Y H:i');
    $customerCode = $order->user?->customer_code ?? ($order->user_id ? 'KH-' . str_pad($order->user_id, 5, '0', STR_PAD_LEFT) : 'KH-GUEST');
    
    $paymentMethodNames = [
        'payos' => 'Cổng thanh toán trực tuyến PayOS (QR / Thẻ ATM / Visa / Mastercard)',
        'bank_transfer' => 'Chuyển khoản ngân hàng trực tiếp (VietQR)',
        'cod' => 'Thanh toán tiền mặt khi nhận hàng (COD)',
        'installment' => 'Mua trước trả sau / Trả góp định kỳ 0%',
    ];
    $paymentMethodLabel = $paymentMethodNames[$order->payment_method] ?? strtoupper($order->payment_method);
@endphp

<!-- Main Invoice Paper Card -->
<div class="receipt-paper bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-lg mx-auto w-full max-w-[640px] text-slate-800 transition-all font-sans">
    
    <!-- Top Orange Accent Bar -->
    <div class="h-1.5 w-full bg-gradient-to-r from-orange-600 via-orange-500 to-amber-400"></div>

    <!-- Header with Brand & Payment Badge -->
    <div class="px-6 sm:px-8 pt-7 pb-5 bg-white border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            @if($logoExists)
                <img src="{{ asset('images/logo.png') }}" alt="GiaDụngPro" class="h-9 w-auto object-contain">
            @endif
            <div>
                <div class="text-xl sm:text-2xl font-black text-orange-600 tracking-tight uppercase leading-none">
                    GiaDụng<span class="text-slate-900">Pro</span>
                </div>
                <div class="text-[11px] text-slate-500 font-medium mt-1">
                    Khởi Nguồn Tiện Nghi, Vẹn Tròn Đẳng Cấp
                </div>
            </div>
        </div>

        <div>
            @if($order->payment_status === 'paid')
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 border border-emerald-200 rounded-full text-xs font-bold text-emerald-700 tracking-wide">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    ĐÃ THANH TOÁN
                </span>
            @elseif($order->payment_status === 'failed')
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 border border-rose-200 rounded-full text-xs font-bold text-rose-700 tracking-wide">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    THANH TOÁN THẤT BẠI
                </span>
            @elseif($order->payment_status === 'refunded')
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-purple-50 border border-purple-200 rounded-full text-xs font-bold text-purple-700 tracking-wide">
                    ĐÃ HOÀN TIỀN
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 border border-amber-200 rounded-full text-xs font-bold text-amber-700 tracking-wide">
                    ⏳ CHƯA THANH TOÁN
                </span>
            @endif
        </div>
    </div>

    <!-- Receipt Hero Title -->
    <div class="px-6 sm:px-8 py-5 bg-slate-50/70 border-b border-slate-200">
        <div class="text-[11px] font-extrabold text-orange-500 uppercase tracking-widest">
            HÓA ĐƠN ĐIỆN TỬ (E-RECEIPT)
        </div>
        <h3 class="text-xl font-black text-slate-900 mt-1 mb-1 leading-snug">
            @if($order->payment_status === 'paid')
                Xác Nhận Thanh Toán Thành Công
            @else
                Xác Nhận Thông Tin Đơn Hàng
            @endif
        </h3>
        <p class="text-xs text-slate-600 leading-relaxed">
            Cảm ơn quý khách <strong class="text-slate-800">{{ $order->receiver_name }}</strong> đã mua sắm tại GiaDụngPro. Dưới đây là biên lai thanh toán điện tử hợp lệ của quý khách.
        </p>
    </div>

    <!-- Order Key Meta Info Grid -->
    <div class="px-6 sm:px-8 py-5 bg-white">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs">
            <div class="space-y-3">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">MÃ ĐƠN HÀNG:</span>
                    <span class="text-sm font-extrabold text-orange-600 font-mono tracking-tight">#{{ $order->order_code }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">MÃ KHÁCH HÀNG:</span>
                    <span class="text-xs font-bold text-slate-800 font-mono">{{ $customerCode }}</span>
                </div>
            </div>

            <div class="space-y-3">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">
                        {{ $order->payment_status === 'paid' ? 'THỜI GIAN THANH TOÁN:' : 'THỜI GIAN ĐẶT HÀNG:' }}
                    </span>
                    <span class="text-xs font-bold text-slate-800">
                        {{ $order->payment_status === 'paid' ? $paidAt : $order->created_at->format('d/m/Y H:i') }}
                    </span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">PHƯƠNG THỨC THANH TOÁN:</span>
                    <span class="text-xs font-semibold text-slate-800 block leading-tight">{{ $paymentMethodLabel }}</span>
                    @if($order->payment && $order->payment->transaction_reference)
                        <span class="text-[11px] font-bold text-sky-700 font-mono block mt-1">
                            Mã GD: {{ $order->payment->transaction_reference }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Customer & Shipping Address Info -->
    <div class="px-6 sm:px-8 pb-4">
        <div class="pt-4 border-t border-dashed border-slate-200 text-xs leading-relaxed">
            <div class="text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-2">
                Thông tin người nhận & Địa chỉ giao hàng:
            </div>
            <div class="space-y-1 text-slate-700">
                <p><strong>Người nhận:</strong> {{ $order->receiver_name }} ({{ $order->receiver_phone }})</p>
                <p><strong>Email nhận biên lai:</strong> <span class="font-mono text-slate-900">{{ $order->receipt_email ?: $order->receiver_email }}</span></p>
                <p><strong>Địa chỉ giao:</strong> {{ $order->address }}, {{ $order->ward }}, {{ $order->district }}, {{ $order->province }}</p>
                @if($order->note)
                    <p class="text-slate-500 italic mt-1 bg-slate-50 p-2 rounded border border-slate-100">
                        <strong>Ghi chú:</strong> "{{ $order->note }}"
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="px-6 sm:px-8 py-3">
        <div class="text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-2.5">
            Chi tiết sản phẩm đã mua
        </div>
        <div class="border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="p-3">Sản phẩm</th>
                        <th class="p-3 text-center w-14">SL</th>
                        <th class="p-3 text-right w-28">Thành tiền</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="p-3 align-top">
                                <div class="font-bold text-slate-900 text-xs leading-snug">
                                    {{ $item->product_name }}
                                </div>
                                @if($item->color || $item->size)
                                    <div class="text-[10px] text-slate-500 mt-0.5">
                                        Phân loại:
                                        @if($item->color) Màu: {{ $item->color->name }} @endif
                                        @if($item->size) | Size: {{ $item->size->name }} @endif
                                    </div>
                                @endif
                                @if($item->warranty)
                                    <div class="text-[10px] font-semibold text-amber-600 mt-0.5">
                                        + BH: {{ $item->warranty->name }} ({{ $item->warranty->duration_months }} tháng)
                                    </div>
                                @endif
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    Đơn giá: {{ number_format($item->price, 0, ',', '.') }} ₫
                                </div>
                            </td>
                            <td class="p-3 align-top text-center font-bold text-slate-700">
                                {{ $item->quantity }}
                            </td>
                            <td class="p-3 align-top text-right font-bold text-slate-900">
                                {{ number_format($item->total, 0, ',', '.') }} ₫
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Summary Calculations -->
    <div class="px-6 sm:px-8 py-4">
        <div class="flex justify-end">
            <div class="w-full sm:w-3/5 space-y-2 text-xs text-slate-600">
                <div class="flex justify-between">
                    <span>Tổng tiền hàng (Tạm tính):</span>
                    <span class="font-bold text-slate-900">{{ number_format($order->subtotal, 0, ',', '.') }} ₫</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-rose-600 font-medium">
                        <span>Giảm giá sản phẩm {{ $order->coupon_code && (!$order->shipping_discount || $order->shipping_discount <= 0) ? '(' . $order->coupon_code . ')' : '' }}:</span>
                        <span class="font-bold">-{{ number_format($order->discount_amount, 0, ',', '.') }} ₫</span>
                    </div>
                @endif
                <div class="flex justify-between">
                    <span>Phí vận chuyển giao hàng:</span>
                    <span class="font-bold text-slate-900">
                        {{ $order->shipping_fee > 0 ? number_format($order->shipping_fee, 0, ',', '.') . ' ₫' : 'Miễn phí' }}
                    </span>
                </div>
                @if($order->shipping_discount > 0)
                    <div class="flex justify-between text-emerald-600 font-medium">
                        <span>Giảm phí vận chuyển {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}:</span>
                        <span class="font-bold">-{{ number_format($order->shipping_discount, 0, ',', '.') }} ₫</span>
                    </div>
                @endif
                <div class="pt-2 border-t-2 border-slate-200 flex justify-between items-baseline">
                    <span class="text-xs sm:text-sm font-extrabold text-slate-900 uppercase">
                        {{ $order->payment_status === 'paid' ? 'TỔNG CỘNG ĐÃ THANH TOÁN:' : 'TỔNG CỘNG ĐƠN HÀNG:' }}
                    </span>
                    <span class="text-base sm:text-lg font-black text-orange-600">
                        {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Legal / Guarantee Note -->
    <div class="px-6 sm:px-8 py-4 bg-slate-50 border-t border-b border-slate-200 text-[11px] text-slate-500 leading-relaxed">
        <strong class="text-slate-700 block mb-1">Ghi chú hóa đơn điện tử:</strong>
        <p>• Đây là biên lai thanh toán điện tử chính thức được tạo tự động từ hệ thống GiaDụngPro.</p>
        <p>• Biên lai này có giá trị xác nhận quý khách đã hoàn tất nghĩa vụ thanh toán hoặc đặt hàng cho đơn #{{ $order->order_code }}.</p>
        <p>• Quý khách vui lòng lưu giữ mã hóa đơn này để làm căn cứ bảo hành chính hãng và đổi trả khi cần thiết.</p>
    </div>

    <!-- Footer -->
    <div class="px-6 sm:px-8 py-6 bg-slate-900 text-slate-400 text-center text-xs">
        <div class="text-sm font-extrabold text-white tracking-wide uppercase">
            GiaDụng<span class="text-orange-500">Pro</span> Official Store
        </div>
        <div class="text-[11px] text-slate-300 mt-1">
            Hệ thống phân phối thiết bị gia dụng và đồ dùng nhà bếp cao cấp chính hãng
        </div>
        <div class="my-3 border-t border-slate-800"></div>
        <p class="text-[11px] text-slate-400 leading-relaxed">
            📞 Hotline hỗ trợ 24/7: <strong class="text-white">1900 8888</strong> &nbsp;|&nbsp; ✉️ Email: <strong class="text-white">hotro@giadungpro.vn</strong><br>
            🏢 Địa chỉ: 123 Đường Công Nghệ, Khu Đô Thị Mới, Hà Nội / TP.HCM<br>
            🌐 Website: <a href="{{ url('/') }}" target="_blank" class="text-orange-400 hover:underline font-semibold">giadungpro.vn</a>
        </p>
        <div class="text-[10px] text-slate-400 mt-3">
            © {{ date('Y') }} GiaDụngPro. Tất cả các quyền được bảo lưu. Hóa đơn điện tử lưu trữ trên hệ thống quản trị.
        </div>
    </div>

</div>
