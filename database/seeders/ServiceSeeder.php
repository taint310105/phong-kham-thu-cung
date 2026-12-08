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
            [
                'name' => 'Khám bệnh tổng quát',
                'slug' => 'kham-benh-tong-quat',
                'category' => 'exam',
                'price' => 200000,
                'duration_minutes' => 30,
                'image' => 'services/kham-tong-quat.jpg',
                'description' => 'Khám sức khỏe tổng quát cho thú cưng: kiểm tra nhiệt độ, nhịp tim, hô hấp, da liễu, răng miệng, mắt, tai. Bác sĩ sẽ tư vấn chăm sóc và phát hiện sớm các bệnh lý tiềm ẩn.',
                'is_active' => true,
            ],
            [
                'name' => 'Khám bệnh chuyên khoa',
                'slug' => 'kham-benh-chuyen-khoa',
                'category' => 'exam',
                'price' => 300000,
                'duration_minutes' => 45,
                'image' => 'services/kham-chuyen-khoa.jpg',
                'description' => 'Khám chuyên khoa theo chỉ định: nội khoa, ngoại khoa, da liễu, mắt, tai, răng hàm mặt. Dành cho thú cưng có triệu chứng bệnh lý cụ thể cần thăm khám sâu.',
                'is_active' => true,
            ],
            [
                'name' => 'Tiêm phòng 5 bệnh (Chó)',
                'slug' => 'tiem-phong-5-benh-cho',
                'category' => 'vaccine',
                'price' => 350000,
                'duration_minutes' => 20,
                'image' => 'services/tiem-5-benh-cho.jpg',
                'description' => 'Vắc-xin 5 trong 1 bảo vệ chó khỏi: Bệnh Carre, Viêm gan truyền nhiễm, Parvovirus, Parainfluenza, Leptospirosis. Tiêm cho chó con từ 6-8 tuần tuổi, tiêm nhắc sau 2-4 tuần.',
                'is_active' => true,
            ],
            [
                'name' => 'Tiêm phòng 3 bệnh (Mèo)',
                'slug' => 'tiem-phong-3-benh-meo',
                'category' => 'vaccine',
                'price' => 300000,
                'duration_minutes' => 20,
                'image' => 'services/tiem-3-benh-meo.jpg',
                'description' => 'Vắc-xin 3 trong 1 bảo vệ mèo khỏi: Panleukopenia (Chó đần), Rhinotracheitis (Herpes), Calicivirus. Tiêm cho mèo con từ 8-9 tuần tuổi, tiêm nhắc sau 3-4 tuần.',
                'is_active' => true,
            ],
            [
                'name' => 'Tiêm phòng Dại',
                'slug' => 'tiem-phong-dai',
                'category' => 'vaccine',
                'price' => 150000,
                'duration_minutes' => 15,
                'image' => 'services/tiem-dai.jpg',
                'description' => 'Tiêm phòng bệnh Dại bắt buộc hàng năm cho chó, mèo từ 3 tháng tuổi trở lên. Bảo vệ thú cưng và cộng đồng trước nguy cơ lây lan virus Dại chết người.',
                'is_active' => true,
            ],
            [
                'name' => 'Spa & Chăm sóc lông',
                'slug' => 'spa-cham-soc-long',
                'category' => 'spa',
                'price' => 250000,
                'duration_minutes' => 60,
                'image' => 'services/spa-long.jpg',
                'description' => 'Gội, cắt tỉa lông, sơ tiện, cắt móng, vệ sinh tai, răng. Sử dụng dầu gội chuyên dụng thú y an toàn, không gây kích ứng da. Thư giãn và làm đẹp cho thú cưng.',
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}