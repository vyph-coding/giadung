<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCompareTest extends TestCase
{
    use RefreshDatabase;

    public function test_compare_products_of_same_category_succeeds()
    {
        $cat1 = Category::create([
            'name' => 'Nồi chiên không dầu',
            'slug' => 'noi-chien-khong-dau',
            'status' => 'active'
        ]);

        $prod1 = Product::create([
            'category_id' => $cat1->id,
            'name' => 'Nồi chiên Philips HD9252',
            'slug' => 'noi-chien-philips-hd9252',
            'code' => 'NC001',
            'price' => 2500000,
            'status' => 'active',
            'stock_quantity' => 10,
            'specifications' => ['Dung tích' => '4.1L', 'Công suất' => '1400W']
        ]);

        $prod2 = Product::create([
            'category_id' => $cat1->id,
            'name' => 'Nồi chiên Tefal EY2018',
            'slug' => 'noi-chien-tefal-ey2018',
            'code' => 'NC002',
            'price' => 1900000,
            'status' => 'active',
            'stock_quantity' => 5,
            'specifications' => ['Dung tích' => '4.2L', 'Công suất' => '1500W']
        ]);

        $response = $this->get(route('compare.index', ['ids' => "{$prod1->id},{$prod2->id}"]));
        $response->assertStatus(200);
        $response->assertSee('Nồi chiên Philips HD9252');
        $response->assertSee('Nồi chiên Tefal EY2018');
        $response->assertSee('Khóa so sánh cùng loại sản phẩm');
        $response->assertSee('Nồi chiên không dầu');
    }

    public function test_compare_filters_out_different_categories_and_locks_to_first()
    {
        $cat1 = Category::create([
            'name' => 'Nồi chiên không dầu',
            'slug' => 'noi-chien-khong-dau',
            'status' => 'active'
        ]);

        $cat2 = Category::create([
            'name' => 'Robot hút bụi',
            'slug' => 'robot-hut-bui',
            'status' => 'active'
        ]);

        $prod1 = Product::create([
            'category_id' => $cat1->id,
            'name' => 'Nồi chiên Philips HD9252',
            'slug' => 'noi-chien-philips-hd9252',
            'code' => 'NC001',
            'price' => 2500000,
            'status' => 'active',
            'stock_quantity' => 10
        ]);

        $prod2 = Product::create([
            'category_id' => $cat2->id,
            'name' => 'Robot hút bụi Ecovacs N8',
            'slug' => 'robot-hut-bui-ecovacs-n8',
            'code' => 'RB001',
            'price' => 5900000,
            'status' => 'active',
            'stock_quantity' => 5
        ]);

        $response = $this->get(route('compare.index', ['ids' => "{$prod1->id},{$prod2->id}"]));
        $response->assertStatus(200);
        $response->assertSee('Nồi chiên Philips HD9252');
        // Ecovacs should be filtered out because it is from a different category
        $response->assertDontSee('Robot hút bụi Ecovacs N8');
        $response->assertSee('Hệ thống đã khóa và chỉ hiển thị các sản phẩm cùng loại');
    }

    public function test_compare_quick_data_api_returns_category_info()
    {
        $cat = Category::create([
            'name' => 'Ấm siêu tốc',
            'slug' => 'am-sieu-toc',
            'status' => 'active'
        ]);

        $prod = Product::create([
            'category_id' => $cat->id,
            'name' => 'Ấm siêu tốc Sunhouse 1.8L',
            'slug' => 'am-sieu-toc-sunhouse-18l',
            'code' => 'AST001',
            'price' => 290000,
            'status' => 'active',
            'stock_quantity' => 20
        ]);

        $response = $this->getJson(route('api.compare.quick-data', ['ids' => $prod->id]));
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'products' => [
                [
                    'id' => $prod->id,
                    'category_id' => $cat->id,
                    'category_name' => 'Ấm siêu tốc'
                ]
            ]
        ]);
    }
}
