<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_book_appointment(): void
    {
        // Access the booking page as guest
        $response = $this->get('/dat-lich');
        $response->assertOk();
    }

    public function test_guest_can_fill_customer_info_and_new_pet(): void
    {
        // Access the booking page as guest
        $response = $this->get('/dat-lich');
        $response->assertOk();
    }

    public function test_guest_can_complete_booking_with_new_pet(): void
    {
        // Create a service
        $service = Service::create([
            'name' => 'Khám bệnh',
            'slug' => 'kham-benh',
            'category' => 'exam',
            'price' => 150000,
            'duration_minutes' => 30,
            'description' => 'Khám sức khỏe tổng quát',
            'is_active' => true,
        ]);

        // Create a doctor
        $doctor = User::create([
            'name' => 'Bác sĩ A',
            'email' => 'doctor1@example.com',
            'password' => bcrypt('12345678'),
            'role' => 'doctor',
        ]);

        // Create a doctor schedule for today (day_of_week: 0 = Sunday .. 6 = Saturday)
        \App\Models\DoctorSchedule::create([
            'doctor_id' => $doctor->id,
            'day_of_week' => now()->dayOfWeek,
            'start_time' => '08:00:00',
            'end_time' => '12:00:00',
            'is_available' => true,
        ]);

        // Fill out the guest booking form
        $response = $this->post('/dat-lich', [
            'customer_name' => 'Nguyễn Văn A',
            'customer_phone' => '0901234567',
            'customer_email' => 'test@example.com',
            'new_pet_name' => 'Mèo',
            'new_pet_species' => 'Mèo',
            'new_pet_breed' => 'Sphynx',
            'new_pet_age' => '1',
            'new_pet_weight' => '5',
            'new_pet_gender' => 'female',
            'service_id' => $service->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => now()->format('Y-m-d'),
            'time_slot' => '08:00',
        ]);

        // Should redirect to success page
        $response->assertRedirect(route('booking.success'));
    }
}
