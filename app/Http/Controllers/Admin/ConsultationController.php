<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /**
     * Danh sách phiếu yêu cầu tư vấn & thống kê.
     */
    public function index(Request $request)
    {
        $query = Consultation::with(['assignedStaff', 'user']);

        // Tìm kiếm theo tên, email, SĐT, tiêu đề
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhere('subject', 'like', "%{$q}%")
                    ->orWhere('message', 'like', "%{$q}%");
            });
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Lọc theo nhân viên được phân công
        if ($request->filled('assigned_to')) {
            if ($request->assigned_to === 'unassigned') {
                $query->whereNull('assigned_to');
            } else {
                $query->where('assigned_to', $request->assigned_to);
            }
        }

        $consultations = $query->latest('id')->paginate(15)->withQueryString();

        // Thống kê nhanh
        $totalRequests = Consultation::count();
        $pendingRequests = Consultation::where('status', 'pending')->count();
        $assignedRequests = Consultation::where('status', 'assigned')->count();
        $completedRequests = Consultation::where('status', 'completed')->count();

        // Lấy danh sách nhân sự (Bao gồm Quản trị viên và toàn bộ nhân viên các bộ phận)
        $staffList = User::whereIn('role', ['admin', 'sales', 'warehouse'])
            ->where('status', 'active')
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'sales' THEN 2 WHEN 'warehouse' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->get();

        return view('admin.consultations.index', compact(
            'consultations',
            'totalRequests',
            'pendingRequests',
            'assignedRequests',
            'completedRequests',
            'staffList'
        ));
    }

    /**
     * Phân công nhân viên hoặc admin phụ trách tư vấn.
     */
    public function assign(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);

        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ], [
            'assigned_to.required' => 'Vui lòng chọn nhân sự phụ trách tư vấn.',
            'assigned_to.exists'   => 'Nhân sự được chọn không tồn tại trong hệ thống.',
        ]);

        $staff = User::findOrFail($request->assigned_to);

        $consultation->update([
            'assigned_to' => $staff->id,
            'assigned_at' => now(),
            'status'      => 'assigned',
        ]);

        return back()->with('success', "Đã phân công thành công cho {$staff->name} (" . strtoupper($staff->role) . ") phụ trách tư vấn đơn #{$consultation->id}.");
    }

    /**
     * Cập nhật hoàn thành tư vấn (Đã tư vấn xong).
     */
    public function complete(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);

        $request->validate([
            'note' => 'nullable|string|max:1000',
        ]);

        $consultation->update([
            'status'       => 'completed',
            'consulted_at' => now(),
            'note'         => $request->note ? trim($request->note) : $consultation->note,
            // Nếu chưa có người nhận thì gán luôn cho người đang bấm hoàn thành
            'assigned_to'  => $consultation->assigned_to ?: auth()->id(),
        ]);

        return back()->with('success', "Đã cập nhật đơn tư vấn #{$consultation->id} thành trạng thái: ĐÃ TƯ VẤN XONG!");
    }

    /**
     * Cập nhật trạng thái và ghi chú tư vấn.
     */
    public function updateStatus(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,assigned,completed,cancelled',
            'note'   => 'nullable|string|max:1000',
        ]);

        $updateData = [
            'status' => $request->status,
            'note'   => $request->note ? trim($request->note) : $consultation->note,
        ];

        if ($request->status === 'completed' && empty($consultation->consulted_at)) {
            $updateData['consulted_at'] = now();
        }

        $consultation->update($updateData);

        return back()->with('success', "Đã cập nhật trạng thái đơn tư vấn #{$consultation->id} thành công.");
    }

    /**
     * Xóa phiếu yêu cầu tư vấn.
     */
    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->delete();

        return back()->with('success', "Đã xóa đơn tư vấn #{$id} thành công.");
    }
}
