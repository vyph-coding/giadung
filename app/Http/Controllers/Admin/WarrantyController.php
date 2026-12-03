<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WarrantyRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Exception;

class WarrantyController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Display a listing of warranty requests with statistics and filters.
     */
    public function index(Request $request)
    {
        $query = WarrantyRequest::query();

        // 1. Text search
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('warranty_code', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('customer_phone', 'like', "%{$q}%")
                    ->orWhere('order_code', 'like', "%{$q}%")
                    ->orWhere('product_name', 'like', "%{$q}%")
                    ->orWhere('serial_number', 'like', "%{$q}%");
            });
        }

        // 2. Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Summary counts for badges
        $stats = [
            'total' => WarrantyRequest::count(),
            'pending' => WarrantyRequest::where('status', 'pending')->count(),
            'received' => WarrantyRequest::where('status', 'received')->count(),
            'processing' => WarrantyRequest::where('status', 'processing')->count(),
            'completed' => WarrantyRequest::where('status', 'completed')->count(),
            'rejected' => WarrantyRequest::where('status', 'rejected')->count(),
        ];

        $warranties = $query->latest()->paginate(15)->withQueryString();

        return view('admin.warranties.index', compact('warranties', 'stats'));
    }

    /**
     * Display detailed warranty request with timeline and handling options.
     */
    public function show($id)
    {
        $warranty = WarrantyRequest::with(['user', 'order', 'product'])->findOrFail($id);
        return view('admin.warranties.show', compact('warranty'));
    }

    /**
     * Update warranty status, resolution, technician notes and fees.
     */
    public function updateStatus(Request $request, $id)
    {
        if (!auth()->check() || !auth()->user()->hasAdminAccess()) {
            abort(403, 'Bạn không có quyền cập nhật tiến trình bảo hành.');
        }

        $warranty = WarrantyRequest::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,received,processing,completed,rejected',
            'resolution' => 'nullable|string|max:255',
            'technician_notes' => 'nullable|string|max:2000',
            'fee' => 'nullable|numeric|min:0',
        ]);

        $oldStatus = $warranty->status;
        $newStatus = $request->status;

        $updateData = [
            'status' => $newStatus,
            'resolution' => $request->resolution,
            'technician_notes' => $request->technician_notes,
            'fee' => $request->filled('fee') ? $request->fee : 0,
        ];

        if ($newStatus === 'received' && !$warranty->received_at) {
            $updateData['received_at'] = now();
        }

        if ($newStatus === 'completed' && !$warranty->completed_at) {
            $updateData['completed_at'] = now();
        }

        $warranty->update($updateData);

        // Notify user if account exists
        if ($warranty->user) {
            $statusLabels = [
                'received' => 'Đã tiếp nhận sản phẩm bảo hành',
                'processing' => 'Đang tiến hành kiểm tra & sửa chữa',
                'completed' => 'Đã xử lý bảo hành xong & Bàn giao sản phẩm',
                'rejected' => 'Thông báo kết quả kiểm tra bảo hành',
            ];

            if (isset($statusLabels[$newStatus]) && $oldStatus !== $newStatus) {
                try {
                    $this->notificationService->notify(
                        $warranty->user,
                        $statusLabels[$newStatus],
                        "Hồ sơ bảo hành {$warranty->warranty_code} cho sản phẩm {$warranty->product_name} đã được chuyển sang trạng thái: " . $warranty->status_label,
                        "warranty",
                        route('warranty')
                    );
                } catch (Exception $e) {
                    \Illuminate\Support\Facades\Log::warning("Gửi thông báo bảo hành thất bại: " . $e->getMessage());
                }
            }
        }

        return back()->with('success', "Cập nhật hồ sơ bảo hành {$warranty->warranty_code} thành công!");
    }

    /**
     * Print / export warranty receipt
     */
    public function printReceipt($id)
    {
        $warranty = WarrantyRequest::with(['user', 'order'])->findOrFail($id);
        return view('admin.warranties.print', compact('warranty'));
    }

    /**
     * Delete warranty request
     */
    public function destroy($id)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Chỉ Quản trị viên cấp cao mới có quyền xóa hồ sơ bảo hành.');
        }

        $warranty = WarrantyRequest::findOrFail($id);
        $code = $warranty->warranty_code;
        $warranty->delete();

        return redirect()->route('admin.warranties.index')->with('success', "Đã xóa hồ sơ bảo hành {$code} thành công.");
    }
}
