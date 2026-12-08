<?php

namespace App\Events;

use App\Models\Appointment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewAppointmentCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Appointment $appointment
    ) {
        $this->appointment->load(['customer', 'pet', 'doctor', 'service']);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("appointments.{$this->appointment->id}"),
            new PrivateChannel("doctor.{$this->appointment->doctor_id}.appointments"),
            new PrivateChannel('admin.dashboard'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'appointment.created';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'appointment' => [
                'id' => $this->appointment->id,
                'status' => $this->appointment->status,
                'customer_name' => $this->appointment->customer->name,
                'customer_phone' => $this->appointment->customer->phone,
                'pet_name' => $this->appointment->pet->name,
                'pet_species' => $this->appointment->pet->species,
                'pet_breed' => $this->appointment->pet->breed,
                'doctor_name' => $this->appointment->doctor->name,
                'service_name' => $this->appointment->service->name,
                'appointment_date' => $this->appointment->appointment_date->format('Y-m-d'),
                'time_slot' => $this->appointment->time_slot,
                'total_amount' => $this->appointment->total_amount,
                'created_at' => $this->appointment->created_at->format('Y-m-d H:i:s'),
            ],
        ];
    }
}