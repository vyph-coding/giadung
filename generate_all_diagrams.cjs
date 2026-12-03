const fs = require('fs');
const path = require('path');
const { spawnSync } = require('child_process');
const {
    createSvgHeader,
    startNode,
    endNode,
    actionBox,
    decisionDiamond,
    arrowLine,
    polyArrow
} = require('./diagram_builder.cjs');

const outDir = path.join(__dirname, 'diagrams_activity');
if (!fs.existsSync(outDir)) {
    fs.mkdirSync(outDir, { recursive: true });
}

// -------------------------------------------------------------
// Diagram 1: Đăng nhập
// -------------------------------------------------------------
function buildDiagram1() {
    const W = 880, H = 780;
    let svg = createSvgHeader(W, H, "2.2.2.1 LƯỢC ĐỒ CHỨC NĂNG ĐĂNG NHẬP HỆ THỐNG", "Hệ thống Bán hàng Gia dụng Thông minh");
    svg += startNode(440, 115);
    svg += arrowLine(440, 130, 440, 160);

    svg += actionBox(310, 160, 260, 48, ["Chọn chức năng Đăng nhập"]);
    svg += arrowLine(440, 208, 440, 245);

    svg += decisionDiamond(440, 280, 105, 35, ["Phương thức", "đăng nhập?"]);

    // Left: Email & Mật khẩu
    svg += polyArrow([[335, 280], [210, 280], [210, 340]], "[Tài khoản Email]", [250, 267]);
    svg += actionBox(85, 340, 250, 50, ["Nhập Email và Mật khẩu"]);
    svg += arrowLine(210, 390, 210, 435);

    svg += decisionDiamond(210, 470, 95, 35, ["Kiểm tra thông tin", "tài khoản?"]);
    svg += polyArrow([[115, 470], [35, 470], [35, 365], [85, 365]], "[Sai Email/Pass]", [75, 455]);
    svg += polyArrow([[210, 505], [210, 560], [315, 560]], "[Hợp lệ]", [245, 545]);

    // Right: Google OAuth
    svg += polyArrow([[545, 280], [670, 280], [670, 340]], "[Google OAuth]", [625, 267]);
    svg += actionBox(545, 340, 250, 50, ["Chọn Đăng nhập bằng Google"]);
    svg += arrowLine(670, 390, 670, 435);
    svg += actionBox(535, 435, 270, 50, ["Xác thực tài khoản qua Google API"]);
    svg += polyArrow([[670, 485], [670, 560], [565, 560]], "[Thành công]", [635, 545]);

    // Merge: Khởi tạo Session
    svg += actionBox(315, 535, 250, 52, ["Khởi tạo Session đăng nhập", "& Phân quyền (User / Admin)"]);
    svg += arrowLine(440, 587, 440, 625);

    svg += actionBox(295, 625, 290, 48, ["Chuyển hướng đến Trang chủ / Dashboard"]);
    svg += arrowLine(440, 673, 440, 705);

    svg += endNode(440, 721);
    svg += "\n</svg>";
    return { name: "activity_01_dang_nhap", title: "2.2.2.1 Lược đồ chức năng đăng nhập", svg, w: 880, h: 780 };
}

// -------------------------------------------------------------
// Diagram 2: Reset password
// -------------------------------------------------------------
function buildDiagram2() {
    const W = 880, H = 1100;
    let svg = createSvgHeader(W, H, "2.2.2.2 LƯỢC ĐỒ CHỨC NĂNG KHÔI PHỤC MẬT KHẨU (RESET PASSWORD)", "Cơ chế xác thực an toàn qua Email & Token bảo mật");
    svg += startNode(440, 115);
    svg += arrowLine(440, 130, 440, 160);

    svg += actionBox(290, 160, 300, 48, ["Chọn Quên mật khẩu trên trang Đăng nhập"]);
    svg += arrowLine(440, 208, 440, 240);

    svg += actionBox(300, 240, 280, 48, ["Nhập địa chỉ Email tài khoản"]);
    svg += arrowLine(440, 288, 440, 320);

    svg += actionBox(280, 320, 320, 48, ["Hệ thống kiểm tra Email trong cơ sở dữ liệu"]);
    svg += arrowLine(440, 368, 440, 405);

    svg += decisionDiamond(440, 440, 100, 35, ["Email tồn tại", "trong hệ thống?"]);
    svg += polyArrow([[340, 440], [80, 440], [80, 264], [300, 264]], "[Chưa đăng ký]", [180, 425]);
    svg += arrowLine(440, 475, 440, 520, "[Tồn tại]", { x: 50, y: 0 });

    svg += actionBox(270, 520, 340, 50, ["Tạo mã Token bảo mật & Gửi link đặt lại mật khẩu"]);
    svg += arrowLine(440, 570, 440, 610);

    svg += actionBox(260, 610, 360, 50, ["Người dùng mở Email và nhấn Liên kết đặt lại"]);
    svg += arrowLine(440, 660, 440, 700);

    svg += actionBox(280, 700, 320, 48, ["Nhập mật khẩu mới & Xác nhận mật khẩu"]);
    svg += arrowLine(440, 748, 440, 785);

    svg += decisionDiamond(440, 820, 110, 35, ["Mật khẩu khớp &", "đủ độ an toàn?"]);
    svg += polyArrow([[550, 820], [800, 820], [800, 724], [600, 724]], "[Không hợp lệ]", [710, 805]);
    svg += arrowLine(440, 855, 440, 900, "[Hợp lệ]", { x: 45, y: 0 });

    svg += actionBox(270, 900, 340, 50, ["Mã hóa mật khẩu mới (bcrypt) & Lưu vào CSDL"]);
    svg += arrowLine(440, 950, 440, 990);

    svg += actionBox(280, 990, 320, 48, ["Thông báo thành công & Chuyển hướng Đăng nhập"]);
    svg += arrowLine(440, 1038, 440, 1065);

    svg += endNode(440, 1081);
    svg += "\n</svg>";
    return { name: "activity_02_reset_password", title: "2.2.2.2 Lược đồ chức năng reset password", svg, w: 880, h: 1100 };
}

