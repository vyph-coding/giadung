<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    /**
     * Display the product comparison page.
     */
    public function index(Request $request)
    {
        $rawIds = $request->query('ids', '');
        $ids = [];

        if (is_string($rawIds) && !empty($rawIds)) {
            $ids = array_filter(array_map('intval', explode(',', $rawIds)));
        } elseif (is_array($rawIds)) {
            $ids = array_filter(array_map('intval', $rawIds));
        }

        // Limit to max 4 products
        $ids = array_slice(array_unique($ids), 0, 4);

        $products = collect();
        $lockedCategory = null;
        if (!empty($ids)) {
            $rawProducts = Product::whereIn('id', $ids)
                ->where('status', 'active')
                ->with(['category', 'brandRelation', 'warranties', 'productReviews' => function ($q) {
                    $q->where('status', 'approved');
                }])
                ->get()
                // Preserve request ID order
                ->sortBy(function ($p) use ($ids) {
                    return array_search($p->id, $ids);
                })
                ->values();

            // Khóa chỉ cho phép so sánh các sản phẩm cùng loại (cùng danh mục của sản phẩm đầu tiên)
            if ($rawProducts->isNotEmpty()) {
                $firstCatId = $rawProducts->first()->category_id;
                $lockedCategory = $rawProducts->first()->category;

                $products = $rawProducts->filter(function ($p) use ($firstCatId) {
                    return $p->category_id == $firstCatId;
                })->values();

                if ($rawProducts->count() > $products->count()) {
                    session()->flash('warning', 'Hệ thống đã khóa và chỉ hiển thị các sản phẩm cùng loại (' . ($lockedCategory ? $lockedCategory->name : 'danh mục') . ').');
                }
            }
        }

        // Determine all unique spec keys across compared products
        $allSpecKeys = [];
        foreach ($products as $p) {
            if (!empty($p->specifications) && is_array($p->specifications)) {
                foreach (array_keys($p->specifications) as $key) {
                    if (!in_array($key, $allSpecKeys)) {
                        $allSpecKeys[] = $key;
                    }
                }
            }
        }

        // Determine lowest price among compared products
        $lowestPrice = null;
        if ($products->count() > 1) {
            $lowestPrice = $products->min('active_price');
        }

        // Suggested similar products to add (strictly from the same category of the compared products)
        $suggestedProducts = collect();
        if ($products->isNotEmpty()) {
            $catId = $products->first()->category_id;
            $suggestedProducts = Product::where('status', 'active')
                ->where('category_id', $catId)
                ->whereNotIn('id', $products->pluck('id'))
                ->with(['brandRelation', 'category'])
                ->take(6)
                ->get();
        }

        if ($suggestedProducts->isEmpty() && $products->isEmpty()) {
            $suggestedProducts = Product::where('status', 'active')
                ->with(['brandRelation', 'category'])
                ->take(6)
                ->get();
        }

        $categories = Category::where('status', 'active')->orderBy('name')->get();

        return view('compare.index', compact(
            'products',
            'lockedCategory',
            'allSpecKeys',
            'lowestPrice',
            'suggestedProducts',
            'categories'
        ));
    }

    /**
     * Live search products for comparison slot selection.
     */
    public function search(Request $request)
    {
        $q = trim($request->get('q', ''));
        $categoryId = $request->get('category_id');
        $excludeIds = array_filter(array_map('intval', explode(',', $request->get('exclude', ''))));

        $query = Product::where('status', 'active');

        if (!empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('code', 'like', "%{$q}%")
                    ->orWhere('brand', 'like', "%{$q}%");
            });
        }

        $products = $query->with(['category', 'brandRelation'])
            ->take(12)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'code' => $p->code,
                    'slug' => $p->slug,
                    'brand' => $p->brandRelation ? $p->brandRelation->name : ($p->brand ?? 'GiaDụngPro'),
                    'category' => $p->category ? $p->category->name : 'Gia dụng',
                    'category_id' => $p->category_id,
                    'price' => number_format($p->price, 0, ',', '.') . ' ₫',
                    'sale_price' => ($p->sale_price && $p->sale_price < $p->price) ? number_format($p->sale_price, 0, ',', '.') . ' ₫' : null,
                    'thumbnail' => $p->thumbnail_url ?: asset('images/no-image.png'),
                    'stock' => $p->stock_quantity > 0,
                ];
            });

        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }

    /**
     * Get quick data for products by list of IDs (for floating comparison bar).
     */
    public function getQuickData(Request $request)
    {
        $rawIds = $request->get('ids', '');
        $ids = is_array($rawIds) ? $rawIds : explode(',', (string)$rawIds);
        $ids = array_filter(array_map('intval', $ids));

        if (empty($ids)) {
            return response()->json(['success' => true, 'products' => []]);
        }

        $products = Product::whereIn('id', $ids)
            ->where('status', 'active')
            ->with(['brandRelation', 'category'])
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'brand' => $p->brandRelation ? $p->brandRelation->name : ($p->brand ?? 'GiaDụngPro'),
                    'category_id' => $p->category_id,
                    'category_name' => $p->category ? $p->category->name : 'Gia dụng',
                    'price' => number_format($p->active_price, 0, ',', '.') . ' ₫',
                    'thumbnail' => $p->thumbnail_url ?: asset('images/no-image.png'),
                ];
            });

        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }
}
