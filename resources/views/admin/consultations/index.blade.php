@extends('layouts.admin')

@section('title', 'Quản lý yêu cầu tư vấn - GiaDụngPro')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards Overview -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Tổng yêu cầu -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tổng phiếu tư vấn</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($totalRequests) }}</h3>
            </div>
        </div>

        <!-- 2. Chờ tiếp nhận -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Chờ tiếp nhận</p>
                <div class="flex items-center gap-2 mt-0.5">
                    <h3 class="text-xl font-black text-slate-800">{{ number_format($pendingRequests) }}</h3>
                    @if($pendingRequests > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white animate-pulse">
                            Cần xử lý
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- 3. Đang tư vấn -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Đang tư vấn</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($assignedRequests) }}</h3>
            </div>
        </div>

        <!-- 4. Đã tư vấn xong -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Đã tư vấn xong</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($completedRequests) }}</h3>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div id="admin-panel-wrapper" class="bg-white border border-slate-200 rounded-3xl shadow-xs text-left transition-all duration-300 relative">
        <!-- Sticky Header & Search Bar -->
        <div id="admin-sticky-bar" class="sticky top-0 z-20 bg-white border-b border-slate-100 p-6 rounded-t-3xl transition-all duration-300">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                <div>
                    <h2 class="font-bold text-slate-800 text-lg">Danh sách phiếu yêu cầu tư vấn</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Tiếp nhận thông tin từ form Contact Us tại Trang Chủ, phân công nhân sự và theo dõi kết quả tư vấn</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 w-full lg:w-auto">
                    <!-- Search & Filter Form -->
                    <form action="{{ route('admin.consultations.index') }}" method="GET" class="flex flex-wrap items-center gap-2 flex-grow lg:flex-grow-0">
                        <!-- Search Box -->
                        <div class="relative flex-grow sm:flex-grow-0">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm tên, SĐT, email, lời nhắn..."
                                class="w-full sm:w-60 pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 focus:bg-white transition-all">
                            <div class="absolute left-3 top-2.5 text-slate-400 pointer-events-none">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            @if(request('q'))
                                <a href="{{ route('admin.consultations.index') }}" class="absolute right-2.5 top-2.5 text-slate-400 hover:text-slate-600">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </a>
                            @endif
                        </div>

                        <!-- Status Filter -->
                        <select name="status" onchange="this.form.submit()" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-orange-500">
                            <option value="">Tất cả trạng thái</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ tiếp nhận</option>
                            <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Đang tư vấn</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Đã tư vấn xong</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                        </select>

                        <!-- Staff Filter -->
                        <select name="assigned_to" onchange="this.form.submit()" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-orange-500">
                            <option value="">Tất cả nhân sự</option>
                            <option value="unassigned" {{ request('assigned_to') === 'unassigned' ? 'selected' : '' }}>Chưa phân công</option>
                            @foreach($staffList as $staff)
                                <option value="{{ $staff->id }}" {{ request('assigned_to') == $staff->id ? 'selected' : '' }}>
                                    {{ $staff->name }} ({{ strtoupper($staff->role) }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="p-6 space-y-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs text-slate-700">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase">
                            <th class="p-4 w-12 text-center whitespace-nowrap">Mã #</th>
                            <th class="p-4 whitespace-nowrap">Khách hàng</th>
                            <th class="p-4 whitespace-nowrap">Nhu cầu & Lời nhắn</th>
                            <th class="p-4 whitespace-nowrap">Nhân sự phụ trách</th>
                            <th class="p-4 whitespace-nowrap">Kết quả / Ghi chú</th>
                            <th class="p-4 text-center whitespace-nowrap w-28">Trạng thái</th>
                            <th class="p-4 text-center whitespace-nowrap w-36">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($consultations as $item)
                            <tr class="hover:bg-slate-50/50 transition-colors {{ $item->status === 'pending' ? 'bg-amber-50/20' : '' }}">
                                <!-- ID & Time -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    <span class="font-mono font-bold text-slate-800">#{{ $item->id }}</span>
                                    <div class="text-[10px] text-slate-400 mt-0.5">
                                        {{ $item->created_at->format('d/m H:i') }}
                                    </div>
                                    <div class="text-[9px] text-slate-400">
                                        {{ $item->created_at->diffForHumans() }}
                                    </div>
                                </td>

                                <!-- Customer Details -->
                                <td class="p-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900 text-sm flex items-center gap-1.5">
                                        <span>{{ $item->name }}</span>
                                        @if($item->user_id)
                                            <span class="text-[9px] px-1 py-0.2 rounded bg-sky-50 text-sky-600 font-bold border border-sky-200" title="Thành viên đã có tài khoản">Member</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 flex items-center gap-1.5">
                                        <a href="tel:{{ $item->phone }}" class="inline-flex items-center gap-1 text-xs font-bold text-orange-600 hover:text-orange-700 bg-orange-50 px-2 py-0.5 rounded-lg border border-orange-200" title="Bấm để gọi điện">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                            <span>{{ $item->phone ?? '-' }}</span>
                                        </a>
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-1 truncate max-w-[180px]">
                                        <a href="mailto:{{ $item->email }}" class="hover:underline text-slate-500">{{ $item->email }}</a>
                                    </div>
                                </td>

                                <!-- Subject & Message -->
                                <td class="p-4 max-w-xs">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 mb-1">
                                        {{ $item->subject }}
                                    </span>
                                    <p class="text-xs text-slate-700 font-normal line-clamp-2 leading-relaxed" title="{{ $item->message }}">
                                        {{ $item->message }}
                                    </p>
                                </td>

                                <!-- Assigned Staff -->
                                <td class="p-4 whitespace-nowrap">
                                    @if($item->assignedStaff)
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                                {{ substr($item->assignedStaff->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800 text-xs">{{ $item->assignedStaff->name }}</div>
                                                <span class="text-[9px] font-black uppercase tracking-wider px-1.5 py-0.2 rounded-md {{ $item->assignedStaff->isAdmin() ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                                    {{ $item->assignedStaff->isAdmin() ? 'Quản trị viên' : ($item->assignedStaff->isSales() ? 'Bán hàng' : 'Nhân viên') }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <button type="button" onclick="openAssignModal({{ $item->id }}, '{{ addslashes($item->name) }}', null)" class="px-2.5 py-1 rounded-xl bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 font-bold text-[11px] transition-colors flex items-center gap-1 shadow-2xs">
                                            <span>⚡ Chưa phân công</span>
                                        </button>
                                    @endif
                                </td>

                                <!-- Note / Result -->
                                <td class="p-4 max-w-xs">
                                    @if($item->note)
                                        <p class="text-[11px] text-slate-600 italic line-clamp-2 bg-slate-50 p-1.5 rounded-lg border border-slate-200/60" title="{{ $item->note }}">
                                            "{{ $item->note }}"
                                        </p>
                                    @else
                                        <span class="text-[11px] text-slate-400">Chưa có ghi chú</span>
                                    @endif
                                    @if($item->consulted_at)
                                        <div class="text-[10px] text-emerald-600 font-semibold mt-0.5">
                                            Xong lúc: {{ $item->consulted_at->format('d/m H:i') }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Status Badge -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    @if($item->status === 'completed')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Đã tư vấn xong</span>
                                        </span>
                                    @elseif($item->status === 'assigned')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200 shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                            <span>Đang tư vấn</span>
                                        </span>
                                    @elseif($item->status === 'cancelled')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                            <span>Đã hủy</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 shadow-2xs animate-pulse">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            <span>Chờ tiếp nhận</span>
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <!-- Quick Complete Button (Nếu chưa hoàn thành) -->
                                        @if($item->status !== 'completed')
                                            <button type="button" onclick="openCompleteModal({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ addslashes($item->note ?? '') }}')" class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors font-bold text-xs flex items-center gap-1" title="Cập nhật đã tư vấn xong">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                <span class="hidden sm:inline">Xong</span>
                                            </button>
                                        @endif

                                        <!-- Assign Staff Button -->
                                        <button type="button" onclick="openAssignModal({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->assigned_to ?? 'null' }})" class="p-1.5 text-sky-600 hover:bg-sky-50 rounded-lg transition-colors" title="Phân công nhân sự">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                        </button>

                                        <!-- Edit Status & Note -->
                                        <button type="button" onclick="openStatusModal({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ $item->status }}', '{{ addslashes($item->note ?? '') }}')" class="p-1.5 text-slate-500 hover:bg-slate-100 rounded-lg transition-colors" title="Ghi chú & đổi trạng thái">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>

                                        <!-- Delete -->
                                        <form action="{{ route('admin.consultations.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa phiếu tư vấn của khách {{ $item->name }}?');" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Xóa phiếu">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                        <p class="font-bold text-slate-600 text-sm">Chưa có yêu cầu tư vấn nào</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Khi khách hàng gửi form Contact Us ở Trang Chủ, các phiếu tư vấn sẽ hiển thị tại đây.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($consultations->hasPages())
                <div class="pt-4 border-t border-slate-100">
                    {{ $consultations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 1: PHÂN CÔNG NHÂN SỰ TƯ VẤN          -->
<!-- ========================================== -->
<div id="assignModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative">
        <button type="button" onclick="closeAssignModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <div class="mb-5">
            <div class="w-10 h-10 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            </div>
            <h3 class="text-base font-black text-slate-800">Phân công người tư vấn</h3>
            <p class="text-xs text-slate-400 mt-0.5">Khách hàng: <span id="assignCustomerName" class="font-bold text-slate-700"></span></p>
        </div>

        <form id="assignForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label for="assignStaffSelect" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Chọn nhân sự (Admin hoặc Nhân viên) <span class="text-rose-500">*</span>
                    </label>
                    <select id="assignStaffSelect" name="assigned_to" required class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Chọn người phụ trách --</option>
                        <optgroup label="👑 Quản trị viên (Admin)">
                            @foreach($staffList->where('role', 'admin') as $adminUser)
                                <option value="{{ $adminUser->id }}">{{ $adminUser->name }} ({{ $adminUser->email }})</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="💼 Nhân viên Bán hàng (Sales)">
                            @foreach($staffList->where('role', 'sales') as $salesUser)
                                <option value="{{ $salesUser->id }}">{{ $salesUser->name }} ({{ $salesUser->email }})</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="📦 Nhân viên khác (Warehouse/Staff)">
                            @foreach($staffList->where('role', 'warehouse') as $whUser)
                                <option value="{{ $whUser->id }}">{{ $whUser->name }} ({{ $whUser->email }})</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeAssignModal()" class="px-4 py-2 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Hủy bỏ
                </button>
                <button type="submit" class="px-5 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Lưu phân công</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 2: CẬP NHẬT ĐÃ TƯ VẤN XONG           -->
<!-- ========================================== -->
<div id="completeModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative">
        <button type="button" onclick="closeCompleteModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <div class="mb-5">
            <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h3 class="text-base font-black text-slate-800">Cập nhật: Đã tư vấn xong</h3>
            <p class="text-xs text-slate-400 mt-0.5">Khách hàng: <span id="completeCustomerName" class="font-bold text-slate-700"></span></p>
        </div>

        <form id="completeForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label for="completeNote" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Kết quả / Ghi chú tư vấn
                    </label>
                    <textarea id="completeNote" name="note" rows="3" placeholder="VD: Đã gọi điện tư vấn sản phẩm, khách hàng hẹn cuối tuần đến showroom mua..."
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeCompleteModal()" class="px-4 py-2 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Hủy bỏ
                </button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Xác nhận Đã Tư Vấn Xong</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 3: ĐỔI TRẠNG THÁI & GHI CHÚ CHUNG    -->
<!-- ========================================== -->
<div id="statusModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative">
        <button type="button" onclick="closeStatusModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <div class="mb-5">
            <h3 class="text-base font-black text-slate-800">Cập nhật trạng thái phiếu tư vấn</h3>
            <p class="text-xs text-slate-400 mt-0.5">Khách hàng: <span id="statusCustomerName" class="font-bold text-slate-700"></span></p>
        </div>

        <form id="statusForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label for="statusSelect" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Trạng thái xử lý <span class="text-rose-500">*</span>
                    </label>
                    <select id="statusSelect" name="status" required class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="pending">Chờ tiếp nhận</option>
                        <option value="assigned">Đang tư vấn</option>
                        <option value="completed">Đã tư vấn xong</option>
                        <option value="cancelled">Đã hủy</option>
                    </select>
                </div>

                <div>
                    <label for="statusNote" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Ghi chú tiến độ
                    </label>
                    <textarea id="statusNote" name="note" rows="3" placeholder="Ghi chú thêm thông tin..."
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeStatusModal()" class="px-4 py-2 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Hủy bỏ
                </button>
                <button type="submit" class="px-5 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5">
                    <span>Lưu cập nhật</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const adminPath = "{{ url(config('app.admin_path', 'admin')) }}";

    // Phân công
    function openAssignModal(id, name, currentStaffId) {
        document.getElementById('assignCustomerName').innerText = name;
        document.getElementById('assignForm').action = adminPath + '/consultations/' + id + '/assign';
        if (currentStaffId) {
            document.getElementById('assignStaffSelect').value = currentStaffId;
        } else {
            document.getElementById('assignStaffSelect').value = '';
        }
        document.getElementById('assignModal').classList.remove('hidden');
    }
    function closeAssignModal() {
        document.getElementById('assignModal').classList.add('hidden');
    }

    // Hoàn thành tư vấn
    function openCompleteModal(id, name, currentNote) {
        document.getElementById('completeCustomerName').innerText = name;
        document.getElementById('completeForm').action = adminPath + '/consultations/' + id + '/complete';
        document.getElementById('completeNote').value = currentNote || '';
        document.getElementById('completeModal').classList.remove('hidden');
    }
    function closeCompleteModal() {
        document.getElementById('completeModal').classList.add('hidden');
    }

    // Đổi trạng thái & ghi chú chung
    function openStatusModal(id, name, currentStatus, currentNote) {
        document.getElementById('statusCustomerName').innerText = name;
        document.getElementById('statusForm').action = adminPath + '/consultations/' + id + '/status';
        document.getElementById('statusSelect').value = currentStatus;
        document.getElementById('statusNote').value = currentNote || '';
        document.getElementById('statusModal').classList.remove('hidden');
    }
    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }
</script>
@endsection