// -------------------------------------------------------------
// Diagram 3: Tìm kiếm & Lọc
// -------------------------------------------------------------
function buildDiagram3() {
    const W = 900, H = 1020;
    let svg = createSvgHeader(W, H, "2.2.2.3 LƯỢC ĐỒ CHỨC NĂNG TÌM KIẾM VÀ LỌC SẢN PHẨM", "Live Search AJAX, Lịch sử tìm kiếm & Bộ lọc đa tiêu chí");
    svg += startNode(450, 115);
    svg += arrowLine(450, 130, 450, 160);

    svg += actionBox(290, 160, 320, 48, ["Nhập từ khóa vào ô tìm kiếm sản phẩm"]);
    svg += arrowLine(450, 208, 450, 240);

    svg += actionBox(260, 240, 380, 48, ["Kích hoạt Live Search AJAX gợi ý nhanh sản phẩm"]);
    svg += arrowLine(450, 288, 450, 320);

    svg += actionBox(290, 320, 320, 48, ["Người dùng nhấn Enter hoặc bấm icon Tìm kiếm"]);
    svg += arrowLine(450, 368, 450, 400);

    svg += actionBox(300, 400, 300, 48, ["Lưu từ khóa vào Lịch sử tìm kiếm cá nhân"]);
    svg += arrowLine(450, 448, 450, 480);

    svg += actionBox(300, 480, 300, 48, ["Hệ thống truy vấn Cơ sở dữ liệu sản phẩm"]);
    svg += arrowLine(450, 528, 450, 565);

    svg += decisionDiamond(450, 600, 105, 35, ["Có sản phẩm", "phù hợp từ khóa?"]);
    svg += polyArrow([[345, 600], [130, 600], [130, 975], [430, 975]], "[Không tìm thấy]", [210, 585]);
    svg += arrowLine(450, 635, 450, 680, "[Có kết quả]", { x: 55, y: 0 });

    svg += actionBox(265, 680, 370, 50, ["Hiển thị danh sách sản phẩm & Khung bộ lọc"]);
    svg += arrowLine(450, 730, 450, 765);

    svg += decisionDiamond(450, 800, 120, 35, ["Áp dụng bộ lọc", "(Hãng, Giá, Danh mục)?"]);
    svg += polyArrow([[570, 800], [760, 800], [760, 705], [635, 705]], "[Áp dụng lọc]", [670, 785]);
    svg += arrowLine(450, 835, 450, 885, "[Không lọc thêm]", { x: 65, y: 0 });

    svg += actionBox(240, 885, 420, 50, ["Chọn sản phẩm để Xem chi tiết / So sánh / Thêm giỏ"]);
    svg += arrowLine(450, 935, 450, 960);

    svg += endNode(450, 976);
    svg += "\n</svg>";
    return { name: "activity_03_tim_kiem", title: "2.2.2.3 Lược đồ tìm kiếm và lọc sản phẩm", svg, w: 900, h: 1020 };
}

