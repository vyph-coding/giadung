<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use App\Services\NotificationService;
use App\Services\PayOSService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderController extends Controller
{
    protected $orderService;
    protected $notificationService;
    protected $payOSService;

    public function __construct(OrderService $orderService, NotificationService $notificationService, PayOSService $payOSService)
    {
        $this->orderService = $orderService;
        $this->notificationService = $notificationService;
        $this->payOSService = $payOSService;
    }

    public function index(Request $request)
    {
        $currentUser = auth()->user();
        $query = Order::with(['user', 'shipper']);

        // Phân hệ Shipper: lọc tab 'my_orders' (đơn của tôi) hoặc 'available' (đơn chờ nhận)
        $tab = $request->input('tab', 'all');
        if ($currentUser && $currentUser->isShipper()) {
            if ($tab === 'my_orders') {
                $query->where('shipper_id', $currentUser->id);
            } elseif ($tab === 'available') {
                $query->where(function ($sub) {
                    $sub->whereNull('shipper_id')
                        ->orWhere('shipper_id', 0);
                })->whereIn('order_status', ['confirmed', 'processing']);
            }
        }

        if ($request->filled('q')) {
            $q = trim($request->q);
            if (mb_strlen($q, 'UTF-8') === 1) {
                // Gõ 1 ký tự: Chỉ tìm các từ bắt đầu bằng ký tự này
                $query->where(function ($sub) use ($q) {
                    $sub->where('order_code', 'like', "{$q}%")
                        ->orWhere('receiver_name', 'like', "{$q}%")
                        ->orWhere('receiver_name', 'like', "% {$q}%")
                        ->orWhere('receiver_phone', 'like', "{$q}%")
                        ->orWhereHas('user', function ($u) use ($q) {
                            $u->where('name', 'like', "{$q}%")
                                ->orWhere('name', 'like', "% {$q}%")
                                ->orWhere('email', 'like', "{$q}%")
                                ->orWhere('phone', 'like', "{$q}%");
                        });
                });
            } else {
                // Gõ >= 2 ký tự: Tìm linh hoạt ở mọi vị trí
                $query->where(function ($sub) use ($q) {
                    $sub->where('order_code', 'like', "%{$q}%")
                        ->orWhere('receiver_name', 'like', "%{$q}%")
                        ->orWhere('receiver_phone', 'like', "%{$q}%")
                        ->orWhereHas('user', function ($u) use ($q) {
                            $u->where('name', 'like', "%{$q}%")
                                ->orWhere('email', 'like', "%{$q}%")
                                ->orWhere('phone', 'like', "%{$q}%");
                        });
                });
            }
        }

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders', 'tab'));
    }

    public function show($id)
    {
        $order = Order::with(['items.color', 'items.size', 'items.warranty', 'payment', 'user', 'shipper'])->findOrFail($id);
        $shippers = User::where('role', 'shipper')->where('status', 'active')->get();
        return view('admin.orders.show', compact('order', 'shippers'));
    }

    public function invoice($id)
    {
        $order = Order::with(['items.color', 'items.size', 'items.warranty', 'payment', 'user'])->findOrFail($id);
        return view('admin.orders.invoice', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        if (!auth()->check() || !auth()->user()->hasAdminAccess()) {
            abort(403, 'Bạn không có quyền cập nhật trạng thái đơn hàng.');
        }

        $order = Order::findOrFail($id);

        $request->validate([
            'order_status' => 'required|in:pending,confirmed,processing,shipping,completed,cancelled',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
        ]);

        $newOrderStatus = $request->order_status;
        $newPaymentStatus = $request->payment_status;
        $oldOrderStatus = $order->order_status;
        $oldPaymentStatus = $order->payment_status;

        // Transition restrictions:
        if ($oldOrderStatus === 'cancelled') {
            return back()->with('error', 'Đơn hàng đã hủy không thể cập nhật trạng thái khác.');
        }

        if ($oldOrderStatus === 'completed' && $newOrderStatus !== 'completed') {
            return back()->with('error', 'Đơn hàng đã hoàn thành không thể chuyển về trạng thái khác.');
        }

        // Ràng buộc logic: Khóa trạng thái Hoàn thành nếu chưa thanh toán
        if ($newOrderStatus === 'completed' && $newPaymentStatus !== 'paid') {
            return back()->with('error', "Đơn hàng chưa thanh toán. Vui lòng cập nhật trạng thái 'Đã thanh toán' trước khi Hoàn thành.")->withInput();
        }

        // Ràng buộc Lớp 2 (Hạn mức COD): Nếu chuyển sang 'shipping'
        if ($newOrderStatus === 'shipping' && $oldOrderStatus !== 'shipping') {
            $shipper = $order->shipper_id ? User::find($order->shipper_id) : (auth()->user()->isShipper() ? auth()->user() : null);
            if ($shipper && $shipper->isShipper()) {
                if (!$order->shipper_id) {
                    $order->shipper_id = $shipper->id;
                }
                if ($order->payment_method === 'cod') {
                    if ($shipper->isCodLimitExceeded()) {
                        return back()->with('error', "Không thể giao đơn: Shipper {$shipper->name} đang giữ " . number_format($shipper->current_cash_on_hand, 0, ',', '.') . "đ tiền mặt COD, đã chạm hạn mức tối đa (" . number_format($shipper->effective_cod_limit, 0, ',', '.') . "đ). Shipper cần nộp bảng kê COD về shop trước!")->withInput();
                    }
                    if ($shipper->current_cash_on_hand + $order->total_amount > $shipper->effective_cod_limit) {
                        return back()->with('error', "Không thể giao đơn: Đơn hàng này có giá trị " . number_format($order->total_amount, 0, ',', '.') . "đ, sẽ làm shipper {$shipper->name} vượt hạn mức COD tối đa (" . number_format($shipper->effective_cod_limit, 0, ',', '.') . "đ).")->withInput();
                    }
                }
            }
        }

        // Logic check: cancel order
        if ($newOrderStatus === 'cancelled' && $oldOrderStatus !== 'cancelled') {
            try {
                $this->orderService->cancelOrder($order, true);
                // Also update payment status if admin specified it
                $order->update([
                    'payment_status' => $newPaymentStatus,
                ]);
                return back()->with('success', 'Đơn hàng đã được hủy và hoàn lại tồn kho thành công.');
            } catch (Exception $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        // Standard update
        try {
            DB::transaction(function () use ($order, $newOrderStatus, $newPaymentStatus, $request) {
                $updateData = [
                    'order_status' => $newOrderStatus,
                    'payment_status' => $newPaymentStatus,
                ];

                // Nếu chuyển sang completed
                if ($newOrderStatus === 'completed') {
                    if ($request->filled('cod_received_type')) {
                        $updateData['cod_received_type'] = $request->cod_received_type;
                        $updateData['cod_collected_at'] = now();
                    } elseif ($order->payment_method === 'cod' && empty($order->cod_received_type)) {
                        $updateData['cod_received_type'] = 'cash';
                        $updateData['cod_collected_at'] = now();
                    }
                }

                if ($newOrderStatus === 'shipping' && empty($order->shipper_id) && auth()->user()->isShipper()) {
                    $updateData['shipper_id'] = auth()->id();
                }

                $order->update($updateData);

                // Update payment details as well if payment status changed
                if ($order->payment) {
                    $order->payment->update([
                        'status' => $newPaymentStatus === 'paid' ? 'completed' : ($newPaymentStatus === 'refunded' ? 'refunded' : 'pending'),
                        'paid_at' => $newPaymentStatus === 'paid' ? now() : null,
                    ]);
                }
            });

            // Tích điểm thưởng cho khách hàng khi hoàn thành đơn
            if ($newOrderStatus === 'completed' && $oldOrderStatus !== 'completed') {
                $this->orderService->awardOrderPoints($order);
            }

            // Send notification to customer based on status
            if ($order->user) {
                $title = "";
                $content = "";

                if ($newOrderStatus === 'confirmed' && $oldOrderStatus !== 'confirmed') {
                    $title = "Đơn hàng đã được duyệt";
                    $content = "Đơn hàng {$order->order_code} của bạn đã được quản trị viên duyệt.";
                } elseif ($newOrderStatus === 'processing' && $oldOrderStatus !== 'processing') {
                    $title = "Đơn đang chuẩn bị";
                    $content = "Đơn hàng {$order->order_code} của bạn đang được đóng gói chuẩn bị hàng.";
                } elseif ($newOrderStatus === 'shipping' && $oldOrderStatus !== 'shipping') {
                    $title = "Đơn đang giao";
                    $content = "Đơn hàng {$order->order_code} đang được giao đi bởi đơn vị vận chuyển.";
                } elseif ($newOrderStatus === 'completed' && $oldOrderStatus !== 'completed') {
                    $title = "Giao hàng thành công";
                    $content = "Đơn hàng {$order->order_code} đã giao thành công tới tay quý khách.";
                }

                if ($newPaymentStatus === 'refunded' && $oldPaymentStatus !== 'refunded') {
                    $title = "Đơn hàng đã hoàn tiền";
                    $content = "Số tiền của đơn hàng {$order->order_code} đã được hoàn lại.";
                }

                if ($title && $content) {
                    $this->notificationService->notify(
                        $order->user,
                        $title,
                        $content,
                        "order",
                        route('orders.show', $order->id)
                    );
                }
            }

            // Gửi hóa đơn điện tử nếu khách hàng chọn nhận biên lai điện tử
            if ($newPaymentStatus === 'paid' && $oldPaymentStatus !== 'paid') {
                try {
                    $this->orderService->sendElectronicInvoice($order->fresh());
                } catch (Exception $e) {
                    \Illuminate\Support\Facades\Log::warning("Gửi hóa đơn điện tử tự động thất bại: " . $e->getMessage());
                }
            }

            return back()->with('success', 'Cập nhật trạng thái đơn hàng thành công.');
        } catch (Exception $e) {
            return back()->with('error', 'Lỗi hệ thống: ' . $e->getMessage());
        }
    }

    /**
     * Gửi / Gửi lại hóa đơn điện tử thủ công qua email
     */
    public function sendReceipt($id)
    {
        $order = Order::findOrFail($id);

        if ($order->payment_status !== 'paid') {
            return back()->with('error', 'Chỉ có thể xuất biên lai điện tử cho đơn hàng đã thanh toán.');
        }

        if ($order->receipt_type !== 'electronic') {
            $order->update([
                'receipt_type' => 'electronic',
                'receipt_email' => $order->receipt_email ?: $order->receiver_email,
            ]);
        }

        $sent = $this->orderService->sendElectronicInvoice($order, true);

        if ($sent) {
            $target = $order->receipt_email ?: $order->receiver_email;
            return back()->with('success', "Đã gửi hóa đơn điện tử thành công tới email {$target}.");
        }

        return back()->with('error', 'Gửi hóa đơn điện tử thất bại. Vui lòng kiểm tra lại kết nối email.');
    }

    /**
     * Shipper bấm nhận giao đơn hàng (Lớp 2: Ràng buộc Hạn mức COD)
     */
    public function assignToMe($id)
    {
        $user = auth()->user();
        if (!$user || !$user->isShipper()) {
            return back()->with('error', 'Chỉ nhân viên giao hàng (Shipper) mới có quyền nhận đơn.');
        }

        $order = Order::findOrFail($id);

        if (!in_array($order->order_status, ['confirmed', 'processing'])) {
            return back()->with('error', 'Đơn hàng không ở trạng thái sẵn sàng để nhận giao.');
        }

        if ($order->shipper_id && $order->shipper_id !== $user->id) {
            return back()->with('error', 'Đơn hàng này đã được một shipper khác tiếp nhận.');
        }

        // Ràng buộc Lớp 2: Kiểm tra Hạn mức giữ tiền mặt COD
        if ($order->payment_method === 'cod') {
            if ($user->isCodLimitExceeded()) {
                return back()->with('error', 'CẢNH BÁO HẠN MỨC COD: Bạn đang giữ ' . number_format($user->current_cash_on_hand, 0, ',', '.') . 'đ tiền mặt COD, đã chạm/vượt hạn mức tối đa (' . number_format($user->effective_cod_limit, 0, ',', '.') . 'đ). Vui lòng tạo bảng kê nộp tiền về shop trước khi nhận thêm đơn mới!');
            }

            if ($user->current_cash_on_hand + $order->total_amount > $user->effective_cod_limit) {
                return back()->with('error', 'CẢNH BÁO HẠN MỨC COD: Đơn hàng này có giá trị ' . number_format($order->total_amount, 0, ',', '.') . 'đ. Nếu nhận thêm đơn này bạn sẽ vượt hạn mức COD an toàn (' . number_format($user->effective_cod_limit, 0, ',', '.') . 'đ). Vui lòng nộp bớt tiền COD chốt ca!');
            }
        }

        $order->update([
            'shipper_id' => $user->id,
            'order_status' => 'shipping',
        ]);

        return back()->with('success', "Đã nhận giao đơn hàng {$order->order_code} thành công!");
    }

    /**
     * Lấy dữ liệu mã QR PayOS / VietQR động tại điểm giao hàng (Lớp 1)
     */
    public function getDeliveryQr($id)
    {
        $order = Order::findOrFail($id);
        $amount = (int) round($order->total_amount);

        $qrUrl = null;
        $checkoutUrl = $order->payos_checkout_url;

        // Thử sinh link PayOS chính thức nếu PayOS đã cấu hình
        if ($this->payOSService->isConfigured()) {
            try {
                if (empty($checkoutUrl)) {
                    $linkData = $this->payOSService->createPaymentLink($order);
                    $checkoutUrl = $linkData['checkoutUrl'] ?? null;
                    $qrUrl = $linkData['qrCode'] ?? null;
                }
            } catch (Exception $e) {
                \Illuminate\Support\Facades\Log::warning("PayOS QR generation error: " . $e->getMessage());
            }
        }

        // Fallback: Sinh chuẩn VietQR QuickLink (quét trên mọi app Mobile Banking của VN)
        if (empty($qrUrl)) {
            $bankBin = config('services.payos.bank_bin', '970415'); // VietinBank mặc định hoặc theo config
            $accountNumber = config('services.payos.account_number', '113366668888');
            $accountName = urlencode(config('services.payos.account_name', 'GIADUNGPRO SHOP'));
            $desc = urlencode('DH ' . $order->order_code);
            $qrUrl = "https://img.vietqr.io/image/{$bankBin}-{$accountNumber}-compact2.png?amount={$amount}&addInfo={$desc}&accountName={$accountName}";
        }

        return response()->json([
            'success' => true,
            'order_code' => $order->order_code,
            'amount' => $amount,
            'formatted_amount' => number_format($amount, 0, ',', '.') . ' ₫',
            'qr_url' => $qrUrl,
            'checkout_url' => $checkoutUrl,
        ]);
    }

    /**
     * Xác nhận giao hàng thành công & Thu tiền COD (Lớp 1: VietQR PayOS hoặc Tiền mặt)
     */
    public function confirmDelivery(Request $request, $id)
    {
        $user = auth()->user();
        $order = Order::findOrFail($id);

        if ($user->isShipper() && $order->shipper_id && $order->shipper_id !== $user->id) {
            return back()->with('error', 'Bạn không phụ trách đơn hàng này.');
        }

        $request->validate([
            'payment_type' => 'required|in:payos,cash',
        ]);

        $paymentType = $request->payment_type; // 'payos' hoặc 'cash'

        try {
            DB::transaction(function () use ($order, $paymentType, $user) {
                $order->update([
                    'order_status' => 'completed',
                    'payment_status' => 'paid',
                    'cod_received_type' => $paymentType,
                    'cod_collected_at' => now(),
                    'shipper_id' => $order->shipper_id ?: $user->id,
                ]);

                if ($order->payment) {
                    $order->payment->update([
                        'status' => 'completed',
                        'paid_at' => now(),
                        'payment_method' => $paymentType === 'payos' ? 'payos' : 'cod',
                    ]);
                }
            });

            // Tích điểm cho khách
            $this->orderService->awardOrderPoints($order);

            // Gửi hóa đơn điện tử tự động
            try {
                $this->orderService->sendElectronicInvoice($order->fresh());
            } catch (Exception $e) {}

            // Gửi thông báo tới khách hàng
            if ($order->user) {
                $this->notificationService->notify(
                    $order->user,
                    "Giao hàng thành công",
                    "Đơn hàng {$order->order_code} đã giao thành công tới tay quý khách.",
                    "order",
                    route('orders.show', $order->id)
                );
            }

            if ($paymentType === 'payos') {
                $msg = "Xác nhận giao thành công! Khách đã quét VietQR PayOS (" . number_format($order->total_amount, 0, ',', '.') . " ₫). Tiền chuyển thẳng về tài khoản Shop (không tính vào công nợ Shipper).";
            } else {
                $msg = "Xác nhận giao thành công! Đã thu tiền mặt COD " . number_format($order->total_amount, 0, ',', '.') . " ₫. Tiền được cộng vào công nợ giữ tiền của bạn.";
            }

            return back()->with('success', $msg);
        } catch (Exception $e) {
            return back()->with('error', 'Lỗi khi cập nhật giao hàng: ' . $e->getMessage());
        }
    }

    /**
     * Admin / Quản lý Kho chủ động chỉ định (gán) hoặc đổi Shipper cho đơn hàng
     */
    public function assignShipper(Request $request, $id)
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isWarehouse())) {
            abort(403, 'Bạn không có quyền chỉ định người giao hàng.');
        }

        $order = Order::findOrFail($id);

        $request->validate([
            'shipper_id' => 'nullable|exists:users,id',
        ]);

        if ($request->filled('shipper_id')) {
            $shipper = User::where('role', 'shipper')->findOrFail($request->shipper_id);

            // Kiểm tra Lớp 2: Hạn mức COD nếu đơn này là COD
            if ($order->payment_method === 'cod') {
                if ($shipper->isCodLimitExceeded()) {
                    return back()->with('error', "Không thể gán: Shipper {$shipper->name} đang giữ " . number_format($shipper->current_cash_on_hand, 0, ',', '.') . "đ tiền mặt COD, đã chạm/vượt hạn mức tối đa (" . number_format($shipper->effective_cod_limit, 0, ',', '.') . "đ). Shipper cần nộp tiền chốt ca trước!")->withInput();
                }

                if ($shipper->current_cash_on_hand + $order->total_amount > $shipper->effective_cod_limit) {
                    return back()->with('error', "Không thể gán: Đơn hàng này có giá trị " . number_format($order->total_amount, 0, ',', '.') . "đ, nếu gán cho shipper {$shipper->name} sẽ vượt hạn mức COD cho phép (" . number_format($shipper->effective_cod_limit, 0, ',', '.') . "đ).")->withInput();
                }
            }

            $order->update([
                'shipper_id' => $shipper->id,
            ]);

            return back()->with('success', "Đã chỉ định shipper {$shipper->name} phụ trách đơn hàng này thành công!");
        } else {
            // Hủy gán shipper
            $order->update([
                'shipper_id' => null,
            ]);

            return back()->with('success', "Đã hủy phân công người giao hàng cho đơn hàng.");
        }
    }
}
