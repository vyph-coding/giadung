<?php

namespace App\Http\Controllers;

use App\Models\WarrantyRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class WarrantyController extends Controller
{
    /**
     * Display Warranty Policy, 4-step Tracker, Lookup Tool and Claim Form
     */
    public function index(Request $request)
    {
        $lookupResult = null;
        $lookupCode = trim($request->get('lookup_code', ''));
        $lookupPhone = trim($request->get('lookup_phone', ''));

        if ($lookupCode !== '') {
            $lookupResult = WarrantyRequest::where('warranty_code', $lookupCode)
                ->orWhere('order_code', $lookupCode)
                ->orWhere('serial_number', $lookupCode)
                ->first();
        } elseif ($lookupPhone !== '') {
            $lookupResult = WarrantyRequest::where('customer_phone', $lookupPhone)
                ->latest()
                ->first();
        }

        // Suggestions for logged in user
        $userOrders = null;
        if (auth()->check()) {
            $userOrders = Order::with('items.product')
                ->where('user_id', auth()->id())
                ->whereIn('order_status', ['completed', 'shipping'])
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('warranty', compact('lookupResult', 'lookupCode', 'lookupPhone', 'userOrders'));
    }

    /**
     * Submit new customer warranty claim
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:100',
            'customer_address' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'order_code' => 'nullable|string|max:50',
            'serial_number' => 'nullable|string|max:50',
            'purchase_date' => 'nullable|date',
            'issue_description' => 'required|string|min:10|max:2000',
        ], [
            'customer_name.required' => 'Vui lòng nhập họ và tên của quý khách.',
            'customer_phone.required' => 'Vui lòng cung cấp số điện thoại liên hệ.',
            'customer_address.required' => 'Vui lòng cung cấp địa chỉ nhận máy bảo hành.',
            'product_name.required' => 'Vui lòng nhập tên thiết bị hoặc sản phẩm cần bảo hành.',
            'issue_description.required' => 'Vui lòng mô tả chi tiết lỗi hoặc hiện tượng hư hỏng.',
            'issue_description.min' => 'Mô tả hiện tượng lỗi cần chi tiết tối thiểu 10 ký tự.',
        ]);

        $warrantyCode = WarrantyRequest::generateWarrantyCode();

        $orderId = null;
        $productId = null;

        if ($request->filled('order_code')) {
            $order = Order::where('order_code', trim($request->order_code))->first();
            if ($order) {
                $orderId = $order->id;
            }
        }

        $warranty = WarrantyRequest::create([
            'warranty_code' => $warrantyCode,
            'user_id' => auth()->id(),
            'order_id' => $orderId,
            'order_code' => $request->order_code ? trim($request->order_code) : null,
            'product_id' => $productId,
            'product_name' => trim($request->product_name),
            'customer_name' => trim($request->customer_name),
            'customer_phone' => trim($request->customer_phone),
            'customer_email' => $request->customer_email ? trim($request->customer_email) : null,
            'customer_address' => trim($request->customer_address),
            'serial_number' => $request->serial_number ? trim($request->serial_number) : null,
            'purchase_date' => $request->purchase_date,
            'issue_description' => trim($request->issue_description),
            'status' => 'pending',
        ]);

        return redirect()->route('warranty', ['lookup_code' => $warrantyCode])
            ->with('warranty_success_code', $warrantyCode)
            ->with('success', "GiaDụngPro đã tiếp nhận yêu cầu bảo hành của quý khách! Mã hồ sơ là [{$warrantyCode}]. Chuyên viên kỹ thuật sẽ liên hệ hỗ trợ trong vòng 24h làm việc.");
    }

    /**
     * Quick AJAX lookup endpoint
     */
    public function lookup(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (empty($q)) {
            return response()->json(['success' => false, 'message' => 'Vui lòng nhập mã bảo hành hoặc số điện thoại.']);
        }

        $item = WarrantyRequest::where('warranty_code', $q)
            ->orWhere('customer_phone', $q)
            ->orWhere('order_code', $q)
            ->orWhere('serial_number', $q)
            ->first();

        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy hồ sơ bảo hành phù hợp với từ khóa tra cứu.']);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'code' => $item->warranty_code,
                'customer_name' => $item->customer_name,
                'phone' => substr($item->customer_phone, 0, 3) . '****' . substr($item->customer_phone, -3),
                'product_name' => $item->product_name,
                'status' => $item->status,
                'status_label' => $item->status_label,
                'step' => $item->status_badge['step'],
                'resolution' => $item->resolution,
                'technician_notes' => $item->technician_notes,
                'created_at' => $item->created_at->format('d/m/Y H:i'),
            ]
        ]);
    }
}
