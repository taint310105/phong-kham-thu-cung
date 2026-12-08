<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('12345678');

        // Admin (keep existing)
        User::updateOrCreate(
            ['email' => 'admin@phongkhamthucung.nauto.io.vn'],
            [
                'name' => 'Nguyễn Thành Tài',
                'password' => $password,
                'phone' => '0901234567',
                'address' => '123 Đường ABC, Quận 1, TP.HCM',
                'role' => 'admin',
                'avatar' => null,
                'specialty' => null,
                'bio' => null,
                'email_verified_at' => now(),
            ]
        );

        // Doctors (4)
        $doctors = [
            [
                'name' => 'BS. Trần Minh Anh',
                'email' => 'bs.minhanh@phongkhamthucung.nauto.io.vn',
                'phone' => '0901234568',
                'address' => '456 Đường XYZ, Quận 3, TP.HCM',
                'avatar' => 'doctors/doctor-tran-minh-anh.jpg',
                'specialty' => 'Nội khoa & Chẩn đoán hình ảnh',
                'bio' => 'Bác sĩ Trần Minh Anh có hơn 10 năm kinh nghiệm trong lĩnh vực nội khoa thú y và chẩn đoán hình ảnh. Tốt nghiệp Đại học Nông Lâm TP.HCM, từng công tác tại Bệnh viện Thú y lớn ở TP.HCM và Singapore. Chuyên về siêu âm, X-quang và điều trị bệnh nội khoa cho chó mèo.',
            ],
            [
                'name' => 'BS. Lê Quốc Bảo',
                'email' => 'bs.quocbao@phongkhamthucung.nauto.io.vn',
                'phone' => '0901234569',
                'address' => '789 Đường DEF, Quận 7, TP.HCM',
                'avatar' => 'doctors/doctor-le-quoc-bao.jpg',
                'specialty' => 'Ngoại khoa & Phẫu thuật',
                'bio' => 'Bác sĩ Lê Quốc Bảo chuyên về phẫu thuật và ngoại khoa thú y. Ông đã thực hiện thành công hàng trăm ca phẫu thuật phức tạp: triệt sản, mổ đẻ, phẫu thuật xương khớp và cắt khối u. Kinh nghiệm 12 năm tại các bệnh viện thú y hàng đầu Việt Nam.',
            ],
            [
                'name' => 'BS. Phạm Thu Hằng',
                'email' => 'bs.thuhang@phongkhamthucung.nauto.io.vn',
                'phone' => '0901234570',
                'address' => '321 Đường GHI, Quận Bình Thạnh, TP.HCM',
                'avatar' => 'doctors/doctor-pham-thu-hang.jpg',
                'specialty' => 'Da liễu & Tai mũi họng',
                'bio' => 'Bác sĩ Phạm Thu Hằng chuyên khoa da liễu và tai mũi họng cho thú cưng. Có kinh nghiệm 8 năm trong điều trị dị ứng, viêm da, nấm da và các bệnh lý tai. Từng đào tạo tại Thái Lan và Nhật Bản về kỹ thuật điều trị da liễu thú y hiện đại.',
            ],
            [
                'name' => 'BS. Nguyễn Văn Đức',
                'email' => 'bs.vanduc@phongkhamthucung.nauto.io.vn',
                'phone' => '0901234571',
                'address' => '654 Đường JKL, Quận Phú Nhuận, TP.HCM',
                'avatar' => 'doctors/doctor-nguyen-van-duc.jpg',
                'specialty' => 'Tiêm phòng, Tim mạch & Dinh dưỡng',
                'bio' => 'Bác sĩ Nguyễn Văn Đức - trưởng phòng khám, có hơn 15 năm kinh nghiệm. Chuyên về tiêm phòng, tim mạch và dinh dưỡng thú cưng. Ông là thành viên Hội Thú y Việt Nam, thường xuyên tham gia các hội thảo quốc tế về y học thú y dự phòng.',
            ],
        ];

        foreach ($doctors as $doctor) {
            User::updateOrCreate(
                ['email' => $doctor['email']],
                array_merge($doctor, [
                    'password' => $password,
                    'role' => 'doctor',
                    'email_verified_at' => now(),
                ])
            );
        }

        // Customers (10)
        $customers = [
            ['name' => 'Võ Ngọc Lan Anh', 'email' => 'lananh.vo@gmail.com', 'phone' => '0912345678', 'address' => '101 Đường Nguyễn Trãi, Quận 5, TP.HCM'],
            ['name' => 'Đặng Quốc Bảo', 'email' => 'quocbao.dang@gmail.com', 'phone' => '0912345679', 'address' => '202 Đường Cách Mạng Tháng 8, Quận 10, TP.HCM'],
            ['name' => 'Huỳnh Thị Mai Phương', 'email' => 'maiphuong.huynh@gmail.com', 'phone' => '0912345680', 'address' => '303 Đường Võ Văn Tần, Quận 3, TP.HCM'],
            ['name' => 'Trần Văn Tuấn', 'email' => 'tuan.tran@gmail.com', 'phone' => '0912345681', 'address' => '404 Đường Lê Lợi, Quận 1, TP.HCM'],
            ['name' => 'Nguyễn Thị Thu Hà', 'email' => 'thuha.nguyen@gmail.com', 'phone' => '0912345682', 'address' => '505 Đường Hai Bà Trưng, Quận 3, TP.HCM'],
            ['name' => 'Phạm Minh Khang', 'email' => 'minhkhang.pham@gmail.com', 'phone' => '0912345683', 'address' => '606 Đường Điện Biên Phủ, Quận Bình Thạnh, TP.HCM'],
            ['name' => 'Lê Thị Hồng Nhung', 'email' => 'hongnhung.le@gmail.com', 'phone' => '0912345684', 'address' => '707 Đường Nguyễn Huệ, Quận 1, TP.HCM'],
            ['name' => 'Hoàng Văn Nam', 'email' => 'hoangnam@gmail.com', 'phone' => '0912345685', 'address' => '808 Đường Phan Xích Long, Quận Phú Nhuận, TP.HCM'],
            ['name' => 'Bùi Thị Thanh Tâm', 'email' => 'thanhtam.bui@gmail.com', 'phone' => '0912345686', 'address' => '909 Đường Trần Hưng Đạo, Quận 5, TP.HCM'],
            ['name' => 'Đỗ Hữu Phước', 'email' => 'huuphuoc.do@gmail.com', 'phone' => '0912345687', 'address' => '111 Đường Lý Thường Kiệt, Quận Tân Bình, TP.HCM'],
        ];

        foreach ($customers as $customer) {
            User::updateOrCreate(
                ['email' => $customer['email']],
                array_merge($customer, [
                    'password' => $password,
                    'role' => 'customer',
                    'avatar' => null,
                    'specialty' => null,
                    'bio' => null,
                    'email_verified_at' => now(),
                ])
            );
        }
    }
}
