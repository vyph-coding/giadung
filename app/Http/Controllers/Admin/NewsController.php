<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Map type key to Vietnamese label.
     */
    public static function getTypes(): array
    {
        return [
            'new_stock'   => 'Sản phẩm vừa nhập kho',
            'new_release' => 'Sản phẩm mới ra mắt',
            'promotion'   => 'Chương trình ưu đãi',
            'store_news'  => 'Tin tức cửa hàng',
            'event'       => 'Sự kiện trò chơi',
        ];
    }

    /**
     * Danh sách tin bài & bộ lọc.
     */
    public function index(Request $request)
    {
        $query = News::with(['category', 'author']);

        // Tìm kiếm theo tiêu đề hoặc tóm tắt
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%");
            });
        }

        // Lọc theo danh mục
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Lọc theo thể loại bài viết
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $news = $query->latest('id')->paginate(15)->withQueryString();

        // Thống kê bài viết
        $totalNews = News::count();
        $publishedNews = News::where('status', 'published')->count();
        $draftNews = News::where('status', 'draft')->count();
        $totalCategories = NewsCategory::count();

        $categories = NewsCategory::where('status', 'active')->orderBy('name')->get();
        $types = self::getTypes();

        return view('admin.news.index', compact(
            'news',
            'totalNews',
            'publishedNews',
            'draftNews',
            'totalCategories',
            'categories',
            'types'
        ));
    }

    /**
     * Màn hình thêm bài viết mới.
     */
    public function create()
    {
        $categories = NewsCategory::where('status', 'active')->orderBy('name')->get();
        $types = self::getTypes();
        $products = Product::where('status', 'active')->orderBy('name')->select('id', 'name', 'code')->get();

        return view('admin.news.create', compact('categories', 'types', 'products'));
    }

    /**
     * Lưu bài viết mới vào CSDL.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'category_id'        => 'required|exists:news_categories,id',
            'type'                => 'required|string|in:new_stock,new_release,promotion,store_news,event',
            'thumbnail'           => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'summary'             => 'nullable|string|max:500',
            'content'             => 'required|string',
            'status'              => 'required|in:draft,published',
            'published_at'        => 'nullable|date',
            'related_product_ids' => 'nullable|array',
            'related_product_ids.*' => 'exists:products,id',
        ], [
            'title.required'        => 'Vui lòng nhập tiêu đề bài viết.',
            'category_id.required'  => 'Vui lòng chọn danh mục tin tức.',
            'type.required'         => 'Vui lòng chọn nhóm tin bài.',
            'content.required'      => 'Nội dung bài viết không được để trống.',
            'thumbnail.image'       => 'File ảnh thumbnail không đúng định dạng.',
            'thumbnail.max'         => 'Dung lượng ảnh tối đa là 2MB.',
        ]);

        // Tạo slug chuẩn SEO & tránh trùng
        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (News::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;

        // Xử lý upload ảnh đại diện
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('news', 'public');
        }

        // Tác giả
        $validated['author_id'] = Auth::id();

        // Ngày xuất bản
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $news = News::create($validated);

        return redirect()->route('admin.news.index')->with('success', "Đã tạo thành công bài viết: \"{$news->title}\"");
    }

    /**
     * Màn hình chỉnh sửa bài viết.
     */
    public function edit($id)
    {
        $article = News::findOrFail($id);
        $categories = NewsCategory::where('status', 'active')->orderBy('name')->get();
        $types = self::getTypes();
        $products = Product::where('status', 'active')->orderBy('name')->select('id', 'name', 'code')->get();

        return view('admin.news.edit', compact('article', 'categories', 'types', 'products'));
    }

    /**
     * Cập nhật thông tin bài viết.
     */
    public function update(Request $request, $id)
    {
        $article = News::findOrFail($id);

        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'category_id'        => 'required|exists:news_categories,id',
            'type'                => 'required|string|in:new_stock,new_release,promotion,store_news,event',
            'thumbnail'           => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'summary'             => 'nullable|string|max:500',
            'content'             => 'required|string',
            'status'              => 'required|in:draft,published',
            'published_at'        => 'nullable|date',
            'related_product_ids' => 'nullable|array',
            'related_product_ids.*' => 'exists:products,id',
        ], [
            'title.required'        => 'Vui lòng nhập tiêu đề bài viết.',
            'category_id.required'  => 'Vui lòng chọn danh mục tin tức.',
            'type.required'         => 'Vui lòng chọn nhóm tin bài.',
            'content.required'      => 'Nội dung bài viết không được để trống.',
            'thumbnail.image'       => 'File ảnh thumbnail không đúng định dạng.',
            'thumbnail.max'         => 'Dung lượng ảnh tối đa là 2MB.',
        ]);

        // Cập nhật slug nếu tiêu đề thay đổi
        if ($validated['title'] !== $article->title) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $counter = 1;
            while (News::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                $slug = "{$originalSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        // Xử lý upload ảnh mới
        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('news', 'public');
        }

        // Ngày xuất bản
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = $article->published_at ?? now();
        }

        $article->update($validated);

        return redirect()->route('admin.news.index')->with('success', "Đã cập nhật bài viết \"{$article->title}\" thành công!");
    }

    /**
     * Xóa bài viết (soft delete).
     */
    public function destroy($id)
    {
        $article = News::findOrFail($id);
        $title = $article->title;
        $article->delete();

        return redirect()->route('admin.news.index')->with('success', "Đã xóa bài viết \"{$title}\" thành công.");
    }

    /**
     * Chuyển đổi trạng thái nhanh (draft <-> published).
     */
    public function toggleStatus($id)
    {
        $article = News::findOrFail($id);
        $newStatus = $article->status === 'published' ? 'draft' : 'published';
        
        $updateData = ['status' => $newStatus];
        if ($newStatus === 'published' && empty($article->published_at)) {
            $updateData['published_at'] = now();
        }

        $article->update($updateData);

        $msg = $newStatus === 'published' ? "Đã xuất bản bài viết \"{$article->title}\"." : "Đã chuyển bài viết \"{$article->title}\" về bản nháp.";
        return back()->with('success', $msg);
    }
}
