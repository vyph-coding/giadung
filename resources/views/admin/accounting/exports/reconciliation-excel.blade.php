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
            background-color: #0f172a; 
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
        .bg-total { background-color: #e2e8f0; font-weight: bold; }
        .text-mono { font-family: 'Courier New', monospace; }
        .sign-title { font-weight: bold; text-align: center; font-size: 11pt; }
        .sign-note { font-style: italic; text-align: center; font-size: 9.5pt; color: #64748b; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="5" class="company-name">CÔNG TY TNHH THƯƠNG MẠI & DỊCH VỤ GIADUNGPRO</td>
            <td colspan="5" class="text-right meta-text">BẢNG KÊ ĐỐI SOÁT VẬN ĐƠN & DÒNG TIỀN</td>
        </tr>
        <tr>
            <td colspan="5" class="meta-text">Hệ thống phân phối thiết bị gia dụng chính hãng GiaDụngPro</td>
            <td colspan="5"></td>
        </tr>
        <tr><td colspan="10"></td></tr>
        <tr>
            <td colspan="10" class="report-title">
                BẢNG KÊ ĐỐI SOÁT THU HỘ COD VÀ CỔNG THANH TOÁN
            </td>
        </tr>
        <tr>
            <td colspan="10" class="report-subtitle">
                Kỳ đối soát: {{ $range['label'] }}
            </td>
        </tr>
        <tr><td colspan="10"></td></tr>
        <tr>
            <td colspan="5" class="meta-text">
                <strong>Thời điểm xuất:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}
            </td>
            <td colspan="5" class="text-right meta-text">
                <strong>Người lập:</strong> {{ auth()->check() ? auth()->user()->name : 'Hệ thống Quản trị' }}
            </td>
        </tr>
        <tr><td colspan="10"></td></tr>
    </table>

    <table class="tbl-data">
        <thead>
            <tr class="tbl-header">
                <th style="width: 45px;">STT</th>
                <th style="width: 140px;">Mã đơn hàng</th>
                <th style="width: 130px;">Ngày tạo</th>
                <th style="width: 180px;">Tên khách hàng</th>
                <th style="width: 120px;">Số điện thoại</th>
                <th style="width: 130px;">Phương thức</th>
                <th style="width: 140px;">Trạng thái vận đơn</th>
                <th style="width: 140px;">Trạng thái thu tiền</th>
                <th style="width: 150px;">Số tiền đối soát</th>
                <th style="width: 160px;">Mã GD Ngân hàng / PayOS</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($orders as $idx => $order)
                @php
                    $amt = (float) $order->total_amount;
                    $total += $amt;
                    $txnRef = $order->payment?->transaction_reference ?: ($order->payos_order_code ? 'PayOS #' . $order->payos_order_code : '-');
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="text-center font-bold text-mono">#{{ $order->order_code }}</td>
                    <td class="text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-left font-bold">{{ $order->receiver_name }}</td>
                    <td class="text-center text-mono">{{ $order->receiver_phone }}</td>
                    <td class="text-center">{{ strtoupper($order->payment_method) }}</td>
                    <td class="text-center">{{ $order->order_status === 'completed' ? 'Giao thành công' : $order->order_status }}</td>
                    <td class="text-center font-bold" style="color: {{ $order->payment_status === 'paid' ? '#047857' : '#d97706' }};">
                        {{ $order->payment_status === 'paid' ? 'Đã thu tiền' : 'Chưa thu tiền' }}
                    </td>
                    <td class="text-right font-bold" style="mso-number-format:'\#\,\#\#0';">{{ number_format($amt, 0, ',', '.') }} ₫</td>
                    <td class="text-center text-mono">{{ $txnRef }}</td>
                </tr>
            @endforeach
            <tr class="bg-total">
                <td colspan="8" class="text-center font-bold" style="padding: 10px;">
                    TỔNG CỘNG ({{ count($orders) }} bản ghi)
                </td>
                <td class="text-right font-bold" style="font-size: 11pt; mso-number-format:'\#\,\#\#0';">{{ number_format($total, 0, ',', '.') }} ₫</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
