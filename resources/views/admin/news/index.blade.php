@extends('layouts.admin')

@section('title', 'Quản lý tin tức & bài viết - GiaDụngPro')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards Overview -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Tổng bài viết -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tổng tin bài</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($totalNews) }}</h3>
            </div>
        </div>

        <!-- 2. Đã xuất bản -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Đã xuất bản</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($publishedNews) }}</h3>
            </div>
        </div>

        <!-- 3. Bản nháp -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Bản nháp</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($draftNews) }}</h3>
            </div>
        </div>

        <!-- 4. Danh mục tin -->
        <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Danh mục tin tức</p>
                <h3 class="text-xl font-black text-slate-800 mt-0.5">{{ number_format($totalCategories) }}</h3>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div id="admin-panel-wrapper" class="bg-white border border-slate-200 rounded-3xl shadow-xs text-left transition-all duration-300 relative">
        <!-- Sticky Header & Filter Bar -->
        <div id="admin-sticky-bar" class="sticky top-0 z-20 bg-white border-b border-slate-100 p-6 rounded-t-3xl transition-all duration-300">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                <div>
                    <h2 class="font-bold text-slate-800 text-lg">Quản lý bài viết & Tin tức</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Đăng tải thông tin khuyến mãi, hàng mới về và sự kiện lên website</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 w-full lg:w-auto">
                    <!-- Search & Filter Form -->
                    <form action="{{ route('admin.news.index') }}" method="GET" class="flex flex-wrap items-center gap-2 flex-grow lg:flex-grow-0">
                        <!-- Search Box -->
                        <div class="relative flex-grow sm:flex-grow-0">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm tiêu đề, tóm tắt..."
                                class="w-full sm:w-60 pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-orange-500 focus:bg-white transition-all">
                            <div class="absolute left-3 top-2.5 text-slate-400 pointer-events-none">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            @if(request('q'))
                                <a href="{{ route('admin.news.index') }}" class="absolute right-2.5 top-2.5 text-slate-400 hover:text-slate-600">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </a>
                            @endif
                        </div>

                        <!-- Category Filter -->
                        <select name="category_id" onchange="this.form.submit()" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-orange-500">
                            <option value="">Tất cả danh mục</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>

                        <!-- Type Filter -->
                        <select name="type" onchange="this.form.submit()" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-orange-500">
                            <option value="">Tất cả nhóm tin</option>
                            @foreach($types as $key => $label)
                                <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>

                        <!-- Status Filter -->
                        <select name="status" onchange="this.form.submit()" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-orange-500">
                            <option value="">Tất cả trạng thái</option>
                            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Đã xuất bản</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Bản nháp</option>
                        </select>
                    </form>

                    <!-- Add New News Button -->
                    <a href="{{ route('admin.news.create') }}" class="px-3.5 py-2 bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs rounded-xl shadow-xs transition-all flex items-center gap-1.5 whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Viết bài mới</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- News Table Container -->
        <div class="p-6 space-y-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs text-slate-700">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase">
                            <th class="p-4 w-12 text-center whitespace-nowrap">ID</th>
                            <th class="p-4 whitespace-nowrap">Hình ảnh & Tiêu đề</th>
                            <th class="p-4 whitespace-nowrap">Danh mục & Nhóm tin</th>
                            <th class="p-4 whitespace-nowrap">Tác giả</th>
                            <th class="p-4 whitespace-nowrap">Ngày xuất bản</th>
                            <th class="p-4 text-center whitespace-nowrap w-24">Trạng thái</th>
                            <th class="p-4 text-center whitespace-nowrap w-36">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($news as $item)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <!-- ID -->
                                <td class="p-4 text-center font-mono font-bold text-slate-400 whitespace-nowrap">
                                    #{{ $item->id }}
                                </td>

                                <!-- Image & Title -->
                                <td class="p-4">
                                    <div class="flex items-start gap-3">
                                        <div class="w-16 h-12 rounded-xl bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-200">
                                            @if($item->thumbnail_url)
                                                <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('news.show', $item->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-orange-600 transition-colors line-clamp-1" title="{{ $item->title }}">
                                                {{ $item->title }}
                                            </a>
                                            <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-1">{{ $item->summary ?? 'Chưa có tóm tắt' }}</p>
                                            <span class="text-[10px] text-slate-400 font-mono mt-0.5 block truncate max-w-xs">/news/{{ $item->slug }}</span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Category & Type -->
                                <td class="p-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-800">{{ $item->category->name ?? 'Không phân loại' }}</div>
                                    <div class="mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            {{ $types[$item->type] ?? $item->type }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Author -->
                                <td class="p-4 whitespace-nowrap">
                                    <div class="font-semibold text-slate-700">{{ $item->author->name ?? 'Hệ thống' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $item->author->role ?? 'admin' }}</div>
                                </td>

                                <!-- Published Date -->
                                <td class="p-4 whitespace-nowrap">
                                    <div class="text-slate-700 font-semibold text-[11px]">
                                        {{ $item->published_at ? $item->published_at->format('d/m/Y H:i') : 'Chưa đặt ngày' }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">
                                        Tạo: {{ $item->created_at->format('d/m/Y') }}
                                    </div>
                                </td>

                                <!-- Status Toggle -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    <form action="{{ route('admin.news.toggle-status', $item->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="relative group/tip inline-flex items-center justify-center" title="Bấm để chuyển trạng thái">
                                            @if($item->status === 'published')
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs hover:scale-105 transition-transform flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    <span>Đã xuất bản</span>
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 shadow-2xs hover:scale-105 transition-transform flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                    <span>Bản nháp</span>
                                                </span>
                                            @endif
                                        </button>
                                    </form>
                                </td>

                                <!-- Actions -->
                                <td class="p-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <!-- Preview on client website -->
                                        <a href="{{ route('news.show', $item->slug) }}" target="_blank" class="p-1.5 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors" title="Xem trên web">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('admin.news.edit', $item->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Chỉnh sửa bài viết">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?');" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Xóa bài viết">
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
                                        <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                                        <p class="font-bold text-slate-600 text-sm">Chưa có bài viết nào phù hợp</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Hãy thử thay đổi điều kiện tìm kiếm hoặc bấm "Viết bài mới"</p>
                                        <a href="{{ route('admin.news.create') }}" class="mt-4 px-4 py-2 bg-orange-600 text-white rounded-xl text-xs font-bold hover:bg-orange-700 transition-all">
                                            + Đăng bài viết mới ngay
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($news->hasPages())
                <div class="pt-4 border-t border-slate-100">
                    {{ $news->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