// -------------------------------------------------------------
// Diagram 4: Đặt hàng và Thanh toán
// -------------------------------------------------------------
function buildDiagram4() {
    const W = 920, H = 1060;
    let svg = createSvgHeader(W, H, "2.2.2.4 LƯỢC ĐỒ HOẠT ĐỘNG ĐẶT HÀNG VÀ THANH TOÁN TRỰC TUYẾN", "Hỗ trợ 2 phương thức: COD và Thanh toán PayOS VietQR");
    svg += startNode(460, 115);
    svg += arrowLine(460, 130, 460, 160);

    svg += actionBox(290, 160, 340, 48, ["Khách hàng vào Giỏ hàng & Bấm Đặt hàng"]);
    svg += arrowLine(460, 208, 460, 240);

    svg += actionBox(270, 240, 380, 48, ["Nhập/Chọn thông tin giao nhận (Địa chỉ, Tỉnh/TP, SĐT)"]);
    svg += arrowLine(460, 288, 460, 325);

    svg += decisionDiamond(460, 360, 110, 35, ["Áp dụng mã", "Voucher giảm giá?"]);
    svg += polyArrow([[350, 360], [130, 360], [130, 420]], "[Có mã]", [230, 345]);
    svg += actionBox(30, 420, 200, 50, ["Kiểm tra điều kiện Voucher", "& Trừ tiền giảm giá"]);
    svg += polyArrow([[130, 470], [130, 520], [310, 520]], "[Hợp lệ]", [190, 505]);
    svg += arrowLine(460, 395, 460, 495, "[Không dùng]", { x: 55, y: 0 });

    svg += actionBox(310, 495, 300, 50, ["Chọn phương thức thanh toán"]);
    svg += arrowLine(460, 545, 460, 580);

    svg += decisionDiamond(460, 615, 100, 35, ["Phương thức", "thanh toán?"]);

    // Left: COD
    svg += polyArrow([[360, 615], [210, 615], [210, 670]], "[Giao hàng COD]", [260, 600]);
    svg += actionBox(80, 670, 260, 50, ["Tạo đơn: Chờ xử lý / Chưa thanh toán"]);
    svg += arrowLine(210, 720, 210, 765);
    svg += actionBox(80, 765, 260, 50, ["Gửi Email xác nhận đơn hàng"]);
    svg += arrowLine(210, 815, 210, 860);
    svg += actionBox(80, 860, 260, 50, ["Hiển thị thông báo Đặt hàng thành công"]);
    svg += polyArrow([[210, 910], [210, 1000], [440, 1000]]);

    // Right: PayOS
    svg += polyArrow([[560, 615], [710, 615], [710, 670]], "[Thanh toán PayOS]", [660, 600]);
    svg += actionBox(570, 670, 280, 50, ["Tạo giao dịch & Mã VietQR qua PayOS API"]);
    svg += arrowLine(710, 720, 710, 765);
    svg += actionBox(560, 765, 300, 50, ["Khách quét mã QR chuyển khoản ngân hàng"]);
    svg += arrowLine(710, 815, 710, 860);
    svg += actionBox(560, 860, 300, 50, ["PayOS gửi Webhook xác nhận tự động về web"]);
    svg += arrowLine(710, 910, 710, 955);
    svg += actionBox(570, 955, 280, 50, ["Cập nhật: Đã thanh toán & Gửi hóa đơn"]);
    svg += polyArrow([[710, 1005], [710, 1000], [480, 1000]]);

    svg += endNode(460, 1000);
    svg += "\n</svg>";
    return { name: "activity_04_dat_hang_thanh_toan", title: "2.2.2.4 Lược đồ hoạt động Đặt hàng và Thanh toán trực tuyến", svg, w: 920, h: 1060 };
}

// -------------------------------------------------------------
// Diagram 5: Quản lý & Xử lý đơn hàng (Admin)
// -------------------------------------------------------------
function buildDiagram5() {
    const W = 880, H = 960;
    let svg = createSvgHeader(W, H, "2.2.2.5 LƯỢC ĐỒ HOẠT ĐỘNG QUẢN LÝ VÀ XỬ LÝ ĐƠN HÀNG (ADMIN)", "Quy trình duyệt đơn, in phiếu xuất kho & chuyển khâu điều phối");
    svg += startNode(440, 115);
    svg += arrowLine(440, 130, 440, 160);

    svg += actionBox(280, 160, 320, 48, ["Admin đăng nhập vào Dashboard Quản trị"]);
    svg += arrowLine(440, 208, 440, 240);

    svg += actionBox(270, 240, 340, 48, ["Truy cập module Quản lý đơn hàng (/admin/orders)"]);
    svg += arrowLine(440, 288, 440, 320);

    svg += actionBox(250, 320, 380, 48, ["Xem danh sách & Lọc đơn (Chờ xác nhận, Đang xử lý...)"]);
    svg += arrowLine(440, 368, 440, 400);

    svg += actionBox(260, 400, 360, 48, ["Chọn đơn hàng cần xử lý để xem chi tiết"]);
    svg += arrowLine(440, 448, 440, 485);

    svg += decisionDiamond(440, 520, 105, 35, ["Quyết định", "xử lý đơn?"]);

    // Left: Hủy đơn
    svg += polyArrow([[335, 520], [180, 520], [180, 580]], "[Hủy đơn hàng]", [230, 505]);
    svg += actionBox(60, 580, 240, 50, ["Nhập lý do hủy & Đổi trạng thái: Đã hủy"]);
    svg += arrowLine(180, 630, 180, 680);
    svg += actionBox(60, 680, 240, 50, ["Hoàn trả số lượng tồn kho sản phẩm"]);
    svg += polyArrow([[180, 730], [180, 905], [420, 905]]);

    // Right/Down: Xác nhận
    svg += arrowLine(440, 555, 440, 610, "[Duyệt đơn]", { x: 50, y: 0 });
    svg += actionBox(280, 610, 320, 50, ["Bấm Xác nhận đơn & Chuyển sang Đang xử lý"]);
    svg += arrowLine(440, 660, 440, 705);

    svg += actionBox(260, 705, 360, 50, ["Xuất và In Phiếu xuất kho / Hóa đơn bán hàng"]);
    svg += arrowLine(440, 755, 440, 800);

    svg += actionBox(270, 800, 340, 50, ["Chuyển giao đơn hàng sang khâu Điều phối Shipper"]);
    svg += arrowLine(440, 850, 440, 890);

    svg += endNode(440, 906);
    svg += "\n</svg>";
    return { name: "activity_05_quan_ly_don_hang", title: "2.2.2.5 Lược đồ hoạt động Quản lý và Xử lý đơn hàng", svg, w: 880, h: 960 };
}

