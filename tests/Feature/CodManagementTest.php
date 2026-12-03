<?php

namespace Tests\Feature;

use App\Models\CodRemittance;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CodManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $shipper;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->shipper = User::factory()->create([
            'role' => 'shipper',
            'status' => 'active',
            'cod_limit' => 5000000, // Hạn mức 5.000.000đ
        ]);

        $this->customer = User::factory()->create([
            'role' => 'customer',
            'status' => 'active',
        ]);
    }

    protected function createOrder(array $attributes = []): Order
    {
        static $orderSeq = 1;
        $defaults = [
            'user_id' => $this->customer->id,
            'order_code' => 'GD-TEST-' . ($orderSeq++),
            'receiver_name' => 'Nguyễn Văn Test',
            'receiver_phone' => '0912345678',
            'receiver_email' => 'test@example.com',
            'province' => 'Hà Nội',
            'district' => 'Cầu Giấy',
            'ward' => 'Dịch Vọng',
            'address' => '123 Đường Cầu Giấy',
            'subtotal' => 1000000,
            'shipping_fee' => 0,
            'total_amount' => 1000000,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'shipping',
            'shipper_id' => $this->shipper->id,
        ];

        return Order::create(array_merge($defaults, $attributes));
    }

    /**
     * Lớp 1: Khách quét VietQR PayOS tại điểm giao hàng (tiền không qua tay shipper)
     */
    public function test_delivery_with_payos_does_not_increase_shipper_cash_on_hand()
    {
        $order = $this->createOrder([
            'shipper_id' => $this->shipper->id,
            'order_status' => 'shipping',
            'payment_status' => 'pending',
            'payment_method' => 'cod',
            'total_amount' => 1500000,
        ]);

        $response = $this->actingAs($this->shipper)->post(route('admin.orders.confirm-delivery', $order->id), [
            'payment_type' => 'payos',
        ]);

        $response->assertSessionHas('success');
        $order->refresh();

        $this->assertEquals('completed', $order->order_status);
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals('payos', $order->cod_received_type);
        $this->assertNotNull($order->cod_collected_at);

        // Tiền mặt shipper đang giữ vẫn là 0đ vì tiền vào thẳng tài khoản ngân hàng shop
        $this->assertEquals(0, $this->shipper->fresh()->current_cash_on_hand);
    }

    /**
     * Lớp 1 & Lớp 2: Thu tiền mặt COD cộng vào công nợ giữ tiền của Shipper
     */
    public function test_delivery_with_cash_increases_shipper_cash_on_hand()
    {
        $order = $this->createOrder([
            'shipper_id' => $this->shipper->id,
            'order_status' => 'shipping',
            'payment_status' => 'pending',
            'payment_method' => 'cod',
            'total_amount' => 2000000,
        ]);

        $response = $this->actingAs($this->shipper)->post(route('admin.orders.confirm-delivery', $order->id), [
            'payment_type' => 'cash',
        ]);

        $response->assertSessionHas('success');
        $order->refresh();

        $this->assertEquals('completed', $order->order_status);
        $this->assertEquals('cash', $order->cod_received_type);
        $this->assertNull($order->cod_reconciled_at);

        // Shipper đang giữ đúng 2.000.000đ
        $this->assertEquals(2000000, $this->shipper->fresh()->current_cash_on_hand);
        $this->assertEquals(3000000, $this->shipper->fresh()->cod_remaining_limit);
        $this->assertFalse($this->shipper->fresh()->isCodLimitExceeded());
    }

    /**
     * Lớp 2: Chặn Shipper nhận đơn khi tiền mặt COD chạm hoặc vượt hạn mức
     */
    public function test_shipper_cannot_accept_new_cod_order_when_limit_is_exceeded()
    {
        // Shipper đã giao thành công và đang giữ 5.000.000đ tiền mặt (đạt hạn mức)
        $this->createOrder([
            'shipper_id' => $this->shipper->id,
            'order_status' => 'completed',
            'payment_status' => 'paid',
            'cod_received_type' => 'cash',
            'cod_reconciled_at' => null,
            'total_amount' => 5000000,
        ]);

        $this->assertTrue($this->shipper->fresh()->isCodLimitExceeded());

        // Đơn hàng mới cần shipper giao
        $newOrder = $this->createOrder([
            'order_status' => 'processing',
            'payment_status' => 'pending',
            'payment_method' => 'cod',
            'total_amount' => 500000,
            'shipper_id' => null,
        ]);

        // Shipper cố gắng bấm nhận đơn
        $response = $this->actingAs($this->shipper)->post(route('admin.orders.assign-to-me', $newOrder->id));

        $response->assertSessionHas('error');
        $this->assertNull($newOrder->fresh()->shipper_id);
        $this->assertEquals('processing', $newOrder->fresh()->order_status);
    }

    /**
     * Lớp 3: Luồng nộp tiền COD và Kế toán khớp lệnh đối soát giải phóng hạn mức
     */
    public function test_cod_remittance_creation_and_reconciliation_approval_flow()
    {
        // 1. Shipper có 2 đơn tiền mặt đã thu tổng cộng 4.000.000đ
        $order1 = $this->createOrder([
            'shipper_id' => $this->shipper->id,
            'order_status' => 'completed',
            'payment_status' => 'paid',
            'cod_received_type' => 'cash',
            'cod_reconciled_at' => null,
            'total_amount' => 2500000,
        ]);

        $order2 = $this->createOrder([
            'shipper_id' => $this->shipper->id,
            'order_status' => 'completed',
            'payment_status' => 'paid',
            'cod_received_type' => 'cash',
            'cod_reconciled_at' => null,
            'total_amount' => 1500000,
        ]);

        $this->assertEquals(4000000, $this->shipper->fresh()->current_cash_on_hand);

        // 2. Shipper tạo bảng kê nộp COD
        $storeResponse = $this->actingAs($this->shipper)->post(route('admin.cod-remittances.store'), [
            'order_ids' => [$order1->id, $order2->id],
            'payment_method' => 'bank_transfer',
            'note' => 'Đã chuyển khoản ngân hàng VietinBank của Shop',
        ]);

        $storeResponse->assertRedirect(route('admin.cod-remittances.index'));
        $this->assertDatabaseHas('cod_remittances', [
            'shipper_id' => $this->shipper->id,
            'total_amount' => 4000000,
            'orders_count' => 2,
            'status' => 'pending',
        ]);

        $remittance = CodRemittance::where('shipper_id', $this->shipper->id)->first();

        // 3. Kế toán kiểm tra sao kê ngân hàng và bấm Duyệt khớp lệnh
        $approveResponse = $this->actingAs($this->admin)->post(route('admin.accounting.remittances.approve', $remittance->id), [
            'admin_note' => 'Đã nhận đúng 4.000.000đ trên sao kê Vietinbank',
        ]);

        $approveResponse->assertSessionHas('success');
        $remittance->refresh();

        $this->assertEquals('approved', $remittance->status);
        $this->assertEquals($this->admin->id, $remittance->approved_by);
        $this->assertNotNull($remittance->approved_at);

        // Cả 2 đơn hàng đã được đánh dấu đối soát
        $this->assertNotNull($order1->fresh()->cod_reconciled_at);
        $this->assertNotNull($order2->fresh()->cod_reconciled_at);

        // Công nợ tiền mặt giữ trong ca của Shipper lập tức giảm về 0đ và giải phóng toàn bộ hạn mức!
        $this->assertEquals(0, $this->shipper->fresh()->current_cash_on_hand);
        $this->assertEquals(5000000, $this->shipper->fresh()->cod_remaining_limit);
        $this->assertFalse($this->shipper->fresh()->isCodLimitExceeded());
    }
}
