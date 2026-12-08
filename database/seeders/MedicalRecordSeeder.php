<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MedicalRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Medical records for completed (and in-progress) appointments seeded
     * by AppointmentSeeder. Matched by pet name + service slug + status.
     */
    public function run(): void
    {
        $cases = [
            [
                'pet' => 'Bé Bông', 'slug' => 'kham-benh-tong-quat',
                'symptoms' => 'Thú cưng ăn kém, hay nôn sau khi ăn (3 ngày), da khô, lông rụng nhiều. Phân hơi lỏng.',
                'diagnosis' => 'Viêm dạ dày cấp tính nghi do đổi thức ăn đột ngột. Dị ứng nhẹ với thành phần trong thức ăn mới. Thiếu kẽm nhẹ.',
                'notes' => 'Cho ăn cháo trắng, chia nhỏ 4-5 bữa/ngày. Tránh thức ăn cứng, thay đổi thức ăn từ từ trong 7-10 ngày. Bổ sung probiotics. Tái khám sau 3 ngày nếu không đỡ. Đã tư vấn chủ nuôi về chế độ ăn hypoallergenic.',
                'next_vaccine_date' => Carbon::today()->addWeek(),
            ],
            [
                'pet' => 'Cậu Vàng', 'slug' => 'kham-benh-chuyen-khoa',
                'symptoms' => 'Hắt hơi nhiều, chảy nước mũi trong, hơi ho khan về đêm. Ăn uống bình thường, không sốt.',
                'diagnosis' => 'Viêm mũi họng do virus đường hô hấp trên (Canine Infectious Respiratory Disease - kennel cough thể nhẹ).',
                'notes' => 'Điều trị hỗ trợ: kháng histamin, long đờm, siro ho. Giữ ấm, tránh gió lạnh và khói thuốc. Cách ly với chó khác 7 ngày. Tái khám nếu ho nặng hơn hoặc bỏ ăn.',
                'next_vaccine_date' => null,
            ],
            [
                'pet' => 'Bánh Bao', 'slug' => 'spa-cham-soc-long',
                'symptoms' => 'Lông rối, bụi bẩn, móng dài, tai bẩn nhẹ. Mèo lớn tuổi (3 tuổi), lông vùng bụng rối nhiều.',
                'diagnosis' => 'Vệ sinh định kỳ, không phát hiện bệnh lý. Da khỏe, không viêm.',
                'notes' => 'Đã gội, cắt tỉa lông rối, cắt móng, vệ sinh tai. Lông mượt, sạch sẽ. Khách hàng hài lòng. Khuyên chải lông hàng ngày để tránh rối.',
                'next_vaccine_date' => null,
            ],
            [
                'pet' => 'Su', 'slug' => 'tiem-phong-5-benh-cho',
                'symptoms' => 'Đến tiêm nhắc vắc-xin 5 bệnh mũi 2 định kỳ. Khỏe mạnh, ăn uống tốt.',
                'diagnosis' => 'Sức khỏe tốt, đủ điều kiện tiêm vắc-xin. Không sốt, không dị ứng.',
                'notes' => 'Đã tiêm vắc-xin 5 bệnh (DHPPiL) mũi 2. Theo dõi phản ứng 30 phút tại phòng khám - không có phản ứng phụ. Hẹn mũi nhắc năm sau. Đã cấp sổ tiêm phòng.',
                'next_vaccine_date' => Carbon::today()->addYear(),
            ],
            [
                'pet' => 'Lucky', 'slug' => 'kham-benh-tong-quat',
                'symptoms' => 'Chó con 8 tháng, đến khám tổng quát định kỳ. Chủ nuôi muốn kiểm tra phát triển và lịch tiêm.',
                'diagnosis' => 'Phát triển bình thường theo tuổi. Cân nặng 18kg hợp lý với giống Golden. Răng sữa đã thay gần hết. Tim phổi khỏe.',
                'notes' => 'Đã khám tổng quát, tiêm tẩy giun. Tư vấn dinh dưỡng cho chó con và nhắc lịch tiêm phòng dại tuần sau. Chủ nuôi tuân thủ lịch tiêm tốt.',
                'next_vaccine_date' => Carbon::today()->addDays(5),
            ],
            [
                'pet' => 'Milo', 'slug' => 'tiem-phong-3-benh-meo',
                'symptoms' => 'Mèo con đến tiêm phòng 3 bệnh mũi 1 lần đầu. Khỏe mạnh, năng động.',
                'diagnosis' => 'Sức khỏe tốt, đủ điều kiện tiêm vắc-xin 3 bệnh. Tai cụp cần vệ sinh thường xuyên hơn bình thường.',
                'notes' => 'Đã tiêm vắc-xin 3 bệnh (FVRCP) mũi 1 nhãn Nobivac Tricat. Dặn chủ theo dõi sốt nhẹ 24h đầu. Hẹn mũi 2 sau 3-4 tuần. Vệ sinh tai bằng dung dịch chuyên dụng 2 lần/tuần.',
                'next_vaccine_date' => Carbon::today()->addWeeks(3),
            ],
            [
                'pet' => 'Cherry', 'slug' => 'tiem-phong-dai',
                'symptoms' => 'Đến tiêm phòng dại định kỳ hàng năm. Khỏe mạnh, lông đẹp.',
                'diagnosis' => 'Sức khỏe tốt, đủ điều kiện tiêm vắc-xin dại. Thân nhiệt bình thường.',
                'notes' => 'Đã tiêm vắc-xin phòng dại nhãn Rabisin. Phản ứng tốt, không sốt, không sưng tại chỗ tiêm. Hẹn tiêm nhắc năm sau. Đã cập nhật sổ tiêm.',
                'next_vaccine_date' => Carbon::today()->subDays(7)->addYear(),
            ],
            [
                'pet' => 'Max', 'slug' => 'spa-cao-cap',
                'symptoms' => 'Đến spa cao cấp dưỡng lông. Lông hơi khô, xỉn màu. Da khỏe, không gàu.',
                'diagnosis' => 'Vệ sinh và dưỡng lông định kỳ, không bệnh lý. Lông Labrador rụng theo mùa là bình thường.',
                'notes' => 'Đã thực hiện spa cao cấp: tắm dưỡng ẩm, ủ mặt nạ keratin, sấy chải lông, cắt móng, vệ sinh tai. Lông bóng mượt, mùi thơm dễ chịu. Khách hàng hài lòng.',
                'next_vaccine_date' => null,
            ],
            [
                'pet' => 'Miu Miu', 'slug' => 'kham-benh-tong-quat',
                'symptoms' => 'Đến khám định kỳ sau triệt sản 3 tháng. Ăn uống tốt, hơi tăng cân nhẹ.',
                'diagnosis' => 'Khỏe mạnh sau triệt sản. Cân nặng 4.2kg hơi thừa so với lý tưởng 3.8kg. Xương khớp, tim phổi bình thường.',
                'notes' => 'Đã khám tổng quát, tư vấn giảm khẩu phần 10% và tăng vận động chơi đùa. Khuyên dùng hạt kiểm soát cân nặng cho mèo đã triệt sản. Tái khám 6 tháng/lần.',
                'next_vaccine_date' => null,
            ],
            [
                'pet' => 'Sữa', 'slug' => 'kham-benh-tong-quat',
                'symptoms' => 'Mèo con 6 tháng đến khám lần đầu tại phòng khám. Chủ mới nhận nuôi từ bạn bè.',
                'diagnosis' => 'Sức khỏe tốt. Chưa tiêm phòng lần nào. Cần bắt đầu lịch tiêm phòng ngay.',
                'notes' => 'Đã khám tổng quát, tẩy giun lần đầu, tiêm vắc-xin 3 bệnh mũi 1 cùng ngày. Dặn chủ theo dõi phản ứng và hẹn mũi 2 sau 3-4 tuần. Tư vấn dinh dưỡng mèo con.',
                'next_vaccine_date' => Carbon::today()->addWeeks(3),
            ],
            [
                'pet' => 'Brownie', 'slug' => 'kham-benh-chuyen-khoa',
                'symptoms' => 'Đau lưng vùng thắt lưng, đi khập khiễng chân sau trái, ngại nhảy lên ghế. Đã xảy ra 2 ngày.',
                'diagnosis' => 'Đang khám: nghi thoát vị đĩa đệm nhẹ / đau cơ cột sống. Cần chụp X-quang xác nhận.',
                'notes' => 'Đang theo dõi, giảm đau bằng Meloxicam, hạn chế vận động mạnh, không cho nhảy cầu thang. Kết quả X-quang và phác đồ chi tiết sẽ cập nhật sau khi có kết quả. (Ca đang điều trị - in_progress)',
                'next_vaccine_date' => null,
            ],
        ];

        foreach ($cases as $case) {
            $appointment = Appointment::whereHas('pet', fn ($q) => $q->where('name', $case['pet']))
                ->whereHas('service', fn ($q) => $q->where('slug', $case['slug']))
                ->whereIn('status', ['completed', 'in_progress'])
                ->first();

            if (!$appointment) {
                continue;
            }

            MedicalRecord::updateOrCreate(
                ['appointment_id' => $appointment->id],
                [
                    'pet_id' => $appointment->pet_id,
                    'doctor_id' => $appointment->doctor_id,
                    'symptoms' => $case['symptoms'],
                    'diagnosis' => $case['diagnosis'],
                    'notes' => $case['notes'],
                    'next_vaccine_date' => $case['next_vaccine_date'],
                    'is_reminded' => false,
                ]
            );
        }
    }
}
