@extends('layouts.admin')

@section('title', 'Chỉnh sửa bài viết - GiaDụngPro')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header & Breadcrumb -->
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-orange-500 transition-colors mb-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Quay lại danh sách tin bài</span>
            </a>
            <h1 class="text-xl font-black text-slate-800 tracking-tight">Chỉnh sửa bài viết</h1>
            <p class="text-xs text-slate-400 mt-0.5">Cập nhật nội dung, hình ảnh hoặc trạng thái bài viết</p>
        </div>
        <div>
            <a href="{{ route('news.show', $article->slug) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>Xem trên website</span>
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <form action="{{ route('admin.news.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-xs space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left Column: Main Content (2 cols) -->
            <div class="md:col-span-2 space-y-6">
                <!-- 1. Tiêu đề bài viết -->
                <div>
                    <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Tiêu đề bài viết <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" required placeholder="VD: Khai trương showroom mới nhận ngay ưu đãi 50%..."
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all">
                    @error('title') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- 2. Tóm tắt ngắn -->
                <div>
                    <label for="summary" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Tóm tắt ngắn (Summary)
                    </label>
                    <textarea id="summary" name="summary" rows="3" placeholder="Đoạn văn ngắn 1-2 câu tóm lược nội dung để hiển thị trên thẻ bài viết và mạng xã hội..."
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all">{{ old('summary', $article->summary) }}</textarea>
                    @error('summary') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- 3. Nội dung bài viết -->
                <div>
                    <label for="content" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nội dung chi tiết bài viết <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="content" name="content" rows="12" required placeholder="Nhập toàn bộ nội dung bài viết ở đây..."
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm leading-relaxed focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all">{{ old('content', $article->content) }}</textarea>
                    @error('content') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- 4. Gắn kèm sản phẩm liên quan -->
                @php
                    $selectedProducts = old('related_product_ids', $article->related_product_ids ?? []);
                    if (!is_array($selectedProducts)) {
                        $selectedProducts = [];
                    }
                @endphp
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Sản phẩm liên quan (Gợi ý mua kèm trong bài)
                    </label>
                    <div class="max-h-48 overflow-y-auto border border-slate-200 rounded-2xl p-3 bg-slate-50 space-y-1.5 text-xs">
                        @foreach($products as $prod)
                            <label class="flex items-center gap-2.5 p-1.5 hover:bg-white rounded-xl cursor-pointer transition-colors">
                                <input type="checkbox" name="related_product_ids[]" value="{{ $prod->id }}" {{ in_array($prod->id, $selectedProducts) ? 'checked' : '' }}
                                    class="rounded text-orange-600 focus:ring-orange-500">
                                <span class="font-bold text-slate-800">{{ $prod->name }}</span>
                                <span class="text-[10px] font-mono text-slate-400">({{ $prod->code }})</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Các sản phẩm được chọn sẽ tự động hiển thị thẻ mua hàng ở cuối bài viết.</p>
                </div>
            </div>

            <!-- Right Column: Settings & Meta (1 col) -->
            <div class="space-y-6">
                <!-- 1. Ảnh đại diện (Thumbnail) -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Ảnh đại diện (Thumbnail)
                    </label>
                    <div class="space-y-3">
                        <div id="imagePreviewContainer" class="w-full h-36 bg-slate-200/60 rounded-xl overflow-hidden border border-dashed border-slate-300 flex items-center justify-center text-slate-400 relative">
                            @if($article->thumbnail_url)
                                <img id="previewImg" src="{{ $article->thumbnail_url }}" alt="Preview" class="w-full h-full object-cover">
                                <span id="previewPlaceholder" class="text-xs font-semibold hidden">Chưa chọn ảnh</span>
                            @else
                                <span id="previewPlaceholder" class="text-xs font-semibold">Chưa có ảnh</span>
                                <img id="previewImg" src="" alt="Preview" class="w-full h-full object-cover hidden">
                            @endif
                        </div>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" onchange="previewThumbnail(this)"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 transition-all cursor-pointer">
                    </div>
                    @error('thumbnail') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- 2. Danh mục & Nhóm tin bài -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-4">
                    <div>
                        <label for="category_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Danh mục tin tức <span class="text-rose-500">*</span>
                        </label>
                        <select id="category_id" name="category_id" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $article->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Nhóm tin bài <span class="text-rose-500">*</span>
                        </label>
                        <select id="type" name="type" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            @foreach($types as $key => $label)
                                <option value="{{ $key }}" {{ old('type', $article->type) === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- 3. Trạng thái & Lên lịch xuất bản -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-4">
                    <div>
                        <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Trạng thái xuất bản <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center gap-2 p-2.5 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-orange-500 transition-colors">
                                <input type="radio" name="status" value="published" {{ old('status', $article->status) === 'published' ? 'checked' : '' }} class="text-orange-600 focus:ring-orange-500">
                                <span class="text-xs font-bold text-slate-800">Xuất bản</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-orange-500 transition-colors">
                                <input type="radio" name="status" value="draft" {{ old('status', $article->status) === 'draft' ? 'checked' : '' }} class="text-orange-600 focus:ring-orange-500">
                                <span class="text-xs font-bold text-slate-800">Lưu nháp</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="published_at" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Thời gian xuất bản
                        </label>
                        <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}"
                            class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <p class="text-[10px] text-slate-400 mt-1">Để trống sẽ tự động lấy thời gian hiện tại khi xuất bản.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
            <a href="{{ route('admin.news.index') }}" class="px-5 py-2.5 rounded-2xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                Hủy bỏ
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-2xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold shadow-xs transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>Cập nhật bài viết</span>
            </button>
        </div>
    </form>
</div>

<script>
    function previewThumbnail(input) {
        const preview = document.getElementById('previewImg');
        const placeholder = document.getElementById('previewPlaceholder');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
