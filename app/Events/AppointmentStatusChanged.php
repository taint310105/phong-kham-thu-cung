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

class AppointmentStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Appointment $appointment,
        public string $oldStatus,
        public string $newStatus,
        public ?User $changedBy = null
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
            new PrivateChannel("appointment-status.{$this->appointment->id}"),
            new PrivateChannel("doctor.{$this->appointment->doctor_id}.appointments"),
            new PrivateChannel('admin.dashboard'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'appointment.status.changed';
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
                'old_status' => $this->oldStatus,
                'new_status' => $this->newStatus,
                'customer_name' => $this->appointment->customer->name,
                'pet_name' => $this->appointment->pet->name,
                'doctor_name' => $this->appointment->doctor->name,
                'service_name' => $this->appointment->service->name,
                'appointment_date' => $this->appointment->appointment_date->format('Y-m-d'),
                'time_slot' => $this->appointment->time_slot,
                'changed_by' => $this->changedBy?->name,
                'updated_at' => $this->appointment->updated_at->format('Y-m-d H:i:s'),
            ],
        ];
    }
}