<?php

namespace Tests\Feature;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

/**
 * Policy matrix for Pet / Appointment / MedicalRecord plus a guard
 * that the base controller exposes authorize() (its absence fatals
 * every detail page that calls $this->authorize()).
 */
class AuthorizationPoliciesTest extends TestCase
{
    use DatabaseTransactions;

    private User $customer;
    private User $otherCustomer;
    private User $doctor;
    private User $otherDoctor;
    private User $admin;
    private Pet $pet;
    private Appointment $appointment;
    private MedicalRecord $record;

    protected function setUp(): void
    {
        parent::setUp();

        $mk = fn (string $role, string $suffix) => User::create([
            'name' => 'T' . $suffix,
            'email' => 'poltest.' . $suffix . '@example.test',
            'password' => bcrypt('12345678'),
            'role' => $role,
        ]);

        $this->customer = $mk('customer', 'cust');
        $this->otherCustomer = $mk('customer', 'cust2');
        $this->doctor = $mk('doctor', 'doc');
        $this->otherDoctor = $mk('doctor', 'doc2');
        $this->admin = $mk('admin', 'adm');

        $service = Service::create([
            'name' => 'TEMP svc',
            'slug' => 'temp-svc-' . uniqid(),
            'category' => 'exam',
            'price' => 100000,
            'duration_minutes' => 30,
            'description' => 't',
            'is_active' => true,
        ]);

        $this->pet = Pet::create([
            'user_id' => $this->customer->id,
            'name' => 'TEMP pet',
            'species' => 'Chó',
            'breed' => 'Poodle',
            'age' => '1 năm',
            'weight' => 5,
            'gender' => 'male',
        ]);

        $this->appointment = Appointment::create([
            'customer_id' => $this->customer->id,
            'pet_id' => $this->pet->id,
            'doctor_id' => $this->doctor->id,
            'service_id' => $service->id,
            'appointment_date' => now()->toDateString(),
            'time_slot' => '09:00',
            'status' => 'pending',
            'total_amount' => 100000,
            'payment_status' => 'unpaid',
        ]);

        $this->record = MedicalRecord::create([
            'appointment_id' => $this->appointment->id,
            'pet_id' => $this->pet->id,
            'doctor_id' => $this->doctor->id,
            'symptoms' => 's',
            'diagnosis' => 'd',
        ]);
    }

    public function test_base_controller_exposes_authorize(): void
    {
        $this->assertTrue(
            method_exists(Controller::class, 'authorize'),
            'Base controller must use AuthorizesRequests trait'
        );
    }

    public function test_pet_policy_is_owner_only(): void
    {
        $this->assertTrue(Gate::forUser($this->customer)->allows('view', $this->pet));
        $this->assertFalse(Gate::forUser($this->otherCustomer)->allows('view', $this->pet));
        $this->assertTrue(Gate::forUser($this->admin)->allows('view', $this->pet));
        $this->assertTrue(Gate::forUser($this->customer)->allows('update', $this->pet));
        $this->assertFalse(Gate::forUser($this->otherCustomer)->allows('update', $this->pet));
        $this->assertTrue(Gate::forUser($this->customer)->allows('delete', $this->pet));
    }

    public function test_appointment_policy_customer_own_and_assigned_doctor(): void
    {
        $this->assertTrue(Gate::forUser($this->customer)->allows('view', $this->appointment));
        $this->assertFalse(Gate::forUser($this->otherCustomer)->allows('view', $this->appointment));
        $this->assertTrue(Gate::forUser($this->doctor)->allows('view', $this->appointment));
        $this->assertFalse(Gate::forUser($this->otherDoctor)->allows('view', $this->appointment));
        $this->assertTrue(Gate::forUser($this->customer)->allows('update', $this->appointment));
        $this->assertTrue(Gate::forUser($this->doctor)->allows('update', $this->appointment));
        $this->assertTrue(Gate::forUser($this->customer)->allows('delete', $this->appointment));
        $this->assertFalse(Gate::forUser($this->doctor)->allows('delete', $this->appointment));
        $this->assertTrue(Gate::forUser($this->admin)->allows('view', $this->appointment));
    }

    public function test_medical_record_policy_is_creator_doctor_only(): void
    {
        $this->assertTrue(Gate::forUser($this->doctor)->allows('view', $this->record));
        $this->assertFalse(Gate::forUser($this->otherDoctor)->allows('view', $this->record));
        $this->assertFalse(Gate::forUser($this->customer)->allows('view', $this->record));
        $this->assertTrue(Gate::forUser($this->doctor)->allows('update', $this->record));
        $this->assertFalse(Gate::forUser($this->otherDoctor)->allows('update', $this->record));
        $this->assertTrue(Gate::forUser($this->admin)->allows('view', $this->record));
        $this->assertTrue(Gate::forUser($this->doctor)->allows('create', MedicalRecord::class));
        $this->assertFalse(Gate::forUser($this->customer)->allows('create', MedicalRecord::class));
    }
}
