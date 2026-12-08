<?php

use App\Console\Commands\Reminders\SendVaccineReminders;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Console Commands Schedule
|--------------------------------------------------------------------------
|
| This file is where you may define all of your scheduled commands.
| These commands will be run by the Laravel scheduler when the
| `schedule:run` command is executed.
|
*/

// Gửi email nhắc lịch tiêm phòng hàng ngày lúc 08:00 sáng
Schedule::command('reminders:send-vaccines')
    ->dailyAt('08:00')
    ->timezone('Asia/Ho_Chi_Minh')
    ->withoutOverlapping()
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/vaccine-reminders.log'))
    ->emailOutputTo(config('app.admin_email', 'admin@phongkhamthucung.nauto.io.vn'))
    ->onFailure(function () {
        Log::error('Vaccine reminder command failed');
    });