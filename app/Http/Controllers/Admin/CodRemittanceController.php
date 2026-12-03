<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodRemittance;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;

class CodRemittanceController extends Controller
{
    /**
     * Danh sách các phiếu nộp COD
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = CodRemittance::with(['shipper', 'approver'])->latest();

        // Nếu là Shipper thì chỉ xem danh sách phiếu nộp của chính mình
        if ($user->isShipper()) {
            $query->where('shipper_id', $user->id);
        } elseif ($request->filled('shipper_id')) {
            $query->where('shipper_id', $request->shipper_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $remittances = $query->paginate(15)->withQueryString();

        // Thống kê nhanh cho Shipper hoặc Admin
        $unremittedOrders = Order::where('order_status', 'completed')
            ->where('cod_received_type', 'cash')
            ->whereNull('cod_reconciled_at');

        if ($user->isShipper()) {
            $unremittedOrders->where('shipper_id', $user->id);
        }

        $pendingCashTotal = (float) $unremittedOrders->sum('total_amount');
        $pendingOrdersCount = $unremittedOrders->count();

        $shippers = $user->isAdmin() ? User::where('role', 'shipper')->get() : collect();

        return view('admin.cod_remittances.index', compact(
            'remittances',
            'pendingCashTotal',
            'pendingOrdersCount',
            'shippers'
        ));
    }

    /**
     * Màn hình tạo bảng kê nộp tiền COD mới (Shipper chốt ca / nộp tiền)
     */
    public function create()
    {
        $user = auth()->user();

        // Lấy các đơn hàng tiền mặt đã giao hoàn thành mà chưa đối soát / chưa nộp
        $query = Order::where('order_status', 'completed')
            ->where('cod_received_type', 'cash')
            ->whereNull('cod_reconciled_at')
            ->latest('cod_collected_at');

        if ($user->isShipper()) {
            $query->where('shipper_id', $user->id);
        }

        $orders = $query->get();
        $totalAmount = (float) $orders->sum('total_amount');

        return view('admin.cod_remittances.create', compact('orders', 'totalAmount'));
    }

    /**
     * Lưu phiếu nộp tiền COD
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'order_ids' => 'required|array|min:1',
            'order_ids.*' => 'required|integer|exists:orders,id',
            'payment_method' => 'required|in:bank_transfer,cash',
            'proof_image' => 'nullable|image|max:5120', // Tối đa 5MB
            'note' => 'nullable|string|max:1000',
        ], [
            'order_ids.required' => 'Vui lòng chọn ít nhất 1 đơn hàng để nộp COD.',
            'order_ids.min' => 'Vui lòng chọn ít nhất 1 đơn hàng để nộp COD.',
            'payment_method.required' => 'Vui lòng chọn hình thức nộp tiền.',
            'proof_image.image' => 'File chứng từ phải là định dạng hình ảnh.',
            'proof_image.max' => 'Kích thước ảnh biên lai không được vượt quá 5MB.',
        ]);

        // Kiểm tra quyền sở hữu đơn hàng nếu là shipper
        $orderQuery = Order::whereIn('id', $request->order_ids)
            ->where('order_status', 'completed')
            ->where('cod_received_type', 'cash')
            ->whereNull('cod_reconciled_at');

        if ($user->isShipper()) {
            $orderQuery->where('shipper_id', $user->id);
        }

        $validOrders = $orderQuery->get();

        if ($validOrders->count() !== count($request->order_ids)) {
            return back()->with('error', 'Một số đơn hàng đã chọn không hợp lệ hoặc đã được nộp đối soát trước đó.')->withInput();
        }

        $totalAmount = (float) $validOrders->sum('total_amount');

        // Xử lý upload ảnh chứng từ chuyển khoản
        $proofImagePath = null;
        if ($request->hasFile('proof_image')) {
            $file = $request->file('proof_image');
            $fileName = 'proof_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $proofImagePath = $file->storeAs('cod_remittances', $fileName, 'public');
        }

        try {
            DB::transaction(function () use ($user, $validOrders, $totalAmount, $request, $proofImagePath) {
                CodRemittance::create([
                    'remittance_code' => CodRemittance::generateCode(),
                    'shipper_id' => $user->isShipper() ? $user->id : ($validOrders->first()->shipper_id ?? $user->id),
                    'total_amount' => $totalAmount,
                    'order_ids' => $validOrders->pluck('id')->toArray(),
                    'orders_count' => $validOrders->count(),
                    'payment_method' => $request->payment_method,
                    'proof_image' => $proofImagePath,
                    'note' => $request->note,
                    'status' => 'pending',
                ]);
            });

            return redirect()->route('admin.cod-remittances.index')->with('success', 'Tạo bảng kê nộp tiền COD thành công! Vui lòng chờ bộ phận Kế toán kiểm tra và khớp lệnh.');
        } catch (Exception $e) {
            return back()->with('error', 'Lỗi khi tạo bảng kê: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Chi tiết phiếu nộp COD
     */
    public function show($id)
    {
        $user = auth()->user();
        $remittance = CodRemittance::with(['shipper', 'approver'])->findOrFail($id);

        if ($user->isShipper() && $remittance->shipper_id !== $user->id) {
            abort(403, 'Bạn không có quyền xem phiếu nộp này.');
        }

        $orders = $remittance->orders_list;

        return view('admin.cod_remittances.show', compact('remittance', 'orders'));
    }
}