// -------------------------------------------------------------
// Diagram 6: Điều phối Shipper và Giao hàng
// -------------------------------------------------------------
function buildDiagram6() {
    const W = 900, H = 1060;
    let svg = createSvgHeader(W, H, "2.2.2.6 LƯỢC ĐỒ HOẠT ĐỘNG ĐIỀU PHỐI SHIPPER VÀ GIAO HÀNG", "Phân công vận chuyển, quét mã QR giao hàng & xác nhận hoàn tất");
    svg += startNode(450, 115);
    svg += arrowLine(450, 130, 450, 160);

    svg += actionBox(270, 160, 360, 48, ["Đơn hàng ở trạng thái Đang xử lý / Sẵn sàng"]);
    svg += arrowLine(450, 208, 450, 240);

    svg += actionBox(260, 240, 380, 48, ["Admin chọn đơn hàng và Gán Shipper phụ trách"]);
    svg += arrowLine(450, 288, 450, 320);

    svg += actionBox(250, 320, 400, 50, ["Hệ thống tạo mã QR giao hàng & Đổi trạng thái: Đang giao"]);
    svg += arrowLine(450, 370, 450, 410);

    svg += actionBox(260, 410, 380, 48, ["Shipper nhận gói hàng tại kho & Vận chuyển đến khách"]);
    svg += arrowLine(450, 458, 450, 495);

    svg += decisionDiamond(450, 530, 105, 35, ["Khách nhận", "hàng thành công?"]);

    // Left: Giao thất bại
    svg += polyArrow([[345, 530], [160, 530], [160, 600]], "[Giao thất bại]", [230, 515]);
    svg += actionBox(50, 600, 220, 50, ["Shipper ghi nhận lý do giao thất bại"]);
    svg += arrowLine(160, 650, 160, 700);
    svg += actionBox(50, 700, 220, 50, ["Mang hàng về kho & Đổi trạng thái đơn"]);
    svg += polyArrow([[160, 750], [160, 1005], [430, 1005]]);

    // Right: Thành công
    svg += arrowLine(450, 565, 450, 620, "[Nhận hàng]", { x: 50, y: 0 });
    svg += decisionDiamond(450, 655, 110, 35, ["Đơn hàng", "thu tiền COD?"]);

    svg += polyArrow([[560, 655], [740, 655], [740, 735]], "[Có thu COD]", [670, 640]);
    svg += actionBox(620, 735, 240, 50, ["Shipper thu tiền mặt COD từ khách"]);
    svg += polyArrow([[740, 785], [740, 830], [580, 830]], "");

    svg += arrowLine(450, 690, 450, 805, "[Đã trả PayOS]", { x: 55, y: 0 });

    svg += actionBox(240, 805, 420, 50, ["Shipper / Khách quét mã QR giao hàng để xác nhận"]);
    svg += arrowLine(450, 855, 450, 895);

    svg += actionBox(260, 895, 380, 48, ["Hệ thống cập nhật trạng thái: Đã giao thành công"]);
    svg += arrowLine(450, 943, 450, 980);

    svg += endNode(450, 1005);
    svg += "\n</svg>";
    return { name: "activity_06_dieu_phoi_shipper", title: "2.2.2.6 Lược đồ hoạt động Điều phối Shipper và Giao hàng", svg, w: 900, h: 1060 };
}

// -------------------------------------------------------------
// Diagram 7: Đối soát & Nộp tiền COD
// -------------------------------------------------------------
function buildDiagram7() {
    const W = 880, H = 1020;
    let svg = createSvgHeader(W, H, "2.2.2.7 LƯỢC ĐỒ HOẠT ĐỘNG ĐỐI SOÁT VÀ NỘP TIỀN COD", "Quản lý bảng kê thu hộ COD (cod-remittances) & Duyệt tiền kế toán");
    svg += startNode(440, 115);
    svg += arrowLine(440, 130, 440, 160);

    svg += actionBox(250, 160, 380, 48, ["Shipper hoàn thành các đơn giao thu COD trong ngày"]);
    svg += arrowLine(440, 208, 440, 240);

    svg += actionBox(240, 240, 400, 48, ["Truy cập chức năng Lập bảng kê nộp COD (cod-remittances)"]);
    svg += arrowLine(440, 288, 440, 320);

    svg += actionBox(230, 320, 420, 50, ["Hệ thống tự động tổng hợp danh sách đơn COD đã giao"]);
    svg += arrowLine(440, 370, 440, 410);

    svg += actionBox(260, 410, 360, 48, ["Shipper kiểm tra tổng tiền và Bấm Nộp bảng kê"]);
    svg += arrowLine(440, 458, 440, 495);

    svg += actionBox(270, 495, 340, 48, ["Bàn giao tiền mặt thực tế cho Kế toán / Quản lý"]);
    svg += arrowLine(440, 543, 440, 580);

    svg += actionBox(250, 580, 380, 48, ["Kế toán mở màn hình Đối soát tài chính & Đếm tiền mặt"]);
    svg += arrowLine(440, 628, 440, 665);

    svg += decisionDiamond(440, 700, 110, 35, ["Tiền mặt khớp", "với bảng kê?"]);
    svg += polyArrow([[330, 700], [100, 700], [100, 519], [270, 519]], "[Lệch / Thiếu]", [180, 685]);
    svg += arrowLine(440, 735, 440, 785, "[Khớp chính xác]", { x: 60, y: 0 });

    svg += actionBox(270, 785, 340, 50, ["Kế toán bấm Phê duyệt bảng kê nộp COD"]);
    svg += arrowLine(440, 835, 440, 880);

    svg += actionBox(240, 880, 400, 50, ["Hệ thống cập nhật các đơn hàng COD là Đã nộp tiền"]);
    svg += arrowLine(440, 930, 440, 965);

    svg += endNode(440, 981);
    svg += "\n</svg>";
    return { name: "activity_07_doi_soat_cod", title: "2.2.2.7 Lược đồ hoạt động Đối soát và Nộp tiền COD", svg, w: 880, h: 1020 };
}

