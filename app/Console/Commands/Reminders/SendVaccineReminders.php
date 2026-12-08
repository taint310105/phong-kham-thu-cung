<?php

namespace App\Console\Commands\Reminders;

use App\Models\MedicalRecord;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendVaccineReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send-vaccines';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gửi email nhắc lịch tiêm phòng cho chủ thú cưng (1-3 ngày tới)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Bắt đầu gửi email nhắc lịch tiêm phòng...');

        // Tìm các bệnh án có next_vaccine_date trong 1-3 ngày tới và chưa nhắc
        $records = MedicalRecord::with(['appointment.pet', 'appointment.customer', 'appointment.service', 'doctor'])
            ->where('next_vaccine_date', '>=', Carbon::tomorrow())
            ->where('next_vaccine_date', '<=', Carbon::now()->addDays(3))
            ->where('is_reminded', false)
            ->get();

        $this->info("Tìm thấy {$records->count()} bệnh án cần gửi nhắc.");

        if ($records->isEmpty()) {
            $this->info('Không có lịch tiêm nào cần nhắc trong 3 ngày tới.');
            return Command::SUCCESS;
        }

        $sent = 0;
        $failed = 0;

        foreach ($records as $record) {
            try {
                $this->sendReminderEmail($record);
                $record->update(['is_reminded' => true]);
                $sent++;
                $this->line("<info>✓</info> Đã gửi nhắc: {$record->appointment->pet->name} (tiêm ngày {$record->next_vaccine_date->format('d/m/Y')}) - {$record->appointment->customer->email}");
            } catch (\Exception $e) {
                $failed++;
                $this->error("✗ Lỗi gửi email cho {$record->appointment->customer->email}: {$e->getMessage()}");
                Log::error('Vaccine reminder email failed', [
                    'medical_record_id' => $record->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

        $this->newLine();
        $this->info("Hoàn thành: {$sent} email đã gửi, {$failed} lỗi.");

        return Command::SUCCESS;
    }

    /**
     * Gửi email nhắc lịch tiêm
     */
    protected function sendReminderEmail(MedicalRecord $record): void
    {
        $customer = $record->appointment->customer;
        $pet = $record->appointment->pet;
        $doctor = $record->doctor;
        $service = $record->appointment->service;
        $vaccineDate = $record->next_vaccine_date;
        $daysUntil = Carbon::today()->diffInDays($vaccineDate, false);

        $data = [
            'customer_name' => $customer->name,
            'pet_name' => $pet->name,
            'pet_species' => $pet->species,
            'pet_breed' => $pet->breed,
            'vaccine_date' => $vaccineDate->format('d/m/Y'),
            'days_until' => $daysUntil,
            'doctor_name' => $doctor->name,
            'doctor_specialty' => $doctor->specialty,
            'service_name' => $service->name,
            'booking_url' => config('app.url') . '/dat-lich',
            'clinic_name' => config('app.name'),
            'clinic_phone' => '028 1234 567',
            'clinic_address' => '123 Đường ABC, Quận 1, TP.HCM',
        ];

        Mail::send('emails.vaccine-reminder', $data, function ($message) use ($customer, $pet, $vaccineDate) {
            $message->to($customer->email, $customer->name)
                ->subject("[{$this->getClinicName()}] Nhắc lịch tiêm phòng cho {$pet->name} - {$vaccineDate->format('d/m/Y')}");
        });
    }

    protected function getClinicName(): string
    {
        return config('app.name', 'Phòng khám Thú cưng');
    }
}