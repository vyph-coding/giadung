@extends('layouts.admin')

@section('title', 'Tạo bảng kê nộp tiền COD - GiaDụngPro')

@section('content')
    <div class="mt-6 max-w-5xl mx-auto space-y-6 text-left">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.cod-remittances.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 flex items-center gap-1 mb-1 transition">
                    ← Quay lại danh sách bảng kê
                </a>
                <h2 class="font-extrabold text-slate-900 text-xl">Lập bảng kê nộp tiền COD / Chốt ca</h2>
                <p class="text-xs text-slate-500 mt-0.5">Chọn các đơn hàng đã thu tiền mặt để nộp tiền về quỹ Shop và giải phóng hạn mức COD</p>
            </div>
            <div class="text-right">
                <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Hạn mức hiện tại</span>
                <span class="text-xs font-bold text-slate-800">{{ number_format(auth()->user()->effective_cod_limit, 0, ',', '.') }} ₫</span>
            </div>
        </div>

        @if($orders->isEmpty())
            <div class="bg-white border border-slate-200 rounded-3xl p-12 text-center shadow-xs">
                <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-4 text-2xl">
                    ✓
                </div>
                <h3 class="text-base font-bold text-slate-800">Không có đơn COD nào cần nộp!</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                    Tất cả các đơn hàng bạn giao đã được nộp đối soát hoặc khách hàng thanh toán qua VietQR PayOS trực tiếp vào tài khoản Shop.
                </p>
                <div class="mt-6 flex justify-center gap-3">
                    <a href="{{ route('admin.orders.index') }}" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-xs transition">
                        Xem danh sách đơn giao
                    </a>
                    <a href="{{ route('admin.cod-remittances.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                        Lịch sử nộp COD
                    </a>
                </div>
            </div>
        @else
            <form action="{{ route('admin.cod-remittances.store') }}" method="POST" enctype="multipart/form-data" id="remittanceForm" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Cột trái: Chọn danh sách đơn hàng đã thu tiền mặt -->
                    <div class="lg:col-span-2 space-y-4">
                        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                                <div>
                                    <h3 class="font-bold text-slate-900 text-sm">Danh sách đơn tiền mặt chưa nộp</h3>
                                    <p class="text-[11px] text-slate-400">Tick chọn các đơn bạn muốn nộp trong lần này</p>
                                </div>
                                <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold text-orange-600">
                                    <input type="checkbox" id="selectAllCheckbox" checked class="w-4 h-4 rounded text-orange-600 focus:ring-orange-500 border-slate-300">
                                    <span>Chọn tất cả ({{ $orders->count() }} đơn)</span>
                                </label>
                            </div>

                            <div class="space-y-2 max-h-[420px] overflow-y-auto pr-1">
                                @foreach($orders as $order)
                                    <label class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200 hover:border-orange-300 hover:bg-orange-50/20 cursor-pointer transition group">
                                        <div class="flex items-center gap-3">
                                            <input type="checkbox" name="order_ids[]" value="{{ $order->id }}" checked data-amount="{{ $order->total_amount }}" class="order-checkbox w-4 h-4 rounded text-orange-600 focus:ring-orange-500 border-slate-300">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="font-bold text-slate-900 text-xs">{{ $order->order_code }}</span>
                                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold border border-emerald-200">
                                                        Tiền mặt COD
                                                    </span>
                                                </div>
                                                <div class="text-[11px] text-slate-500 mt-0.5">
                                                    {{ $order->receiver_name }} • {{ $order->receiver_phone }}
                                                </div>
                                                <div class="text-[10px] text-slate-400">
                                                    Thu lúc: {{ $order->cod_collected_at ? $order->cod_collected_at->format('H:i d/m/Y') : $order->updated_at->format('H:i d/m/Y') }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="font-extrabold text-slate-900 text-sm block">
                                                {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                                            </span>
                                            <span class="text-[10px] text-slate-400">Đã giao</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Cột phải: Phương thức nộp, bằng chứng & xác nhận -->
                    <div class="lg:col-span-1 space-y-6">
                        <!-- Tóm tắt số tiền -->
                        <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white rounded-3xl p-6 shadow-md">
                            <span class="text-[10px] uppercase font-bold tracking-wider text-slate-300 block">Tổng tiền nộp đợt này</span>
                            <div class="text-2xl font-black text-amber-400 mt-1" id="totalAmountDisplay">
                                {{ number_format($totalAmount, 0, ',', '.') }} ₫
                            </div>
                            <div class="mt-2 text-xs text-slate-300 flex justify-between items-center border-t border-slate-700 pt-3">
                                <span>Số đơn được chọn:</span>
                                <span class="font-bold text-white" id="selectedCountDisplay">{{ $orders->count() }} đơn</span>
                            </div>
                            <div class="mt-2 text-[11px] text-slate-400">
                                * Sau khi kế toán duyệt, công nợ shipper sẽ được giảm tương ứng và hạn mức COD được mở lại.
                            </div>
                        </div>

                        <!-- Phương thức nộp & Chứng từ -->
                        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs space-y-4">
                            <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-2">Hình thức nộp tiền</h3>

                            <!-- Payment Method Radio -->
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition">
                                    <input type="radio" name="payment_method" value="bank_transfer" checked onchange="togglePaymentProof(this.value)" class="w-4 h-4 text-orange-600 focus:ring-orange-500">
                                    <div>
                                        <span class="text-xs font-bold text-slate-800 block">Chuyển khoản vào tài khoản Shop</span>
                                        <span class="text-[11px] text-slate-400">Quét mã VietQR hoặc chuyển tiền qua app ngân hàng</span>
                                    </div>
                                </label>

                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition">
                                    <input type="radio" name="payment_method" value="cash" onchange="togglePaymentProof(this.value)" class="w-4 h-4 text-orange-600 focus:ring-orange-500">
                                    <div>
                                        <span class="text-xs font-bold text-slate-800 block">Nộp tiền mặt tại quầy / thủ quỹ</span>
                                        <span class="text-[11px] text-slate-400">Đưa tiền mặt trực tiếp cho kế toán tại văn phòng</span>
                                    </div>
                                </label>
                            </div>

                            <!-- Shop Bank Details & QR for Shipper -->
                            <div id="bankTransferInfo" class="p-4 bg-sky-50/70 border border-sky-100 rounded-2xl space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] font-bold text-sky-900 uppercase tracking-wider">Thông tin STK nhận tiền</span>
                                    <span class="text-[10px] font-mono font-bold bg-sky-200 text-sky-800 px-2 py-0.5 rounded">VIETINBANK</span>
                                </div>
                                <div class="text-xs text-sky-950 space-y-1">
                                    <div>Số tài khoản: <strong class="font-mono text-sm text-sky-900">113366668888</strong></div>
                                    <div>Chủ tài khoản: <strong>CÔNG TY TNHH GIADUNGPRO VIETNAM</strong></div>
                                    <div>Nội dung CK: <strong class="text-orange-600 font-mono">NOP COD {{ auth()->user()->username }} {{ date('dmY') }}</strong></div>
                                </div>

                                <!-- Proof image upload -->
                                <div class="pt-2 border-t border-sky-200/60">
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Ảnh chụp biên lai chuyển khoản <span class="text-slate-400 font-normal">(Ảnh chụp màn hình)</span>
                                    </label>
                                    <input type="file" name="proof_image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200 cursor-pointer">
                                </div>
                            </div>

                            <!-- Note -->
                            <div>
                                <label for="note" class="block text-xs font-bold text-slate-700 mb-1">Ghi chú (nếu có)</label>
                                <textarea name="note" id="note" rows="2" placeholder="Ví dụ: Đã chuyển khoản từ STK Techcombank của shipper..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 focus:bg-white"></textarea>
                            </div>

                            <!-- Submit button -->
                            <button type="submit" id="submitBtn" class="w-full py-3 bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                                <span>Gửi bảng kê nộp COD</span>
                                <span>→</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    </div>

    <script>
        function togglePaymentProof(method) {
            const info = document.getElementById('bankTransferInfo');
            if (method === 'bank_transfer') {
                info.classList.remove('hidden');
            } else {
                info.classList.add('hidden');
            }
        }

        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        const orderCheckboxes = document.querySelectorAll('.order-checkbox');
        const totalAmountDisplay = document.getElementById('totalAmountDisplay');
        const selectedCountDisplay = document.getElementById('selectedCountDisplay');
        const submitBtn = document.getElementById('submitBtn');

        function updateTotals() {
            let total = 0;
            let count = 0;
            orderCheckboxes.forEach(cb => {
                if (cb.checked) {
                    total += parseFloat(cb.dataset.amount || 0);
                    count++;
                }
            });

            if (totalAmountDisplay) {
                totalAmountDisplay.textContent = new Intl.NumberFormat('vi-VN').format(total) + ' ₫';
            }
            if (selectedCountDisplay) {
                selectedCountDisplay.textContent = count + ' đơn';
            }

            if (submitBtn) {
                submitBtn.disabled = count === 0;
                if (count === 0) {
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                orderCheckboxes.forEach(cb => {
                    cb.checked = this.checked;
                });
                updateTotals();
            });
        }

        orderCheckboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                if (selectAllCheckbox) {
                    const allChecked = Array.from(orderCheckboxes).every(c => c.checked);
                    selectAllCheckbox.checked = allChecked;
                }
                updateTotals();
            });
        });
    </script>
@endsection
