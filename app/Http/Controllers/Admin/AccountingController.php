<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\CodRemittance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountingController extends Controller
{
    /**
     * Xác định khoảng ngày và tiêu đề kỳ báo cáo dựa theo request
     */
    protected function resolveDateRange(Request $request): array
    {
        $period = $request->input('period', 'this_month');
        $year = (int) $request->input('year', Carbon::now()->year);
        $month = (int) $request->input('month', Carbon::now()->month);

        switch ($period) {
            case 'today':
                $start = Carbon::today()->startOfDay();
                $end = Carbon::today()->endOfDay();
                $label = 'Hôm nay (' . $start->format('d/m/Y') . ')';
                $fileSuffix = 'hom_nay_' . $start->format('d_m_Y');
                break;

            case 'last_month':
                $lastMonth = Carbon::now()->subMonth();
                $start = $lastMonth->copy()->startOfMonth();
                $end = $lastMonth->copy()->endOfMonth();
                $label = 'Tháng trước (' . $start->format('m/Y') . ')';
                $fileSuffix = 'thang_' . $start->format('m_Y');
                break;

            case 'q1':
                $start = Carbon::createFromDate($year, 1, 1)->startOfDay();
                $end = Carbon::createFromDate($year, 3, 31)->endOfDay();
                $label = "Quý 1/{$year} (01/01 - 31/03/{$year})";
                $fileSuffix = "Q1_{$year}";
                break;

            case 'q2':
                $start = Carbon::createFromDate($year, 4, 1)->startOfDay();
                $end = Carbon::createFromDate($year, 6, 30)->endOfDay();
                $label = "Quý 2/{$year} (01/04 - 30/06/{$year})";
                $fileSuffix = "Q2_{$year}";
                break;

            case 'q3':
                $start = Carbon::createFromDate($year, 7, 1)->startOfDay();
                $end = Carbon::createFromDate($year, 9, 30)->endOfDay();
                $label = "Quý 3/{$year} (01/07 - 30/09/{$year})";
                $fileSuffix = "Q3_{$year}";
                break;

            case 'q4':
                $start = Carbon::createFromDate($year, 10, 1)->startOfDay();
                $end = Carbon::createFromDate($year, 12, 31)->endOfDay();
                $label = "Quý 4/{$year} (01/10 - 31/12/{$year})";
                $fileSuffix = "Q4_{$year}";
                break;

            case 'this_year':
                $start = Carbon::createFromDate($year, 1, 1)->startOfDay();
                $end = Carbon::createFromDate($year, 12, 31)->endOfDay();
                $label = "Cả năm {$year}";
                $fileSuffix = "Nam_{$year}";
                break;

            case 'custom':
                $startDateInput = $request->input('start_date');
                $endDateInput = $request->input('end_date');

                $start = $startDateInput ? Carbon::parse($startDateInput)->startOfDay() : Carbon::now()->startOfMonth();
                $end = $endDateInput ? Carbon::parse($endDateInput)->endOfDay() : Carbon::now()->endOfDay();

                $label = 'Từ ' . $start->format('d/m/Y') . ' đến ' . $end->format('d/m/Y');
                $fileSuffix = $start->format('d_m_Y') . '_den_' . $end->format('d_m_Y');
                break;

            case 'this_month':
            default:
                $period = 'this_month';
                // Cho phép chọn tháng cụ thể nếu truyền param month & year
                if ($request->filled('month')) {
                    $start = Carbon::createFromDate($year, $month, 1)->startOfDay();
                    $end = Carbon::createFromDate($year, $month, 1)->endOfMonth()->endOfDay();
                    $label = "Tháng {$month}/{$year}";
                    $fileSuffix = "Thang_{$month}_{$year}";
                } else {
                    $start = Carbon::now()->startOfMonth();
                    $end = Carbon::now()->endOfMonth();
                    $label = 'Tháng này (' . $start->format('m/Y') . ')';
                    $fileSuffix = 'thang_' . $start->format('m_Y');
                }
                break;
        }

        return [
            'start' => $start,
            'end' => $end,
            'label' => $label,
            'period' => $period,
            'year' => $year,
            'month' => $month,
            'file_suffix' => $fileSuffix,
        ];
    }

    /**
     * Màn hình Quyết toán thuế (Tax Settlement / Tax Report)
     */
    public function tax(Request $request)
    {
        $range = $this->resolveDateRange($request);
        $vatRate = (float) $request->input('vat_rate', 8); // Thuế suất mặc định 8% theo chính sách giảm thuế
        $orderStatus = $request->input('order_status', 'completed'); // Mặc định chỉ tính đơn Hoàn thành
        $paymentMethod = $request->input('payment_method', 'all');

        // Query cơ sở cho các đơn hàng trong kỳ quyết toán
        $baseQuery = Order::query()
            ->whereBetween('created_at', [$range['start'], $range['end']]);

        // Bộ lọc trạng thái đơn: mặc định 'completed'
        if ($orderStatus !== 'all') {
            $baseQuery->where('order_status', $orderStatus);
        } else {
            // Nếu chọn all thì vẫn loại bỏ đơn đã hủy và đã hoàn tiền khỏi doanh thu chịu thuế
            $baseQuery->whereNotIn('order_status', ['cancelled']);
            $baseQuery->where('payment_status', '!=', 'refunded');
        }

        // Bộ lọc phương thức thanh toán
        if ($paymentMethod !== 'all') {
            $baseQuery->where('payment_method', $paymentMethod);
        }

        // Tính các chỉ số tổng quan (Aggregate Dashboard)
        $summaryQuery = clone $baseQuery;
        $totalOrdersCount = $summaryQuery->count();
        $grossRevenue = (float) $summaryQuery->sum('total_amount'); // Doanh thu chịu thuế (đã gồm VAT)

        // Phân rã thuế: Giá bán lẻ gia dụng tại VN thông thường là giá đã bao gồm VAT (Gross)
        // Net = Gross / (1 + vatRate / 100)
        // VAT = Gross - Net
        $vatFactor = 1 + ($vatRate / 100);
        $netRevenue = $vatFactor > 0 ? ($grossRevenue / $vatFactor) : $grossRevenue;
        $vatAmount = $grossRevenue - $netRevenue;

        // Ước tính giá vốn hàng bán COGS (định mức ~65% doanh thu thuần nếu chưa có dữ liệu kho)
        $estimatedCogs = $netRevenue * 0.65;
        $estimatedGrossProfit = $netRevenue - $estimatedCogs;

        // Thống kê hóa đơn điện tử
        $electronicInvoicesCount = (clone $baseQuery)->where('receipt_type', 'electronic')->count();
        $electronicInvoicesSentCount = (clone $baseQuery)->where('receipt_type', 'electronic')->whereNotNull('receipt_sent_at')->count();

        // Danh sách đơn chi tiết (Paginate 25 đơn mỗi trang)
        $orders = $baseQuery->with(['user', 'payment', 'items'])
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.accounting.tax', compact(
            'orders',
            'range',
            'vatRate',
            'orderStatus',
            'paymentMethod',
            'totalOrdersCount',
            'grossRevenue',
            'netRevenue',
            'vatAmount',
            'estimatedCogs',
            'estimatedGrossProfit',
            'electronicInvoicesCount',
            'electronicInvoicesSentCount'
        ));
    }

    /**
     * Màn hình Doanh thu (Revenue Analytics)
     */
    public function revenue(Request $request)
    {
        $range = $this->resolveDateRange($request);
        $orderStatus = $request->input('order_status', 'completed');

        $baseQuery = Order::query()
            ->whereBetween('created_at', [$range['start'], $range['end']]);

        if ($orderStatus !== 'all') {
            $baseQuery->where('order_status', $orderStatus);
        } else {
            $baseQuery->whereNotIn('order_status', ['cancelled']);
        }

        $grossRevenue = (float) (clone $baseQuery)->sum('total_amount');
        $totalOrders = (clone $baseQuery)->count();
        $averageOrderValue = $totalOrders > 0 ? ($grossRevenue / $totalOrders) : 0;

        // Cơ cấu doanh thu theo phương thức thanh toán
        $paymentMethodsBreakdown = (clone $baseQuery)
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('payment_method')
            ->get();

        // Thống kê doanh thu theo mốc thời gian (Group by ngày hoặc tháng để vẽ Chart)
        $isYearly = in_array($range['period'], ['this_year']);
        if ($isYearly) {
            $trendQuery = (clone $baseQuery)
                ->select(DB::raw("strftime('%m', created_at) as period_key"), DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as count'))
                ->groupBy('period_key')
                ->orderBy('period_key')
                ->get()
                ->keyBy('period_key');

            $chartLabels = [];
            $chartValues = [];
            for ($m = 1; $m <= 12; $m++) {
                $key = str_pad($m, 2, '0', STR_PAD_LEFT);
                $chartLabels[] = "T{$m}";
                $chartValues[] = isset($trendQuery[$key]) ? (float) $trendQuery[$key]->total : 0;
            }
        } else {
            // Theo ngày trong kỳ
            $trendQuery = (clone $baseQuery)
                ->select(DB::raw("DATE(created_at) as period_key"), DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as count'))
                ->groupBy('period_key')
                ->orderBy('period_key')
                ->get()
                ->keyBy('period_key');

            $chartLabels = [];
            $chartValues = [];
            $cursor = $range['start']->copy();
            while ($cursor <= $range['end']) {
                $key = $cursor->format('Y-m-d');
                $chartLabels[] = $cursor->format('d/m');
                $chartValues[] = isset($trendQuery[$key]) ? (float) $trendQuery[$key]->total : 0;
                $cursor->addDay();
            }
        }

        // Top sản phẩm đóng góp doanh thu nhiều nhất
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$range['start'], $range['end']])
            ->where('orders.order_status', 'completed')
            ->select(
                'order_items.product_name',
                'order_items.product_code',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.total) as total_revenue')
            )
            ->groupBy('order_items.product_name', 'order_items.product_code')
            ->orderByDesc('total_revenue')
            ->limit(8)
            ->get();

        return view('admin.accounting.revenue', compact(
            'range',
            'orderStatus',
            'grossRevenue',
            'totalOrders',
            'averageOrderValue',
            'paymentMethodsBreakdown',
            'chartLabels',
            'chartValues',
            'topProducts'
        ));
    }

    /**
     * Màn hình Đối soát dòng tiền (Reconciliation)
     */
    public function reconciliation(Request $request)
    {
        $range = $this->resolveDateRange($request);
        $tab = $request->input('tab', 'all'); // 'cod', 'payos', 'all'

        $ordersQuery = Order::query()
            ->with(['payment', 'user'])
            ->whereBetween('created_at', [$range['start'], $range['end']]);

        // Thống kê dòng tiền COD (Thu hộ)
        $codCompleted = (clone $ordersQuery)->where('payment_method', 'cod')->where('order_status', 'completed');
        $codShipping = (clone $ordersQuery)->where('payment_method', 'cod')->where('order_status', 'shipping');

        $codCompletedTotal = (float) $codCompleted->sum('total_amount');
        $codCompletedCount = $codCompleted->count();
        $codShippingTotal = (float) $codShipping->sum('total_amount');
        $codShippingCount = $codShipping->count();

        // Thống kê dòng tiền PayOS / VietQR (Cổng thanh toán tự động)
        $payosOrders = (clone $ordersQuery)->whereIn('payment_method', ['payos', 'bank_transfer'])->where('payment_status', 'paid');
        $payosTotal = (float) $payosOrders->sum('total_amount');
        $payosCount = $payosOrders->count();

        // Danh sách đối soát chi tiết
        $reconciliationOrders = clone $ordersQuery;
        if ($tab === 'cod') {
            $reconciliationOrders->where('payment_method', 'cod');
        } elseif ($tab === 'payos') {
            $reconciliationOrders->whereIn('payment_method', ['payos', 'bank_transfer']);
        }

        $orders = $reconciliationOrders->latest('created_at')->paginate(25)->withQueryString();

        // Bảng kê nộp COD Shipper (Lớp 3)
        $remittances = CodRemittance::with(['shipper', 'approver'])
            ->latest()
            ->paginate(15, ['*'], 'remittance_page')
            ->withQueryString();

        $totalShipperHoldingCash = (float) Order::where('order_status', 'completed')
            ->where('cod_received_type', 'cash')
            ->whereNull('cod_reconciled_at')
            ->sum('total_amount');

        $pendingRemittancesCount = CodRemittance::where('status', 'pending')->count();
        $pendingRemittancesTotal = (float) CodRemittance::where('status', 'pending')->sum('total_amount');

        return view('admin.accounting.reconciliation', compact(
            'range',
            'tab',
            'orders',
            'codCompletedTotal',
            'codCompletedCount',
            'codShippingTotal',
            'codShippingCount',
            'payosTotal',
            'payosCount',
            'remittances',
            'totalShipperHoldingCash',
            'pendingRemittancesCount',
            'pendingRemittancesTotal'
        ));
    }

    /**
     * Kế toán Duyệt & Khớp lệnh bảng kê nộp COD của shipper
     */
    public function approveRemittance(Request $request, $id)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Chỉ Quản trị viên / Kế toán mới có quyền duyệt bảng kê COD.');
        }

        $remittance = CodRemittance::findOrFail($id);

        if ($remittance->status !== 'pending') {
            return back()->with('error', 'Phiếu nộp này đã được xử lý trước đó.');
        }

        try {
            DB::transaction(function () use ($remittance, $request) {
                $remittance->update([
                    'status' => 'approved',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'admin_note' => $request->admin_note,
                ]);

                // Đánh dấu tất cả đơn hàng trong phiếu đã đối soát thành công (giải phóng công nợ shipper)
                if (!empty($remittance->order_ids)) {
                    Order::whereIn('id', $remittance->order_ids)->update([
                        'cod_reconciled_at' => now(),
                    ]);
                }
            });

            return back()->with('success', "Đã khớp lệnh & duyệt thành công bảng kê {$remittance->remittance_code} (Tổng " . number_format($remittance->total_amount, 0, ',', '.') . "đ). Tiền mặt COD của shipper đã được đối soát!");
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi khi duyệt bảng kê: ' . $e->getMessage());
        }
    }

    /**
     * Kế toán Từ chối bảng kê nộp COD của shipper
     */
    public function rejectRemittance(Request $request, $id)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Chỉ Quản trị viên / Kế toán mới có quyền từ chối bảng kê COD.');
        }

        $remittance = CodRemittance::findOrFail($id);

        if ($remittance->status !== 'pending') {
            return back()->with('error', 'Phiếu nộp này đã được xử lý trước đó.');
        }

        $request->validate([
            'reason' => 'required|string|max:500',
        ], [
            'reason.required' => 'Vui lòng nhập lý do từ chối phiếu nộp tiền.',
        ]);

        $remittance->update([
            'status' => 'rejected',
            'admin_note' => $request->reason,
        ]);

        return back()->with('success', "Đã từ chối bảng kê {$remittance->remittance_code}.");
    }

    /**
     * Xuất file Excel / CSV Báo cáo Quyết toán thuế (Chuẩn tiếng Việt cho Excel & WPS Office)
     */
    public function exportTax(Request $request)
    {
        $range = $this->resolveDateRange($request);
        $vatRate = (float) $request->input('vat_rate', 8);
        $orderStatus = $request->input('order_status', 'completed');
        $paymentMethod = $request->input('payment_method', 'all');
        $format = $request->input('format', 'excel'); // mặc định excel

        $query = Order::query()
            ->with(['user', 'payment', 'items'])
            ->whereBetween('created_at', [$range['start'], $range['end']]);

        if ($orderStatus !== 'all') {
            $query->where('order_status', $orderStatus);
        } else {
            $query->whereNotIn('order_status', ['cancelled']);
            $query->where('payment_status', '!=', 'refunded');
        }

        if ($paymentMethod !== 'all') {
            $query->where('payment_method', $paymentMethod);
        }

        $orders = $query->latest('created_at')->get();
        $vatFactor = 1 + ($vatRate / 100);

        // Mặc định xuất file Excel (.xls) tương thích 100% với WPS Office & Microsoft Excel, tiếng Việt sắc nét không lỗi font
        if ($format !== 'csv') {
            $fileName = 'Bang_Ke_Quyet_Toan_Thue_VAT_' . $range['file_suffix'] . '.xls';
            $content = view('admin.accounting.exports.tax-excel', compact('orders', 'range', 'vatRate', 'vatFactor'))->render();

            return response($content, 200, [
                'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                'Cache-Control' => 'max-age=0, no-cache, must-revalidate, proxy-revalidate',
                'Pragma' => 'public',
            ]);
        }

        // Định dạng CSV
        $fileName = 'Bang_Ke_Quyet_Toan_Thue_VAT_' . $range['file_suffix'] . '.csv';
        $paymentNames = [
            'payos' => 'Cổng trực tuyến PayOS (QR/ATM)',
            'bank_transfer' => 'Chuyển khoản VietQR',
            'cod' => 'Tiền mặt khi nhận hàng (COD)',
            'installment' => 'Trả góp 0%',
        ];

        $statusNames = [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'processing' => 'Đang chuẩn bị',
            'shipping' => 'Đang giao hàng',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
        ];

        $response = new StreamedResponse(function () use ($orders, $range, $vatRate, $vatFactor, $paymentNames, $statusNames) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['CÔNG TY TNHH THƯƠNG MẠI & DỊCH VỤ GIADUNGPRO']);
            fputcsv($handle, ['HỆ THỐNG PHÂN PHỐI THIẾT BỊ GIA DỤNG CHÍNH HÃNG']);
            fputcsv($handle, ['BẢNG KÊ DOANH THU VÀ THUẾ GIÁ TRỊ GIA TĂNG (VAT) ĐẦU RA BÁN HÀNG']);
            fputcsv($handle, ['Kỳ quyết toán:', $range['label']]);
            fputcsv($handle, ['Thuế suất VAT áp dụng:', "{$vatRate}% (Theo quy định hiện hành)"]);
            fputcsv($handle, ['Thời điểm xuất báo cáo:', Carbon::now()->format('d/m/Y H:i:s')]);
            fputcsv($handle, ['Người lập biểu:', auth()->check() ? auth()->user()->name : 'Hệ thống Admin']);
            fputcsv($handle, []);

            fputcsv($handle, [
                'STT',
                'Mã đơn hàng',
                'Ngày đặt hàng',
                'Ngày cập nhật',
                'Tên khách hàng',
                'Mã KH / MST',
                'Số điện thoại',
                'Email nhận HĐĐT',
                'Địa chỉ giao hàng',
                'Phương thức thanh toán',
                'Trạng thái đơn hàng',
                'Trạng thái thanh toán',
                'Tổng tiền chịu thuế (Gross VNĐ)',
                'Doanh thu trước thuế (Net VNĐ)',
                'Thuế suất VAT',
                'Tiền thuế VAT (VNĐ)',
                'Loại biên lai',
                'Trạng thái gửi HĐĐT',
                'Mã GD Ngân hàng / PayOS',
            ]);

            $totalGross = 0;
            $totalNet = 0;
            $totalVat = 0;
            $index = 1;

            foreach ($orders as $order) {
                $gross = (float) $order->total_amount;
                $net = $vatFactor > 0 ? round($gross / $vatFactor, 2) : $gross;
                $vat = $gross - $net;

                $totalGross += $gross;
                $totalNet += $net;
                $totalVat += $vat;

                $customerCode = $order->user?->customer_code ?? ($order->user_id ? 'KH-' . str_pad($order->user_id, 5, '0', STR_PAD_LEFT) : 'KH-GUEST');
                $receiptStatus = $order->receipt_sent_at ? ('Đã gửi lúc ' . $order->receipt_sent_at->format('d/m/Y H:i')) : ($order->receipt_type === 'electronic' ? 'Chưa gửi email' : 'Biên lai giấy');
                $txnRef = $order->payment?->transaction_reference ?: ($order->payos_order_code ? 'PayOS #' . $order->payos_order_code : '-');

                fputcsv($handle, [
                    $index++,
                    $order->order_code,
                    $order->created_at->format('d/m/Y H:i'),
                    $order->updated_at->format('d/m/Y H:i'),
                    $order->receiver_name,
                    $customerCode,
                    $order->receiver_phone,
                    $order->receipt_email ?: $order->receiver_email,
                    "{$order->address}, {$order->ward}, {$order->district}, {$order->province}",
                    $paymentNames[$order->payment_method] ?? $order->payment_method,
                    $statusNames[$order->order_status] ?? $order->order_status,
                    $order->payment_status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán',
                    number_format($gross, 0, '', ''),
                    number_format($net, 0, '', ''),
                    "{$vatRate}%",
                    number_format($vat, 0, '', ''),
                    $order->receipt_type === 'electronic' ? 'Hóa đơn điện tử (E-Receipt)' : 'Biên lai giấy',
                    $receiptStatus,
                    $txnRef,
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, [
                'TỔNG CỘNG',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                "Tổng số đơn: " . count($orders),
                number_format($totalGross, 0, '', ''),
                number_format($totalNet, 0, '', ''),
                "{$vatRate}%",
                number_format($totalVat, 0, '', ''),
                '',
                '',
                '',
            ]);

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }

    /**
     * Xuất file Excel / CSV Đối soát dòng tiền
     */
    public function exportReconciliation(Request $request)
    {
        $range = $this->resolveDateRange($request);
        $tab = $request->input('tab', 'all');
        $format = $request->input('format', 'excel'); // mặc định excel

        $query = Order::query()
            ->with(['user', 'payment'])
            ->whereBetween('created_at', [$range['start'], $range['end']]);

        if ($tab === 'cod') {
            $query->where('payment_method', 'cod');
        } elseif ($tab === 'payos') {
            $query->whereIn('payment_method', ['payos', 'bank_transfer']);
        }

        $orders = $query->latest('created_at')->get();

        if ($format !== 'csv') {
            $fileName = 'Bang_Ke_Doi_Soat_Dong_Tien_' . $range['file_suffix'] . '.xls';
            $content = view('admin.accounting.exports.reconciliation-excel', compact('orders', 'range'))->render();

            return response($content, 200, [
                'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                'Cache-Control' => 'max-age=0, no-cache, must-revalidate, proxy-revalidate',
                'Pragma' => 'public',
            ]);
        }

        $fileName = 'Bang_Ke_Doi_Soat_Dong_Tien_' . $range['file_suffix'] . '.csv';

        $response = new StreamedResponse(function () use ($orders, $range) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['CÔNG TY TNHH GIADUNGPRO - BẢNG KÊ ĐỐI SOÁT DÒNG TIỀN']);
            fputcsv($handle, ['Kỳ đối soát:', $range['label']]);
            fputcsv($handle, ['Ngày xuất:', Carbon::now()->format('d/m/Y H:i')]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'STT',
                'Mã đơn hàng',
                'Ngày tạo',
                'Khách hàng',
                'Số điện thoại',
                'Phương thức',
                'Trạng thái đơn',
                'Trạng thái thu tiền',
                'Số tiền phải thu (VNĐ)',
                'Mã đối soát ngân hàng / Cổng',
                'Ngày ghi nhận thanh toán',
            ]);

            $total = 0;
            $idx = 1;
            foreach ($orders as $order) {
                $amt = (float) $order->total_amount;
                $total += $amt;
                fputcsv($handle, [
                    $idx++,
                    $order->order_code,
                    $order->created_at->format('d/m/Y H:i'),
                    $order->receiver_name,
                    $order->receiver_phone,
                    strtoupper($order->payment_method),
                    $order->order_status,
                    $order->payment_status === 'paid' ? 'Đã thu tiền' : 'Chưa thu',
                    number_format($amt, 0, '', ''),
                    $order->payment?->transaction_reference ?: ($order->payos_order_code ? 'PayOS #' . $order->payos_order_code : '-'),
                    $order->payment?->paid_at ? $order->payment->paid_at->format('d/m/Y H:i') : '-',
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['TỔNG CỘNG', '', '', '', '', '', '', '', number_format($total, 0, '', ''), '', '']);
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

        return $response;
    }
}
