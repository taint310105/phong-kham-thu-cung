<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Payment for Bé Bông - Khám tổng quát (paid)
        $appointment1 = Appointment::whereHas('pet', fn($q) => $q->where('name', 'Bé Bông'))
            ->whereHas('service', fn($q) => $q->where('slug', 'kham-benh-tong-quat'))
            ->where('status', 'completed')
            ->first();

        if ($appointment1 && $appointment1->payment_status === 'paid') {
            Payment::create([
                'appointment_id' => $appointment1->id,
                'payment_method' => 'cash',
                'transaction_code' => 'PT-' . $appointment1->id . '-001',
                'amount' => $appointment1->total_amount,
                'status' => 'success',
                'notes' => 'Thanh toán tiền mặt tại quầy',
                'paid_at' => Carbon::today()->setTime(9, 30),
            ]);
        }

        // Payment for Miu Miu - Spa (paid)
        $appointment2 = Appointment::whereHas('pet', fn($q) => $q->where('name', 'Miu Miu'))
            ->whereHas('service', fn($q) => $q->where('slug', 'spa-cham-soc-long'))
            ->where('status', 'completed')
            ->first();

        if ($appointment2 && $appointment2->payment_status === 'paid') {
            Payment::create([
                'appointment_id' => $appointment2->id,
                'payment_method' => 'bank_transfer',
                'transaction_code' => 'CK-' . $appointment2->id . '-002',
                'amount' => $appointment2->total_amount,
                'status' => 'success',
                'notes' => 'Chuyển khoản qua MoMo, mã GD: MOMO123456',
                'paid_at' => Carbon::yesterday()->setTime(14, 45),
            ]);
        }

        // Payment for Lu Lu - Tiêm dại (paid)
        $appointment3 = Appointment::whereHas('pet', fn($q) => $q->where('name', 'Lu Lu'))
            ->whereHas('service', fn($q) => $q->where('slug', 'tiem-phong-dai'))
            ->where('status', 'completed')
            ->first();

        if ($appointment3 && $appointment3->payment_status === 'paid') {
            Payment::create([
                'appointment_id' => $appointment3->id,
                'payment_method' => 'cash',
                'transaction_code' => 'PT-' . $appointment3->id . '-003',
                'amount' => $appointment3->total_amount,
                'status' => 'success',
                'notes' => 'Thanh toán tiền mặt tại quầy',
                'paid_at' => Carbon::today()->subDays(3)->setTime(8, 45),
            ]);
        }
    }
}