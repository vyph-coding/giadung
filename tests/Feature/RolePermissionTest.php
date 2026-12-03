<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function getShipper(): User
    {
        return User::factory()->create([
            'role' => 'shipper',
            'status' => 'active',
        ]);
    }

    protected function getTechnician(): User
    {
        return User::factory()->create([
            'role' => 'technician',
            'status' => 'active',
        ]);
    }

    public function test_shipper_can_access_orders_page()
    {
        $shipper = $this->getShipper();

        $response = $this->actingAs($shipper)->get(route('admin.orders.index'));
        $response->assertStatus(200);
        $response->assertSee('Danh sách đơn hàng');
    }

    public function test_shipper_dashboard_redirects_to_orders()
    {
        $shipper = $this->getShipper();

        $response = $this->actingAs($shipper)->get(route('admin.dashboard'));
        $response->assertRedirect(route('admin.orders.index'));
    }

    public function test_shipper_cannot_access_warranties_or_categories_or_accounting()
    {
        $shipper = $this->getShipper();

        // Accessing warranties should redirect to orders with error
        $response1 = $this->actingAs($shipper)->get(route('admin.warranties.index'));
        $response1->assertRedirect(route('admin.orders.index'));
        $response1->assertSessionHas('error');

        // Accessing categories should redirect to orders with error
        $response2 = $this->actingAs($shipper)->get(route('admin.categories.index'));
        $response2->assertRedirect(route('admin.orders.index'));

        // Accessing accounting should redirect to orders with error
        $response3 = $this->actingAs($shipper)->get(route('admin.accounting.tax'));
        $response3->assertRedirect(route('admin.orders.index'));
    }

    public function test_technician_can_access_warranties_page()
    {
        $technician = $this->getTechnician();

        $response = $this->actingAs($technician)->get(route('admin.warranties.index'));
        $response->assertStatus(200);
        $response->assertSee('bảo hành');
    }

    public function test_technician_dashboard_redirects_to_warranties()
    {
        $technician = $this->getTechnician();

        $response = $this->actingAs($technician)->get(route('admin.dashboard'));
        $response->assertRedirect(route('admin.warranties.index'));
    }

    public function test_technician_cannot_access_orders_or_products_or_accounting()
    {
        $technician = $this->getTechnician();

        // Accessing orders should redirect to warranties with error
        $response1 = $this->actingAs($technician)->get(route('admin.orders.index'));
        $response1->assertRedirect(route('admin.warranties.index'));
        $response1->assertSessionHas('error');

        // Accessing products should redirect to warranties with error
        $response2 = $this->actingAs($technician)->get(route('admin.products.index'));
        $response2->assertRedirect(route('admin.warranties.index'));

        // Accessing accounting should redirect to warranties with error
        $response3 = $this->actingAs($technician)->get(route('admin.accounting.revenue'));
        $response3->assertRedirect(route('admin.warranties.index'));
    }
}
