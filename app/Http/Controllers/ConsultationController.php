<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    /**
     * Tiếp nhận yêu cầu tư vấn từ khách hàng tại Trang Chủ.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'required|string|max:20',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ], [
            'name.required'    => 'Vui lòng nhập họ và tên của bạn.',
            'email.required'   => 'Vui lòng nhập địa chỉ email.',
            'email.email'      => 'Địa chỉ email không hợp lệ.',
            'phone.required'   => 'Vui lòng nhập số điện thoại để nhân viên liên hệ tư vấn.',
            'subject.required' => 'Vui lòng chọn hoặc nhập nhu cầu cần tư vấn.',
            'message.required' => 'Vui lòng nhập nội dung hoặc câu hỏi cần giải đáp.',
        ]);

        $consultation = Consultation::create([
            'user_id' => Auth::id(),
            'name'    => trim($validated['name']),
            'email'   => trim($validated['email']),
            'phone'   => trim($validated['phone']),
            'subject' => trim($validated['subject']),
            'message' => trim($validated['message']),
            'status'  => 'pending',
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'GiaDụngPro đã nhận được yêu cầu tư vấn của bạn! Đội ngũ chuyên viên sẽ liên hệ hỗ trợ bạn trong vòng 2 giờ làm việc.',
            ]);
        }

        return back()->with('consultation_success', 'GiaDụngPro đã nhận được yêu cầu tư vấn của bạn! Đội ngũ chuyên viên sẽ liên hệ hỗ trợ bạn trong vòng 2 giờ làm việc.');
    }
}
