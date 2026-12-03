@extends('layouts.admin')

@section('title', 'Chi tiết hồ sơ bảo hành ' . $warranty->warranty_code . ' - GiaDụngPro')

@section('content')
<div class="mt-6 max-w-7xl mx-auto space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white border border-slate-200 p-6 rounded-3xl shadow-xs">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.warranties.index') }}" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl transition-all" title="Quay lại danh sách">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Hồ sơ #{{ $warranty->warranty_code }}</h2>
                    @php $badge = $warranty->status_badge; @endphp
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $badge['bg'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                        <span>{{ $badge['text'] }}</span>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1">
                    Ngày gửi yêu cầu: <span class="font-medium text-slate-600">{{ $warranty->created_at->format('d/m/Y H:i') }}</span>
                    • Cập nhật lần cuối: <span class="font-medium text-slate-600">{{ $warranty->updated_at->format('d/m/Y H:i') }}</span>
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <a href="{{ route('admin.warranties.print', $warranty->id) }}" target="_blank" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all flex items-center justify-center gap-2 shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>In phiếu tiếp nhận</span>
            </a>
            <a href="{{ route('admin.warranties.index') }}" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs rounded-xl transition-all shadow-2xs">
                Danh sách hồ sơ
            </a>
        </div>
    </div>

    <!-- Flash message -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- 4-STEP VISUAL PROGRESSION TIMELINE -->
    @php
        $curStep = $badge['step'];
    @endphp
    <div class="bg-white border border-slate-200 p-6 sm:p-8 rounded-3xl shadow-xs">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                <span>⚡</span> Tiến trình xử lý theo chuẩn GiaDụng Warranty Tracker
            </h3>
            <span class="text-xs font-bold text-orange-600 bg-orange-50 px-3 py-1 rounded-full border border-orange-200">
                {{ $curStep > 0 ? "Hiện tại: Bước {$curStep}/4" : "Từ chối bảo hành" }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <!-- Bước 1 -->
            <div class="p-4 rounded-2xl border transition-all {{ $curStep >= 1 ? 'bg-rose-50/70 border-rose-200 shadow-xs' : 'bg-slate-50 border-slate-200 opacity-60' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black {{ $curStep >= 1 ? 'text-rose-600' : 'text-slate-400' }}">BƯỚC 1</span>
                    @if($curStep >= 1)
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    @endif
                </div>
                <h4 class="font-bold text-xs text-slate-800 mt-1">Tiếp nhận yêu cầu</h4>
                <p class="text-[11px] text-slate-500 mt-1">Ghi nhận thông tin qua website, SĐT & địa chỉ khách.</p>
                <div class="text-[10px] text-slate-400 mt-2 font-mono">
                    {{ $warranty->created_at->format('d/m/Y H:i') }}
                </div>
            </div>

            <!-- Bước 2 -->
            <div class="p-4 rounded-2xl border transition-all {{ $curStep >= 2 ? 'bg-sky-50/70 border-sky-200 shadow-xs' : 'bg-slate-50 border-slate-200 opacity-60' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black {{ $curStep >= 2 ? 'text-sky-600' : 'text-slate-400' }}">BƯỚC 2</span>
                    @if($curStep >= 2)
                        <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                    @endif
                </div>
                <h4 class="font-bold text-xs text-slate-800 mt-1">Kiểm tra & Thẩm định</h4>
                <p class="text-[11px] text-slate-500 mt-1">Đã nhận sản phẩm về kho, kỹ thuật viên kiểm tra lỗi phần cứng.</p>
                <div class="text-[10px] text-slate-400 mt-2 font-mono">
                    {{ $warranty->received_at ? $warranty->received_at->format('d/m/Y H:i') : ($curStep >= 2 ? 'Đang thực hiện' : 'Chờ tiếp nhận máy') }}
                </div>
            </div>

            <!-- Bước 3 -->
            <div class="p-4 rounded-2xl border transition-all {{ $curStep >= 3 ? 'bg-purple-50/70 border-purple-200 shadow-xs' : 'bg-slate-50 border-slate-200 opacity-60' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black {{ $curStep >= 3 ? 'text-purple-600' : 'text-slate-400' }}">BƯỚC 3</span>
                    @if($curStep >= 3)
                        <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                    @endif
                </div>
                <h4 class="font-bold text-xs text-slate-800 mt-1">Xử lý kỹ thuật</h4>
                <p class="text-[11px] text-slate-500 mt-1">Sửa chữa, thay thế linh kiện chính hãng hoặc đổi mới 1-1.</p>
                <div class="text-[10px] text-slate-400 mt-2 font-mono">
                    {{ $warranty->resolution ?: ($curStep >= 3 ? 'Đang thao tác kỹ thuật' : 'Chờ thẩm định') }}
                </div>
            </div>

            <!-- Bước 4 -->
            <div class="p-4 rounded-2xl border transition-all {{ $curStep >= 4 ? 'bg-emerald-50/70 border-emerald-200 shadow-xs' : 'bg-slate-50 border-slate-200 opacity-60' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black {{ $curStep >= 4 ? 'text-emerald-600' : 'text-slate-400' }}">BƯỚC 4</span>
                    @if($curStep >= 4)
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    @endif
                </div>
                <h4 class="font-bold text-xs text-slate-800 mt-1">Bàn giao sản phẩm</h4>
                <p class="text-[11px] text-slate-500 mt-1">Đóng gói an toàn và bàn giao lại cho khách hàng tận nhà.</p>
                <div class="text-[10px] text-slate-400 mt-2 font-mono">
                    {{ $warranty->completed_at ? $warranty->completed_at->format('d/m/Y H:i') : ($curStep >= 4 ? 'Đã hoàn tất' : 'Chưa bàn giao') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Main Grid: Left Details & Right Action Form -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT (2 Cols): Detail Info -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Thông tin sản phẩm & Hiện tượng lỗi -->
            <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-xs space-y-5">
                <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span>🔌</span> Chi tiết thiết bị & Hiện tượng hư hỏng
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 block text-[11px]">Tên sản phẩm</span>
                        <span class="font-extrabold text-slate-800 text-sm mt-0.5 block">{{ $warranty->product_name }}</span>
                        @if($warranty->product)
                            <a href="{{ route('products.show', $warranty->product->slug) }}" target="_blank" class="text-orange-600 hover:underline text-[11px] inline-flex items-center gap-1 mt-1 font-semibold">
                                Xem trang sản phẩm ↗
                            </a>
                        @endif
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 block text-[11px]">Số Serial / IMEI máy</span>
                        <span class="font-mono font-bold text-slate-800 text-sm mt-0.5 block">
                            {{ $warranty->serial_number ?: 'Chưa cung cấp' }}
                        </span>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 block text-[11px]">Mã đơn hàng liên kết</span>
                        @if($warranty->order_code)
                            <span class="font-mono font-bold text-orange-600 text-sm mt-0.5 block">
                                {{ $warranty->order_code }}
                            </span>
                            @if($warranty->order_id)
                                <a href="{{ route('admin.orders.show', $warranty->order_id) }}" class="text-sky-600 hover:underline text-[11px] inline-flex items-center gap-1 mt-1 font-semibold">
                                    Xem chi tiết đơn hàng ↗
                                </a>
                            @endif
                        @else
                            <span class="text-slate-400 mt-0.5 block">Không có thông tin</span>
                        @endif
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 block text-[11px]">Ngày mua / Kích hoạt</span>
                        <span class="font-medium text-slate-800 text-sm mt-0.5 block">
                            {{ $warranty->purchase_date ? $warranty->purchase_date->format('d/m/Y') : 'Không rõ' }}
                        </span>
                    </div>
                </div>

                <!-- Mô tả sự cố khách hàng gửi -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Mô tả hiện tượng lỗi từ khách hàng:
                    </label>
                    <div class="p-4 bg-rose-50/50 border border-rose-100 rounded-2xl text-xs text-rose-950 leading-relaxed font-sans">
                        {{ $warranty->issue_description }}
                    </div>
                </div>

                <!-- Kết quả thẩm định & Giải pháp nếu có -->
                @if($warranty->resolution || $warranty->technician_notes)
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2 text-xs">
                        <div class="font-bold text-slate-800 flex items-center gap-1.5">
                            <span>🛠️</span> Ghi nhận kỹ thuật hiện tại:
                        </div>
                        @if($warranty->resolution)
                            <div><strong>Phương án:</strong> <span class="text-emerald-700 font-semibold">{{ $warranty->resolution }}</span></div>
                        @endif
                        @if($warranty->technician_notes)
                            <div class="text-slate-600 whitespace-pre-line"><strong>Ghi chú:</strong> {{ $warranty->technician_notes }}</div>
                        @endif
                        @if($warranty->fee > 0)
                            <div><strong>Chi phí phát sinh:</strong> <span class="text-rose-600 font-bold font-mono">{{ number_format($warranty->fee) }}đ</span></div>
                        @else
                            <div><strong>Chi phí bảo hành:</strong> <span class="text-emerald-600 font-bold">0đ (Miễn phí theo chính sách)</span></div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Thông tin khách hàng & Địa chỉ -->
            <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-xs space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span>👤</span> Thông tin khách hàng & Địa chỉ thu gom / bàn giao
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Họ và tên</span>
                        <span class="font-extrabold text-slate-800 text-sm mt-0.5 block">{{ $warranty->customer_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Số điện thoại liên hệ</span>
                        <a href="tel:{{ $warranty->customer_phone }}" class="font-mono font-bold text-orange-600 hover:underline text-sm mt-0.5 block">
                            📞 {{ $warranty->customer_phone }}
                        </a>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Email liên hệ</span>
                        <span class="font-mono text-slate-700 mt-0.5 block">{{ $warranty->customer_email ?: 'Chưa cung cấp' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Tài khoản thành viên</span>
                        @if($warranty->user)
                            <span class="text-emerald-600 font-semibold mt-0.5 block">
                                ✓ Đã đăng ký ({{ $warranty->user->email }})
                            </span>
                        @else
                            <span class="text-slate-400 mt-0.5 block">Khách vãng lai</span>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="text-slate-400 block text-[11px]">Địa chỉ giao nhận máy tận nơi</span>
                    <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl font-medium text-slate-800 mt-1">
                        📍 {{ $warranty->customer_address }}
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT (1 Col): Form Cập nhật tiến trình & Ghi chú -->
        <div class="space-y-6">

            <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-xs">
                <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span>⚙️</span> Cập nhật trạng thái bảo hành
                </h3>

                <form action="{{ route('admin.warranties.update-status', $warranty->id) }}" method="POST" class="mt-5 space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <!-- Chọn trạng thái -->
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">
                            Trạng thái tiến trình hồ sơ: <span class="text-rose-500">*</span>
                        </label>
                        <select name="status" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 font-semibold text-slate-800">
                            <option value="pending" {{ $warranty->status === 'pending' ? 'selected' : '' }}>
                                [Bước 1] Chờ tiếp nhận hồ sơ
                            </option>
                            <option value="received" {{ $warranty->status === 'received' ? 'selected' : '' }}>
                                [Bước 2] Đã tiếp nhận sản phẩm tại TTBH
                            </option>
                            <option value="processing" {{ $warranty->status === 'processing' ? 'selected' : '' }}>
                                [Bước 3] Đang kiểm tra / Sửa chữa kỹ thuật
                            </option>
                            <option value="completed" {{ $warranty->status === 'completed' ? 'selected' : '' }}>
                                [Bước 4] Đã hoàn tất & Bàn giao sản phẩm
                            </option>
                            <option value="rejected" {{ $warranty->status === 'rejected' ? 'selected' : '' }}>
                                [Từ chối] Từ chối bảo hành (Không hợp lệ)
                            </option>
                        </select>
                    </div>

                    <!-- Phương án xử lý / Hướng giải quyết -->
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">
                            Phương án xử lý kỹ thuật:
                        </label>
                        <input type="text" name="resolution" value="{{ old('resolution', $warranty->resolution) }}"
                            placeholder="VD: Đổi mới 1-1, Thay cảm biến nhiệt, Căn chỉnh van áp suất..."
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 font-medium">
                        <div class="flex flex-wrap gap-1 mt-1.5 text-[10px]">
                            <button type="button" onclick="document.querySelector('[name=resolution]').value='Đổi máy mới 1-1 (Lỗi NSX trong 30 ngày)'" class="px-2 py-0.5 bg-slate-100 hover:bg-slate-200 rounded text-slate-600 font-medium">+ Đổi 1-1</button>
                            <button type="button" onclick="document.querySelector('[name=resolution]').value='Thay thế linh kiện chính hãng miễn phí'" class="px-2 py-0.5 bg-slate-100 hover:bg-slate-200 rounded text-slate-600 font-medium">+ Thay linh kiện</button>
                            <button type="button" onclick="document.querySelector('[name=resolution]').value='Hiệu chỉnh bo mạch & Vệ sinh buồng nhiệt'" class="px-2 py-0.5 bg-slate-100 hover:bg-slate-200 rounded text-slate-600 font-medium">+ Vệ sinh / Căn chỉnh</button>
                        </div>
                    </div>

                    <!-- Chi phí nếu có -->
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">
                            Chi phí phát sinh (VNĐ):
                        </label>
                        <input type="number" name="fee" value="{{ old('fee', (int)$warranty->fee) }}" min="0" step="1000"
                            placeholder="0 (Mặc định miễn phí bảo hành)"
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 font-mono">
                        <span class="text-[10px] text-slate-400 mt-1 block">Nhập 0 nếu bảo hành miễn phí theo chính sách.</span>
                    </div>

                    <!-- Ghi chú kỹ thuật viên -->
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">
                            Ghi chú kỹ thuật viên / Tình trạng máy:
                        </label>
                        <textarea name="technician_notes" rows="4"
                            placeholder="Ghi lại tình trạng ngoại quan lúc nhận máy, mã linh kiện đã thay thế, số điện thoại đã gọi xác nhận với khách..."
                            class="w-full p-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 font-sans leading-relaxed">{{ old('technician_notes', $warranty->technician_notes) }}</textarea>
                    </div>

                    <!-- Submit button -->
                    <button type="submit" class="w-full py-3 bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-xs rounded-xl shadow-lg shadow-orange-500/20 transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Cập nhật hồ sơ bảo hành</span>
                    </button>
                </form>
            </div>

            <!-- Quick Hotline Box -->
            <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white p-5 rounded-3xl shadow-sm text-xs space-y-3">
                <div class="font-extrabold text-sm flex items-center gap-2 text-orange-400">
                    <span>💡</span> Hướng dẫn quy chuẩn dịch vụ
                </div>
                <p class="text-slate-300 leading-relaxed text-[11px]">
                    Khi chuyển sang trạng thái <strong>Bước 4 (Đã hoàn tất & Trả máy)</strong>, hệ thống sẽ tự động ghi nhận thời gian hoàn thành và cập nhật trên trang tra cứu bảo hành của khách.
                </p>
                <div class="pt-3 border-t border-slate-700/60 flex items-center justify-between text-[11px] text-slate-400">
                    <span>Phòng CSKH Kỹ thuật</span>
                    <span class="font-bold text-white font-mono">1900 8899</span>
                </div>
            </div>

            <!-- Danger zone: Delete -->
            @if(auth()->check() && auth()->user()->isAdmin())
                <div class="p-4 bg-rose-50/50 border border-rose-100 rounded-2xl flex items-center justify-between">
                    <div>
                        <div class="font-bold text-rose-800 text-xs">Xóa hồ sơ bảo hành</div>
                        <p class="text-[10px] text-rose-600">Thao tác này không thể hoàn tác</p>
                    </div>
                    <form action="{{ route('admin.warranties.destroy', $warranty->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn hồ sơ bảo hành này không?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-bold text-[11px] transition-all">
                            Xóa hồ sơ
                        </button>
                    </form>
                </div>
            @endif

        </div>

    </div>

</div>
@endsection