// -------------------------------------------------------------
// Diagram 8: Tiếp nhận & Xử lý bảo hành
// -------------------------------------------------------------
function buildDiagram8() {
    const W = 900, H = 1060;
    let svg = createSvgHeader(W, H, "2.2.2.8 LƯỢC ĐỒ HOẠT ĐỘNG TIẾP NHẬN VÀ XỬ LÝ BẢO HÀNH THIẾT BỊ", "Tiếp nhận thiết bị lỗi, in biên nhận, sửa chữa kỹ thuật & bàn giao");
    svg += startNode(450, 115);
    svg += arrowLine(450, 130, 450, 160);

    svg += actionBox(260, 160, 380, 48, ["Khách mang thiết bị lỗi đến hoặc gửi yêu cầu online"]);
    svg += arrowLine(450, 208, 450, 240);

    svg += actionBox(260, 240, 380, 48, ["Nhân viên tra cứu mã Serial / Đơn hàng trên hệ thống"]);
    svg += arrowLine(450, 288, 450, 325);

    svg += decisionDiamond(450, 360, 115, 35, ["Đủ điều kiện", "bảo hành miễn phí?"]);
    svg += polyArrow([[335, 360], [130, 360], [130, 440]], "[Hết hạn / Lỗi khách]", [210, 345]);
    svg += actionBox(20, 440, 220, 50, ["Báo giá phí sửa chữa dịch vụ"]);
    svg += polyArrow([[130, 490], [130, 1010], [430, 1010]], "[Khách không sửa]", [200, 540]);
    svg += polyArrow([[240, 465], [290, 465]], "[Đồng ý sửa]");

    svg += arrowLine(450, 395, 450, 440, "[Đủ điều kiện]", { x: 55, y: 0 });

    svg += actionBox(260, 440, 380, 50, ["Nhập chi tiết tình trạng lỗi & Lập phiếu tiếp nhận"]);
    svg += arrowLine(450, 490, 450, 530);

    svg += actionBox(250, 530, 400, 50, ["Hệ thống in Phiếu tiếp nhận bảo hành giao cho khách"]);
    svg += arrowLine(450, 580, 450, 620);

    svg += actionBox(260, 620, 380, 48, ["Chuyển thiết bị đến Kỹ thuật viên sửa chữa"]);
    svg += arrowLine(450, 668, 450, 705);

    svg += actionBox(240, 705, 420, 50, ["Kỹ thuật hoàn tất sửa máy & Đổi trạng thái: Đã sửa xong"]);
    svg += arrowLine(450, 755, 450, 795);

    svg += actionBox(250, 795, 400, 50, ["Hệ thống gửi thông báo / SMS mời khách đến nhận máy"]);
    svg += arrowLine(450, 845, 450, 885);

    svg += actionBox(260, 885, 380, 48, ["Khách kiểm tra máy, ký biên bản bàn giao & Nhận lại"]);
    svg += arrowLine(450, 933, 450, 970);

    svg += actionBox(280, 970, 340, 48, ["Cập nhật trạng thái phiếu: Hoàn tất bảo hành"]);
    svg += arrowLine(450, 1018, 450, 1045);

    svg += endNode(450, 1061);
    svg += "\n</svg>";
    return { name: "activity_08_tiep_nhan_bao_hanh", title: "2.2.2.8 Lược đồ hoạt động Tiếp nhận và Xử lý bảo hành thiết bị", svg, w: 900, h: 1060 };
}

