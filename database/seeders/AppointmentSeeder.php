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
     */
    public function run(): void
    {
        $lanAnh = User::where('email', 'lananh.vo@gmail.com')->first();
        $quocBao = User::where('email', 'quocbao.dang@gmail.com')->first();
        $maiPhuong = User::where('email', 'maiphuong.huynh@gmail.com')->first();

        $khang = User::where('email', 'bs.khang@phongkhamthucung.nauto.io.vn')->first();
        $truc = User::where('email', 'bs.truc@phongkhamthucung.nauto.io.vn')->first();
        $nam = User::where('email', 'bs.nam@phongkhamthucung.nauto.io.vn')->first();

        $khamTongQuat = Service::where('slug', 'kham-benh-tong-quat')->first();
        $khamChuyenKhoa = Service::where('slug', 'kham-benh-chuyen-khoa')->first();
        $tiem5BenhCho = Service::where('slug', 'tiem-phong-5-benh-cho')->first();
        $tiem3BenhMeo = Service::where('slug', 'tiem-phong-3-benh-meo')->first();
        $tiemDai = Service::where('slug', 'tiem-phong-dai')->first();
        $spa = Service::where('slug', 'spa-cham-soc-long')->first();

        $beBong = Pet::where('name', 'Bé Bông')->first();
        $miuMiu = Pet::where('name', 'Miu Miu')->first();
        $cauVang = Pet::where('name', 'Cậu Vàng')->first();
        $luLu = Pet::where('name', 'Lu Lu')->first();
        $banhBao = Pet::where('name', 'Bánh Bao')->first();

        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        $nextWeek = Carbon::today()->addWeek();
        $twoDaysAgo = Carbon::today()->subDays(2);
        $yesterday = Carbon::yesterday();
        $threeDaysAgo = Carbon::today()->subDays(3);

        if ($lanAnh && $khang && $khamTongQuat && $beBong) {
            Appointment::create([
                'customer_id' => $lanAnh->id,
                'pet_id' => $beBong->id,
                'doctor_id' => $khang->id,
                'service_id' => $khamTongQuat->id,
                'appointment_date' => $today,
                'time_slot' => '09:00',
                'status' => 'completed',
                'total_amount' => $khamTongQuat->price,
                'payment_status' => 'paid',
            ]);
        }

        if ($lanAnh && $nam && $tiem5BenhCho && $beBong) {
            Appointment::create([
                'customer_id' => $lanAnh->id,
                'pet_id' => $beBong->id,
                'doctor_id' => $nam->id,
                'service_id' => $tiem5BenhCho->id,
                'appointment_date' => $today->addDays(2), // 2 days from now - for vaccine reminder test
                'time_slot' => '08:30',
                'status' => 'confirmed',
                'total_amount' => $tiem5BenhCho->price,
                'payment_status' => 'unpaid',
            ]);
        }

        if ($lanAnh && $truc && $spa && $miuMiu) {
            Appointment::create([
                'customer_id' => $lanAnh->id,
                'pet_id' => $miuMiu->id,
                'doctor_id' => $truc->id,
                'service_id' => $spa->id,
                'appointment_date' => $yesterday,
                'time_slot' => '14:00',
                'status' => 'completed',
                'total_amount' => $spa->price,
                'payment_status' => 'paid',
            ]);
        }

        if ($quocBao && $khang && $khamChuyenKhoa && $cauVang) {
            Appointment::create([
                'customer_id' => $quocBao->id,
                'pet_id' => $cauVang->id,
                'doctor_id' => $khang->id,
                'service_id' => $khamChuyenKhoa->id,
                'appointment_date' => $tomorrow,
                'time_slot' => '10:00',
                'status' => 'confirmed',
                'total_amount' => $khamChuyenKhoa->price,
                'payment_status' => 'unpaid',
            ]);
        }

        if ($quocBao && $nam && $tiemDai && $luLu) {
            Appointment::create([
                'customer_id' => $quocBao->id,
                'pet_id' => $luLu->id,
                'doctor_id' => $nam->id,
                'service_id' => $tiemDai->id,
                'appointment_date' => $threeDaysAgo,
                'time_slot' => '08:30',
                'status' => 'completed',
                'total_amount' => $tiemDai->price,
                'payment_status' => 'paid',
            ]);
        }

        if ($maiPhuong && $truc && $khamTongQuat && $banhBao) {
            Appointment::create([
                'customer_id' => $maiPhuong->id,
                'pet_id' => $banhBao->id,
                'doctor_id' => $truc->id,
                'service_id' => $khamTongQuat->id,
                'appointment_date' => $nextWeek,
                'time_slot' => '09:30',
                'status' => 'pending',
                'total_amount' => $khamTongQuat->price,
                'payment_status' => 'unpaid',
            ]);
        }

        if ($lanAnh && $nam && $tiem3BenhMeo && $miuMiu) {
            Appointment::create([
                'customer_id' => $lanAnh->id,
                'pet_id' => $miuMiu->id,
                'doctor_id' => $nam->id,
                'service_id' => $tiem3BenhMeo->id,
                'appointment_date' => $today->addDays(3), // 3 days from now - for vaccine reminder test
                'time_slot' => '08:00',
                'status' => 'confirmed',
                'total_amount' => $tiem3BenhMeo->price,
                'payment_status' => 'unpaid',
            ]);
        }
    }
}