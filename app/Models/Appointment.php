<?php

namespace App\Models;

use App\Traits\ActivityLogTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use ActivityLogTrait;

    protected $fillable = [
        'patient_name',
        'clinic_location',
        'clinician_id',
        'appointment_date',
        'status',
    ];

    public function clinician()
    {
        return $this->belongsTo(User::class, 'clinician_id');
    }

    public function scopeForClinician($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query; // admin sees all
        }

        return $query->where('clinician_id', $user->id);
    }
}
