<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Appointment $appointment): bool
    {
        // Customer can view their own appointments
        if ($user->id === $appointment->customer_id) {
            return true;
        }

        // Doctor can view appointments assigned to them
        if ($user->isDoctor() && $user->id === $appointment->doctor_id) {
            return true;
        }

        // Admin can view all
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isCustomer() || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Appointment $appointment): bool
    {
        // Customer can update (reschedule/cancel) their own appointments
        if ($user->id === $appointment->customer_id) {
            return true;
        }

        // Doctor can update status of assigned appointments
        if ($user->isDoctor() && $user->id === $appointment->doctor_id) {
            return true;
        }

        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Appointment $appointment): bool
    {
        // Customer can cancel their own appointments
        if ($user->id === $appointment->customer_id) {
            return true;
        }

        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin();
    }
}
