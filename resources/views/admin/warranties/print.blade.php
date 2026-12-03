<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phiếu Tiếp Nhận Bảo Hành - {{ $warranty->warranty_code }} - GiaDụngPro</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111;
            background: #fff;
            margin: 0;
            padding: 24px;
            font-size: 13pt;
            line-height: 1.4;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #000;
            padding: 24px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .company-info {
            font-size: 10.5pt;
            color: #333;
        }
        .title-box {
            text-align: center;
            margin-bottom: 20px;
        }
        .title {
            font-size: 18pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .code {
            font-size: 14pt;
            font-family: monospace;
            font-weight: bold;
            color: #c2410c;
        }
        .table-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .table-info td {
            padding: 6px 4px;
            vertical-align: top;
        }
        .label {
            font-weight: bold;
            width: 25%;
        }
        .box-section {
            border: 1px solid #666;
            padding: 10px;
            margin-bottom: 16px;
            border-radius: 4px;
        }
        .box-title {
            font-weight: bold;
            font-size: 11pt;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            text-align: center;
        }
        .sig-col {
            width: 45%;
        }
        .sig-title {
            font-weight: bold;
        }
        .sig-sub {
            font-size: 10pt;
            font-style: italic;
            margin-bottom: 60px;
        }
        .print-btn {
            background: #ea580c;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 12pt;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 0;
            }
            .container {
                border: 1px solid #000;
            }
        }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center;">
        <button class="print-btn" onclick="window.print()">🖨️ IN PHIẾU BẢO HÀNH (CTRL + P)</button>
    </div>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div>
                <div class="company-name">HỆ THỐNG GIA DỤNG PRO</div>
                <div class="company-info">Hotline: 1900 8899 | Website: giadungpro.vn</div>
                <div class="company-info">Hà Nội: Số 10 Cầu Giấy | TP.HCM: Số 20 Trần Hưng Đạo, Q.1</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 10pt;">Ngày in phiếu:</div>
                <div style="font-weight: bold;">{{ now()->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        <!-- Title -->
        <div class="title-box">
            <div class="title">PHIẾU TIẾP NHẬN BẢO HÀNH SẢN PHẨM</div>
            <div>Mã số tiếp nhận: <span class="code">{{ $warranty->warranty_code }}</span></div>
        </div>

        <!-- Thông tin khách hàng & sản phẩm -->
        <table class="table-info">
            <tr>
                <td class="label">Khách hàng:</td>
                <td><strong>{{ $warranty->customer_name }}</strong></td>
                <td class="label">Số điện thoại:</td>
                <td><strong>{{ $warranty->customer_phone }}</strong></td>
            </tr>
            <tr>
                <td class="label">Email:</td>
                <td>{{ $warranty->customer_email ?: 'N/A' }}</td>
                <td class="label">Mã đơn hàng:</td>
                <td>{{ $warranty->order_code ?: 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Địa chỉ hoàn trả:</td>
                <td colspan="3">{{ $warranty->customer_address }}</td>
            </tr>
            <tr>
                <td class="label">Tên thiết bị:</td>
                <td colspan="3"><strong style="font-size: 14pt;">{{ $warranty->product_name }}</strong></td>
            </tr>
            <tr>
                <td class="label">Số Serial / IMEI:</td>
                <td>{{ $warranty->serial_number ?: 'Chưa cung cấp' }}</td>
                <td class="label">Ngày mua:</td>
                <td>{{ $warranty->purchase_date ? $warranty->purchase_date->format('d/m/Y') : 'Không rõ' }}</td>
            </tr>
            <tr>
                <td class="label">Trạng thái hồ sơ:</td>
                <td colspan="3"><strong style="color: #0369a1;">{{ $warranty->status_label }}</strong></td>
            </tr>
        </table>

        <!-- Hiện tượng lỗi -->
        <div class="box-section">
            <div class="box-title">1. Hiện tượng lỗi khách hàng phản ánh:</div>
            <div>{{ $warranty->issue_description }}</div>
        </div>

        <!-- Phương án & thẩm định -->
        <div class="box-section">
            <div class="box-title">2. Kết quả kiểm tra & Hướng xử lý kỹ thuật:</div>
            <div><strong>Phương án:</strong> {{ $warranty->resolution ?: 'Đang tiến hành kiểm tra thẩm định' }}</div>
            @if($warranty->technician_notes)
                <div style="margin-top: 4px;"><strong>Ghi chú:</strong> {{ $warranty->technician_notes }}</div>
            @endif
            <div style="margin-top: 4px;"><strong>Chi phí bảo hành:</strong> {{ $warranty->fee > 0 ? number_format($warranty->fee) . ' VNĐ' : '0 VNĐ (Miễn phí theo chính sách)' }}</div>
        </div>

        <!-- Cam kết -->
        <div style="font-size: 10pt; font-style: italic; color: #444; margin-top: 10px;">
            * Lưu ý: Quý khách vui lòng giữ lại phiếu này để đối chiếu khi nhận lại sản phẩm. Khách hàng có thể tra cứu tiến trình trực tiếp tại website giadungpro.vn/chinh-sach-bao-hanh bằng mã <strong>{{ $warranty->warranty_code }}</strong>.
        </div>

        <!-- Signatures -->
        <div class="signatures">
            <div class="sig-col">
                <div class="sig-title">ĐẠI DIỆN KHÁCH HÀNG</div>
                <div class="sig-sub">(Ký và ghi rõ họ tên)</div>
            </div>
            <div class="sig-col">
                <div class="sig-title">BỘ PHẬN KỸ THUẬT / TIẾP NHẬN</div>
                <div class="sig-sub">(Ký và đóng dấu)</div>
            </div>
        </div>
    </div>

</body>
</html>
