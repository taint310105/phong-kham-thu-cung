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
        // Admin
        User::create([
            'name' => 'Nguyễn Thành Tài',
            'email' => 'admin@phongkhamthucung.nauto.io.vn',
            'password' => Hash::make('12345678'),
            'phone' => '0901234567',
            'address' => '123 Đường ABC, Quận 1, TP.HCM',
            'role' => 'admin',
            'avatar' => null,
            'specialty' => null,
            'bio' => null,
            'email_verified_at' => now(),
        ]);

        // Doctors
        User::create([
            'name' => 'BS. Trần Minh Khang',
            'email' => 'bs.khang@phongkhamthucung.nauto.io.vn',
            'password' => Hash::make('12345678'),
            'phone' => '0901234568',
            'address' => '456 Đường XYZ, Quận 3, TP.HCM',
            'role' => 'doctor',
            'avatar' => 'doctors/khang.jpg',
            'specialty' => 'Nội khoa & Chẩn đoán hình ảnh',
            'bio' => 'Bác sĩ Trần Minh Khang có hơn 10 năm kinh nghiệm trong lĩnh vực nội khoa thú y và chẩn đoán hình ảnh. Ông từng công tác tại nhiều bệnh viện thú y lớn tại TP.HCM.',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'BS. Lê Thị Thanh Trúc',
            'email' => 'bs.truc@phongkhamthucung.nauto.io.vn',
            'password' => Hash::make('12345678'),
            'phone' => '0901234569',
            'address' => '789 Đường DEF, Quận 7, TP.HCM',
            'role' => 'doctor',
            'avatar' => 'doctors/truc.jpg',
            'specialty' => 'Ngoại khoa & Phẫu thuật thẩm mỹ thú cưng',
            'bio' => 'Bác sĩ Lê Thị Thanh Trúc chuyên về ngoại khoa và phẫu thuật thẩm mỹ cho thú cưng. Bà đã thực hiện thành công hàng trăm ca phẫu thuật phức tạp.',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'BS. Phạm Hoàng Nam',
            'email' => 'bs.nam@phongkhamthucung.nauto.io.vn',
            'password' => Hash::make('12345678'),
            'phone' => '0901234570',
            'address' => '321 Đường GHI, Quận Bình Thạnh, TP.HCM',
            'role' => 'doctor',
            'avatar' => 'doctors/nam.jpg',
            'specialty' => 'Tiêm phòng, Ký sinh trùng & Dinh dưỡng',
            'bio' => 'Bác sĩ Phạm Hoàng Nam chuyên về tiêm phòng, điều trị ký sinh trùng và tư vấn dinh dưỡng cho thú cưng. Ông rất am hiểu về các lịch tiêm chủng chuẩn quốc tế.',
            'email_verified_at' => now(),
        ]);

        // Customers
        User::create([
            'name' => 'Võ Ngọc Lan Anh',
            'email' => 'lananh.vo@gmail.com',
            'password' => Hash::make('12345678'),
            'phone' => '0912345678',
            'address' => '101 Đường Nguyễn Trãi, Quận 5, TP.HCM',
            'role' => 'customer',
            'avatar' => null,
            'specialty' => null,
            'bio' => null,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Đặng Quốc Bảo',
            'email' => 'quocbao.dang@gmail.com',
            'password' => Hash::make('12345678'),
            'phone' => '0912345679',
            'address' => '202 Đường Cách Mạng Tháng 8, Quận 10, TP.HCM',
            'role' => 'customer',
            'avatar' => null,
            'specialty' => null,
            'bio' => null,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Huỳnh Thị Mai Phương',
            'email' => 'maiphuong.huynh@gmail.com',
            'password' => Hash::make('12345678'),
            'phone' => '0912345680',
            'address' => '303 Đường Võ Văn Tần, Quận 3, TP.HCM',
            'role' => 'customer',
            'avatar' => null,
            'specialty' => null,
            'bio' => null,
            'email_verified_at' => now(),
        ]);
    }
}