<?php

namespace Tests\Feature;

use App\Mail\ElectronicInvoiceMail;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ElectronicInvoiceMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_electronic_invoice_mail_renders_properly()
    {
        $user = User::factory()->create([
            'role' => 'customer',
            'customer_code' => 'KH-TEST01',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_code' => 'GD-20260927-TEST01',
            'receiver_name' => 'Nguyễn Thị Khách',
            'receiver_phone' => '0987654321',
            'receiver_email' => 'khach@test.com',
            'address' => '123 Phố Huế',
            'province' => 'Hà Nội',
            'district' => 'Hai Bà Trưng',
            'ward' => 'Phố Huế',
            'subtotal' => 500000,
            'shipping_fee' => 0,
            'total_amount' => 500000,
            'payment_method' => 'payos',
            'receipt_type' => 'electronic',
            'receipt_email' => 'ereceipt@test.com',
            'payment_status' => 'paid',
            'order_status' => 'confirmed',
        ]);

        $mailable = new ElectronicInvoiceMail($order);

        $mailable->assertHasSubject('Hóa đơn điện tử & Biên lai thanh toán thành công - Đơn hàng #GD-20260927-TEST01 | GiaDụngPro');
        $mailable->assertSeeInHtml('Nguyễn Thị Khách');
        $mailable->assertSeeInHtml('GD-20260927-TEST01');
        $mailable->assertSeeInHtml('KH-TEST01');
        $mailable->assertSeeInHtml('ereceipt@test.com');
        $mailable->assertSeeInHtml('500.000 ₫');
    }

    public function test_order_service_sends_electronic_invoice_when_requested()
    {
        Mail::fake();

        $user = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_code' => 'GD-20260927-TEST02',
            'receiver_name' => 'Trần Văn Mua',
            'receiver_phone' => '0912345678',
            'receiver_email' => 'tranvanmua@test.com',
            'address' => '456 Lê Lợi',
            'province' => 'TP.HCM',
            'district' => 'Quận 1',
            'ward' => 'Bến Nghé',
            'subtotal' => 200000,
            'shipping_fee' => 30000,
            'total_amount' => 230000,
            'payment_method' => 'payos',
            'receipt_type' => 'electronic',
            'receipt_email' => 'invoice_buyer@test.com',
            'payment_status' => 'paid',
            'order_status' => 'confirmed',
        ]);

        $orderService = resolve(OrderService::class);
        $result = $orderService->sendElectronicInvoice($order);

        $this->assertTrue($result);
        $this->assertNotNull($order->fresh()->receipt_sent_at);

        Mail::assertSent(ElectronicInvoiceMail::class, function ($mail) {
            return $mail->hasTo('invoice_buyer@test.com') &&
                   $mail->order->order_code === 'GD-20260927-TEST02';
        });
    }

    public function test_order_service_does_not_send_if_paper_receipt()
    {
        Mail::fake();

        $user = User::factory()->create(['role' => 'customer']);

        $order = Order::create([
            'user_id' => $user->id,
            'order_code' => 'GD-20260927-TEST03',
            'receiver_name' => 'Lê Giấy',
            'receiver_phone' => '0911223344',
            'receiver_email' => 'paper@test.com',
            'address' => '789 Trần Hưng Đạo',
            'province' => 'Đà Nẵng',
            'district' => 'Hải Châu',
            'ward' => 'Thạch Thang',
            'subtotal' => 100000,
            'shipping_fee' => 30000,
            'total_amount' => 130000,
            'payment_method' => 'cod',
            'receipt_type' => 'paper',
            'payment_status' => 'paid',
            'order_status' => 'confirmed',
        ]);

        $orderService = resolve(OrderService::class);
        $result = $orderService->sendElectronicInvoice($order);

        $this->assertFalse($result);
        Mail::assertNothingSent();
    }

    public function test_admin_can_view_order_show_with_electronic_invoice_section()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $customer = User::factory()->create([
            'role' => 'customer',
            'customer_code' => 'KH-00012',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'order_code' => 'GD-20261010-HMOEHK',
            'receiver_name' => 'vyp0951',
            'receiver_phone' => '0999449656',
            'receiver_email' => 'vyp0951@gmail.com',
            'address' => '123 Test Street',
            'province' => 'Hà Nội',
            'district' => 'Cầu Giấy',
            'ward' => 'Dịch Vọng',
            'subtotal' => 157000,
            'shipping_fee' => 30000,
            'total_amount' => 187000,
            'payment_method' => 'cod',
            'receipt_type' => 'electronic',
            'receipt_email' => 'vyp0951@gmail.com',
            'payment_status' => 'paid',
            'order_status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.show', $order->id));

        $response->assertStatus(200);
        $response->assertSee('Hóa đơn điện tử (E-Receipt)');
        $response->assertSee('Xác Nhận Thanh Toán Thành Công');
        $response->assertSee('GD-20261010-HMOEHK');
        $response->assertSee('KH-00012');
        $response->assertSee('187.000 ₫');
    }

    public function test_admin_can_view_order_invoice_page()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $customer = User::factory()->create([
            'role' => 'customer',
            'customer_code' => 'KH-00012',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'order_code' => 'GD-20261010-HMOEHK',
            'receiver_name' => 'vyp0951',
            'receiver_phone' => '0999449656',
            'receiver_email' => 'vyp0951@gmail.com',
            'address' => '123 Test Street',
            'province' => 'Hà Nội',
            'district' => 'Cầu Giấy',
            'ward' => 'Dịch Vọng',
            'subtotal' => 157000,
            'shipping_fee' => 30000,
            'total_amount' => 187000,
            'payment_method' => 'cod',
            'receipt_type' => 'electronic',
            'receipt_email' => 'vyp0951@gmail.com',
            'payment_status' => 'paid',
            'order_status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.invoice', $order->id));

        $response->assertStatus(200);
        $response->assertSee('Hóa đơn điện tử');
        $response->assertSee('GD-20261010-HMOEHK');
        $response->assertSee('vyp0951');
        $response->assertSee('187.000 ₫');
        $response->assertSee('In hóa đơn');
    }

    public function test_admin_cannot_complete_order_when_payment_status_is_unpaid()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $order = Order::create([
            'user_id' => $admin->id,
            'order_code' => 'GD-COD-TEST01',
            'receiver_name' => 'Khách COD',
            'receiver_phone' => '0988776655',
            'receiver_email' => 'cod@test.com',
            'address' => '123 Đường COD',
            'province' => 'Hà Nội',
            'district' => 'Ba Đình',
            'ward' => 'Kim Mã',
            'subtotal' => 200000,
            'shipping_fee' => 30000,
            'total_amount' => 230000,
            'payment_method' => 'cod',
            'receipt_type' => 'paper',
            'payment_status' => 'pending',
            'order_status' => 'shipping',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.orders.update-status', $order->id), [
            'order_status' => 'completed',
            'payment_status' => 'pending',
        ]);

        $response->assertSessionHas('error', "Đơn hàng chưa thanh toán. Vui lòng cập nhật trạng thái 'Đã thanh toán' trước khi Hoàn thành.");
        $this->assertEquals('shipping', $order->fresh()->order_status);
    }

    public function test_admin_can_update_cod_order_statuses_while_unpaid()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $order = Order::create([
            'user_id' => $admin->id,
            'order_code' => 'GD-COD-TEST02',
            'receiver_name' => 'Khách COD 2',
            'receiver_phone' => '0988776655',
            'receiver_email' => 'cod2@test.com',
            'address' => '123 Đường COD',
            'province' => 'Hà Nội',
            'district' => 'Ba Đình',
            'ward' => 'Kim Mã',
            'subtotal' => 200000,
            'shipping_fee' => 30000,
            'total_amount' => 230000,
            'payment_method' => 'cod',
            'receipt_type' => 'paper',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        // pending -> confirmed (thanh toán vẫn pending)
        $response1 = $this->actingAs($admin)->put(route('admin.orders.update-status', $order->id), [
            'order_status' => 'confirmed',
            'payment_status' => 'pending',
        ]);
        $response1->assertSessionHas('success');
        $this->assertEquals('confirmed', $order->fresh()->order_status);

        // confirmed -> shipping (thanh toán vẫn pending)
        $response2 = $this->actingAs($admin)->put(route('admin.orders.update-status', $order->id), [
            'order_status' => 'shipping',
            'payment_status' => 'pending',
        ]);
        $response2->assertSessionHas('success');
        $this->assertEquals('shipping', $order->fresh()->order_status);
    }

    public function test_admin_can_complete_order_when_payment_status_is_paid()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $order = Order::create([
            'user_id' => $admin->id,
            'order_code' => 'GD-COD-TEST03',
            'receiver_name' => 'Khách COD 3',
            'receiver_phone' => '0988776655',
            'receiver_email' => 'cod3@test.com',
            'address' => '123 Đường COD',
            'province' => 'Hà Nội',
            'district' => 'Ba Đình',
            'ward' => 'Kim Mã',
            'subtotal' => 200000,
            'shipping_fee' => 30000,
            'total_amount' => 230000,
            'payment_method' => 'cod',
            'receipt_type' => 'paper',
            'payment_status' => 'pending',
            'order_status' => 'shipping',
        ]);

        // Cập nhật cả 2: paid + completed
        $response = $this->actingAs($admin)->put(route('admin.orders.update-status', $order->id), [
            'order_status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('completed', $order->fresh()->order_status);
        $this->assertEquals('paid', $order->fresh()->payment_status);
    }
}
