<!-- Header Navigation Tabs for Accounting & Tax Module -->
<div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-xs mb-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-orange-500">Quản trị</a>
                <span>/</span>
                <span class="text-slate-700 font-bold">Kế toán & Thuế</span>
            </div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-sm font-black">
                    🧮
                </span>
                <span>{{ $title ?? 'Kế Toán & Quyết Toán Thuế' }}</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                {{ $subtitle ?? 'Tổng hợp dữ liệu doanh thu, thuế GTGT bán ra và hỗ trợ đối soát quyết toán định kỳ.' }}
            </p>
        </div>

        <!-- Module Navigation Tabs -->
        <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl border border-slate-200/80 flex-wrap">
            <!-- Tab Quyết toán thuế -->
            <a href="{{ route('admin.accounting.tax') }}" 
               class="px-3.5 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 {{ request()->routeIs('admin.accounting.tax') || request()->routeIs('admin.accounting.index') ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}">
                <span>🏷️</span>
                <span>Quyết toán thuế</span>
            </a>

            <!-- Tab Doanh thu -->
            <a href="{{ route('admin.accounting.revenue') }}" 
               class="px-3.5 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 {{ request()->routeIs('admin.accounting.revenue') ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}">
                <span>💵</span>
                <span>Doanh thu</span>
            </a>

            <!-- Tab Đối soát -->
            <a href="{{ route('admin.accounting.reconciliation') }}" 
               class="px-3.5 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 {{ request()->routeIs('admin.accounting.reconciliation') ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}">
                <span>🔄</span>
                <span>Đối soát</span>
            </a>
        </div>
    </div>
</div>
