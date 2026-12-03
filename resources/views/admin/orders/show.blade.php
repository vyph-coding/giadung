@extends('layouts.admin')

@section('title', 'Đơn hàng ' . $order->order_code . ' - GiaDụngPro')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-slate-500 hover:text-orange-500 flex items-center gap-1 mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Quay lại danh sách đơn hàng
                </a>
                <h2 class="font-bold text-slate-800 text-lg">Chi tiết đơn hàng: {{ $order->order_code }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">Đặt ngày: {{ $order->created_at->format('H:i d/m/Y') }}</p>
            </div>

            <!-- Status Badges Highlight -->
            <div class="flex flex-wrap items-center gap-2">
                <!-- Payment Status Badge -->
                @if($order->payment_status === 'paid')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-xl border border-emerald-200 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        Đã thanh toán
                    </span>
                @elseif($order->payment_status === 'failed')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-700 text-xs font-bold rounded-xl border border-rose-200 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Thất bại
                    </span>
                @elseif($order->payment_status === 'refunded')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-purple-50 text-purple-700 text-xs font-bold rounded-xl border border-purple-200 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                        Đã hoàn tiền
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-xl border border-amber-200 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Chưa thanh toán
                    </span>
                @endif

                <!-- Order Status Badge -->
                @if($order->order_status === 'completed')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-xl border border-emerald-200 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l5-5z" clip-rule="evenodd"></path></svg>
                        Hoàn thành
                    </span>
                @elseif($order->order_status === 'cancelled')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-700 text-xs font-bold rounded-xl border border-rose-200 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Đã hủy đơn {{ $order->cancelled_at ? '(' . $order->cancelled_at->format('H:i d/m') . ')' : '' }}
                    </span>
                @elseif($order->order_status === 'pending')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-xl border border-amber-200 shadow-2xs animate-pulse">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Chờ xác nhận
                    </span>
                @elseif($order->order_status === 'confirmed')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-sky-50 text-sky-700 text-xs font-bold rounded-xl border border-sky-200 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Đã xác nhận
                    </span>
                @elseif($order->order_status === 'processing')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-xl border border-indigo-200 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        Đang chuẩn bị
                    </span>
                @elseif($order->order_status === 'shipping')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-xl border border-blue-200 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                        Đang giao hàng
                    </span>
                @endif
            </div>

            <!-- Invoice Actions Header Buttons -->
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-orange-50 text-slate-700 hover:text-orange-600 border border-slate-200 hover:border-orange-200 text-xs font-bold rounded-xl shadow-2xs transition-all">
                    <svg class="w-3.5 h-3.5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    In hóa đơn
                </a>
                <a href="#electronic-invoice-section" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold rounded-xl shadow-2xs transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Xem Hóa đơn điện tử
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Panel: Delivery information & Update status form -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Status Update Form -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
                    <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-2 mb-4">Cập nhật trạng thái</h3>
                    
                    <form id="orderStatusForm" action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-4" data-no-live-filter="true" onsubmit="return validateOrderStatusForm(event)">
                        @csrf
                        @method('PUT')

                        <!-- Order Status -->
                        <div>
                            <label for="order_status" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Trạng thái đơn hàng</label>
                            <select id="order_status" name="order_status" onchange="checkOrderStatusChange()" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 focus:bg-white transition"
                                {{ $order->order_status === 'cancelled' || $order->order_status === 'completed' ? 'disabled' : '' }}>
                                <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                                <option value="confirmed" {{ $order->order_status === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                                <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Đang chuẩn bị hàng</option>
                                <option value="shipping" {{ $order->order_status === 'shipping' ? 'selected' : '' }}>Đang giao hàng</option>
                                <option value="completed" {{ $order->order_status === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                                <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                            </select>
                        </div>

                        <!-- Payment Status -->
                        <div>
                            <label for="payment_status" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Trạng thái thanh toán</label>
                            <select id="payment_status" name="payment_status" onchange="checkOrderStatusChange()" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 focus:bg-white transition"
                                {{ $order->order_status === 'cancelled' ? 'disabled' : '' }}>
                                <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Chưa thanh toán</option>
                                <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                                <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Thanh toán thất bại</option>
                                <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
                            </select>
                        </div>

                        <!-- In-form Alert for unpaid completed restriction -->
                        <div id="unpaidWarningAlert" class="hidden p-3 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 text-[11px] leading-relaxed">
                            <div class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <div>
                                    <strong class="font-bold text-amber-900 block">Chưa thể hoàn thành:</strong>
                                    <span>Đơn hàng chưa thanh toán. Vui lòng cập nhật trạng thái <strong>'Đã thanh toán'</strong> trước khi Hoàn thành.</span>
                                </div>
                            </div>
                        </div>

                        @if($order->order_status !== 'cancelled' && $order->order_status !== 'completed')
                            <button type="submit" id="btnSubmitOrderStatus" class="w-full py-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-xs transition-all">
                                Lưu cập nhật
                            </button>
                        @else
                            <p class="text-[10px] text-slate-400 italic text-center">Đơn hàng ở trạng thái cuối (Đã hủy/Hoàn thành), không thể cập nhật thêm.</p>
                        @endif
                    </form>
                </div>

                <!-- Customer Details Card -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs">
                    <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-2 mb-4">Người mua hàng</h3>
                    <ul class="space-y-2.5 text-xs text-slate-655 text-slate-700">
                        <li>
                            <strong class="text-slate-800 block">Tên tài khoản:</strong>
                            {{ $order->user->name }}
                        </li>
                        <li>
                            <strong class="text-slate-800 block">Email đăng ký:</strong>
                            {{ $order->user->email }}
                        </li>
                        <li>
                            <strong class="text-slate-800 block">Số điện thoại liên hệ:</strong>
                            {{ $order->user->phone ?? 'Chưa cập nhật' }}
                        </li>
                    </ul>
                </div>

                <!-- Delivery Details Card -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-2 mb-3">Địa chỉ giao hàng</h3>
                        <ul class="space-y-2 text-xs text-slate-700">
                            <li><strong>Người nhận:</strong> {{ $order->receiver_name }}</li>
                            <li><strong>Số điện thoại:</strong> {{ $order->receiver_phone }}</li>
                            <li><strong>Địa chỉ:</strong> {{ $order->address }}, {{ $order->ward }}, {{ $order->district }}, {{ $order->province }}</li>
                            @if($order->est_delivery_start && $order->est_delivery_end)
                                <li class="p-2 bg-orange-50 border border-orange-100 rounded-lg text-[11px]">
                                    <span class="text-orange-700 font-bold block uppercase tracking-wider text-[9px] mb-0.5">Dự kiến nhận hàng:</span>
                                    Từ ngày {{ $order->est_delivery_start->format('d/m/Y') }} đến ngày {{ $order->est_delivery_end->format('d/m/Y') }}
                                </li>
                            @endif
                            @if($order->note)
                                <li>
                                    <strong>Ghi chú:</strong>
                                    <span class="text-slate-500 bg-slate-50 p-1.5 rounded block border border-slate-100 mt-1 italic">{{ $order->note }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- Receipt options -->
                    <div class="border-t border-slate-100 pt-3">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-bold text-slate-800 text-sm">Biên lai / Hóa đơn</h3>
                            @if($order->payment_status === 'paid')
                                <form action="{{ route('admin.orders.send-receipt', $order->id) }}" method="POST" data-no-live-filter="true" onsubmit="return confirm('Bạn có muốn gửi hóa đơn điện tử tới email {{ $order->receipt_email ?: $order->receiver_email }}?');">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 text-[11px] font-bold rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-600 border border-orange-200 transition-all flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        {{ $order->receipt_sent_at ? 'Gửi lại email' : 'Gửi qua email' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                        <p class="text-xs text-slate-700">
                            Hình thức: 
                            <strong class="text-slate-900">
                                @if($order->receipt_type === 'electronic')
                                    <span class="inline-flex items-center gap-1 text-emerald-600 font-bold">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Biên lai điện tử (E-Receipt)
                                    </span>
                                @else
                                    Biên lai giấy (Gửi cùng hàng)
                                @endif
                            </strong>
                        </p>
                        @if($order->receipt_type === 'electronic')
                            <p class="text-xs text-slate-700 mt-1">Email nhận: <strong class="text-slate-900 font-mono">{{ $order->receipt_email ?: $order->receiver_email }}</strong></p>
                            @if($order->receipt_sent_at)
                                <p class="text-[11px] text-emerald-600 font-semibold mt-1 flex items-center gap-1">
                                    ✓ Đã gửi lúc: {{ $order->receipt_sent_at->format('d/m/Y H:i') }}
                                </p>
                            @elseif($order->payment_status === 'paid')
                                <p class="text-[11px] text-amber-600 font-semibold mt-1">
                                    ⏳ Đang chờ gửi email biên lai
                                </p>
                            @else
                                <p class="text-[11px] text-slate-400 mt-1 italic">
                                    (Hóa đơn sẽ tự động gửi qua email ngay khi đơn hàng chuyển sang trạng thái "Đã thanh toán")
                                </p>
                            @endif
                        @endif

                        <!-- Fast Actions for Invoice -->
                        <div class="mt-3 pt-2.5 border-t border-slate-100 grid grid-cols-2 gap-2">
                            <button type="button" onclick="openInvoiceModal()" class="py-1.5 px-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] rounded-lg transition text-center flex items-center justify-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Xem hóa đơn
                            </button>
                            <a href="{{ route('admin.orders.invoice', $order->id) }}?print=1" target="_blank" class="py-1.5 px-2 bg-orange-50 hover:bg-orange-100 text-orange-600 border border-orange-200 font-bold text-[11px] rounded-lg transition text-center flex items-center justify-center gap-1">
                                <svg class="w-3.5 h-3.5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                In hóa đơn
                            </a>
                        </div>
                    </div>

                    <!-- Payment details -->
                    <div class="border-t border-slate-100 pt-3">
                        <h3 class="font-bold text-slate-800 text-sm mb-2">Phương thức thanh toán</h3>
                        <p class="text-xs text-slate-700">
                            Phương thức: <strong class="text-slate-900">
                                @if($order->payment_method === 'payos')
                                    <span class="text-blue-600 font-bold">Thanh toán tự động PayOS</span>
                                @elseif($order->payment_method === 'cod')
                                    Thanh toán khi nhận hàng (COD)
                                @elseif($order->payment_method === 'bank_transfer')
                                    Chuyển khoản VietQR
                                @elseif($order->payment_method === 'installment')
                                    Trả góp 0%
                                @else
                                    {{ strtoupper($order->payment_method) }}
                                @endif
                            </strong>
                        </p>
                        @if($order->payment_method === 'payos')
                            <div class="mt-2 p-2.5 bg-blue-50/70 border border-blue-100 rounded-lg text-xs space-y-1">
                                <p>Cổng: <strong class="text-blue-700">PayOS VietQR</strong></p>
                                @if($order->payos_order_code)
                                    <p>Mã đơn PayOS: <strong class="text-slate-800">{{ $order->payos_order_code }}</strong></p>
                                @endif
                                @if($order->payment && $order->payment->transaction_reference)
                                    <p>Mã GD ngân hàng: <strong class="text-emerald-700">{{ $order->payment->transaction_reference }}</strong></p>
                                @endif
                            </div>
                        @endif
                        @if($order->payment_method === 'installment')
                            <div class="mt-2 p-2 bg-slate-50 border border-slate-100 rounded-lg text-xs">
                                <p>Kỳ hạn: <strong>{{ $order->installment_months }} tháng</strong></p>
                                <p>Mỗi tháng: <strong class="text-orange-500 font-extrabold">{{ number_format($order->installment_monthly_amount, 0, ',', '.') }} ₫</strong></p>
                            </div>
                        @endif
                    </div>

                    <!-- Quản lý Giao hàng & Thu COD -->
                    <div class="border-t border-slate-100 pt-3 space-y-3">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center justify-between">
                            <span>Quản lý giao hàng & COD</span>
                            <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-slate-100 text-slate-600">3 Lớp Bảo Vệ</span>
                        </h3>

                        <!-- Shipper phụ trách -->
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-xs space-y-2">
                            <span class="text-slate-400 block text-[11px] font-semibold">Nhân viên giao hàng:</span>
                            @if($order->shipper)
                                <div class="font-bold text-slate-900 flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <span>🚚</span>
                                        <span>{{ $order->shipper->name }}</span>
                                        <span class="text-[11px] font-normal text-slate-400">({{ $order->shipper->phone ?? '-' }})</span>
                                    </div>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-sky-100 text-sky-800 font-bold">
                                        Đã phân công
                                    </span>
                                </div>
                            @else
                                <div class="text-slate-500 italic text-[11px]">Chưa có shipper nhận đơn</div>
                            @endif

                            <!-- Dành cho Admin / Quản lý Kho: Dropdown chọn và chỉ định Shipper -->
                            @if(auth()->user()->isAdmin() || auth()->user()->isWarehouse())
                                <form action="{{ route('admin.orders.assign-shipper', $order->id) }}" method="POST" class="pt-2 border-t border-slate-200/70 space-y-2">
                                    @csrf
                                    @method('PUT')
                                    <label class="block text-[11px] font-bold text-slate-700">
                                        Chỉ định Shipper giao hàng:
                                    </label>
                                    <select name="shipper_id" class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-800 focus:outline-none focus:ring-1 focus:ring-orange-500">
                                        <option value="">-- Chưa chỉ định (Để trống) --</option>
                                        @foreach($shippers as $shp)
                                            <option value="{{ $shp->id }}" {{ $order->shipper_id == $shp->id ? 'selected' : '' }}>
                                                🚚 {{ $shp->name }} (Giữ: {{ number_format($shp->current_cash_on_hand, 0, ',', '.') }}đ / HM: {{ number_format($shp->effective_cod_limit, 0, ',', '.') }}đ)
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="flex gap-2">
                                        <button type="submit" class="flex-grow py-1.5 px-3 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-lg transition shadow-2xs">
                                            Lưu phân công
                                        </button>
                                        @if($order->shipper_id)
                                            <button type="button" onclick="this.form.shipper_id.value=''; this.form.submit();" class="py-1.5 px-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs rounded-lg transition" title="Hủy phân công">
                                                Hủy gán
                                            </button>
                                        @endif
                                    </div>
                                </form>
                            @elseif(auth()->user()->isShipper())
                                <!-- Dành cho Shipper: Tự bấm nhận đơn -->
                                @if(empty($order->shipper_id) && in_array($order->order_status, ['confirmed', 'processing']))
                                    <form action="{{ route('admin.orders.assign-to-me', $order->id) }}" method="POST" class="mt-2" onsubmit="return confirm('Bạn muốn nhận giao đơn hàng này?')">
                                        @csrf
                                        <button type="submit" class="w-full py-1.5 px-3 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-lg transition shadow-2xs">
                                            ⚡ Nhận giao đơn này
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>

                        <!-- Trạng thái COD nếu đơn hoàn thành -->
                        @if($order->cod_received_type)
                            <div class="p-3 rounded-xl border {{ $order->cod_received_type === 'payos' ? 'bg-sky-50 border-sky-200' : 'bg-amber-50 border-amber-200' }} text-xs space-y-1.5">
                                <span class="text-[10px] uppercase font-bold tracking-wider {{ $order->cod_received_type === 'payos' ? 'text-sky-800' : 'text-amber-800' }} block">
                                    Hình thức thu COD tại điểm
                                </span>
                                @if($order->cod_received_type === 'payos')
                                    <div class="font-bold text-sky-900">
                                        📱 Khách quét VietQR PayOS
                                    </div>
                                    <div class="text-[11px] text-sky-700">
                                        Tiền đã chuyển thẳng vào tài khoản Shop (không qua tay shipper).
                                    </div>
                                @else
                                    <div class="font-bold text-amber-900">
                                        💵 Thu tiền mặt COD
                                    </div>
                                    <div class="text-[11px] text-amber-800">
                                        Thu lúc: {{ $order->cod_collected_at ? $order->cod_collected_at->format('H:i d/m/Y') : '-' }}
                                    </div>
                                    <div class="pt-1 border-t border-amber-200/60 flex items-center justify-between text-[11px]">
                                        <span>Đối soát quỹ shop:</span>
                                        @if($order->cod_reconciled_at)
                                            <span class="font-bold text-emerald-700">✓ Đã đối soát ({{ $order->cod_reconciled_at->format('d/m/Y') }})</span>
                                        @else
                                            <span class="font-bold text-amber-700">⏳ Chưa đối soát (Shipper đang giữ)</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @elseif($order->order_status === 'shipping')
                            <!-- Nút hành động giao hàng nhanh cho Shipper -->
                            <div class="p-3 bg-orange-50/70 border border-orange-200 rounded-xl space-y-2">
                                <span class="text-xs font-bold text-orange-900 block">Xác nhận giao hàng tại điểm:</span>
                                <div class="grid grid-cols-2 gap-2">
                                    <form action="{{ route('admin.orders.confirm-delivery', $order->id) }}" method="POST" onsubmit="return confirm('Xác nhận khách đã quét mã PayOS thành công?')">
                                        @csrf
                                        <input type="hidden" name="payment_type" value="payos">
                                        <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] rounded-lg transition shadow-2xs">
                                            📱 Quét PayOS
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.orders.confirm-delivery', $order->id) }}" method="POST" onsubmit="return confirm('Xác nhận đã thu đủ tiền mặt COD ' + '{{ number_format($order->total_amount, 0, ',', '.') }}đ' + '?')">
                                        @csrf
                                        <input type="hidden" name="payment_type" value="cash">
                                        <button type="submit" class="w-full py-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-[11px] rounded-lg transition shadow-2xs">
                                            💵 Thu tiền mặt
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Panel: Products & Pricing calculation -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs">
                    <table class="w-full text-left border-collapse text-xs text-slate-755 text-slate-800">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase">
                                <th class="p-4">Sản phẩm</th>
                                <th class="p-4 text-center">Đơn giá</th>
                                <th class="p-4 text-center">Số lượng</th>
                                <th class="p-4 text-right">Tổng cộng</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($order->items as $item)
                                <tr>
                                    <!-- Product details -->
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-slate-50 border border-slate-200 rounded-lg overflow-hidden flex-shrink-0">
                                                @if($item->product_image)
                                                    <img src="{{ $item->product_image_url }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-350">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-slate-800">{{ $item->product_name }}</h4>
                                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                                    <span class="text-[10px] text-slate-400 font-semibold uppercase">Mã: {{ $item->product_code }}</span>
                                                    @if($item->color)
                                                        <span class="inline-flex items-center gap-1 text-[11px] bg-slate-100 text-slate-700 px-2 py-0.5 rounded font-medium">
                                                            <span class="w-2 h-2 rounded-full inline-block border border-slate-300" style="background-color: {{ $item->color->hex_code ?? '#ccc' }}"></span>
                                                            Màu: {{ $item->color->name }}
                                                        </span>
                                                    @endif
                                                    @if($item->size)
                                                        <span class="inline-flex items-center text-[11px] bg-slate-100 text-slate-700 px-2 py-0.5 rounded font-medium">
                                                            Size: {{ $item->size->name }}
                                                        </span>
                                                    @endif
                                                    @if($item->warranty)
                                                        <span class="inline-flex items-center text-[11px] bg-amber-50 text-amber-700 border border-amber-200 px-2 py-0.5 rounded font-medium">
                                                            BH: {{ $item->warranty->name }} ({{ $item->warranty->duration_months }} tháng)
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Price -->
                                    <td class="p-4 text-center font-semibold">
                                        {{ number_format($item->price, 0, ',', '.') }} ₫
                                    </td>

                                    <!-- Qty -->
                                    <td class="p-4 text-center font-bold">
                                        {{ $item->quantity }}
                                    </td>

                                    <!-- Item Total -->
                                    <td class="p-4 text-right font-extrabold text-slate-900">
                                        {{ number_format($item->total, 0, ',', '.') }} ₫
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Price computation panel -->
                    <div class="bg-slate-50 p-6 border-t border-slate-100 space-y-3.5 text-xs text-slate-600">
                        <div class="flex justify-between">
                            <span>Tạm tính</span>
                            <span class="font-bold text-slate-800">{{ number_format($order->subtotal, 0, ',', '.') }} ₫</span>
                        </div>
                        @if($order->discount_amount > 0)
                            <div class="flex justify-between text-rose-600">
                                <span>Giảm giá sản phẩm @if($order->coupon_code && (!$order->shipping_discount || $order->shipping_discount <= 0)) (Mã: {{ $order->coupon_code }}) @endif</span>
                                <span class="font-bold">-{{ number_format($order->discount_amount, 0, ',', '.') }} ₫</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span>Phí vận chuyển</span>
                            <span class="font-bold text-slate-800">
                                @if($order->shipping_fee == 0)
                                    Miễn phí
                                @else
                                    {{ number_format($order->shipping_fee, 0, ',', '.') }} ₫
                                @endif
                            </span>
                        </div>
                        @if($order->shipping_discount > 0)
                            <div class="flex justify-between text-emerald-600">
                                <span>Giảm phí vận chuyển @if($order->coupon_code) (Mã: {{ $order->coupon_code }}) @endif</span>
                                <span class="font-bold">-{{ number_format($order->shipping_discount, 0, ',', '.') }} ₫</span>
                            </div>
                        @endif
                        <div class="border-t border-slate-200 pt-3.5 flex justify-between text-sm font-extrabold text-slate-900">
                            <span>Tổng tiền đơn</span>
                            <span class="text-base text-orange-500">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</span>
                        </div>
                    </div>
                </div>

                <!-- Electronic Invoice Section (E-Receipt) -->
                <div id="electronic-invoice-section" class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs scroll-mt-6">
                    <div class="p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-orange-50/50 via-white to-slate-50/40">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-orange-500/10 text-orange-600 flex items-center justify-center font-bold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                                    Hóa đơn điện tử (E-Receipt)
                                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">Bản điện tử hợp lệ</span>
                                </h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Biên lai điện tử chính thức của đơn hàng #{{ $order->order_code }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" onclick="openInvoiceModal()" class="px-3 py-1.5 text-xs font-bold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                <span>Phóng to</span>
                            </button>
                            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="px-3 py-1.5 text-xs font-bold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                <span>Mở tab riêng</span>
                            </a>
                            <a href="{{ route('admin.orders.invoice', $order->id) }}?print=1" target="_blank" class="px-3.5 py-1.5 text-xs font-bold rounded-xl bg-orange-500 hover:bg-orange-600 text-white shadow-xs transition flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                <span>In hóa đơn</span>
                            </a>
                        </div>
                    </div>

                    <!-- Inner Receipt Paper Card Preview -->
                    <div class="p-4 sm:p-8 bg-slate-100/70 border-t border-slate-100 flex justify-center overflow-x-auto">
                        @include('admin.orders.partials.receipt-content', ['order' => $order])
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice Modal (Full Preview Popup) -->
    <div id="invoiceModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="relative bg-transparent max-w-[680px] w-full my-8">
            <!-- Modal Header Actions -->
            <div class="bg-white px-5 py-3 rounded-t-2xl border-b border-slate-200 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-800">Xem trước hóa đơn điện tử</span>
                    <span class="text-[11px] font-mono text-orange-600 font-bold">#{{ $order->order_code }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.orders.invoice', $order->id) }}?print=1" target="_blank" class="px-3 py-1.5 bg-orange-500 hover:bg-orange-600 text-white rounded-lg text-xs font-bold transition flex items-center gap-1 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        In hóa đơn
                    </a>
                    <button type="button" onclick="closeInvoiceModal()" class="p-1.5 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body Paper -->
            <div class="max-h-[82vh] overflow-y-auto bg-slate-100 p-4 sm:p-6 rounded-b-2xl border border-t-0 border-slate-200">
                @include('admin.orders.partials.receipt-content', ['order' => $order])
            </div>
        </div>
    </div>

    <!-- Unpaid Completed Restriction Alert Modal -->
    <div id="unpaidAlertModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 transform transition-all animate-in fade-in zoom-in-95 duration-150">
            <div class="flex items-start gap-3.5 mb-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Chưa thể hoàn thành đơn hàng</h3>
                    <span class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider">Yêu cầu thanh toán</span>
                </div>
            </div>
            
            <div class="bg-amber-50/80 p-4 rounded-xl border border-amber-200 text-xs text-slate-700 leading-relaxed mb-5">
                <p class="font-bold text-amber-900 mb-1">Đơn hàng chưa thanh toán.</p>
                <p>Vui lòng cập nhật trạng thái <strong>'Đã thanh toán'</strong> trước khi Hoàn thành.</p>
            </div>

            <div class="flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeUnpaidModal()" class="px-4 py-2 text-xs font-bold rounded-xl text-slate-600 hover:bg-slate-100 transition">
                    Đóng
                </button>
                <button type="button" onclick="autoSetPaidAndClose()" class="px-4 py-2 text-xs font-bold rounded-xl bg-orange-500 hover:bg-orange-600 text-white shadow-xs transition flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Đổi sang 'Đã thanh toán'
                </button>
            </div>
        </div>
    </div>

    <script>
        function openInvoiceModal() {
            const modal = document.getElementById('invoiceModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeInvoiceModal() {
            const modal = document.getElementById('invoiceModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        // Logic check and warning when selecting "Hoàn thành" without "Đã thanh toán"
        function checkOrderStatusChange() {
            const orderStatus = document.getElementById('order_status')?.value;
            const paymentStatus = document.getElementById('payment_status')?.value;
            const warningAlert = document.getElementById('unpaidWarningAlert');
            const paymentSelect = document.getElementById('payment_status');

            if (orderStatus === 'completed' && paymentStatus !== 'paid') {
                if (warningAlert) warningAlert.classList.remove('hidden');
                if (paymentSelect) paymentSelect.classList.add('border-amber-400', 'bg-amber-50/40');
            } else {
                if (warningAlert) warningAlert.classList.add('hidden');
                if (paymentSelect) paymentSelect.classList.remove('border-amber-400', 'bg-amber-50/40');
            }
        }

        function validateOrderStatusForm(event) {
            const orderStatus = document.getElementById('order_status')?.value;
            const paymentStatus = document.getElementById('payment_status')?.value;

            if (orderStatus === 'completed' && paymentStatus !== 'paid') {
                event.preventDefault();
                showUnpaidModal();
                showOrderStatusToast("Đơn hàng chưa thanh toán. Vui lòng cập nhật trạng thái 'Đã thanh toán' trước khi Hoàn thành.");
                return false;
            }
            return true;
        }

        function showUnpaidModal() {
            const modal = document.getElementById('unpaidAlertModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeUnpaidModal() {
            const modal = document.getElementById('unpaidAlertModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
            document.getElementById('payment_status')?.focus();
        }

        function autoSetPaidAndClose() {
            const paymentSelect = document.getElementById('payment_status');
            if (paymentSelect) {
                paymentSelect.value = 'paid';
            }
            closeUnpaidModal();
            checkOrderStatusChange();
            showOrderStatusToast("Đã chọn trạng thái 'Đã thanh toán'. Bạn có thể bấm Lưu cập nhật ngay.", 'success');
        }

        function showOrderStatusToast(message, type = 'error') {
            const container = document.getElementById('adminToastContainer');
            if (!container) {
                alert(message);
                return;
            }
            const toastId = 'toast_' + Date.now();
            const isError = type === 'error';
            const bgBorder = isError ? 'border-red-200 shadow-red-500/10' : 'border-emerald-200 shadow-emerald-500/10';
            const iconBg = isError ? 'bg-red-100 text-red-600' : 'bg-emerald-100 text-emerald-600';
            const title = isError ? 'Thông báo lỗi' : 'Thành công';

            const toastHtml = `
                <div id="${toastId}" class="pointer-events-auto flex items-start gap-3 p-4 bg-white/95 backdrop-blur-md border ${bgBorder} text-slate-800 rounded-2xl shadow-xl transition-all duration-300 transform translate-y-0 opacity-100">
                    <div class="w-8 h-8 rounded-xl ${iconBg} flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="${isError ? 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' : 'M5 13l4 4L19 7'}"/></svg>
                    </div>
                    <div class="flex-1 min-w-0 pr-1">
                        <h4 class="text-xs font-bold ${isError ? 'text-red-700' : 'text-emerald-700'} uppercase tracking-wider">${title}</h4>
                        <p class="text-xs font-semibold text-slate-700 mt-0.5 leading-relaxed">${message}</p>
                    </div>
                    <button type="button" onclick="dismissToast('${toastId}')" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', toastHtml);
            setTimeout(() => {
                if (typeof dismissToast === 'function') dismissToast(toastId);
            }, 6000);
        }

        // Close on ESC key or clicking backdrop
        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeInvoiceModal();
                closeUnpaidModal();
            }
        });
        document.getElementById('invoiceModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeInvoiceModal();
            }
        });
        document.getElementById('unpaidAlertModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeUnpaidModal();
            }
        });

        // Initialize check on load
        document.addEventListener('DOMContentLoaded', function() {
            checkOrderStatusChange();
        });
    </script>
@endsection
