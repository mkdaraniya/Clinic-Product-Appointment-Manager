<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppointmentUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_name' => 'sometimes|string|max:255',
            'clinic_location' => 'sometimes|string|max:255',
            'clinician_id' => 'sometimes|exists:users,id',
            'appointment_date' => 'sometimes|date|after_or_equal:today',
            'status' => 'sometimes|in:booked,completed,cancelled',
        ];
    }
}
