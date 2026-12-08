<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            // Exam (Khám bệnh) - 4 services
            [
                'name' => 'Khám bệnh tổng quát',
                'slug' => 'kham-benh-tong-quat',
                'category' => 'exam',
                'price' => 200000,
                'duration_minutes' => 30,
                'image' => 'services/exam-general.jpg',
                'description' => 'Khám sức khỏe tổng quát cho thú cưng: kiểm tra nhiệt độ, nhịp tim, hô hấp, da liễu, răng miệng, mắt, tai. Bác sĩ sẽ tư vấn chăm sóc và phát hiện sớm các bệnh lý tiềm ẩn. Bao gồm cân đo, kiểm tra tổng thể và tư vấn chế độ dinh dưỡng.',
                'is_active' => true,
            ],
            [
                'name' => 'Khám bệnh chuyên khoa',
                'slug' => 'kham-benh-chuyen-khoa',
                'category' => 'exam',
                'price' => 350000,
                'duration_minutes' => 45,
                'image' => 'services/exam-specialist.jpg',
                'description' => 'Khám chuyên khoa theo chỉ định: nội khoa, ngoại khoa, da liễu, mắt, tai, răng hàm mặt. Dành cho thú cưng có triệu chứng bệnh lý cụ thể cần thăm khám sâu. Bao gồm xét nghiệm cơ bản và tư vấn điều trị chi tiết.',
                'is_active' => true,
            ],
            [
                'name' => 'Xét nghiệm máu & Sinh hóa',
                'slug' => 'xet-nghiem-mau',
                'category' => 'exam',
                'price' => 450000,
                'duration_minutes' => 40,
                'image' => 'services/exam-lab.jpg',
                'description' => 'Xét nghiệm máu tổng quát và sinh hóa máu: công thức máu, chức năng gan, thận, đường huyết, điện giải. Trả kết quả trong ngày, bác sĩ phân tích và tư vấn hướng điều trị. Phát hiện sớm bệnh nội tạng tiềm ẩn.',
                'is_active' => true,
            ],
            [
                'name' => 'Siêu âm & X-quang',
                'slug' => 'sieu-am-xquang',
                'category' => 'exam',
                'price' => 550000,
                'duration_minutes' => 50,
                'image' => 'services/exam-ultrasound.jpg',
                'description' => 'Chẩn đoán hình ảnh bằng siêu âm ổ bụng, tim và X-quang xương khớp, lồng ngực. Thiết bị hiện đại, bác sĩ chuyên khoa đọc kết quả. Hỗ trợ chẩn đoán bệnh tim, khối u, chấn thương và bệnh lý nội tạng.',
                'is_active' => true,
            ],

            // Vaccine (Tiêm phòng) - 4 services
            [
                'name' => 'Tiêm phòng 5 bệnh (Chó)',
                'slug' => 'tiem-phong-5-benh-cho',
                'category' => 'vaccine',
                'price' => 350000,
                'duration_minutes' => 20,
                'image' => 'services/vaccine-full.jpg',
                'description' => 'Vắc-xin 5 trong 1 (DHPPiL) bảo vệ chó khỏi: Bệnh Carre, Viêm gan truyền nhiễm, Parvovirus, Parainfluenza, Leptospirosis. Tiêm cho chó con từ 6-8 tuần tuổi, mũi nhắc sau 2-4 tuần. Sử dụng vắc-xin nhập khẩu chất lượng cao.',
                'is_active' => true,
            ],
            [
                'name' => 'Tiêm phòng 3 bệnh (Mèo)',
                'slug' => 'tiem-phong-3-benh-meo',
                'category' => 'vaccine',
                'price' => 300000,
                'duration_minutes' => 20,
                'image' => 'services/vaccine-cat.jpg',
                'description' => 'Vắc-xin 3 trong 1 (FVRCP) bảo vệ mèo khỏi: Panleukopenia (Feline Distemper), Rhinotracheitis (Herpesvirus), Calicivirus. Tiêm cho mèo con từ 8-9 tuần tuổi, mũi nhắc sau 3-4 tuần. Vắc-xin Nobivac Tricat nhập khẩu Hà Lan.',
                'is_active' => true,
            ],
            [
                'name' => 'Tiêm phòng Dại',
                'slug' => 'tiem-phong-dai',
                'category' => 'vaccine',
                'price' => 180000,
                'duration_minutes' => 15,
                'image' => 'services/vaccine-rabies.jpg',
                'description' => 'Tiêm phòng bệnh Dại bắt buộc hàng năm cho chó, mèo từ 3 tháng tuổi trở lên theo quy định pháp luật. Bảo vệ thú cưng và cộng đồng trước nguy cơ lây lan virus Dại chết người. Cấp giấy chứng nhận tiêm phòng.',
                'is_active' => true,
            ],
            [
                'name' => 'Tẩy giun & Nhỏ ve rận',
                'slug' => 'tay-giun-ve-ran',
                'category' => 'vaccine',
                'price' => 150000,
                'duration_minutes' => 15,
                'image' => 'services/vaccine-deworm.jpg',
                'description' => 'Tẩy giun định kỳ và nhỏ thuốc phòng ve, rận cho thú cưng. Sử dụng thuốc nhập khẩu an toàn, hiệu quả cao. Phòng ngừa ký sinh trùng đường ruột, ve rận - nguyên nhân gây bệnh da, thiếu máu. Nên thực hiện mỗi 3 tháng.',
                'is_active' => true,
            ],

            // Spa (Spa & Chăm sóc) - 4 services
            [
                'name' => 'Spa & Chăm sóc lông cơ bản',
                'slug' => 'spa-cham-soc-long',
                'category' => 'spa',
                'price' => 250000,
                'duration_minutes' => 60,
                'image' => 'services/spa-bath.jpg',
                'description' => 'Gội, sấy, chải lông, cắt tỉa cơ bản, cắt móng, vệ sinh tai. Sử dụng dầu gội chuyên dụng thú y an toàn, không gây kích ứng da. Thư giãn và làm đẹp cho thú cưng. Phù hợp mọi giống chó mèo.',
                'is_active' => true,
            ],
            [
                'name' => 'Spa cao cấp & Trị liệu lông',
                'slug' => 'spa-cao-cap',
                'category' => 'spa',
                'price' => 450000,
                'duration_minutes' => 90,
                'image' => 'services/spa-full.jpg',
                'description' => 'Gói spa cao cấp toàn diện: tắm trị liệu da, dưỡng lông bằng mặt nạ keratin, cắt tỉa tạo kiểu theo giống, massage thư giãn, vệ sinh tai sâu, chăm sóc móng. Giúp lông mượt, bóng khỏe, da khỏe mạnh. Tặng kèm nước hoa thú cưng.',
                'is_active' => true,
            ],
            [
                'name' => 'Cắt tỉa & Tạo kiểu lông',
                'slug' => 'cat-tia-long',
                'category' => 'spa',
                'price' => 300000,
                'duration_minutes' => 75,
                'image' => 'services/spa-haircut.jpg',
                'description' => 'Cắt tỉa lông chuyên nghiệp theo tiêu chuẩn từng giống: Poodle, Shih Tzu, Bichon, mèo Ba Tư... Thợ có kinh nghiệm, dụng cụ hiện đại. Tạo kiểu đẹp, gọn gàng, phù hợp xu hướng. Bao gồm tắm sơ bộ và vệ sinh tai.',
                'is_active' => true,
            ],
            [
                'name' => 'Chăm sóc móng & Vệ sinh tai',
                'slug' => 'cham-soc-mong-tai',
                'category' => 'spa',
                'price' => 120000,
                'duration_minutes' => 30,
                'image' => 'services/spa-nails.jpg',
                'description' => 'Cắt móng, mài móng, vệ sinh tai, kiểm tra tuyến hôi. Dịch vụ nhanh gọn, nhẹ nhàng, phù hợp thú cưng sợ nước hoặc vừa cắt lông tại nhà. Phòng ngừa viêm tai, móng mọc ngược gây đau đớn.',
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}
