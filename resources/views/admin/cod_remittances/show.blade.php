@extends('layouts.admin')

@section('title', 'Chi tiết bảng kê nộp COD ' . $remittance->remittance_code . ' - GiaDụngPro')

@section('content')
    <div class="mt-6 max-w-5xl mx-auto space-y-6 text-left">
        <!-- Top bar -->
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.cod-remittances.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 flex items-center gap-1 mb-1 transition">
                    ← Danh sách bảng kê COD
                </a>
                <div class="flex items-center gap-3">
                    <h2 class="font-extrabold text-slate-900 text-xl font-mono">{{ $remittance->remittance_code }}</h2>
                    @if($remittance->status === 'approved')
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            ✓ Đã duyệt khớp lệnh
                        </span>
                    @elseif($remittance->status === 'rejected')
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                            ✕ Bị từ chối
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 animate-pulse">
                            ⏳ Chờ kế toán duyệt
                        </span>
                    @endif
                </div>
            </div>

            <!-- Actions nếu là Admin/Kế toán và phiếu pending -->
            @if(auth()->user()->isAdmin() && $remittance->status === 'pending')
                <div class="flex items-center gap-2">
                    <!-- Nút Từ chối -->
                    <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl border border-rose-200 transition">
                        Từ chối
                    </button>

                    <!-- Form Duyệt -->
                    <form action="{{ route('admin.accounting.remittances.approve', $remittance->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn đã nhận đủ ' + '{{ number_format($remittance->total_amount, 0, ',', '.') }}đ' + ' và duyệt phiếu nộp này?')">
                        @csrf
                        <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Khớp lệnh & Duyệt nộp COD
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Cột trái: Chi tiết danh sách đơn hàng trong phiếu -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs">
                    <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3 mb-4 flex justify-between items-center">
                        <span>Danh sách đơn hàng trong bảng kê ({{ $orders->count() }} đơn)</span>
                        <span class="text-xs font-extrabold text-orange-600">{{ number_format($remittance->total_amount, 0, ',', '.') }} ₫</span>
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs text-slate-700">
                            <thead>
                                <tr class="border-b border-slate-200 text-[10px] font-bold text-slate-400 uppercase">
                                    <th class="py-2.5">Mã đơn</th>
                                    <th class="py-2.5">Người nhận</th>
                                    <th class="py-2.5">Thu lúc</th>
                                    <th class="py-2.5 text-right">Số tiền COD</th>
                                    <th class="py-2.5 text-center">Chi tiết</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($orders as $order)
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="py-3 font-mono font-bold text-slate-800">{{ $order->order_code }}</td>
                                        <td class="py-3">
                                            <div class="font-medium text-slate-800">{{ $order->receiver_name }}</div>
                                            <div class="text-[10px] text-slate-400">{{ $order->receiver_phone }}</div>
                                        </td>
                                        <td class="py-3 text-slate-400">
                                            {{ $order->cod_collected_at ? $order->cod_collected_at->format('H:i d/m/Y') : '-' }}
                                        </td>
                                        <td class="py-3 text-right font-extrabold text-slate-900">
                                            {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                                        </td>
                                        <td class="py-3 text-center">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" target="_blank" class="text-orange-500 hover:underline font-bold text-[11px]">
                                                Xem →
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($remittance->note || $remittance->admin_note)
                    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs space-y-3">
                        @if($remittance->note)
                            <div>
                                <strong class="text-xs font-bold text-slate-700 block mb-1">Ghi chú của shipper:</strong>
                                <p class="text-xs text-slate-600 bg-slate-50 p-3 rounded-xl border border-slate-100">{{ $remittance->note }}</p>
                            </div>
                        @endif
                        @if($remittance->admin_note)
                            <div>
                                <strong class="text-xs font-bold text-slate-700 block mb-1">Phản hồi của kế toán:</strong>
                                <p class="text-xs text-slate-600 bg-amber-50/70 p-3 rounded-xl border border-amber-200/50">{{ $remittance->admin_note }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Cột phải: Thông tin thanh toán & Chứng từ -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Thông tin phiếu -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs space-y-4">
                    <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3">Thông tin nộp tiền</h3>

                    <div class="space-y-3 text-xs text-slate-700">
                        <div>
                            <span class="text-slate-400 block text-[11px]">Nhân viên giao hàng:</span>
                            <strong class="text-slate-900 text-sm">{{ $remittance->shipper->name ?? 'N/A' }}</strong>
                            <div class="text-[11px] text-slate-500">SĐT: {{ $remittance->shipper->phone ?? '-' }}</div>
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 block text-[11px]">Tổng số tiền nộp:</span>
                            <span class="text-xl font-black text-orange-600">{{ number_format($remittance->total_amount, 0, ',', '.') }} ₫</span>
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 block text-[11px]">Phương thức nộp:</span>
                            <span class="font-bold text-slate-800">
                                {{ $remittance->payment_method === 'bank_transfer' ? '🏦 Chuyển khoản ngân hàng Shop' : '💵 Tiền mặt tại quầy' }}
                            </span>
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 block text-[11px]">Thời gian gửi phiếu:</span>
                            <span class="text-slate-700 font-medium">{{ $remittance->created_at->format('H:i d/m/Y') }}</span>
                        </div>

                        @if($remittance->approved_at)
                            <div class="pt-2 border-t border-slate-100">
                                <span class="text-slate-400 block text-[11px]">Người duyệt:</span>
                                <span class="text-slate-900 font-bold">{{ $remittance->approver->name ?? 'Kế toán' }}</span>
                                <div class="text-[11px] text-slate-400">{{ $remittance->approved_at->format('H:i d/m/Y') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Ảnh chứng từ chuyển khoản -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs">
                    <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3 mb-3">Chứng từ chuyển khoản</h3>
                    @if($remittance->proof_image)
                        <a href="{{ asset('storage/' . $remittance->proof_image) }}" target="_blank" class="block group relative overflow-hidden rounded-2xl border border-slate-200">
                            <img src="{{ asset('storage/' . $remittance->proof_image) }}" alt="Biên lai chuyển khoản" class="w-full h-auto object-cover group-hover:scale-105 transition duration-300">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-bold">
                                🔍 Xem ảnh đầy đủ
                            </div>
                        </a>
                    @else
                        <p class="text-xs text-slate-400 italic text-center py-4">Không có hình ảnh chứng từ đính kèm (Nộp tiền mặt hoặc không tải ảnh).</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Từ chối -->
    <div id="rejectModal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl space-y-4">
            <h3 class="font-bold text-slate-900 text-sm">Từ chối bảng kê nộp tiền</h3>
            <form action="{{ route('admin.accounting.remittances.reject', $remittance->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="reason" class="block text-xs font-bold text-slate-700 mb-1.5">Lý do từ chối <span class="text-red-500">*</span></label>
                    <textarea name="reason" id="reason" rows="3" required placeholder="Nhập lý do (ví dụ: Chưa nhận được tiền trên sao kê, sai số tiền...)" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-red-500"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl">
                        Hủy
                    </button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs">
                        Xác nhận từ chối
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
