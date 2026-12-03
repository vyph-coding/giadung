<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        body { font-family: 'Times New Roman', Arial, sans-serif; font-size: 11pt; color: #000000; }
        table { border-collapse: collapse; width: 100%; }
        .company-name { font-size: 12pt; font-weight: bold; color: #ea580c; }
        .report-title { font-size: 15pt; font-weight: bold; text-align: center; color: #0f172a; padding: 10px 0; }
        .report-subtitle { font-size: 11pt; font-style: italic; text-align: center; color: #475569; }
        .meta-text { font-size: 10pt; color: #334155; }
        .tbl-header th { 
            background-color: #ea580c; 
            color: #ffffff; 
            font-weight: bold; 
            text-align: center; 
            border: 1px solid #94a3b8; 
            padding: 8px 6px; 
            font-size: 10pt;
        }
        .tbl-data td { 
            border: 1px solid #cbd5e1; 
            padding: 6px 8px; 
            font-size: 10.5pt; 
            vertical-align: middle; 
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .bg-total { background-color: #fed7aa; font-weight: bold; }
        .text-mono { font-family: 'Courier New', monospace; }
        .sign-title { font-weight: bold; text-align: center; font-size: 11pt; }
        .sign-note { font-style: italic; text-align: center; font-size: 9.5pt; color: #64748b; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="5" class="company-name">CÔNG TY TNHH THƯƠNG MẠI & DỊCH VỤ GIADUNGPRO</td>
            <td colspan="6" class="text-right meta-text">Mẫu số: 01-1/GTGT</td>
        </tr>
        <tr>
            <td colspan="5" class="meta-text">Hệ thống phân phối thiết bị gia dụng chính hãng GiaDụngPro</td>
            <td colspan="6" class="text-right meta-text">Ban hành kèm theo TT số 80/2021/TT-BTC</td>
        </tr>
        <tr>
            <td colspan="5" class="meta-text">Địa chỉ: 123 Đường Công Nghệ, Khu Đô Thị Mới, Hà Nội / TP.HCM</td>
            <td colspan="6"></td>
        </tr>
        <tr><td colspan="11"></td></tr>
        <tr>
            <td colspan="11" class="report-title">
                BẢNG KÊ DOANH THU VÀ THUẾ GIÁ TRỊ GIA TĂNG (VAT) ĐẦU RA BÁN HÀNG
            </td>
        </tr>
        <tr>
            <td colspan="11" class="report-subtitle">
                Kỳ quyết toán: {{ $range['label'] }} (Thuế suất VAT áp dụng: {{ $vatRate }}%)
            </td>
        </tr>
        <tr><td colspan="11"></td></tr>
        <tr>
            <td colspan="6" class="meta-text">
                <strong>Thời điểm xuất báo cáo:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}
            </td>
            <td colspan="5" class="text-right meta-text">
                <strong>Người lập biểu:</strong> {{ auth()->check() ? auth()->user()->name : 'Hệ thống Quản trị' }}
            </td>
        </tr>
        <tr><td colspan="11"></td></tr>
    </table>

    <table class="tbl-data">
        <thead>
            <tr class="tbl-header">
                <th style="width: 45px;">STT</th>
                <th style="width: 140px;">Mã đơn hàng</th>
                <th style="width: 130px;">Ngày đặt hàng</th>
                <th style="width: 170px;">Tên khách hàng</th>
                <th style="width: 110px;">Mã KH / MST</th>
                <th style="width: 110px;">Số điện thoại</th>
                <th style="width: 160px;">Phương thức thanh toán</th>
                <th style="width: 140px;">Doanh thu chịu thuế (Gross)</th>
                <th style="width: 90px;">Thuế suất</th>
                <th style="width: 120px;">Tiền thuế VAT</th>
                <th style="width: 140px;">Doanh thu chưa thuế (Net)</th>
                <th style="width: 130px;">Hóa đơn điện tử</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalGross = 0;
                $totalNet = 0;
                $totalVat = 0;
                $paymentNames = [
                    'payos' => 'PayOS VietQR',
                    'bank_transfer' => 'Chuyển khoản VietQR',
                    'cod' => 'Tiền mặt khi nhận (COD)',
                    'installment' => 'Trả góp 0%',
                ];
            @endphp
            @foreach($orders as $idx => $order)
                @php
                    $gross = (float) $order->total_amount;
                    $net = $vatFactor > 0 ? round($gross / $vatFactor, 2) : $gross;
                    $vat = $gross - $net;

                    $totalGross += $gross;
                    $totalNet += $net;
                    $totalVat += $vat;

                    $customerCode = $order->user?->customer_code ?? ($order->user_id ? 'KH-' . str_pad($order->user_id, 5, '0', STR_PAD_LEFT) : 'KH-GUEST');
                    $methodName = $paymentNames[$order->payment_method] ?? strtoupper($order->payment_method);
                    $receiptStatus = $order->receipt_sent_at ? 'Đã gửi E-Receipt' : ($order->receipt_type === 'electronic' ? 'Chờ gửi email' : 'Biên lai giấy');
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="text-center font-bold text-mono">#{{ $order->order_code }}</td>
                    <td class="text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-left font-bold">{{ $order->receiver_name }}</td>
                    <td class="text-center text-mono">{{ $customerCode }}</td>
                    <td class="text-center text-mono">{{ $order->receiver_phone }}</td>
                    <td class="text-left">{{ $methodName }}</td>
                    <td class="text-right font-bold" style="mso-number-format:'\#\,\#\#0';">{{ number_format($gross, 0, ',', '.') }} ₫</td>
                    <td class="text-center">{{ $vatRate }}%</td>
                    <td class="text-right font-bold" style="color: #dc2626; mso-number-format:'\#\,\#\#0';">{{ number_format($vat, 0, ',', '.') }} ₫</td>
                    <td class="text-right" style="color: #0369a1; mso-number-format:'\#\,\#\#0';">{{ number_format($net, 0, ',', '.') }} ₫</td>
                    <td class="text-center">{{ $receiptStatus }}</td>
                </tr>
            @endforeach
            <tr class="bg-total">
                <td colspan="7" class="text-center font-bold" style="padding: 10px;">
                    TỔNG CỘNG ({{ count($orders) }} đơn hàng)
                </td>
                <td class="text-right font-bold" style="font-size: 11pt; mso-number-format:'\#\,\#\#0';">{{ number_format($totalGross, 0, ',', '.') }} ₫</td>
                <td class="text-center font-bold">{{ $vatRate }}%</td>
                <td class="text-right font-bold" style="font-size: 11pt; color: #dc2626; mso-number-format:'\#\,\#\#0';">{{ number_format($totalVat, 0, ',', '.') }} ₫</td>
                <td class="text-right font-bold" style="font-size: 11pt; color: #0369a1; mso-number-format:'\#\,\#\#0';">{{ number_format($totalNet, 0, ',', '.') }} ₫</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tr><td colspan="11"></td></tr>
        <tr><td colspan="11"></td></tr>
        <tr>
            <td colspan="3" class="sign-title">NGƯỜI LẬP BIỂU</td>
            <td colspan="4" class="sign-title">KẾ TOÁN TRƯỞNG</td>
            <td colspan="4" class="sign-title">GIÁM ĐỐC / ĐẠI DIỆN PHÁP LUẬT</td>
        </tr>
        <tr>
            <td colspan="3" class="sign-note">(Ký, ghi rõ họ tên)</td>
            <td colspan="4" class="sign-note">(Ký, ghi rõ họ tên)</td>
            <td colspan="4" class="sign-note">(Ký, đóng dấu, ghi rõ họ tên)</td>
        </tr>
        <tr><td colspan="11" style="height: 60px;"></td></tr>
        <tr>
            <td colspan="3" class="text-center font-bold">{{ auth()->check() ? auth()->user()->name : 'Admin' }}</td>
            <td colspan="4" class="text-center font-bold"></td>
            <td colspan="4" class="text-center font-bold">Ban Giám Đốc GiaDụngPro</td>
        </tr>
    </table>
</body>
</html>
