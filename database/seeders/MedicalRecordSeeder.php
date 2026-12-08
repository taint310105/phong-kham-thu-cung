<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MedicalRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Medical record for Bé Bông - Khám tổng quát (completed appointment with Khang)
        $appointment1 = Appointment::whereHas('pet', fn($q) => $q->where('name', 'Bé Bông'))
            ->whereHas('service', fn($q) => $q->where('slug', 'kham-benh-tong-quat'))
            ->where('status', 'completed')
            ->first();

        if ($appointment1) {
            MedicalRecord::create([
                'appointment_id' => $appointment1->id,
                'pet_id' => $appointment1->pet_id,
                'doctor_id' => $appointment1->doctor_id,
                'symptoms' => 'Thú cưng ăn kém, hay nôn sau khi ăn, da khô, lông rụng nhiều.',
                'diagnosis' => 'Viêm dạ dày cấp tính do đổi thức ăn đột ngột. Dị ứng nhẹ với thành phần trong thức ăn mới.',
                'notes' => 'Cho ăn cháo trắng, chia nhỏ bữa. Tránh thức ăn cứng, thay đổi thức ăn từ từ trong 7-10 ngày. Tái khám sau 3 ngày nếu không đỡ.',
                'next_vaccine_date' => Carbon::today()->addDays(2), // 2 days from now - trigger reminder
                'is_reminded' => false,
            ]);
        }

        // Medical record for Miu Miu - Spa (completed appointment with Trúc)
        $appointment2 = Appointment::whereHas('pet', fn($q) => $q->where('name', 'Miu Miu'))
            ->whereHas('service', fn($q) => $q->where('slug', 'spa-cham-soc-long'))
            ->where('status', 'completed')
            ->first();

        if ($appointment2) {
            MedicalRecord::create([
                'appointment_id' => $appointment2->id,
                'pet_id' => $appointment2->pet_id,
                'doctor_id' => $appointment2->doctor_id,
                'symptoms' => 'Lông rối, bụi bẩn, móng dài, tai bẩn nhẹ.',
                'diagnosis' => 'Vệ sinh định kỳ, không phát hiện bệnh lý.',
                'notes' => 'Đã gội, cắt tỉa lông, cắt móng, vệ sinh tai. Lông mượt, sạch sẽ. Khách hàng hài lòng.',
                'next_vaccine_date' => null,
                'is_reminded' => false,
            ]);
        }

        // Medical record for Lu Lu - Tiêm dại (completed appointment with Nam)
        $appointment3 = Appointment::whereHas('pet', fn($q) => $q->where('name', 'Lu Lu'))
            ->whereHas('service', fn($q) => $q->where('slug', 'tiem-phong-dai'))
            ->where('status', 'completed')
            ->first();

        if ($appointment3) {
            MedicalRecord::create([
                'appointment_id' => $appointment3->id,
                'pet_id' => $appointment3->pet_id,
                'doctor_id' => $appointment3->doctor_id,
                'symptoms' => 'Đến tiêm phòng dại định kỳ hàng năm.',
                'diagnosis' => 'Sức khỏe tốt, đủ điều kiện tiêm vắc-xin.',
                'notes' => 'Đã tiêm vắc-xin phòng dại nhãn Rabisin. Phản ứng tốt, không sốt, không sưng tại chỗ tiêm. Hẹn tiêm nhắc năm sau.',
                'next_vaccine_date' => Carbon::today()->addYear(),
                'is_reminded' => false,
            ]);
        }

        // Medical record for Bé Bông - Tiêm 5 bệnh (upcoming appointment with Nam)
        $appointment4 = Appointment::whereHas('pet', fn($q) => $q->where('name', 'Bé Bông'))
            ->whereHas('service', fn($q) => $q->where('slug', 'tiem-phong-5-benh-cho'))
            ->where('status', 'confirmed')
            ->first();

        if ($appointment4) {
            MedicalRecord::create([
                'appointment_id' => $appointment4->id,
                'pet_id' => $appointment4->pet_id,
                'doctor_id' => $appointment4->doctor_id,
                'symptoms' => 'Đến tiêm nhắc vắc-xin 5 bệnh mũi 2.',
                'diagnosis' => 'Chờ tiêm chủng.',
                'notes' => 'Lịch hẹn tiêm nhắc mũi 2 vắc-xin 5 bệnh. Chú ý theo dõi phản ứng sau tiêm 30 phút.',
                'next_vaccine_date' => null,
                'is_reminded' => false,
            ]);
        }

        // Medical record for Miu Miu - Tiêm 3 bệnh (upcoming appointment with Nam)
        $appointment5 = Appointment::whereHas('pet', fn($q) => $q->where('name', 'Miu Miu'))
            ->whereHas('service', fn($q) => $q->where('slug', 'tiem-phong-3-benh-meo'))
            ->where('status', 'confirmed')
            ->first();

        if ($appointment5) {
            MedicalRecord::create([
                'appointment_id' => $appointment5->id,
                'pet_id' => $appointment5->pet_id,
                'doctor_id' => $appointment5->doctor_id,
                'symptoms' => 'Đến tiêm nhắc vắc-xin 3 bệnh mũi 2.',
                'diagnosis' => 'Chờ tiêm chủng.',
                'notes' => 'Lịch hẹn tiêm nhắc mũi 2 vắc-xin 3 bệnh. Chú ý theo dõi phản ứng sau tiêm 30 phút.',
                'next_vaccine_date' => null,
                'is_reminded' => false,
            ]);
        }
    }
}