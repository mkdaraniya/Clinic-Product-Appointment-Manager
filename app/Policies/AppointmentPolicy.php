<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AppointmentPolicy
{
    public function viewAny(User $user)
    {
        return true; // both roles can access listing
    }

    public function view(User $user, Appointment $appointment)
    {
        return $user->isAdmin() || $appointment->clinician_id === $user->id;
    }

    public function create(User $user)
    {
        return true; // both can create
    }

    public function update(User $user, Appointment $appointment)
    {
        return $user->isAdmin() || $appointment->clinician_id === $user->id;
    }

    public function delete(User $user, Appointment $appointment)
    {
        return $user->isAdmin() || $appointment->clinician_id === $user->id;
    }
}