// -------------------------------------------------------------
// Diagram 9: Phân ca & Lịch trực
// -------------------------------------------------------------
function buildDiagram9() {
    const W = 880, H = 960;
    let svg = createSvgHeader(W, H, "2.2.2.9 LƯỢC ĐỒ HOẠT ĐỘNG PHÂN CA VÀ THEO DÕI LỊCH TRỰC", "Module sales-schedules phân ca bán hàng theo tuần & cảnh báo trùng ca");
    svg += startNode(440, 115);
    svg += arrowLine(440, 130, 440, 160);

    svg += actionBox(280, 160, 320, 48, ["Quản lý đăng nhập vào Trang quản trị"]);
    svg += arrowLine(440, 208, 440, 240);

    svg += actionBox(260, 240, 360, 48, ["Truy cập module Lịch trực bán hàng (sales-schedules)"]);
    svg += arrowLine(440, 288, 440, 320);

    svg += actionBox(270, 320, 340, 48, ["Chọn tuần làm việc cần xếp lịch (Thứ 2 - CN)"]);
    svg += arrowLine(440, 368, 440, 400);

    svg += actionBox(260, 400, 360, 48, ["Thiết lập các ca trực: Ca Sáng, Ca Chiều, Ca Tối"]);
    svg += arrowLine(440, 448, 440, 480);

    svg += actionBox(270, 480, 340, 48, ["Phân công nhân viên vào từng ca làm việc"]);
    svg += arrowLine(440, 528, 440, 565);

    svg += decisionDiamond(440, 600, 115, 35, ["Nhân viên bị trùng ca", "hoặc vượt giờ trực?"]);
    svg += polyArrow([[325, 600], [100, 600], [100, 504], [270, 504]], "[Trùng lặp ca]", [190, 585]);
    svg += arrowLine(440, 635, 440, 685, "[Lịch hợp lệ]", { x: 50, y: 0 });

    svg += actionBox(270, 685, 340, 50, ["Quản lý bấm Lưu & Xuất bản lịch trực tuần"]);
    svg += arrowLine(440, 735, 440, 780);

    svg += actionBox(250, 780, 380, 50, ["Hệ thống gửi thông báo ca trực đến tài khoản nhân viên"]);
    svg += arrowLine(440, 830, 440, 870);

    svg += actionBox(260, 870, 360, 48, ["Nhân viên đăng nhập xem lịch làm việc cá nhân"]);
    svg += arrowLine(440, 918, 440, 945);

    svg += endNode(440, 961);
    svg += "\n</svg>";
    return { name: "activity_09_phan_ca_lich_truc", title: "2.2.2.9 Lược đồ hoạt động Phân ca và Theo dõi lịch trực bán hàng", svg, w: 880, h: 960 };
}

// -------------------------------------------------------------
// Diagram 10: Áp dụng mã giảm giá (Voucher)
// -------------------------------------------------------------
function buildDiagram10() {
    const W = 880, H = 960;
    let svg = createSvgHeader(W, H, "2.2.2.10 LƯỢC ĐỒ HOẠT ĐỘNG QUẢN LÝ VÀ ÁP DỤNG MÃ GIẢM GIÁ (VOUCHER)", "Admin tạo & phát hành voucher; Khách kiểm tra điều kiện & trừ tiền");
    svg += startNode(440, 115);
    svg += arrowLine(440, 130, 440, 160);

    svg += actionBox(250, 160, 380, 50, ["Admin tạo Voucher: Mã, Giảm %, Đơn tối thiểu, Hạn"]);
    svg += arrowLine(440, 210, 440, 245);

    svg += actionBox(260, 245, 360, 48, ["Lưu Voucher & Phát hành công khai / Tặng khách"]);
    svg += arrowLine(440, 293, 440, 325);

    svg += actionBox(270, 325, 340, 48, ["Khách mua sắm sản phẩm và đến bước Đặt hàng"]);
    svg += arrowLine(440, 373, 440, 405);

    svg += actionBox(270, 405, 340, 48, ["Khách nhập mã Voucher & Bấm Áp dụng"]);
    svg += arrowLine(440, 453, 440, 490);

    svg += actionBox(250, 490, 380, 48, ["Hệ thống kiểm tra: Hạn dùng, Đơn tối thiểu, Lượt dùng"]);
    svg += arrowLine(440, 538, 440, 575);

    svg += decisionDiamond(440, 610, 110, 35, ["Mã Voucher", "đạt điều kiện?"]);
    svg += polyArrow([[330, 610], [100, 610], [100, 790], [280, 790]], "[Không hợp lệ]", [180, 595]);
    svg += arrowLine(440, 645, 440, 695, "[Hợp lệ]", { x: 45, y: 0 });

    svg += actionBox(260, 695, 360, 50, ["Hệ thống trừ trực tiếp số tiền giảm vào tổng đơn"]);
    svg += arrowLine(440, 745, 440, 785);

    svg += actionBox(280, 785, 320, 50, ["Khách xác nhận thanh toán đơn hàng"]);
    svg += arrowLine(440, 835, 440, 875);

    svg += actionBox(280, 875, 320, 48, ["Hệ thống trừ 1 lượt sử dụng của Voucher"]);
    svg += arrowLine(440, 923, 440, 950);

    svg += endNode(440, 966);
    svg += "\n</svg>";
    return { name: "activity_10_voucher", title: "2.2.2.10 Lược đồ hoạt động Áp dụng mã giảm giá (Voucher)", svg, w: 880, h: 960 };
}

