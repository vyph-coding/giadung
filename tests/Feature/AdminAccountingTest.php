<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccountingTest extends TestCase
{
    use RefreshDatabase;

    protected function getAdmin()
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    public function test_guest_cannot_access_accounting_module()
    {
        $response = $this->get(route('admin.accounting.tax'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_view_dashboard_with_weather_widget()
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dự Báo Thời Tiết Vận Hành');
        $response->assertSee('adminWeatherCard');
        $response->assertSee('weatherCitySelect');
        $response->assertSee('headerWeatherPill');
    }

    public function test_admin_can_view_tax_settlement_page_with_metrics()
    {
        $admin = $this->getAdmin();

        $order = Order::create([
            'user_id' => $admin->id,
            'order_code' => 'GD-TAX-TEST01',
            'receiver_name' => 'Công Ty Khách Hàng',
            'receiver_phone' => '0912345678',
            'receiver_email' => 'tax@khachhang.com',
            'address' => '456 Hoàng Hoa Thám',
            'province' => 'Hà Nội',
            'district' => 'Ba Đình',
            'ward' => 'Vĩnh Phúc',
            'subtotal' => 1000000,
            'shipping_fee' => 80000,
            'total_amount' => 1080000,
            'payment_method' => 'payos',
            'receipt_type' => 'electronic',
            'receipt_email' => 'tax@khachhang.com',
            'receipt_sent_at' => now(),
            'payment_status' => 'paid',
            'order_status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.accounting.tax', ['period' => 'this_month', 'vat_rate' => 8]));

        $response->assertStatus(200);
        $response->assertSee('Báo Cáo & Quyết Toán Thuế GTGT');
        $response->assertSee('GD-TAX-TEST01');
        $response->assertSee('Công Ty Khách Hàng');
        $response->assertSee('1.080.000 ₫');
        $response->assertSee('Xuất file Excel (.xls)');
    }

    public function test_admin_can_export_tax_settlement_excel_format()
    {
        $admin = $this->getAdmin();

        Order::create([
            'user_id' => $admin->id,
            'order_code' => 'GD-XLS-001',
            'receiver_name' => 'Nguyễn Văn Thuế',
            'receiver_phone' => '0933221100',
            'receiver_email' => 'thue@test.com',
            'address' => '789 Lê Duẩn',
            'province' => 'Đà Nẵng',
            'district' => 'Hải Châu',
            'ward' => 'Hải Châu 1',
            'subtotal' => 500000,
            'shipping_fee' => 40000,
            'total_amount' => 540000,
            'payment_method' => 'cod',
            'receipt_type' => 'electronic',
            'receipt_email' => 'thue@test.com',
            'payment_status' => 'paid',
            'order_status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.accounting.export.tax', [
            'period' => 'this_month',
            'vat_rate' => 8,
            'order_status' => 'completed',
            'format' => 'excel',
        ]));

        $response->assertStatus(200);
        $this->assertEquals('application/vnd.ms-excel; charset=UTF-8', $response->headers->get('content-type'));
        $this->assertStringContainsString('.xls', $response->headers->get('content-disposition'));
        $response->assertSee('CÔNG TY TNHH THƯƠNG MẠI & DỊCH VỤ GIADUNGPRO', false);
        $response->assertSee('Nguyễn Văn Thuế');
        $response->assertSee('GD-XLS-001');
    }

    public function test_admin_can_export_tax_settlement_csv_with_utf8_bom()
    {
        $admin = $this->getAdmin();

        Order::create([
            'user_id' => $admin->id,
            'order_code' => 'GD-CSV-001',
            'receiver_name' => 'Nguyễn Văn Thuế',
            'receiver_phone' => '0933221100',
            'receiver_email' => 'thue@test.com',
            'address' => '789 Lê Duẩn',
            'province' => 'Đà Nẵng',
            'district' => 'Hải Châu',
            'ward' => 'Hải Châu 1',
            'subtotal' => 500000,
            'shipping_fee' => 40000,
            'total_amount' => 540000,
            'payment_method' => 'cod',
            'receipt_type' => 'electronic',
            'receipt_email' => 'thue@test.com',
            'payment_status' => 'paid',
            'order_status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.accounting.export.tax', [
            'period' => 'this_month',
            'vat_rate' => 8,
            'order_status' => 'completed',
            'format' => 'csv',
        ]));

        $response->assertStatus(200);
        $this->assertEquals('text/csv; charset=UTF-8', $response->headers->get('content-type'));
        $this->assertStringContainsString('Bang_Ke_Quyet_Toan_Thue_VAT_', $response->headers->get('content-disposition'));

        $content = $response->streamedContent();
        // Kiểm tra UTF-8 BOM (\xEF\xBB\xBF)
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('GD-CSV-001', $content);
        $this->assertStringContainsString('Nguyễn Văn Thuế', $content);
        $this->assertStringContainsString('540000', $content);
        $this->assertStringContainsString('8%', $content);
    }

    public function test_admin_can_view_revenue_analytics_page()
    {
        $admin = $this->getAdmin();

        Order::create([
            'user_id' => $admin->id,
            'order_code' => 'GD-REV-001',
            'receiver_name' => 'Khách Doanh Thu',
            'receiver_phone' => '0944556677',
            'receiver_email' => 'rev@test.com',
            'address' => '101 Nguyễn Thị Minh Khai',
            'province' => 'TP.HCM',
            'district' => 'Quận 1',
            'ward' => 'Bến Thành',
            'subtotal' => 2000000,
            'shipping_fee' => 0,
            'total_amount' => 2000000,
            'payment_method' => 'payos',
            'receipt_type' => 'electronic',
            'payment_status' => 'paid',
            'order_status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.accounting.revenue', ['period' => 'this_month']));

        $response->assertStatus(200);
        $response->assertSee('Báo Cáo & Phân Tích Doanh Thu');
        $response->assertSee('2.000.000 ₫');
        $response->assertSee('PayOS VietQR');
    }

    public function test_admin_can_view_reconciliation_page_and_export_csv()
    {
        $admin = $this->getAdmin();

        Order::create([
            'user_id' => $admin->id,
            'order_code' => 'GD-RECON-001',
            'receiver_name' => 'Khách Đối Soát',
            'receiver_phone' => '0977889900',
            'receiver_email' => 'recon@test.com',
            'address' => '202 Pasteur',
            'province' => 'TP.HCM',
            'district' => 'Quận 3',
            'ward' => 'Võ Thị Sáu',
            'subtotal' => 850000,
            'shipping_fee' => 30000,
            'total_amount' => 880000,
            'payment_method' => 'cod',
            'receipt_type' => 'paper',
            'payment_status' => 'paid',
            'order_status' => 'completed',
        ]);

        $responseView = $this->actingAs($admin)->get(route('admin.accounting.reconciliation'));
        $responseView->assertStatus(200);
        $responseView->assertSee('Đối Soát Dòng Tiền Vận Chuyển & Thanh Toán');
        $responseView->assertSee('GD-RECON-001');
        $responseView->assertSee('880.000 ₫');

        // Mặc định xuất Excel .xls
        $responseExcel = $this->actingAs($admin)->get(route('admin.accounting.export.reconciliation'));
        $responseExcel->assertStatus(200);
        $this->assertEquals('application/vnd.ms-excel; charset=UTF-8', $responseExcel->headers->get('content-type'));
        $this->assertStringContainsString('.xls', $responseExcel->headers->get('content-disposition'));
        $this->assertStringContainsString('GD-RECON-001', $responseExcel->getContent());

        // Xuất CSV
        $responseCsv = $this->actingAs($admin)->get(route('admin.accounting.export.reconciliation', ['format' => 'csv']));
        $responseCsv->assertStatus(200);
        $content = $responseCsv->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('GD-RECON-001', $content);
    }
}
