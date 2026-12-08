<?php

namespace Database\Seeders;

use App\Models\MedicalRecord;
use App\Models\Prescription;
use Illuminate\Database\Seeder;

class PrescriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Prescriptions for Bé Bông - Viêm dạ dày
        $record1 = MedicalRecord::whereHas('pet', fn($q) => $q->where('name', 'Bé Bông'))
            ->whereHas('appointment.service', fn($q) => $q->where('slug', 'kham-benh-tong-quat'))
            ->first();

        if ($record1) {
            Prescription::create([
                'medical_record_id' => $record1->id,
                'medicine_name' => 'Omeprazole 20mg',
                'quantity' => 14,
                'unit' => 'viên',
                'dosage' => '0.5 viên',
                'instructions' => 'Uống trước ăn sáng 30 phút, 1 lần/ngày trong 7 ngày. Giảm tiết axit dạ dày.',
            ]);

            Prescription::create([
                'medical_record_id' => $record1->id,
                'medicine_name' => 'Metoclopramide 10mg',
                'quantity' => 10,
                'unit' => 'viên',
                'dosage' => '0.25 viên',
                'instructions' => 'Uống khi buồn nôn, tối đa 3 lần/ngày. Cách nhau ít nhất 6 tiếng.',
            ]);

            Prescription::create([
                'medical_record_id' => $record1->id,
                'medicine_name' => 'Probiotics (Canine)',
                'quantity' => 7,
                'unit' => 'gói',
                'dosage' => '1 gói',
                'instructions' => 'Trộn vào ăn hoặc uống với nước ấm, 1 lần/ngày sau bữa tối trong 7 ngày. Cân bằng vi khuẩn đường ruột.',
            ]);
        }

        // Prescriptions for Lu Lu - Tiêm dại (no prescription needed, just vaccine)
        // No prescriptions for vaccine appointments

        // Prescription for Miu Miu - Spa (no prescription needed)

        // Additional prescription example for Cậu Vàng (upcoming appointment - no medical record yet)
    }
}