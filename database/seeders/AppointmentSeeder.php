<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Pet;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * 18 appointments spanning recent past, today and upcoming days,
     * covering all statuses: pending, confirmed, in_progress, completed, cancelled.
     * Completed appointments get medical records + prescriptions + payments
     * in their respective seeders.
     */
    public function run(): void
    {
        $customer = fn ($email) => User::where('email', $email)->first();
        $pet = function ($customerEmail, $name) {
            $c = User::where('email', $customerEmail)->first();
            return $c ? Pet::where('user_id', $c->id)->where('name', $name)->first() : null;
        };
        $doctor = fn ($email) => User::where('email', $email)->first();
        $service = fn ($slug) => Service::where('slug', $slug)->first();

        $today = Carbon::today();

        $rows = [
            // ---- Completed (past) - will have medical records / payments ----
            ['cust' => 'lananh.vo@gmail.com', 'pet' => 'Bé Bông', 'doc' => 'bs.minhanh@phongkhamthucung.nauto.io.vn', 'svc' => 'kham-benh-tong-quat', 'date' => $today->copy()->subDays(5), 'slot' => '09:00', 'status' => 'completed', 'pay' => 'paid', 'notes' => 'Khám tổng quát định kỳ 6 tháng. Chủ nuôi báo Bông ăn kém vài ngày gần đây.'],
            ['cust' => 'quocbao.dang@gmail.com', 'pet' => 'Cậu Vàng', 'doc' => 'bs.vanduc@phongkhamthucung.nauto.io.vn', 'svc' => 'kham-benh-chuyen-khoa', 'date' => $today->copy()->subDays(4), 'slot' => '10:00', 'status' => 'completed', 'pay' => 'paid', 'notes' => 'Cậu Vàng hay hắt hơi, chảy nước mũi. Khám chuyên khoa hô hấp.'],
            ['cust' => 'maiphuong.huynh@gmail.com', 'pet' => 'Bánh Bao', 'doc' => 'bs.thuhang@phongkhamthucung.nauto.io.vn', 'svc' => 'spa-cham-soc-long', 'date' => $today->copy()->subDays(3), 'slot' => '14:00', 'status' => 'completed', 'pay' => 'paid', 'notes' => 'Spa cơ bản cho mèo Ba Tư. Lông rối nhẹ vùng bụng.'],
            ['cust' => 'tuan.tran@gmail.com', 'pet' => 'Su', 'doc' => 'bs.quocbao@phongkhamthucung.nauto.io.vn', 'svc' => 'tiem-phong-5-benh-cho', 'date' => $today->copy()->subDays(2), 'slot' => '08:30', 'status' => 'completed', 'pay' => 'paid', 'notes' => 'Tiêm nhắc vắc-xin 5 bệnh mũi 2 cho Su.'],
            ['cust' => 'thuha.nguyen@gmail.com', 'pet' => 'Lucky', 'doc' => 'bs.minhanh@phongkhamthucung.nauto.io.vn', 'svc' => 'kham-benh-tong-quat', 'date' => $today->copy()->subDays(1), 'slot' => '09:30', 'status' => 'completed', 'pay' => 'paid', 'notes' => 'Khám tổng quát chó con 8 tháng, đánh giá tăng trưởng.'],
            ['cust' => 'minhkhang.pham@gmail.com', 'pet' => 'Milo', 'doc' => 'bs.thuhang@phongkhamthucung.nauto.io.vn', 'svc' => 'tiem-phong-3-benh-meo', 'date' => $today->copy()->subDays(6), 'slot' => '08:00', 'status' => 'completed', 'pay' => 'paid', 'notes' => 'Tiêm phòng 3 bệnh mũi 1 cho mèo Milo.'],
            ['cust' => 'hongnhung.le@gmail.com', 'pet' => 'Cherry', 'doc' => 'bs.vanduc@phongkhamthucung.nauto.io.vn', 'svc' => 'tiem-phong-dai', 'date' => $today->copy()->subDays(7), 'slot' => '10:30', 'status' => 'completed', 'pay' => 'paid', 'notes' => 'Tiêm phòng dại hàng năm cho Cherry.'],
            ['cust' => 'hoangnam@gmail.com', 'pet' => 'Max', 'doc' => 'bs.quocbao@phongkhamthucung.nauto.io.vn', 'svc' => 'spa-cao-cap', 'date' => $today->copy()->subDays(2), 'slot' => '13:00', 'status' => 'completed', 'pay' => 'paid', 'notes' => 'Spa cao cấp cho Max, dưỡng lông tuần này.'],
            ['cust' => 'lananh.vo@gmail.com', 'pet' => 'Miu Miu', 'doc' => 'bs.minhanh@phongkhamthucung.nauto.io.vn', 'svc' => 'kham-benh-tong-quat', 'date' => $today->copy()->subDays(1), 'slot' => '15:00', 'status' => 'completed', 'pay' => 'paid', 'notes' => 'Miu Miu khám định kỳ, kiểm tra sau triệt sản.'],

            // ---- Today: in_progress + completed-morning + confirmed-afternoon ----
            ['cust' => 'thanhtam.bui@gmail.com', 'pet' => 'Sữa', 'doc' => 'bs.thuhang@phongkhamthucung.nauto.io.vn', 'svc' => 'kham-benh-tong-quat', 'date' => $today, 'slot' => '08:00', 'status' => 'completed', 'pay' => 'paid', 'notes' => 'Khám lần đầu cho mèo con Sữa, tiêm phòng mũi 1.'],
            ['cust' => 'huuphuoc.do@gmail.com', 'pet' => 'Brownie', 'doc' => 'bs.vanduc@phongkhamthucung.nauto.io.vn', 'svc' => 'kham-benh-chuyen-khoa', 'date' => $today, 'slot' => '09:00', 'status' => 'in_progress', 'pay' => 'unpaid', 'notes' => 'Brownie đau lưng, đi khập khiễng. Khám chuyên khoa cơ xương khớp.'],
            ['cust' => 'quocbao.dang@gmail.com', 'pet' => 'Lu Lu', 'doc' => 'bs.quocbao@phongkhamthucung.nauto.io.vn', 'svc' => 'tay-giun-ve-ran', 'date' => $today, 'slot' => '10:00', 'status' => 'confirmed', 'pay' => 'unpaid', 'notes' => 'Tẩy giun định kỳ 3 tháng cho Lu Lu.'],

            // ---- Upcoming: confirmed / pending ----
            ['cust' => 'lananh.vo@gmail.com', 'pet' => 'Bé Bông', 'doc' => 'bs.minhanh@phongkhamthucung.nauto.io.vn', 'svc' => 'tiem-phong-5-benh-cho', 'date' => $today->copy()->addDay(), 'slot' => '09:00', 'status' => 'confirmed', 'pay' => 'unpaid', 'notes' => 'Tiêm nhắc mũi 3 vắc-xin 5 bệnh + tẩy giun.'],
            ['cust' => 'maiphuong.huynh@gmail.com', 'pet' => 'Bánh Bao', 'doc' => 'bs.vanduc@phongkhamthucung.nauto.io.vn', 'svc' => 'sieu-am-xquang', 'date' => $today->copy()->addDays(2), 'slot' => '10:00', 'status' => 'confirmed', 'pay' => 'unpaid', 'notes' => 'Siêu âm ổ bụng theo dõi thận cho mèo lớn tuổi.'],
            ['cust' => 'minhkhang.pham@gmail.com', 'pet' => 'Nana', 'doc' => 'bs.thuhang@phongkhamthucung.nauto.io.vn', 'svc' => 'cat-tia-long', 'date' => $today->copy()->addDays(3), 'slot' => '14:00', 'status' => 'confirmed', 'pay' => 'unpaid', 'notes' => 'Cắt tỉa lông Pomeranian tạo kiểu Gấu.'],
            ['cust' => 'tuan.tran@gmail.com', 'pet' => 'Kem', 'doc' => 'bs.minhanh@phongkhamthucung.nauto.io.vn', 'svc' => 'xet-nghiem-mau', 'date' => $today->copy()->addDays(4), 'slot' => '08:30', 'status' => 'pending', 'pay' => 'unpaid', 'notes' => 'Xét nghiệm máu tổng quát cho mèo Kem trước khi triệt sản.'],
            ['cust' => 'thuha.nguyen@gmail.com', 'pet' => 'Lucky', 'doc' => 'bs.quocbao@phongkhamthucung.nauto.io.vn', 'svc' => 'tiem-phong-dai', 'date' => $today->copy()->addDays(5), 'slot' => '09:30', 'status' => 'pending', 'pay' => 'unpaid', 'notes' => 'Tiêm phòng dại đầu tiên cho Lucky (đủ 3 tháng tuổi).'],

            // ---- Cancelled ----
            ['cust' => 'hongnhung.le@gmail.com', 'pet' => 'Cherry', 'doc' => 'bs.thuhang@phongkhamthucung.nauto.io.vn', 'svc' => 'spa-cham-soc-long', 'date' => $today->copy()->subDays(3), 'slot' => '11:00', 'status' => 'cancelled', 'pay' => 'unpaid', 'notes' => 'Khách hủy do mèo bị sốt, dời lịch spa sang tuần sau.'],
        ];

        foreach ($rows as $r) {
            $cust = $customer($r['cust']);
            $p = $pet($r['cust'], $r['pet']);
            $doc = $doctor($r['doc']);
            $svc = $service($r['svc']);
            if (!$cust || !$p || !$doc || !$svc) {
                continue;
            }

            Appointment::updateOrCreate(
                [
                    'customer_id' => $cust->id,
                    'pet_id' => $p->id,
                    'doctor_id' => $doc->id,
                    'service_id' => $svc->id,
                    'appointment_date' => $r['date']->format('Y-m-d'),
                    'time_slot' => $r['slot'],
                ],
                [
                    'status' => $r['status'],
                    'total_amount' => $svc->price,
                    'payment_status' => $r['pay'],
                    'notes' => $r['notes'],
                ]
            );
        }
    }
}