// -------------------------------------------------------------
// Diagram 11: Minigame & Tích điểm
// -------------------------------------------------------------
function buildDiagram11() {
    const W = 900, H = 960;
    let svg = createSvgHeader(W, H, "2.2.2.11 LƯỢC ĐỒ HOẠT ĐỘNG TÍCH ĐIỂM VÀ ĐIỂM DANH NHẬN QUÀ", "Hệ thống Gamification: Điểm danh ngày, Vòng quay & Đổi voucher quà");
    svg += startNode(450, 115);
    svg += arrowLine(450, 130, 450, 160);

    svg += actionBox(260, 160, 380, 48, ["Khách đăng nhập & Vào khu vực Minigame (/games)"]);
    svg += arrowLine(450, 208, 450, 245);

    svg += decisionDiamond(450, 280, 105, 35, ["Chọn tính năng", "tham gia?"]);

    // Left: Điểm danh
    svg += polyArrow([[345, 280], [200, 280], [200, 345]], "[Điểm danh ngày]", [250, 265]);
    svg += actionBox(70, 345, 260, 50, ["Kiểm tra chuyên cần & Cộng xu vào ví"]);
    svg += polyArrow([[200, 395], [200, 455], [320, 455]]);

    // Right: Vòng quay
    svg += polyArrow([[555, 280], [700, 280], [700, 345]], "[Vòng quay may mắn]", [650, 265]);
    svg += actionBox(570, 345, 260, 50, ["Quay thưởng & Cộng điểm / voucher"]);
    svg += polyArrow([[700, 395], [700, 455], [580, 455]]);

    svg += actionBox(260, 455, 380, 50, ["Cập nhật tổng số điểm thưởng tích lũy trong hồ sơ"]);
    svg += arrowLine(450, 505, 450, 550);

    svg += decisionDiamond(450, 585, 115, 35, ["Khách hàng có", "Đổi quà (Redeem)?"]);
    svg += polyArrow([[335, 585], [100, 585], [100, 660]], "[Đổi quà]", [190, 570]);
    svg += actionBox(10, 660, 200, 50, ["Chọn Voucher muốn đổi &", "Hệ thống trừ điểm tích lũy"]);
    svg += polyArrow([[110, 710], [110, 790], [310, 790]], "[Thành công]", [180, 775]);

    svg += arrowLine(450, 620, 450, 765, "[Tích lũy tiếp]", { x: 55, y: 0 });

    svg += actionBox(280, 765, 340, 50, ["Lưu số dư điểm mới vào tài khoản"]);
    svg += arrowLine(450, 815, 450, 860);

    svg += actionBox(290, 860, 320, 48, ["Hiển thị thông báo hoàn tất phiên"]);
    svg += arrowLine(450, 908, 450, 935);

    svg += endNode(450, 951);
    svg += "\n</svg>";
    return { name: "activity_11_tich_diem_minigame", title: "2.2.2.11 Lược đồ hoạt động Tích điểm và Điểm danh nhận quà", svg, w: 900, h: 960 };
}

// -------------------------------------------------------------
// Diagram 12: Báo cáo thuế & Thống kê
// -------------------------------------------------------------
function buildDiagram12() {
    const W = 900, H = 1020;
    let svg = createSvgHeader(W, H, "2.2.2.12 LƯỢC ĐỒ HOẠT ĐỘNG BÁO CÁO THỐNG KÊ VÀ QUYẾT TOÁN THUẾ", "Thống kê doanh thu, tính thuế VAT 8%/10%, đối soát PayOS & xuất file Excel");
    svg += startNode(450, 115);
    svg += arrowLine(450, 130, 450, 160);

    svg += actionBox(260, 160, 380, 48, ["Kế toán / Admin đăng nhập vào module Kế toán"]);
    svg += arrowLine(450, 208, 450, 240);

    svg += actionBox(250, 240, 400, 48, ["Chọn khoảng thời gian (Tháng/Quý/Năm) & Loại báo cáo"]);
    svg += arrowLine(450, 288, 450, 320);

    svg += actionBox(240, 320, 420, 50, ["Hệ thống truy xuất toàn bộ đơn hàng thành công trong kỳ"]);
    svg += arrowLine(450, 370, 450, 410);

    svg += actionBox(230, 410, 440, 50, ["Tính toán tự động: Doanh thu gộp, Giảm giá & Doanh thu thuần"]);
    svg += arrowLine(450, 460, 450, 500);

    svg += actionBox(230, 500, 440, 50, ["Phân loại và tính tiền thuế GTGT (VAT 8% và 10%) theo ngành"]);
    svg += arrowLine(450, 550, 450, 590);

    svg += actionBox(240, 590, 420, 50, ["Đối soát tự động giữa dữ liệu PayOS và tiền mặt COD"]);
    svg += arrowLine(450, 640, 450, 680);

    svg += actionBox(250, 680, 400, 48, ["Hiển thị biểu đồ thống kê trực quan và Bảng số liệu"]);
    svg += arrowLine(450, 728, 450, 765);

    svg += decisionDiamond(450, 800, 115, 35, ["Kế toán yêu cầu", "xuất file báo cáo?"]);
    svg += polyArrow([[565, 800], [770, 800], [770, 860]], "[Xuất Excel]", [680, 785]);
    svg += actionBox(650, 860, 240, 50, ["Kết xuất file Excel chuẩn kế toán", "(Báo cáo thuế / Đối soát)"]);
    svg += polyArrow([[770, 910], [770, 965], [480, 965]]);

    svg += arrowLine(450, 835, 450, 965, "[Xem trên web]", { x: 55, y: 0 });

    svg += endNode(450, 965);
    svg += "\n</svg>";
    return { name: "activity_12_bao_cao_thue", title: "2.2.2.12 Lược đồ hoạt động Báo cáo thống kê và Quyết toán thuế", svg, w: 900, h: 1020 };
}

