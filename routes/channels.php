<?php

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel callbacks are used to verify
| that the user is authorized to listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Channel for appointment real-time updates
Broadcast::channel('appointments.{appointmentId}', function ($user, $appointmentId) {
    $appointment = Appointment::find($appointmentId);
    
    if (!$appointment) {
        return false;
    }

    // Allow customer who owns the appointment
    if ($user->isCustomer() && $appointment->customer_id === $user->id) {
        return true;
    }

    // Allow doctor assigned to the appointment
    if ($user->isDoctor() && $appointment->doctor_id === $user->id) {
        return true;
    }

    // Allow admin
    if ($user->isAdmin()) {
        return true;
    }

    return false;
});

// Channel for doctor's appointments list
Broadcast::channel('doctor.{doctorId}.appointments', function ($user, $doctorId) {
    return $user->isDoctor() && (int) $user->id === (int) $doctorId;
});

// Channel for admin dashboard real-time updates
Broadcast::channel('admin.dashboard', function ($user) {
    return $user->isAdmin();
});

// Channel for appointment status changes (public channel for notifications)
Broadcast::channel('appointment-status.{appointmentId}', function ($user, $appointmentId) {
    $appointment = Appointment::find($appointmentId);
    
    if (!$appointment) {
        return false;
    }

    // Allow customer who owns the appointment
    if ($user->isCustomer() && $appointment->customer_id === $user->id) {
        return true;
    }

    // Allow doctor assigned to the appointment
    if ($user->isDoctor() && $appointment->doctor_id === $user->id) {
        return true;
    }

    // Allow admin
    if ($user->isAdmin()) {
        return true;
    }

    return false;
});