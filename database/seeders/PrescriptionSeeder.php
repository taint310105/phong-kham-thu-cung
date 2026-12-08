<?php

namespace Database\Seeders;

use App\Models\MedicalRecord;
use App\Models\Prescription;
use Illuminate\Database\Seeder;

class PrescriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Prescriptions attached to medical records from MedicalRecordSeeder.
     * Idempotent: existing prescriptions for a record are replaced.
     */
    public function run(): void
    {
        $byPetSlug = function ($petName, $slug) {
            return MedicalRecord::whereHas('pet', fn ($q) => $q->where('name', $petName))
                ->whereHas('appointment.service', fn ($q) => $q->where('slug', $slug))
                ->first();
        };

        $map = [
            // Bé Bông - viêm dạ dày cấp
            ['Bé Bông', 'kham-benh-tong-quat', [
                ['medicine_name' => 'Omeprazole 20mg', 'quantity' => 14, 'unit' => 'viên', 'dosage' => '0.5 viên', 'instructions' => 'Uống trước ăn sáng 30 phút, 1 lần/ngày trong 7 ngày. Giảm tiết axit dạ dày.'],
                ['medicine_name' => 'Metoclopramide 10mg', 'quantity' => 10, 'unit' => 'viên', 'dosage' => '0.25 viên', 'instructions' => 'Uống khi buồn nôn, tối đa 3 lần/ngày. Cách nhau ít nhất 6 tiếng.'],
                ['medicine_name' => 'Probiotics (Canine)', 'quantity' => 7, 'unit' => 'gói', 'dosage' => '1 gói', 'instructions' => 'Trộn vào ăn hoặc uống với nước ấm, 1 lần/ngày sau bữa tối trong 7 ngày. Cân bằng vi khuẩn đường ruột.'],
            ]],
            // Cậu Vàng - kennel cough nhẹ
            ['Cậu Vàng', 'kham-benh-chuyen-khoa', [
                ['medicine_name' => 'Cetirizine 10mg', 'quantity' => 10, 'unit' => 'viên', 'dosage' => '0.5 viên', 'instructions' => 'Uống 1 lần/ngày vào buổi tối trong 5 ngày. Giảm hắt hơi, sổ mũi.'],
                ['medicine_name' => 'Bromohexine 8mg', 'quantity' => 14, 'unit' => 'viên', 'dosage' => '0.5 viên', 'instructions' => 'Uống 2 lần/ngày trong 7 ngày. Long đờm, hỗ trợ ho.'],
            ]],
            // Brownie - đau cột sống (đang điều trị)
            ['Brownie', 'kham-benh-chuyen-khoa', [
                ['medicine_name' => 'Meloxicam 1.5mg/ml', 'quantity' => 1, 'unit' => 'chai', 'dosage' => '0.3 ml', 'instructions' => 'Uống 1 lần/ngày sau ăn trong 5 ngày. Giảm đau, kháng viêm. Không dùng quá liều.'],
                ['medicine_name' => 'Gabapentin 100mg', 'quantity' => 10, 'unit' => 'viên', 'dosage' => '0.5 viên', 'instructions' => 'Uống 2 lần/ngày trong 5 ngày nếu đau nhiều. Giảm đau thần kinh, gây buồn ngủ nhẹ.'],
            ]],
            // Miu Miu - sau triệt sản, kiểm soát cân nặng: bổ sung L-carnitine
            ['Miu Miu', 'kham-benh-tong-quat', [
                ['medicine_name' => 'L-Carnitine (Feline)', 'quantity' => 30, 'unit' => 'viên', 'dosage' => '1 viên', 'instructions' => 'Trộn vào thức ăn 1 lần/ngày trong 30 ngày. Hỗ trợ đốt cháy mỡ, kiểm soát cân nặng cho mèo đã triệt sản.'],
            ]],
            // Sữa - mèo con tẩy giun lần đầu
            ['Sữa', 'kham-benh-tong-quat', [
                ['medicine_name' => 'Praziquantel 50mg', 'quantity' => 2, 'unit' => 'viên', 'dosage' => '0.5 viên', 'instructions' => 'Uống 1 liều duy nhất. Tẩy giun sán dây cho mèo con. Lặp lại sau 2 tuần nếu cần.'],
            ]],
            // Lucky - tẩy giun chó con
            ['Lucky', 'kham-benh-tong-quat', [
                ['medicine_name' => 'Fenbendazole 222mg', 'quantity' => 3, 'unit' => 'viên', 'dosage' => '1 viên', 'instructions' => 'Uống 1 lần/ngày trong 3 ngày. Tẩy giun tròn, giun móc cho chó con.'],
            ]],
        ];

        foreach ($map as [$petName, $slug, $prescriptions]) {
            $record = $byPetSlug($petName, $slug);
            if (!$record) {
                continue;
            }

            // Idempotent: clear existing prescriptions for this record first
            Prescription::where('medical_record_id', $record->id)->delete();

            foreach ($prescriptions as $p) {
                Prescription::create([
                    'medical_record_id' => $record->id,
                    'medicine_name' => $p['medicine_name'],
                    'quantity' => $p['quantity'],
                    'unit' => $p['unit'],
                    'dosage' => $p['dosage'],
                    'instructions' => $p['instructions'],
                ]);
            }
        }
    }
}