// -------------------------------------------------------------
// Main execution
// -------------------------------------------------------------
const allDiagrams = [
    buildDiagram1(),
    buildDiagram2(),
    buildDiagram3(),
    buildDiagram4(),
    buildDiagram5(),
    buildDiagram6(),
    buildDiagram7(),
    buildDiagram8(),
    buildDiagram9(),
    buildDiagram10(),
    buildDiagram11(),
    buildDiagram12()
];

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

console.log(`Starting generation of ${allDiagrams.length} diagrams...`);

allDiagrams.forEach((diag, index) => {
    const svgPath = path.join(outDir, `${diag.name}.svg`);
    const htmlPath = path.join(outDir, `${diag.name}.html`);
    const pngPath = path.join(outDir, `${diag.name}.png`);

    fs.writeFileSync(svgPath, diag.svg, 'utf8');

    const html = `<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  * { box-sizing: border-box; }
  html, body { margin: 0; padding: 0; background: #ffffff; overflow: hidden; width: ${diag.w}px; height: ${diag.h}px; }
  svg { display: block; margin: 0 auto; }
</style>
</head>
<body>
  ${diag.svg}
</body>
</html>`;
    fs.writeFileSync(htmlPath, html, 'utf8');

    const res = spawnSync(chromePath, [
        '--headless=new',
        '--user-data-dir=D:\\laragon\\www\\giadung_new\\tmp_chrome',
        `--screenshot=${pngPath}`,
        `--window-size=${diag.w},${diag.h}`,
        `file:///${htmlPath.replace(/\\/g, '/')}`
    ], { encoding: 'utf8' });

    console.log(`[${index + 1}/${allDiagrams.length}] Generated ${diag.name}.png: ${fs.existsSync(pngPath)}`);
});

// Create gallery HTML
let galleryHtml = `<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Trọn Bộ 12 Lược Đồ Hoạt Động (Activity Diagrams) - Project Gia Dụng</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
  body { background: #f0f2f5; padding: 30px; color: #000; }
  .header { text-align: center; margin-bottom: 30px; background: #fff; padding: 24px; border: 2px solid #000; border-radius: 8px; }
  .header h1 { font-size: 26px; margin-bottom: 8px; }
  .header p { font-size: 15px; color: #444; }
  .grid { display: flex; flex-direction: column; gap: 40px; max-width: 1000px; margin: 0 auto; }
  .card { background: #fff; border: 2px solid #000; border-radius: 8px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
  .card h2 { font-size: 18px; margin-bottom: 15px; border-bottom: 2px solid #000; padding-bottom: 8px; }
  .card-img-wrap { text-align: center; overflow: auto; background: #fff; padding: 10px; border: 1px dashed #666; }
  .card img { max-width: 100%; height: auto; border: 1px solid #ddd; }
  .card-footer { margin-top: 12px; font-size: 14px; color: #333; display: flex; justify-content: space-between; align-items: center; }
  .btn-download { background: #000; color: #fff; text-decoration: none; padding: 8px 16px; border-radius: 4px; font-weight: bold; font-size: 13px; }
</style>
</head>
<body>
  <div class="header">
    <h1>BỘ 12 LƯỢC ĐỒ HOẠT ĐỘNG (UML ACTIVITY DIAGRAM) CHUẨN</h1>
    <p>Phong cách chuẩn học thuật: <b>Chữ đen - Viền khung đen - Nền trắng - Cỡ chữ to rõ</b> bám sát 100% mã nguồn dự án Gia Dụng</p>
  </div>
  <div class="grid">
`;

allDiagrams.forEach((diag, idx) => {
    galleryHtml += `
    <div class="card">
      <h2>${diag.title}</h2>
      <div class="card-img-wrap">
        <img src="${diag.name}.png" alt="${diag.title}">
      </div>
      <div class="card-footer">
        <span>File: <b>${diag.name}.png</b></span>
        <a href="${diag.name}.png" download="${diag.name}.png" class="btn-download">Tải ảnh PNG gốc</a>
      </div>
    </div>
`;
});

galleryHtml += `
  </div>
</body>
</html>`;

const galleryPath = path.join(outDir, 'index.html');
fs.writeFileSync(galleryPath, galleryHtml, 'utf8');

// Copy gallery to public/diagrams_activity so user can view directly via browser!
const publicDiagramDir = path.join(__dirname, 'public', 'diagrams_activity');
if (!fs.existsSync(publicDiagramDir)) {
    fs.mkdirSync(publicDiagramDir, { recursive: true });
}
fs.writeFileSync(path.join(publicDiagramDir, 'index.html'), galleryHtml, 'utf8');

// Copy all pngs to public
allDiagrams.forEach(diag => {
    fs.copyFileSync(path.join(outDir, `${diag.name}.png`), path.join(publicDiagramDir, `${diag.name}.png`));
});

console.log('Finished updating diagrams and gallery!');
