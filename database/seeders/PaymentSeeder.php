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
     *
     * One successful payment per paid appointment (completed / paid),
     * alternating cash and bank transfer for realistic revenue data.
     * Idempotent: existing payment for the appointment is replaced.
     */
    public function run(): void
    {
        $appointments = Appointment::where('payment_status', 'paid')
            ->where('status', 'completed')
            ->orderBy('appointment_date')
            ->orderBy('time_slot')
            ->get();

        $methods = ['cash', 'bank_transfer'];

        foreach ($appointments as $i => $appt) {
            $method = $methods[$i % 2];
            $prefix = $method === 'cash' ? 'PT' : 'CK';

            $paidAt = Carbon::parse($appt->appointment_date)
                ->setTimeFromTimeString($appt->time_slot)
                ->addMinutes(30);

            Payment::where('appointment_id', $appt->id)->delete();

            Payment::create([
                'appointment_id' => $appt->id,
                'payment_method' => $method,
                'transaction_code' => $prefix . '-' . $appt->id . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'amount' => $appt->total_amount,
                'status' => 'success',
                'notes' => $method === 'cash'
                    ? 'Thanh toán tiền mặt tại quầy'
                    : 'Chuyển khoản ngân hàng / MoMo',
                'paid_at' => $paidAt,
            ]);
        }
    }
}
