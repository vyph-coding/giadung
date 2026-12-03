<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSpecificationSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::with(['category', 'brandRelation'])->get();

        foreach ($products as $product) {
            $catId = $product->category_id;
            $name = mb_strtolower($product->name, 'UTF-8');
            $specs = [];

            if ($catId == 1 || str_contains($name, 'chiên') || str_contains($name, 'lẩu') || str_contains($name, 'chảo') || str_contains($name, 'nồi')) {
                if (str_contains($name, 'chiên')) {
                    $specs = [
                        'Công suất' => str_contains($name, '6.5l') ? '1800W' : '1500W - 1700W',
                        'Dung tích' => str_contains($name, '6.5l') ? '6.5 Lít' : (str_contains($name, 'hd9200') ? '4.1 Lít' : '5.5 Lít'),
                        'Nhiệt độ điều chỉnh' => '40°C - 200°C',
                        'Chất liệu lòng nồi' => 'Hợp kim nhôm phủ chống dính Ceramic 2 lớp cao cấp',
                        'Bảng điều khiển' => str_contains($name, 'xiaomi') ? 'Màn hình OLED núm xoay thông minh' : 'Cảm ứng điện tử / Núm xoay',
                        'Tiện ích nổi bật' => str_contains($name, 'xiaomi') ? 'Kết nối Wifi Mi Home, 12 chế độ nấu, hẹn giờ 24h' : 'Công nghệ Rapid Air giảm 90% dầu mỡ, tự ngắt an toàn',
                        'Trọng lượng' => '4.8 kg - 5.4 kg',
                        'Điện áp' => '220V / 50Hz',
                    ];
                } elseif (str_contains($name, 'lẩu')) {
                    $specs = [
                        'Công suất' => '1600W',
                        'Dung tích' => '4.0 Lít - 5.0 Lít',
                        'Chất liệu lòng nồi' => 'Hợp kim phủ men chống dính Whitford (USA) an toàn',
                        'Bảng điều khiển' => 'Núm xoay điều chỉnh nhiệt độ vô cấp mượt mà',
                        'Tiện ích nổi bật' => 'Đa năng nấu lẩu - chiên - xào - rán, quai cầm cách nhiệt Bakelite',
                        'Nắp đậy' => 'Kính cường lực trong suốt chịu nhiệt có lỗ thoát hơi',
                        'Trọng lượng' => '2.6 kg',
                        'Điện áp' => '220V / 50Hz',
                    ];
                } elseif (str_contains($name, 'chảo')) {
                    $specs = [
                        'Đường kính' => str_contains($name, '24cm') ? '24 cm' : (str_contains($name, '28cm') ? '28 cm' : '26 cm'),
                        'Độ dày thành chảo' => '2.8 mm',
                        'Chất liệu' => 'Hợp kim nhôm đúc nguyên khối siêu bền',
                        'Lớp chống dính' => 'Khoáng đá tự nhiên Mineralia / Titanium siêu bền',
                        'Bếp sử dụng' => 'Bếp từ, bếp gas, bếp hồng ngoại, bếp halogen',
                        'Tay cầm' => 'Cách nhiệt chống bỏng, có lỗ treo tiện lợi',
                        'Trọng lượng' => '0.9 kg - 1.2 kg',
                    ];
                } else {
                    $specs = [
                        'Công suất' => '1500W',
                        'Dung tích' => '5.0 Lít',
                        'Chất liệu' => 'Inox 304 cao cấp 3 lớp đáy đúc',
                        'Tiện ích nổi bật' => 'Dùng được trên mọi loại bếp, truyền nhiệt đều tiết kiệm năng lượng',
                        'Điện áp' => '220V / 50Hz',
                    ];
                }
            } elseif ($catId == 2 || str_contains($name, 'xay')) {
                $specs = [
                    'Công suất' => str_contains($name, 'braun') ? '1200W' : '700W - 900W',
                    'Dung tích cối chính' => str_contains($name, 'braun') ? '1.5 Lít (Cầm tay)' : '1.5 Lít - 2.0 Lít',
                    'Chất liệu cối' => 'Thủy tinh chịu lực cao cấp / Nhựa kháng vỡ kháng khuẩn',
                    'Chất liệu lưỡi dao' => 'Thép không gỉ 4-6 cánh công nghệ ProBlend sắc bén',
                    'Tốc độ xay' => '5 tốc độ + Chế độ nhồi nhuyễn đá tuyết Pulse',
                    'Tiện ích nổi bật' => 'Chân đế cao su chống rung trượt, khóa an toàn tự ngắt',
                    'Điện áp' => '220V / 50Hz',
                ];
            } elseif ($catId == 3 || str_contains($name, 'cơm')) {
                $specs = [
                    'Công suất' => str_contains($name, 'cao tần') ? '1300W' : '860W',
                    'Dung tích' => '1.8 Lít (phù hợp 4 - 6 người ăn)',
                    'Công nghệ nấu' => str_contains($name, 'cao tần') ? 'Nấu cao tần cảm ứng từ IH 3D gia nhiệt đa chiều' : 'Nấu 3D nhiệt điện tử',
                    'Chất liệu lòng nồi' => 'Hợp kim nhôm 7 lớp dày 3mm phủ chống dính kim cương Binchotan',
                    'Bảng điều khiển' => 'Màn hình LED cảm ứng hiển thị tiếng Việt / Song ngữ',
                    'Tiện ích nổi bật' => 'Hẹn giờ nấu 24 giờ, 14 chế độ nấu tự động, giữ ấm đến 48 tiếng',
                    'Điện áp' => '220V / 50Hz',
                ];
            } elseif ($catId == 4 || str_contains($name, 'ấm') || str_contains($name, 'siêu tốc')) {
                $specs = [
                    'Công suất' => '1800W - 2200W đun sôi chỉ 3 - 5 phút',
                    'Dung tích' => '1.7 Lít - 1.8 Lít',
                    'Chất liệu ruột ấm' => str_contains($name, 'thủy tinh') ? 'Thủy tinh Borosilicate chịu nhiệt cao cấp' : 'Inox 304 nguyên khối 2 lớp chống bỏng',
                    'Đế tiếp điện' => 'Mâm tiếp điện Strix cao cấp xoay 360 độ linh hoạt',
                    'Tiện ích an toàn' => 'Tự động ngắt khi nước sôi hoặc cạn nước, đèn LED báo trạng thái',
                    'Điện áp' => '220V / 50Hz',
                ];
            } elseif ($catId == 11 || str_contains($name, 'lọc không khí')) {
                $specs = [
                    'Công suất tiêu thụ' => '38W (Inverter tiết kiệm điện)',
                    'Diện tích phòng hiệu quả' => '35m² - 60m²',
                    'Hệ thống màng lọc' => 'Bộ 3 màng lọc: Màng thô + Màng than hoạt tính + Màng HEPA H13 kháng khuẩn',
                    'Lọc bụi mịn' => 'Lọc sạch 99.97% bụi mịn PM2.5, khói thuốc, phấn hoa và vi khuẩn',
                    'Cảm biến' => 'Cảm biến laser đo bụi mịn PM2.5 + Cảm biến độ ẩm thông minh',
                    'Tiện ích kết nối' => 'Màn hình OLED hiển thị chỉ số không khí, kết nối App điều khiển từ xa',
                    'Độ ồn' => '32.1 dB - 64 dB (Chế độ ban đêm siêu êm)',
                ];
            } elseif ($catId == 12 || str_contains($name, 'robot') || str_contains($name, 'hút bụi')) {
                $specs = [
                    'Lực hút tối đa' => '4000Pa - 5000Pa hút sạch bụi rãnh sâu',
                    'Dung tích hộp bụi / nước' => 'Hộp bụi 450ml / Hộp nước điện tử 250ml',
                    'Dung lượng pin' => '5200 mAh (hoạt động liên tục 150 - 180 phút)',
                    'Công nghệ điều hướng' => 'Hệ thống cảm biến Laser LDS LiDAR quét bản đồ 360 độ',
                    'Tiện ích thông minh' => 'Tự động về dock sạc, lau rung sóng âm, né tránh chướng ngại vật 3D',
                    'Kết nối' => 'App di động vẽ tường ảo, lập lịch dọn dẹp từng phòng',
                ];
            } elseif ($catId == 6 || str_contains($name, 'lọc nước')) {
                $specs = [
                    'Công suất lọc' => '15 - 20 Lít/giờ',
                    'Số cấp lọc' => '9 - 10 lõi lọc thế hệ mới (Màng RO thẩm thấu ngược Filmtec USA)',
                    'Chức năng' => 'Nước uống trực tiếp chuẩn QCVN 6-1:2010/BYT bổ sung Hydrogen kiềm khoáng',
                    'Dung tích bình áp' => '8.5 Lít giữ nước luôn sẵn sàng',
                    'Tiện ích' => 'Cảnh báo thay lõi tự động, tự sục rửa màng RO, van điện từ an toàn',
                    'Điện áp' => '220V / 50Hz',
                ];
            } elseif ($catId == 7 || str_contains($name, 'tủ lạnh')) {
                $specs = [
                    'Dung tích sử dụng' => '250L - 400L',
                    'Công nghệ tiết kiệm điện' => 'Digital Inverter vận hành êm ái, tiết kiệm điện 45%',
                    'Công nghệ làm lạnh' => 'Làm lạnh vòm đa chiều All-around Cooling giữ lạnh đều',
                    'Ngăn bảo quản đặc biệt' => 'Ngăn đông mềm -1°C giữ trọn dưỡng chất thịt cá không cần rã đông',
                    'Kháng khuẩn khử mùi' => 'Bộ lọc than hoạt tính Deodorizer diệt 99% vi khuẩn và mùi hôi',
                    'Chất liệu cửa tủ' => 'Mặt thép sơn tĩnh điện sang trọng chống bám vân tay',
                ];
            } elseif ($catId == 8 || str_contains($name, 'máy giặt')) {
                $specs = [
                    'Khối lượng giặt' => '9.0 kg - 10.5 kg (gia đình 4 - 6 người)',
                    'Kiểu động cơ' => 'Inverter dẫn động trực tiếp Direct Drive êm ái, bảo hành động cơ 10 năm',
                    'Tốc độ vắt tối đa' => '1400 vòng/phút vắt cực khô',
                    'Công nghệ giặt' => 'Giặt hơi nước diệt khuẩn Steam tiêu diệt 99.9% tác nhân gây dị ứng',
                    'Chương trình giặt' => '14 chương trình giặt thông minh AI Sensor wash',
                    'Tiện ích' => 'Tự động vệ sinh lồng giặt, hẹn giờ giặt, khóa trẻ em an toàn',
                ];
            } elseif ($catId == 5 || str_contains($name, 'lạnh') || str_contains($name, 'điều hòa')) {
                $specs = [
                    'Công suất làm lạnh' => '1.0 HP - 1.5 HP (9000 - 12000 BTU)',
                    'Công nghệ Inverter' => 'Dual Inverter / Eco Inverter tiết kiệm điện đến 70%',
                    'Môi chất làm lạnh' => 'Gas R32 thế hệ mới làm lạnh sâu, thân thiện môi trường',
                    'Công nghệ lọc khí' => 'Màng lọc bụi mịn PM2.5 kết hợp ion bạc kháng khuẩn',
                    'Tiện ích' => 'Làm lạnh tức thì Turbo / Powerful, chế độ ngủ đêm êm ái, tự làm sạch dàn lạnh',
                ];
            } elseif ($catId == 9 || str_contains($name, 'quạt')) {
                $specs = [
                    'Công suất' => '45W - 55W',
                    'Động cơ' => 'Động cơ DC Inverter dây đồng nguyên chất bền bỉ, êm ái',
                    'Số cánh quạt' => '5 cánh quạt đường kính 40cm tạo luồng gió rộng',
                    'Cấp độ gió' => '8 tốc độ gió + Chế độ gió tự nhiên và gió ngủ đêm',
                    'Tiện ích' => 'Remote điều khiển từ xa, hẹn giờ tắt lên tới 12 tiếng',
                    'Điện áp' => '220V / 50Hz',
                ];
            } elseif ($catId == 10 || str_contains($name, 'tivi')) {
                $specs = [
                    'Kích thước màn hình' => '50 inch - 65 inch',
                    'Độ phân giải' => '4K Ultra HD (3840 x 2160 pixels) sắc nét gấp 4 lần Full HD',
                    'Hệ điều hành' => 'Google TV giao diện tiếng Việt thân thiện',
                    'Công nghệ hình ảnh' => 'HDR10+, Dolby Vision, Bộ xử lý AI nâng cấp hình ảnh',
                    'Công nghệ âm thanh' => 'Dolby Atmos vòm 3D công suất loa 20W',
                    'Kết nối' => 'Wifi 5G, Bluetooth 5.0, 3 cổng HDMI, 2 cổng USB',
                ];
            } else {
                $specs = [
                    'Công suất' => '1000W - 1500W',
                    'Chất liệu' => 'Vật liệu cao cấp an toàn thực phẩm',
                    'Tính năng' => 'Thiết kế hiện đại, tiết kiệm điện năng',
                    'Điện áp' => '220V / 50Hz',
                ];
            }

            $product->specifications = $specs;
            $product->save();
        }
    }
}
