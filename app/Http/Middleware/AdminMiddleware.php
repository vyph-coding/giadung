<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->hasAdminAccess()) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập khu vực này.');
        }

        $user = auth()->user();

        // 1. Phân quyền Shipper (Người giao hàng): chỉ được truy cập Quản lý giao hàng / Đơn hàng & Bảng kê nộp COD
        if ($user->isShipper()) {
            if (!$request->routeIs('admin.orders.*') && !$request->routeIs('admin.cod-remittances.*') && !$request->routeIs('admin.dashboard') && !$request->routeIs('logout')) {
                return redirect()->route('admin.orders.index')->with('error', 'Tài khoản nhân viên giao hàng chỉ có quyền quản lý giao hàng và bảng kê nộp COD.');
            }
        }

        // 2. Phân quyền Kỹ thuật viên: chỉ được truy cập Quản lý tiếp nhận & Bảo hành sản phẩm
        if ($user->isTechnician()) {
            if (!$request->routeIs('admin.warranties.*') && !$request->routeIs('admin.dashboard') && !$request->routeIs('logout')) {
                return redirect()->route('admin.warranties.index')->with('error', 'Tài khoản kỹ thuật viên chỉ có quyền tiếp nhận & xử lý bảo hành.');
            }
        }

        return $next($request);
    }
}
